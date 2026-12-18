# Week 07 — Advanced SQL

## Assignment
Homework 07 — Bookstore Advanced SQL Queries (`bookstore_queries.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Run `week-06/homework/bookstore_db.sql` first, then execute `week-07/homework/bookstore_queries.sql` in phpMyAdmin.

## What I built
- Ten advanced SQL queries covering multi-table `INNER JOIN` / `LEFT JOIN`, `GROUP BY` aggregates, subqueries, `HAVING`, `v_book_sales_summary` view creation, and a 12-month revenue report.

## What I learned
- Combining aggregations, subqueries, and derived calendar tables to handle ties and zero-sales records accurately.

## Problems and how I solved them
- Added `USE bookstore_db;` and `DROP VIEW IF EXISTS` so the full script executes cleanly from top to bottom without errors.

## Demo video
https://youtu.be/asS6qjEbsgI
