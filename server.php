<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$uri = urldecode($path);
$publicPath = __DIR__.'/public'.$uri;

// Redirect directory requests without a trailing slash (e.g. /phpmyadmin -> /phpmyadmin/)
// so relative asset paths resolve inside the directory under PHP's built-in server.
if ($uri !== '/' && substr($uri, -1) !== '/' && is_dir($publicPath)) {
    $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    $location = '/'.ltrim($path, '/').'/'.($query !== null && $query !== '' ? '?'.$query : '');
    header('Location: '.$location, true, 302);
    exit;
}

// This file allows us to emulate Apache's "mod_rewrite" functionality from the
// built-in PHP web server. This provides a convenient way to test a Laravel
// application without having installed a "real" web server software here.
if ($uri !== '/' && file_exists($publicPath)) {
    return false;
}

require_once __DIR__.'/public/index.php';
