<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 1 - Exercise C (Time-based Greeting)
 */

// Get current hour in 24-hour format (0-23)
$hour = (int) date("G");

// Determine greeting message and dynamic background color based on time of day
if ($hour >= 5 && $hour < 12) {
    $greeting = "Good Morning!";
    $period = "Morning";
    $bgColor = "#fff3b0";
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = "Good Afternoon!";
    $period = "Afternoon";
    $bgColor = "#ffd6a5";
} elseif ($hour >= 18 && $hour < 22) {
    $greeting = "Good Evening!";
    $period = "Evening";
    $bgColor = "#cdb4db";
} else {
    $greeting = "Good Night!";
    $period = "Night";
    $bgColor = "#1d3557";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: <?php echo $bgColor; ?>;
            transition: background-color 0.5s;
        }
        .greeting-box {
            text-align: center;
            background: #ffffff;
            padding: 40px 60px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        h1 { font-size: 2.2em; margin-bottom: 10px; color: #2c3e50; }
        p { font-size: 1.1em; color: #555555; margin: 8px 0; }
    </style>
</head>
<body>
    <div class="greeting-box">
        <h1><?php echo htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p>Time period: <strong><?php echo htmlspecialchars($period, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <p>Current hour (24h format): <?php echo $hour; ?>:00</p>
        <p>Page generated at: <?php echo date("h:i:s A, F j, Y"); ?></p>
    </div>
</body>
</html>
