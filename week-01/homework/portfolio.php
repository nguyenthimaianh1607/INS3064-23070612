<?php
// Set local timezone so the timestamp matches Hanoi time
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information variables
$firstName = "Mai Anh";
$lastName = "Nguyen Thi";
$fullName = $lastName . " " . $firstName; // String concatenation
$studentId = "23070XXX"; // Replace with your actual student ID
$major = "Digital Business & E-Commerce Management";
$university = "Vietnam National University, Hanoi";
$city = "Hanoi";
$country = "Vietnam";
$location = "$city, $country"; // Variable interpolation
$email = "maianh.nguyen@example.com"; // Replace with your email
$githubUser = "guswkd00";
$githubUrl = "https://github.com/" . $githubUser; // String concatenation
$initials = "MA";

$tagline = "Undergraduate student in $major based in $location."; // Variable interpolation
$bio = "I am an undergraduate student majoring in Digital Business and E-Commerce Management in Hanoi. Alongside my university studies in web design, databases, and e-commerce systems, I work part-time as a private tutor helping students strengthen their writing and analytical skills. I enjoy building clean, practical web interfaces and organizing complex workflows into simple tools.";

// Education history
$education = [
    [
        "period" => "2023 - Present",
        "school" => $university,
        "program" => "B.S. in " . $major,
        "details" => "Focused on web development, e-commerce management, database systems, and strategic management."
    ],
    [
        "period" => "2020 - 2023",
        "school" => "High School (Update School Name)",
        "program" => "High School Diploma",
        "details" => "Graduated with honors; active in literature study groups and school sports."
    ]
];

// Technical skills with self-assessed proficiency levels
$skills = [
    ["name" => "HTML5 & CSS3", "level" => "Intermediate", "percent" => 78],
    ["name" => "PHP & MySQL", "level" => "Beginner", "percent" => 55],
    ["name" => "JavaScript", "level" => "Beginner", "percent" => 50],
    ["name" => "SQL & Database Design", "level" => "Intermediate", "percent" => 72],
    ["name" => "Git & GitHub", "level" => "Intermediate", "percent" => 70],
    ["name" => "UI/UX Prototyping (Figma)", "level" => "Intermediate", "percent" => 75]
];

// Hobbies and interests
$hobbies = [
    [
        "icon" => "🏀",
        "title" => "Basketball",
        "desc" => "Playing weekly morning games to stay active and unwind after classes."
    ],
    [
        "icon" => "📚",
        "title" => "Literature & Tutoring",
        "desc" => "Reading Vietnamese literature and mentoring K-12 students in essay writing."
    ],
    [
        "icon" => "🎧",
        "title" => "English Learning",
        "desc" => "Practicing academic reading, listening, and vocabulary for IELTS preparation."
    ],
    [
        "icon" => "📝",
        "title" => "Digital Note-Taking",
        "desc" => "Designing study planners, trackers, and structured notes on my tablet."
    ]
];

// Selected coursework projects (extra section)
$projects = [
    [
        "title" => "Delivery Decision Support Interface",
        "tech" => "HTML, CSS, JS, GitHub",
        "summary" => "A web interface prototype for delivery routing and account management developed for a university project."
    ],
    [
        "title" => "Online Course Platform Sitemaps & UI",
        "tech" => "Figma, ERD, System Analysis",
        "summary" => "Designed multi-role portal sitemaps covering Customer, Sales, and Technician workflows."
    ]
];

// Dynamic timestamp required by the assignment
$lastUpdated = date('d M Y, H:i');
$footerNote = "Built with PHP by " . $fullName . " (" . $studentId . ")";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($fullName) ?> | Personal Portfolio</title>
    <style>
        :root {
            --bg-page: #f5f7f4;
            --bg-card: #ffffff;
            --primary: #4f7758;
            --primary-dark: #385840;
            --primary-soft: #e6f0e8;
            --accent: #c97b84;
            --accent-soft: #faeef0;
            --text-main: #253028;
            --text-muted: #5c6b60;
            --border-color: #dce4de;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.65;
            padding: 32px 16px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Header / Profile Card */
        header.profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 5px solid var(--primary);
            border-radius: 14px;
            padding: 32px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 28px;
            box-shadow: 0 4px 14px rgba(37, 48, 40, 0.05);
        }

        .avatar-placeholder {
            width: 112px;
            height: 112px;
            min-width: 112px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-soft), var(--accent-soft));
            border: 3px solid var(--primary);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        .avatar-placeholder span.photo-note {
            font-size: 0.65rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .profile-info h1 {
            color: var(--primary-dark);
            font-size: 1.9rem;
            margin-bottom: 6px;
        }

        .meta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .badge {
            display: inline-block;
            font-size: 0.84rem;
            padding: 4px 12px;
            border-radius: 999px;
            background-color: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 600;
        }

        .badge.accent {
            background-color: var(--accent-soft);
            color: #8f4750;
        }

        .tagline {
            color: var(--text-muted);
            font-size: 0.96rem;
            margin-bottom: 10px;
        }

        .bio {
            font-size: 0.96rem;
            color: var(--text-main);
        }

        /* Shared Section Cards */
        main {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        section.card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 26px 30px;
            box-shadow: 0 3px 10px rgba(37, 48, 40, 0.04);
        }

        section.card h2 {
            color: var(--primary);
            font-size: 1.28rem;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-soft);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Education Timeline */
        .edu-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .edu-item {
            padding: 14px 18px;
            border-left: 4px solid var(--accent);
            background-color: #fafbfa;
            border-radius: 0 10px 10px 0;
        }

        .edu-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .edu-school {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.04rem;
        }

        .edu-period {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-soft);
            padding: 2px 10px;
            border-radius: 999px;
        }

        .edu-program {
            font-weight: 600;
            color: #8f4750;
            font-size: 0.94rem;
            margin-bottom: 4px;
        }

        .edu-details {
            font-size: 0.91rem;
            color: var(--text-muted);
        }

        /* Technical Skills Grid */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
        }

        .skill-box {
            padding: 14px 16px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            background-color: #fcfdfc;
        }

        .skill-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .skill-name {
            font-weight: 600;
            font-size: 0.96rem;
        }

        .skill-level {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 999px;
            background-color: var(--primary-soft);
            color: var(--primary-dark);
        }

        .skill-level.beginner {
            background-color: var(--accent-soft);
            color: #8f4750;
        }

        .progress-track {
            width: 100%;
            height: 7px;
            background-color: #e9eee9;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), #7aa684);
            border-radius: 999px;
        }

        /* Hobbies Grid */
        .hobbies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
        }

        .hobby-card {
            padding: 16px;
            border-radius: 10px;
            background-color: #fafbfa;
            border: 1px solid var(--border-color);
            transition: transform 0.15s ease, border-color 0.15s ease;
        }

        .hobby-card:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
        }

        .hobby-icon {
            font-size: 1.5rem;
            margin-bottom: 6px;
        }

        .hobby-title {
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 4px;
            font-size: 0.97rem;
        }

        .hobby-desc {
            font-size: 0.87rem;
            color: var(--text-muted);
        }

        /* Projects List */
        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 16px;
        }

        .project-card {
            padding: 16px 18px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: #fcfdfc;
        }

        .project-title {
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 4px;
        }

        .project-tech {
            font-size: 0.82rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .project-summary {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Footer */
        footer {
            margin-top: 26px;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.88rem;
            padding: 18px 12px;
            border-top: 1px solid var(--border-color);
        }

        footer a {
            color: var(--primary-dark);
            text-decoration: none;
            font-weight: 600;
        }

        footer a:hover {
            text-decoration: underline;
        }

        .timestamp {
            margin-top: 6px;
            font-size: 0.84rem;
            color: var(--primary-dark);
            font-weight: 600;
        }

        @media (max-width: 640px) {
            header.profile-card {
                flex-direction: column;
                text-align: center;
                padding: 24px 20px;
            }

            .meta-row {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Personal Profile Section -->
        <header class="profile-card">
            <div class="avatar-placeholder" aria-label="Profile photo placeholder">
                <?= htmlspecialchars($initials) ?>
                <span class="photo-note">Photo</span>
            </div>
            <div class="profile-info">
                <h1><?php echo htmlspecialchars($fullName); ?></h1>
                <div class="meta-row">
                    <span class="badge">Student ID: <?= htmlspecialchars($studentId) ?></span>
                    <span class="badge accent">📍 <?= htmlspecialchars($location) ?></span>
                </div>
                <p class="tagline"><?= htmlspecialchars($tagline) ?></p>
                <p class="bio"><?php echo htmlspecialchars($bio); ?></p>
            </div>
        </header>

        <main>
            <!-- Education History Section -->
            <section class="card" id="education">
                <h2>🎓 Education</h2>
                <div class="edu-list">
                    <?php foreach ($education as $item): ?>
                        <article class="edu-item">
                            <div class="edu-header">
                                <span class="edu-school"><?= htmlspecialchars($item['school']) ?></span>
                                <span class="edu-period"><?= htmlspecialchars($item['period']) ?></span>
                            </div>
                            <div class="edu-program"><?= htmlspecialchars($item['program']) ?></div>
                            <p class="edu-details"><?= htmlspecialchars($item['details']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Technical Skills Section -->
            <section class="card" id="skills">
                <h2>💻 Technical Skills</h2>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <?php $levelClass = strtolower($skill['level']) === 'beginner' ? 'beginner' : ''; ?>
                        <div class="skill-box">
                            <div class="skill-top">
                                <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
                                <span class="skill-level <?= $levelClass ?>"><?= htmlspecialchars($skill['level']) ?></span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: <?= (int) $skill['percent'] ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Selected Coursework Projects Section -->
            <section class="card" id="projects">
                <h2>📂 Coursework Highlights</h2>
                <div class="project-grid">
                    <?php foreach ($projects as $project): ?>
                        <article class="project-card">
                            <div class="project-title"><?= htmlspecialchars($project['title']) ?></div>
                            <div class="project-tech"><?= htmlspecialchars($project['tech']) ?></div>
                            <p class="project-summary"><?= htmlspecialchars($project['summary']) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Hobbies & Interests Section -->
            <section class="card" id="hobbies">
                <h2>✨ Hobbies &amp; Interests</h2>
                <div class="hobbies-grid">
                    <?php foreach ($hobbies as $hobby): ?>
                        <div class="hobby-card">
                            <div class="hobby-icon"><?= $hobby['icon'] ?></div>
                            <div class="hobby-title"><?= htmlspecialchars($hobby['title']) ?></div>
                            <p class="hobby-desc"><?= htmlspecialchars($hobby['desc']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <!-- Footer with Contact Links and Dynamic Timestamp -->
        <footer>
            <p>
                <?= htmlspecialchars($footerNote) ?> &middot;
                <a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a> &middot;
                <a href="<?= htmlspecialchars($githubUrl) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
            </p>
            <p class="timestamp">Last updated: <?= $lastUpdated ?></p>
        </footer>
    </div>
</body>
</html>
