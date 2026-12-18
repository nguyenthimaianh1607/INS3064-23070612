# Week 05 — Introduction to SQL

## Assignment
In-Class Exercise — Introduction to SQL (`session05_exercise.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-05/exercise/session05_exercise.sql` in phpMyAdmin (includes clean `shop_db` setup at the top).

## What I built
- Exercise A (Basic CRUD): `INSERT` 10 products, `SELECT` with `WHERE`/`BETWEEN`/`LIKE`/`IN`, `UPDATE`, and `DELETE`.
- Exercise B (Advanced Queries): `ORDER BY`, `LIMIT`/`OFFSET` pagination, pattern search, `GROUP BY` aggregates, and `HAVING`.
- Exercise C bonus (Reporting): 6 analytical reports using `CASE`, `ROW_NUMBER()` window function, and inventory value summaries.

## What I learned
- Combining filtering, pagination, grouping, and `CASE` expressions for dashboard-style SQL queries.

## Problems and how I solved them
- Used `ROW_NUMBER() OVER (PARTITION BY ...)` in Report 3 to stay clean and warning-free in MySQL 8.0+.

## Demo video
`[Paste YouTube URL]`
