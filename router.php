<?php
/**
 * Router for PHP's built-in web server so CodeIgniter 3 clean URLs work
 * without Apache / .htaccess mod_rewrite.
 *
 * Run from this folder:
 *     php -S localhost:8080 router.php
 * (On XAMPP use the full path:  C:\xampp\php\php.exe -S localhost:8080 router.php)
 *
 * Then open  http://localhost:8080/   — or expose it with:
 *     ngrok http 8080 --url https://wafer-irrigate-aggregate.ngrok-free.dev
 */

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$full = __DIR__ . $path;

// Let the built-in server serve real files (assets, images, .glb, .mind, ...) as-is.
if ($path !== '/' && is_file($full)) {
    return false;
}

// Everything else goes through CodeIgniter's front controller.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
require __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
