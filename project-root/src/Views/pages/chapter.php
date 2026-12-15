<?php

use App\Core\View;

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
$partLabels = [
    1 => 'Часть I. Знакомство',
    2 => 'Часть II. Инфраструктура',
    3 => 'Часть III. Продвинутые темы',
];
$partLabel = $partLabels[(int) $chapter['part']] ?? 'Курс';
$initial = mb_substr((string) $chapter['label'], 0, 1, 'UTF-8');
?>
<section class="hero chapter-hero">
    <p class="chapter-eyebrow"><?= $escape($partLabel) ?> &middot; Глава <?= $escape($chapter['sort_order']) ?></p>
    <h1 class="hero-title" id="chapter-title"><?= $escape($chapter['title']) ?></h1>
    <?php if (($chapter['description'] ?? '') !== '' && $chapter['description'] !== null): ?>
        <p class="hero-subtitle"><?= $escape($chapter['description']) ?></p>
    <?php endif; ?>
    <div class="chapter-meta">
        <?php if ($completed): ?>
            <span class="badge badge-success">Изучено</span>
        <?php else: ?>
            <span class="badge">Не изучено</span>
        <?php endif; ?>
        <span class="chapter-meta-item">Комментариев: <?= count($comments) ?></span>
        <span class="chapter-meta-item">Обновлено: <?= $escape($formatDate($chapter['updated_at'] ?? null)) ?></span>
        <?php if ($isAdmin): ?>
            <a class="chapter-meta-link" href="/admin/chapter/<?= (int) $chapter['id'] ?>">Редактировать главу</a>
        <?php endif; ?>
    </div>
    <a class="btn btn-primary" href="#chapter-content">К содержанию</a>
</section>

<?php if ($toc !== []): ?>
    <button class="toc-toggle-btn" type="button" aria-controls="toc-drawer" aria-expanded="false" hidden>
        <span class="toc-toggle-icon" aria-hidden="true">☰</span>
        Содержание
    </button>
<?php endif; ?>

<div class="chapter-layout">
    <?php if ($toc !== []): ?>
        <?php View::partial('toc', ['items' => $toc]); ?>
    <?php endif; ?>

    <article class="chapter-content markdown-body" id="chapter-content" aria-labelledby="chapter-title">
        <?= $contentHtml ?>

        <section class="section quiz-section" id="quiz">
            <h2 class="section-title">Проверка знаний</h2>
            <?php if ($completed): ?>
                <div class="notice notice-success">
                    Глава отмечена как изученная. Можно пройти тест ещё раз для закрепления.
                </div>
            <?php endif; ?>

            <?php if ($quiz === []): ?>
                <p class="section-text">Для этой главы тест пока не добавлен.</p>
            <?php elseif (!$canComment): ?>
                <div class="notice">
                    <a class="doc-link" href="/auth">Войдите</a>, чтобы пройти тест и сохранить прогресс.
                </div>
                <ol class="quiz-list">
                    <?php foreach ($quiz as $question): ?>
                        <li class="quiz-question">
                            <p class="quiz-question-text"><?= $escape($question['question']) ?></p>
                            <ul class="quiz-options">
                                <?php foreach ($question['options'] as $option): ?>
                                    <li class="quiz-option"><?= $escape($option) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else: ?>
                <form class="form quiz-form" action="/chapter/quiz" method="post">
                    <?= \App\Core\Auth::csrfField() ?>
                    <input type="hidden" name="slug" value="<?= $escape($chapter['slug']) ?>">
                    <?php foreach ($quiz as $index => $question): ?>
                        <fieldset class="quiz-question">
                            <legend class="quiz-question-text">
                                <span class="quiz-number"><?= $index + 1 ?></span>
                                <?= $escape($question['question']) ?>
                            </legend>
                            <div class="quiz-options">
                                <?php foreach ($question['options'] as $optionIndex => $option): ?>
                                    <label class="quiz-option">
                                        <input type="radio"
                                            name="answers[<?= (int) $question['id'] ?>]"
                                            value="<?= (int) $optionIndex ?>" required>
                                        <span><?= $escape($option) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </fieldset>
                    <?php endforeach; ?>
                    <button class="btn btn-primary form-submit" type="submit">Проверить ответы</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="section comments-section" id="comments">
            <h2 class="section-title">Комментарии <span class="count-label"><?= count($comments) ?></span></h2>

            <?php if ($comments === []): ?>
                <p class="section-text">Комментариев пока нет. Начните обсуждение.</p>
            <?php else: ?>
                <div class="comments">
                    <?php foreach ($comments as $comment): ?>
                        <?php
                        $authorName = (string) ($comment['name'] ?? 'Удалённый пользователь');
                        $authorRole = (string) ($comment['role'] ?? '');
                        $avatar = $comment['avatar_path'] !== null ? (string) $comment['avatar_path'] : '';
                        ?>
                        <article class="comment" id="comment-<?= (int) $comment['id'] ?>">
                            <?php if ($avatar !== ''): ?>
                                <img class="comment-avatar" src="<?= $escape($avatar) ?>" alt="" width="44" height="44" loading="lazy" decoding="async">
                            <?php else: ?>
                                <span class="comment-avatar comment-avatar-fallback" aria-hidden="true"><?= $escape(mb_substr($authorName, 0, 1, 'UTF-8')) ?></span>
                            <?php endif; ?>
                            <div class="comment-body">
                                <header class="comment-header">
                                    <strong><?= $escape($authorName) ?></strong>
                                    <?php if (($comment['username'] ?? '') !== '' && $comment['username'] !== null): ?>
                                        <span class="comment-username">@<?= $escape($comment['username']) ?></span>
                                    <?php endif; ?>
                                    <?php if ($authorRole === 'admin' || $authorRole === 'moderator'): ?>
                                        <span class="badge badge-role"><?= $authorRole === 'admin' ? 'админ' : 'модератор' ?></span>
                                    <?php endif; ?>
                                    <time class="comment-date" datetime="<?= $escape($comment['created_at']) ?>"><?= $escape($formatDate($comment['created_at'])) ?></time>
                                </header>
                                <p class="comment-text"><?= nl2br($escape($comment['content'])) ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($canComment): ?>
                <form class="form comment-form" action="/chapter/comment" method="post">
                    <?= \App\Core\Auth::csrfField() ?>
                    <input type="hidden" name="slug" value="<?= $escape($chapter['slug']) ?>">
                    <div class="form-group">
                        <label class="form-label" for="comment-content">Ваш комментарий</label>
                        <textarea class="form-input form-textarea" id="comment-content" name="content"
                            rows="4" minlength="2" maxlength="2000" required
                            placeholder="Поделитесь опытом или задайте вопрос"></textarea>
                        <span class="form-help">До 2000 символов. Обычный текст, ссылки не обязательны.</span>
                    </div>
                    <button class="btn btn-primary form-submit" type="submit">Отправить</button>
                </form>
            <?php else: ?>
                <div class="notice">
                    <a class="doc-link" href="/auth">Войдите</a>, чтобы оставить комментарий.
                </div>
            <?php endif; ?>
        </section>

        <section class="section section-alt">
            <h2 class="section-title">Навигация по главам</h2>
            <div class="chapter-nav">
                <?php if ($previous !== null): ?>
                    <a class="chapter-link chapter-link-prev" href="/<?= $escape($previous['slug']) ?>">
                        <span class="chapter-label">&larr; Предыдущая глава</span>
                        <span class="chapter-title"><?= $escape($previous['label']) ?></span>
                    </a>
                <?php else: ?>
                    <a class="chapter-link chapter-link-prev" href="/">
                        <span class="chapter-label">&larr; На главную</span>
                        <span class="chapter-title">Оглавление курса</span>
                    </a>
                <?php endif; ?>

                <?php if ($next !== null): ?>
                    <a class="chapter-link chapter-link-next" href="/<?= $escape($next['slug']) ?>">
                        <span class="chapter-label">Следующая глава &rarr;</span>
                        <span class="chapter-title"><?= $escape($next['label']) ?></span>
                    </a>
                <?php else: ?>
                    <a class="chapter-link chapter-link-next" href="/resources">
                        <span class="chapter-label">Курс завершён &rarr;</span>
                        <span class="chapter-title">Полезные ресурсы</span>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    </article>
</div>

<?php if ($toc !== []): ?>
    <dialog class="toc-drawer" id="toc-drawer" aria-labelledby="toc-title"></dialog>
<?php endif; ?>
