# Week 11 — Programming Techniques

## Assignment
In-Class Exercise — OOP, MVC, Interfaces & Abstract Views (`session11_exercise.php`, `index.php`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Ensure `shop_db` from `week-10/exercise/setup.sql` is imported, then open `http://localhost/INS3064-23070612/week-11/exercise/index.php` and `session11_exercise.php`.

## What I built
- Exercise A: Reusable `Model` base class (`model.php`), `ProductModel` subclass (`product_model.php`), and test page (`session11_exercise.php`).
- Exercise B: Front-controller MVC router (`index.php`), `ProductController`, and `Product` model.
- Exercise C bonus: `Renderable` interface, abstract `BaseView` with `escape()`, and concrete `ProductListView`, `ProductDetailView`, and `ErrorView` classes.

## What I learned
- Structuring PHP apps with MVC separation, interfaces, and abstract base views.

## Problems and how I solved them
- Added graceful 404 handling via `ErrorView` for unknown actions or missing product IDs.

## Demo video
`[Paste YouTube URL]`
