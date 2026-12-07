<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

final class Page
{
    public const HOME_LINK = ['url' => '/', 'label' => 'Главная'];

    private const HOME_FOOTER_LINKS = [
        ['url' => '/intro', 'label' => 'Введение'],
        ['url' => '/networks', 'label' => 'Сети'],
        ['url' => '/security', 'label' => 'Безопасность'],
        ['url' => '/automation', 'label' => 'Автоматизация'],
        ['url' => '/resources', 'label' => 'Ресурсы'],
    ];

    public const INTRO_FOOTER_LINKS = [
        ['url' => '/', 'label' => 'Главная'],
        ['url' => '/intro', 'label' => 'Введение'],
        ['url' => '/tools', 'label' => 'Инструменты'],
        ['url' => '/auth', 'label' => 'Вход'],
    ];

    private const PAGES = [
        'home' => [
            'title' => 'SysAdmin Notes — главная',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ],

        'gallery' => [
            'title' => 'Галерея — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Галерея']],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/intro', 'label' => 'Введение'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'auth' => [
            'title' => 'Вход — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Вход']],
            'footerLinks' => self::INTRO_FOOTER_LINKS,
            'headScripts' => ['/js/auth.js'],
        ],

        'settings' => [
            'title' => 'Настройки — SysAdmin Notes',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ],

        'pdo' => [
            'title' => 'PDO и MySQL — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'PDO']],
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ],

        '404' => [
            'title' => 'Страница не найдена — SysAdmin Notes',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ],
    ];

    /** @return array<string, mixed> */
    public static function getData(string $key): array
    {
        return self::PAGES[$key] ?? throw new InvalidArgumentException('Неизвестная страница: ' . $key);
    }
}
