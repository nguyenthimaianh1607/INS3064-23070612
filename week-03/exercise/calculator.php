<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 3 - Exercise B (Calculator Form)
 */

$num1      = "";
$num2      = "";
$operation = "+";
$opSymbol  = "+";
$result    = null;
$error     = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $num1      = trim($_POST["num1"] ?? "");
    $num2      = trim($_POST["num2"] ?? "");
    $operation = $_POST["operation"] ?? "+";

    // Validate numeric inputs and division by zero
    if (!is_numeric($num1) || !is_numeric($num2)) {
        $error = "Both inputs must be valid numbers.";
    } elseif ($operation === "/" && (float) $num2 == 0.0) {
        $error = "Cannot divide by zero!";
    } else {
        $n1 = (float) $num1;
        $n2 = (float) $num2;

        switch ($operation) {
            case "+":
                $result   = $n1 + $n2;
                $opSymbol = "+";
                break;
            case "-":
                $result   = $n1 - $n2;
                $opSymbol = "−";
                break;
            case "*":
                $result   = $n1 * $n2;
                $opSymbol = "×";
                break;
            case "/":
                $result   = $n1 / $n2;
                $opSymbol = "÷";
                break;
            default:
                $error = "Invalid operation selected.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 20px; }
        .form-row { display: flex; gap: 10px; align-items: center; margin-bottom: 15px; flex-wrap: wrap; }
        input[type="text"], select {
            padding: 10px; font-size: 16px; border: 2px solid #dddddd;
            border-radius: 6px; text-align: center;
        }
        input[type="text"] { width: 130px; }
        select { width: 65px; }
        button {
            background-color: #27ae60; color: #ffffff; padding: 12px 30px;
            border: none; border-radius: 6px; font-size: 16px; cursor: pointer;
        }
        button:hover { background-color: #219a52; }
        .result-box {
            margin-top: 20px; padding: 20px; background: #d5f5e3;
            border: 2px solid #27ae60; border-radius: 8px; text-align: center;
            font-size: 1.5em;
        }
        .error-box {
            margin-top: 20px; padding: 15px; background: #f8d7da;
            border: 2px solid #dc3545; border-radius: 8px; color: #721c24;
        }
    </style>
</head>
<body>
    <h1>Calculator</h1>

    <form method="post" action="">
        <div class="form-row">
            <input type="text" name="num1"
                   value="<?php echo htmlspecialchars($num1, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="Number 1">

            <select name="operation">
                <option value="+" <?php echo ($operation === "+") ? "selected" : ""; ?>>+</option>
                <option value="-" <?php echo ($operation === "-") ? "selected" : ""; ?>>&minus;</option>
                <option value="*" <?php echo ($operation === "*") ? "selected" : ""; ?>>&times;</option>
                <option value="/" <?php echo ($operation === "/") ? "selected" : ""; ?>>&divide;</option>
            </select>

            <input type="text" name="num2"
                   value="<?php echo htmlspecialchars($num2, ENT_QUOTES, 'UTF-8'); ?>"
                   placeholder="Number 2">
        </div>
        <button type="submit">Calculate</button>
    </form>

    <?php if ($result !== null): ?>
        <div class="result-box">
            <?php echo htmlspecialchars($num1, ENT_QUOTES, 'UTF-8') . " " . $opSymbol . " " . htmlspecialchars($num2, ENT_QUOTES, 'UTF-8') . " = " . round($result, 4); ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <div class="error-box"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
</body>
</html>
