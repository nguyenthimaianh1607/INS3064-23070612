CREATE DATABASE IF NOT EXISTS ins3064_product_app
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ins3064_product_app;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    remember_expires_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Load the example catalog only on the first run.
CREATE TABLE IF NOT EXISTS catalog_seed (
    id TINYINT PRIMARY KEY
) ENGINE=InnoDB;

START TRANSACTION;
INSERT IGNORE INTO catalog_seed (id) VALUES (1);
SET @seed_catalog = ROW_COUNT();

INSERT INTO categories (name, description)
SELECT 'Desk accessories', 'Practical additions for a workspace.'
WHERE @seed_catalog = 1;
SET @desk = LAST_INSERT_ID();
INSERT INTO categories (name, description)
SELECT 'Travel gear', 'Everyday items for commuting and travel.'
WHERE @seed_catalog = 1;
SET @travel = LAST_INSERT_ID();
INSERT INTO categories (name, description)
SELECT 'Stationery', 'Supplies for writing and planning.'
WHERE @seed_catalog = 1;
SET @stationery = LAST_INSERT_ID();

INSERT INTO products (name, description, price, category_id)
SELECT name, description, price, category_id
FROM (
    SELECT 'Aluminum Laptop Stand' AS name, 'Foldable stand with rubber grips.' AS description, 29.90 AS price, @desk AS category_id
    UNION ALL SELECT 'Wireless Mouse', 'Compact mouse with quiet buttons.', 18.50, @desk
    UNION ALL SELECT 'Desk Mat', 'Soft mat with stitched edges.', 15.00, @desk
    UNION ALL SELECT 'USB-C Hub', 'Four-port hub for a laptop.', 34.00, @desk
    UNION ALL SELECT 'Travel Bottle', 'Reusable 500 ml bottle.', 12.50, @travel
    UNION ALL SELECT 'Travel Pouch', 'Zippered organizer for small essentials.', 11.20, @travel
    UNION ALL SELECT 'Travel Umbrella', 'Compact umbrella with a wrist strap.', 16.90, @travel
    UNION ALL SELECT 'Canvas Tote', 'Reusable canvas carry bag.', 9.75, @travel
    UNION ALL SELECT 'Weekly Planner', 'Undated planner with a weekly layout.', 8.50, @stationery
    UNION ALL SELECT 'Grid Notebook', 'A5 notebook with grid paper.', 6.50, @stationery
    UNION ALL SELECT 'Gel Pen Set', 'Three black fine-point pens.', 4.80, @stationery
    UNION ALL SELECT 'Page Markers', 'Removable markers in five colors.', 3.20, @stationery
) AS sample
WHERE @seed_catalog = 1;
COMMIT;
