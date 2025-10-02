<?php

/**
 * Laravel server.php replacement for PHP's built-in web server.
 * Place this file in your project root (next to artisan).
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$publicPath = __DIR__ . '/public';

// If the request is for an actual file, return it directly
if ($uri !== '/' && file_exists($publicPath . $uri)) {
    return false;
}

// Otherwise, route everything through index.php
require_once $publicPath . '/index.php';
