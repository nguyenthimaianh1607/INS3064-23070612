<?php
require_once __DIR__ . '/config.php';

$products = [];
$dbError = '';
try {
    $pdo = getPdo();
    $products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
} catch (PDOException $e) {
    $dbError = 'Could not connect to product_manager_db. Please import setup.sql first.';
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager — Session 12</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h1>Product Manager</h1>
            <div class="nav-links">
                <a class="btn btn-secondary" href="dashboard.php">Dashboard Stats</a>
                <a class="btn btn-primary" href="create.php">+ New Product</a>
            </div>
        </div>

        <?php if ($dbError !== ''): ?>
            <div class="alert alert-error"><?php echo e($dbError); ?></div>
        <?php endif; ?>
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
                <?php echo e($flash['message']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <?php if (empty($products)): ?>
                <p>No products yet. Click <strong>New Product</strong> to add one.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($p['image']) && is_file(__DIR__ . '/uploads/' . $p['image'])): ?>
                                        <img class="thumb" src="uploads/<?php echo e($p['image']); ?>" alt="">
                                    <?php else: ?>
                                        <div class="no-thumb">N/A</div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo e($p['name']); ?></strong></td>
                                <td><?php echo e($p['category']); ?></td>
                                <td>$<?php echo number_format((float) $p['price'], 2); ?></td>
                                <td><?php echo (int) $p['stock']; ?></td>
                                <td>
                                    <a class="btn btn-secondary btn-sm" href="edit.php?id=<?php echo (int) $p['id']; ?>">Edit</a>
                                    <form method="post" action="delete.php" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                        <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
