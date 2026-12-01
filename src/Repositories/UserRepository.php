<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class UserRepository
{
    public static function find(int $id): ?array
    {
        return Database::one('SELECT id, name, email, role, created_at FROM users WHERE id = :id', ['id' => $id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return Database::one(
            'SELECT id, name, email, role, password_hash, created_at FROM users WHERE email = :email',
            ['email' => $email]
        );
    }

    public static function create(string $name, string $email, string $password, string $role = 'user'): int
    {
        Database::run(
            'INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)',
            ['name' => $name, 'email' => $email, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role]
        );
        return Database::lastId();
    }

    public static function updatePassword(int $id, string $password): void
    {
        Database::run(
            'UPDATE users SET password_hash = :hash WHERE id = :id',
            ['hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $id]
        );
    }

    public static function passwordHash(int $id): ?string
    {
        return Database::value('SELECT password_hash FROM users WHERE id = :id', ['id' => $id]);
    }

    public static function updateName(int $id, string $name): void
    {
        Database::run('UPDATE users SET name = :name WHERE id = :id', ['name' => $name, 'id' => $id]);
    }

    public static function setRole(int $id, string $role): void
    {
        Database::run('UPDATE users SET role = :role WHERE id = :id', ['role' => $role, 'id' => $id]);
    }

    public static function paginate(int $page, int $perPage): array
    {
        $total = (int) Database::value('SELECT COUNT(*) FROM users');
        $rows = Database::all(
            'SELECT u.id, u.name, u.email, u.role, u.created_at,
                    (SELECT COUNT(*) FROM posts p WHERE p.author_id = u.id) AS posts_count
             FROM users u
             ORDER BY FIELD(u.role, \'admin\', \'editor\', \'user\'), u.created_at DESC, u.id DESC
             LIMIT :limit OFFSET :offset',
            ['limit' => $perPage, 'offset' => ($page - 1) * $perPage]
        );
        return [$rows, $total];
    }
}
