# Week 10 — PHP with MySQL

## Assignment
In-Class Exercise — PHP with MySQL (`session10_exercise.php`, `setup.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-10/exercise/setup.sql` in phpMyAdmin, then open `http://localhost/INS3064-23070612/week-10/exercise/session10_exercise.php`.

## What I built
- Exercise A: PDO connection inside `try`/`catch` (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`) displaying formatted product rows and empty state.
- Exercise B: Full CRUD (Create, Read, Update, Delete) using prepared statements, flash messages, and CSRF protection.
- Exercise C bonus: Keyword search with escaped `LIKE` wildcards and query-preserving pagination.

## What I learned
- Binding `LIMIT` and `OFFSET` as explicit integers in PDO and escaping `LIKE` wildcards.

## Problems and how I solved them
- Clamped page numbers to valid bounds so out-of-range page parameters never break pagination.

## Demo video
`[Paste YouTube URL]`
