<?php

class ProductModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(?string $search = null, ?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.category_id, p.name, p.sku, p.price, p.stock, p.description, p.image_path, p.created_at,
                       c.name AS category_name
                FROM products p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE 1 = 1';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' AND (p.name LIKE :search_name OR p.sku LIKE :search_sku)';
            $wildcard = '%' . $search . '%';
            $params[':search_name'] = $wildcard;
            $params[':search_sku']  = $wildcard;
        }

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= ' AND p.category_id = :category_id';
            $params[':category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY p.created_at DESC, p.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.category_id, p.name, p.sku, p.price, p.stock, p.description, p.image_path, p.created_at,
                    c.name AS category_name
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (category_id, name, sku, price, stock, description, image_path, created_by)
             VALUES (:category_id, :name, :sku, :price, :stock, :description, :image_path, :created_by)'
        );
        $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name'        => $data['name'],
            ':sku'         => $data['sku'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':description' => $data['description'],
            ':image_path'  => $data['image_path'],
            ':created_by'  => $data['created_by'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 sku = :sku,
                 price = :price,
                 stock = :stock,
                 description = :description,
                 image_path = :image_path
             WHERE id = :id'
        );
        return $stmt->execute([
            ':category_id' => $data['category_id'],
            ':name'        => $data['name'],
            ':sku'         => $data['sku'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':description' => $data['description'],
            ':image_path'  => $data['image_path'],
            ':id'          => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
