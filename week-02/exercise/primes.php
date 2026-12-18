<?php
/*
 * Name:       Nguyen Thi Mai Anh
 * Student ID: 23070612
 * Date:       2026-12-18
 * Exercise:   Session 2 - Exercise C (Prime Numbers)
 */

/**
 * Check whether an integer is a prime number.
 *
 * @param int $n Number to test
 * @return bool True if prime, false otherwise
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }
    return true;
}

// Collect all prime numbers from 1 to 100
$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

// Build a lookup set to detect twin primes (pairs differing by 2)
$primeSet = array_flip($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1-100)</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin: 20px 0; }
        .prime {
            background-color: #3498db;
            color: #ffffff;
            padding: 12px;
            text-align: center;
            border-radius: 6px;
            font-weight: bold;
            font-size: 1.1em;
        }
        .twin { background-color: #e74c3c; }
        .count { font-size: 1.1em; margin-top: 20px; padding: 15px; background: #ecf0f1; border-radius: 8px; }
        .legend { font-size: 0.9em; color: #555555; }
        .swatch { display: inline-block; width: 12px; height: 12px; border-radius: 3px; vertical-align: middle; margin-right: 4px; }
    </style>
</head>
<body>
    <h1>Prime Numbers (1&ndash;100)</h1>
    <p>Found <strong><?php echo count($primes); ?></strong> prime numbers between 1 and 100.</p>
    <p class="legend">
        <span class="swatch" style="background:#3498db;"></span> Prime &nbsp;&nbsp;
        <span class="swatch" style="background:#e74c3c;"></span> Twin Prime (pair differing by 2)
    </p>

    <div class="grid">
        <?php
        foreach ($primes as $prime) {
            $isTwin = isset($primeSet[$prime - 2]) || isset($primeSet[$prime + 2]);
            $class = $isTwin ? "prime twin" : "prime";
            echo "<div class=\"{$class}\">{$prime}</div>";
        }
        ?>
    </div>

    <div class="count">
        <strong>Primes:</strong> <?php echo implode(", ", $primes); ?>
    </div>
</body>
</html>
