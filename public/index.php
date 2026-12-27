<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Normalize SCRIPT_NAME when Apache rewrites /vbp/* into /vbp/public/*
if (
    isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI']) &&
    str_ends_with($_SERVER['SCRIPT_NAME'], '/public/index.php')
) {
    $publicPrefix = substr($_SERVER['SCRIPT_NAME'], 0, -strlen('/index.php'));
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
    if (! str_starts_with($requestPath, $publicPrefix)) {
        $rootIndex = substr($_SERVER['SCRIPT_NAME'], 0, -strlen('/public/index.php')).'/index.php';
        $_SERVER['SCRIPT_NAME'] = $rootIndex;
        $_SERVER['PHP_SELF'] = $rootIndex;
    }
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
