<?php
session_start();

// Allowed gender options for server-side validation
$allowedGenders = ['Male', 'Female', 'Other'];

// Initialize form values (preserve from session if returning, or empty defaults)
$fullName = $_SESSION['registration']['full_name'] ?? '';
$email    = $_SESSION['registration']['email'] ?? '';
$age      = $_SESSION['registration']['age'] ?? '';
$gender   = $_SESSION['registration']['gender'] ?? '';

$errors = [];

// Handle form submission via POST
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $fullName        = trim($_POST['full_name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $age             = trim($_POST['age'] ?? '');
    $gender          = $_POST['gender'] ?? '';

    // 1. Validate Full Name
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters long.';
    }

    // 2. Validate Email
    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address (e.g., name@example.com).';
    }

    // 3. Validate Password (minimum 6 characters)
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    // 4. Validate Confirm Password
    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirmPassword !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // 5. Validate Age (integer between 10 and 100)
    if ($age === '') {
        $errors['age'] = 'Age is required.';
    } elseif (filter_var($age, FILTER_VALIDATE_INT) === false) {
        $errors['age'] = 'Age must be a valid whole number.';
    } else {
        $ageInt = (int) $age;
        if ($ageInt < 10 || $ageInt > 100) {
            $errors['age'] = 'Age must be between 10 and 100.';
        }
    }

    // 6. Validate Gender
    if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Please select your gender.';
    }

    // If all checks pass, save registration data to session and redirect
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'full_name'     => $fullName,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'age'           => (int) $age,
            'gender'        => $gender,
            'registered_at' => date('d M Y, H:i'),
        ];

        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration | INS3064</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Multi-page Progress Indicator -->
        <nav class="stepper" aria-label="Form progress">
            <div class="step active">
                <div class="step-circle">1</div>
                <span class="step-label">Registration</span>
            </div>
            <div class="step">
                <div class="step-circle">2</div>
                <span class="step-label">Survey</span>
            </div>
            <div class="step">
                <div class="step-circle">3</div>
                <span class="step-label">Summary</span>
            </div>
        </nav>

        <main class="card">
            <header class="card-banner">
                <span class="banner-tag">Step 1 of 3</span>
                <h1>Create Your Profile</h1>
                <p>Enter your personal details below to begin the registration and developer survey.</p>
            </header>

            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert-error" role="alert">
                        Please fix the highlighted errors below before continuing.
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" novalidate>
                    <div class="form-grid">
                        <!-- Full Name -->
                        <div class="form-group full-width">
                            <label class="field-label" for="full_name">
                                Full Name <span class="required-mark">*</span>
                            </label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="e.g., Nguyen Thi Mai Anh"
                                required
                                class="<?= isset($errors['full_name']) ? 'input-invalid' : '' ?>"
                            >
                            <?php if (isset($errors['full_name'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div class="form-group full-width">
                            <label class="field-label" for="email">
                                Email Address <span class="required-mark">*</span>
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="e.g., student@vnu.edu.vn"
                                required
                                class="<?= isset($errors['email']) ? 'input-invalid' : '' ?>"
                            >
                            <?php if (isset($errors['email'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="field-label" for="password">
                                Password <span class="required-mark">*</span>
                            </label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="At least 6 characters"
                                minlength="6"
                                required
                                class="<?= isset($errors['password']) ? 'input-invalid' : '' ?>"
                            >
                            <?php if (isset($errors['password'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php else: ?>
                                <span class="hint-text">Minimum 6 characters.</span>
                            <?php endif; ?>
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label class="field-label" for="confirm_password">
                                Confirm Password <span class="required-mark">*</span>
                            </label>
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Re-enter password"
                                minlength="6"
                                required
                                class="<?= isset($errors['confirm_password']) ? 'input-invalid' : '' ?>"
                            >
                            <?php if (isset($errors['confirm_password'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Age -->
                        <div class="form-group">
                            <label class="field-label" for="age">
                                Age <span class="required-mark">*</span>
                            </label>
                            <input
                                type="number"
                                id="age"
                                name="age"
                                min="10"
                                max="100"
                                value="<?= htmlspecialchars((string) $age, ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="10 - 100"
                                required
                                class="<?= isset($errors['age']) ? 'input-invalid' : '' ?>"
                            >
                            <?php if (isset($errors['age'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label class="field-label">
                                Gender <span class="required-mark">*</span>
                            </label>
                            <div class="option-group <?= isset($errors['gender']) ? 'group-invalid' : '' ?>">
                                <?php foreach ($allowedGenders as $option): ?>
                                    <label class="option-pill">
                                        <input
                                            type="radio"
                                            name="gender"
                                            value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                                            <?= $gender === $option ? 'checked' : '' ?>
                                            required
                                        >
                                        <span><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php if (isset($errors['gender'])): ?>
                                <span class="error-text"><?= htmlspecialchars($errors['gender'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-actions right">
                        <button type="submit" class="btn btn-primary">
                            Continue to Survey &rarr;
                        </button>
                    </div>
                </form>
            </div>
        </main>

        <footer>
            INS3064 Web Application Development &middot; Session 03
        </footer>
    </div>
</body>
</html>
