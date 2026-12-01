<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Config;
use App\Core\Database;

final class LoginAttemptRepository
{
    public static function tooMany(string $email, string $ip): bool
    {
        $count = (int) Database::value(
            'SELECT COUNT(*) FROM login_attempts
             WHERE email = :email AND ip = :ip AND attempted_at > UTC_TIMESTAMP() - INTERVAL :minutes MINUTE',
            ['email' => $email, 'ip' => $ip, 'minutes' => (int) Config::get('login.window_minutes')]
        );
        return $count >= (int) Config::get('login.max_attempts');
    }

    public static function record(string $email, string $ip): void
    {
        Database::run('INSERT INTO login_attempts (email, ip) VALUES (:email, :ip)', ['email' => $email, 'ip' => $ip]);
        Database::run('DELETE FROM login_attempts WHERE attempted_at < UTC_TIMESTAMP() - INTERVAL 1 DAY');
    }

    public static function clear(string $email, string $ip): void
    {
        Database::run('DELETE FROM login_attempts WHERE email = :email AND ip = :ip', ['email' => $email, 'ip' => $ip]);
    }
}
