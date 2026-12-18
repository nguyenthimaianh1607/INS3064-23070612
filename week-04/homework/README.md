# Week 04 — Introduction to MySQL

## Assignment
Homework 04 — University Course Registration Database (`university_db.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache (and MySQL if required) in XAMPP.
3. Import `week-04/homework/university_db.sql` in phpMyAdmin (SQL / Import tab).

## What I built
- Complete MySQL DDL and seed script creating `university_db` with `departments`, `semesters`, `instructors`, `students`, `courses`, and `enrollments` tables.
- Includes primary keys, foreign keys, `UNIQUE` constraints, `CHECK` constraints, and realistic sample records.

## What I learned
- Choosing appropriate MySQL data types, defining referential integrity with foreign keys, and writing repeatable DDL scripts.

## Problems and how I solved them
- Added `DROP DATABASE IF EXISTS` and ordered table creation so the script runs cleanly from top to bottom without constraint errors.

## Demo video
https://youtu.be/aagpZ1DxDNw
