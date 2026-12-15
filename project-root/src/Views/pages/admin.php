<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$formatDate = static function (?string $value): string {
    if ($value === null || $value === '') {
        return '';
    }
    $timestamp = strtotime($value . ' UTC');

    return $timestamp === false ? '' : date('d.m.Y H:i', $timestamp);
};
?>
<section class="hero admin-hero">
    <p class="chapter-eyebrow">Панель управления</p>
    <h1 class="hero-title">Админка</h1>
    <p class="hero-subtitle">
        Управляйте главами, Markdown-контентом и разделами форума.
        Изменения сразу попадают в базу данных и сбрасывают кэш страниц.
    </p>
    <div class="hero-actions">
        <a class="btn btn-primary" href="/admin/chapter/new">Новая глава</a>
        <a class="btn btn-secondary" href="/forum">Открыть форум</a>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Сводка</h2>
    <div class="cards">
        <?php foreach ([
            'users' => 'Пользователи',
            'chapters' => 'Главы',
            'threads' => 'Темы форума',
            'posts' => 'Сообщения форума',
            'chapter_comments' => 'Комментарии к главам',
        ] as $key => $label): ?>
            <article class="card">
                <h3 class="card-title"><?= $escape($stats[$key] ?? 0) ?></h3>
                <p class="card-text"><?= $escape($label) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="section-heading-row">
        <h2 class="section-title">Главы</h2>
        <a class="doc-link" href="/admin/chapter/new">Добавить главу &rarr;</a>
    </div>

    <div class="table-scroll">
        <table class="compare-table admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Глава</th>
                    <th>Часть</th>
                    <th>Порядок</th>
                    <th>Статус</th>
                    <th>Комментарии</th>
                    <th>Обновлена</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chapters as $chapter): ?>
                    <tr>
                        <td><?= (int) $chapter['id'] ?></td>
                        <td>
                            <strong><?= $escape($chapter['label']) ?></strong><br>
                            <span class="table-muted">/<?= $escape($chapter['slug']) ?></span>
                        </td>
                        <td><?= (int) $chapter['part'] ?></td>
                        <td><?= (int) $chapter['sort_order'] ?></td>
                        <td>
                            <?php if ($chapter['published_at'] !== null): ?>
                                <span class="badge badge-success">Опубликована</span>
                            <?php else: ?>
                                <span class="badge badge-muted">Черновик</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $chapter['comments_count'] ?></td>
                        <td><?= $escape($formatDate($chapter['updated_at'] ?? null)) ?></td>
                        <td>
                            <a class="doc-link" href="/admin/chapter/<?= (int) $chapter['id'] ?>">Изменить</a>
                            <br>
                            <a class="doc-link" href="/<?= $escape($chapter['slug']) ?>" target="_blank" rel="noopener noreferrer">Открыть</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section" id="boards">
    <h2 class="section-title">Разделы форума</h2>

    <div class="table-scroll">
        <table class="compare-table admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Раздел</th>
                    <th>Slug</th>
                    <th>Тем</th>
                    <th>Сообщений</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($boards as $board): ?>
                    <tr>
                        <td><?= (int) $board['id'] ?></td>
                        <td>
                            <strong><?= $escape($board['title']) ?></strong><br>
                            <span class="table-muted"><?= $escape($board['description'] ?? '') ?></span>
                        </td>
                        <td><code><?= $escape($board['slug']) ?></code></td>
                        <td><?= (int) $board['threads_count'] ?></td>
                        <td><?= (int) $board['posts_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3 class="subsection-title">Новый раздел</h3>
    <form class="form admin-form" action="/admin/board" method="post">
        <?= Auth::csrfField() ?>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="board-title">Название</label>
                <input class="form-input" type="text" id="board-title" name="title"
                    minlength="2" maxlength="100" required placeholder="Например, Общие вопросы">
            </div>
            <div class="form-group">
                <label class="form-label" for="board-slug">Slug</label>
                <input class="form-input" type="text" id="board-slug" name="slug"
                    maxlength="100" pattern="[a-z0-9-]{1,100}" placeholder="general">
                <span class="form-help">Можно оставить пустым — сгенерируется из названия.</span>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="board-description">Описание</label>
            <textarea class="form-input form-textarea" id="board-description" name="description" rows="3" maxlength="500"></textarea>
        </div>
        <div class="form-group form-group-narrow">
            <label class="form-label" for="board-sort">Порядок</label>
            <input class="form-input" type="number" id="board-sort" name="sort_order" min="0" max="999" value="0">
        </div>
        <button class="btn btn-primary form-submit" type="submit">Создать раздел</button>
    </form>
</section>
