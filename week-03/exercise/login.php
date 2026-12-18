<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 3 - Exercise C (Login Form)
 */

session_start();

$validUser   = "admin";
$validPass   = "123456";
$maxAttempts = 3;

// Initialize failed attempts counter in session
if (!isset($_SESSION["attempts"])) {
    $_SESSION["attempts"] = 0;
}

$message  = "";
$msgType  = "";
$loggedIn = false;

// Handle reset action
if (isset($_GET["reset"])) {
    $_SESSION["attempts"] = 0;
    $message = "Attempts counter has been reset.";
    $msgType = "info";
}

// Handle login POST submission
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST" && !isset($_GET["reset"])) {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($_SESSION["attempts"] >= $maxAttempts) {
        $message = "Account locked due to too many failed attempts. Please reset.";
        $msgType = "error";
    } elseif ($username === "" || $password === "") {
        $message = "Please fill in both username and password.";
        $msgType = "error";
    } elseif ($username === $validUser && $password === $validPass) {
        $message  = "Welcome, " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "! Login successful.";
        $msgType  = "success";
        $_SESSION["attempts"] = 0;
        $loggedIn = true;
    } else {
        $_SESSION["attempts"]++;
        $remaining = $maxAttempts - $_SESSION["attempts"];
        if ($remaining <= 0) {
            $message = "Account locked after 3 failed attempts. Please click Reset Attempts.";
        } else {
            $message = "Invalid credentials. " . $remaining . " attempt(s) remaining.";
        }
        $msgType = "error";
    }
}

$isLocked = $_SESSION["attempts"] >= $maxAttempts;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ecf0f1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 350px;
        }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 10px; border: 2px solid #dddddd;
            border-radius: 6px; font-size: 14px; box-sizing: border-box;
        }
        button {
            width: 100%; padding: 12px; background-color: #3498db;
            color: #ffffff; border: none; border-radius: 6px;
            font-size: 16px; cursor: pointer; margin-top: 10px;
        }
        button:hover:not(:disabled) { background-color: #2980b9; }
        button:disabled, input:disabled { background-color: #cccccc; cursor: not-allowed; }
        .msg { padding: 12px; border-radius: 6px; margin-bottom: 15px; text-align: center; }
        .msg.success { background: #d4edda; color: #155724; border: 1px solid #28a745; }
        .msg.error   { background: #f8d7da; color: #721c24; border: 1px solid #dc3545; }
        .msg.info    { background: #d1ecf1; color: #0c5460; border: 1px solid #17a2b8; }
        .reset-link { text-align: center; margin-top: 15px; }
        .reset-link a { color: #3498db; text-decoration: none; }
        .reset-link a:hover { text-decoration: underline; }
        .attempts-info { text-align: center; color: #777777; font-size: 0.9em; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>

        <?php if ($message !== ""): ?>
            <div class="msg <?php echo $msgType; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if (!$loggedIn): ?>
            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username"
                           placeholder="Enter username"
                           <?php echo $isLocked ? "disabled" : ""; ?>>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"
                           placeholder="Enter password"
                           <?php echo $isLocked ? "disabled" : ""; ?>>
                </div>
                <button type="submit" <?php echo $isLocked ? "disabled" : ""; ?>>Login</button>
            </form>
        <?php endif; ?>

        <div class="reset-link">
            <a href="?reset=1">Reset Attempts</a>
        </div>

        <div class="attempts-info">
            Attempts used: <?php echo $_SESSION["attempts"]; ?> / <?php echo $maxAttempts; ?>
        </div>
    </div>
</body>
</html>
