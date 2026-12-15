<?php

use App\Core\Auth;
use App\Core\Str;

$user = Auth::user();
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$role = $user !== null ? (string) ($user['role'] ?? '') : '';
$avatarPath = $user !== null && is_string($user['avatar_path'] ?? null)
    ? (string) $user['avatar_path']
    : '';
$initial = $user !== null ? mb_substr((string) $user['name'], 0, 1, 'UTF-8') : '';
?>
<header class="site-header">
    <div class="container">
        <a class="logo" href="/">
            <span class="logo-mark">SA</span>
            <span class="logo-text">SysAdmin Notes</span>
        </a>

        <button class="burger" type="button" aria-label="Меню" aria-controls="main-nav" aria-expanded="false" hidden>
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="Основная навигация">
            <ul class="nav-list">
                <li class="nav-item"><a class="nav-link" href="/">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="/intro">Введение</a></li>
                <li class="nav-item"><a class="nav-link" href="/os">ОС</a></li>
                <li class="nav-item"><a class="nav-link" href="/networks">Сети</a></li>
                <li class="nav-item"><a class="nav-link" href="/tools">Инструменты</a></li>
                <li class="nav-item"><a class="nav-link" href="/security">Безопасность</a></li>
                <li class="nav-item"><a class="nav-link" href="/forum">Форум</a></li>
                <li class="nav-item nav-item-dropdown">
                    <button class="nav-link nav-link-dropdown" type="button" aria-controls="more-links"
                        aria-expanded="false" hidden>
                        Ещё <span class="dropdown-arrow" aria-hidden="true">&dtrif;</span>
                    </button>
                    <ul class="dropdown-menu" id="more-links">
                        <li><a class="dropdown-link" href="/backup">Резервное копирование</a></li>
                        <li><a class="dropdown-link" href="/virtualization">Виртуализация</a></li>
                        <li><a class="dropdown-link" href="/automation">Автоматизация</a></li>
                        <li><a class="dropdown-link" href="/resources">Ресурсы</a></li>
                        <li><a class="dropdown-link" href="/gallery">Галерея</a></li>
                    </ul>
                </li>
                <?php if ($user !== null): ?>
                    <li class="nav-item nav-item-dropdown nav-item-user">
                        <button class="nav-avatar-button" type="button" aria-controls="user-menu"
                            aria-expanded="false" aria-haspopup="true"
                            aria-label="<?= $escape('Меню пользователя: ' . $user['name']) ?>" hidden>
                            <?php if ($avatarPath !== ''): ?>
                                <img class="nav-avatar" src="<?= $escape($avatarPath) ?>" alt="" width="36"
                                    height="36" loading="lazy" decoding="async">
                            <?php else: ?>
                                <span class="nav-avatar nav-avatar-fallback" aria-hidden="true"><?= $escape($initial) ?></span>
                            <?php endif; ?>
                            <span class="dropdown-arrow" aria-hidden="true">&dtrif;</span>
                        </button>
                        <ul class="dropdown-menu user-menu" id="user-menu">
                            <li class="user-menu-header">
                                <span class="user-menu-name"><?= $escape(Str::limit((string) $user['name'], 40)) ?></span>
                                <span class="user-menu-meta">@<?= $escape($user['username']) ?></span>
                            </li>
                            <li><a class="dropdown-link" href="/settings">Настройки</a></li>
                            <?php if ($role === 'admin'): ?>
                                <li><a class="dropdown-link" href="/admin">Админка</a></li>
                            <?php endif; ?>
                            <li>
                                <form class="nav-logout" action="/auth/logout" method="post">
                                    <?= Auth::csrfField() ?>
                                    <button class="dropdown-link nav-link-button" type="submit">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/auth">Вход</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
