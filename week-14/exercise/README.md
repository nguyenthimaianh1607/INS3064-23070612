# Week 14 — Security Methods

## Assignment
In-Class Exercise — Secure Auth, Protected File Uploads & Security Audit (`login.php`, `uploads_form.php`, `security_audit.md`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-14/exercise/setup.sql` in phpMyAdmin, then open `http://localhost/INS3064-23070612/week-14/exercise/login.php`.

## What I built
- Exercise A: Hardened registration and login with CSRF verification, security headers, strict session cookies, and rate limiting.
- Exercise B: Protected uploads stored in `secure_uploads/` (blocked via `.htaccess`), validated with `finfo`, and served through `view_file.php` with ownership checks.
- Exercise C bonus: Vulnerability report in `security_audit.md` and hardened lookup page in `secure_version.php`.

## What I learned
- Applying defense-in-depth across authentication, file uploads, headers, and SQL/XSS prevention.

## Problems and how I solved them
- Served uploaded files via `basename()` and per-user ownership queries in `view_file.php` to block path traversal and IDOR.

## Demo video
`[Paste YouTube URL]`
