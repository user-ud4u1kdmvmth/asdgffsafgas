<?php

declare(strict_types=1);

namespace App\Controllers\Manage;

use App\Core\Config;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;
use App\Repositories\CommentRepository;

final class CommentController
{
    public function index(): string
    {
        $page = max(1, (int) Request::query('page', '1'));
        $perPage = (int) Config::get('manage_per_page');
        [$comments, $total] = CommentRepository::paginate($page, $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        if ($page > $pages) {
            throw new HttpException(404);
        }
        return View::render('manage/comments', [
            'title' => 'Комментарии — ' . Config::get('name'),
            'nav' => 'manage:comments',
            'wide' => true,
            'comments' => $comments,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }
}
