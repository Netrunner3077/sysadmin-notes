<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class ChapterRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function published(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description, sort_order, updated_at
             FROM chapters
             WHERE published_at IS NOT NULL AND published_at <= UTC_TIMESTAMP()
             ORDER BY part, sort_order, id'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function all(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description, published_at, sort_order,
                    updated_at,
                    (SELECT COUNT(*) FROM chapter_comments c WHERE c.chapter_id = chapters.id) AS comments_count
             FROM chapters
             ORDER BY part, sort_order, id'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function findBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $sql = 'SELECT id, slug, title, part, label, description, content, sort_order,
                       published_at, updated_at
                FROM chapters
                WHERE slug = :slug';
        if ($publishedOnly) {
            $sql .= ' AND published_at IS NOT NULL AND published_at <= UTC_TIMESTAMP()';
        }
        $sql .= ' LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute(['slug' => $slug]);
        $chapter = $statement->fetch();

        return $chapter === false ? null : $chapter;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, part, label, description, content, sort_order,
                    published_at, updated_at
             FROM chapters
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $chapter = $statement->fetch();

        return $chapter === false ? null : $chapter;
    }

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

    public function slugExists(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT 1 FROM chapters WHERE slug = :slug';
        $params = ['slug' => $slug];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }
        $sql .= ' LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchColumn() !== false;
    }

    public function create(array $data): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO chapters
                (slug, title, part, label, description, content, sort_order, published_at, created_at, updated_at)
             VALUES
                (:slug, :title, :part, :label, :description, :content, :sort_order, :published_at,
                 UTC_TIMESTAMP(), UTC_TIMESTAMP())'
        );
        $statement->execute([
            'slug' => $data['slug'],
            'title' => $data['title'],
            'part' => $data['part'],
            'label' => $data['label'],
            'description' => $data['description'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
            'published_at' => $data['published_at'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE chapters
             SET slug = :slug, title = :title, part = :part, label = :label,
                 description = :description, content = :content, sort_order = :sort_order,
                 published_at = :published_at, updated_at = UTC_TIMESTAMP()
             WHERE id = :id'
        );
        $statement->execute([
            'slug' => $data['slug'],
            'title' => $data['title'],
            'part' => $data['part'],
            'label' => $data['label'],
            'description' => $data['description'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
            'published_at' => $data['published_at'],
            'id' => $id,
        ]);
    }

    public function nextPrevious(array $chapters, string $slug): array
    {
        $previous = null;
        $next = null;
        $found = false;

        foreach ($chapters as $chapter) {
            if ($found) {
                $next = $chapter;
                break;
            }

            if ($chapter['slug'] === $slug) {
                $found = true;
                continue;
            }

            $previous = $chapter;
        }

        return ['previous' => $previous, 'next' => $next];
    }

    public function countPublished(): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*)
             FROM chapters
             WHERE published_at IS NOT NULL AND published_at <= UTC_TIMESTAMP()'
        );
        $statement->execute();

        return (int) $statement->fetchColumn();
    }
}
