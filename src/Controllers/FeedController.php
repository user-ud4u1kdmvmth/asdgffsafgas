<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;

final class FeedController
{
    public function index(): string
    {
        $category = null;
        $tag = null;
        if (Request::query('category') !== '') {
            $category = CategoryRepository::findBySlug(Request::query('category')) ?? throw new HttpException(404);
        }
        if (Request::query('tag') !== '') {
            $tag = TagRepository::findBySlug(Request::query('tag')) ?? throw new HttpException(404);
        }
        $search = mb_substr(Request::query('q'), 0, 80);
        $page = max(1, (int) Request::query('page', '1'));
        $filtered = $category !== null || $tag !== null || $search !== '';

        $lead = $filtered ? null : PostRepository::lead();
        $perPage = (int) Config::get('per_page');
        [$posts, $total] = PostRepository::feed(
            ['category_id' => $category['id'] ?? null, 'tag_id' => $tag['id'] ?? null, 'q' => $search],
            $page,
            $perPage,
            $lead['id'] ?? null
        );
        $pages = max(1, (int) ceil($total / $perPage));
        if ($page > $pages) {
            throw new HttpException(404);
        }

        $heading = match (true) {
            $search !== '' => 'Поиск: «' . $search . '»',
            $tag !== null => '#' . $tag['name'],
            $category !== null => $category['name'],
            default => 'Все материалы',
        };
        $query = ['category' => $category['slug'] ?? null, 'tag' => $tag['slug'] ?? null, 'q' => $search];

        return View::render('feed', [
            'title' => ($filtered ? $heading . ' — ' : '') . Config::get('name') . ($filtered ? '' : ' — школьный медиацентр Лицея №7'),
            'nav' => $filtered ? ($category !== null && $tag === null && $search === '' ? 'category:' . $category['slug'] : ($tag !== null ? 'tag:' . $tag['slug'] : '')) : 'all',
            'heading' => $heading,
            'filtered' => $filtered,
            'category' => $category,
            'tag' => $tag,
            'search' => $search,
            'lead' => $page === 1 ? $lead : null,
            'posts' => $posts,
            'count' => $total + ($lead !== null ? 1 : 0),
            'updated' => PostRepository::latestDate(),
            'page' => $page,
            'pages' => $pages,
            'query' => $query,
            'canonical' => absolute_url('/', $query + ['page' => $page > 1 ? $page : null]),
            'noindex' => $search !== '',
            'rail' => View::partial('partials/rail_feed', [
                'podcast' => PostRepository::latestInCategory('podcasts', 1)[0] ?? null,
                'stats' => PostRepository::stats(),
                'popular' => PostRepository::popular(5),
                'afisha' => PostRepository::latestInCategory('afisha', 2, true),
            ]),
        ]);
    }
}
