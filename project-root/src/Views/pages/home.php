<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);

$partLabels = [
    1 => 'Часть I. Знакомство',
    2 => 'Часть II. Инфраструктура',
    3 => 'Часть III. Продвинутые темы',
];

$grouped = [1 => [], 2 => [], 3 => []];
foreach ($chapters as $chapter) {
    $part = (int) $chapter['part'];
    if (isset($grouped[$part])) {
        $grouped[$part][] = $chapter;
    }
}
?>
<section class="hero">
    <h1 class="hero-title">SysAdmin Notes</h1>
    <p class="hero-subtitle">
        Полный курс о системном администрировании Windows &amp; Linux &mdash;
        от знакомства с профессией до автоматизации и CI/CD.
        <?= $escape($chapterCount) ?> глав, практические примеры, реальные инструменты.
    </p>
    <a class="btn btn-primary" href="/intro">Начать курс</a>
</section>

<section class="section">
    <h2 class="section-title">О курсе</h2>
    <p class="section-text">
        Курс построен как последовательный учебник: каждая глава опирается на предыдущую,
        а в конце каждой главы есть навигация «предыдущая / следующая». Материал рассчитан
        на новичков, но будет полезен и практикующим администраторам для систематизации знаний.
    </p>

    <ul class="skills-list">
        <li class="skills-item">Структурированный материал без воды &mdash; только суть.</li>
        <li class="skills-item">Параллельные примеры для Windows и Linux.</li>
        <li class="skills-item">Готовые команды и скрипты, которые можно запустить сразу.</li>
        <li class="skills-item">Схемы, таблицы и сравнения для сложных тем.</li>
        <li class="skills-item">Тесты после каждой главы и сохранение прогресса в аккаунте.</li>
    </ul>
</section>

<?php foreach ($partLabels as $part => $label): ?>
    <?php if ($grouped[$part] === []): ?>
        <?php continue; ?>
    <?php endif; ?>
    <section class="section<?= $part === 2 ? ' section-alt' : '' ?>" id="part-<?= $part ?>">
        <h2 class="section-title"><?= $escape($label) ?></h2>

        <div class="cards">
            <?php foreach ($grouped[$part] as $chapter): ?>
                <article class="card">
                    <p class="card-kicker">Глава <?= $escape($chapter['sort_order']) ?></p>
                    <h3 class="card-title"><?= $escape($chapter['label']) ?></h3>
                    <p class="card-text"><?= $escape($chapter['description'] ?? '') ?></p>
                    <a class="doc-link" href="/<?= $escape($chapter['slug']) ?>">Читать главу &rarr;</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<section class="section">
    <h2 class="section-title">Дополнительно</h2>

    <div class="cards">
        <article class="card">
            <h3 class="card-title">Галерея</h3>
            <p class="card-text">
                Серверные стойки, схемы топологий, интерфейсы &mdash; визуальный
                взгляд на инфраструктуру.
            </p>
            <a class="doc-link" href="/gallery">Смотреть &rarr;</a>
        </article>

        <article class="card">
            <h3 class="card-title">Форум</h3>
            <p class="card-text">
                Обсуждения Linux, Windows, сетей и DevOps. Задайте вопрос
                и получите ответ от других участников.
            </p>
            <a class="doc-link" href="/forum">Перейти на форум &rarr;</a>
        </article>

        <article class="card">
            <h3 class="card-title">Личный кабинет</h3>
            <p class="card-text">
                Регистрация и вход. Аватар, никнейм, сохранение прогресса
                и отметка изученных глав.
            </p>
            <a class="doc-link" href="/auth">Войти &rarr;</a>
        </article>
    </div>
</section>

<section class="section section-alt">
    <h2 class="section-title">С чего начать</h2>
    <p class="section-text">
        Если вы впервые на этом сайте &mdash; откройте первую главу и двигайтесь
        последовательно. Если хотите сразу к практике &mdash; переходите в раздел
        «Инструменты» или «Автоматизация».
    </p>

    <div class="chapter-nav">
        <a class="chapter-link chapter-link-prev" href="/gallery">
            <span class="chapter-label">&larr; Заглянуть в галерею</span>
            <span class="chapter-title">Как выглядит инфраструктура</span>
        </a>
        <a class="chapter-link chapter-link-next" href="/intro">
            <span class="chapter-label">Начать курс &rarr;</span>
            <span class="chapter-title">Глава 1. Введение</span>
        </a>
    </div>
</section>
