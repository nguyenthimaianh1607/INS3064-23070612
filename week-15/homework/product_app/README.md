# INS3064 - Homework 15: AJAX & jQuery Product Management System

An enhanced PHP MVC Product Management System combining Week 14 security hardening with jQuery AJAX-powered product listing, live debounced search, category filtering, modal product creation (with `FormData` image upload), and animated deletion.

## Key Features
- **Dynamic Product Listing**: Loads products via `GET /api/products` on page load without full-page reloads.
- **Live Search with 300ms Debounce**: Searches by product name or SKU only after a 300ms typing pause.
- **Combined Category Filtering**: Applies search term and category filter together via AJAX.
- **AJAX Modal Create (`FormData`)**: Supports image upload, displays server-side validation errors inline, and prepends the new row with a fade-in animation.
- **AJAX Delete (`DELETE /api/products/{id}`)**: Confirmation modal, smooth fade-out row removal, and auto-dismissing toast notifications.
- **Loading Spinner & Error Handling**: Overlay and inline spinner shown on every request and hidden in `complete`; network/server errors display user-friendly messages with a Retry option.
- **Security Preserved**: CSRF token sent via `X-CSRF-Token` header and `FormData`, XSS output escaping on both PHP and JavaScript, PDO prepared statements (`ATTR_EMULATE_PREPARES => false`), login rate limiting, security headers, and multi-layer upload validation.
- **Progressive Enhancement**: Standard non-AJAX routes and `<noscript>` fallbacks remain intact.

## JSON API Endpoints
| Endpoint | Method | Description |
| --- | --- | --- |
| `/api/products` | `GET` | Returns products JSON (supports `?search=` and `?category_id=`) |
| `/api/products` | `POST` | Creates a product (`FormData` + image upload), returns `201` JSON |
| `/api/products/{id}` | `DELETE` | Deletes a product, returns `200` JSON |
| `/api/categories` | `GET` | Returns categories JSON |

## Setup Instructions (XAMPP)
1. Place `product_app/` inside `htdocs/INS3064/product_app/`.
2. Start **Apache** and **MySQL** in XAMPP.
3. Import `product_app/sql/schema.sql` in phpMyAdmin (creates database `ins3064_product_app` and seed data).
4. Check DB settings in `product_app/config/database.php` (defaults: `root` with empty password).
5. Open `http://localhost/INS3064/product_app/`, register an account, and sign in.

## Demo Video
- Homework 15 demo: [Paste your YouTube or Google Drive video link here]
