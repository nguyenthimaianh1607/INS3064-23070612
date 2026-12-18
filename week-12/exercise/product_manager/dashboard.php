<?php
/*
 * Session 12 - Exercise C (Bonus): Dashboard Statistics
 */
require_once __DIR__ . '/config.php';

$stats = ['total_products' => 0, 'total_units' => 0, 'inventory_value' => 0, 'low_stock' => 0];
$byCategory = [];
$dbError = '';

try {
    $pdo = getPdo();
    $stats = $pdo->query(
        'SELECT COUNT(*) AS total_products,
                COALESCE(SUM(stock), 0) AS total_units,
                COALESCE(SUM(price * stock), 0) AS inventory_value,
                SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) AS low_stock
         FROM products'
    )->fetch();

    $byCategory = $pdo->query(
        'SELECT category, COUNT(*) AS item_count, SUM(stock) AS stock_sum, SUM(price * stock) AS cat_value
         FROM products GROUP BY category ORDER BY cat_value DESC'
    )->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Could not load statistics. Please import setup.sql first.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Stats — Session 12</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h1>Inventory Dashboard</h1>
            <a class="btn btn-secondary" href="index.php">&larr; Back to Products</a>
        </div>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error"><?php echo e($dbError); ?></div>
        <?php else: ?>
            <div class="stats-grid">
                <div class="stat-box"><div class="stat-label">Total Products</div><div class="stat-value"><?php echo (int) $stats['total_products']; ?></div></div>
                <div class="stat-box"><div class="stat-label">Total Units</div><div class="stat-value"><?php echo (int) $stats['total_units']; ?></div></div>
                <div class="stat-box"><div class="stat-label">Inventory Value</div><div class="stat-value">$<?php echo number_format((float) $stats['inventory_value'], 2); ?></div></div>
                <div class="stat-box"><div class="stat-label">Low Stock (&lt; 10)</div><div class="stat-value"><?php echo (int) $stats['low_stock']; ?></div></div>
            </div>

            <div class="card">
                <h2>Breakdown by Category</h2>
                <table>
                    <thead><tr><th>Category</th><th>Products</th><th>Total Stock</th><th>Inventory Value</th></tr></thead>
                    <tbody>
                        <?php foreach ($byCategory as $row): ?>
                            <tr>
                                <td><?php echo e($row['category']); ?></td>
                                <td><?php echo (int) $row['item_count']; ?></td>
                                <td><?php echo (int) $row['stock_sum']; ?></td>
                                <td>$<?php echo number_format((float) $row['cat_value'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
