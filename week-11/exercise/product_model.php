<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Exercise:   Session 11 - Exercise A (ProductModel Class)
 */

require_once __DIR__ . '/model.php';

class ProductModel extends Model
{
    protected string $table = 'products';

    public function findByCategory(int $categoryId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM products WHERE category_id = :cat ORDER BY name ASC'
        );
        $stmt->execute([':cat' => $categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword): array
    {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $keyword);
        $stmt = $this->pdo->prepare(
            'SELECT * FROM products WHERE name LIKE :kw ORDER BY name ASC'
        );
        $stmt->execute([':kw' => '%' . $escaped . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $name, float $price, int $stock, ?int $categoryId = null): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (name, price, stock, category_id) VALUES (:name, :price, :stock, :cat)'
        );
        $stmt->execute([
            ':name'  => $name,
            ':price' => $price,
            ':stock' => $stock,
            ':cat'   => $categoryId,
        ]);
        return (int) $this->pdo->lastInsertId();
    }
}
