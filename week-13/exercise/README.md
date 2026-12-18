# Week 13 — Cookies and Sessions

## Assignment
In-Class Exercise — Login System, Remember Me & RBAC (`login.php`, `dashboard.php`, `admin_dashboard.php`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-13/exercise/setup.sql` in phpMyAdmin, then open `http://localhost/INS3064-23070612/week-13/exercise/login.php`.

## What I built
- Exercise A: Registration, login, protected dashboard, logout, and shared `includes/header.php` & `includes/footer.php`.
- Exercise B: `remember_me` cookie (`httponly`, `samesite=Lax`) with SHA-256 hashed DB token and auto-login in `config.php`.
- Exercise C bonus: Role-based access control (`requireRole('admin')`), `admin_dashboard.php`, `unauthorized.php` (403), and seeded `admin`/`student` accounts.

## What I learned
- Using `session_regenerate_id(true)` on login and storing only hashed remember tokens in the database.

## Problems and how I solved them
- Cleared both the database token and browser cookie on logout to prevent stale auto-logins.

## Demo video
`[Paste YouTube URL]`
