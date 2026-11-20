<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class PageController
{
    private const HOME_LINK = ['url' => '/', 'label' => 'Главная'];

    private const COURSE_PARTS = [
        1 => ['url' => '/#part-1', 'label' => 'Часть I. Знакомство'],
        2 => ['url' => '/#part-2', 'label' => 'Часть II. Инфраструктура'],
        3 => ['url' => '/#part-3', 'label' => 'Часть III. Продвинутые темы'],
    ];

    private const HOME_FOOTER_LINKS = [
        ['url' => '/intro', 'label' => 'Введение'],
        ['url' => '/networks', 'label' => 'Сети'],
        ['url' => '/security', 'label' => 'Безопасность'],
        ['url' => '/automation', 'label' => 'Автоматизация'],
        ['url' => '/resources', 'label' => 'Ресурсы'],
    ];

    private const INTRO_FOOTER_LINKS = [
        ['url' => '/', 'label' => 'Главная'],
        ['url' => '/intro', 'label' => 'Введение'],
        ['url' => '/tools', 'label' => 'Инструменты'],
        ['url' => '/auth', 'label' => 'Вход'],
    ];

    public function home(): void
    {
        View::render('home', [
            'title' => 'SysAdmin Notes — главная',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ]);
    }

    public function intro(): void
    {
        $this->renderChapter(
            'intro',
            'Системное администрирование информационно-коммуникативных и операционных систем Windows & Linux',
            1,
            'Введение в профессию',
            [
                ['id' => 'start', 'label' => 'Кто такой системный администратор?'],
                ['id' => 'advice', 'label' => 'Полезный совет новичку'],
                ['id' => 'OS', 'label' => 'Windows и Linux: два мира — одна цель'],
                ['id' => 'end', 'label' => 'Заключение'],
            ],
            self::INTRO_FOOTER_LINKS,
        );
    }

    public function os(): void
    {
        $this->renderChapter(
            'os',
            'Windows и Linux изнутри — SysAdmin Notes',
            1,
            'Windows и Linux изнутри',
            [
                ['id' => 'architecture', 'label' => 'Архитектура операционных систем'],
                ['id' => 'filesystems', 'label' => 'Файловые системы'],
                ['id' => 'hierarchy', 'label' => 'Файловая иерархия'],
                ['id' => 'package-managers', 'label' => 'Пакетные менеджеры'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/intro', 'label' => 'Введение'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        );
    }

    public function networks(): void
    {
        $this->renderChapter(
            'networks',
            'Сети и протоколы — SysAdmin Notes',
            2,
            'Сети и протоколы',
            [
                ['id' => 'why-networks', 'label' => 'Зачем сисадмину сети'],
                ['id' => 'osi-model', 'label' => 'Модель OSI'],
                ['id' => 'tcp-ip', 'label' => 'Стек TCP/IP'],
                ['id' => 'ip-addressing', 'label' => 'IP-адресация'],
                ['id' => 'protocols', 'label' => 'Ключевые протоколы'],
                ['id' => 'routing', 'label' => 'Маршрутизация'],
                ['id' => 'services', 'label' => 'Службы сети'],
                ['id' => 'diagnostics', 'label' => 'Диагностика сети'],
                ['id' => 'practice-tip', 'label' => 'Практический совет'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/os', 'label' => 'ОС'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        );
    }

    public function tools(): void
    {
        $this->renderChapter(
            'tools',
            'Инструменты, сети и безопасность — продолжение',
            2,
            'Инструменты и утилиты',
            [
                ['id' => 'tools', 'label' => 'Инструменты администратора'],
                ['id' => 'networks', 'label' => 'Сети: база, без которой никуда'],
                ['id' => 'security', 'label' => 'Безопасность'],
                ['id' => 'practice', 'label' => 'Практическое задание'],
            ],
            self::INTRO_FOOTER_LINKS,
        );
    }

    public function security(): void
    {
        $this->renderChapter(
            'security',
            'Информационная безопасность — SysAdmin Notes',
            2,
            'Информационная безопасность',
            [
                ['id' => 'why-security', 'label' => 'Почему безопасность — это процесс'],
                ['id' => 'threats', 'label' => 'Модель угроз'],
                ['id' => 'firewalls', 'label' => 'Файрволы'],
                ['id' => 'auth', 'label' => 'Аутентификация и доступ'],
                ['id' => 'encryption', 'label' => 'Шифрование'],
                ['id' => 'audit', 'label' => 'Аудит и логирование'],
                ['id' => 'basic-defense', 'label' => 'Базовая защита сервера'],
                ['id' => 'commands', 'label' => 'Практические команды'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        );
    }

    public function backup(): void
    {
        $this->renderChapter(
            'backup',
            'Резервное копирование — SysAdmin Notes',
            2,
            'Резервное копирование',
            [
                ['id' => 'why-backup', 'label' => 'Зачем нужны бэкапы'],
                ['id' => 'rule-3-2-1', 'label' => 'Правило 3-2-1'],
                ['id' => 'backup-types', 'label' => 'Виды резервного копирования'],
                ['id' => 'rpo-rto', 'label' => 'RPO и RTO'],
                ['id' => 'backup-tools', 'label' => 'Инструменты'],
                ['id' => 'bash-script', 'label' => 'Практика: скрипт на bash'],
                ['id' => 'restore', 'label' => 'Восстановление данных'],
                ['id' => 'common-mistakes', 'label' => 'Типичные ошибки'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/backup', 'label' => 'Бэкапы'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        );
    }

    public function virtualization(): void
    {
        $this->renderChapter(
            'virtualization',
            'Виртуализация и контейнеры — SysAdmin Notes',
            3,
            'Виртуализация и контейнеры',
            [
                ['id' => 'intro-virt', 'label' => 'Что такое виртуализация'],
                ['id' => 'hypervisors', 'label' => 'Гипервизоры'],
                ['id' => 'vm-vs-container', 'label' => 'Виртуальная машина vs контейнер'],
                ['id' => 'docker', 'label' => 'Docker: контейнеры для всех'],
                ['id' => 'kubernetes', 'label' => 'Оркестрация: Kubernetes'],
                ['id' => 'usage', 'label' => 'Где это применяется'],
                ['id' => 'practice-tip-virt', 'label' => 'Практический совет'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/virtualization', 'label' => 'Виртуализация'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        );
    }

    public function automation(): void
    {
        $this->renderChapter(
            'automation',
            'Скриптинг и автоматизация — SysAdmin Notes',
            3,
            'Скриптинг и автоматизация',
            [
                ['id' => 'why-automation', 'label' => 'Зачем автоматизировать'],
                ['id' => 'bash', 'label' => 'Bash: скрипты для Linux'],
                ['id' => 'powershell', 'label' => 'PowerShell: скрипты для Windows'],
                ['id' => 'schedulers', 'label' => 'Планировщики задач'],
                ['id' => 'ansible', 'label' => 'Ansible: управление конфигурациями'],
                ['id' => 'cicd', 'label' => 'CI/CD: автоматизация поставки'],
                ['id' => 'best-practices', 'label' => 'Лучшие практики'],
                ['id' => 'practice-tip-auto', 'label' => 'Практический совет'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/virtualization', 'label' => 'Виртуализация'],
                ['url' => '/automation', 'label' => 'Автоматизация'],
                ['url' => '/gallery', 'label' => 'Галерея'],
                ['url' => '/resources', 'label' => 'Ресурсы'],
            ],
        );
    }

    public function resources(): void
    {
        $this->renderChapter(
            'resources',
            'Полезные ресурсы — SysAdmin Notes',
            3,
            'Полезные ресурсы',
            [
                ['id' => 'getting-started', 'label' => 'С чего начать'],
                ['id' => 'books', 'label' => 'Книги'],
                ['id' => 'courses', 'label' => 'Онлайн-курсы и платформы'],
                ['id' => 'docs', 'label' => 'Официальная документация'],
                ['id' => 'communities', 'label' => 'Сообщества и форумы'],
                ['id' => 'practice-grounds', 'label' => 'Практические площадки'],
                ['id' => 'certifications', 'label' => 'Профессиональные сертификации'],
                ['id' => 'glossary', 'label' => 'Словарь терминов'],
                ['id' => 'course-end', 'label' => 'Завершение курса'],
            ],
            [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/automation', 'label' => 'Автоматизация'],
                ['url' => '/resources', 'label' => 'Ресурсы'],
                ['url' => '/gallery', 'label' => 'Галерея'],
                ['url' => '/auth', 'label' => 'Вход'],
            ],
        );
    }

    public function gallery(): void
    {
        View::render('gallery', [
            'title' => 'Галерея — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Галерея']],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/intro', 'label' => 'Введение'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ]);
    }

    public function auth(): void
    {
        View::render('auth', [
            'title' => 'Вход — SysAdmin Notes',
            'breadcrumbs' => [self::HOME_LINK, ['label' => 'Вход']],
            'footerLinks' => self::INTRO_FOOTER_LINKS,
            'headScripts' => ['/js/auth.js'],
        ]);
    }

    public function settings(): void
    {
        View::render('settings', [
            'title' => 'Настройки — SysAdmin Notes',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ]);
    }

    public function notFound(): void
    {
        View::render('404', [
            'title' => 'Страница не найдена — SysAdmin Notes',
            'footerLinks' => self::HOME_FOOTER_LINKS,
        ]);
    }

    /**
     * @param list<array{id: string, label: string}> $toc
     * @param list<array{url: string, label: string}> $footerLinks
     */
    private function renderChapter(
        string $template,
        string $title,
        int $part,
        string $label,
        array $toc,
        array $footerLinks,
    ): void {
        View::render($template, [
            'title' => $title,
            'breadcrumbs' => [self::HOME_LINK, self::COURSE_PARTS[$part], ['label' => $label]],
            'toc' => $toc,
            'footerLinks' => $footerLinks,
            'scripts' => ['/js/toc.js'],
        ]);
    }
}
