<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class UserRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, username, name, email, role, avatar_path, bio, blocked_at,
                    email_verified_at, last_login_at, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findCredentials(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, password_hash
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function findByLogin(string $login): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, username, name, email, password_hash, role, avatar_path, bio,
                    blocked_at, email_verified_at
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute(['username' => $login, 'email' => $login]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    public function usernameExists(string $username, ?int $exceptId = null): bool
    {
        return $this->exists('username', $username, $exceptId);
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        return $this->exists('email', $email, $exceptId);
    }

    public function create(string $username, string $name, string $email, string $passwordHash): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (username, name, email, password_hash, role, created_at, updated_at)
             VALUES (:username, :name, :email, :password_hash, :role, UTC_TIMESTAMP(), UTC_TIMESTAMP())'
        );
        $statement->execute([
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => 'user',
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateProfile(int $id, string $username, string $name, string $email, bool $resetVerification): void
    {
        $sql = 'UPDATE users
                SET username = :username, name = :name, email = :email, updated_at = UTC_TIMESTAMP()';
        if ($resetVerification) {
            $sql .= ', email_verified_at = NULL';
        }
        $sql .= ' WHERE id = :id';

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'id' => $id,
        ]);
    }

    public function updateBio(int $id, string $bio): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET bio = :bio, updated_at = UTC_TIMESTAMP() WHERE id = :id'
        );
        $statement->execute(['bio' => $bio, 'id' => $id]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET password_hash = :password_hash, updated_at = UTC_TIMESTAMP() WHERE id = :id'
        );
        $statement->execute(['password_hash' => $passwordHash, 'id' => $id]);
    }

    public function updateAvatar(int $id, ?string $avatarPath): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET avatar_path = :avatar_path, updated_at = UTC_TIMESTAMP() WHERE id = :id'
        );
        $statement->execute(['avatar_path' => $avatarPath, 'id' => $id]);
    }

    public function touchLogin(int $id): void
    {
        $statement = $this->pdo->prepare(
            'UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    private function exists(string $column, string $value, ?int $exceptId): bool
    {
        $allowed = ['username', 'email'];
        if (!in_array($column, $allowed, true)) {
            return true;
        }

        $sql = 'SELECT 1 FROM users WHERE ' . $column . ' = :value';
        $params = ['value' => $value];
        if ($exceptId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $exceptId;
        }
        $sql .= ' LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchColumn() !== false;
    }
}
