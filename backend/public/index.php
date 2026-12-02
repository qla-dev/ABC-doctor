<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Apache rewrites this shared-hosting mount into public/ internally. Give Laravel
// the corresponding script URL for incoming requests that use the clean mount.
if (($_SERVER['SCRIPT_NAME'] ?? '') === '/abc/backend/public/index.php'
    && preg_match('~^/abc/backend/(?!public(?:/|\?|$))~', $_SERVER['REQUEST_URI'] ?? '') === 1) {
    $_SERVER['SCRIPT_NAME'] = '/abc/backend/index.php';
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
