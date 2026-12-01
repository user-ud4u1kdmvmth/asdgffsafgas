<?php

declare(strict_types=1);

use App\Core\Env;

return [
    'name' => 'Седьмой поток',
    'description' => 'Новости, выпуски и подкасты школьного медиацентра Лицея №7 в Рубцовске',
    'legal' => 'МБОУ «Лицей №7», Рубцовск, Алтайский край',
    'vk' => 'https://vk.com/sedmoy_potok',
    'url' => rtrim((string) Env::get('APP_URL', ''), '/'),
    'debug' => Env::get('APP_DEBUG', 'false') === 'true',
    'base_path' => rtrim((string) Env::get('APP_BASE_PATH', ''), '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'Asia/Barnaul'),
    'per_page' => 12,
    'manage_per_page' => 20,
    'db' => [
        'host' => Env::get('DB_HOST', '127.0.0.1'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'socket' => Env::get('DB_SOCKET', ''),
        'name' => Env::get('DB_NAME', 'sedmoy_potok'),
        'user' => Env::get('DB_USER', 'potok'),
        'pass' => Env::get('DB_PASS', ''),
    ],
    'upload' => [
        'max_bytes' => 4 * 1024 * 1024,
        'mime' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ],
        'min_side' => 320,
        'max_side' => 6000,
        'thumb_width' => 640,
        'thumb_max_pixels' => 16000000,
    ],
    'login' => [
        'max_attempts' => 5,
        'window_minutes' => 15,
    ],
    'category_icons' => [
        'newspaper' => 'Газета',
        'clapperboard' => 'Хлопушка',
        'microphone' => 'Микрофон',
        'calendar-day' => 'Календарь',
        'futbol' => 'Мяч',
        'palette' => 'Палитра',
        'monument' => 'Памятник',
        'people-group' => 'Команда',
        'camera' => 'Камера',
        'graduation-cap' => 'Выпускник',
        'trophy' => 'Кубок',
        'music' => 'Музыка',
        'book-open' => 'Книга',
        'bullhorn' => 'Рупор',
        'flask' => 'Колба',
        'star' => 'Звезда',
        'landmark' => 'Здание',
    ],
];
