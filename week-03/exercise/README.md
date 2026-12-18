# Week 03 — Dynamic Websites and Forms

## Assignment
In-Class Exercise — Dynamic Websites and Forms (`contact.php`, `calculator.php`, `login.php`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/INS3064-23070612/week-03/exercise/contact.php`, `calculator.php`, and `login.php` in your browser.

## What I built
- `contact.php` (Exercise A): POST contact form validating full name, email (`FILTER_VALIDATE_EMAIL`), 10–11 digit phone (`preg_match`), and message length with sticky inputs.
- `calculator.php` (Exercise B): POST calculator with numeric validation, division-by-zero protection, sticky `<select>` operation, and formatted equation output.
- `login.php` (Exercise C bonus): Session-backed login form (`admin` / `123456`) that locks out after 3 failed attempts and provides a Reset Attempts link.

## What I learned
- Validating POST submissions on the server, preventing XSS with `htmlspecialchars()`, and tracking state with `$_SESSION`.

## Problems and how I solved them
- Guarded `$_SERVER['REQUEST_METHOD']` with null coalescing and disabled form controls once the 3-attempt lockout is reached.

## Demo video
`[Paste YouTube URL]`
