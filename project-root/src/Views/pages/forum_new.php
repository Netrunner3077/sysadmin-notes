<?php

use App\Core\Auth;

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
$selectedId = isset($selectedBoard['id'])
    ? (int) $selectedBoard['id']
    : (isset($boards[0]['id']) ? (int) $boards[0]['id'] : 0);
$titleValue = (string) ($old['title'] ?? '');
$contentValue = (string) ($old['content'] ?? '');
?>
<section class="section">
    <h1 class="section-title">Новая тема</h1>
    <p class="section-text">
        Опишите проблему или вопрос подробно: что уже проверили, какие команды выполнили
        и какой результат получили.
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

    <?php if ($boards === []): ?>
        <div class="notice">Разделы форума ещё не созданы. Администратор может добавить их в панели управления.</div>
    <?php else: ?>
        <form class="form form-wide" action="/forum/new" method="post">
            <?= Auth::csrfField() ?>
            <div class="form-group">
                <label class="form-label" for="thread-board">Раздел</label>
                <select class="form-input" id="thread-board" name="board_id" required>
                    <?php foreach ($boards as $board): ?>
                        <option value="<?= (int) $board['id'] ?>"<?= (int) $board['id'] === $selectedId ? ' selected' : '' ?>>
                            <?= $escape($board['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="thread-title">Заголовок</label>
                <input class="form-input" type="text" id="thread-title" name="title"
                    value="<?= $escape($titleValue) ?>" minlength="5" maxlength="150" required
                    placeholder="Коротко сформулируйте вопрос">
            </div>

            <div class="form-group">
                <label class="form-label" for="thread-content">Сообщение</label>
                <textarea class="form-input form-textarea" id="thread-content" name="content" rows="10"
                    minlength="10" maxlength="10000" required
                    placeholder="Контекст, команды, вывод ошибок"><?= $escape($contentValue) ?></textarea>
                <span class="form-help">До 10000 символов. Не публикуйте пароли и приватные ключи.</span>
            </div>

            <button class="btn btn-primary form-submit" type="submit">Создать тему</button>
        </form>
    <?php endif; ?>
</section>
