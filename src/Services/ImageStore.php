<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use finfo;

final class ImageStore
{
    public static function fromUpload(array $file): array
    {
        $limit = (int) Config::get('upload.max_bytes');
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            throw new UploadException('Файл больше ' . self::megabytes($limit) . ' МБ');
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new UploadException('Не удалось загрузить файл, попробуйте ещё раз');
        }
        $source = (string) ($file['tmp_name'] ?? '');
        if ($source === '' || !is_uploaded_file($source)) {
            throw new UploadException('Не удалось загрузить файл, попробуйте ещё раз');
        }
        $size = filesize($source);
        if ($size === false || $size === 0) {
            throw new UploadException('Файл пустой');
        }
        if ($size > $limit) {
            throw new UploadException('Файл больше ' . self::megabytes($limit) . ' МБ');
        }
        return self::store($source, 'covers', true);
    }

    public static function fromFile(string $source, string $folder): array
    {
        return self::store($source, $folder, false);
    }

    public static function delete(?string ...$paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            if (!str_starts_with($path, 'uploads/') || str_contains($path, '..')) {
                continue;
            }
            $file = BASE_PATH . '/public/' . $path;
            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    public static function megabytes(int $bytes): string
    {
        return rtrim(rtrim(number_format($bytes / 1048576, 1, ',', ''), '0'), ',');
    }

    private static function store(string $source, string $folder, bool $uploaded): array
    {
        $types = Config::get('upload.mime');
        $mime = (string) (new finfo(FILEINFO_MIME_TYPE))->file($source);
        if (!isset($types[$mime])) {
            throw new UploadException('Допустимы только изображения JPEG, PNG и WebP');
        }
        $info = @getimagesize($source);
        if ($info === false || ($info['mime'] ?? '') !== $mime) {
            throw new UploadException('Файл повреждён или не является изображением');
        }
        [$width, $height] = $info;
        $min = (int) Config::get('upload.min_side');
        $max = (int) Config::get('upload.max_side');
        if ($width < $min || $height < $min) {
            throw new UploadException('Изображение слишком маленькое: нужно не меньше ' . $min . ' пикселей по каждой стороне');
        }
        if ($width > $max || $height > $max) {
            throw new UploadException('Изображение слишком большое: не больше ' . $max . ' пикселей по каждой стороне');
        }

        $directory = 'uploads/' . $folder . '/' . gmdate('Y/m');
        $absolute = BASE_PATH . '/public/' . $directory;
        if (!is_dir($absolute) && !mkdir($absolute, 0775, true) && !is_dir($absolute)) {
            throw new UploadException('Не удалось сохранить файл на сервере');
        }
        $name = bin2hex(random_bytes(16));
        $path = $directory . '/' . $name . '.' . $types[$mime];
        $target = BASE_PATH . '/public/' . $path;
        $moved = $uploaded ? move_uploaded_file($source, $target) : rename($source, $target);
        if (!$moved) {
            throw new UploadException('Не удалось сохранить файл на сервере');
        }
        chmod($target, 0644);

        $orientation = self::orientation($target, $mime);
        $thumb = self::thumb($target, $mime, $width, $height, $orientation, $directory . '/' . $name . '_thumb.jpg');
        if ($orientation >= 5) {
            [$width, $height] = [$height, $width];
        }
        return ['path' => $path, 'thumb' => $thumb ?? $path, 'width' => $width, 'height' => $height];
    }

    private static function orientation(string $file, string $mime): int
    {
        if ($mime !== 'image/jpeg' || !function_exists('exif_read_data')) {
            return 1;
        }
        $exif = @exif_read_data($file);
        return is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
    }

    private static function thumb(string $file, string $mime, int $width, int $height, int $orientation, string $path): ?string
    {
        $target = (int) Config::get('upload.thumb_width');
        $loader = [
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp',
        ][$mime];
        if (
            !function_exists($loader)
            || !function_exists('imagejpeg')
            || $width <= $target
            || $width * $height > (int) Config::get('upload.thumb_max_pixels')
        ) {
            return null;
        }
        $image = @$loader($file);
        if ($image === false) {
            return null;
        }
        $rotation = [3 => 180, 6 => 270, 8 => 90][$orientation] ?? 0;
        if ($rotation !== 0) {
            $rotated = imagerotate($image, $rotation, 0);
            if ($rotated !== false) {
                imagedestroy($image);
                $image = $rotated;
                $width = imagesx($image);
                $height = imagesy($image);
            }
        }
        $thumbHeight = max(1, (int) round($height * $target / $width));
        $canvas = imagecreatetruecolor($target, $thumbHeight);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $target, $thumbHeight, $width, $height);
        $saved = imagejpeg($canvas, BASE_PATH . '/public/' . $path, 82);
        imagedestroy($image);
        imagedestroy($canvas);
        return $saved ? $path : null;
    }
}
