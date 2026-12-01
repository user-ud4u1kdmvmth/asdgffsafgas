<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\UserRepository;

final class Auth
{
    private const RANK = ['user' => 1, 'editor' => 2, 'admin' => 3];

    private static ?array $user = null;
    private static bool $resolved = false;

    public static function user(): ?array
    {
        if (!self::$resolved) {
            self::$resolved = true;
            $id = Session::get('user_id');
            if (is_int($id)) {
                self::$user = UserRepository::find($id);
                if (self::$user === null) {
                    Session::pull('user_id');
                }
            }
        }
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('user_id', (int) $user['id']);
        Session::pull('_csrf');
        self::$user = $user;
        self::$resolved = true;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
        self::$resolved = true;
    }

    public static function hasRole(string $role): bool
    {
        $user = self::user();
        return $user !== null && self::RANK[$user['role']] >= self::RANK[$role];
    }

    public static function requireRole(string $role): void
    {
        if (!self::check()) {
            if (Request::method() === 'GET') {
                Session::set('intended', Request::path());
            }
            flash('info', 'Войдите, чтобы продолжить');
            redirect('/login');
        }
        if (!self::hasRole($role)) {
            throw new HttpException(403);
        }
    }

    public static function canManagePost(array $post): bool
    {
        return self::hasRole('admin')
            || (self::hasRole('editor') && (int) $post['author_id'] === self::id());
    }
}
