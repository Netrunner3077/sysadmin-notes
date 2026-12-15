<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class StatsRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function summary(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM users) AS users,
                (SELECT COUNT(*) FROM chapters) AS chapters,
                (SELECT COUNT(*) FROM threads) AS threads,
                (SELECT COUNT(*) FROM posts) AS posts,
                (SELECT COUNT(*) FROM comments) AS comments,
                (SELECT COUNT(*) FROM chapter_comments) AS chapter_comments'
        );
        $statement->execute();

        $row = $statement->fetch() ?: [];

        return [
            'users' => (int) ($row['users'] ?? 0),
            'chapters' => (int) ($row['chapters'] ?? 0),
            'threads' => (int) ($row['threads'] ?? 0),
            'posts' => (int) ($row['posts'] ?? 0),
            'comments' => (int) ($row['comments'] ?? 0),
            'chapter_comments' => (int) ($row['chapter_comments'] ?? 0),
        ];
    }
}
