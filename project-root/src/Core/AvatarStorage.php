<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class AvatarStorage
{
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const MIME_BY_EXTENSION = [
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
    ];

    public static function store(array $file, int $userId): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Не удалось загрузить файл.');
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size < 1 || $size > 2 * 1024 * 1024) {
            throw new RuntimeException('Размер аватара должен быть до 2 МБ.');
        }

        $temporary = (string) ($file['tmp_name'] ?? '');
        if ($temporary === '' || !is_uploaded_file($temporary)) {
            throw new RuntimeException('Некорректный временный файл.');
        }

        $info = getimagesize($temporary);
        $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
        if (!isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Поддерживаются только JPEG, PNG и WebP.');
        }

        $directory = self::directory();
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Не удалось создать каталог для аватаров.');
        }

        $file = 'u' . $userId . '-' . bin2hex(random_bytes(8)) . '.' . self::ALLOWED[$mime];
        $target = $directory . '/' . $file;
        if (!move_uploaded_file($temporary, $target)) {
            throw new RuntimeException('Не удалось сохранить аватар.');
        }

        @chmod($target, 0664);

        return '/avatar/' . $file;
    }

    public static function delete(?string $avatarPath): void
    {
        if ($avatarPath === null || !str_starts_with($avatarPath, '/avatar/')) {
            return;
        }

        $file = basename($avatarPath);
        $path = self::absolutePath($file);
        if ($path !== null) {
            @unlink($path);
        }
    }

    public static function absolutePath(string $file): ?string
    {
        if (preg_match('~\A[a-z0-9][a-z0-9.-]*\.(?:jpg|png|webp)\z~', $file) !== 1) {
            return null;
        }

        $path = self::directory() . '/' . $file;

        return is_file($path) ? $path : null;
    }

    public static function mime(string $file): string
    {
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        return self::MIME_BY_EXTENSION[$extension] ?? 'application/octet-stream';
    }

    private static function directory(): string
    {
        return dirname(__DIR__, 2) . '/storage/uploads/avatars';
    }
}
