# Week 04 — Introduction to MySQL

## Assignment
In-Class Exercise — Introduction to MySQL (`session04_exercise.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-04/exercise/session04_exercise.sql` in phpMyAdmin (SQL or Import tab).

## What I built
- Exercise A (`student_management`): `classes` and `students` tables with foreign keys, `ENUM`, `UNIQUE`, `CHECK`, and sample data.
- Exercise B (`shop_db`): `categories` and `products` tables with `DECIMAL(10,2)`, timestamps, foreign keys, and 8 sample products.
- Exercise C bonus (`library_db`): `books`, `members`, and `borrowings` transaction table with `ON DELETE RESTRICT` and sample borrowings.

## What I learned
- Designing relational tables with InnoDB foreign keys, appropriate MySQL data types, and `ON DELETE` / `ON UPDATE` rules.

## Problems and how I solved them
- Added `DROP DATABASE IF EXISTS` before each database so the entire script can be re-imported cleanly without errors.

## Demo video
`[Paste YouTube URL]`
