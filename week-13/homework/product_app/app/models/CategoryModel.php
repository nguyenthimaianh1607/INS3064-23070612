<?php
declare(strict_types=1);

final class CategoryModel
{
    public static function all(): array
    {
        return Database::run('SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id, c.name, c.description, c.created_at
            ORDER BY c.name, c.id')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT * FROM categories WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function create(string $name, string $description): void
    {
        Database::run('INSERT INTO categories (name, description) VALUES (?, ?)', [$name, $description]);
    }

    public static function update(int $id, string $name, string $description): void
    {
        Database::run('UPDATE categories SET name = ?, description = ? WHERE id = ?', [
            $name, $description, $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        return Database::run('DELETE FROM categories WHERE id = ?', [$id])->rowCount() === 1;
    }
}
