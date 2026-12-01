<?php

declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $static = !str_contains($path, '/.') && !str_ends_with($path, '.php');
    if ($static && is_file(__DIR__ . $path)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

App\Core\App::run();
