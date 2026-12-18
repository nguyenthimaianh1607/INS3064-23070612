# Week 06 — Database Design

## Assignment
Homework 06 — Online Bookstore ERD & 3NF Schema (`bookstore_erd.md`, `bookstore_db.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Import `week-06/homework/bookstore_db.sql` in phpMyAdmin and review `bookstore_erd.md`.

## What I built
- Normalized 3NF online bookstore schema (`bookstore_db.sql`) with 10 tables (`authors`, `publishers`, `categories`, `books`, `book_authors`, `book_categories`, `customers`, `orders`, `order_items`, `reviews`), two helper views, and sample data.
- Text-based Entity-Relationship Diagram and normalization documentation in `bookstore_erd.md`.

## What I learned
- Modeling many-to-many relationships with junction tables and eliminating transitive dependencies to reach 3NF.

## Problems and how I solved them
- Verified foreign key order and sample seed data so the schema imports cleanly in MySQL 8.0+.

## Demo video
https://www.youtube.com/watch?v=PgrRRKG21Bk
