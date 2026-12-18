-- ============================================================================
-- Name:       Nguyen Thi Mai Anh
-- Student ID: 23070612
-- Date:       2026-12-18
-- Assignment: Session 05 - In-Class Exercise: Introduction to SQL
-- Covers:     Exercise A (Basic CRUD), Exercise B (Advanced Queries), Exercise C (Reporting)
-- ============================================================================

-- ============================================================================
-- SETUP: Ensure clean shop_db schema exists so this script runs standalone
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
    price         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_qty     INT           NOT NULL DEFAULT 0,
    category_id   INT,
    is_active     TINYINT(1)    NOT NULL DEFAULT 1,
    created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name, description) VALUES
    ('Laptops',     'Portable computers'),
    ('Smartphones', 'Mobile phones'),
    ('Accessories', 'Computer accessories'),
    ('Audio',       'Audio equipment');

-- ============================================================================
-- EXERCISE A: Basic CRUD
-- ============================================================================

-- 1. INSERT: Add 10 products across 4 categories
INSERT INTO products (product_name, description, price, stock_qty, category_id) VALUES
    ('MacBook Air M2',        'Apple laptop M2 chip',        1299.00,  25, 1),
    ('Dell XPS 15',           '15-inch premium laptop',      1499.00,  15, 1),
    ('Lenovo ThinkPad X1',    'Business ultrabook',          1399.00,  20, 1),
    ('iPhone 15',             'Apple smartphone',             999.00,  50, 2),
    ('Samsung Galaxy S24',    'Samsung flagship phone',       849.00,  40, 2),
    ('Xiaomi 14',             'Xiaomi flagship phone',        699.00,  60, 2),
    ('Logitech MX Master 3S', 'Wireless ergonomic mouse',      99.00, 100, 3),
    ('USB-C Hub 7-in-1',      'Multi-port USB-C adapter',      49.00, 200, 3),
    ('AirPods Pro 2',         'Apple earbuds with ANC',       249.00,  60, 4),
    ('Sony WH-1000XM5',       'Noise-cancelling headphones',  349.00,  30, 4);

SELECT * FROM products;

-- 2. SELECT with WHERE
-- Q1: Products priced above 1000
SELECT product_name, price, stock_qty
FROM products
WHERE price > 1000;

-- Q2: Products in category 2 (Smartphones)
SELECT product_name, price
FROM products
WHERE category_id = 2;

-- Q3: Products priced between 200 and 1000
SELECT product_name, price
FROM products
WHERE price BETWEEN 200 AND 1000;

-- Q4: Products whose name contains "Pro"
SELECT product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- Q5: Products in categories 1 or 4 (Laptops or Audio)
SELECT product_name, category_id, price
FROM products
WHERE category_id IN (1, 4);

-- 3. UPDATE
-- Q6: Increase the price of 'iPhone 15' by 10%
UPDATE products
SET price = ROUND(price * 1.10, 2)
WHERE product_name = 'iPhone 15';

SELECT product_name, price FROM products WHERE product_name = 'iPhone 15';

-- Q7: Mark products with stock below 20 as out of stock and inactive
UPDATE products
SET stock_qty = 0, is_active = 0
WHERE stock_qty < 20;

SELECT product_name, stock_qty, is_active FROM products WHERE stock_qty = 0;

-- 4. DELETE
-- Q8: Delete inactive products
DELETE FROM products
WHERE is_active = 0;

SELECT product_id, product_name, price, stock_qty, is_active
FROM products
ORDER BY product_id;

-- ============================================================================
-- EXERCISE B: Advanced Queries
-- ============================================================================

-- Q1: Products sorted by price (highest to lowest)
SELECT product_name, price, stock_qty
FROM products
ORDER BY price DESC;

-- Q2: Products sorted by category, then alphabetically by name
SELECT product_name, category_id, price
FROM products
ORDER BY category_id ASC, product_name ASC;

-- Q3: Top 5 most expensive products
SELECT product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- Q4: Pagination — page 2 with 3 items per page
SELECT product_name, price
FROM products
ORDER BY price DESC
LIMIT 3 OFFSET 3;

-- Q5: Products whose name starts with 'S'
SELECT product_name, price
FROM products
WHERE product_name LIKE 'S%';

-- Q6: Products whose name contains 'Mac' (case-insensitive)
SELECT product_name, price
FROM products
WHERE LOWER(product_name) LIKE '%mac%';

-- Q7: Count products per category
SELECT
    c.category_name,
    COUNT(p.product_id) AS product_count
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name;

-- Q8: Average, minimum, and maximum price per category
SELECT
    c.category_name,
    ROUND(AVG(p.price), 2) AS avg_price,
    MIN(p.price)           AS min_price,
    MAX(p.price)           AS max_price
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name;

-- Q9: Total stock value per category
SELECT
    c.category_name,
    SUM(p.price * p.stock_qty) AS total_value
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name
ORDER BY total_value DESC;

-- Q10: Categories with more than 2 products
SELECT
    c.category_name,
    COUNT(p.product_id) AS product_count
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name
HAVING product_count > 2;

-- Q11: Categories where average price exceeds 500
SELECT
    c.category_name,
    ROUND(AVG(p.price), 2) AS avg_price
FROM products p
JOIN categories c ON p.category_id = c.category_id
GROUP BY c.category_id, c.category_name
HAVING avg_price > 500;

-- ============================================================================
-- EXERCISE C (Bonus): Reporting Queries
-- ============================================================================

-- Report 1: Total Inventory Value
SELECT
    'Total Inventory'                               AS report_name,
    COUNT(*)                                        AS total_products,
    SUM(stock_qty)                                  AS total_units,
    CONCAT('$', FORMAT(SUM(price * stock_qty), 2))  AS total_value
FROM products
WHERE is_active = 1;

-- Report 2: Almost Out-of-Stock (<= 20 units)
SELECT
    p.product_name,
    p.stock_qty,
    c.category_name,
    CASE
        WHEN p.stock_qty = 0   THEN 'OUT OF STOCK'
        WHEN p.stock_qty <= 10 THEN 'LOW STOCK'
        WHEN p.stock_qty <= 20 THEN 'NEEDS RESTOCK'
        ELSE 'IN STOCK'
    END AS stock_status
FROM products p
JOIN categories c ON p.category_id = c.category_id
WHERE p.stock_qty <= 20
ORDER BY p.stock_qty ASC;

-- Report 3: Products Ranked by Price within Each Category
SELECT
    c.category_name,
    p.product_name,
    p.price,
    ROW_NUMBER() OVER (PARTITION BY c.category_id ORDER BY p.price DESC) AS price_rank
FROM products p
JOIN categories c ON p.category_id = c.category_id
ORDER BY c.category_name ASC, price_rank ASC;

-- Report 4: Price Distribution Summary
SELECT
    CASE
        WHEN price < 100  THEN 'Under $100'
        WHEN price < 500  THEN '$100 - $499'
        WHEN price < 1000 THEN '$500 - $999'
        WHEN price < 1500 THEN '$1000 - $1499'
        ELSE '$1500+'
    END AS price_range,
    COUNT(*)                           AS product_count,
    CONCAT('$', FORMAT(MIN(price), 2)) AS min_price,
    CONCAT('$', FORMAT(MAX(price), 2)) AS max_price
FROM products
WHERE is_active = 1
GROUP BY price_range
ORDER BY MIN(price);

-- Report 5: Category Performance Dashboard
SELECT
    c.category_name,
    COUNT(p.product_id)                                AS num_products,
    CONCAT('$', FORMAT(COALESCE(AVG(p.price), 0), 2))  AS avg_price,
    CONCAT('$', FORMAT(COALESCE(MIN(p.price), 0), 2))  AS cheapest,
    CONCAT('$', FORMAT(COALESCE(MAX(p.price), 0), 2))  AS most_expensive,
    COALESCE(SUM(p.stock_qty), 0)                      AS total_stock,
    CONCAT('$', FORMAT(COALESCE(SUM(p.price * p.stock_qty), 0), 2)) AS inventory_value
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id AND p.is_active = 1
GROUP BY c.category_id, c.category_name
ORDER BY COALESCE(SUM(p.price * p.stock_qty), 0) DESC;

-- Report 6: Top 3 Products by Inventory Value
SELECT
    p.product_name,
    p.price,
    p.stock_qty,
    CONCAT('$', FORMAT(p.price * p.stock_qty, 2)) AS inventory_value
FROM products p
WHERE p.is_active = 1
ORDER BY (p.price * p.stock_qty) DESC
LIMIT 3;
