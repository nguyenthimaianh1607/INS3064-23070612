<?php
/**
 * File: app/models/ProductModel.php
 * Description: Database operations for products including search, category filter,
 *              pagination (LIMIT/OFFSET), and CRUD via PDO prepared statements.
 */

namespace App\Models;

use PDO;

class ProductModel extends Model
{
    /**
     * Counts total products matching the optional search term and category filter.
     */
    public function countFiltered(string $search = '', ?int $categoryId = null): int
    {
        [$whereSql, $params] = $this->buildFilterClause($search, $categoryId);

        $sql = "SELECT COUNT(*) FROM products p {$whereSql}";
        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => [$val, $type]) {
            $stmt->bindValue($key, $val, $type);
        }

        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Retrieves paginated products with category name, applying search & category filter.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPaginated(
        int $page = 1,
        int $perPage = 10,
        string $search = '',
        ?int $categoryId = null
    ): array {
        [$whereSql, $params] = $this->buildFilterClause($search, $categoryId);
        $offset = max(0, ($page - 1) * $perPage);

        $sql = "SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                       p.created_at, p.updated_at, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                {$whereSql}
                ORDER BY p.created_at DESC, p.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => [$val, $type]) {
            $stmt->bindValue($key, $val, $type);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Finds a single product by ID along with its category name.
     *
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $sql = 'SELECT p.id, p.name, p.description, p.price, p.category_id, p.image,
                       p.created_at, p.updated_at, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * Inserts a new product record.
     *
     * @param array<string, mixed> $data
     */
    public function create(array $data): bool
    {
        $sql = 'INSERT INTO products (name, description, price, category_id, image)
                VALUES (:name, :description, :price, :category_id, :image)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
        ]);
    }

    /**
     * Updates an existing product record.
     *
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE products
                SET name = :name,
                    description = :description,
                    price = :price,
                    category_id = :category_id,
                    image = :image
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name'        => $data['name'],
            ':description' => ($data['description'] ?? '') !== '' ? $data['description'] : null,
            ':price'       => $data['price'],
            ':category_id' => $data['category_id'],
            ':image'       => $data['image'],
            ':id'          => $id,
        ]);
    }

    /**
     * Deletes a product record by ID.
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Builds parameterized WHERE clause for search and category filtering.
     *
     * @return array{0: string, 1: array<string, array{0: mixed, 1: int}>}
     */
    private function buildFilterClause(string $search, ?int $categoryId): array
    {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = 'p.name LIKE :search';
            $params[':search'] = ['%' . $search . '%', PDO::PARAM_STR];
        }

        if ($categoryId !== null && $categoryId > 0) {
            $conditions[] = 'p.category_id = :category_id';
            $params[':category_id'] = [$categoryId, PDO::PARAM_INT];
        }

        $whereSql = !empty($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$whereSql, $params];
    }
}
