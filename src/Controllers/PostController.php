<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\HttpException;
use App\Core\Session;
use App\Core\View;
use App\Repositories\CommentRepository;
use App\Repositories\LikeRepository;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;
use App\Services\TextFormatter;

final class PostController
{
    public function show(string $slug): string
    {
        $post = PostRepository::findBySlug($slug) ?? throw new HttpException(404);
        $visible = PostRepository::isVisible($post);
        if (!$visible && !Auth::canManagePost($post)) {
            throw new HttpException(404);
        }
        if ($visible) {
            $viewed = (array) Session::get('viewed', []);
            if (!isset($viewed[$post['id']])) {
                PostRepository::incrementViews((int) $post['id']);
                $post['views'] += 1;
                $viewed[$post['id']] = true;
                Session::set('viewed', array_slice($viewed, -300, null, true));
            }
        }

        $userId = Auth::id();
        $facts = [
            'post' => $post,
            'minutes' => TextFormatter::minutes($post['body']),
            'related' => PostRepository::related($post, 3),
            'canManage' => Auth::canManagePost($post),
        ];

        return View::render('post', [
            'title' => $post['title'] . ' — ' . Config::get('name'),
            'description' => $post['excerpt'],
            'canonical' => absolute_url('/post/' . $post['slug']),
            'ogType' => 'article',
            'ogImage' => absolute_media($post['cover_path']),
            'published' => $visible ? date_ru($post['published_at'], 'iso') : null,
            'noindex' => !$visible,
            'nav' => 'category:' . $post['category_slug'],
            'post' => $post,
            'visible' => $visible,
            'html' => TextFormatter::html($post['body']),
            'images' => PostRepository::images((int) $post['id']),
            'tags' => TagRepository::forPost((int) $post['id']),
            'comments' => CommentRepository::forPost((int) $post['id']),
            'liked' => $userId !== null && LikeRepository::has((int) $post['id'], $userId),
            'rail' => View::partial('partials/rail_post', $facts),
        ]);
    }
}
