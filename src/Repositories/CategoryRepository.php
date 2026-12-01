<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class CategoryRepository
{
    public static function all(): array
    {
        return Database::all('SELECT id, slug, name, icon, position FROM categories ORDER BY position, name');
    }

    public static function withCounts(): array
    {
        return Database::all(
            "SELECT c.id, c.slug, c.name, c.icon, c.position,
                    (SELECT COUNT(*) FROM posts p
                     WHERE p.category_id = c.id AND p.status = 'published' AND p.published_at <= UTC_TIMESTAMP()) AS posts_count,
                    (SELECT COUNT(*) FROM posts p WHERE p.category_id = c.id) AS all_count
             FROM categories c
             ORDER BY c.position, c.name"
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one('SELECT id, slug, name, icon, position FROM categories WHERE id = :id', ['id' => $id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one('SELECT id, slug, name, icon, position FROM categories WHERE slug = :slug', ['slug' => $slug]);
    }

    public static function slugTaken(string $slug, ?int $exceptId = null): bool
    {
        return Database::value(
            'SELECT 1 FROM categories WHERE slug = :slug AND id <> :id',
            ['slug' => $slug, 'id' => $exceptId ?? 0]
        ) !== null;
    }

    public static function create(array $data): int
    {
        Database::run(
            'INSERT INTO categories (slug, name, icon, position) VALUES (:slug, :name, :icon, :position)',
            $data
        );
        return Database::lastId();
    }

    public static function update(int $id, array $data): void
    {
        Database::run(
            'UPDATE categories SET slug = :slug, name = :name, icon = :icon, position = :position WHERE id = :id',
            $data + ['id' => $id]
        );
    }

    public static function postsCount(int $id): int
    {
        return (int) Database::value('SELECT COUNT(*) FROM posts WHERE category_id = :id', ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM categories WHERE id = :id', ['id' => $id]);
    }
}
