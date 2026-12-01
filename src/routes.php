<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\CommentController;
use App\Controllers\FeedController;
use App\Controllers\LikeController;
use App\Controllers\Manage\CategoryController;
use App\Controllers\Manage\PostController as ManagePostController;
use App\Controllers\Manage\UserController;
use App\Controllers\PostController;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/', [FeedController::class, 'index']);
    $router->get('/post/{slug}', [PostController::class, 'show']);

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->post('/logout', [AuthController::class, 'logout'], 'user');

    $router->post('/post/{id}/like', [LikeController::class, 'toggle'], 'user');
    $router->post('/post/{id}/comments', [CommentController::class, 'store'], 'user');
    $router->post('/comments/{id}/delete', [CommentController::class, 'destroy'], 'user');

    $router->get('/manage/posts', [ManagePostController::class, 'index'], 'editor');
    $router->get('/manage/posts/new', [ManagePostController::class, 'create'], 'editor');
    $router->post('/manage/posts', [ManagePostController::class, 'store'], 'editor');
    $router->get('/manage/posts/{id}/edit', [ManagePostController::class, 'edit'], 'editor');
    $router->post('/manage/posts/{id}', [ManagePostController::class, 'update'], 'editor');
    $router->post('/manage/posts/{id}/delete', [ManagePostController::class, 'destroy'], 'editor');

    $router->get('/manage/categories', [CategoryController::class, 'index'], 'admin');
    $router->post('/manage/categories', [CategoryController::class, 'store'], 'admin');
    $router->post('/manage/categories/{id}', [CategoryController::class, 'update'], 'admin');
    $router->post('/manage/categories/{id}/delete', [CategoryController::class, 'destroy'], 'admin');

    $router->get('/manage/users', [UserController::class, 'index'], 'admin');
    $router->post('/manage/users/{id}/role', [UserController::class, 'updateRole'], 'admin');
};
