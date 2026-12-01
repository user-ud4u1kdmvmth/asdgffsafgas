<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Repositories\UserRepository;

final class AccountController
{
    public function show(): string
    {
        return View::render('account', [
            'title' => 'Аккаунт — ' . Config::get('name'),
            'nav' => 'account',
            'wide' => true,
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(): never
    {
        $name = (string) preg_replace('/\s+/u', ' ', Request::input('name'));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            Session::keepForm(['name' => 'Укажите имя длиной от 2 до 60 знаков'], ['name' => $name]);
            redirect('/account');
        }
        UserRepository::updateName((int) Auth::id(), $name);
        flash('success', 'Имя изменено');
        redirect('/account');
    }

    public function updatePassword(): never
    {
        $id = (int) Auth::id();
        $current = Request::raw('current_password');
        $password = Request::raw('password');
        $confirm = Request::raw('password_confirmation');

        $errors = [];
        if (!password_verify($current, (string) UserRepository::passwordHash($id))) {
            $errors['current_password'] = 'Текущий пароль введён неверно';
        } elseif (mb_strlen($password) < 8) {
            $errors['password'] = 'Пароль должен быть не короче 8 знаков';
        } elseif (strlen($password) > 200) {
            $errors['password'] = 'Пароль слишком длинный';
        } elseif ($password === $current) {
            $errors['password'] = 'Новый пароль совпадает с текущим';
        } elseif ($password !== $confirm) {
            $errors['password_confirmation'] = 'Пароли не совпадают';
        }
        if ($errors !== []) {
            Session::keepForm($errors, []);
            redirect('/account', [], 'password');
        }

        UserRepository::updatePassword($id, $password);
        Session::regenerate();
        flash('success', 'Пароль изменён');
        redirect('/account');
    }
}
