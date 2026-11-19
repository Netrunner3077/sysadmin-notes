<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = []): void
    {
        ob_start();
        try {
            self::includeTemplate('pages/' . $template, $data);
            $content = ob_get_contents();
        } finally {
            ob_end_clean();
        }

        self::includeTemplate('layout', ['content' => $content] + $data);
    }

    /** @param array<string, mixed> $data */
    public static function partial(string $template, array $data = []): void
    {
        self::includeTemplate('partials/' . $template, $data);
    }

    /** @param array<string, mixed> $data */
    private static function includeTemplate(string $template, array $data): void
    {
        if (!preg_match('~\A[a-z0-9_-]+(?:/[a-z0-9_-]+)*\z~', $template)) {
            throw new RuntimeException('Некорректное имя шаблона.');
        }

        $file = dirname(__DIR__) . '/Views/' . $template . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('Шаблон не найден: ' . $template);
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}
