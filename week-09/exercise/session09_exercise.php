<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 9 - In-Class Exercise (Error Handling, Custom Exceptions, Error Logger)
 */

// Custom exception for form validation failures (Exercise B)
class ValidationException extends Exception
{
    private array $fields;

    public function __construct(string $message, array $fields = [], int $code = 422)
    {
        parent::__construct($message, $code);
        $this->fields = $fields;
    }

    public function getFields(): array
    {
        return $this->fields;
    }
}

// Custom exception for simulated database failures (Exercise B)
class DatabaseException extends Exception
{
    public function __construct(string $message, int $code = 500)
    {
        parent::__construct($message, $code);
    }
}

// File-based error and event logger (Exercise C)
class ErrorLogger
{
    private string $logFile;

    public function __construct(string $logFile)
    {
        $this->logFile = $logFile;
        $dir = dirname($logFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    public function log(string $level, string $message): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $cleanMsg  = str_replace(["\r", "\n"], ' ', $message);
        $entry     = sprintf("[%s] [%s] %s%s", $timestamp, strtoupper($level), $cleanMsg, PHP_EOL);
        @file_put_contents($this->logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    public function getRecentLogs(int $limit = 5): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }
        $lines = @file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!is_array($lines) || empty($lines)) {
            return [];
        }
        return array_slice($lines, -$limit);
    }
}

// Controller handling validation and simulated database persistence (Exercise A & B)
class UserRegistrationController
{
    public function validate(array $data): array
    {
        $username = trim((string) ($data['username'] ?? ''));
        $email    = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $confirm  = (string) ($data['confirm_password'] ?? '');

        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Username is required.';
        } elseif (strlen($username) < 3) {
            $errors['username'] = 'Username must be at least 3 characters.';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors['username'] = 'Username may only contain letters, numbers, and underscores.';
        }

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Password is required.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password must be at least 6 characters.';
        }

        if ($confirm !== $password) {
            $errors['confirm_password'] = 'Password confirmation does not match.';
        }

        if (!empty($errors)) {
            throw new ValidationException('Please fix the highlighted validation errors.', $errors);
        }

        return [
            'username' => $username,
            'email'    => $email,
        ];
    }

    public function saveUser(array $user): array
    {
        // Simulated duplicate username check
        if (strtolower($user['username']) === 'admin') {
            throw new ValidationException("Username 'admin' is already taken.", [
                'username' => "Username 'admin' is already taken.",
            ]);
        }

        // Simulated database error trigger for testing
        if (str_starts_with(strtolower($user['username']), 'error_')) {
            throw new DatabaseException('Failed to save user to database.');
        }

        return [
            'id'         => random_int(1000, 9999),
            'username'   => $user['username'],
            'email'      => $user['email'],
            'created_at' => date('Y-m-d H:i:s'),
        ];
    }

    public function register(array $postData): array
    {
        $cleanUser = $this->validate($postData);
        return $this->saveUser($cleanUser);
    }
}

$logger      = new ErrorLogger(__DIR__ . '/logs/error.log');
$controller  = new UserRegistrationController();
$username    = '';
$email       = '';
$fieldErrors = [];
$errorBanner = '';
$errorType   = '';
$savedUser   = null;
$finallyNote = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email    = trim((string) ($_POST['email'] ?? ''));

    try {
        $savedUser = $controller->register($_POST);
        $logger->log('INFO', "User '{$savedUser['username']}' registered successfully (ID #{$savedUser['id']}).");
    } catch (ValidationException $e) {
        $errorType   = 'Validation Error';
        $errorBanner = $e->getMessage();
        $fieldErrors = $e->getFields();
        $logger->log('WARNING', "Validation failed for '{$username}': " . $e->getMessage());
    } catch (DatabaseException $e) {
        $errorType   = 'Database Error';
        $errorBanner = $e->getMessage();
        $logger->log('ERROR', "Database error for '{$username}': " . $e->getMessage());
    } catch (Exception $e) {
        $errorType   = 'Unexpected Error';
        $errorBanner = 'An unexpected error occurred while processing your request.';
        $logger->log('CRITICAL', $e->getMessage());
    } finally {
        $finallyNote = 'Processing attempt completed at ' . date('H:i:s') . '.';
    }
}

$recentLogs = $logger->getRecentLogs(5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session 09 — Error Handling &amp; Debugging</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 32px 16px;
        }
        .container { max-width: 680px; margin: 0 auto; }
        .card {
            background: #ffffff;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
            margin-bottom: 20px;
        }
        h1 { margin: 0 0 6px; font-size: 1.5rem; color: #0f172a; }
        .subtitle { margin: 0 0 20px; color: #64748b; font-size: 0.92rem; }
        .hint {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 0.86rem;
            color: #475569;
            margin-bottom: 18px;
        }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 5px; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        input:focus { outline: none; border-color: #2563eb; }
        .field-error { color: #b91c1c; font-size: 0.84rem; margin-top: 4px; }
        button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .alert { padding: 14px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 0.92rem; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .finally-note { font-size: 0.85rem; color: #475569; margin-top: 12px; }
        h2 { margin: 0 0 12px; font-size: 1.1rem; color: #0f172a; }
        .log-list {
            background: #0f172a;
            color: #e2e8f0;
            padding: 14px;
            border-radius: 8px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.82rem;
            line-height: 1.6;
            overflow-x: auto;
        }
        .log-empty { color: #94a3b8; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>User Registration (Try-Catch &amp; Custom Exceptions)</h1>
            <p class="subtitle">INS3064 Session 09 — Exercises A, B, and C</p>

            <div class="hint">
                <strong>Test cases:</strong> Use <code>admin</code> to trigger a duplicate-username
                <code>ValidationException</code>, or a username starting with <code>error_</code> to trigger a
                <code>DatabaseException</code>.
            </div>

            <?php if ($savedUser !== null): ?>
                <div class="alert alert-success">
                    <strong>Registration successful!</strong><br>
                    User <strong><?php echo htmlspecialchars($savedUser['username'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    (<?php echo htmlspecialchars($savedUser['email'], ENT_QUOTES, 'UTF-8'); ?>) saved with ID #<?php echo $savedUser['id']; ?>.
                </div>
            <?php endif; ?>

            <?php if ($errorBanner !== ''): ?>
                <div class="alert alert-error">
                    <strong><?php echo htmlspecialchars($errorType, ENT_QUOTES, 'UTF-8'); ?>:</strong>
                    <?php echo htmlspecialchars($errorBanner, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="e.g. mai_anh">
                    <?php if (isset($fieldErrors['username'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($fieldErrors['username'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                           value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                           placeholder="name@example.com">
                    <?php if (isset($fieldErrors['email'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($fieldErrors['email'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimum 6 characters">
                    <?php if (isset($fieldErrors['password'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($fieldErrors['password'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                    <?php if (isset($fieldErrors['confirm_password'])): ?>
                        <div class="field-error"><?php echo htmlspecialchars($fieldErrors['confirm_password'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit">Register Account</button>
            </form>

            <?php if ($finallyNote !== ''): ?>
                <p class="finally-note"><?php echo htmlspecialchars($finallyNote, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Recent Error &amp; Activity Log (Last 5 Entries)</h2>
            <div class="log-list">
                <?php if (empty($recentLogs)): ?>
                    <span class="log-empty">No log entries recorded yet. Submit the form above to generate log events.</span>
                <?php else: ?>
                    <?php foreach ($recentLogs as $line): ?>
                        <div><?php echo htmlspecialchars($line, ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
