<?php

declare(strict_types=1);

namespace App\Services;

final class Slugger
{
    private const MAP = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh',
        'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
        'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts',
        'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu',
        'я' => 'ya', '№' => 'no',
    ];

    public static function slug(string $text, int $limit = 80): string
    {
        $text = strtr(mb_strtolower($text), self::MAP);
        $text = trim((string) preg_replace('/[^a-z0-9]+/', '-', $text), '-');
        if (strlen($text) > $limit) {
            $text = rtrim(substr($text, 0, $limit), '-');
            $cut = strrpos($text, '-');
            if ($cut !== false && $cut > $limit * 0.6) {
                $text = substr($text, 0, $cut);
            }
        }
        return $text;
    }
}
