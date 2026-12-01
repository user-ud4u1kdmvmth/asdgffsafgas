<?php

declare(strict_types=1);

namespace App\Controllers\Manage;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;
use App\Repositories\TagRepository;
use App\Services\ImageStore;
use App\Services\TextFormatter;
use App\Services\UploadException;

final class PostController
{
    private const MAX_TAGS = 8;

    public function index(): string
    {
        $page = max(1, (int) Request::query('page', '1'));
        $perPage = (int) Config::get('manage_per_page');
        $all = Auth::hasRole('admin');
        [$posts, $total] = PostRepository::manage($all ? null : Auth::id(), $page, $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        if ($page > $pages) {
            throw new HttpException(404);
        }
        return View::render('manage/posts', [
            'title' => 'Материалы — ' . Config::get('name'),
            'nav' => 'manage:posts',
            'wide' => true,
            'all' => $all,
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function create(): string
    {
        return $this->form(null);
    }

    public function edit(int $id): string
    {
        return $this->form($this->owned($id));
    }

    public function store(): never
    {
        [$data, $tags, $errors, $cover] = $this->validate(null);
        if ($errors !== []) {
            $this->rejected($errors, '/manage/posts/new');
        }
        $id = Database::transaction(static function () use ($data, $tags, $cover): int {
            $id = PostRepository::create($data + self::coverColumns($cover) + [
                'author_id' => Auth::id(),
                'slug' => PostRepository::uniqueSlug($data['title']),
                'published_at' => $data['status'] === 'published' ? gmdate('Y-m-d H:i:s') : null,
            ]);
            TagRepository::sync($id, $tags);
            return $id;
        });
        $post = PostRepository::find($id);
        flash('success', $data['status'] === 'published' ? 'Материал опубликован' : 'Черновик сохранён');
        redirect($data['status'] === 'published' ? '/post/' . $post['slug'] : '/manage/posts/' . $id . '/edit');
    }

    public function update(int $id): never
    {
        $post = $this->owned($id);
        [$data, $tags, $errors, $cover] = $this->validate($post);
        if ($errors !== []) {
            $this->rejected($errors, '/manage/posts/' . $id . '/edit');
        }
        $remove = Request::input('remove_cover') === '1';
        $stale = [];
        if ($cover !== null || $remove) {
            $stale = [$post['cover_path'], $post['cover_thumb']];
            $data += self::coverColumns($cover);
        }
        if ($data['status'] === 'published' && $post['published_at'] === null) {
            $data['published_at'] = gmdate('Y-m-d H:i:s');
        }
        Database::transaction(static function () use ($id, $data, $tags): void {
            PostRepository::update($id, $data);
            TagRepository::sync($id, $tags);
        });
        ImageStore::delete(...$stale);
        flash('success', 'Изменения сохранены');
        redirect($data['status'] === 'published' ? '/post/' . $post['slug'] : '/manage/posts/' . $id . '/edit');
    }

    public function destroy(int $id): never
    {
        $post = $this->owned($id);
        $files = array_column(PostRepository::images($id), 'path');
        PostRepository::delete($id);
        Database::run('DELETE FROM tags WHERE id NOT IN (SELECT tag_id FROM post_tags)');
        ImageStore::delete($post['cover_path'], $post['cover_thumb'], ...$files);
        flash('success', 'Материал «' . $post['title'] . '» удалён');
        redirect('/manage/posts');
    }

    private function form(?array $post): string
    {
        $tags = $post === null ? '' : implode(', ', array_column(TagRepository::forPost((int) $post['id']), 'name'));
        return View::render('manage/post_form', [
            'title' => ($post === null ? 'Новый материал' : 'Редактирование') . ' — ' . Config::get('name'),
            'nav' => $post === null ? 'manage:new' : 'manage:posts',
            'wide' => true,
            'post' => $post,
            'tags' => $tags,
            'categories' => CategoryRepository::all(),
            'limit' => ImageStore::megabytes((int) Config::get('upload.max_bytes')),
            'limitBytes' => (int) Config::get('upload.max_bytes'),
        ]);
    }

    private function owned(int $id): array
    {
        $post = PostRepository::find($id) ?? throw new HttpException(404);
        if (!Auth::canManagePost($post)) {
            throw new HttpException(403);
        }
        return $post;
    }

    private function validate(?array $post): array
    {
        $title = (string) preg_replace('/\s+/u', ' ', Request::input('title'));
        $excerpt = (string) preg_replace('/\s+/u', ' ', Request::input('excerpt'));
        $body = Request::input('body');
        $status = Request::input('status') === 'published' ? 'published' : 'draft';
        $categoryId = (int) Request::input('category_id');
        $tags = TagRepository::parse(Request::input('tags'));

        $errors = [];
        if (mb_strlen($title) < 5 || mb_strlen($title) > 200) {
            $errors['title'] = 'Заголовок должен быть длиной от 5 до 200 знаков, сейчас ' . mb_strlen($title);
        }
        if (CategoryRepository::find($categoryId) === null) {
            $errors['category_id'] = 'Выберите рубрику из списка';
        }
        if (mb_strlen($excerpt) > 400) {
            $errors['excerpt'] = 'Анонс длиннее 400 знаков, сейчас ' . mb_strlen($excerpt);
        }
        if (mb_strlen($body) < 20) {
            $errors['body'] = 'Добавьте текст материала: не меньше 20 знаков';
        } elseif (strlen($body) > 200000) {
            $errors['body'] = 'Текст слишком длинный';
        }
        if (count($tags) > self::MAX_TAGS) {
            $errors['tags'] = 'Не больше ' . self::MAX_TAGS . ' тем, сейчас ' . count($tags);
        } else {
            foreach ($tags as $tag) {
                if (mb_strlen($tag) > 40) {
                    $errors['tags'] = 'Тема «' . mb_substr($tag, 0, 20) . '…» длиннее 40 знаков';
                    break;
                }
            }
        }

        $cover = null;
        $file = Request::file('cover');
        if ($file !== null) {
            if ($errors !== []) {
                $errors['cover'] = 'Выберите обложку заново после исправления остальных полей';
            } else {
                try {
                    $cover = ImageStore::fromUpload($file);
                } catch (UploadException $exception) {
                    $errors['cover'] = $exception->getMessage();
                }
            }
        }

        $data = [
            'title' => $title,
            'category_id' => $categoryId,
            'excerpt' => $excerpt !== '' ? $excerpt : TextFormatter::excerpt($body),
            'body' => $body,
            'status' => $status,
        ];
        return [$data, $tags, $errors, $cover];
    }

    private function rejected(array $errors, string $path): never
    {
        Session::keepForm($errors, [
            'title' => Request::input('title'),
            'category_id' => Request::input('category_id'),
            'excerpt' => Request::input('excerpt'),
            'body' => Request::input('body'),
            'tags' => Request::input('tags'),
            'status' => Request::input('status'),
        ]);
        flash('error', 'Материал не сохранён. Исправьте отмеченные поля');
        redirect($path);
    }

    private static function coverColumns(?array $cover): array
    {
        return [
            'cover_path' => $cover['path'] ?? null,
            'cover_thumb' => $cover['thumb'] ?? null,
            'cover_width' => $cover['width'] ?? null,
            'cover_height' => $cover['height'] ?? null,
        ];
    }
}
