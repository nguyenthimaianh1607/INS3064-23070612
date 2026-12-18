-- INS3064 Product Management System Schema (Week 15)
CREATE DATABASE IF NOT EXISTS `ins3064_product_app`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ins3064_product_app`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(120) NOT NULL,
    `email` VARCHAR(190) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `remember_tokens` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `token_hash` CHAR(64) NOT NULL UNIQUE,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_remember_user`
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `sku` VARCHAR(50) NOT NULL UNIQUE,
    `price` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    `stock` INT UNSIGNED NOT NULL DEFAULT 0,
    `description` TEXT NULL,
    `image_path` VARCHAR(255) NULL,
    `created_by` INT UNSIGNED NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_product_category`
        FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
        ON DELETE RESTRICT,
    CONSTRAINT `fk_product_user`
        FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
        ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Electronics', 'Laptops, keyboards, monitors, and everyday tech accessories.'),
(2, 'Stationery', 'Notebooks, pens, and desk organization essentials.'),
(3, 'Home & Office', 'Ergonomic lamps, stands, and workspace furniture.'),
(4, 'Audio', 'Headphones, microphones, and desktop speakers.');

INSERT IGNORE INTO `products` (`id`, `category_id`, `name`, `sku`, `price`, `stock`, `description`) VALUES
(1, 1, 'Mechanical Keyboard 75%', 'ELEC-KB75', 89.50, 24, 'Compact wireless mechanical keyboard with tactile switches.'),
(2, 1, 'USB-C Multiport Hub', 'ELEC-HUB6', 34.00, 40, '6-in-1 aluminum adapter with HDMI, USB 3.0, and PD charging.'),
(3, 2, 'Dot Grid Hardcover Notebook', 'STAT-NB01', 12.90, 65, 'A5 120gsm fountain-pen friendly paper notebook.'),
(4, 3, 'Adjustable LED Desk Lamp', 'HOME-LP04', 42.00, 18, 'Dimmable LED lamp with warm and cool color temperature presets.'),
(5, 4, 'Studio Condenser Microphone', 'AUD-MIC1', 64.00, 15, 'Cardioid USB microphone with desktop shock mount.');
