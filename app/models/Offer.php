<?php

class Offer
{
    public static function published(
        ?string $category = null,
        string $search = ''
    ): array {
        $sql = '
            SELECT
                o.*,
                p.company_name,
                c.name AS category_name,
                c.icon
            FROM offers o
            JOIN partners p ON p.id = o.partner_id
            JOIN categories c ON c.id = o.category_id
            WHERE o.status = "published"
              AND o.end_date >= CURDATE()
        ';

        $arguments = [];

        if ($category) {
            $sql .= ' AND c.id = ?';

            $arguments[] = $category;
        }

        if ($search !== '') {
            $sql .= '
                AND (
                    o.title LIKE ?
                    OR o.city LIKE ?
                    OR p.company_name LIKE ?
                )
            ';

            $searchTerm = '%' . $search . '%';

            $arguments[] = $searchTerm;
            $arguments[] = $searchTerm;
            $arguments[] = $searchTerm;
        }

        $sql .= ' ORDER BY o.created_at DESC';

        $statement = Database::connect()->prepare($sql);

        $statement->execute($arguments);

        return $statement->fetchAll();
    }

    public static function all(): array
    {
        $statement = Database::connect()->query(
            '
            SELECT
                o.*,
                p.company_name,
                c.name AS category_name,
                c.icon
            FROM offers o
            JOIN partners p ON p.id = o.partner_id
            JOIN categories c ON c.id = o.category_id
            ORDER BY o.created_at DESC
            '
        );

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::connect()->prepare(
            '
            SELECT
                o.*,
                p.company_name,
                c.name AS category_name,
                c.icon
            FROM offers o
            JOIN partners p ON p.id = o.partner_id
            JOIN categories c ON c.id = o.category_id
            WHERE o.id = ?
            LIMIT 1
            '
        );

        $statement->execute([$id]);

        return $statement->fetch() ?: null;
    }

    public static function byPartner(int $partnerId): array
    {
        $statement = Database::connect()->prepare(
            '
            SELECT
                o.*,
                c.name AS category_name,
                c.icon
            FROM offers o
            JOIN categories c ON c.id = o.category_id
            WHERE o.partner_id = ?
            ORDER BY o.created_at DESC
            '
        );

        $statement->execute([$partnerId]);

        return $statement->fetchAll();
    }

    public static function create(
        int $partnerId,
        array $data
    ): int {
        $statement = Database::connect()->prepare(
            '
            INSERT INTO offers (
                partner_id,
                category_id,
                title,
                description,
                city,
                original_price,
                discounted_price,
                available_places,
                start_date,
                end_date,
                status
            )
            VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, "pending"
            )
            '
        );

        $statement->execute([
            $partnerId,
            $data['category_id'],
            $data['title'],
            $data['description'],
            $data['city'],
            $data['original_price'],
            $data['discounted_price'],
            $data['available_places'],
            $data['start_date'],
            $data['end_date']
        ]);

        return (int) Database::connect()->lastInsertId();
    }

    public static function update(
        int $id,
        array $data
    ): void {
        $statement = Database::connect()->prepare(
            '
            UPDATE offers
            SET
                category_id = ?,
                title = ?,
                description = ?,
                city = ?,
                original_price = ?,
                discounted_price = ?,
                available_places = ?,
                start_date = ?,
                end_date = ?,
                status = ?
            WHERE id = ?
            '
        );

        $statement->execute([
            $data['category_id'],
            $data['title'],
            $data['description'],
            $data['city'],
            $data['original_price'],
            $data['discounted_price'],
            $data['available_places'],
            $data['start_date'],
            $data['end_date'],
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
            UPDATE offers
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
            DELETE FROM offers
            WHERE id = ?
            '
        );

        $statement->execute([$id]);
    }
}