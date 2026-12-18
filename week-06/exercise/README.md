# Week 06 — Database Design

## Assignment
In-Class Exercise — Database Design (`session06_exercise.sql`)

## How to run
1. Copy the repo into `C:\xampp\htdocs\INS3064-23070612`.
2. Start Apache and MySQL in XAMPP.
3. Import `week-06/exercise/session06_exercise.sql` in phpMyAdmin.

## What I built
- Exercise A (`blog_db`): 6 InnoDB tables (`blog_users`, `categories`, `posts`, `comments`, `tags`, `post_tags`) with composite primary key and cascading foreign keys.
- Exercise B (`ecommerce_db`): 5 InnoDB tables (`customers`, `categories` with self-referencing `parent_id`, `products`, `orders`, `order_items`) with historical `unit_price` and indexes.
- Exercise C bonus (`normalize_db`): Normalized `raw_student_courses` to 3NF (`students`, `instructors`, `courses`, `enrollments`), populated via `INSERT INTO ... SELECT DISTINCT`, and verified with a JOIN reconstruction query.

## What I learned
- Applying 1NF, 2NF, and 3NF to remove partial and transitive dependencies and modeling N:N relationships with junction tables.

## Problems and how I solved them
- Documented the 1NF/2NF/3NF rationale in comments and verified row counts after migrating data from the denormalized table.

## Demo video
`[Paste YouTube URL]`
