-- ============================================================================
-- File: setup.sql
-- Description: Creates the contact_manager database, contacts table, and
--              inserts sample data for testing.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `contact_manager`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `contact_manager`;

DROP TABLE IF EXISTS `contacts`;

CREATE TABLE `contacts` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `group_name` VARCHAR(50) NOT NULL DEFAULT 'General',
  `notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_contacts_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample records (at least 5 required)
INSERT INTO `contacts` (`name`, `email`, `phone`, `group_name`, `notes`) VALUES
('Nguyen Van An', 'an.nguyen@example.com', '0901234567', 'Family', 'Older brother - lives in Hanoi'),
('Tran Thi Binh', 'binh.tran@example.com', '0912345678', 'Work', 'Project Manager at TechCorp'),
('Le Minh Cuong', 'cuong.le@example.com', '0987654321', 'Friends', 'University roommate, loves football'),
('Pham Thu Dung', 'dung.pham@example.com', '0933445566', 'Work', 'UI/UX Designer - freelance collaborator'),
('Hoang Gia Huy', 'huy.hoang@example.com', '0944556677', 'General', 'Met at PHP developer meetup 2026'),
('Vo Ngoc Linh', 'linh.vo@example.com', '0977889900', 'Family', 'Cousin in Ho Chi Minh City');
