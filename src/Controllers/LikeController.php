<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\HttpException;
use App\Repositories\LikeRepository;
use App\Repositories\PostRepository;

final class LikeController
{
    public function toggle(int $id): never
    {
        $post = PostRepository::find($id) ?? throw new HttpException(404);
        if (!PostRepository::isVisible($post)) {
            throw new HttpException(404);
        }
        LikeRepository::toggle($id, (int) Auth::id());
        redirect('/post/' . $post['slug'], [], 'actions');
    }
}
