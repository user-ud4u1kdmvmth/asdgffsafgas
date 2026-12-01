<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Request;

final class ThemeController
{
    public function update(): never
    {
        $theme = Request::input('theme');
        if (in_array($theme, ['light', 'dark'], true)) {
            setcookie('theme', $theme, [
                'expires' => time() + 31536000,
                'path' => Config::get('base_path', '') . '/',
                'secure' => Request::isSecure(),
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }
        redirect_to(Request::referer());
    }
}
