<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Небольшая сводка по данным сайта для учебной страницы PDO.
 */
final class StatsRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /**
     * @return array{
     *     users: int,
     *     chapters: int,
     *     threads: int,
     *     posts: int,
     *     comments: int
     * }
     */
    public function summary(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT
                (SELECT COUNT(*) FROM users) AS users,
                (SELECT COUNT(*) FROM chapters) AS chapters,
                (SELECT COUNT(*) FROM threads) AS threads,
                (SELECT COUNT(*) FROM posts) AS posts,
                (SELECT COUNT(*) FROM comments) AS comments'
        );
        $statement->execute();

        $row = $statement->fetch() ?: [];

        return [
            'users' => (int) ($row['users'] ?? 0),
            'chapters' => (int) ($row['chapters'] ?? 0),
            'threads' => (int) ($row['threads'] ?? 0),
            'posts' => (int) ($row['posts'] ?? 0),
            'comments' => (int) ($row['comments'] ?? 0),
        ];
    }
}
