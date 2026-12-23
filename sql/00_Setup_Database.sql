-- =========================================================
-- CampusBazar - Student Portal Database
-- Run this entire file once (phpMyAdmin / MySQL CLI)
-- =========================================================
CREATE DATABASE IF NOT EXISTS `wtb`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `wtb`;

DROP TABLE IF EXISTS `student`;

CREATE TABLE `student` (
  `id` INT(100) NOT NULL AUTO_INCREMENT,
  `student_name` VARCHAR(100) NOT NULL,
  `student_email` VARCHAR(100) NOT NULL,
  `student_password` VARCHAR(255) NOT NULL,
  `aiub_id` VARCHAR(50) NOT NULL,
  `department` VARCHAR(50) NOT NULL,
  `current_semester` VARCHAR(10) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `intent` VARCHAR(20) NOT NULL,
  `filename` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_email` (`student_email`),
  UNIQUE KEY `uniq_aiub_id` (`aiub_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample row (password = "password123")
INSERT INTO `student`
(`student_name`,`student_email`,`student_password`,`aiub_id`,`department`,
 `current_semester`,`phone`,`intent`,`filename`) VALUES
('Rakib Hasan','rakib@student.aiub.edu',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlG3hj8oKwKwFo6mV2k9t6vZpZ7j2u',
 '21-45678-2','CSE','5','01712345678','both',
 '../uploads/sample-avatar.png');
