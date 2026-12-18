-- ============================================================================
-- File: sql/schema.sql
-- Description: Creates the product_app database, categories & products tables
--              with foreign key constraint (ON DELETE SET NULL), and sample data
--              (5 categories and 15 products to demonstrate pagination immediately).
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `product_app`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `product_app`;

DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Categories (5)
INSERT INTO categories (name, description) VALUES
('Electronics', 'Laptops, smartphones, headphones, and personal gadgets'),
('Books', 'Programming guides, software architecture, and technical literature'),
('Home & Kitchen', 'Appliances, cookware, and everyday household essentials'),
('Sports & Outdoors', 'Fitness gear, outdoor equipment, and activewear'),
('Office Supplies', 'Ergonomic accessories, stationery, and desk organizers');

-- Sample Products (15 products -> 2 pages at 10 products per page)
INSERT INTO products (name, description, price, category_id, image) VALUES
('Mechanical Keyboard K8', 'Wireless tenkeyless mechanical keyboard with RGB backlight and hot-swappable switches.', 89.99, 1, NULL),
('Noise-Cancelling Headphones', 'Over-ear Bluetooth headphones with 30-hour battery life and active noise cancellation.', 199.50, 1, NULL),
('USB-C Multiport Hub', '7-in-1 aluminum USB-C adapter with 4K HDMI, 100W PD charging, and SD card reader.', 39.00, 1, NULL),
('27-inch 4K IPS Monitor', 'Ultra-sharp 4K display with 99% sRGB coverage and adjustable ergonomic stand.', 349.00, 1, NULL),
('Ergonomic Wireless Mouse', 'Vertical optical mouse designed to reduce wrist strain during long work sessions.', 45.90, 1, NULL),
('PHP & MySQL Web Development', 'Comprehensive guide to building dynamic, database-driven web applications with PHP and PDO.', 42.00, 2, NULL),
('Clean Code Handbook', 'Practical principles and patterns for writing maintainable object-oriented software.', 38.50, 2, NULL),
('Designing Data-Intensive Apps', 'Deep dive into reliable, scalable, and maintainable backend system architectures.', 54.00, 2, NULL),
('Pour-Over Coffee Maker', 'Borosilicate glass carafe with stainless steel mesh filter for rich morning coffee.', 29.95, 3, NULL),
('Electric Gooseneck Kettle', 'Precision temperature control kettle ideal for pour-over coffee and specialty teas.', 64.00, 3, NULL),
('Non-Stick Cast Iron Skillet', 'Pre-seasoned 10-inch skillet suitable for induction, gas, and oven cooking.', 49.99, 3, NULL),
('Yoga & Pilates Mat', 'Extra-thick 6mm eco-friendly non-slip mat with carrying strap.', 27.50, 4, NULL),
('Insulated Water Bottle 1L', 'Double-wall vacuum stainless steel bottle keeping drinks cold for 24 hours.', 24.00, 4, NULL),
('Adjustable Laptop Stand', 'Foldable aluminum desk stand for improved posture and laptop airflow.', 32.00, 5, NULL),
('LED Desk Lamp with Dimmer', 'Eye-caring touch control lamp with 5 color modes and built-in USB charging port.', 35.50, 5, NULL);
