<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Запросы к таблице chapters через PDO.
 *
 * Все значения, которые приходят извне, передаются в execute(),
 * а не склеиваются с SQL-строкой.
 */
final class ChapterRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return list<array<string, mixed>> */
    public function published(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description, published_at
             FROM chapters
             WHERE published_at IS NOT NULL AND published_at <= UTC_TIMESTAMP()
             ORDER BY part, sort_order, id'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    /**
     * Поиск по названию и описанию главы.
     *
     * LIKE-шаблон собирается отдельно: prepared statement защищает
     * от SQL-инъекции, но символы % и _ внутри запроса всё равно
     * нужно экранировать, иначе они сработают как wildcard.
     *
     * @return list<array<string, mixed>>
     */
    public function search(string $term): array
    {
        $like = '%' . addcslashes($term, '\\%_') . '%';

        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description
             FROM chapters
             WHERE published_at IS NOT NULL
               AND published_at <= UTC_TIMESTAMP()
               AND (title LIKE :title_term OR description LIKE :description_term)
             ORDER BY part, sort_order, id
             LIMIT 20'
        );
        $statement->execute([
            'title_term' => $like,
            'description_term' => $like,
        ]);

        return $statement->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description, content, published_at
             FROM chapters
             WHERE slug = :slug
               AND published_at IS NOT NULL
               AND published_at <= UTC_TIMESTAMP()
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);

        $chapter = $statement->fetch();

        return $chapter === false ? null : $chapter;
    }
}
