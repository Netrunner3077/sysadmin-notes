<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$editing = (int) $chapter['id'] > 0;
$published = ($chapter['published_at'] ?? null) !== null;
?>
<section class="section">
    <h1 class="section-title"><?= $editing ? 'Редактирование главы' : 'Новая глава' ?></h1>
    <p class="section-text">
        Контент хранится в MySQL в формате Markdown. Заголовки второго уровня
        автоматически попадают в оглавление, а блоки кода подсвечиваются Prism.js.
    </p>

    <?php if ($errors !== []): ?>
        <div class="notice notice-error">
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?= $escape($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($editing): ?>
        <p class="section-text">
            Публичный адрес: <a class="doc-link" href="/<?= $escape($chapter['slug']) ?>" target="_blank" rel="noopener noreferrer">/<?= $escape($chapter['slug']) ?></a>
            &middot; ID: <?= (int) $chapter['id'] ?>
        </p>
    <?php endif; ?>

    <form class="form admin-form" action="/admin/chapter/save" method="post">
        <?= Auth::csrfField() ?>
        <input type="hidden" name="id" value="<?= (int) $chapter['id'] ?>">

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="chapter-title">Название</label>
                <input class="form-input" type="text" id="chapter-title" name="title"
                    value="<?= $escape($chapter['title'] ?? '') ?>" minlength="3" maxlength="255" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="chapter-label">Короткое название</label>
                <input class="form-input" type="text" id="chapter-label" name="label"
                    value="<?= $escape($chapter['label'] ?? '') ?>" minlength="2" maxlength="255" required>
                <span class="form-help">Показывается в меню, карточках и навигации.</span>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label" for="chapter-slug">Slug</label>
                <input class="form-input" type="text" id="chapter-slug" name="slug"
                    value="<?= $escape($chapter['slug'] ?? '') ?>" maxlength="100"
                    pattern="[a-z0-9-]{1,100}" placeholder="intro">
                <span class="form-help">Пусто — сгенерируется из названия. Только латиница, цифры и дефис.</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="chapter-part">Часть курса</label>
                <select class="form-input" id="chapter-part" name="part" required>
                    <?php foreach ([1 => 'I. Знакомство', 2 => 'II. Инфраструктура', 3 => 'III. Продвинутые темы'] as $part => $label): ?>
                        <option value="<?= $part ?>"<?= (int) ($chapter['part'] ?? 1) === $part ? ' selected' : '' ?>>
                            <?= $escape($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group form-group-narrow">
                <label class="form-label" for="chapter-sort">Порядок</label>
                <input class="form-input" type="number" id="chapter-sort" name="sort_order"
                    value="<?= (int) ($chapter['sort_order'] ?? 0) ?>" min="0" max="999" required>
            </div>
            <div class="form-group form-group-inline form-group-check">
                <input class="form-checkbox" type="checkbox" id="chapter-published" name="published" value="1"
                    <?= $published ? 'checked' : '' ?>>
                <label class="form-label form-label-checkbox" for="chapter-published">Опубликована</label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="chapter-description">Краткое описание</label>
            <textarea class="form-input form-textarea" id="chapter-description" name="description"
                rows="3" maxlength="500"><?= $escape($chapter['description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label class="form-label" for="chapter-content">Содержимое (Markdown)</label>
            <textarea class="form-input form-textarea code-editor" id="chapter-content" name="content"
                rows="24" maxlength="500000" spellcheck="false"
                placeholder="## Заголовок&#10;&#10;Текст главы..."><?= $escape($chapter['content'] ?? '') ?></textarea>
            <span class="form-help">
                Поддерживаются таблицы, списки, цитаты, изображения и блоки ```bash,
                ```powershell, ```nginx, ```yaml, ```ini, ```sql.
            </span>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Сохранить главу</button>
            <a class="btn btn-secondary" href="/admin">Отмена</a>
        </div>
    </form>
</section>
