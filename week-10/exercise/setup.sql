-- Session 10 In-Class Exercise Setup (shop_db)
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock       INT NOT NULL DEFAULT 0,
    category_id INT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_s10_products_category
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
    ('Electronics'),
    ('Accessories'),
    ('Books'),
    ('Office');

INSERT INTO products (name, price, stock, category_id) VALUES
    ('Mechanical Keyboard', 89.99,  35, 2),
    ('Wireless Mouse',      45.50,  60, 2),
    ('27-inch IPS Monitor', 279.00, 18, 1),
    ('USB-C Docking Hub',   54.00,  42, 2),
    ('Laptop Stand',        32.00,  50, 4),
    ('Clean Code Book',     39.95,  25, 3),
    ('Noise-Cancelling Headset', 149.00, 20, 1),
    ('Desk Lamp LED',       28.50,  40, 4);
