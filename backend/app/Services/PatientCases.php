<?php

namespace App\Services;

use App\Models\HandbookField;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Generate a patient once and save their case for the conversation. */
class PatientCases
{
    public function __construct(private readonly OpenRouterClient $client) {}

    public function create(array $setup = [], ?string $model = null): array
    {
        $field = $this->resolveField($setup['specialty'] ?? 'any');
        $gender = ($setup['gender'] ?? 'any') === 'any' ? Arr::random(['M', 'F']) : $setup['gender'];
        [$low, $high] = match ($setup['ageBand'] ?? '35-54') {
            '18-34' => [18, 34], '55-74' => [55, 74], '75+' => [75, 92], default => [35, 54],
        };
        $age = random_int($low, $high);
        $difficulty = $setup['difficulty'] ?? 'medium';

        return $this->generate($field, $age, $gender, $difficulty, $model) + [
            'version' => 2,
            'specialty' => $field->name,
            'age' => $age,
            'gender' => $gender,
            'difficulty' => $difficulty,
        ];
    }

    private function resolveField(string $specialty): HandbookField
    {
        $fields = HandbookField::where('published', true);
        if ($specialty === 'any') {
            return $fields->inRandomOrder()->first()
                ?? throw ValidationException::withMessages(['case_setup.specialty' => 'No published specialties are available.']);
        }

        $normalized = Str::slug($specialty);
        $matching = $fields->whereIn('slug', [$specialty, $normalized])->get()->keyBy('slug');

        return $matching->get($specialty) ?? $matching->get($normalized)
            ?? throw ValidationException::withMessages(['case_setup.specialty' => 'Choose a published specialty.']);
    }

    private function generate(HandbookField $field, int $age, string $gender, string $difficulty, ?string $model): array
    {
        abort_unless($this->client->configured(), 503, 'Priprema slučaja trenutno nije dostupna. Pokušaj ponovo.');

        $topic = $field->topics()->where('published', true)->inRandomOrder()->first(['title', 'content']);
        $instructions = <<<'PROMPT'
        Write a fictional patient interview for a medical student in plain Bosnian. Match the specialty, exact age and gender. Use the topic as reference data when suitable. For basic sciences, choose a patient encounter that illustrates a relevant concept. Match difficulty by varying how apparent the diagnosis is. Keep the facts consistent and omit treatment advice.
        Return one JSON object with name (fictional Bosnian full name), behavior (one short phrase), opening_line (one sentence stating the patient's concern in their own words), and source with:
        correctDiagnosis (string, hidden from the patient);
        vitals (hr and rr as integers, bp, spo2 and temp as strings with conventional units);
        historyFacts (3 to 5 short strings, one fact each covering symptom course, associated symptoms and relevant background; avoid repeating the opening);
        examFinding and testResult (optional, one short string each when clinically relevant; omit otherwise).
        Keep diagnosis and findings out of the opening line. Use concise facts and return JSON only.
        PROMPT;

        try {
            $started = hrtime(true);
            $reply = $this->client->chat([
                ['role' => 'system', 'content' => $instructions],
                ['role' => 'user', 'content' => json_encode([
                    'specialty' => $field->name,
                    'age' => $age,
                    'gender' => $gender,
                    'difficulty' => $difficulty,
                    'topic' => $topic?->title,
                    'overview' => Str::limit((string) ($topic?->content['overview'] ?? ''), 500),
                ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)],
            ], $model);
            $json = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($reply['content']));
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
            $case = Validator::make(is_array($data) ? $data : [], [
                'name' => 'required|string|max:100',
                'behavior' => 'required|string|max:120',
                'opening_line' => 'required|string|max:300',
                'source' => 'required|array:correctDiagnosis,vitals,historyFacts,examFinding,testResult',
                'source.correctDiagnosis' => 'required|string|max:200',
                'source.vitals' => 'required|array:hr,rr,bp,spo2,temp',
                'source.vitals.hr' => 'required|integer|min:0|max:350',
                'source.vitals.rr' => 'required|integer|min:0|max:100',
                'source.vitals.bp' => 'required|string|max:24',
                'source.vitals.spo2' => 'required|string|max:24',
                'source.vitals.temp' => 'required|string|max:24',
                'source.historyFacts' => 'required|array|list|min:3|max:5',
                'source.historyFacts.*' => 'required|string|max:180|distinct',
                'source.examFinding' => 'nullable|string|max:180',
                'source.testResult' => 'nullable|string|max:180',
            ])->validate();
        } catch (\Exception $exception) {
            report($exception);
            abort(503, 'Slučaj se trenutno ne može pripremiti. Pokušaj ponovo.');
        }

        Log::info('Patient case generated', [
            'requested_model' => $model ?: $this->client->model(),
            'model' => $reply['model'],
            'generation_ms' => (int) ((hrtime(true) - $started) / 1_000_000),
            'prompt_tokens' => $reply['usage']['prompt_tokens'] ?? null,
            'completion_tokens' => $reply['usage']['completion_tokens'] ?? null,
        ]);

        return $case + ['generated' => true];
    }
}
