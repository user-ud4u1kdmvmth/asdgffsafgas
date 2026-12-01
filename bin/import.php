<?php

declare(strict_types=1);

use App\Core\Database;
use App\Repositories\UserRepository;
use App\Services\PostImporter;

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$options = getopt('', ['file::', 'no-images', 'dry-run', 'help']);
if (isset($options['help'])) {
    fwrite(STDOUT, "php bin/import.php [--file=data/sedmoy_potok_posts.json] [--no-images] [--dry-run]\n");
    exit(0);
}

$file = (string) ($options['file'] ?? BASE_PATH . '/data/sedmoy_potok_posts.json');
if (!is_file($file)) {
    fwrite(STDERR, 'Файл не найден: ' . $file . "\n");
    exit(1);
}

try {
    $overrides = require BASE_PATH . '/database/import_overrides.php';
    $log = static function (string $line): void {
        fwrite(STDOUT, $line . "\n");
    };

    if (isset($options['dry-run'])) {
        $importer = new PostImporter($overrides, 0, false, $log);
        $items = json_decode((string) file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
        usort($items, static fn (array $a, array $b): int => strcmp((string) $b['date'], (string) $a['date']));
        foreach ($items as $item) {
            if (trim((string) $item['text']) === '') {
                continue;
            }
            $post = $importer->parse($item);
            $log(sprintf('%5d  %-9s %s', $item['id'], $post['category'], $post['title']));
        }
        exit(0);
    }

    $email = 'redakciya@sedmoy-potok.local';
    $author = UserRepository::findByEmail($email);
    $authorId = $author['id'] ?? UserRepository::create('Редакция «Седьмого потока»', $email, bin2hex(random_bytes(24)), 'editor');

    $importer = new PostImporter($overrides, (int) $authorId, !isset($options['no-images']), $log);
    $stats = $importer->import($file);

    fwrite(STDOUT, "\n");
    fwrite(STDOUT, 'Импортировано материалов: ' . $stats['imported'] . "\n");
    fwrite(STDOUT, 'Уже были в базе: ' . $stats['skipped_existing'] . "\n");
    fwrite(STDOUT, 'Пропущено без текста: ' . $stats['skipped_empty'] . "\n");
    fwrite(STDOUT, 'Изображений сохранено: ' . $stats['images'] . ', с ошибкой: ' . $stats['image_errors'] . "\n");
    fwrite(STDOUT, 'Всего материалов в базе: ' . Database::value('SELECT COUNT(*) FROM posts') . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, 'Ошибка импорта: ' . $exception->getMessage() . "\n");
    exit(1);
}
