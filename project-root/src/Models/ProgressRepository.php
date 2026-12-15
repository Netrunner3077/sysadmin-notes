<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class ProgressRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function isCompleted(int $userId, int $chapterId): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM user_progress WHERE user_id = :user_id AND chapter_id = :chapter_id LIMIT 1'
        );
        $statement->execute(['user_id' => $userId, 'chapter_id' => $chapterId]);

        return $statement->fetchColumn() !== false;
    }

    public function markCompleted(int $userId, int $chapterId): void
    {
        $statement = $this->pdo->prepare(
            'INSERT IGNORE INTO user_progress (user_id, chapter_id, completed_at)
             VALUES (:user_id, :chapter_id, UTC_TIMESTAMP())'
        );
        $statement->execute(['user_id' => $userId, 'chapter_id' => $chapterId]);
    }

    public function countForUser(int $userId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM user_progress WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);

        return (int) $statement->fetchColumn();
    }
}
