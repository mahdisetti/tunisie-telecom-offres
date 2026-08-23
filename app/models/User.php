<?php

class User
{
    public static function findByEmail(string $email): ?array
    {
        $statement = Database::connect()->prepare(
            'SELECT *
             FROM users
             WHERE email = ?
             LIMIT 1'
        );

        $statement->execute([$email]);

        return $statement->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connect()->prepare(
            'SELECT
                id,
                full_name,
                email,
                role,
                status,
                created_at
             FROM users
             WHERE id = ?'
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $statement = Database::connect()->prepare(
            'INSERT INTO users (
                full_name,
                email,
                password_hash,
                role,
                status
            )
            VALUES (?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $data['full_name'],
            $data['email'],
            password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            $data['role'],
            $data['status'] ?? 'pending'
        ]);

        return (int) Database::connect()->lastInsertId();
    }

    public static function byRole(string $role): array
    {
        $statement = Database::connect()->prepare(
            'SELECT
                id,
                full_name,
                email,
                role,
                status,
                created_at
             FROM users
             WHERE role = ?
             ORDER BY created_at DESC'
        );

        $statement->execute([$role]);

        return $statement->fetchAll();
    }

    public static function update(
        int $id,
        array $data
    ): void {
        $statement = Database::connect()->prepare(
            'UPDATE users
             SET
                full_name = ?,
                email = ?,
                status = ?
             WHERE id = ?'
        );

        $statement->execute([
            $data['full_name'],
            $data['email'],
            $data['status'],
            $id
        ]);
    }

    public static function updateStatus(
        int $id,
        string $status
    ): void {
        $statement = Database::connect()->prepare(
            'UPDATE users
             SET status = ?
             WHERE id = ?'
        );

        $statement->execute([
            $status,
            $id
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::connect()->prepare(
            'DELETE FROM users
             WHERE id = ?'
        );

        $statement->execute([$id]);
    }
}