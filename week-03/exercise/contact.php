<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 3 - Exercise A (Contact Form)
 */

// Initialize form fields and state
$name    = "";
$email   = "";
$phone   = "";
$message = "";
$errors  = [];
$success = false;

// Process POST submission
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $name    = trim($_POST["name"]    ?? "");
    $email   = trim($_POST["email"]   ?? "");
    $phone   = trim($_POST["phone"]   ?? "");
    $message = trim($_POST["message"] ?? "");

    // Validate Full Name
    if ($name === "") {
        $errors[] = "Full Name is required.";
    } elseif (mb_strlen($name) < 2) {
        $errors[] = "Full Name must be at least 2 characters.";
    }

    // Validate Email
    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate Phone Number (10-11 digits)
    if ($phone === "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = "Phone number must be 10-11 digits.";
    }

    // Validate Message
    if ($message === "") {
        $errors[] = "Message is required.";
    } elseif (mb_strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters.";
    }

    if (empty($errors)) {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"], input[type="email"], textarea {
            width: 100%; padding: 10px; border: 2px solid #dddddd;
            border-radius: 6px; font-size: 14px; box-sizing: border-box;
        }
        textarea { height: 100px; resize: vertical; }
        button {
            background-color: #3498db; color: #ffffff; padding: 12px 30px;
            border: none; border-radius: 6px; font-size: 16px; cursor: pointer;
        }
        button:hover { background-color: #2980b9; }
        .success { background-color: #d4edda; border: 1px solid #28a745; color: #155724; padding: 15px; border-radius: 6px; margin-bottom: 18px; }
        .error   { background-color: #f8d7da; border: 1px solid #dc3545; color: #721c24; padding: 15px; border-radius: 6px; margin-bottom: 18px; }
        .error-list { margin: 0; padding-left: 20px; }
    </style>
</head>
<body>
    <h1>Contact Form</h1>

    <?php if ($success): ?>
        <div class="success">
            <h3>Message Sent Successfully!</h3>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Message:</strong> <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <h3>Please fix the following errors:</h3>
            <ul class="error-list">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <div class="form-group">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name"
                   value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="Enter your full name">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="example@email.com">
        </div>
        <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone"
                   value="<?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="0912345678">
        </div>
        <div class="form-group">
            <label for="message">Message:</label>
            <textarea id="message" name="message"
                      placeholder="Write your message here (min 10 characters)..."><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        <button type="submit">Send Message</button>
    </form>
</body>
</html>
