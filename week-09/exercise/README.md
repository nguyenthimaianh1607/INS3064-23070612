# Week 09 — Error Handling and Debugging

## Assignment
In-Class Exercise — Error Handling & Debugging (`session09_exercise.php`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/INS3064-23070612/week-09/exercise/session09_exercise.php` in your browser.

## What I built
- Exercise A: Registration form wrapped in `try`/`catch`/`finally` with duplicate username (`admin`) and simulated database failure (`error_*`) handling.
- Exercise B: Custom `ValidationException`, `DatabaseException`, and `UserRegistrationController` with separate `catch` blocks.
- Exercise C bonus: File-based `ErrorLogger` recording timestamped events and rendering the 5 most recent log lines.

## What I learned
- Separating validation and infrastructure failures using custom PHP exception classes and `finally` blocks.

## Problems and how I solved them
- Ensured log lines sanitize newlines and handle missing log directories cleanly.

## Demo video
`[Paste YouTube URL]`
