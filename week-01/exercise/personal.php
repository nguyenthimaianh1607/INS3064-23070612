<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 1 - Exercise B (Personal Info Page)
 */

// Personal information variables
$name = "Nguyen Thi Mai Anh";
$age = 21;
$hobbies = ["Web Development", "Reading Books", "Photography", "Listening to Music"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .info-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }
        h1 { color: #2c3e50; margin-top: 0; }
        .label { font-weight: bold; color: #34495e; }
        ul { padding-left: 20px; }
        li { margin-bottom: 4px; }
        hr { border: none; border-top: 1px solid #e0e0e0; margin: 18px 0; }
    </style>
</head>
<body>
    <div class="info-card">
        <h1>Personal Information</h1>

        <p><span class="label">Name:</span> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><span class="label">Age:</span> <?php echo $age; ?> years old</p>

        <p><span class="label">Hobbies:</span></p>
        <ul>
            <?php
            // Loop through each hobby and render it as a list item
            foreach ($hobbies as $hobby) {
                echo "<li>" . htmlspecialchars($hobby, ENT_QUOTES, 'UTF-8') . "</li>";
            }
            ?>
        </ul>

        <hr>
        <p><span class="label">Current Date:</span> <?php echo date("Y-m-d"); ?></p>
        <p><span class="label">Current Time:</span> <?php echo date("h:i:s A"); ?></p>
    </div>
</body>
</html>
