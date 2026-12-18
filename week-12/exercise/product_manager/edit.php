<?php
require_once __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$pdo = getPdo();
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Invalid form token.';
    }
    $name        = trim((string) ($_POST['name'] ?? ''));
    $category    = trim((string) ($_POST['category'] ?? 'General'));
    $price       = trim((string) ($_POST['price'] ?? ''));
    $stock       = trim((string) ($_POST['stock'] ?? '0'));
    $description = trim((string) ($_POST['description'] ?? ''));

    if ($name === '') $errors[] = 'Product name is required.';
    if (!is_numeric($price) || (float) $price < 0) $errors[] = 'Valid price is required.';
    if (!ctype_digit($stock)) $errors[] = 'Stock must be a non-negative integer.';

    $uploadErr = null;
    $newImage = handleImageUpload($_FILES['image'] ?? [], $uploadErr);
    if ($uploadErr !== null) $errors[] = $uploadErr;

    if (empty($errors)) {
        $finalImage = $newImage ?? $product['image'];
        $upd = $pdo->prepare(
            'UPDATE products SET name = :n, category = :c, price = :p, stock = :s, description = :d, image = :i WHERE id = :id'
        );
        $upd->execute([
            ':n' => $name, ':c' => $category ?: 'General', ':p' => (float) $price,
            ':s' => (int) $stock, ':d' => $description, ':i' => $finalImage, ':id' => $id,
        ]);
        setFlash('success', 'Product updated successfully.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="topbar">
            <h1>Edit Product #<?php echo $id; ?></h1>
            <a class="btn btn-secondary" href="index.php">&larr; Back</a>
        </div>
        <div class="card">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error"><?php echo e(implode(' ', $errors)); ?></div>
            <?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <div class="form-group"><label>Name</label><input type="text" name="name" value="<?php echo e($product['name']); ?>" required></div>
                <div class="form-group"><label>Category</label><input type="text" name="category" value="<?php echo e($product['category']); ?>"></div>
                <div class="form-group"><label>Price ($)</label><input type="number" step="0.01" min="0" name="price" value="<?php echo e((string) $product['price']); ?>" required></div>
                <div class="form-group"><label>Stock</label><input type="number" min="0" name="stock" value="<?php echo e((string) $product['stock']); ?>" required></div>
                <div class="form-group"><label>Description</label><textarea name="description"><?php echo e((string) $product['description']); ?></textarea></div>
                <div class="form-group"><label>Replace Image (optional)</label><input type="file" name="image" accept="image/*"></div>
                <button type="submit" class="btn btn-primary">Update Product</button>
            </form>
        </div>
    </div>
</body>
</html>
