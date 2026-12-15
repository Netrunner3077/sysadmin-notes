<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Str;
use PDO;
use Throwable;

final class ForumRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function boards(): array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.id, b.slug, b.title, b.description,
                    (SELECT COUNT(*) FROM threads t WHERE t.board_id = b.id) AS threads_count,
                    (SELECT COUNT(*) FROM posts p
                     JOIN threads t ON t.id = p.thread_id
                     WHERE t.board_id = b.id) AS posts_count
             FROM boards b
             WHERE b.is_visible = 1
             ORDER BY b.sort_order, b.id'
        );
        $statement->execute();

        return $statement->fetchAll();
    }

    public function boardById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, description
             FROM boards
             WHERE id = :id AND is_visible = 1
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $board = $statement->fetch();

        return $board === false ? null : $board;
    }

    public function boardBySlug(string $slug): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, slug, title, description
             FROM boards
             WHERE slug = :slug AND is_visible = 1
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        $board = $statement->fetch();

        return $board === false ? null : $board;
    }

    public function threads(?int $boardId = null, int $limit = 50): array
    {
        $limit = max(1, min(100, $limit));
        $sql = 'SELECT t.id, t.title, t.slug, t.is_pinned, t.locked_at, t.views_count,
                       t.last_post_at, t.created_at,
                       b.slug AS board_slug, b.title AS board_title,
                       u.username, u.name, u.avatar_path,
                       (SELECT COUNT(*) FROM posts p WHERE p.thread_id = t.id) AS posts_count
                FROM threads t
                JOIN boards b ON b.id = t.board_id
                LEFT JOIN users u ON u.id = t.author_id
                WHERE b.is_visible = 1';
        $params = [];
        if ($boardId !== null) {
            $sql .= ' AND t.board_id = :board_id';
            $params['board_id'] = $boardId;
        }
        $sql .= ' ORDER BY t.is_pinned DESC, COALESCE(t.last_post_at, t.created_at) DESC LIMIT ' . $limit;

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public function boardThreadCount(int $boardId): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM threads WHERE board_id = :board_id'
        );
        $statement->execute(['board_id' => $boardId]);

        return (int) $statement->fetchColumn();
    }

    public function threadById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT t.id, t.title, t.slug, t.is_pinned, t.locked_at, t.views_count,
                    t.last_post_at, t.created_at,
                    b.id AS board_id, b.slug AS board_slug, b.title AS board_title,
                    u.username, u.name, u.avatar_path,
                    (SELECT COUNT(*) FROM posts p WHERE p.thread_id = t.id) AS posts_count
             FROM threads t
             JOIN boards b ON b.id = t.board_id
             LEFT JOIN users u ON u.id = t.author_id
             WHERE t.id = :id AND b.is_visible = 1
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $thread = $statement->fetch();

        return $thread === false ? null : $thread;
    }

    public function posts(int $threadId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id, p.content, p.edited_at, p.created_at,
                    u.id AS author_id, u.username, u.name, u.avatar_path, u.role
             FROM posts p
             LEFT JOIN users u ON u.id = p.author_id
             WHERE p.thread_id = :thread_id
             ORDER BY p.created_at, p.id'
        );
        $statement->execute(['thread_id' => $threadId]);

        return $statement->fetchAll();
    }

    public function boardSlugExists(string $slug): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM boards WHERE slug = :slug LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);

        return $statement->fetchColumn() !== false;
    }

    public function createBoard(string $slug, string $title, string $description, int $sortOrder): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO boards
                (slug, title, description, sort_order, is_visible, created_at, updated_at)
             VALUES
                (:slug, :title, :description, :sort_order, 1, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
        );
        $statement->execute([
            'slug' => $slug,
            'title' => $title,
            'description' => $description,
            'sort_order' => $sortOrder,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function createThread(int $boardId, int $userId, string $title, string $content): int
    {
        $base = Str::slug($title, 'thread');
        $slug = $base;
        $counter = 2;
        while ($this->threadSlugExists($boardId, $slug)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        $this->pdo->beginTransaction();
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO threads
                    (board_id, author_id, title, slug, last_post_at, created_at, updated_at)
                 VALUES
                    (:board_id, :author_id, :title, :slug, UTC_TIMESTAMP(), UTC_TIMESTAMP(), UTC_TIMESTAMP())'
            );
            $statement->execute([
                'board_id' => $boardId,
                'author_id' => $userId,
                'title' => $title,
                'slug' => $slug,
            ]);
            $threadId = (int) $this->pdo->lastInsertId();

            $post = $this->pdo->prepare(
                'INSERT INTO posts (thread_id, author_id, content, created_at, updated_at)
                 VALUES (:thread_id, :author_id, :content, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
            );
            $post->execute([
                'thread_id' => $threadId,
                'author_id' => $userId,
                'content' => $content,
            ]);

            $this->pdo->commit();

            return $threadId;
        } catch (Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function createPost(int $threadId, int $userId, string $content): int
    {
        $this->pdo->beginTransaction();
        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO posts (thread_id, author_id, content, created_at, updated_at)
                 VALUES (:thread_id, :author_id, :content, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
            );
            $statement->execute([
                'thread_id' => $threadId,
                'author_id' => $userId,
                'content' => $content,
            ]);
            $postId = (int) $this->pdo->lastInsertId();

            $update = $this->pdo->prepare(
                'UPDATE threads
                 SET last_post_at = UTC_TIMESTAMP(), updated_at = UTC_TIMESTAMP()
                 WHERE id = :id'
            );
            $update->execute(['id' => $threadId]);

            $this->pdo->commit();

            return $postId;
        } catch (Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    public function incrementViews(int $threadId): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE threads SET views_count = views_count + 1 WHERE id = :id'
        );
        $statement->execute(['id' => $threadId]);
    }

    public function countThreads(): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM threads');
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    public function countPosts(): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM posts');
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    private function threadSlugExists(int $boardId, string $slug): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM threads WHERE board_id = :board_id AND slug = :slug LIMIT 1'
        );
        $statement->execute(['board_id' => $boardId, 'slug' => $slug]);

        return $statement->fetchColumn() !== false;
    }
}
