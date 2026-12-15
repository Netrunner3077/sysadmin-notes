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
$currentBoard = $selectedBoard['slug'] ?? '';
?>
<section class="hero forum-hero">
    <p class="chapter-eyebrow">Сообщество</p>
    <h1 class="hero-title">Форум</h1>
    <p class="hero-subtitle">
        Вопросы по Linux, Windows, сетям и DevOps. Делитесь опытом,
        разбирайте ошибки и помогайте другим участникам курса.
    </p>
    <div class="hero-actions">
        <a class="btn btn-primary" href="/forum/new<?= $currentBoard !== '' ? '?board=' . $escape(rawurlencode($currentBoard)) : '' ?>">Создать тему</a>
        <?php if (!Auth::check()): ?>
            <a class="btn btn-secondary" href="/auth">Войти для ответа</a>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <h2 class="section-title">Разделы</h2>
    <div class="board-grid">
        <a class="board-card<?= $selectedBoard === null ? ' is-active' : '' ?>" href="/forum">
            <h3 class="board-title">Все разделы</h3>
            <p class="board-text">Все темы форума в одном списке.</p>
        </a>
        <?php foreach ($boards as $board): ?>
            <a class="board-card<?= $currentBoard === $board['slug'] ? ' is-active' : '' ?>"
                href="/forum?board=<?= $escape(rawurlencode((string) $board['slug'])) ?>">
                <h3 class="board-title"><?= $escape($board['title']) ?></h3>
                <p class="board-text"><?= $escape($board['description'] ?? '') ?></p>
                <p class="board-counts">
                    Тем: <?= (int) $board['threads_count'] ?> &middot;
                    Сообщений: <?= (int) $board['posts_count'] ?>
                </p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="section-heading-row">
        <h2 class="section-title"><?= $selectedBoard !== null ? $escape($selectedBoard['title']) : 'Последние темы' ?></h2>
        <span class="section-heading-meta">Тем: <?= count($threads) ?></span>
    </div>

    <?php if ($threads === []): ?>
        <p class="section-text">В этом разделе пока нет тем.</p>
        <a class="btn btn-primary" href="/forum/new">Создать первую тему</a>
    <?php else: ?>
        <div class="thread-list">
            <?php foreach ($threads as $thread): ?>
                <article class="thread-row">
                    <div class="thread-main">
                        <div class="thread-badges">
                            <?php if ((int) $thread['is_pinned'] === 1): ?>
                                <span class="badge badge-accent">Закреплено</span>
                            <?php endif; ?>
                            <?php if ($thread['locked_at'] !== null): ?>
                                <span class="badge">Закрыто</span>
                            <?php endif; ?>
                            <span class="badge badge-muted"><?= $escape($thread['board_title']) ?></span>
                        </div>
                        <h3 class="thread-title">
                            <a href="/forum/thread/<?= (int) $thread['id'] ?>"><?= $escape($thread['title']) ?></a>
                        </h3>
                        <p class="thread-meta">
                            Автор: <?= $escape($thread['name'] ?? 'Удалённый пользователь') ?>
                            &middot; <?= $escape($formatDate($thread['created_at'])) ?>
                            <?php if ($thread['last_post_at'] !== null): ?>
                                &middot; последний ответ <?= $escape($formatDate($thread['last_post_at'])) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="thread-stats">
                        <span><strong><?= (int) $thread['posts_count'] ?></strong> ответов</span>
                        <span><strong><?= (int) $thread['views_count'] ?></strong> просмотров</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
