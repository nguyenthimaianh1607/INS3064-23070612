-- Session 13 In-Class Exercise Setup (auth_demo_db)
DROP DATABASE IF EXISTS auth_demo_db;
CREATE DATABASE auth_demo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE auth_demo_db;

CREATE TABLE users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(150) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    role           ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    remember_token VARCHAR(64)  DEFAULT NULL,
    created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
