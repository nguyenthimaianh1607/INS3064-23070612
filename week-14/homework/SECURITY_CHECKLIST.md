# Security Audit & Hardening Checklist

This checklist documents all security controls implemented and verified in `product_app/`.

## 1. CSRF Protection
- [x] Token generated per session (`app/core/Csrf.php` using `bin2hex(random_bytes(32))` stored in `$_SESSION['csrf_token']`)
- [x] Token embedded in all forms via `Csrf::inputField()`:
  - Login form (`app/views/auth/login.php`)
  - Registration form (`app/views/auth/register.php`)
  - Profile update form & Change password form (`app/views/auth/profile.php`)
  - Logout form (`app/views/layouts/header.php`)
  - Create / Edit / Delete product forms (`app/views/products/create.php`, `edit.php`, `index.php`)
  - Create / Edit / Delete category forms (`app/views/categories/create.php`, `edit.php`, `index.php`)
- [x] Token validated on all POST requests via `Csrf::verifyOrAbort()` using `hash_equals()` (enforced globally in `app/core/Router.php` and inside controller POST handlers); missing or invalid tokens return HTTP `403 Forbidden` (`app/views/errors/403.php`).

## 2. XSS Prevention
- [x] All dynamic output escaped with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` via `Security::e()` (`app/core/Security.php`), covering page titles, table cells, form input values, flash/error messages, URLs, and image `alt` attributes.
- [x] List of files audited:
  - `app/views/layouts/header.php`
  - `app/views/layouts/footer.php`
  - `app/views/auth/login.php`
  - `app/views/auth/register.php`
  - `app/views/auth/profile.php`
  - `app/views/products/index.php`
  - `app/views/products/create.php`
  - `app/views/products/edit.php`
  - `app/views/categories/index.php`
  - `app/views/categories/create.php`
  - `app/views/categories/edit.php`
  - `app/views/errors/403.php`
  - `app/views/errors/404.php`

## 3. SQL Injection Prevention
- [x] All database queries use PDO prepared statements with named bound parameters; zero string concatenation or variable interpolation of user input inside SQL.
- [x] PDO emulate prepares explicitly disabled (`PDO::ATTR_EMULATE_PREPARES => false` in `app/core/Database.php`).
- [x] List of models/queries verified:
  - `app/models/User.php` (`findByEmail`, `findById`, `create`, `updateProfile`, `updatePassword`, `saveRememberToken`, `findByRememberToken`, `clearRememberToken`)
  - `app/models/Product.php` (`all`, `findById`, `create`, `update`, `delete`)
  - `app/models/Category.php` (`all`, `findById`, `create`, `update`, `delete`, `countProducts`)

## 4. Security Headers
All headers are sent on every HTTP response in `public/index.php` via `Security::applyHeaders()` (`app/core/Security.php`):
- [x] `X-Content-Type-Options: nosniff`
- [x] `X-Frame-Options: DENY`
- [x] `X-XSS-Protection: 1; mode=block`
- [x] `Referrer-Policy: strict-origin-when-cross-origin`
- [x] `Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; script-src 'self' https://cdn.jsdelivr.net`

## 5. Rate Limiting
Implemented in `app/core/RateLimiter.php` and integrated in `app/core/Auth.php` (`attemptLogin()`):
- [x] Max 5 failed login attempts per IP address within a 15-minute (900-second) sliding window, stored in `storage/ratelimit/{ip}.json` with automatic cleanup of expired records.
- [x] Lockout message displayed with remaining time (`"Too many login attempts. Please try again in X minute(s)."`).
- [x] Counter resets immediately on successful login via `RateLimiter::clear($ip)`.

## 6. File Upload Security
Implemented in `app/core/FileUploader.php` and used by `app/controllers/ProductController.php`:
- [x] Extension allowlist strictly enforced (`.jpg`, `.jpeg`, `.png`, `.gif`).
- [x] MIME type validated server-side using `finfo_file()` (`FILEINFO_MIME_TYPE`) and cross-checked against the extension (does not trust client-supplied `$_FILES['type']`).
- [x] File size limited to 2 MB (`2097152` bytes).
- [x] Image integrity verified with `getimagesize()`.
- [x] Randomized file names generated with `bin2hex(random_bytes(16))` to prevent path traversal and overwrites.
- [x] Upload directory protected by `public/uploads/.htaccess` disabling PHP/CGI script execution and directory listing.

## 7. Authentication Security
Implemented in `app/core/Auth.php`, `app/core/Security.php`, and `app/models/User.php`:
- [x] Passwords hashed with `password_hash($password, PASSWORD_DEFAULT)` and verified with `password_verify()`.
- [x] `session_regenerate_id(true)` and `Csrf::regenerate()` called on login and password change.
- [x] Session inactivity timeout enforced (30 minutes via `session_timeout` in `config/database.php`) with `HttpOnly` and `SameSite=Lax` session cookies.
- [x] Remember-me tokens stored as SHA-256 hashes in the `remember_tokens` table and compared with `hash_equals()`.

## 8. Additional Measures
- [x] Error messages are generic for users (e.g., invalid credentials do not disclose whether an email exists; DB errors log internally without exposing stack traces or credentials).
- [x] Database credentials isolated in `config/database.php` (supports environment variables) and blocked from web access via `.htaccess`.
- [x] `display_errors = Off` configured in production mode (`Security::configureErrorHandling('production')`), with errors written to `storage/logs/app_errors.log`.
