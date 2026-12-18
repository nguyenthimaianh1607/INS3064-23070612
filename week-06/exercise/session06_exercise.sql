-- ============================================================================
-- Name:       Nguyen Thi Mai Anh
-- Student ID: 23070612
-- Date:       2026-12-18
-- Assignment: Session 06 - In-Class Exercise: Database Design
-- Covers:     Exercise A (Blog DB), Exercise B (E-commerce DB), Exercise C (3NF Normalization)
-- ============================================================================

-- ============================================================================
-- EXERCISE A: Blog Database Design (blog_db)
-- ============================================================================

DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE blog_db;

-- 1. Registered authors and commenters
CREATE TABLE blog_users (
    id            INT          AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Post categories
CREATE TABLE categories (
    id   INT          AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Blog posts (1:N from blog_users, 1:N from categories)
CREATE TABLE posts (
    id           INT                        AUTO_INCREMENT PRIMARY KEY,
    user_id      INT                        NOT NULL,
    category_id  INT                        NULL,
    title        VARCHAR(200)               NOT NULL,
    slug         VARCHAR(220)               NOT NULL UNIQUE,
    body         TEXT                       NOT NULL,
    status       ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME                   NULL,
    created_at   TIMESTAMP                  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_posts_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Reader comments (1:N from posts, 1:N from blog_users)
CREATE TABLE comments (
    id         INT       AUTO_INCREMENT PRIMARY KEY,
    post_id    INT       NOT NULL,
    user_id    INT       NOT NULL,
    body       TEXT      NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user
        FOREIGN KEY (user_id) REFERENCES blog_users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Tags
CREATE TABLE tags (
    id   INT         AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE,
    slug VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 6. Junction table for N:N relationship between posts and tags
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id  INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_post
        FOREIGN KEY (post_id) REFERENCES posts(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_post_tags_tag
        FOREIGN KEY (tag_id) REFERENCES tags(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

SHOW TABLES;
DESCRIBE posts;

-- ============================================================================
-- EXERCISE B: E-commerce Database Design (ecommerce_db)
-- ============================================================================

DROP DATABASE IF EXISTS ecommerce_db;
CREATE DATABASE ecommerce_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ecommerce_db;

-- 1. Customers
CREATE TABLE customers (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(120) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    phone      VARCHAR(20),
    address    TEXT,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_customers_email (email)
) ENGINE=InnoDB;

-- 2. Categories (supports nested sub-categories via nullable parent_id)
CREATE TABLE categories (
    id        INT          AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL UNIQUE,
    parent_id INT          NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 3. Products
CREATE TABLE products (
    id             INT           AUTO_INCREMENT PRIMARY KEY,
    category_id    INT           NULL,
    name           VARCHAR(200)  NOT NULL,
    description    TEXT,
    price          DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock_quantity INT           NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
    created_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_products_category (category_id),
    CONSTRAINT fk_ecom_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Orders
CREATE TABLE orders (
    id           INT           AUTO_INCREMENT PRIMARY KEY,
    customer_id  INT           NOT NULL,
    status       ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled')
                               NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (total_amount >= 0),
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_status (status),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Order Items (stores unit_price snapshot at purchase time)
CREATE TABLE order_items (
    id         INT           AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           NOT NULL,
    product_id INT           NOT NULL,
    quantity   INT           NOT NULL CHECK (quantity > 0),
    unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price >= 0),
    INDEX idx_order_items_pair (order_id, product_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

SHOW TABLES;
DESCRIBE order_items;
SHOW CREATE TABLE order_items;

-- ============================================================================
-- EXERCISE C (Bonus): Normalize This to 3NF (normalize_db)
-- ============================================================================
/*
 * Normalization Analysis:
 * - 1NF: All cells in raw_student_courses are atomic (already satisfies 1NF).
 * - 2NF: With composite key (student_id, course_code), student_name and
 *        student_email depend only on student_id, while course_name depends
 *        only on course_code. Splitting into students, courses, and enrollments
 *        eliminates partial dependencies.
 * - 3NF: instructor_email depends on instructor_name rather than directly on
 *        course_code (transitive dependency). Extracting instructors with a
 *        surrogate key instructor_id satisfies 3NF.
 */

DROP DATABASE IF EXISTS normalize_db;
CREATE DATABASE normalize_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE normalize_db;

-- Reference denormalized table
CREATE TABLE raw_student_courses (
    student_id       INT,
    student_name     VARCHAR(100),
    student_email    VARCHAR(100),
    course_code      VARCHAR(10),
    course_name      VARCHAR(100),
    instructor_name  VARCHAR(100),
    instructor_email VARCHAR(100),
    grade            VARCHAR(5),
    semester         VARCHAR(10)
) ENGINE=InnoDB;

INSERT INTO raw_student_courses VALUES
    (1, 'An Nguyen', 'an@vnu.edu.vn',   'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'A',  'Fall2024'),
    (1, 'An Nguyen', 'an@vnu.edu.vn',   'MA201', 'Linear Algebra', 'Dr. Lan',  'lan@vnu.edu.vn',  'B+', 'Fall2024'),
    (2, 'Binh Tran', 'binh@vnu.edu.vn', 'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'A-', 'Fall2024'),
    (3, 'Chi Le',    'chi@vnu.edu.vn',  'CS101', 'Intro to CS',    'Dr. Tuan', 'tuan@vnu.edu.vn', 'B',  'Fall2024'),
    (3, 'Chi Le',    'chi@vnu.edu.vn',  'PH100', 'Physics I',      'Dr. Hung', 'hung@vnu.edu.vn', 'A',  'Spr2025');

-- 1. Normalized students table
CREATE TABLE students (
    student_id    INT          PRIMARY KEY,
    student_name  VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 2. Normalized instructors table
CREATE TABLE instructors (
    instructor_id    INT          AUTO_INCREMENT PRIMARY KEY,
    instructor_name  VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Normalized courses table (FK -> instructors)
CREATE TABLE courses (
    course_code   VARCHAR(10)  PRIMARY KEY,
    course_name   VARCHAR(100) NOT NULL,
    instructor_id INT          NOT NULL,
    CONSTRAINT fk_courses_instructor
        FOREIGN KEY (instructor_id) REFERENCES instructors(instructor_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Normalized enrollments junction table
CREATE TABLE enrollments (
    student_id  INT         NOT NULL,
    course_code VARCHAR(10) NOT NULL,
    grade       VARCHAR(5)  NOT NULL,
    semester    VARCHAR(10) NOT NULL,
    PRIMARY KEY (student_id, course_code),
    CONSTRAINT fk_enrollments_student
        FOREIGN KEY (student_id) REFERENCES students(student_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_code) REFERENCES courses(course_code)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Populate normalized tables from raw_student_courses
INSERT INTO students (student_id, student_name, student_email)
SELECT DISTINCT student_id, student_name, student_email
FROM raw_student_courses;

INSERT INTO instructors (instructor_name, instructor_email)
SELECT DISTINCT instructor_name, instructor_email
FROM raw_student_courses;

INSERT INTO courses (course_code, course_name, instructor_id)
SELECT DISTINCT r.course_code, r.course_name, i.instructor_id
FROM raw_student_courses r
JOIN instructors i ON r.instructor_email = i.instructor_email;

INSERT INTO enrollments (student_id, course_code, grade, semester)
SELECT student_id, course_code, grade, semester
FROM raw_student_courses;

-- Verification queries
SELECT COUNT(*) AS student_count    FROM students;
SELECT COUNT(*) AS instructor_count FROM instructors;
SELECT COUNT(*) AS course_count     FROM courses;
SELECT COUNT(*) AS enrollment_count FROM enrollments;

-- Reconstruct original rows via JOIN
SELECT
    s.student_name,
    c.course_name,
    i.instructor_name,
    e.grade,
    e.semester
FROM enrollments e
JOIN students    s ON e.student_id    = s.student_id
JOIN courses     c ON e.course_code   = c.course_code
JOIN instructors i ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_code;
