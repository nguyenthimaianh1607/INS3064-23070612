<?php
declare(strict_types=1);

final class ProductModel
{
    public static function page(string $search, ?int $category, int $page): array
    {
        $params = [];
        $clauses = [];
        if ($search !== '') {
            $clauses[] = "p.name LIKE ? ESCAPE '!'";
            $params[] = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }
        if ($category !== null) {
            $clauses[] = 'p.category_id = ?';
            $params[] = $category;
        }
        $where = $clauses ? ' WHERE ' . implode(' AND ', $clauses) : '';
        $total = (int) Database::run('SELECT COUNT(*) FROM products p' . $where, $params)->fetchColumn();
        $pages = max(1, (int) ceil($total / 10));
        $page = min($page, $pages);
        $products = Database::run(
            'SELECT p.*, c.name AS category_name FROM products p
             LEFT JOIN categories c ON c.id = p.category_id' . $where
            . ' ORDER BY p.created_at DESC, p.id DESC LIMIT ? OFFSET ?',
            [...$params, 10, ($page - 1) * 10]
        )->fetchAll();
        return compact('products', 'total', 'page', 'pages');
    }

    public static function find(int $id): ?array
    {
        return Database::run('SELECT p.*, c.name AS category_name FROM products p
            LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?', [$id])->fetch() ?: null;
    }

    public static function lock(int $id): ?array
    {
        return Database::run('SELECT * FROM products WHERE id = ? FOR UPDATE', [$id])->fetch() ?: null;
    }

    public static function create(array $product, ?string $image): int
    {
        Database::run('INSERT INTO products (name, description, price, category_id, image)
                       VALUES (?, ?, ?, ?, ?)', [
            $product['name'], $product['description'], $product['price'], $product['category_id'], $image,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $product, ?string $image): void
    {
        Database::run('UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, image = ?
                       WHERE id = ?', [
            $product['name'], $product['description'], $product['price'], $product['category_id'], $image, $id,
        ]);
    }

    public static function delete(int $id): void
    {
        Database::run('DELETE FROM products WHERE id = ?', [$id]);
    }
}
