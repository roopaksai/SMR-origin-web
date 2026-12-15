<?php
/**
 * Application bootstrap.
 *
 * Every entry point in public_html/ starts with:
 *     require __DIR__ . '/app/bootstrap.php';
 *
 * Nothing in here touches the network or starts a session.
 */

declare(strict_types=1);

define('APP_ROOT', __DIR__);
define('WEB_ROOT', dirname(__DIR__));

require APP_ROOT . '/config.php';
require APP_ROOT . '/lib/helpers.php';

/** Class loader: lib/Store.php, lib/Products.php, ... */
spl_autoload_register(static function (string $class): void {
    $file = APP_ROOT . '/lib/' . $class . '.php';
    if (is_file($file)) {
        require $file;
    }
});

date_default_timezone_set('Asia/Kolkata');

ini_set('display_errors', APP_ENV === 'local' ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

Store::init(APP_ROOT . '/data');
