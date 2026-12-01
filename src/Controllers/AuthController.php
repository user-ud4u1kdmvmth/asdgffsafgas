<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\UserRepository;

final class AuthController
{
    private const LOCAL_PATH = '#^/(?!/)[A-Za-z0-9/_-]*$#';

    public function showLogin(): string
    {
        $this->guestOnly();
        $this->rememberNext();
        return View::render('auth/login', ['title' => 'Вход — ' . Config::get('name'), 'nav' => 'login', 'wide' => true]);
    }

    public function login(): never
    {
        $this->guestOnly();
        $email = mb_strtolower(Request::input('email'));
        $password = Request::raw('password');
        $ip = Request::ip();

        if (LoginAttemptRepository::tooMany($email, $ip)) {
            $this->failLogin($email, 'Слишком много попыток. Повторите через ' . Config::get('login.window_minutes') . ' минут');
        }
        $user = $email !== '' ? UserRepository::findByEmail($email) : null;
        if ($user === null) {
            password_hash($password, PASSWORD_DEFAULT);
            $valid = false;
        } else {
            $valid = password_verify($password, $user['password_hash']);
        }
        if (!$valid) {
            LoginAttemptRepository::record($email, $ip);
            $this->failLogin($email, 'Неверная почта или пароль');
        }

        LoginAttemptRepository::clear($email, $ip);
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            UserRepository::updatePassword((int) $user['id'], $password);
        }
        unset($user['password_hash']);
        $intended = $this->intended();
        Auth::login($user);
        flash('success', 'Вы вошли как ' . $user['name']);
        redirect($intended);
    }

    public function showRegister(): string
    {
        $this->guestOnly();
        $this->rememberNext();
        return View::render('auth/register', ['title' => 'Регистрация — ' . Config::get('name'), 'nav' => 'register', 'wide' => true]);
    }

    public function register(): never
    {
        $this->guestOnly();
        $name = (string) preg_replace('/\s+/u', ' ', Request::input('name'));
        $email = mb_strtolower(Request::input('email'));
        $password = Request::raw('password');
        $confirm = Request::raw('password_confirmation');

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            $errors['name'] = 'Укажите имя длиной от 2 до 60 знаков';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 190) {
            $errors['email'] = 'Укажите почту в формате name@example.ru';
        } elseif (UserRepository::findByEmail($email) !== null) {
            $errors['email'] = 'Эта почта уже зарегистрирована. Войдите или укажите другую';
        }
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Пароль должен быть не короче 8 знаков';
        } elseif (strlen($password) > 200) {
            $errors['password'] = 'Пароль слишком длинный';
        } elseif ($password !== $confirm) {
            $errors['password_confirmation'] = 'Пароли не совпадают';
        }
        if ($errors !== []) {
            Session::keepForm($errors, ['name' => $name, 'email' => $email]);
            redirect('/register');
        }

        $id = UserRepository::create($name, $email, $password);
        $intended = $this->intended();
        Auth::login(UserRepository::find($id));
        flash('success', 'Аккаунт создан. Теперь можно комментировать и отмечать материалы');
        redirect($intended);
    }

    public function logout(): never
    {
        Auth::logout();
        redirect('/');
    }

    private function guestOnly(): void
    {
        if (Auth::check()) {
            redirect('/');
        }
    }

    private function rememberNext(): void
    {
        $next = Request::query('next');
        if ($next !== '' && preg_match(self::LOCAL_PATH, $next) === 1) {
            Session::set('intended', $next);
        }
    }

    private function intended(): string
    {
        $path = (string) Session::pull('intended', '/');
        return preg_match(self::LOCAL_PATH, $path) === 1 ? $path : '/';
    }

    private function failLogin(string $email, string $message): never
    {
        Session::keepForm(['email' => $message], ['email' => $email]);
        redirect('/login');
    }
}
