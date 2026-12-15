<?php

declare(strict_types=1);

namespace App\Core;

final class Cache
{
    private const TTL = 600;

    public static function get(string $key): ?string
    {
        $file = self::path($key);
        if ($file === null || !is_file($file)) {
            return null;
        }

        if (filemtime($file) < time() - self::TTL) {
            @unlink($file);

            return null;
        }

        $contents = file_get_contents($file);

        return $contents === false ? null : $contents;
    }

    public static function put(string $key, string $html): void
    {
        $file = self::path($key);
        if ($file === null) {
            return;
        }

        $directory = dirname($file);
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return;
        }

        file_put_contents($file, $html, LOCK_EX);
        @chmod($file, 0664);
    }

    public static function forget(string $key): void
    {
        $file = self::path($key);
        if ($file !== null && is_file($file)) {
            @unlink($file);
        }
    }

    public static function clear(): void
    {
        $directory = self::directory();
        foreach (glob($directory . '/*.html') ?: [] as $file) {
            @unlink($file);
        }
    }

    public static function count(): int
    {
        return count(glob(self::directory() . '/*.html') ?: []);
    }

    private static function path(string $key): ?string
    {
        if (preg_match('~\A[a-z0-9-]{1,100}\z~', $key) !== 1) {
            return null;
        }

        return self::directory() . '/' . $key . '.html';
    }

    private static function directory(): string
    {
        return dirname(__DIR__, 2) . '/storage/cache';
    }
}
