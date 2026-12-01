<?php

declare(strict_types=1);

namespace App\Controllers\Manage;

use App\Core\Auth;
use App\Core\Config;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;
use App\Repositories\UserRepository;

final class UserController
{
    public function index(): string
    {
        $page = max(1, (int) Request::query('page', '1'));
        $perPage = (int) Config::get('manage_per_page');
        [$users, $total] = UserRepository::paginate($page, $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        if ($page > $pages) {
            throw new HttpException(404);
        }
        return View::render('manage/users', [
            'title' => 'Пользователи — ' . Config::get('name'),
            'nav' => 'manage:users',
            'wide' => true,
            'users' => $users,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function updateRole(int $id): never
    {
        $user = UserRepository::find($id) ?? throw new HttpException(404);
        $role = Request::input('role');
        if (!in_array($role, ['user', 'editor'], true)) {
            throw new HttpException(403);
        }
        if ($user['role'] === 'admin' || (int) $user['id'] === Auth::id()) {
            flash('error', 'Роль администратора меняется только через консоль сервера');
            redirect('/manage/users');
        }
        UserRepository::setRole($id, $role);
        flash('success', $user['name'] . ': роль изменена на «' . role_label($role) . '»');
        redirect('/manage/users', ['page' => Request::input('page') !== '1' ? Request::input('page') : null]);
    }
}
