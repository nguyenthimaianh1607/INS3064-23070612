<?php
session_start();

// Access guard: redirect to registration if Step 1 data is missing
if (empty($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

// Allowed options for server-side validation
$allowedLanguages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$allowedLevels    = ['Beginner', 'Intermediate', 'Advanced'];
$allowedInterests = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI / Machine Learning',
    'UI/UX Design',
];

// Preserve previously saved survey data if user comes back
$language  = $_SESSION['survey']['language'] ?? '';
$level     = $_SESSION['survey']['experience_level'] ?? '';
$interests = $_SESSION['survey']['interests'] ?? [];

$errors = [];

// Handle survey form submission via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language  = $_POST['language'] ?? '';
    $level     = $_POST['experience_level'] ?? '';
    $interests = $_POST['interests'] ?? [];

    // Ensure interests is an array
    if (!is_array($interests)) {
        $interests = [];
    }

    // 1. Validate Favorite Programming Language
    if ($language === '' || !in_array($language, $allowedLanguages, true)) {
        $errors['language'] = 'Please select your favorite programming language.';
    }

    // 2. Validate Experience Level
    if ($level === '' || !in_array($level, $allowedLevels, true)) {
        $errors['experience_level'] = 'Please choose your experience level.';
    }

    // 3. Validate Interests (at least one valid checkbox selected)
    $validInterests = array_values(array_intersect($interests, $allowedInterests));
    if (empty($validInterests)) {
        $errors['interests'] = 'Please select at least one area of interest.';
    }

    // If valid, merge survey data into session and redirect to summary page
    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'         => $language,
            'experience_level' => $level,
            'interests'        => $validInterests,
        ];

        header('Location: summary.php');
        exit;
    }
}

$userName = $_SESSION['registration']['full_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Developer Survey | INS3064</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Multi-page Progress Indicator -->
        <nav class="stepper" aria-label="Form progress">
            <div class="step completed">
                <div class="step-circle">&#10003;</div>
                <span class="step-label">Registration</span>
            </div>
            <div class="step active">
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
                <span class="banner-tag">Step 2 of 3</span>
                <h1>Quick Tech Survey</h1>
                <p>Welcome, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>! Tell us a little about your technical background.</p>
            </header>

            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert-error" role="alert">
                        Please complete all required survey fields before submitting.
                    </div>
                <?php endif; ?>

                <form action="survey.php" method="POST" novalidate>
                    <!-- Favorite Programming Language -->
                    <div class="form-group">
                        <label class="field-label" for="language">
                            Favorite Programming Language <span class="required-mark">*</span>
                        </label>
                        <select
                            id="language"
                            name="language"
                            required
                            class="<?= isset($errors['language']) ? 'input-invalid' : '' ?>"
                        >
                            <option value="">-- Choose a language --</option>
                            <?php foreach ($allowedLanguages as $langOption): ?>
                                <option
                                    value="<?= htmlspecialchars($langOption, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $language === $langOption ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($langOption, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors['language'])): ?>
                            <span class="error-text"><?= htmlspecialchars($errors['language'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Experience Level -->
                    <div class="form-group">
                        <label class="field-label">
                            Experience Level <span class="required-mark">*</span>
                        </label>
                        <div class="option-group <?= isset($errors['experience_level']) ? 'group-invalid' : '' ?>">
                            <?php foreach ($allowedLevels as $levelOption): ?>
                                <label class="option-pill">
                                    <input
                                        type="radio"
                                        name="experience_level"
                                        value="<?= htmlspecialchars($levelOption, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $level === $levelOption ? 'checked' : '' ?>
                                        required
                                    >
                                    <span><?= htmlspecialchars($levelOption, ENT_QUOTES, 'UTF-8') ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (isset($errors['experience_level'])): ?>
                            <span class="error-text"><?= htmlspecialchars($errors['experience_level'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Interests -->
                    <div class="form-group">
                        <label class="field-label">
                            Areas of Interest <span class="required-mark">*</span>
                        </label>
                        <span class="hint-text" style="margin-bottom: 8px;">Select at least one topic you enjoy or want to learn.</span>
                        <div class="option-grid <?= isset($errors['interests']) ? 'group-invalid' : '' ?>">
                            <?php foreach ($allowedInterests as $interestOption): ?>
                                <label class="option-pill">
                                    <input
                                        type="checkbox"
                                        name="interests[]"
                                        value="<?= htmlspecialchars($interestOption, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= in_array($interestOption, $interests, true) ? 'checked' : '' ?>
                                    >
                                    <span><?= htmlspecialchars($interestOption, ENT_QUOTES, 'UTF-8') ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <?php if (isset($errors['interests'])): ?>
                            <span class="error-text"><?= htmlspecialchars($errors['interests'], ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <a href="register.php" class="btn btn-secondary">&larr; Back to Registration</a>
                        <button type="submit" class="btn btn-primary">
                            View Summary &rarr;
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
