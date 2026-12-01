<?php

declare(strict_types=1);

use App\Core\Database;
use App\Repositories\UserRepository;

require dirname(__DIR__) . '/src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$email = mb_strtolower(trim((string) ($argv[1] ?? '')));
$name = trim((string) ($argv[2] ?? ''));
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($name) < 2) {
    fwrite(STDERR, "php bin/create-admin.php admin@example.ru \"Имя Фамилия\"\n");
    fwrite(STDERR, "Пароль читается из переменной ADMIN_PASSWORD или запрашивается в консоли\n");
    exit(1);
}

$password = (string) getenv('ADMIN_PASSWORD');
if ($password === '') {
    fwrite(STDOUT, 'Пароль (не короче 8 знаков): ');
    $hidden = stream_isatty(STDIN) && shell_exec('stty -echo 2>/dev/null') !== false;
    $password = rtrim((string) fgets(STDIN), "\r\n");
    if ($hidden) {
        shell_exec('stty echo 2>/dev/null');
        fwrite(STDOUT, "\n");
    }
}
if (mb_strlen($password) < 8) {
    fwrite(STDERR, "Пароль должен быть не короче 8 знаков\n");
    exit(1);
}

try {
    $existing = UserRepository::findByEmail($email);
    if ($existing !== null) {
        UserRepository::updatePassword((int) $existing['id'], $password);
        UserRepository::setRole((int) $existing['id'], 'admin');
        Database::run('UPDATE users SET name = :name WHERE id = :id', ['name' => $name, 'id' => (int) $existing['id']]);
        fwrite(STDOUT, 'Учётная запись ' . $email . " обновлена: роль администратора\n");
    } else {
        UserRepository::create($name, $email, $password, 'admin');
        fwrite(STDOUT, 'Администратор ' . $email . " создан\n");
    }
} catch (Throwable $exception) {
    fwrite(STDERR, 'Ошибка: ' . $exception->getMessage() . "\n");
    exit(1);
}
