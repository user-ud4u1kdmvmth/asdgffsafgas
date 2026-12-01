<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Auth;
use App\Repositories\CategoryRepository;
use App\Repositories\TagRepository;

final class Shell
{
    private static ?array $data = null;

    public static function data(): array
    {
        if (self::$data === null) {
            $categories = CategoryRepository::withCounts();
            self::$data = [
                'user' => Auth::user(),
                'categories' => $categories,
                'total' => array_sum(array_column($categories, 'posts_count')),
                'tags' => TagRepository::top(6),
            ];
        }
        return self::$data;
    }
}
