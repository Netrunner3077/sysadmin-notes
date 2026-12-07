# ER-диаграмма и предметная область

Документ описывает модель данных **SysAdmin Notes**: сущности, их связи
и правила предметной области. Структура таблиц и типы полей — в
[`DATABASE.md`](DATABASE.md), DDL — в [`database/ddl.sql`](../database/ddl.sql).

## Предметная область

Сайт объединяет три сценария:

1. **Обучение.** Пользователь читает главы курса и отмечает пройденные.
2. **Общение.** Пользователь создаёт темы на форуме, пишет сообщения,
   отвечает на комментарии и ставит реакции.
3. **Модерация.** Пользователи с ролью `moderator` или `admin` рассматривают
   жалобы, блокируют нарушителей и следят за порядком.

Из этих сценариев выделяются пять групп сущностей:

| Группа          | Таблицы                                      | Назначение                                      |
| --------------- | -------------------------------------------- | ----------------------------------------------- |
| Пользователи    | `users`                                      | Аккаунты, роли, блокировка, профиль             |
| Курс            | `chapters`, `user_progress`                  | Главы и отметки о прохождении                   |
| Форум           | `boards`, `threads`, `posts`, `comments`     | Разделы, темы, сообщения и дерево ответов       |
| Вовлечённость   | `post_reactions`, `comment_reactions`, `attachments` | Реакции и файлы                          |
| Модерация       | `reports`                                    | Жалобы на контент и их статусы                  |

### Почему сущности выделены именно так

- **`users`** — единая точка идентификации. Роль хранится в самой таблице,
  потому что на первом этапе не нужна отдельная система прав.
- **`chapters`** — контент курса. `slug` даёт чистый URL, `part` и
  `sort_order` — навигацию, `published_at` — дату публикации и черновик.
- **`user_progress`** — связь многие-ко-многим между пользователями и
  главами. Составной первичный ключ не даёт отметить главу дважды.
- **`boards` → `threads` → `posts` → `comments`** — иерархия форума.
  Комментарии образуют дерево через `parent_id`.
- **`post_reactions`** и **`comment_reactions`** — отдельные таблицы реакций
  с настоящими внешними ключами на сообщения и комментарии.
- **`attachments`** — полиморфная сущность: одна таблица обслуживает
  вложения сообщений и комментариев.
- **`reports`** — модерация. Жалоба может ссылаться на тему, сообщение или
  комментарий, а `reviewed_by` фиксирует модератора.

## ER-диаграмма

```mermaid
erDiagram
    USERS {
        BIGINT id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password_hash
        ENUM role
        DATETIME blocked_at
        DATETIME created_at
    }

    CHAPTERS {
        BIGINT id PK
        VARCHAR slug UK
        VARCHAR title
        TINYINT part
        VARCHAR label
        SMALLINT sort_order
        DATETIME published_at
    }

    USER_PROGRESS {
        BIGINT user_id PK
        BIGINT chapter_id PK
        DATETIME completed_at
    }

    BOARDS {
        BIGINT id PK
        VARCHAR slug UK
        VARCHAR title
        SMALLINT sort_order
        TINYINT is_visible
    }

    THREADS {
        BIGINT id PK
        BIGINT board_id FK
        BIGINT author_id FK
        VARCHAR title
        VARCHAR slug
        TINYINT is_pinned
        DATETIME locked_at
        INT views_count
        DATETIME last_post_at
    }

    POSTS {
        BIGINT id PK
        BIGINT thread_id FK
        BIGINT author_id FK
        MEDIUMTEXT content
        DATETIME edited_at
        DATETIME created_at
    }

    COMMENTS {
        BIGINT id PK
        BIGINT post_id FK
        BIGINT author_id FK
        BIGINT parent_id FK
        TEXT content
        DATETIME edited_at
        DATETIME created_at
    }

    POST_REACTIONS {
        BIGINT id PK
        BIGINT post_id FK
        BIGINT user_id FK
        ENUM reaction
        DATETIME created_at
    }

    COMMENT_REACTIONS {
        BIGINT id PK
        BIGINT comment_id FK
        BIGINT user_id FK
        ENUM reaction
        DATETIME created_at
    }

    ATTACHMENTS {
        BIGINT id PK
        BIGINT user_id FK
        ENUM target_type
        BIGINT target_id
        VARCHAR original_name
        VARCHAR storage_path UK
        VARCHAR mime_type
        BIGINT size_bytes
    }

    REPORTS {
        BIGINT id PK
        BIGINT reporter_id FK
        ENUM target_type
        BIGINT target_id
        VARCHAR reason
        ENUM status
        BIGINT reviewed_by FK
        DATETIME reviewed_at
    }

    USERS ||--o{ USER_PROGRESS : "проходит"
    CHAPTERS ||--o{ USER_PROGRESS : "отмечается"
    USERS |o--o{ THREADS : "создаёт"
    BOARDS ||--o{ THREADS : "содержит"
    THREADS ||--o{ POSTS : "содержит"
    USERS |o--o{ POSTS : "пишет"
    POSTS ||--o{ COMMENTS : "обсуждается"
    COMMENTS |o--o{ COMMENTS : "ответ"
    USERS |o--o{ COMMENTS : "пишет"
    USERS ||--o{ POST_REACTIONS : "ставит"
    POSTS ||--o{ POST_REACTIONS : "получает"
    USERS ||--o{ COMMENT_REACTIONS : "ставит"
    COMMENTS ||--o{ COMMENT_REACTIONS : "получает"
    USERS |o--o{ ATTACHMENTS : "загружает"
    POSTS ||..o{ ATTACHMENTS : "имеет"
    COMMENTS ||..o{ ATTACHMENTS : "имеет"
    THREADS ||..o{ REPORTS : "получает жалобу"
    POSTS ||..o{ REPORTS : "получает жалобу"
    COMMENTS ||..o{ REPORTS : "получает жалобу"
    USERS |o--o{ REPORTS : "подаёт"
    USERS |o--o{ REPORTS : "рассматривает"
```

Обозначения:

- `||--o{` — обязательная связь «один к нулю или многим» с внешним ключом.
- `|o--o{` — необязательная связь: внешний ключ может быть `NULL`,
  например после удаления автора.
- `||..o{` — полиморфная связь без внешнего ключа. Целостность обеспечивает
  приложение.
- `PK` — первичный ключ, `FK` — внешний ключ, `UK` — уникальный индекс.
- У `USER_PROGRESS` обе колонки входят в составной первичный ключ и
  одновременно являются внешними ключами.

## Кардинальности и правила

| Связь                          | Кардинальность | Правило удаления      |
| ------------------------------ | -------------- | --------------------- |
| `users` → `user_progress`      | 1 : N          | `ON DELETE CASCADE`   |
| `chapters` → `user_progress`   | 1 : N          | `ON DELETE CASCADE`   |
| `users` → `threads`            | 0..1 : N       | `ON DELETE SET NULL`  |
| `boards` → `threads`           | 1 : N          | `ON DELETE CASCADE`   |
| `threads` → `posts`            | 1 : N          | `ON DELETE CASCADE`   |
| `users` → `posts`              | 0..1 : N       | `ON DELETE SET NULL`  |
| `posts` → `comments`           | 1 : N          | `ON DELETE CASCADE`   |
| `comments` → `comments`        | 0..1 : N       | `ON DELETE SET NULL`  |
| `users` → `comments`           | 0..1 : N       | `ON DELETE SET NULL`  |
| `users` → `post_reactions`     | 1 : N          | `ON DELETE CASCADE`   |
| `users` → `comment_reactions`  | 1 : N          | `ON DELETE CASCADE`   |
| `users` → `attachments`        | 0..1 : N       | `ON DELETE SET NULL`  |
| `users` → `reports` (reporter) | 0..1 : N       | `ON DELETE SET NULL`  |
| `users` → `reports` (reviewer) | 0..1 : N       | `ON DELETE SET NULL`  |

### Полиморфные связи

`attachments` и `reports` хранят пару `target_type` + `target_id`.
Так одна таблица может ссылаться на разные сущности:

- `attachments.target_type`: `post` или `comment`;
- `reports.target_type`: `thread`, `post` или `comment`.

MySQL не позволяет сделать внешний ключ на «одну из нескольких таблиц».
Поэтому при удалении контента приложение обязано отдельно удалять связанные
вложения и жалобы. Реакции вынесены в отдельные таблицы `post_reactions` и
`comment_reactions`, поэтому у них есть обычные внешние ключи и каскадное
удаление.

## Бизнес-правила

1. Email пользователя уникален; пароль хранится только как хеш.
2. Одна глава отмечается пользователем не более одного раза.
3. Тема принадлежит одному разделу; пара `(board_id, slug)` уникальна.
4. Сообщение принадлежит одной теме; комментарий — одному сообщению.
5. Комментарий может иметь родителя только в пределах того же сообщения.
   Это правило проверяет приложение, а не БД.
6. Пользователь ставит не более одной реакции на один объект.
7. Удаление пользователя не удаляет его форумный контент: автор становится
   `NULL`. Прогресс и реакции удаляются каскадно.
8. Удаление раздела форума удаляет его темы, сообщения и комментарии.
9. Жалоба имеет статус `open`, `reviewed` или `dismissed`; рассматривает её
   пользователь с ролью `moderator` или `admin`.

## Связанные файлы

- [`database/ddl.sql`](../database/ddl.sql) — структура БД.
- [`database/seed.sql`](../database/seed.sql) — демонстрационные данные.
- [`docs/DATABASE.md`](DATABASE.md) — типы полей, индексы и соглашения.
