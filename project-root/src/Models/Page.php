<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

final class Page
{
    public const HOME_LINK = ['url' => '/', 'label' => 'Главная'];

    private const FOOTER_LINKS = [
        ['url' => '/', 'label' => 'Главная'],
        ['url' => '/intro', 'label' => 'Введение'],
        ['url' => '/networks', 'label' => 'Сети'],
        ['url' => '/security', 'label' => 'Безопасность'],
        ['url' => '/automation', 'label' => 'Автоматизация'],
        ['url' => '/forum', 'label' => 'Форум'],
        ['url' => '/resources', 'label' => 'Ресурсы'],
    ];

    private const PAGES = [
        'home' => [
            'title' => 'SysAdmin Notes — курс по системному администрированию',
            'description' => 'Учебный курс по системному администрированию Windows и Linux: сети, безопасность, резервное копирование, виртуализация и автоматизация.',
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'chapter' => [
            'title' => 'Глава — SysAdmin Notes',
            'footerLinks' => self::FOOTER_LINKS,
            'scripts' => ['/js/toc.js', '/js/progress.js', '/js/code-tools.js'],
        ],

        'gallery' => [
            'title' => 'Галерея — SysAdmin Notes',
            'description' => 'Оборудование, схемы сетей и рабочие интерфейсы системного администратора.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Галерея']],
            'footerLinks' => self::FOOTER_LINKS,
            'scripts' => ['/js/gallery.js'],
        ],

        'auth' => [
            'title' => 'Вход и регистрация — SysAdmin Notes',
            'description' => 'Вход в личный кабинет и регистрация на курсе SysAdmin Notes.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Вход']],
            'footerLinks' => self::FOOTER_LINKS,
            'headScripts' => ['/js/auth.js'],
        ],

        'settings' => [
            'title' => 'Настройки — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Настройки']],
            'footerLinks' => self::FOOTER_LINKS,
            'scripts' => ['/js/settings.js'],
        ],

        'forum' => [
            'title' => 'Форум — SysAdmin Notes',
            'description' => 'Обсуждения Linux, Windows, сетей и DevOps.',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Форум']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'thread' => [
            'title' => 'Тема форума — SysAdmin Notes',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/forum', 'label' => 'Форум'],
                ['label' => 'Тема'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'forum_new' => [
            'title' => 'Новая тема — SysAdmin Notes',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/forum', 'label' => 'Форум'],
                ['label' => 'Новая тема'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'admin' => [
            'title' => 'Админка — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Админка']],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'admin_chapter' => [
            'title' => 'Редактор главы — SysAdmin Notes',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/admin', 'label' => 'Админка'],
                ['label' => 'Глава'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        'pdo' => [
            'title' => 'PDO и MySQL — SysAdmin Notes',
            'breadcrumbs' => [
                self::HOME_LINK,
                ['url' => '/settings?tab=developer', 'label' => 'Для разработчика'],
                ['label' => 'PDO'],
            ],
            'footerLinks' => self::FOOTER_LINKS,
        ],

        '404' => [
            'title' => 'Страница не найдена — SysAdmin Notes',
            'footerLinks' => self::FOOTER_LINKS,
        ],
    ];

    public static function getData(string $key): array
    {
        return self::PAGES[$key] ?? throw new InvalidArgumentException('Неизвестная страница: ' . $key);
    }
}
