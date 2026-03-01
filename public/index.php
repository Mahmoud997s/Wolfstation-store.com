<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register The Auto Loader
if (file_exists(__DIR__.'/../Wolf_core/vendor/autoload.php')) {
    require __DIR__.'/../Wolf_core/vendor/autoload.php';
} else {
    require __DIR__.'/../vendor/autoload.php';
}

// Run The Application
if (file_exists(__DIR__.'/../Wolf_core/bootstrap/app.php')) {
    $app = require_once __DIR__.'/../Wolf_core/bootstrap/app.php';
} else {
    $app = require_once __DIR__.'/../bootstrap/app.php';
}

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
