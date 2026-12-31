<?php

// One process keeps the in-memory database alive across all requests from Playwright.
use App\Models\HandbookField;
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

if (PHP_SAPI !== 'cli' || ! is_file(__DIR__.'/../../.env.testing')) {
    exit(1);
}

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$config = DB::connection()->getConfig();
fwrite(STDERR, json_encode(array_intersect_key($config, array_flip(['driver', 'host', 'port', 'database']))).PHP_EOL);
if (! $app->environment('testing') || $app->configurationIsCached() ||
    $config['driver'] !== 'sqlite' || $config['database'] !== ':memory:' ||
    config('cache.default') !== 'array' || config('practice.evaluation_connection') !== 'sync') {
    throw new RuntimeException('Browser tests require isolated in-memory settings.');
}

Http::preventStrayRequests();
Artisan::call('migrate', ['--no-interaction' => true]);
HandbookField::create(['slug' => 'test-specialty', 'name' => 'Test specialty', 'published' => true]);
$user = User::factory()->create(['messages_balance' => 100, 'voice_minutes_balance' => 10]);
$token = $user->createToken('browser-test')->plainTextToken;
config(['services.openrouter.key' => 'test', 'services.openrouter.model' => 'mock', 'services.openrouter.fallback_model' => '']);
$fail = false;
Http::fake(['*chat/completions' => function ($request) use (&$fail) {
    $prompt = $request['messages'][0]['content'];
    $content = 'Dobar dan, doktore.';
    if (str_starts_with($prompt, 'Write a fictional patient interview')) {
        $content = file_get_contents(__DIR__.'/../Fixtures/generated-patient-case.json');
    } elseif (str_starts_with($prompt, 'Evaluate this practice encounter')) {
        $data = json_decode($request['messages'][1]['content'], true, flags: JSON_THROW_ON_ERROR);
        $turns = collect($data['transcript'])->where('role', 'user');
        $content = $fail ? 'invalid response' : json_encode([
            'summary' => 'Reviewed: '.$turns->implode('body', ', '),
            'strengths' => [], 'improvements' => [], 'critical_errors' => [], 'provisional' => false,
            'criteria' => array_map(fn ($index) => [
                'index' => $index, 'status' => 'met', 'feedback' => 'Recorded', 'evidence' => [$turns->first()['id']],
            ], array_keys($data['criteria'])),
        ]);
    }

    return Http::response(['choices' => [['message' => ['content' => $content]]]]);
}]);

$kernel = $app->make(Kernel::class);
while ($line = fgets(STDIN)) {
    $input = json_decode($line, true, flags: JSON_THROW_ON_ERROR);
    $fail = $input['fail'];
    $request = Request::create($input['url'], $input['method'], [], [], [], [
        'HTTP_ACCEPT' => 'application/json', 'HTTP_AUTHORIZATION' => 'Bearer '.$token,
        'HTTP_ACCEPT_LANGUAGE' => 'bs', 'CONTENT_TYPE' => 'application/json',
    ], $input['body'] ?? '');
    $response = $kernel->handle($request);
    echo json_encode(['status' => $response->getStatusCode(), 'body' => $response->getContent()]).PHP_EOL;
    $kernel->terminate($request, $response);
}
