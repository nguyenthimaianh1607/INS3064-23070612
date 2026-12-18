<?php
session_start();

// Handle "Start Over" request: clear and destroy the session, then redirect
if (
    ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_over'])) ||
    (isset($_GET['action']) && $_GET['action'] === 'reset')
) {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Access guard: both registration and survey session data must exist
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$registration = $_SESSION['registration'];
$survey       = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary | INS3064</title>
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
            <div class="step completed">
                <div class="step-circle">&#10003;</div>
                <span class="step-label">Survey</span>
            </div>
            <div class="step active">
                <div class="step-circle">3</div>
                <span class="step-label">Summary</span>
            </div>
        </nav>

        <main class="card">
            <header class="card-banner">
                <span class="banner-tag">Step 3 of 3</span>
                <h1>Submission Summary</h1>
                <p>Review all details collected from your registration and survey responses.</p>
            </header>

            <div class="card-body">
                <!-- Personalized Thank You Banner -->
                <div class="thank-you-box">
                    <div class="thank-you-icon" aria-hidden="true">&#10003;</div>
                    <div>
                        <h2>Thank you, <?= htmlspecialchars($registration['full_name'], ENT_QUOTES, 'UTF-8') ?>!</h2>
                        <p>Your registration and survey responses have been recorded for this session.</p>
                    </div>
                </div>

                <!-- Registration Details -->
                <section class="summary-section">
                    <h3>Registration Information</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Full Name</div>
                            <div class="info-value"><?= htmlspecialchars($registration['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email Address</div>
                            <div class="info-value"><?= htmlspecialchars($registration['email'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Age</div>
                            <div class="info-value"><?= htmlspecialchars((string) $registration['age'], ENT_QUOTES, 'UTF-8') ?> years old</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Gender</div>
                            <div class="info-value"><?= htmlspecialchars($registration['gender'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                    </div>
                </section>

                <!-- Survey Details -->
                <section class="summary-section">
                    <h3>Survey Preferences</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Favorite Language</div>
                            <div class="info-value"><?= htmlspecialchars($survey['language'], ENT_QUOTES, 'UTF-8') ?></div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Experience Level</div>
                            <div class="info-value">
                                <span class="tag-chip accent">
                                    <?= htmlspecialchars($survey['experience_level'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                        </div>
                        <div class="info-item full">
                            <div class="info-label">Selected Interests</div>
                            <div class="tag-list">
                                <?php foreach ($survey['interests'] as $interest): ?>
                                    <span class="tag-chip">
                                        <?= htmlspecialchars($interest, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Action Buttons -->
                <div class="form-actions">
                    <a href="survey.php" class="btn btn-secondary">&larr; Edit Survey</a>
                    <form action="summary.php" method="POST">
                        <button type="submit" name="start_over" value="1" class="btn btn-danger-outline">
                            Start Over
                        </button>
                    </form>
                </div>
            </div>
        </main>

        <footer>
            INS3064 Web Application Development &middot; Session 03
        </footer>
    </div>
</body>
</html>
