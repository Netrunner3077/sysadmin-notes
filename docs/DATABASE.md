# Схема базы данных

Документ фиксирует начальную схему MySQL для проекта **SysAdmin Notes**
(задача PHP-17). На этом этапе приложение ещё не читает данные из БД:
контент глав по-прежнему лежит в `src/Models/Chapter.php` и шаблонах.
Схема подготовлена как фундамент для следующих задач (авторизация,
прогресс, форум, админка).

DDL-скрипт: [`docker/mysql/init/01_schema.sql`](../docker/mysql/init/01_schema.sql).
Он предназначен для автоматического выполнения при первом создании
контейнера `db` (Docker-интеграция — задача PHP-18). Повторно скрипт
не запускается, пока существует named volume `db_data`.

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

## Связи между таблицами

```mermaid
erDiagram
    USERS ||--o{ USER_PROGRESS : "проходит"
    CHAPTERS ||--o{ USER_PROGRESS : "отмечается"
    USERS ||--o{ THREADS : "создаёт"
    BOARDS ||--o{ THREADS : "содержит"
    THREADS ||--o{ POSTS : "содержит"
    USERS ||--o{ POSTS : "пишет"
    POSTS ||--o{ COMMENTS : "обсуждается"
    COMMENTS ||--o{ COMMENTS : "ответ"
    USERS ||--o{ COMMENTS : "пишет"
    USERS ||--o{ REACTIONS : "ставит"
    POSTS ||..o{ REACTIONS : "получает"
    COMMENTS ||..o{ REACTIONS : "получает"
    USERS ||--o{ ATTACHMENTS : "загружает"
    POSTS ||..o{ ATTACHMENTS : "имеет"
    COMMENTS ||..o{ ATTACHMENTS : "имеет"
    USERS ||--o{ REPORTS : "подаёт"
    USERS ||--o{ REPORTS : "рассматривает"
```

Пунктирные связи — полиморфные (`target_type` + `target_id`). Для них
нельзя создать обычный `FOREIGN KEY`: целостность обеспечивает код
приложения.

## Таблицы

### `users` — пользователи

| Поле                | Тип                                             | Назначение                                  |
| ------------------- | ----------------------------------------------- | ------------------------------------------- |
| `id`                | `BIGINT UNSIGNED`                               | Первичный ключ                              |
| `name`              | `VARCHAR(100)`                                  | Отображаемое имя                            |
| `email`             | `VARCHAR(255)`                                  | Логин, уникальный                           |
| `password_hash`     | `VARCHAR(255)`                                  | Хеш пароля, не сам пароль                   |
| `role`              | `ENUM('user','moderator','admin')`              | Роль для разграничения прав                 |
| `avatar_path`       | `VARCHAR(255) NULL`                             | Путь к аватару                              |
| `bio`               | `VARCHAR(500) NULL`                             | Краткая информация о пользователе           |
| `is_blocked`        | `TINYINT(1)`                                    | Признак блокировки                          |
| `email_verified_at` | `DATETIME NULL`                                 | Когда подтверждён email                     |
| `last_login_at`     | `DATETIME NULL`                                 | Последний успешный вход                     |
| `created_at`        | `DATETIME`                                      | Дата регистрации                            |
| `updated_at`        | `DATETIME`                                      | Дата последнего изменения                   |

Индексы: уникальный `email`, обычный `role`.

### `chapters` — главы курса

| Поле           | Тип                       | Назначение                                   |
| -------------- | ------------------------- | -------------------------------------------- |
| `id`           | `BIGINT UNSIGNED`         | Первичный ключ                               |
| `slug`         | `VARCHAR(100)`            | URL-идентификатор (`intro`, `networks`, …)   |
| `title`        | `VARCHAR(255)`            | Заголовок страницы                           |
| `part`         | `TINYINT UNSIGNED`        | Номер части курса, 1–3                       |
| `label`        | `VARCHAR(255)`            | Короткое название для навигации              |
| `description`  | `VARCHAR(500) NULL`       | Описание для карточки                        |
| `content`      | `MEDIUMTEXT NULL`         | HTML/Markdown главы (пока не используется)   |
| `sort_order`   | `SMALLINT UNSIGNED`       | Порядок внутри части                         |
| `is_published` | `TINYINT(1)`              | Показывать ли главу на сайте                 |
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
| `user_id`      | `BIGINT UNSIGNED NULL` | Автор темы                            |
| `title`        | `VARCHAR(255)`       | Заголовок темы                          |
| `slug`         | `VARCHAR(255)`       | URL-идентификатор внутри раздела        |
| `is_pinned`    | `TINYINT(1)`         | Закреплена ли тема                      |
| `is_locked`    | `TINYINT(1)`         | Закрыта ли тема для новых сообщений     |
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
| `user_id`    | `BIGINT UNSIGNED NULL` | Автор сообщения                |
| `content`    | `MEDIUMTEXT`           | Текст в Markdown/HTML          |
| `is_edited`  | `TINYINT(1)`           | Был ли пост отредактирован     |
| `edited_at`  | `DATETIME NULL`        | Время последней правки         |
| `created_at` | `DATETIME`             | Дата публикации                |
| `updated_at` | `DATETIME`             | Дата последнего изменения      |

При удалении темы её сообщения удаляются каскадно. При удалении автора
посты остаются с `user_id = NULL`.

### `comments` — комментарии

| Поле         | Тип                    | Назначение                          |
| ------------ | ---------------------- | ----------------------------------- |
| `id`         | `BIGINT UNSIGNED`      | Первичный ключ                      |
| `post_id`    | `BIGINT UNSIGNED`      | Пост, который комментируют          |
| `user_id`    | `BIGINT UNSIGNED NULL` | Автор комментария                   |
| `parent_id`  | `BIGINT UNSIGNED NULL` | Родительский комментарий (дерево)   |
| `content`    | `TEXT`                 | Текст комментария                   |
| `is_edited`  | `TINYINT(1)`           | Был ли комментарий отредактирован   |
| `edited_at`  | `DATETIME NULL`        | Время последней правки              |
| `created_at` | `DATETIME`             | Дата публикации                     |
| `updated_at` | `DATETIME`             | Дата последнего изменения           |

`parent_id` ссылается на эту же таблицу. При удалении родителя его ответы
не удаляются, а становятся корневыми (`SET NULL`). Приложение должно
проверять, что родитель относится к тому же `post_id`.

### `reactions` — реакции

| Поле          | Тип                                | Назначение                    |
| ------------- | ---------------------------------- | ----------------------------- |
| `id`          | `BIGINT UNSIGNED`                  | Первичный ключ                |
| `user_id`     | `BIGINT UNSIGNED`                  | Кто поставил реакцию          |
| `target_type` | `ENUM('post','comment')`           | Тип объекта                   |
| `target_id`   | `BIGINT UNSIGNED`                  | ID поста или комментария      |
| `reaction`    | `ENUM('like','useful','thanks')`   | Вид реакции                   |
| `created_at`  | `DATETIME`                         | Когда поставлена              |

Уникальный ключ `(user_id, target_type, target_id)` разрешает только одну
реакцию пользователя на объект. Полиморфная связь не может иметь
`FOREIGN KEY`; при удалении поста или комментария реакции должен удалять
код приложения.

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

## Что появится позже

Схема намеренно не включает таблицы, которые относятся к будущим задачам:
`notifications`, `audit_log`, `password_resets`, `remember_tokens`, а также
полнотекстовые индексы для поиска по форуму. Их лучше добавлять отдельными
миграциями, когда появится соответствующий функционал.

## Как проверить схему

Команды ниже заработают после задачи PHP-18, когда сервис `db` появится
в `docker-compose.yml`.

Подключение из PHP:

```bash
docker compose exec php php bin/check-db.php
```

Список таблиц — после входа в контейнер (`make shell-db`):

```bash
mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE" -e "SHOW TABLES;"
```

Изменить схему в разработке можно двумя способами:

1. Для чистой локальной БД — удалить volume и запустить контейнеры заново:
   `docker compose down -v`, затем `docker compose up -d --build`.
2. Для БД с данными — применять SQL вручную или через миграции
   (появятся в следующих задачах). `down -v` уничтожает все данные.
