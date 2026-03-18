<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Fix for removing "public" from URL when using rewrite rules in root
if (isset($_SERVER['REQUEST_URI']) && isset($_SERVER['SCRIPT_NAME'])) {
    $uri = $_SERVER['REQUEST_URI'];
    $script = $_SERVER['SCRIPT_NAME']; 
    
    // If the Request URI does not contain '/public', but the Script Name does,
    // we are likely incorrectly detecting the base path due to the rewrite.
    if (strpos($uri, '/public') === false && strpos($script, '/public') !== false) {
         $_SERVER['SCRIPT_NAME'] = str_replace('/public/index.php', '/index.php', $script);
    }
}

$app->handleRequest(Request::capture());
