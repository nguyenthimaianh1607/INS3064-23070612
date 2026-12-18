<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 2 - Exercise A (BMI Calculator)
 */

/**
 * Classify a BMI score into its standard category and CSS class.
 *
 * @param float $bmi Calculated BMI value
 * @return array{category: string, cssClass: string}
 */
function classifyBmi(float $bmi): array
{
    if ($bmi < 18.5) {
        return ["category" => "Underweight", "cssClass" => "underweight"];
    } elseif ($bmi <= 24.9) {
        return ["category" => "Normal weight", "cssClass" => "normal"];
    } elseif ($bmi <= 29.9) {
        return ["category" => "Overweight", "cssClass" => "overweight"];
    }
    return ["category" => "Obese", "cssClass" => "obese"];
}

// Primary input values
$height = 1.70; // meters
$weight = 65;   // kilograms

// Calculate and round BMI to 2 decimal places
$bmi = round($weight / ($height * $height), 2);
$classification = classifyBmi($bmi);
$category = $classification["category"];
$cssClass = $classification["cssClass"];

// Additional test cases covering all four BMI categories
$testCases = [
    ["height" => 1.60, "weight" => 45],
    ["height" => 1.75, "weight" => 70],
    ["height" => 1.80, "weight" => 95],
    ["height" => 1.55, "weight" => 80],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 640px; margin: 40px auto; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #dddddd; padding: 10px; text-align: left; }
        th { background-color: #3498db; color: #ffffff; }
        .result { font-size: 1.25em; padding: 15px; border-radius: 8px; margin-top: 15px; }
        .underweight { background-color: #ffeaa7; color: #2d3436; }
        .normal      { background-color: #55efc4; color: #2d3436; }
        .overweight  { background-color: #fab1a0; color: #2d3436; }
        .obese       { background-color: #ff7675; color: #ffffff; }
    </style>
</head>
<body>
    <h1>BMI Calculator</h1>

    <table>
        <tr><th>Input</th><th>Value</th></tr>
        <tr><td>Height</td><td><?php echo number_format($height, 2); ?> m</td></tr>
        <tr><td>Weight</td><td><?php echo $weight; ?> kg</td></tr>
    </table>

    <div class="result <?php echo $cssClass; ?>">
        <strong>BMI:</strong> <?php echo number_format($bmi, 2); ?> &mdash;
        <strong><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></strong>
    </div>

    <hr>

    <h2>Test Cases</h2>
    <table>
        <tr><th>Height (m)</th><th>Weight (kg)</th><th>BMI</th><th>Category</th></tr>
        <?php foreach ($testCases as $test): ?>
            <?php
            $testBmi = round($test["weight"] / ($test["height"] ** 2), 2);
            $testClass = classifyBmi($testBmi);
            ?>
            <tr>
                <td><?php echo number_format($test["height"], 2); ?></td>
                <td><?php echo $test["weight"]; ?></td>
                <td><?php echo number_format($testBmi, 2); ?></td>
                <td class="<?php echo $testClass["cssClass"]; ?>">
                    <?php echo htmlspecialchars($testClass["category"], ENT_QUOTES, 'UTF-8'); ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
