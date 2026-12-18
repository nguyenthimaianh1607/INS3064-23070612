# Security Audit & Hardening Checklist (Preserved in Homework 15)

## 1. CSRF Protection
- [x] Token generated per session (`app/core/Csrf.php` using `bin2hex(random_bytes(32))`)
- [x] Token embedded in all HTML forms (`Csrf::inputField()`) and `<meta name="csrf-token">` in `app/views/layout.php`
- [x] Token sent automatically on all jQuery AJAX requests via `$.ajaxSetup({ headers: { 'X-CSRF-Token': ... } })` and validated on every POST/DELETE request with `hash_equals()`

## 2. XSS Prevention
- [x] Server-side views escaped with `Security::e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`)
- [x] Client-side AJAX row rendering escaped with `escapeHtml()` in `public/js/app.js`

## 3. SQL Injection Prevention
- [x] All queries in `UserModel.php`, `CategoryModel.php`, and `ProductModel.php` use PDO prepared statements with bound parameters
- [x] `PDO::ATTR_EMULATE_PREPARES => false` in `app/core/Database.php`

## 4. Security Headers
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy` updated to permit `'self'`, `https://code.jquery.com`, and `https://cdn.jsdelivr.net`

## 5. Rate Limiting & File Upload Security
- [x] Login rate limiting: max 5 failed attempts per IP per 15 minutes (`app/core/RateLimiter.php`)
- [x] Upload validation: extension allowlist, `finfo_file()` MIME check, 2 MB limit, `getimagesize()`, randomized filename, and `public/uploads/.htaccess` script execution block
