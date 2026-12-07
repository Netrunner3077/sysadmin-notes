<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8',
);
?>

<?php if ($error !== null): ?>
    <section class="section">
        <h1 class="section-title">PDO и MySQL</h1>
        <p class="section-text">
            Учебная страница не смогла получить данные из базы.
        </p>
        <p class="section-text"><?= $escape($error) ?></p>
        <p class="section-text">
            Проверка из контейнера:
            <code>docker compose exec php php bin/check-db.php</code>.
        </p>
    </section>
<?php else: ?>
    <section class="section">
        <h1 class="section-title">PDO и MySQL</h1>
        <p class="section-text">
            Учебная страница показывает, как приложение подключается к MySQL
            через PDO, получает строки и передаёт параметры в подготовленные
            запросы. Это не production-раздел, а диагностика и пример для
            следующих задач.
        </p>

        <h2 class="subsection-title">Подключение</h2>
        <div class="table-scroll">
            <table class="compare-table">
                <tbody>
                    <tr>
                        <td class="td-feature">База данных</td>
                        <td><?= $escape($databaseName) ?></td>
                    </tr>
                    <tr>
                        <td class="td-feature">Драйвер</td>
                        <td><?= $escape($driverName) ?></td>
                    </tr>
                    <tr>
                        <td class="td-feature">Версия сервера</td>
                        <td><?= $escape($serverVersion) ?></td>
                    </tr>
                    <tr>
                        <td class="td-feature">Версия клиента</td>
                        <td><?= $escape($clientVersion) ?></td>
                    </tr>
                    <tr>
                        <td class="td-feature">Состояние соединения</td>
                        <td><?= $escape($connectionStatus) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="section section-alt">
        <h2 class="section-title">Строки в основных таблицах</h2>
        <p class="section-text">
            Значения получены запросом с подзапросами
            <code>COUNT(*)</code> без пользовательского ввода.
        </p>

        <div class="cards">
            <?php foreach ([
                'users' => 'Пользователи',
                'chapters' => 'Главы',
                'threads' => 'Темы форума',
                'posts' => 'Сообщения',
                'comments' => 'Комментарии',
            ] as $key => $label): ?>
                <article class="card">
                    <h3 class="card-title"><?= $escape($stats[$key]) ?></h3>
                    <p class="card-text"><?= $escape($label) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Главы из таблицы chapters</h2>
        <p class="section-text">
            Метод <code>ChapterRepository::published()</code> выполняет
            <code>SELECT</code> и возвращает все опубликованные главы.
            Нажмите на slug, чтобы запросить одну строку по параметру.
        </p>

        <?php if ($chapters === []): ?>
            <p class="section-text">
                Таблица <code>chapters</code> пуста. Для локальной демонстрации
                выполните <code>make db-reset</code> (удалит данные) или
                примените <code>database/seed.sql</code> к пустым таблицам.
            </p>
        <?php else: ?>
            <div class="table-scroll">
                <table class="compare-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Глава</th>
                            <th>Часть</th>
                            <th>Slug</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chapters as $chapter): ?>
                            <tr>
                                <td><?= $escape($chapter['id']) ?></td>
                                <td>
                                    <strong><?= $escape($chapter['label']) ?></strong><br>
                                    <span><?= $escape($chapter['description'] ?? '') ?></span>
                                </td>
                                <td><?= $escape($chapter['part']) ?></td>
                                <td>
                                    <a class="doc-link"
                                       href="/pdo?slug=<?= $escape(rawurlencode((string) $chapter['slug'])) ?>">
                                        <?= $escape($chapter['slug']) ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($selectedChapter !== null): ?>
        <section class="section section-alt">
            <h2 class="section-title">Одна глава по slug</h2>
            <p class="section-text">
                Здесь использован <code>fetch()</code>: запрос возвращает
                максимум одну строку.
            </p>
            <div class="card">
                <h3 class="card-title"><?= $escape($selectedChapter['label']) ?></h3>
                <p class="card-text"><?= $escape($selectedChapter['description'] ?? '') ?></p>
                <p class="card-text">
                    <strong>Slug:</strong>
                    <code><?= $escape($selectedChapter['slug']) ?></code>
                </p>
                <p class="card-text">
                    <strong>Часть:</strong> <?= $escape($selectedChapter['part']) ?>
                </p>
            </div>
        </section>
    <?php elseif ($lookupError !== null): ?>
        <section class="section">
            <p class="section-text"><?= $escape($lookupError) ?></p>
        </section>
    <?php endif; ?>

    <section class="section section-alt">
        <h2 class="section-title">Поиск по главам</h2>
        <p class="section-text">
            Введите часть названия. Значение уходит в MySQL отдельно от
            SQL-кода, поэтому кавычки и конструкции вроде
            <code>OR 1=1</code> остаются обычным текстом.
        </p>

        <form class="form" method="get" action="/pdo">
            <div class="form-group">
                <label class="form-label" for="pdo-search">Поисковый запрос</label>
                <input class="form-input" type="search" id="pdo-search" name="q"
                    maxlength="100" value="<?= $escape($search) ?>"
                    placeholder="Например, сети">
            </div>
            <button class="btn btn-primary" type="submit">Найти</button>
        </form>

        <?php if ($search !== ''): ?>
            <h3 class="subsection-title">Результаты: <?= $escape($search) ?></h3>
            <?php if ($searchResults === []): ?>
                <p class="section-text">Ничего не найдено.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Глава</th>
                                <th>Slug</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($searchResults as $chapter): ?>
                                <tr>
                                    <td><?= $escape($chapter['id']) ?></td>
                                    <td><?= $escape($chapter['label']) ?></td>
                                    <td>
                                        <a class="doc-link"
                                           href="/pdo?slug=<?= $escape(rawurlencode((string) $chapter['slug'])) ?>">
                                            <?= $escape($chapter['slug']) ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section class="section">
        <h2 class="section-title">Что происходит под капотом</h2>
        <p class="section-text">
            Пример из <code>ChapterRepository::findBySlug()</code>:
        </p>
        <pre><code><?= $escape($exampleCode) ?></code></pre>

        <ul class="skills-list">
            <li class="skills-item">
                SQL-шаблон и значение <code>:slug</code> передаются в MySQL
                отдельно, поэтому значение не может изменить структуру запроса.
            </li>
            <li class="skills-item">
                <code>PDO::ATTR_EMULATE_PREPARES =&gt; false</code> включает
                настоящие подготовленные запросы на стороне MySQL.
            </li>
            <li class="skills-item">
                <code>fetch()</code> возвращает одну строку, <code>fetchAll()</code>
                — массив строк, <code>fetchColumn()</code> — одно значение.
            </li>
            <li class="skills-item">
                Вывод экранируется через <code>htmlspecialchars()</code>, потому
                что защита SQL и защита HTML — разные задачи.
            </li>
        </ul>
    </section>
<?php endif; ?>
