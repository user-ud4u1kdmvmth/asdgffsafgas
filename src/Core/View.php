<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        $data['content'] = self::partial($template, $data);
        return self::partial($layout, $data);
    }

    public static function partial(string $template, array $data = []): string
    {
        $file = BASE_PATH . '/templates/' . $template . '.php';
        ob_start();
        try {
            (static function (): void {
                extract(func_get_arg(1), EXTR_SKIP);
                require func_get_arg(0);
            })($file, $data);
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
        return (string) ob_get_clean();
    }
}
