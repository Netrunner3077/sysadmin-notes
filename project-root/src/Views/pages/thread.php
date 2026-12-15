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
<section class="hero thread-hero">
    <p class="chapter-eyebrow"><?= $escape($thread['board_title']) ?></p>
    <h1 class="hero-title"><?= $escape($thread['title']) ?></h1>
    <div class="chapter-meta">
        <?php if ((int) $thread['is_pinned'] === 1): ?>
            <span class="badge badge-accent">Закреплено</span>
        <?php endif; ?>
        <?php if ($thread['locked_at'] !== null): ?>
            <span class="badge">Закрыто</span>
        <?php endif; ?>
        <span class="chapter-meta-item">Автор: <?= $escape($thread['name'] ?? 'Удалённый пользователь') ?></span>
        <span class="chapter-meta-item">Ответов: <?= (int) $thread['posts_count'] ?></span>
        <span class="chapter-meta-item">Просмотров: <?= (int) $thread['views_count'] ?></span>
    </div>
    <div class="hero-actions">
        <a class="btn btn-secondary" href="/forum">К списку тем</a>
        <a class="btn btn-secondary" href="/forum?board=<?= $escape(rawurlencode((string) $thread['board_slug'])) ?>">К разделу</a>
    </div>
</section>

<section class="section" id="posts">
    <div class="post-list">
        <?php foreach ($posts as $index => $post): ?>
            <?php
            $authorName = (string) ($post['name'] ?? 'Удалённый пользователь');
            $avatar = $post['avatar_path'] !== null ? (string) $post['avatar_path'] : '';
            $role = (string) ($post['role'] ?? '');
            ?>
            <article class="forum-post" id="post-<?= (int) $post['id'] ?>">
                <aside class="post-author">
                    <?php if ($avatar !== ''): ?>
                        <img class="post-avatar" src="<?= $escape($avatar) ?>" alt="" width="52" height="52" loading="lazy" decoding="async">
                    <?php else: ?>
                        <span class="post-avatar post-avatar-fallback" aria-hidden="true"><?= $escape(mb_substr($authorName, 0, 1, 'UTF-8')) ?></span>
                    <?php endif; ?>
                    <strong><?= $escape($authorName) ?></strong>
                    <?php if (($post['username'] ?? '') !== '' && $post['username'] !== null): ?>
                        <span class="post-username">@<?= $escape($post['username']) ?></span>
                    <?php endif; ?>
                    <?php if ($role === 'admin' || $role === 'moderator'): ?>
                        <span class="badge badge-role"><?= $role === 'admin' ? 'админ' : 'модератор' ?></span>
                    <?php endif; ?>
                </aside>
                <div class="post-body">
                    <header class="post-header">
                        <span><?= $index === 0 ? 'Тема' : 'Ответ #' . $index ?></span>
                        <time datetime="<?= $escape($post['created_at']) ?>"><?= $escape($formatDate($post['created_at'])) ?></time>
                    </header>
                    <div class="post-text"><?= nl2br($escape($post['content'])) ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt" id="reply">
    <h2 class="section-title">Ответить</h2>
    <?php if ($thread['locked_at'] !== null): ?>
        <div class="notice">Тема закрыта. Новые ответы недоступны.</div>
    <?php elseif ($canReply): ?>
        <form class="form form-wide" action="/forum/reply" method="post">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="thread_id" value="<?= (int) $thread['id'] ?>">
            <div class="form-group">
                <label class="form-label" for="reply-content">Сообщение</label>
                <textarea class="form-input form-textarea" id="reply-content" name="content" rows="6"
                    minlength="2" maxlength="10000" required
                    placeholder="Напишите ответ по существу"></textarea>
                <span class="form-help">До 10000 символов. Для кода используйте обычный текст.</span>
            </div>
            <button class="btn btn-primary form-submit" type="submit">Отправить ответ</button>
        </form>
    <?php else: ?>
        <div class="notice">
            <a class="doc-link" href="/auth">Войдите</a>, чтобы ответить в теме.
        </div>
    <?php endif; ?>
</section>
