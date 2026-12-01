<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class LikeRepository
{
    public static function has(int $postId, int $userId): bool
    {
        return Database::value(
            'SELECT 1 FROM post_likes WHERE post_id = :post AND user_id = :user',
            ['post' => $postId, 'user' => $userId]
        ) !== null;
    }

    public static function toggle(int $postId, int $userId): bool
    {
        return Database::transaction(static function () use ($postId, $userId): bool {
            $removed = Database::run(
                'DELETE FROM post_likes WHERE post_id = :post AND user_id = :user',
                ['post' => $postId, 'user' => $userId]
            )->rowCount();
            if ($removed > 0) {
                Database::run(
                    'UPDATE posts SET likes_count = GREATEST(likes_count, 1) - 1 WHERE id = :post',
                    ['post' => $postId]
                );
                return false;
            }
            Database::run(
                'INSERT INTO post_likes (post_id, user_id) VALUES (:post, :user)',
                ['post' => $postId, 'user' => $userId]
            );
            Database::run('UPDATE posts SET likes_count = likes_count + 1 WHERE id = :post', ['post' => $postId]);
            return true;
        });
    }
}
