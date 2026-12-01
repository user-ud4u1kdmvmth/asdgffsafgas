<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

final class App
{
    private const ERRORS = [
        403 => ['Нет доступа', 'У вашей учётной записи нет прав на это действие'],
        404 => ['Страница не найдена', 'Возможно, материал удалён или ссылка устарела'],
        405 => ['Действие недоступно', 'Эта страница не принимает такой запрос'],
        419 => ['Сессия истекла', 'Вернитесь назад, обновите страницу и повторите действие'],
        500 => ['Что-то сломалось', 'Мы уже знаем об ошибке. Попробуйте открыть страницу позже'],
    ];

    public static function run(): void
    {
        try {
            Session::start();
            self::headers();
            $method = Request::method();
            if ($method === 'POST') {
                if (Request::exceedsPostLimit()) {
                    flash('error', 'Форма слишком большая. Уменьшите размер файла и повторите попытку');
                    redirect_to(Request::referer());
                }
                Csrf::verify();
            }
            $router = new Router();
            (require BASE_PATH . '/src/routes.php')($router);
            echo $router->dispatch($method === 'HEAD' ? 'GET' : $method, Request::path());
        } catch (HttpException $exception) {
            self::fail($exception->status);
        } catch (Throwable $exception) {
            error_log((string) $exception);
            self::fail(500, Config::get('debug') ? $exception->getMessage() : null);
        }
    }

    private static function headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        header(
            "Content-Security-Policy: default-src 'self'; script-src 'self'; "
            . "style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
            . "img-src 'self' data: blob: https:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'"
        );
    }

    private static function fail(int $status, ?string $detail = null): void
    {
        $status = isset(self::ERRORS[$status]) ? $status : 500;
        [$title, $text] = self::ERRORS[$status];
        $data = ['status' => $status, 'title' => $title, 'text' => $detail ?? $text, 'wide' => true, 'nav' => ''];
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status === 419 ? 403 : $status);
        if ($status < 500) {
            try {
                echo View::render('errors/error', $data);
                return;
            } catch (Throwable $exception) {
                error_log((string) $exception);
            }
        }
        echo View::partial('errors/bare', $data);
    }
}
