<?php

/**
 * Front Controller
 * Menggunakan query string (?url=...) — TIDAK butuh mod_rewrite.
 * Akses: http://localhost/sales-order/public/index.php?url=dashboard
 */

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/app');
define('CORE_PATH', ROOT_PATH . '/core');
define('VIEW_PATH', APP_PATH  . '/views');

spl_autoload_register(function ($class) {
    $paths = [
        CORE_PATH . '/' . $class . '.php',
        APP_PATH  . '/controllers/' . $class . '.php',
        APP_PATH  . '/models/'      . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once ROOT_PATH . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$router = new Router();
require_once ROOT_PATH . '/config/routes.php';
$router->dispatch();
