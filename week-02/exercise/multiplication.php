<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 2 - Exercise B (Multiplication Table)
 */

$maxFactor = 9;
$maxMultiplier = 10;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2-9)</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; text-align: center; }
        table { border-collapse: collapse; margin: 20px auto; }
        th, td { border: 1px solid #999999; padding: 8px 12px; text-align: center; font-size: 14px; }
        th { background-color: #2c3e50; color: #ffffff; }
        tr:nth-child(even) { background-color: #ecf0f1; }
        tr:nth-child(odd)  { background-color: #ffffff; }
        .multiple-ten { background-color: #f9e79f !important; font-weight: bold; }
        .perfect-square { background-color: #aed6f1 !important; font-weight: bold; }
        .legend { font-size: 0.9em; color: #555555; margin-top: 10px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; margin: 0 6px; border: 1px solid #999999; }
    </style>
</head>
<body>
    <h1>Multiplication Table (2&ndash;<?php echo $maxFactor; ?>)</h1>

    <table>
        <tr>
            <th>&times;</th>
            <?php
            // Header row with column factors (2 to 9)
            for ($col = 2; $col <= $maxFactor; $col++) {
                echo "<th>{$col}</th>";
            }
            ?>
        </tr>

        <?php
        // Outer loop: rows (multipliers 1 to 10)
        for ($row = 1; $row <= $maxMultiplier; $row++) {
            echo "<tr>";
            echo "<th>{$row}</th>";

            // Inner loop: columns (factors 2 to 9)
            for ($col = 2; $col <= $maxFactor; $col++) {
                $result = $row * $col;
                $classes = [];

                // Highlight perfect squares and multiples of 10
                $root = (int) sqrt($result);
                if ($root * $root === $result) {
                    $classes[] = "perfect-square";
                } elseif ($result % 10 === 0) {
                    $classes[] = "multiple-ten";
                }

                $classAttr = !empty($classes) ? ' class="' . implode(' ', $classes) . '"' : '';
                echo "<td{$classAttr}>{$row} &times; {$col} = {$result}</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

    <div class="legend">
        <span class="badge perfect-square">Perfect square</span>
        <span class="badge multiple-ten">Multiple of 10</span>
    </div>
</body>
</html>
