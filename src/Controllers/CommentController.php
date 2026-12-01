<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Repositories\CommentRepository;
use App\Repositories\PostRepository;

final class CommentController
{
    private const MIN_LENGTH = 2;
    private const MAX_LENGTH = 2000;
    private const PAUSE_SECONDS = 20;

    public function store(int $id): never
    {
        $post = PostRepository::find($id) ?? throw new HttpException(404);
        if (!PostRepository::isVisible($post)) {
            throw new HttpException(404);
        }
        $userId = (int) Auth::id();
        $body = (string) preg_replace("/\n{3,}/", "\n\n", Request::input('body'));
        $length = mb_strlen($body);

        $error = null;
        if ($length < self::MIN_LENGTH) {
            $error = 'Напишите комментарий';
        } elseif ($length > self::MAX_LENGTH) {
            $error = 'Комментарий длиннее ' . num(self::MAX_LENGTH) . ' знаков, сейчас ' . num($length);
        } else {
            $since = CommentRepository::secondsSinceLast($userId);
            if ($since !== null && $since < self::PAUSE_SECONDS) {
                $error = 'Следующий комментарий можно отправить через ' . (self::PAUSE_SECONDS - $since) . ' с';
            }
        }
        if ($error !== null) {
            Session::keepForm(['body' => $error], ['body' => $body]);
            redirect('/post/' . $post['slug'], [], 'comment-form');
        }

        $commentId = CommentRepository::create($id, $userId, $body);
        redirect('/post/' . $post['slug'], [], 'comment-' . $commentId);
    }

    public function destroy(int $id): never
    {
        $comment = CommentRepository::find($id) ?? throw new HttpException(404);
        if ((int) $comment['user_id'] !== Auth::id() && !Auth::hasRole('admin')) {
            throw new HttpException(403);
        }
        CommentRepository::delete($id);
        flash('success', 'Комментарий удалён');
        if (Request::input('back') === 'manage' && Auth::hasRole('admin')) {
            redirect('/manage/comments');
        }
        redirect('/post/' . $comment['post_slug'], [], 'comments');
    }
}
