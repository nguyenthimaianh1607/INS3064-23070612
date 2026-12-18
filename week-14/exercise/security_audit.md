# Security Audit Report — `vulnerable.php`

## Vulnerability #1: Missing Session & CSRF Protection
- **Type:** CSRF / Authentication Bypass
- **Impact:** Without `session_start()`, access control checks, and CSRF tokens, any external site can forge state-changing requests on behalf of a user.
- **Fix:** Start a hardened session (`httponly`, `samesite=Strict`), require authentication on protected actions, and validate a `hash_equals()` CSRF token on every POST request.

## Vulnerability #2: Information Disclosure on Database Errors
- **Type:** Information Disclosure
- **Impact:** Printing raw PDO/MySQL error messages exposes hostnames, usernames, table names, and SQL structure to attackers.
- **Fix:** Log detailed exceptions server-side and display only a generic user-facing error message.

## Vulnerability #3: SQL Injection
- **Type:** SQL Injection (CWE-89)
- **Impact:** Concatenating `$_GET` or `$_POST` parameters directly into SQL strings allows attackers to bypass authentication or dump/modify database tables.
- **Fix:** Use PDO prepared statements (`prepare()` + bound parameters) with `PDO::ATTR_EMULATE_PREPARES => false`.

## Vulnerability #4: Cross-Site Scripting (XSS)
- **Type:** Stored & Reflected XSS (CWE-79)
- **Impact:** Echoing raw user input directly into HTML lets attackers execute arbitrary JavaScript in victims' browsers and steal session data.
- **Fix:** Escape all dynamic output using `htmlspecialchars($val, ENT_QUOTES, 'UTF-8')`.

## Vulnerability #5: Plaintext / Weak Password Handling
- **Type:** Weak Cryptography (CWE-256)
- **Impact:** Storing plaintext or unsalted MD5/SHA1 passwords exposes every user account if the database is leaked.
- **Fix:** Use `password_hash($password, PASSWORD_DEFAULT)` and `password_verify()`.
