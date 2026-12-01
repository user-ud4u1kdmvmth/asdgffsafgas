<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Services\Slugger;

final class TagRepository
{
    public static function top(int $limit): array
    {
        return Database::all(
            "SELECT t.id, t.slug, t.name, COUNT(*) AS posts_count
             FROM tags t
             JOIN post_tags pt ON pt.tag_id = t.id
             JOIN posts p ON p.id = pt.post_id
             WHERE p.status = 'published' AND p.published_at <= UTC_TIMESTAMP()
             GROUP BY t.id, t.slug, t.name
             ORDER BY posts_count DESC, t.name
             LIMIT :limit",
            ['limit' => $limit]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one('SELECT id, slug, name FROM tags WHERE slug = :slug', ['slug' => $slug]);
    }

    public static function forPost(int $postId): array
    {
        return Database::all(
            'SELECT t.id, t.slug, t.name FROM tags t JOIN post_tags pt ON pt.tag_id = t.id
             WHERE pt.post_id = :post ORDER BY t.name',
            ['post' => $postId]
        );
    }

    public static function sync(int $postId, array $names): void
    {
        Database::run('DELETE FROM post_tags WHERE post_id = :post', ['post' => $postId]);
        $seen = [];
        foreach ($names as $name) {
            $slug = Slugger::slug($name, 60);
            if ($slug === '' || isset($seen[$slug])) {
                continue;
            }
            $seen[$slug] = true;
            Database::run(
                'INSERT INTO tags (slug, name) VALUES (:slug, :name) ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)',
                ['slug' => $slug, 'name' => $name]
            );
            Database::run(
                'INSERT INTO post_tags (post_id, tag_id) VALUES (:post, :tag)',
                ['post' => $postId, 'tag' => Database::lastId()]
            );
        }
        Database::run('DELETE FROM tags WHERE id NOT IN (SELECT tag_id FROM post_tags)');
    }

    public static function parse(string $input): array
    {
        $names = [];
        foreach (preg_split('/[,\n]+/u', $input) as $name) {
            $name = trim((string) preg_replace('/\s+/u', ' ', ltrim(trim($name), '#')));
            if ($name !== '') {
                $names[] = $name;
            }
        }
        return array_values(array_unique($names));
    }
}
