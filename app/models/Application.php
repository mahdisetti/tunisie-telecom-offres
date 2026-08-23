<?php

class Application
{
    public static function create(
        int $employeeId,
        int $offerId,
        array $data
    ): int {
        $statement = Database::connect()->prepare(
            '
            INSERT INTO applications (
                employee_id,
                offer_id,
                beneficiary_count,
                preferred_date,
                notes,
                status
            )
            VALUES (?, ?, ?, ?, ?, "pending")
            '
        );

        $statement->execute([
            $employeeId,
            $offerId,
            $data['beneficiary_count'],
            $data['preferred_date'],
            $data['notes'] ?? ''
        ]);

        return (int) Database::connect()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connect()->prepare(
            '
            SELECT
                a.*,
                o.title,
                o.original_price,
                o.discounted_price,
                p.company_name,
                u.full_name,
                u.email,
                e.employee_number
            FROM applications a
            JOIN offers o
                ON o.id = a.offer_id
            JOIN partners p
                ON p.id = o.partner_id
            JOIN employees e
                ON e.id = a.employee_id
            JOIN users u
                ON u.id = e.user_id
            WHERE a.id = ?
            LIMIT 1
            '
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public static function byEmployee(
        int $employeeId
    ): array {
        $statement = Database::connect()->prepare(
            '
            SELECT
                a.*,
                o.title,
                p.company_name
            FROM applications a
            JOIN offers o
                ON o.id = a.offer_id
            JOIN partners p
                ON p.id = o.partner_id
            WHERE a.employee_id = ?
            ORDER BY a.created_at DESC
            '
        );

        $statement->execute([$employeeId]);

        return $statement->fetchAll();
    }

    public static function byPartner(
        int $partnerId
    ): array {
        $statement = Database::connect()->prepare(
            '
            SELECT
                a.*,
                o.title,
                u.full_name,
                e.employee_number
            FROM applications a
            JOIN offers o
                ON o.id = a.offer_id
            JOIN employees e
                ON e.id = a.employee_id
            JOIN users u
                ON u.id = e.user_id
            WHERE o.partner_id = ?
            ORDER BY a.created_at DESC
            '
        );

        $statement->execute([$partnerId]);

        return $statement->fetchAll();
    }

    public static function all(): array
    {
        $statement = Database::connect()->query(
            '
            SELECT
                a.*,
                o.title,
                p.company_name,
                u.full_name,
                e.employee_number
            FROM applications a
            JOIN offers o
                ON o.id = a.offer_id
            JOIN partners p
                ON p.id = o.partner_id
            JOIN employees e
                ON e.id = a.employee_id
            JOIN users u
                ON u.id = e.user_id
            ORDER BY a.created_at DESC
            '
        );

        return $statement->fetchAll();
    }

    public static function update(
        int $id,
        array $data
    ): void {
        $statement = Database::connect()->prepare(
            '
            UPDATE applications
            SET
                beneficiary_count = ?,
                preferred_date = ?,
                notes = ?,
                status = ?
            WHERE id = ?
            '
        );

        $statement->execute([
            $data['beneficiary_count'],
            $data['preferred_date'],
            $data['notes'] ?? '',
            $data['status'],
            $id
        ]);
    }

    public static function updateStatus(
        int $id,
        string $status
    ): void {
        $statement = Database::connect()->prepare(
            '
            UPDATE applications
            SET status = ?
            WHERE id = ?
            '
        );

        $statement->execute([
            $status,
            $id
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::connect()->prepare(
            '
            DELETE FROM applications
            WHERE id = ?
            '
        );

        $statement->execute([$id]);
    }
}