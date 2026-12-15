<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class CommentRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function forChapter(int $chapterId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.content, c.created_at, c.author_id,
                    u.username, u.name, u.avatar_path, u.role
             FROM chapter_comments c
             LEFT JOIN users u ON u.id = c.author_id
             WHERE c.chapter_id = :chapter_id
             ORDER BY c.created_at, c.id'
        );
        $statement->execute(['chapter_id' => $chapterId]);

        return $statement->fetchAll();
    }

    public function create(int $chapterId, int $userId, string $content): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO chapter_comments (chapter_id, author_id, content, created_at, updated_at)
             VALUES (:chapter_id, :author_id, :content, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
        );
        $statement->execute([
            'chapter_id' => $chapterId,
            'author_id' => $userId,
            'content' => $content,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function countForChapter(int $chapterId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM chapter_comments WHERE chapter_id = :chapter_id'
        );
        $statement->execute(['chapter_id' => $chapterId]);

        return (int) $statement->fetchColumn();
    }

    public function latest(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $statement = $this->pdo->prepare(
            'SELECT c.id, c.content, c.created_at, ch.slug AS chapter_slug, ch.label AS chapter_label,
                    u.username, u.name, u.avatar_path
             FROM chapter_comments c
             JOIN chapters ch ON ch.id = c.chapter_id
             LEFT JOIN users u ON u.id = c.author_id
             ORDER BY c.created_at DESC
             LIMIT ' . $limit
        );
        $statement->execute();

        return $statement->fetchAll();
    }
}
