<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 10 - In-Class Exercise (PHP with MySQL / PDO CRUD, Search & Pagination)
 */

session_start();

// Database configuration (XAMPP defaults)
$dbHost = '127.0.0.1';
$dbName = 'shop_db';
$dbUser = 'root';
$dbPass = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Exercise A: PDO connection inside try-catch
$pdo = null;
$dbError = '';
try {
    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    $dbError = 'Could not connect to database shop_db. Please import setup.sql in phpMyAdmin and ensure MySQL is running.';
}

$categories  = [];
$products    = [];
$editProduct = null;
$formErrors  = [];
$search      = trim((string) ($_GET['q'] ?? ''));
$page        = max(1, (int) ($_GET['page'] ?? 1));
$perPage     = 5;
$totalRows   = 0;
$totalPages  = 1;

if ($pdo !== null) {
    $categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();

    // Exercise B: Handle Create, Update, and Delete via POST
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
        $token  = (string) ($_POST['csrf_token'] ?? '');
        $action = (string) ($_POST['action'] ?? '');

        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            setFlash('error', 'Invalid form token. Please try again.');
            header('Location: session10_exercise.php');
            exit;
        }

        if ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                setFlash('success', 'Product deleted successfully.');
            }
            header('Location: session10_exercise.php');
            exit;
        }

        if ($action === 'create' || $action === 'update') {
            $id         = (int) ($_POST['id'] ?? 0);
            $name       = trim((string) ($_POST['name'] ?? ''));
            $price      = trim((string) ($_POST['price'] ?? ''));
            $stock      = trim((string) ($_POST['stock'] ?? ''));
            $categoryId = (int) ($_POST['category_id'] ?? 0);

            if ($name === '') {
                $formErrors[] = 'Product name is required.';
            }
            if (!is_numeric($price) || (float) $price < 0) {
                $formErrors[] = 'Price must be a valid non-negative number.';
            }
            if (!ctype_digit($stock)) {
                $formErrors[] = 'Stock must be a non-negative integer.';
            }

            if (empty($formErrors)) {
                $catParam = $categoryId > 0 ? $categoryId : null;
                if ($action === 'create') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO products (name, price, stock, category_id) VALUES (:name, :price, :stock, :category_id)'
                    );
                    $stmt->execute([
                        ':name'        => $name,
                        ':price'       => (float) $price,
                        ':stock'       => (int) $stock,
                        ':category_id' => $catParam,
                    ]);
                    setFlash('success', 'Product created successfully.');
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE products SET name = :name, price = :price, stock = :stock, category_id = :category_id WHERE id = :id'
                    );
                    $stmt->execute([
                        ':name'        => $name,
                        ':price'       => (float) $price,
                        ':stock'       => (int) $stock,
                        ':category_id' => $catParam,
                        ':id'          => $id,
                    ]);
                    setFlash('success', 'Product updated successfully.');
                }
                header('Location: session10_exercise.php');
                exit;
            }
        }
    }

    // Load product for editing if ?edit=ID is provided
    if (isset($_GET['edit'])) {
        $editId = (int) $_GET['edit'];
        if ($editId > 0) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->execute([':id' => $editId]);
            $editProduct = $stmt->fetch() ?: null;
        }
    }

    // Exercise C: Search + Pagination
    $whereSql = '';
    $params   = [];
    if ($search !== '') {
        $whereSql = 'WHERE p.name LIKE :search OR c.name LIKE :search';
        $params[':search'] = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id = c.id {$whereSql}");
    $countStmt->execute($params);
    $totalRows  = (int) $countStmt->fetchColumn();
    $totalPages = max(1, (int) ceil($totalRows / $perPage));
    $page       = min($page, $totalPages);
    $offset     = ($page - 1) * $perPage;

    $listSql = "
        SELECT p.id, p.name, p.price, p.stock, COALESCE(c.name, 'Uncategorized') AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        {$whereSql}
        ORDER BY p.name ASC
        LIMIT :limit OFFSET :offset
    ";
    $listStmt = $pdo->prepare($listSql);
    foreach ($params as $k => $v) {
        $listStmt->bindValue($k, $v, PDO::PARAM_STR);
    }
    $listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->execute();
    $products = $listStmt->fetchAll();
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 10 — PDO Product Manager</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 28px 16px;
        }
        .container { max-width: 960px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.07);
            margin-bottom: 20px;
        }
        h1 { margin: 0 0 6px; font-size: 1.5rem; }
        .subtitle { margin: 0 0 18px; color: #64748b; font-size: 0.92rem; }
        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 16px; }
        input[type="text"], input[type="number"], select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.92rem;
        }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 14px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; }
        .form-grid input, .form-grid select { width: 100%; }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 6px;
            border: none;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-sm { padding: 5px 10px; font-size: 0.82rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; color: #475569; }
        .actions { display: flex; gap: 6px; }
        .alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 16px; font-size: 0.92rem; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .pagination { display: flex; gap: 6px; margin-top: 16px; align-items: center; }
        .page-link {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            color: #1e293b;
            font-size: 0.88rem;
        }
        .page-link.active { background: #2563eb; border-color: #2563eb; color: #ffffff; }
        .empty { padding: 24px; text-align: center; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>PDO Product Manager</h1>
            <p class="subtitle">INS3064 Session 10 — Connect &amp; Read, Full CRUD, Search &amp; Pagination</p>

            <?php if ($dbError !== ''): ?>
                <div class="alert alert-error"><?php echo e($dbError); ?></div>
            <?php endif; ?>

            <?php if ($flash !== null): ?>
                <div class="alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'error'; ?>">
                    <?php echo e($flash['message']); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($formErrors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($formErrors as $err): ?>
                        <div><?php echo e($err); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($pdo !== null): ?>
                <form method="post" action="session10_exercise.php">
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                    <input type="hidden" name="action" value="<?php echo $editProduct ? 'update' : 'create'; ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?php echo (int) $editProduct['id']; ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div>
                            <label for="name">Product Name</label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo e((string) ($editProduct['name'] ?? '')); ?>"
                                   placeholder="Product name">
                        </div>
                        <div>
                            <label for="price">Price ($)</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo e((string) ($editProduct['price'] ?? '')); ?>"
                                   placeholder="0.00">
                        </div>
                        <div>
                            <label for="stock">Stock</label>
                            <input type="number" id="stock" name="stock" min="0" required
                                   value="<?php echo e((string) ($editProduct['stock'] ?? '0')); ?>">
                        </div>
                        <div>
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id">
                                <option value="0">-- None --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo (int) $cat['id']; ?>"
                                        <?php echo ((int) ($editProduct['category_id'] ?? 0) === (int) $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo e($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <?php echo $editProduct ? 'Update Product' : 'Add Product'; ?>
                    </button>
                    <?php if ($editProduct): ?>
                        <a href="session10_exercise.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($pdo !== null): ?>
            <div class="card">
                <form method="get" action="session10_exercise.php" class="toolbar">
                    <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search by product or category..." style="flex:1; min-width:220px;">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($search !== ''): ?>
                        <a href="session10_exercise.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>

                <?php if (empty($products)): ?>
                    <div class="empty">No products found.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td><?php echo (int) $p['id']; ?></td>
                                    <td><?php echo e($p['name']); ?></td>
                                    <td>$<?php echo number_format((float) $p['price'], 2); ?></td>
                                    <td><?php echo (int) $p['stock']; ?></td>
                                    <td><?php echo e($p['category_name']); ?></td>
                                    <td class="actions">
                                        <a href="session10_exercise.php?edit=<?php echo (int) $p['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                        <form method="post" action="session10_exercise.php" onsubmit="return confirm('Delete this product?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="pagination">
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a class="page-link <?php echo $i === $page ? 'active' : ''; ?>"
                               href="?<?php echo http_build_query(['q' => $search, 'page' => $i]); ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
