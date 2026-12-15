# Схема базы данных

Документ фиксирует схему MySQL для проекта **SysAdmin Notes**
(задачи PHP-17, PHP-19 и PHP-21). Приложение хранит в базе главы и их
Markdown-контент, пользователей и сессии, прогресс, тесты, комментарии
к главам и данные форума. Админка редактирует главы и разделы форума
непосредственно через PDO.

DDL-скрипт: [`database/ddl.sql`](../database/ddl.sql).
Демонстрационные данные: [`database/seed.sql`](../database/seed.sql).
Markdown-контент глав: [`database/seed_content.sql`](../database/seed_content.sql).
Docker монтирует их в `/docker-entrypoint-initdb.d` как `01_ddl.sql`,
`02_seed.sql` и `03_seed_content.sql`. Повторно скрипты не выполняются,
пока существует named volume `db_data`.

## Принятые соглашения

- Движок `InnoDB`, кодировка `utf8mb4`, collation `utf8mb4_unicode_ci`.
- Первичные ключи — `BIGINT UNSIGNED AUTO_INCREMENT`.
- Имена таблиц и полей — `snake_case`, таблицы во множественном числе.
- Время хранится в `DATETIME` в UTC. Приложение преобразует его для показа.
- У сущностей есть `created_at` и `updated_at`; у связей и логов — только
  `created_at`.
- Внешние ключи называются `fk_<таблица>_<поле>`, уникальные индексы —
  `uq_<таблица>_<поля>`, обычные индексы — `idx_<таблица>_<поля>`.
- Пароли хранятся только как результат `password_hash()`.
- При удалении пользователя его контент не удаляется: `user_id` становится
  `NULL` (`ON DELETE SET NULL`). Прогресс и реакции удаляются каскадно.

## ER-диаграмма

Визуальная модель со всеми таблицами, ключевыми полями, кардинальностями
и анализом предметной области вынесена в [`docs/ERD.md`](ERD.md).

## PDO в приложении

- `src/Core/Database.php` — ленивое Singleton-подключение к MySQL
  с включёнными исключениями и отключённой эмуляцией подготовленных
  запросов.
- `src/Models/ChapterRepository.php` — выборка опубликованных глав,
  создание и обновление Markdown-контента.
- `src/Models/UserRepository.php` — пользователи, профили и пароли.
- `src/Models/CommentRepository.php` — комментарии к главам.
- `src/Models/QuizRepository.php` — тесты и проверка ответов.
- `src/Models/ProgressRepository.php` — отметки изученных глав.
- `src/Models/ForumRepository.php` — разделы, темы и сообщения форума.
- `src/Models/StatsRepository.php` — количество строк в основных таблицах.
- `src/Controllers/PdoController.php` — страница `/pdo` с подключением,
  статистикой, списком глав, поиском и карточкой главы.
- `project-root/bin/check-db.php` — CLI-проверка подключения.

Подробное объяснение PDO, DSN, fetch-режимов, транзакций и безопасности —
в [`docs/PDO.md`](PDO.md).

## Таблицы

### `users` — пользователи

| Поле                | Тип                                             | Назначение                                  |
| ------------------- | ----------------------------------------------- | ------------------------------------------- |
| `id`                | `BIGINT UNSIGNED`                               | Первичный ключ                              |
| `username`          | `VARCHAR(50)`                                   | Логин, уникальный                           |
| `name`              | `VARCHAR(100)`                                  | Отображаемое имя                            |
| `email`             | `VARCHAR(255)`                                  | Email для входа, уникальный                 |
| `password_hash`     | `VARCHAR(255)`                                  | Хеш пароля, не сам пароль                   |
| `role`              | `ENUM('user','moderator','admin')`              | Роль для разграничения прав                 |
| `avatar_path`       | `VARCHAR(255) NULL`                             | Путь к аватару                              |
| `bio`               | `VARCHAR(500) NULL`                             | Краткая информация о пользователе           |
| `blocked_at`        | `DATETIME NULL`                                 | Дата блокировки; `NULL` — активен           |
| `email_verified_at` | `DATETIME NULL`                                 | Когда подтверждён email                     |
| `last_login_at`     | `DATETIME NULL`                                 | Последний успешный вход                     |
| `created_at`        | `DATETIME`                                      | Дата регистрации                            |
| `updated_at`        | `DATETIME`                                      | Дата последнего изменения                   |

Индексы: уникальные `username` и `email`, обычный `role`.

### `chapters` — главы курса

| Поле           | Тип                       | Назначение                                   |
| -------------- | ------------------------- | -------------------------------------------- |
| `id`           | `BIGINT UNSIGNED`         | Первичный ключ                               |
| `slug`         | `VARCHAR(100)`            | URL-идентификатор (`intro`, `networks`, …)   |
| `title`        | `VARCHAR(255)`            | Заголовок страницы                           |
| `part`         | `TINYINT UNSIGNED`        | Номер части курса, 1–3                       |
| `label`        | `VARCHAR(255)`            | Короткое название для навигации              |
| `description`  | `VARCHAR(500) NULL`       | Описание для карточки                        |
| `content`      | `MEDIUMTEXT NULL`         | Markdown-контент главы                       |
| `sort_order`   | `SMALLINT UNSIGNED`       | Порядок внутри части                         |
| `published_at` | `DATETIME NULL`           | Дата публикации; `NULL` — черновик           |
| `created_at`   | `DATETIME`                | Дата создания                                |
| `updated_at`   | `DATETIME`                | Дата последнего изменения                    |

Ограничение `CHECK (part BETWEEN 1 AND 3)` не даёт создать четвёртую часть
без изменения структуры. Уникальный `slug` нужен для чистых URL.

### `user_progress` — прогресс по главам

| Поле           | Тип                | Назначение                         |
| -------------- | ------------------ | ---------------------------------- |
| `user_id`      | `BIGINT UNSIGNED`  | Ссылка на пользователя             |
| `chapter_id`   | `BIGINT UNSIGNED`  | Ссылка на главу                    |
| `completed_at` | `DATETIME`         | Когда глава была отмечена прочитанной |

Составной первичный ключ `(user_id, chapter_id)` не позволяет отметить одну
главу дважды. Обе связи удаляются каскадно.

### `chapter_comments` — комментарии к главам

| Поле         | Тип                | Назначение                     |
| ------------ | ------------------ | ------------------------------ |
| `id`         | `BIGINT UNSIGNED`  | Первичный ключ                 |
| `chapter_id` | `BIGINT UNSIGNED`  | Ссылка на главу                |
| `author_id`  | `BIGINT UNSIGNED`  | Автор, может стать `NULL`      |
| `content`    | `TEXT`             | Текст комментария              |
| `created_at` | `DATETIME`         | Дата создания                  |
| `updated_at` | `DATETIME`         | Дата последнего изменения      |

При удалении главы комментарии удаляются каскадно, при удалении
пользователя поле `author_id` становится `NULL`.

### `quiz_questions` — тесты глав

| Поле            | Тип                 | Назначение                          |
| --------------- | ------------------- | ----------------------------------- |
| `id`            | `BIGINT UNSIGNED`   | Первичный ключ                      |
| `chapter_id`    | `BIGINT UNSIGNED`   | Ссылка на главу                     |
| `question`      | `VARCHAR(500)`      | Текст вопроса                       |
| `options`       | `JSON`              | Варианты ответов                    |
| `correct_index` | `TINYINT UNSIGNED`  | Индекс правильного варианта         |
| `explanation`   | `VARCHAR(500) NULL` | Пояснение к ответу                  |
| `sort_order`    | `SMALLINT UNSIGNED` | Порядок вопроса                     |
| `created_at`    | `DATETIME`          | Дата создания                       |
| `updated_at`    | `DATETIME`          | Дата последнего изменения           |

Глава считается изученной, когда пользователь отвечает верно на все
вопросы. Отметка сохраняется в `user_progress`.

### `boards` — разделы форума

| Поле          | Тип                 | Назначение                        |
| ------------- | ------------------- | --------------------------------- |
| `id`          | `BIGINT UNSIGNED`   | Первичный ключ                    |
| `slug`        | `VARCHAR(100)`      | URL-идентификатор раздела         |
| `title`       | `VARCHAR(100)`      | Название раздела                  |
| `description` | `VARCHAR(500) NULL` | Описание раздела                  |
| `sort_order`  | `SMALLINT UNSIGNED` | Порядок вывода                    |
| `is_visible`  | `TINYINT(1)`        | Виден ли раздел гостям            |
| `created_at`  | `DATETIME`          | Дата создания                     |
| `updated_at`  | `DATETIME`          | Дата последнего изменения         |

### `threads` — темы форума

| Поле           | Тип                  | Назначение                              |
| -------------- | -------------------- | --------------------------------------- |
| `id`           | `BIGINT UNSIGNED`    | Первичный ключ                          |
| `board_id`     | `BIGINT UNSIGNED`    | Раздел, в котором создана тема          |
| `author_id`    | `BIGINT UNSIGNED NULL` | Автор темы                            |
| `title`        | `VARCHAR(255)`       | Заголовок темы                          |
| `slug`         | `VARCHAR(255)`       | URL-идентификатор внутри раздела        |
| `is_pinned`    | `TINYINT(1)`         | Закреплена ли тема                      |
| `locked_at`    | `DATETIME NULL`      | Дата закрытия темы; `NULL` — открыта    |
| `views_count`  | `INT UNSIGNED`       | Счётчик просмотров                      |
| `last_post_at` | `DATETIME NULL`      | Время последнего сообщения (для сортировки) |
| `created_at`   | `DATETIME`           | Дата создания                           |
| `updated_at`   | `DATETIME`           | Дата последнего изменения               |

Пара `(board_id, slug)` уникальна. Индекс `(board_id, is_pinned,
last_post_at)` ускоряет вывод списка тем: сначала закреплённые, затем
свежие.

### `posts` — сообщения форума

| Поле         | Тип                    | Назначение                     |
| ------------ | ---------------------- | ------------------------------ |
| `id`         | `BIGINT UNSIGNED`      | Первичный ключ                 |
| `thread_id`  | `BIGINT UNSIGNED`      | Тема, к которой относится пост |
| `author_id`  | `BIGINT UNSIGNED NULL` | Автор сообщения                |
| `content`    | `MEDIUMTEXT`           | Текст сообщения                |
| `edited_at`  | `DATETIME NULL`        | Время последней правки; `NULL` — не редактировался |
| `created_at` | `DATETIME`             | Дата публикации                |
| `updated_at` | `DATETIME`             | Дата последнего изменения      |

При удалении темы её сообщения удаляются каскадно. При удалении автора
посты остаются с `author_id = NULL`.

### `comments` — комментарии

| Поле         | Тип                    | Назначение                          |
| ------------ | ---------------------- | ----------------------------------- |
| `id`         | `BIGINT UNSIGNED`      | Первичный ключ                      |
| `post_id`    | `BIGINT UNSIGNED`      | Пост, который комментируют          |
| `author_id`  | `BIGINT UNSIGNED NULL` | Автор комментария                   |
| `parent_id`  | `BIGINT UNSIGNED NULL` | Родительский комментарий (дерево)   |
| `content`    | `TEXT`                 | Текст комментария                   |
| `edited_at`  | `DATETIME NULL`        | Время последней правки; `NULL` — не редактировался |
| `created_at` | `DATETIME`             | Дата публикации                     |
| `updated_at` | `DATETIME`             | Дата последнего изменения           |

`parent_id` ссылается на эту же таблицу. При удалении родителя его ответы
не удаляются, а становятся корневыми (`SET NULL`). Приложение должно
проверять, что родитель относится к тому же `post_id`.

### `post_reactions` — реакции на сообщения

| Поле         | Тип                              | Назначение                    |
| ------------ | -------------------------------- | ----------------------------- |
| `id`         | `BIGINT UNSIGNED`                | Первичный ключ                |
| `post_id`    | `BIGINT UNSIGNED`                | Сообщение                     |
| `user_id`    | `BIGINT UNSIGNED`                | Кто поставил реакцию          |
| `reaction`   | `ENUM('like','useful','thanks')` | Вид реакции                   |
| `created_at` | `DATETIME`                       | Когда поставлена              |

Уникальный ключ `(user_id, post_id)` разрешает только одну реакцию
пользователя на сообщение. Связи с `posts` и `users` удаляются каскадно.

### `comment_reactions` — реакции на комментарии

| Поле         | Тип                              | Назначение                    |
| ------------ | -------------------------------- | ----------------------------- |
| `id`         | `BIGINT UNSIGNED`                | Первичный ключ                |
| `comment_id` | `BIGINT UNSIGNED`                | Комментарий                   |
| `user_id`    | `BIGINT UNSIGNED`                | Кто поставил реакцию          |
| `reaction`   | `ENUM('like','useful','thanks')` | Вид реакции                   |
| `created_at` | `DATETIME`                       | Когда поставлена              |

Уникальный ключ `(user_id, comment_id)` разрешает только одну реакцию
пользователя на комментарий. Связи с `comments` и `users` удаляются
каскадно.

### `attachments` — вложения

| Поле            | Тип                      | Назначение                         |
| --------------- | ------------------------ | ---------------------------------- |
| `id`            | `BIGINT UNSIGNED`        | Первичный ключ                     |
| `user_id`       | `BIGINT UNSIGNED NULL`   | Кто загрузил файл                  |
| `target_type`   | `ENUM('post','comment')` | Тип объекта                        |
| `target_id`     | `BIGINT UNSIGNED`        | ID поста или комментария           |
| `original_name` | `VARCHAR(255)`           | Исходное имя файла                 |
| `storage_path`  | `VARCHAR(500)`           | Путь к файлу на диске              |
| `mime_type`     | `VARCHAR(150)`           | MIME-тип                           |
| `size_bytes`    | `BIGINT UNSIGNED`        | Размер файла в байтах              |
| `created_at`    | `DATETIME`               | Когда файл загружен                |

В БД хранится только путь. Сам файл лежит вне веб-корня и отдаётся
контроллером после проверки прав.

### `reports` — жалобы

| Поле          | Тип                                      | Назначение                       |
| ------------- | ---------------------------------------- | -------------------------------- |
| `id`          | `BIGINT UNSIGNED`                        | Первичный ключ                   |
| `reporter_id` | `BIGINT UNSIGNED NULL`                   | Кто пожаловался                  |
| `target_type` | `ENUM('thread','post','comment')`        | Тип объекта жалобы               |
| `target_id`   | `BIGINT UNSIGNED`                        | ID объекта                       |
| `reason`      | `VARCHAR(1000)`                          | Причина жалобы                   |
| `status`      | `ENUM('open','reviewed','dismissed')`    | Статус рассмотрения              |
| `reviewed_by` | `BIGINT UNSIGNED NULL`                   | Модератор, рассмотревший жалобу  |
| `reviewed_at` | `DATETIME NULL`                          | Когда жалоба рассмотрена         |
| `created_at`  | `DATETIME`                               | Когда подана                     |
| `updated_at`  | `DATETIME`                               | Дата последнего изменения        |

## Демонстрационные данные

`database/seed.sql` наполняет базу данными для локальной проверки:

- 3 пользователя: `admin@example.com` / `Admin123!`,
  `moderator@example.com` / `Moder123!`, `user@example.com` / `User1234!`;
- 9 глав курса;
- 4 раздела форума, 3 темы, 6 сообщений, 5 комментариев;
- 5 реакций и 1 открытая жалоба.

Вложения не добавляются: для них нужны реальные файлы в storage.
Пароли демонстрационные и не должны использоваться в production.

## Что появится позже

Схема намеренно не включает таблицы, которые относятся к будущим задачам:
`notifications`, `audit_log`, `password_resets`, `remember_tokens`, а также
полнотекстовые индексы для поиска по форуму. Их лучше добавлять отдельными
миграциями, когда появится соответствующий функционал.

## Как проверить схему и данные

Подключение из PHP:

```bash
docker compose exec php php bin/check-db.php
```

Учебная страница PDO:

```text
http://localhost:8080/pdo
```

Список таблиц — после входа в контейнер (`make shell-db`):

```bash
mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "SHOW TABLES;"
```

Проверить количество строк в основных таблицах:

```bash
mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "
SELECT 'users' AS table_name, COUNT(*) AS rows_count FROM users
UNION ALL SELECT 'chapters', COUNT(*) FROM chapters
UNION ALL SELECT 'threads', COUNT(*) FROM threads
UNION ALL SELECT 'posts', COUNT(*) FROM posts
UNION ALL SELECT 'comments', COUNT(*) FROM comments;"
```

Пересоздать локальную БД с нуля (удаляет все данные):

```bash
docker compose down -v
docker compose up -d --build
```

Или одной командой: `make db-reset`.

Скрипты также можно применить вручную к пустой базе:
`database/ddl.sql` — структура, затем `database/seed.sql` — данные.
Для БД с данными используйте миграции (появятся в следующих задачах):
`down -v` уничтожает всё содержимое volume.
