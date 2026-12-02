<?php

declare(strict_types=1);

$private = dirname(__DIR__).'/storage/app/private';
$release = __DIR__.'/landing-release';
$repo = dirname(__DIR__, 2);
$cli = PHP_SAPI === 'cli';

$respond = static function (int $status, string $message) use ($cli): never {
    if (! $cli) {
        http_response_code($status);
    }

    echo $message.PHP_EOL;
    exit($status >= 400 ? 1 : 0);
};

if (! $cli) {
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');

    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        $respond(405, 'Use POST to deploy the landing page.');
    }

    $tokenFile = $private.'/landing-deploy-token';
    $token = is_readable($tokenFile) ? trim((string) file_get_contents($tokenFile)) : '';
    if (strlen($token) < 32 || ! hash_equals($token, $_SERVER['HTTP_X_LANDING_DEPLOY_TOKEN'] ?? '')) {
        $respond(403, 'Invalid landing deploy token.');
    }
}

set_time_limit(120);
putenv('GIT_TERMINAL_PROMPT=0');

$lock = fopen($private.'/landing-deploy.lock', 'c');
if ($lock === false || ! flock($lock, LOCK_EX | LOCK_NB)) {
    $respond(409, 'Landing deployment lock is unavailable.');
}

// Read the built files from Git without changing HEAD or the checked-out files.
$git = static function (string ...$args) use ($repo): string {
    $errors = tmpfile();
    if ($errors === false) {
        throw new RuntimeException('Could not allocate Git error output.');
    }

    try {
        $process = proc_open(['git', ...$args], [1 => ['pipe', 'wb'], 2 => $errors], $pipes, $repo);
        if (! is_resource($process)) {
            throw new RuntimeException('Could not start Git.');
        }

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        if (proc_close($process) !== 0 || $output === false) {
            throw new RuntimeException('Git '.$args[0].' failed.');
        }

        return $output;
    } finally {
        fclose($errors);
    }
};

$publish = static function (string $target, string $content): void {
    $temporary = tempnam(dirname($target), '.landing-');
    if ($temporary === false) {
        throw new RuntimeException('Could not allocate a temporary landing file.');
    }

    try {
        if (file_put_contents($temporary, $content) !== strlen($content)
            || ! chmod($temporary, 0644)
            || ! rename($temporary, $target)) {
            throw new RuntimeException('Could not publish '.basename($target).'.');
        }
    } finally {
        if (is_file($temporary)) {
            unlink($temporary);
        }
    }
};

try {
    $ref = 'refs/abc-doctor/landing-deploy';
    $git('fetch', '--no-tags', '--no-write-fetch-head', 'origin', '+refs/heads/main:'.$ref);
    $commit = trim($git('rev-parse', $ref));
    $tree = $commit.':backend/public/landing';
    $files = [];

    foreach (explode("\0", rtrim($git('ls-tree', '-rz', '--name-only', $tree), "\0")) as $path) {
        if (! in_array($path, ['manifest.json', 'icon.png'], true)
            && ! preg_match('~\Aassets/[a-zA-Z0-9_.-]+\.(?:css|js|png|webp|jpe?g|svg|woff2?)\z~', $path)) {
            throw new RuntimeException('Unexpected file in landing build.');
        }

        $files[$path] = $git('cat-file', 'blob', $tree.'/'.$path);
    }

    $manifest = json_decode($files['manifest.json'] ?? '', true, flags: JSON_THROW_ON_ERROR);
    if (empty($manifest['src/main.jsx']['isEntry']) || empty($files['icon.png'])) {
        throw new RuntimeException('Landing entry or icon is missing.');
    }

    foreach ($manifest as $entry) {
        foreach ([$entry['file'], ...($entry['css'] ?? []), ...($entry['assets'] ?? [])] as $path) {
            if (empty($files[$path])) {
                throw new RuntimeException('The landing manifest refers to an absent asset.');
            }
        }
    }

    if (! is_dir($release.'/assets') && ! mkdir($release.'/assets', 0755, true)) {
        throw new RuntimeException('Could not create the landing release directory.');
    }

    $manifestJson = $files['manifest.json'];
    unset($files['manifest.json']);
    foreach ($files as $path => $contents) {
        $publish($release.'/'.$path, $contents);
    }

    // Switch releases only after the new assets are available. Older hashes still serve open pages.
    $publish($release.'/manifest.json', $manifestJson);
} catch (Throwable $error) {
    error_log('Landing deploy failed: '.$error->getMessage());
    $respond(500, 'Landing deploy failed. Check the server error log.');
}

$respond(200, 'Landing assets published from '.$commit.'.');
