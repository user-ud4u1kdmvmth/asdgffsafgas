<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    private static array $form = ['errors' => [], 'old' => []];
    private static ?array $flash = null;

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name('potok_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => Request::isSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        if (isset($_SESSION['_form'])) {
            self::$form = $_SESSION['_form'];
            unset($_SESSION['_form']);
        }
        if (isset($_SESSION['_flash'])) {
            self::$flash = $_SESSION['_flash'];
            unset($_SESSION['_flash']);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function pull(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $value;
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
    }

    public static function flashed(): ?array
    {
        return self::$flash;
    }

    public static function keepForm(array $errors, array $old): void
    {
        $_SESSION['_form'] = ['errors' => $errors, 'old' => $old];
    }

    public static function old(string $key): ?string
    {
        return self::$form['old'][$key] ?? null;
    }

    public static function error(string $key): ?string
    {
        return self::$form['errors'][$key] ?? null;
    }

    public static function hasErrors(): bool
    {
        return self::$form['errors'] !== [];
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }
        session_destroy();
    }
}
