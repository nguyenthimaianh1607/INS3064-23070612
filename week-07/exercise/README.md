# Week 07 — Advanced SQL

## Assignment
In-Class Exercise — Advanced SQL (`session07_exercise.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-07/exercise/session07_exercise.sql` in phpMyAdmin (includes the `shop_db` setup and seed data).

## What I built
- Exercise A (6 JOIN Queries): `INNER JOIN`, `LEFT JOIN`, `LEFT JOIN ... IS NULL`, multi-table line items, customer order counts, and unordered products.
- Exercise B (5 Aggregate Reports): Revenue by category, top 5 customers, average order value via derived table, monthly revenue with `DATE_FORMAT`, and `HAVING` filtering.
- Exercise C bonus (2 Complex Queries): Month-over-month revenue growth with CTE + `LAG()`, and relational division using double `NOT EXISTS`.

## What I learned
- Writing multi-table joins, derived tables, window functions (`LAG`), and relational division queries in MySQL 8.0+.

## Problems and how I solved them
- Excluded cancelled orders in Exercise C Query 2 and documented the business rule clearly in SQL comments.

## Demo video
`[Paste YouTube URL]`
