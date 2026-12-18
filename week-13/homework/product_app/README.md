# INS3064 Homework 13 · Cookies and Sessions

Product Catalog extends the Homework 12 product and category manager. Visitors can create an account and sign in. Signed-in users can manage the catalog, update their email, and change their password.

## Run locally with XAMPP

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the complete `product_app` directory to `<XAMPP>/htdocs/INS3064/product_app`. Include the hidden `.htaccess` file and the `public/uploads` directory.
3. Open phpMyAdmin at `http://localhost/phpmyadmin/`. Use **Import** to run `sql/schema.sql`. It creates the `ins3064_product_app` database, three catalog categories and twelve sample products. Create your own account from the registration page.
4. Update `config/database.php` if your MySQL credentials or port differ from XAMPP's local defaults. PHP 8.1+ needs the `pdo_mysql`, `mbstring`, and `fileinfo` extensions. Apache needs `mod_rewrite` and `AllowOverride All` for the application folder. Ensure PHP can write into `public/uploads` and set `post_max_size` above `upload_max_filesize`, with the latter at least 2 MB.
5. Visit **http://localhost/INS3064/product_app/**. Apache uses `.htaccess` to send application URLs to `public/index.php`.

From the `product_app` directory, you can also use `php -S 127.0.0.1:8080 -t public public/index.php` with MySQL running. Open `http://127.0.0.1:8080/`.

For deployment over HTTPS, use a database account specific to the app and keep its credentials in environment variables. The available variables are `INS3064_DB_HOST`, `INS3064_DB_PORT`, `INS3064_DB_NAME`, `INS3064_DB_USER`, and `INS3064_DB_PASSWORD`. When TLS terminates at a trusted reverse proxy, set `INS3064_FORCE_SECURE_COOKIES=1` for externally HTTPS-only traffic. On local HTTP, the Secure flag is disabled so the browser can return the cookies.

## Test the application

| Check | Expected result |
| --- | --- |
| Visit `/products` or `/categories` while signed out | Redirects to the sign-in form. |
| Create an account | Duplicate usernames and emails are rejected. Valid registration redirects to sign-in and displays a one-time message. |
| Sign in using either username or email | Correct credentials open the product dashboard. Incorrect credentials display an error. |
| Sign in with Remember me and remove only `INS3064SESSID` in browser developer tools | Reloading `/products` restores the login from `remember_me` and issues a new session ID. |
| Sign out and request the dashboard again | Session and remember cookie are cleared, the database token is revoked, and the dashboard redirects to sign-in. |
| Update your profile or change your password | Duplicate emails and incorrect current passwords are rejected. A successful password change revokes remembered access. |
| Browse, filter and edit the catalog | Ten products appear per page. Search and category filters work together. Add or replace a JPEG, PNG, or GIF image up to 2 MB. Deleting a category leaves its products uncategorized. |

`app/core/Auth.php` starts a new session identity with `session_regenerate_id(true)` when credentials or a remember token are accepted. `rememberMe()` creates the 30-day cookie and stores only the SHA-256 token hash and expiry in `users`. `validateRememberMe()` checks the expiry and uses `hash_equals()` to compare token hashes. The session and remember cookies use HttpOnly and SameSite=Lax, plus Secure over HTTPS. The router protects catalog and profile routes before their actions run. All state-changing forms use POST and a session CSRF token.

## Homework 13 demo

Keep the video outside the GitHub repository. Upload the 1–2 minute narrated demo to your YouTube channel or Google Drive, verify that the instructor can open it, and place that working URL here under **Homework 13 demo**. The demo should show registration feedback, sign-out and sign-in, a direct protected-route redirect, and the session and remember-cookie code in your editor.

Use the GitHub repository name, access settings, and Google Sheet from the instructor's Telegram announcement. Enter the repository URL and the video URL in the row assigned to you.
