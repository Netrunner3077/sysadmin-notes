# PDO в SysAdmin Notes

Документ объясняет, как в проекте устроена работа с MySQL через PDO.
Код подключения — [`project-root/src/Core/Database.php`](../project-root/src/Core/Database.php),
запросы к главам — [`project-root/src/Models/ChapterRepository.php`](../project-root/src/Models/ChapterRepository.php).

## Что такое PDO

**PDO (PHP Data Objects)** — слой доступа к базам данных в PHP. Он даёт
один набор классов и методов для разных СУБД: MySQL, PostgreSQL, SQLite
и других. Конкретную СУБД выбирает драйвер, например `pdo_mysql`.

PDO — это **не ORM**. Он не превращает таблицы в объекты и не строит
SQL за разработчика. PDO отвечает за:

- подключение к базе через DSN;
- подготовленные запросы;
- получение строк в нужном формате;
- транзакции;
- единый формат ошибок.

SQL-запросы по-прежнему пишет разработчик.

## DSN

DSN — строка, которая описывает подключение:

```text
mysql:host=db;port=3306;dbname=sysadmin_notes;charset=utf8mb4
```

- `mysql:` — драйвер;
- `host=db` — имя сервиса MySQL в Docker-сети;
- `port=3306` — порт;
- `dbname=sysadmin_notes` — база данных;
- `charset=utf8mb4` — кодировка соединения.

Параметры не должны попадать в DSN из пользовательского ввода: host,
port и имя базы задаются конфигурацией, а не формой на сайте.

## Подключение в проекте

`App\Core\Database` — ленивый Singleton:

```php
$pdo = App\Core\Database::connection();
```

Соединение создаётся при первом вызове и переиспользуется в рамках
одного HTTP-запроса. Параметры берутся из переменных окружения:

```text
DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD, DB_CHARSET
```

Основные опции:

| Опция | Зачем |
| --- | --- |
| `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` | ошибки SQL становятся исключениями, их нельзя случайно проигнорировать |
| `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` | строки возвращаются как ассоциативные массивы |
| `PDO::ATTR_EMULATE_PREPARES => false` | MySQL готовит запрос на своей стороне, а не подставляет значения в строку |
| `PDO::ATTR_STRINGIFY_FETCHES => false` | числа по возможности остаются числами, а не строками |
| `PDO::ATTR_TIMEOUT => 5` | подключение не висит бесконечно |
| `PDO::MYSQL_ATTR_INIT_COMMAND` | при подключении выставляет часовой пояс UTC |

Пароль не хранится в коде и не попадает в Git: он лежит в `.env`.

## Подготовленные запросы

Плохой вариант — склеивать SQL и данные:

```php
// Так делать нельзя.
$sql = "SELECT * FROM chapters WHERE slug = '" . $_GET['slug'] . "'";
$pdo->query($sql);
```

Если передать `' OR '1'='1`, условие станет истинным для всех строк.
Это SQL-инъекция.

Правильный вариант — подготовленный запрос:

```php
$statement = $pdo->prepare(
    'SELECT id, slug, title
     FROM chapters
     WHERE slug = :slug
     LIMIT 1'
);
$statement->execute(['slug' => $slug]);
$chapter = $statement->fetch();
```

Что происходит:

1. PHP отправляет в MySQL шаблон запроса с placeholder `:slug`.
2. MySQL разбирает и готовит план запроса.
3. Отдельным сообщением отправляется значение.
4. Значение не может изменить структуру SQL.

Именованные placeholder-ы удобнее positional (`?`), потому что видно,
что именно передаётся.

Важно: при `PDO::ATTR_EMULATE_PREPARES => false` не используй один и тот
же именованный placeholder дважды в одном запросе. В `ChapterRepository::search()`
поэтому два имени — `:title_term` и `:description_term` — с одинаковым
значением.

## Получение данных

```php
// Одна строка или false.
$row = $statement->fetch();

// Все строки.
$rows = $statement->fetchAll();

// Первое значение первой строки, удобно для COUNT(*).
$count = (int) $statement->fetchColumn();
```

Режимы выборки:

- `PDO::FETCH_ASSOC` — ассоциативный массив;
- `PDO::FETCH_OBJ` — объект `stdClass`;
- `PDO::FETCH_CLASS` — объект конкретного класса;
- `PDO::FETCH_COLUMN` — массив значений одного столбца.

В проекте по умолчанию используется `FETCH_ASSOC`: шаблонам удобно
работать с массивами, а типизацию можно добавить позже.

## Транзакции

Если несколько изменений должны примениться вместе, используй транзакцию:

```php
$pdo->beginTransaction();

try {
    $statement = $pdo->prepare(
        'INSERT INTO threads (board_id, author_id, title, slug)
         VALUES (:board_id, :author_id, :title, :slug)'
    );
    $statement->execute([
        'board_id' => $boardId,
        'author_id' => $userId,
        'title' => $title,
        'slug' => $slug,
    ]);

    $threadId = (int) $pdo->lastInsertId();

    $post = $pdo->prepare(
        'INSERT INTO posts (thread_id, author_id, content)
         VALUES (:thread_id, :author_id, :content)'
    );
    $post->execute([
        'thread_id' => $threadId,
        'author_id' => $userId,
        'content' => $content,
    ]);

    $pdo->commit();
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
```

`lastInsertId()` возвращает `AUTO_INCREMENT` последней вставки.
`rollBack()` отменяет всё, что успело выполниться внутри транзакции.

В текущей задаче PHP-20 транзакции ещё не используются: страница только
читает данные. Они понадобятся при создании тем, сообщений и регистрации.

## Ошибки

В проекте включён `PDO::ERRMODE_EXCEPTION`. Это значит, что при ошибке
SQL выбрасывается `PDOException`.

Правило: **не показывать текст исключения пользователю**. В нём могут быть
имена таблиц, SQL и другие внутренние детали. Пользователю — понятное
сообщение, в лог — техническая причина:

```php
try {
    $pdo = Database::connection();
} catch (Throwable $exception) {
    error_log('DB error: ' . $exception->getMessage());
    // Показать нейтральное сообщение.
}
```

## LIKE и wildcard-символы

Prepared statement защищает от SQL-инъекции, но не от wildcard-символов
`%` и `_`. Если пользователь ищет `100%`, MySQL воспримет `%` как
«любая последовательность символов». В `ChapterRepository::search()`
значение экранируется:

```php
$like = '%' . addcslashes($term, '\\%_') . '%';
```

Это не вопрос безопасности, а вопрос корректности поиска.

## Безопасность: короткий чек-лист

- [x] Все значения из `$_GET`, `$_POST`, cookie и БД проходят через
      подготовленные запросы.
- [x] SQL не собирается конкатенацией с пользовательским вводом.
- [x] Вывод экранируется через `htmlspecialchars()`.
- [x] Пароли хранятся только как `password_hash()`.
- [x] Приложение подключается отдельным пользователем, не `root`; в production
      его права нужно сузить до необходимых.
- [x] Текст `PDOException` не показывается посетителю.
- [x] `.env` не попадает в Git.

`PDO::quote()` не заменяет подготовленные запросы: он подходит только
для редких случаев, когда placeholder нельзя использовать, например
для имени таблицы, которое пришло из белого списка.

## Где это используется в проекте

| Файл | Роль |
| --- | --- |
| `src/Core/Database.php` | подключение и настройки PDO |
| `src/Models/ChapterRepository.php` | выборка глав, поиск, одна глава по slug |
| `src/Models/StatsRepository.php` | количество строк в основных таблицах |
| `src/Controllers/PdoController.php` | учебная страница `/pdo` |
| `src/Views/pages/pdo.php` | вывод подключения, статистики и результатов |
| `bin/check-db.php` | CLI-проверка подключения |

Учебная страница доступна по адресу `/pdo` и не входит в основное меню
курса. Она нужна для проверки PDO и не предназначена для production.

## Как проверить

```bash
docker compose up -d --build
docker compose exec php php bin/check-db.php
```

Открыть в браузере:

```text
http://localhost:8080/pdo
```

Если таблица `chapters` пуста, выполните `make db-reset` (удалит данные)
или примените `database/seed.sql` к пустым таблицам.

## Упражнения

1. Добавь в `ChapterRepository` метод `countPublished()` с `COUNT(*)`
   и `fetchColumn()`.
2. Сделай поиск с ограничением `LIMIT :limit`, привязав параметр через
   `PDO::PARAM_INT`.
3. Добавь транзакцию для создания темы и первого сообщения.
4. Попробуй `PDO::FETCH_CLASS` и опиши главу отдельным классом.
5. Проверь, что ввод `' OR 1=1 --` в поиске не меняет SQL-запрос.
