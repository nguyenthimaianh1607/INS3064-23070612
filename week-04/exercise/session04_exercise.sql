-- ============================================================================
-- Name:       Nguyen Thi Mai Anh
-- Student ID: 23070612
-- Date:       2026-12-18
-- Assignment: Session 04 - In-Class Exercise: Introduction to MySQL
-- Covers:     Exercise A (Student DB), Exercise B (Product DB), Exercise C (Library DB)
-- ============================================================================

-- ============================================================================
-- EXERCISE A: Student Management Database (student_management)
-- ============================================================================

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_management;

-- Create classes table first because students references it
CREATE TABLE classes (
    class_id    INT          AUTO_INCREMENT PRIMARY KEY,
    class_name  VARCHAR(50)  NOT NULL UNIQUE,
    room_number VARCHAR(10),
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Create students table with foreign key referencing classes
CREATE TABLE students (
    student_id  INT          AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(50)  NOT NULL,
    last_name   VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    dob         DATE,
    gender      ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    class_id    INT,
    gpa         DECIMAL(3,2) DEFAULT 0.00 CHECK (gpa >= 0.00 AND gpa <= 4.00),
    enrolled_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_students_class
        FOREIGN KEY (class_id) REFERENCES classes(class_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

DESCRIBE classes;
DESCRIBE students;

-- Bonus: Insert sample classes and students
INSERT INTO classes (class_name, room_number) VALUES
    ('Computer Science 101', 'A-201'),
    ('Web Development 201',  'B-305');

INSERT INTO students (first_name, last_name, email, dob, gender, class_id, gpa) VALUES
    ('Nguyen', 'Van A', 'nva@example.com', '2003-05-15', 'Male',   1,    3.50),
    ('Tran',   'Thi B', 'ttb@example.com', '2002-11-20', 'Female', 1,    3.75),
    ('Le',     'Van C', 'lvc@example.com', '2003-02-10', 'Male',   2,    3.20),
    ('Pham',   'Thi D', 'ptd@example.com', '2002-08-30', 'Female', 2,    3.90),
    ('Hoang',  'Van E', 'hve@example.com', '2003-12-05', 'Male',   NULL, 2.80);

SELECT * FROM classes;
SELECT * FROM students;

-- ============================================================================
-- EXERCISE B: Product Database (shop_db)
-- ============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE categories (
    category_id   INT          AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description   TEXT,
    created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id    INT           AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(200)  NOT NULL,
    description   TEXT,
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (price >= 0),
    stock_qty     INT           NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    category_id   INT,
    is_active     TINYINT(1)    NOT NULL DEFAULT 1,
    image_url     VARCHAR(500),
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category
        FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

DESCRIBE categories;
DESCRIBE products;

-- Bonus: Insert 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
    ('Laptops',     'Portable computers for work and gaming'),
    ('Smartphones', 'Mobile phones with smart features'),
    ('Accessories', 'Computer and phone accessories'),
    ('Audio',       'Headphones, speakers, and audio equipment');

INSERT INTO products (product_name, description, price, stock_qty, category_id) VALUES
    ('MacBook Air M2',     'Apple laptop with M2 chip',        1299.00,  25, 1),
    ('Dell XPS 15',        '15-inch premium laptop',           1499.00,  15, 1),
    ('iPhone 15',          'Apple smartphone A16 chip',         999.00,  50, 2),
    ('Samsung Galaxy S24', 'Samsung flagship phone',            849.00,  40, 2),
    ('Logitech MX Master', 'Wireless ergonomic mouse',           99.00, 100, 3),
    ('USB-C Hub 7-in-1',   'Multi-port adapter',                 49.00, 200, 3),
    ('AirPods Pro',        'Apple wireless earbuds with ANC',   249.00,  60, 4),
    ('Sony WH-1000XM5',    'Noise-cancelling headphones',       349.00,  30, 4);

SELECT * FROM categories;
SELECT * FROM products;

-- ============================================================================
-- EXERCISE C (Bonus): Library Management Database (library_db)
-- ============================================================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_db;

CREATE TABLE books (
    book_id          INT          AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(300) NOT NULL,
    author           VARCHAR(200) NOT NULL,
    isbn             VARCHAR(20)  NOT NULL UNIQUE,
    publisher        VARCHAR(200),
    publish_year     YEAR,
    genre            VARCHAR(100),
    total_copies     INT          NOT NULL DEFAULT 1 CHECK (total_copies >= 0),
    available_copies INT          NOT NULL DEFAULT 1 CHECK (available_copies >= 0),
    created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE members (
    member_id       INT          AUTO_INCREMENT PRIMARY KEY,
    first_name      VARCHAR(50)  NOT NULL,
    last_name       VARCHAR(50)  NOT NULL,
    email           VARCHAR(100) NOT NULL UNIQUE,
    phone           VARCHAR(15),
    address         TEXT,
    membership_date DATE         NOT NULL DEFAULT (CURRENT_DATE),
    is_active       TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE borrowings (
    borrowing_id INT  AUTO_INCREMENT PRIMARY KEY,
    book_id      INT  NOT NULL,
    member_id    INT  NOT NULL,
    borrow_date  DATE NOT NULL DEFAULT (CURRENT_DATE),
    due_date     DATE NOT NULL,
    return_date  DATE DEFAULT NULL,
    status       ENUM('borrowed', 'returned', 'overdue') NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_book
        FOREIGN KEY (book_id) REFERENCES books(book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    CONSTRAINT fk_borrowings_member
        FOREIGN KEY (member_id) REFERENCES members(member_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;

-- Bonus: Insert 5 books, 3 members, and 5 borrowings
INSERT INTO books (title, author, isbn, publisher, publish_year, genre, total_copies, available_copies) VALUES
    ('The Great Gatsby',      'F. Scott Fitzgerald', '978-0743273565', 'Scribner',       1925, 'Fiction',     3, 2),
    ('To Kill a Mockingbird', 'Harper Lee',          '978-0061120084', 'HarperCollins',  1960, 'Fiction',     5, 3),
    ('1984',                  'George Orwell',       '978-0451524935', 'Signet',         1949, 'Dystopian',   4, 4),
    ('Clean Code',            'Robert C. Martin',    '978-0132350884', 'Prentice Hall',  2008, 'Programming', 2, 1),
    ('Design Patterns',       'Gang of Four',        '978-0201633610', 'Addison-Wesley', 1994, 'Programming', 2, 2);

INSERT INTO members (first_name, last_name, email, phone) VALUES
    ('Nguyen', 'Van A', 'nva@example.com', '0912345678'),
    ('Tran',   'Thi B', 'ttb@example.com', '0987654321'),
    ('Le',     'Van C', 'lvc@example.com', '0901234567');

INSERT INTO borrowings (book_id, member_id, borrow_date, due_date, return_date, status) VALUES
    (1, 1, '2025-01-05', '2025-01-19', NULL,         'borrowed'),
    (2, 1, '2024-12-20', '2025-01-03', '2025-01-02', 'returned'),
    (4, 2, '2025-01-10', '2025-01-24', NULL,         'borrowed'),
    (1, 3, '2025-01-08', '2025-01-22', NULL,         'borrowed'),
    (5, 3, '2024-12-15', '2024-12-29', '2025-01-05', 'overdue');

SELECT * FROM books;
SELECT * FROM members;
SELECT * FROM borrowings;
