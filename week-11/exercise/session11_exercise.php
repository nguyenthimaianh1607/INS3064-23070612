<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Exercise:   Session 11 - Exercise A Test Harness
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/product_model.php';

$error = '';
$allProducts = [];
$searchHits = [];

try {
    $pdo = getDatabaseConnection();
    $model = new ProductModel($pdo);
    $allProducts = $model->all();
    $searchHits = $model->search('a');
} catch (PDOException $e) {
    $error = 'Database connection failed. Please import week-10/exercise/setup.sql into MySQL.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session 11 — ProductModel Test</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; max-width: 780px; margin: 36px auto; padding: 0 16px; color: #1f2937; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; margin-bottom: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 9px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; }
        a.btn { display: inline-block; padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>ProductModel Class Test (Exercise A)</h1>
        <p><a class="btn" href="index.php">Open MVC Mini Project (Exercises B &amp; C)</a></p>
        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php else: ?>
            <p>Total products loaded via <code>ProductModel::all()</code>: <strong><?php echo count($allProducts); ?></strong></p>
            <p>Products matching <code>search('a')</code>: <strong><?php echo count($searchHits); ?></strong></p>
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th></tr></thead>
                <tbody>
                    <?php foreach ($allProducts as $item): ?>
                        <tr>
                            <td><?php echo (int) $item['id']; ?></td>
                            <td><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>$<?php echo number_format((float) $item['price'], 2); ?></td>
                            <td><?php echo (int) $item['stock']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
