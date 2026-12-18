<?php
// Set local timezone for footer timestamp
date_default_timezone_set('Asia/Ho_Chi_Minh');

// ---------------------------------------------------------
// 1. Student Dataset (Associative & Indexed Arrays)
// Includes standard cases plus required edge cases:
// - Perfect 100s on all tests
// - Exact boundary value (90.0 -> A) with identical scores
// - Student with a score of 0 among other scores
// - Student with all 0s
// ---------------------------------------------------------
$students = [
    ['name' => 'Nguyen Minh Anh',  'scores' => [100, 100, 100, 100]], // Edge case: perfect 100s
    ['name' => 'Tran Gia Bao',     'scores' => [90, 90, 90, 90]],     // Edge case: identical scores & exact 90 boundary
    ['name' => 'Le Thu Ha',        'scores' => [88, 84, 91, 82]],     // Grade B
    ['name' => 'Pham Duc Huy',     'scores' => [76, 80, 72, 74]],     // Grade C
    ['name' => 'Hoang Khanh Linh', 'scores' => [65, 60, 68, 63]],     // Grade D
    ['name' => 'Vu Quang Minh',    'scores' => [0, 68, 72, 64]],      // Edge case: includes a 0 score (Avg 51.0 -> F)
    ['name' => 'Do Thanh Nam',     'scores' => [82, 79, 85, 80]],     // Grade B
    ['name' => 'Bui Ngoc Nhi',     'scores' => [0, 0, 0, 0]],         // Edge case: all 0s
];

// ---------------------------------------------------------
// 2. Custom Functions
// ---------------------------------------------------------

/**
 * Calculate the arithmetic average of an indexed array of scores.
 * Uses a for loop and rounds the result to 1 decimal place.
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $sum = 0;
    for ($i = 0; $i < $count; $i++) {
        $sum += $scores[$i];
    }

    return round($sum / $count, 1);
}

/**
 * Find the highest score in an array using a loop.
 */
function findHighestScore(array $scores): float|int
{
    if (empty($scores)) {
        return 0;
    }

    $highest = $scores[0];
    foreach ($scores as $score) {
        if ($score > $highest) {
            $highest = $score;
        }
    }

    return $highest;
}

/**
 * Find the lowest score in an array using a loop.
 */
function findLowestScore(array $scores): float|int
{
    if (empty($scores)) {
        return 0;
    }

    $lowest = $scores[0];
    foreach ($scores as $score) {
        if ($score < $lowest) {
            $lowest = $score;
        }
    }

    return $lowest;
}

/**
 * Assign a letter grade based on the standard grading scale.
 * Uses an explicit if / elseif / else chain.
 */
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

/**
 * Return the CSS class name corresponding to a letter grade.
 */
function getGradeClass(string $grade): string
{
    return match ($grade) {
        'A' => 'grade-a',
        'B' => 'grade-b',
        'C' => 'grade-c',
        'D' => 'grade-d',
        default => 'grade-f',
    };
}

// ---------------------------------------------------------
// 3. Process Student Records & Compute Class Statistics
// ---------------------------------------------------------
$results = [];
$gradeCounts = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
$totalClassAverage = 0.0;
$passedCount = 0;

foreach ($students as $student) {
    $scores  = $student['scores'];
    $average = calculateAverage($scores);
    $highest = findHighestScore($scores);
    $lowest  = findLowestScore($scores);
    $grade   = assignGrade($average);

    $results[] = [
        'name'    => $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => $highest,
        'lowest'  => $lowest,
        'grade'   => $grade,
    ];

    $gradeCounts[$grade]++;
    $totalClassAverage += $average;
    if ($average >= 60) {
        $passedCount++;
    }
}

// Sort results by average score in descending order (highest first)
usort($results, function (array $a, array $b): int {
    if ($b['average'] === $a['average']) {
        return strcmp($a['name'], $b['name']);
    }
    return $b['average'] <=> $a['average'];
});

// Overall class metrics
$totalStudents = count($results);
$classAverage  = $totalStudents > 0 ? round($totalClassAverage / $totalStudents, 1) : 0.0;
$topAverage    = $totalStudents > 0 ? $results[0]['average'] : 0.0;
$passRate      = $totalStudents > 0 ? round(($passedCount / $totalStudents) * 100, 1) : 0.0;
$generatedAt   = date('d M Y, H:i');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator | INS3064</title>
    <style>
        :root {
            --bg-page: #f4f7f5;
            --bg-card: #ffffff;
            --primary: #3f6a52;
            --primary-dark: #2c4c3a;
            --primary-soft: #e6f1eb;
            --accent: #c97b84;
            --accent-soft: #fbeef0;
            --text-main: #1f2a24;
            --text-muted: #5c6b62;
            --border: #dce4df;
            --row-alt: #f9fbfa;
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
            line-height: 1.6;
            padding: 32px 16px 48px;
        }

        .container {
            max-width: 1020px;
            margin: 0 auto;
        }

        /* Header Banner */
        header.hero {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: #ffffff;
            border-radius: 16px;
            padding: 28px 32px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(44, 76, 58, 0.14);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .hero-tag {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.18);
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        header.hero h1 {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            margin-bottom: 4px;
        }

        header.hero p {
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.95rem;
        }

        .hero-meta {
            text-align: right;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.85);
        }

        /* Summary Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 22px;
            box-shadow: 0 3px 10px rgba(31, 42, 36, 0.04);
        }

        .stat-label {
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        .stat-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main Table Card */
        section.card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px 26px;
            margin-bottom: 22px;
            box-shadow: 0 4px 14px rgba(31, 42, 36, 0.04);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .card-header h2 {
            font-size: 1.2rem;
            color: var(--primary-dark);
        }

        .distribution-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .dist-pill {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid transparent;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.94rem;
        }

        thead th {
            background-color: var(--primary-soft);
            color: var(--primary-dark);
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 13px 14px;
            border-bottom: 2px solid #c7dcd0;
        }

        tbody td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: var(--row-alt);
        }

        tbody tr:hover {
            background-color: #eef5f1;
            transition: background-color 0.15s ease;
        }

        .col-center {
            text-align: center;
        }

        /* Rank Badge */
        .rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.85rem;
            background-color: #edf1ee;
            color: var(--text-muted);
        }

        .rank-1 {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }

        .rank-2 {
            background-color: #e5e7eb;
            color: #374151;
            border: 1px solid #9ca3af;
        }

        .rank-3 {
            background-color: #ffedd5;
            color: #9a3412;
            border: 1px solid #fb923c;
        }

        .student-name {
            font-weight: 600;
            color: var(--text-main);
        }

        /* Individual Score Chips */
        .score-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .score-chip {
            display: inline-block;
            min-width: 36px;
            text-align: center;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 6px;
            background-color: #f1f4f2;
            color: #37463d;
            border: 1px solid #dde4e0;
        }

        .score-chip.perfect {
            background-color: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }

        .score-chip.zero {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .avg-value {
            font-weight: 700;
            color: var(--primary-dark);
            font-size: 0.98rem;
        }

        /* Color-Coded Grade Badges */
        .grade-badge {
            display: inline-block;
            min-width: 42px;
            text-align: center;
            padding: 5px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.88rem;
            border: 1px solid transparent;
        }

        .grade-a {
            background-color: #dcfce7;
            color: #15803d;
            border-color: #86efac;
        }

        .grade-b {
            background-color: #dbeafe;
            color: #1d4ed8;
            border-color: #93c5fd;
        }

        .grade-c {
            background-color: #fef9c3;
            color: #a16207;
            border-color: #fde047;
        }

        .grade-d {
            background-color: #ffedd5;
            color: #c2410c;
            border-color: #fdba74;
        }

        .grade-f {
            background-color: #fee2e2;
            color: #b91c1c;
            border-color: #fca5a5;
        }

        /* Grading Scale Legend */
        .scale-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }

        .scale-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background-color: var(--row-alt);
            border: 1px solid var(--border);
            font-size: 0.88rem;
        }

        .scale-range {
            color: var(--text-muted);
            font-weight: 500;
        }

        footer {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
            margin-top: 12px;
        }

        @media (max-width: 640px) {
            header.hero {
                padding: 22px 20px;
            }
            .hero-meta {
                text-align: left;
            }
            section.card {
                padding: 18px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Page Header -->
        <header class="hero">
            <div>
                <span class="hero-tag">INS3064 &middot; Session 02</span>
                <h1>Student Grade Calculator</h1>
                <p>Automated score summary, ranking, and letter grade evaluation in PHP.</p>
            </div>
            <div class="hero-meta">
                <div>Sorted by Average (Descending)</div>
                <div>Generated: <?= htmlspecialchars($generatedAt) ?></div>
            </div>
        </header>

        <!-- Class Summary KPI Cards -->
        <section class="stats-grid" aria-label="Class summary statistics">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value"><?= $totalStudents ?></div>
                <div class="stat-sub">4 test scores each</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Class Average</div>
                <div class="stat-value"><?= number_format($classAverage, 1) ?></div>
                <div class="stat-sub">Out of 100.0 points</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Top Average</div>
                <div class="stat-value"><?= number_format($topAverage, 1) ?></div>
                <div class="stat-sub">Rank #1 score</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Pass Rate</div>
                <div class="stat-value"><?= number_format($passRate, 1) ?>%</div>
                <div class="stat-sub"><?= $passedCount ?> of <?= $totalStudents ?> passed (&ge; 60)</div>
            </div>
        </section>

        <!-- Ranked Student Results Table -->
        <section class="card">
            <div class="card-header">
                <h2>Student Performance Table</h2>
                <div class="distribution-bar" aria-label="Grade distribution">
                    <?php foreach ($gradeCounts as $letter => $count): ?>
                        <span class="dist-pill <?= getGradeClass($letter) ?>">
                            <?= $letter ?>: <?= $count ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th class="col-center">Rank</th>
                            <th>Name</th>
                            <th>Scores</th>
                            <th class="col-center">Average</th>
                            <th class="col-center">Highest</th>
                            <th class="col-center">Lowest</th>
                            <th class="col-center">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 0; $i < $totalStudents; $i++): ?>
                            <?php
                            $row = $results[$i];
                            $rank = $i + 1;
                            $rankClass = ($rank <= 3) ? "rank-$rank" : '';
                            $gradeClass = getGradeClass($row['grade']);
                            ?>
                            <tr>
                                <td class="col-center">
                                    <span class="rank-badge <?= $rankClass ?>"><?= $rank ?></span>
                                </td>
                                <td class="student-name"><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <div class="score-list">
                                        <?php foreach ($row['scores'] as $s): ?>
                                            <?php
                                            $chipClass = '';
                                            if ($s == 100) {
                                                $chipClass = 'perfect';
                                            } elseif ($s == 0) {
                                                $chipClass = 'zero';
                                            }
                                            ?>
                                            <span class="score-chip <?= $chipClass ?>"><?= $s ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td class="col-center avg-value"><?= number_format($row['average'], 1) ?></td>
                                <td class="col-center"><?= $row['highest'] ?></td>
                                <td class="col-center"><?= $row['lowest'] ?></td>
                                <td class="col-center">
                                    <span class="grade-badge <?= $gradeClass ?>"><?= $row['grade'] ?></span>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Grading Scale Legend -->
        <section class="card">
            <div class="card-header">
                <h2>Grading Scale Reference</h2>
            </div>
            <div class="scale-grid">
                <div class="scale-item">
                    <span class="grade-badge grade-a">A</span>
                    <span class="scale-range">90 &ndash; 100</span>
                </div>
                <div class="scale-item">
                    <span class="grade-badge grade-b">B</span>
                    <span class="scale-range">80 &ndash; 89</span>
                </div>
                <div class="scale-item">
                    <span class="grade-badge grade-c">C</span>
                    <span class="scale-range">70 &ndash; 79</span>
                </div>
                <div class="scale-item">
                    <span class="grade-badge grade-d">D</span>
                    <span class="scale-range">60 &ndash; 69</span>
                </div>
                <div class="scale-item">
                    <span class="grade-badge grade-f">F</span>
                    <span class="scale-range">Below 60</span>
                </div>
            </div>
        </section>

        <footer>
            INS3064 Web Application Development &middot; Homework 02 &middot; Built with PHP &amp; HTML5
        </footer>
    </div>
</body>
</html>
