<?php
/**
 * File: app/models/CategoryModel.php
 * Description: Database operations for categories using PDO prepared statements.
 */

namespace App\Models;

class CategoryModel extends Model
{
    /**
     * Lists all categories with the count of associated products.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllWithProductCount(): array
    {
        $sql = 'SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
                FROM categories c
                LEFT JOIN products p ON p.category_id = c.id
                GROUP BY c.id, c.name, c.description, c.created_at
                ORDER BY c.name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Returns simple list of categories for dropdowns.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT id, name FROM categories ORDER BY name ASC');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Finds a single category by ID.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id, c.name, c.description, c.created_at, COUNT(p.id) AS product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             WHERE c.id = :id
             GROUP BY c.id, c.name, c.description, c.created_at
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Checks if a category name already exists.
     */
    public function nameExists(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name AND id != :id LIMIT 1');
            $stmt->execute([':name' => $name, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE name = :name LIMIT 1');
            $stmt->execute([':name' => $name]);
        }

        return (bool)$stmt->fetch();
    }

    /**
     * Inserts a new category.
     *
     * @param array<string, string|null> $data
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, description) VALUES (:name, :description)'
        );

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
        ]);
    }

    /**
     * Updates an existing category.
     *
     * @param array<string, string|null> $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name = :name, description = :description WHERE id = :id'
        );

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            ':id'          => $id,
        ]);
    }

    /**
     * Deletes a category. Foreign key ON DELETE SET NULL automatically sets
     * category_id = NULL on any linked products to preserve product data.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
