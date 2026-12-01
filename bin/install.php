<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Database;

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

try {
    $schema = (string) file_get_contents(BASE_PATH . '/database/schema.sql');
    $count = 0;
    foreach (preg_split('/;\s*\n/', $schema) as $statement) {
        $statement = trim($statement);
        if ($statement !== '') {
            Database::pdo()->exec($statement);
            $count += 1;
        }
    }
    $uploads = BASE_PATH . '/public/uploads';
    foreach (['covers', 'import'] as $folder) {
        if (!is_dir($uploads . '/' . $folder)) {
            mkdir($uploads . '/' . $folder, 0775, true);
        }
    }
    fwrite(STDOUT, 'Схема применена к базе «' . Config::get('db.name') . '»: ' . $count . " запросов\n");
} catch (Throwable $exception) {
    fwrite(STDERR, 'Ошибка установки: ' . $exception->getMessage() . "\n");
    exit(1);
}
