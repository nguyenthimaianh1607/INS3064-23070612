-- ============================================================
-- setup.sql - Contact Manager (INS3064 Homework 10)
-- Run this file in phpMyAdmin (SQL / Import tab) or via CLI:
--   mysql -u root < setup.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE contact_manager;

-- Drop the existing table (if any) so this script can be re-run cleanly
DROP TABLE IF EXISTS contacts;

CREATE TABLE contacts (
    id         INT          NOT NULL AUTO_INCREMENT,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) UNIQUE,
    phone      VARCHAR(20),
    group_name VARCHAR(50)  DEFAULT 'General',
    notes      TEXT,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data (6 contacts)
INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
    ('Nguyễn Văn An',   'an.nguyen@example.com',   '0901234567', 'Family',  'Older brother, birthday on March 12.'),
    ('Trần Thị Bình',   'binh.tran@example.com',   '0912345678', 'Friends', 'University classmate.'),
    ('Lê Hoàng Cường',  'cuong.le@example.com',    '0923456789', 'Work',    'Web project team lead.'),
    ('Phạm Thu Dung',   'dung.pham@example.com',   '0934567890', 'Work',    'Colleague from the design team.'),
    ('Võ Minh Đức',     'duc.vo@example.com',      '0945678901', 'Friends', 'Often meets for coffee on weekends.'),
    ('Đặng Ngọc Hà',    'ha.dang@example.com',     '0956789012', 'General', NULL);
