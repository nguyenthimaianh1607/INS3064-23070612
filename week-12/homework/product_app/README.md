# Product Management System (PHP OOP MVC — Homework 12)

A full-featured Product Management System built with PHP (OOP + MVC), MySQL (PDO with foreign keys), image upload validation, combined search & category filtering, pagination, and responsive styling.

---

## Features

- **Categories CRUD**: Create, list (with product count), edit, and delete categories.
- **Products CRUD**: Create, list, view details, edit, and delete products with a category dropdown.
- **Foreign Key Integrity**: `products.category_id` references `categories.id` with `ON DELETE SET NULL`, so deleting a category safely sets linked products to *Uncategorized* without losing product records.
- **Secure Image Uploads**: Validates extension (`jpg`, `jpeg`, `png`, `gif`), actual MIME type (`finfo`), image structure (`getimagesize`), and max size (`2 MB`). Stores files under `public/uploads/` with randomized filenames and supports replacing/removing images on edit.
- **Pagination**: 10 products per page (`LIMIT` / `OFFSET`) with Previous / page numbers / Next links preserving active search and category filters.
- **Search & Category Filter**: Partial-match search by product name combined with category dropdown filtering; preserves form values after submit.
- **Security & UX**: PDO prepared statements on all queries, `htmlspecialchars()` escaping on all output, session flash messages, and POST-Redirect-GET (PRG) pattern.

---

## Setup Instructions

1. **Copy to Web Root**
   - Place `product_app/` inside your XAMPP/Laragon web root:
     - Windows (XAMPP): `C:\xampp\htdocs\INS3064\product_app\`
     - macOS (XAMPP): `/Applications/XAMPP/xamppfiles/htdocs/INS3064/product_app/`

2. **Database Setup**
   - Start **Apache** and **MySQL** in XAMPP.
   - Open `http://localhost/phpmyadmin` -> **Import** -> select `sql/schema.sql` -> click **Import**.
   - This creates the `product_app` database, `categories` and `products` tables, 5 sample categories, and 15 sample products (so pagination works immediately).
   - If your MySQL `root` user has a password, update `config/database.php`.

3. **Run in Browser**
   - Visit: `http://localhost/INS3064/product_app/public/`
   - (Or via PHP built-in server: run `php -S localhost:8000 -t public` inside `product_app/` and visit `http://localhost:8000/`).
