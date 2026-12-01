<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CommentRepository
{
    public static function forPost(int $postId): array
    {
        return Database::all(
            'SELECT c.id, c.body, c.created_at, c.user_id, u.name AS user_name, u.role AS user_role
             FROM comments c JOIN users u ON u.id = c.user_id
             WHERE c.post_id = :post
             ORDER BY c.created_at, c.id',
            ['post' => $postId]
        );
    }

    public static function paginate(int $page, int $perPage): array
    {
        $total = (int) Database::value('SELECT COUNT(*) FROM comments');
        $rows = Database::all(
            'SELECT c.id, c.body, c.created_at, u.name AS user_name, u.email AS user_email,
                    p.title AS post_title, p.slug AS post_slug
             FROM comments c JOIN users u ON u.id = c.user_id JOIN posts p ON p.id = c.post_id
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT :limit OFFSET :offset',
            ['limit' => $perPage, 'offset' => ($page - 1) * $perPage]
        );
        return [$rows, $total];
    }

    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT c.id, c.post_id, c.user_id, p.slug AS post_slug
             FROM comments c JOIN posts p ON p.id = c.post_id WHERE c.id = :id',
            ['id' => $id]
        );
    }

    public static function create(int $postId, int $userId, string $body): int
    {
        Database::run(
            'INSERT INTO comments (post_id, user_id, body) VALUES (:post, :user, :body)',
            ['post' => $postId, 'user' => $userId, 'body' => $body]
        );
        return Database::lastId();
    }

    public static function secondsSinceLast(int $userId): ?int
    {
        $seconds = Database::value(
            'SELECT TIMESTAMPDIFF(SECOND, MAX(created_at), UTC_TIMESTAMP()) FROM comments WHERE user_id = :user',
            ['user' => $userId]
        );
        return $seconds === null ? null : (int) $seconds;
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM comments WHERE id = :id', ['id' => $id]);
    }
}
