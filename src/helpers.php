<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use App\Core\View;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/', array $query = []): string
{
    $query = array_filter($query, static fn ($value) => $value !== null && $value !== '');
    $target = Config::get('base_path', '') . '/' . ltrim($path, '/');
    return $target . ($query !== [] ? '?' . http_build_query($query) : '');
}

function asset(string $path): string
{
    $file = BASE_PATH . '/public/assets/' . $path;
    return url('/assets/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function media(?string $path): string
{
    if ($path === null || $path === '') {
        return '';
    }
    return preg_match('#^https?://#', $path) === 1 ? $path : url('/' . $path);
}

function origin(): string
{
    $configured = (string) Config::get('url', '');
    return $configured !== '' ? $configured : Request::origin();
}

function absolute_url(string $path = '/', array $query = []): string
{
    return origin() . url($path, $query);
}

function absolute_media(?string $path): string
{
    $target = media($path);
    return $target === '' || preg_match('#^https?://#', $target) === 1 ? $target : origin() . $target;
}

function theme(): string
{
    $value = Request::cookie('theme');
    return in_array($value, ['light', 'dark'], true) ? $value : '';
}

function partial(string $template, array $data = []): string
{
    return View::partial($template, $data);
}

function icon(string $name, int $size = 16, string $style = 'solid', string $class = 'icon'): string
{
    static $cache = [];
    $key = $style . '/' . $name;
    if (!isset($cache[$key])) {
        $file = BASE_PATH . '/resources/icons/' . $key . '.svg';
        $safe = preg_match('#^(solid|regular|brands)/[a-z0-9-]+$#', $key) === 1;
        $svg = $safe && is_file($file) ? (string) file_get_contents($file) : '';
        preg_match('/viewBox="([^"]+)"/', $svg, $box);
        preg_match_all('/<path[^>]*\sd="([^"]+)"/', $svg, $paths);
        $cache[$key] = [$box[1] ?? '0 0 512 512', $paths[1]];
    }
    [$box, $paths] = $cache[$key];
    $shapes = '';
    foreach ($paths as $path) {
        $shapes .= '<path d="' . $path . '"/>';
    }
    return '<svg class="' . $class . '" width="' . $size . '" height="' . $size . '" viewBox="' . $box
        . '" fill="currentColor" aria-hidden="true">' . $shapes . '</svg>';
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function old(string $key, mixed $default = ''): string
{
    return Session::old($key) ?? (string) $default;
}

function field_error(string $key): string
{
    $message = Session::error($key);
    return $message === null ? '' : '<p class="field__error" id="' . e($key) . '-error">' . icon('triangle-exclamation', 12) . e($message) . '</p>';
}

function field_attrs(string $key): string
{
    return Session::error($key) === null ? '' : ' aria-invalid="true" aria-describedby="' . e($key) . '-error"';
}

function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

function redirect_to(string $target): never
{
    header('Location: ' . $target, true, 303);
    exit;
}

function redirect(string $path, array $query = [], string $fragment = ''): never
{
    redirect_to(url($path, $query) . ($fragment !== '' ? '#' . $fragment : ''));
}

function num(int|string|null $value): string
{
    return number_format((int) $value, 0, ',', "\u{00A0}");
}

function plural(int $count, string $one, string $few, string $many): string
{
    $mod100 = $count % 100;
    $mod10 = $count % 10;
    if ($mod100 >= 11 && $mod100 <= 14) {
        return $many;
    }
    return match (true) {
        $mod10 === 1 => $one,
        $mod10 >= 2 && $mod10 <= 4 => $few,
        default => $many,
    };
}

function local_time(string $utc): DateTimeImmutable
{
    static $zone = null;
    $zone ??= new DateTimeZone((string) Config::get('timezone', 'UTC'));
    return (new DateTimeImmutable($utc, new DateTimeZone('UTC')))->setTimezone($zone);
}

function date_ru(?string $utc, string $format = 'long'): string
{
    if ($utc === null || $utc === '') {
        return '';
    }
    $months = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
    $date = local_time($utc);
    $long = $date->format('j') . ' ' . $months[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
    return match ($format) {
        'short' => $date->format('d.m.Y'),
        'full' => $long . ', ' . $date->format('H:i'),
        'stamp' => $date->format('d.m.Y, H:i'),
        'iso' => $date->format('c'),
        default => $long,
    };
}

function role_label(string $role): string
{
    return ['user' => 'Читатель', 'editor' => 'Редактор', 'admin' => 'Администратор'][$role] ?? $role;
}

function is_portrait(array $post): bool
{
    return (int) ($post['cover_height'] ?? 0) > (int) ($post['cover_width'] ?? 0) * 1.1;
}

function bar(float $share): string
{
    $width = max(1, min(100, (int) round($share * 100)));
    return '<svg class="bar" viewBox="0 0 100 4" preserveAspectRatio="none" aria-hidden="true"><rect width="' . $width . '" height="4"/></svg>';
}
