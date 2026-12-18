# Week 12 — Web Application Development

## Assignment
In-Class Exercise — Product Manager CRUD, Image Uploads & Dashboard (`product_manager/`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-12/exercise/product_manager/setup.sql` in phpMyAdmin, then open `http://localhost/INS3064-23070612/week-12/exercise/product_manager/`.

## What I built
- Exercise A: Complete CRUD (`index.php`, `create.php`, `edit.php`, `delete.php`, `config.php`, `style.css`) with POST-Redirect-GET and CSRF tokens.
- Exercise B: Validated image uploads (MIME check via `finfo`, 2 MB limit, random filenames) displayed as table thumbnails.
- Exercise C bonus: `dashboard.php` showing total products, total units, inventory value, low-stock count, and category breakdown.

## What I learned
- Handling multipart file uploads safely and cleaning up deleted image files on disk.

## Problems and how I solved them
- Kept `uploads/.gitkeep` in version control while ignoring user-uploaded images via `.gitignore`.

## Demo video
`[Paste YouTube URL]`
