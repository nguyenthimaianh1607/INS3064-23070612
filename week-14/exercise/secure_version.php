<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Exercise:   Session 14 - Exercise C (Hardened Replacement for vulnerable.php)
 */

require_once __DIR__ . '/config.php';

$search = trim((string) ($_GET['q'] ?? ''));
$results = [];
$error = '';

if ($search !== '') {
    try {
        $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
        $stmt = getPdo()->prepare('SELECT id, username, email, created_at FROM users WHERE username LIKE :q ORDER BY username ASC LIMIT 20');
        $stmt->execute([':q' => '%' . $escaped . '%']);
        $results = $stmt->fetchAll();
    } catch (PDOException $ex) {
        error_log('Search error: ' . $ex->getMessage());
        $error = 'Search is temporarily unavailable.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure User Directory — Session 14</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; max-width: 680px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; }
        input { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 6px; width: 280px; }
        button { padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 9px; border-bottom: 1px solid #e2e8f0; text-align: left; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Secure User Lookup</h1>
        <form method="get">
            <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Search by username...">
            <button type="submit">Search</button>
        </form>
        <?php if ($error !== ''): ?>
            <p style="color:#b91c1c;"><?php echo e($error); ?></p>
        <?php elseif ($search !== ''): ?>
            <table>
                <thead><tr><th>ID</th><th>Username</th><th>Email</th></tr></thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr><td colspan="3">No matching users found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td><?php echo (int) $r['id']; ?></td>
                                <td><?php echo e($r['username']); ?></td>
                                <td><?php echo e($r['email']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
