<?php

class Partner
{
    public static function create(
        int $userId,
        array $data
    ): int {
        $statement = Database::connect()->prepare(
            'INSERT INTO partners (
                user_id,
                company_name,
                company_type,
                registration_number,
                city,
                phone
            )
            VALUES (?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $userId,
            $data['company_name'],
            $data['company_type'],
            $data['registration_number'],
            $data['city'] ?? '',
            $data['phone'] ?? ''
        ]);

        return (int) Database::connect()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connect()->prepare(
            'SELECT
                p.*,
                u.full_name,
                u.email,
                u.status
             FROM partners p
             JOIN users u ON u.id = p.user_id
             WHERE p.id = ?
             LIMIT 1'
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public static function byUser(int $userId): ?array
    {
        $statement = Database::connect()->prepare(
            'SELECT
                p.*,
                u.full_name,
                u.email,
                u.status
             FROM partners p
             JOIN users u ON u.id = p.user_id
             WHERE p.user_id = ?
             LIMIT 1'
        );

        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    public static function all(): array
    {
        $statement = Database::connect()->query(
            'SELECT
                p.*,
                u.full_name,
                u.email,
                u.status
             FROM partners p
             JOIN users u ON u.id = p.user_id
             ORDER BY p.created_at DESC'
        );

        return $statement->fetchAll();
    }

    public static function update(
        int $id,
        array $data
    ): void {
        $statement = Database::connect()->prepare(
            'UPDATE partners
             SET
                company_name = ?,
                company_type = ?,
                registration_number = ?,
                city = ?,
                phone = ?
             WHERE id = ?'
        );

        $statement->execute([
            $data['company_name'],
            $data['company_type'],
            $data['registration_number'],
            $data['city'],
            $data['phone'],
            $id
        ]);
    }

    public static function delete(int $id): void
    {
        $database = Database::connect();

        $partner = self::find($id);

        if (!$partner) {
            return;
        }

        $database->beginTransaction();

        try {
            /*
             * La suppression du compte utilisateur supprime aussi le partenaire
             * grâce à ON DELETE CASCADE sur partners.user_id.
             *
             * Si des offres sont associées au partenaire, MySQL peut bloquer
             * cette suppression afin de conserver l’historique.
             */
            $statement = $database->prepare(
                'DELETE FROM users
                 WHERE id = ?'
            );

            $statement->execute([
                $partner['user_id']
            ]);

            $database->commit();
        } catch (Throwable $exception) {
            $database->rollBack();

            throw $exception;
        }
    }
}