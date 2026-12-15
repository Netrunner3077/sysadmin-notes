<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$tabs = [
    'profile' => 'Профиль',
    'security' => 'Безопасность',
    'developer' => 'Для разработчика',
];
$avatar = $user['avatar_path'] !== null ? (string) $user['avatar_path'] : '';
$initial = mb_substr((string) $user['name'], 0, 1, 'UTF-8');
?>
<section class="section settings-section">
    <h1 class="section-title">Настройки</h1>
    <p class="section-text">
        Управляйте профилем, аватаром, данными входа и параметрами разработки.
    </p>

    <div class="settings-appearance">
        <div class="settings-appearance-text">
            <h2 class="settings-appearance-title">Цветовая тема</h2>
            <p class="form-help">Выбор сохраняется в этом браузере.</p>
        </div>
        <div class="form-group">
            <label class="form-label" for="theme-select">Оформление</label>
            <select class="form-input" id="theme-select" disabled>
                <option value="system">Тема ОС</option>
                <option value="light">Светлая</option>
                <option value="dark">Тёмная</option>
            </select>
        </div>
    </div>

    <nav class="settings-tabs" aria-label="Разделы настроек">
        <?php foreach ($tabs as $key => $label): ?>
            <a class="settings-tab<?= $tab === $key ? ' is-active' : '' ?>"
                href="/settings?tab=<?= $escape($key) ?>"
                <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= $escape($label) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if ($tab === 'profile'): ?>
        <div class="settings-grid">
            <form class="form settings-form" action="/settings/profile" method="post" enctype="multipart/form-data">
                <?= Auth::csrfField() ?>
                <div class="avatar-editor">
                    <?php if ($avatar !== ''): ?>
                        <img class="avatar-preview" src="<?= $escape($avatar) ?>" alt="Текущий аватар" width="96" height="96" loading="lazy" decoding="async" data-avatar-preview>
                    <?php else: ?>
                        <span class="avatar-preview avatar-preview-fallback" aria-hidden="true" data-avatar-preview><?= $escape($initial) ?></span>
                    <?php endif; ?>
                    <div class="avatar-controls">
                        <label class="form-label" for="avatar">Аватар</label>
                        <input class="form-input form-file" type="file" id="avatar" name="avatar"
                            accept="image/jpeg,image/png,image/webp">
                        <span class="form-help">JPEG, PNG или WebP, до 2 МБ. Квадратное изображение выглядит лучше.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="settings-username">Логин</label>
                    <input class="form-input" type="text" id="settings-username" name="username"
                        value="<?= $escape($user['username']) ?>" minlength="3" maxlength="30"
                        pattern="[a-z0-9_]{3,30}" autocomplete="username" required>
                    <span class="form-help">Используется для входа вместе с email.</span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="settings-name">Никнейм</label>
                    <input class="form-input" type="text" id="settings-name" name="name"
                        value="<?= $escape($user['name']) ?>" minlength="2" maxlength="100"
                        autocomplete="nickname" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="settings-email">Email</label>
                    <input class="form-input" type="email" id="settings-email" name="email"
                        value="<?= $escape($user['email']) ?>" autocomplete="email" required>
                    <?php if ($user['email_verified_at'] === null): ?>
                        <span class="form-help">Email пока не подтверждён. При изменении адреса подтверждение сбрасывается.</span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="settings-bio">О себе</label>
                    <textarea class="form-input form-textarea" id="settings-bio" name="bio" rows="4"
                        maxlength="500" placeholder="Коротко о вашем опыте"><?= $escape($user['bio'] ?? '') ?></textarea>
                </div>

                <button class="btn btn-primary form-submit" type="submit">Сохранить профиль</button>
            </form>

            <aside class="settings-sidebar">
                <div class="card">
                    <h2 class="card-title">Аккаунт</h2>
                    <dl class="meta-list">
                        <dt>Роль</dt>
                        <dd><?= $escape($user['role']) ?></dd>
                        <dt>Регистрация</dt>
                        <dd><?= $escape(date('d.m.Y', strtotime((string) $user['created_at'] . ' UTC'))) ?></dd>
                        <dt>Последний вход</dt>
                        <dd><?= $user['last_login_at'] !== null ? $escape(date('d.m.Y H:i', strtotime((string) $user['last_login_at'] . ' UTC'))) : '—' ?></dd>
                    </dl>
                </div>

                <?php if ($avatar !== ''): ?>
                    <form class="form" action="/settings/avatar/delete" method="post">
                        <?= Auth::csrfField() ?>
                        <button class="btn btn-secondary" type="submit">Удалить аватар</button>
                    </form>
                <?php endif; ?>
            </aside>
        </div>
    <?php elseif ($tab === 'security'): ?>
        <form class="form settings-form" action="/settings/password" method="post">
            <?= Auth::csrfField() ?>
            <div class="form-group">
                <label class="form-label" for="current-password">Текущий пароль</label>
                <input class="form-input" type="password" id="current-password" name="current_password"
                    autocomplete="current-password" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="new-password">Новый пароль</label>
                <input class="form-input" type="password" id="new-password" name="password"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
                <span class="form-help">Минимум 8 символов, хотя бы одна буква и одна цифра.</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="password-confirmation">Повторите новый пароль</label>
                <input class="form-input" type="password" id="password-confirmation" name="password_confirmation"
                    autocomplete="new-password" minlength="8" maxlength="72" required>
            </div>
            <button class="btn btn-primary form-submit" type="submit">Изменить пароль</button>
        </form>
    <?php else: ?>
        <div class="developer-panel">
            <div class="cards">
                <?php foreach ([
                    'users' => 'Пользователи',
                    'chapters' => 'Главы',
                    'threads' => 'Темы форума',
                    'posts' => 'Сообщения',
                    'comments' => 'Комментарии к постам',
                    'chapter_comments' => 'Комментарии к главам',
                ] as $key => $label): ?>
                    <article class="card">
                        <h2 class="card-title"><?= $escape($stats[$key] ?? 0) ?></h2>
                        <p class="card-text"><?= $escape($label) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="card">
                <h2 class="card-title">Диагностика</h2>
                <ul class="skills-list">
                    <li class="skills-item"><a class="doc-link" href="/pdo">PDO и данные MySQL</a></li>
                    <li class="skills-item"><a class="doc-link" href="/sitemap.xml">Динамический sitemap.xml</a></li>
                    <li class="skills-item">Файлов кэша: <?= $escape($cacheCount) ?> (TTL 600 секунд)</li>
                    <li class="skills-item">Каталог кэша: <code>storage/cache</code></li>
                </ul>

                <?php if (Auth::isAdmin()): ?>
                    <form class="form" action="/settings/cache/clear" method="post">
                        <?= Auth::csrfField() ?>
                        <button class="btn btn-secondary" type="submit">Очистить кэш страниц</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
