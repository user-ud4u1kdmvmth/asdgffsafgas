<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use App\Services\Slugger;

final class PostRepository
{
    private const LIST_COLUMNS = 'p.id, p.title, p.slug, p.excerpt, p.cover_path, p.cover_thumb, p.cover_width,
        p.cover_height, p.status, p.views, p.likes_count, p.published_at, p.created_at, p.author_id, p.category_id,
        c.name AS category_name, c.slug AS category_slug, u.name AS author_name';

    private const JOINS = ' FROM posts p JOIN categories c ON c.id = p.category_id JOIN users u ON u.id = p.author_id';

    private const VISIBLE = "p.status = 'published' AND p.published_at <= UTC_TIMESTAMP()";

    public static function feed(array $filters, int $page, int $perPage, ?int $excludeId = null): array
    {
        $where = [self::VISIBLE];
        $params = [];
        if (!empty($filters['category_id'])) {
            $where[] = 'p.category_id = :category';
            $params['category'] = (int) $filters['category_id'];
        }
        if (!empty($filters['tag_id'])) {
            $where[] = 'EXISTS (SELECT 1 FROM post_tags pt WHERE pt.post_id = p.id AND pt.tag_id = :tag)';
            $params['tag'] = (int) $filters['tag_id'];
        }
        if (($filters['q'] ?? '') !== '') {
            $like = '%' . addcslashes($filters['q'], '\\%_') . '%';
            $where[] = '(p.title LIKE :q1 OR p.excerpt LIKE :q2 OR p.body LIKE :q3)';
            $params += ['q1' => $like, 'q2' => $like, 'q3' => $like];
        }
        if ($excludeId !== null) {
            $where[] = 'p.id <> :exclude';
            $params['exclude'] = $excludeId;
        }
        $condition = implode(' AND ', $where);
        $total = (int) Database::value('SELECT COUNT(*) FROM posts p WHERE ' . $condition, $params);
        $rows = Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . $condition
            . ' ORDER BY p.published_at DESC, p.id DESC LIMIT :limit OFFSET :offset',
            $params + ['limit' => $perPage, 'offset' => ($page - 1) * $perPage]
        );
        return [$rows, $total];
    }

    public static function lead(): ?array
    {
        return Database::one(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . self::VISIBLE
            . ' AND p.cover_path IS NOT NULL AND p.cover_width >= p.cover_height'
            . ' ORDER BY p.published_at DESC, p.id DESC LIMIT 1'
        );
    }

    public static function latest(int $limit): array
    {
        return Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . self::VISIBLE
            . ' ORDER BY p.published_at DESC, p.id DESC LIMIT :limit',
            ['limit' => $limit]
        );
    }

    public static function sitemap(): array
    {
        return Database::all(
            'SELECT p.slug, p.published_at, p.updated_at FROM posts p WHERE ' . self::VISIBLE
            . ' ORDER BY p.published_at DESC, p.id DESC'
        );
    }

    public static function latestDate(): ?string
    {
        return Database::value('SELECT MAX(p.published_at) FROM posts p WHERE ' . self::VISIBLE);
    }

    public static function popular(int $limit): array
    {
        return Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . self::VISIBLE
            . ' ORDER BY p.views DESC, p.id DESC LIMIT :limit',
            ['limit' => $limit]
        );
    }

    public static function latestInCategory(string $slug, int $limit, bool $withCover = false): array
    {
        return Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . self::VISIBLE . ' AND c.slug = :slug'
            . ($withCover ? ' AND p.cover_path IS NOT NULL' : '')
            . ' ORDER BY p.published_at DESC, p.id DESC LIMIT :limit',
            ['slug' => $slug, 'limit' => $limit]
        );
    }

    public static function related(array $post, int $limit): array
    {
        return Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . self::VISIBLE
            . ' AND p.category_id = :category AND p.id <> :id'
            . ' ORDER BY ABS(TIMESTAMPDIFF(MINUTE, p.published_at, :moment)), p.id DESC LIMIT :limit',
            [
                'category' => (int) $post['category_id'],
                'id' => (int) $post['id'],
                'moment' => $post['published_at'] ?? $post['created_at'],
                'limit' => $limit,
            ]
        );
    }

    public static function stats(): array
    {
        return Database::one(
            'SELECT COUNT(*) AS posts, COALESCE(SUM(p.views), 0) AS views, COALESCE(SUM(p.likes_count), 0) AS likes
             FROM posts p WHERE ' . self::VISIBLE
        ) ?? ['posts' => 0, 'views' => 0, 'likes' => 0];
    }

    public static function find(int $id): ?array
    {
        return Database::one(
            'SELECT ' . self::LIST_COLUMNS . ', p.body, p.updated_at' . self::JOINS . ' WHERE p.id = :id',
            ['id' => $id]
        );
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::one(
            'SELECT ' . self::LIST_COLUMNS . ', p.body, p.updated_at' . self::JOINS . ' WHERE p.slug = :slug',
            ['slug' => $slug]
        );
    }

    public static function isVisible(array $post): bool
    {
        return $post['status'] === 'published'
            && $post['published_at'] !== null
            && strtotime($post['published_at'] . ' UTC') <= time();
    }

    public static function images(int $postId): array
    {
        return Database::all(
            'SELECT id, path, width, height FROM post_images WHERE post_id = :post ORDER BY position, id',
            ['post' => $postId]
        );
    }

    public static function incrementViews(int $id): void
    {
        Database::run('UPDATE posts SET views = views + 1 WHERE id = :id', ['id' => $id]);
    }

    public static function manage(?int $authorId, int $page, int $perPage): array
    {
        $where = $authorId === null ? '1 = 1' : 'p.author_id = :author';
        $params = $authorId === null ? [] : ['author' => $authorId];
        $total = (int) Database::value('SELECT COUNT(*) FROM posts p WHERE ' . $where, $params);
        $rows = Database::all(
            'SELECT ' . self::LIST_COLUMNS . self::JOINS . ' WHERE ' . $where
            . ' ORDER BY COALESCE(p.published_at, p.created_at) DESC, p.id DESC LIMIT :limit OFFSET :offset',
            $params + ['limit' => $perPage, 'offset' => ($page - 1) * $perPage]
        );
        return [$rows, $total];
    }

    public static function create(array $data): int
    {
        Database::run(
            'INSERT INTO posts (source_id, author_id, category_id, title, slug, excerpt, body, cover_path, cover_thumb,
                                cover_width, cover_height, status, views, likes_count, published_at)
             VALUES (:source_id, :author_id, :category_id, :title, :slug, :excerpt, :body, :cover_path, :cover_thumb,
                     :cover_width, :cover_height, :status, :views, :likes_count, :published_at)',
            $data + [
                'source_id' => null,
                'cover_path' => null,
                'cover_thumb' => null,
                'cover_width' => null,
                'cover_height' => null,
                'views' => 0,
                'likes_count' => 0,
                'published_at' => null,
            ]
        );
        return Database::lastId();
    }

    public static function update(int $id, array $data): void
    {
        $sets = [];
        foreach (array_keys($data) as $column) {
            $sets[] = $column . ' = :' . $column;
        }
        Database::run('UPDATE posts SET ' . implode(', ', $sets) . ' WHERE id = :id', $data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM posts WHERE id = :id', ['id' => $id]);
    }

    public static function addImage(int $postId, array $image, int $position): void
    {
        Database::run(
            'INSERT INTO post_images (post_id, path, width, height, position)
             VALUES (:post, :path, :width, :height, :position)',
            [
                'post' => $postId,
                'path' => $image['path'],
                'width' => (int) $image['width'],
                'height' => (int) $image['height'],
                'position' => $position,
            ]
        );
    }

    public static function sourceExists(int $sourceId): bool
    {
        return Database::value('SELECT 1 FROM posts WHERE source_id = :source', ['source' => $sourceId]) !== null;
    }

    public static function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = Slugger::slug($title);
        if ($base === '') {
            $base = 'material';
        }
        $slug = $base;
        $suffix = 2;
        while (
            Database::value(
                'SELECT 1 FROM posts WHERE slug = :slug AND id <> :id',
                ['slug' => $slug, 'id' => $exceptId ?? 0]
            ) !== null
        ) {
            $slug = $base . '-' . $suffix;
            $suffix += 1;
        }
        return $slug;
    }
}
