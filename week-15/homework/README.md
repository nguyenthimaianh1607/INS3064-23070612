# Week 15 — jQuery and AJAX

## Assignment
Homework 15 — Product App with Live AJAX (`product_app/`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Import `week-15/homework/product_app/sql/schema.sql`, then open http://localhost/INS3064-23070612/week-15/homework/product_app/public/

## What I built
- Added `ApiController.php` JSON endpoints and `public/js/app.js` with jQuery/AJAX live search, filtering, and dynamic row updates (`_product_row.php`) without full page reloads.

## What I learned
- Building JSON API endpoints in PHP and consuming them asynchronously with jQuery AJAX while preserving CSRF protection.

## Problems and how I solved them
- Handled asynchronous UI feedback and error states smoothly without breaking existing server-rendered views.

## Demo video
[Paste YouTube URL]
