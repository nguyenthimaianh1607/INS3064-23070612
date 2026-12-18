-- Session 12 In-Class Exercise Setup (product_manager_db)
DROP DATABASE IF EXISTS product_manager_db;
CREATE DATABASE product_manager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_manager_db;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    category    VARCHAR(80)  NOT NULL DEFAULT 'General',
    price       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock       INT NOT NULL DEFAULT 0,
    description TEXT,
    image       VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO products (name, category, price, stock, description) VALUES
    ('Wireless Keyboard',  'Accessories', 75.00,  28, 'Compact low-profile wireless keyboard.'),
    ('USB-C Monitor 24"',  'Electronics', 229.00,  8, 'Full HD IPS display with USB-C power delivery.'),
    ('Ergonomic Mouse',    'Accessories', 49.50,  45, 'Vertical wireless mouse for daily comfort.'),
    ('PHP & MySQL Guide',  'Books',       34.99,  12, 'Practical handbook for server-side web apps.'),
    ('Webcam 1080p',       'Electronics', 64.00,   4, 'Wide-angle webcam with dual microphones.');
