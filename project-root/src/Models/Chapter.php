<?php

declare(strict_types=1);

namespace App\Models;

final class Chapter
{
    private const COURSE_PARTS = [
        1 => ['url' => '/#part-1', 'label' => 'Часть I. Знакомство'],
        2 => ['url' => '/#part-2', 'label' => 'Часть II. Инфраструктура'],
        3 => ['url' => '/#part-3', 'label' => 'Часть III. Продвинутые темы'],
    ];

    private const CHAPTERS = [
        'intro' => [
            'title' => 'Системное администрирование информационно-коммуникативных и операционных систем Windows & Linux',
            'part' => 1,
            'label' => 'Введение в профессию',
            'toc' => [
                ['id' => 'start', 'label' => 'Кто такой системный администратор?'],
                ['id' => 'advice', 'label' => 'Полезный совет новичку'],
                ['id' => 'OS', 'label' => 'Windows и Linux: два мира — одна цель'],
                ['id' => 'end', 'label' => 'Заключение'],
            ],
            'footerLinks' => Page::INTRO_FOOTER_LINKS,
        ],

        'os' => [
            'title' => 'Windows и Linux изнутри — SysAdmin Notes',
            'part' => 1,
            'label' => 'Windows и Linux изнутри',
            'toc' => [
                ['id' => 'architecture', 'label' => 'Архитектура операционных систем'],
                ['id' => 'filesystems', 'label' => 'Файловые системы'],
                ['id' => 'hierarchy', 'label' => 'Файловая иерархия'],
                ['id' => 'package-managers', 'label' => 'Пакетные менеджеры'],
            ],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/intro', 'label' => 'Введение'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'networks' => [
            'title' => 'Сети и протоколы — SysAdmin Notes',
            'part' => 2,
            'label' => 'Сети и протоколы',
            'toc' => [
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
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/os', 'label' => 'ОС'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'tools' => [
            'title' => 'Инструменты, сети и безопасность — продолжение',
            'part' => 2,
            'label' => 'Инструменты и утилиты',
            'toc' => [
                ['id' => 'tools', 'label' => 'Инструменты администратора'],
                ['id' => 'networks', 'label' => 'Сети: база, без которой никуда'],
                ['id' => 'security', 'label' => 'Безопасность'],
                ['id' => 'practice', 'label' => 'Практическое задание'],
            ],
            'footerLinks' => Page::INTRO_FOOTER_LINKS,
        ],

        'security' => [
            'title' => 'Информационная безопасность — SysAdmin Notes',
            'part' => 2,
            'label' => 'Информационная безопасность',
            'toc' => [
                ['id' => 'why-security', 'label' => 'Почему безопасность — это процесс'],
                ['id' => 'threats', 'label' => 'Модель угроз'],
                ['id' => 'firewalls', 'label' => 'Файрволы'],
                ['id' => 'auth', 'label' => 'Аутентификация и доступ'],
                ['id' => 'encryption', 'label' => 'Шифрование'],
                ['id' => 'audit', 'label' => 'Аудит и логирование'],
                ['id' => 'basic-defense', 'label' => 'Базовая защита сервера'],
                ['id' => 'commands', 'label' => 'Практические команды'],
            ],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'backup' => [
            'title' => 'Резервное копирование — SysAdmin Notes',
            'part' => 2,
            'label' => 'Резервное копирование',
            'toc' => [
                ['id' => 'why-backup', 'label' => 'Зачем нужны бэкапы'],
                ['id' => 'rule-3-2-1', 'label' => 'Правило 3-2-1'],
                ['id' => 'backup-types', 'label' => 'Виды резервного копирования'],
                ['id' => 'rpo-rto', 'label' => 'RPO и RTO'],
                ['id' => 'backup-tools', 'label' => 'Инструменты'],
                ['id' => 'bash-script', 'label' => 'Практика: скрипт на bash'],
                ['id' => 'restore', 'label' => 'Восстановление данных'],
                ['id' => 'common-mistakes', 'label' => 'Типичные ошибки'],
            ],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/backup', 'label' => 'Бэкапы'],
                ['url' => '/tools', 'label' => 'Инструменты'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'virtualization' => [
            'title' => 'Виртуализация и контейнеры — SysAdmin Notes',
            'part' => 3,
            'label' => 'Виртуализация и контейнеры',
            'toc' => [
                ['id' => 'intro-virt', 'label' => 'Что такое виртуализация'],
                ['id' => 'hypervisors', 'label' => 'Гипервизоры'],
                ['id' => 'vm-vs-container', 'label' => 'Виртуальная машина vs контейнер'],
                ['id' => 'docker', 'label' => 'Docker: контейнеры для всех'],
                ['id' => 'kubernetes', 'label' => 'Оркестрация: Kubernetes'],
                ['id' => 'usage', 'label' => 'Где это применяется'],
                ['id' => 'practice-tip-virt', 'label' => 'Практический совет'],
            ],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/networks', 'label' => 'Сети'],
                ['url' => '/security', 'label' => 'Безопасность'],
                ['url' => '/virtualization', 'label' => 'Виртуализация'],
                ['url' => '/gallery', 'label' => 'Галерея'],
            ],
        ],

        'automation' => [
            'title' => 'Скриптинг и автоматизация — SysAdmin Notes',
            'part' => 3,
            'label' => 'Скриптинг и автоматизация',
            'toc' => [
                ['id' => 'why-automation', 'label' => 'Зачем автоматизировать'],
                ['id' => 'bash', 'label' => 'Bash: скрипты для Linux'],
                ['id' => 'powershell', 'label' => 'PowerShell: скрипты для Windows'],
                ['id' => 'schedulers', 'label' => 'Планировщики задач'],
                ['id' => 'ansible', 'label' => 'Ansible: управление конфигурациями'],
                ['id' => 'cicd', 'label' => 'CI/CD: автоматизация поставки'],
                ['id' => 'best-practices', 'label' => 'Лучшие практики'],
                ['id' => 'practice-tip-auto', 'label' => 'Практический совет'],
            ],
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/virtualization', 'label' => 'Виртуализация'],
                ['url' => '/automation', 'label' => 'Автоматизация'],
                ['url' => '/gallery', 'label' => 'Галерея'],
                ['url' => '/resources', 'label' => 'Ресурсы'],
            ],
        ],

        'resources' => [
            'title' => 'Полезные ресурсы — SysAdmin Notes',
            'part' => 3,
            'label' => 'Полезные ресурсы',
            'toc' => [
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
            'footerLinks' => [
                ['url' => '/', 'label' => 'Главная'],
                ['url' => '/automation', 'label' => 'Автоматизация'],
                ['url' => '/resources', 'label' => 'Ресурсы'],
                ['url' => '/gallery', 'label' => 'Галерея'],
                ['url' => '/auth', 'label' => 'Вход'],
            ],
        ],
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::CHAPTERS);
    }

    /**
     * @return array{
     *     title: string,
     *     part: int,
     *     label: string,
     *     toc: list<array{id: string, label: string}>,
     *     footerLinks: list<array{url: string, label: string}>
     * }|null
     */
    public static function getChapterData(string $key): ?array
    {
        return self::CHAPTERS[$key] ?? null;
    }

    /** @return array{url: string, label: string} */
    public static function getPartLink(int $part): array
    {
        return self::COURSE_PARTS[$part];
    }
}
