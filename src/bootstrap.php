<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    if (!str_starts_with($class, 'App\\')) {
        return;
    }
    $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/src/helpers.php';

App\Core\Env::load(BASE_PATH . '/.env');
App\Core\Config::load(require BASE_PATH . '/config/app.php');

mb_internal_encoding('UTF-8');
date_default_timezone_set('UTC');
