-- ============================================================
-- CampusBazar — Admin Panel database
-- Import in phpMyAdmin (XAMPP): Import -> choose this file -> Go
-- Creates database `campusbazar` with tables: admin, students,
-- faculty, courses (with demo data).
-- Demo admin password for all admins: Admin@123 (password_hash)
-- Safe to import again: existing rows are kept (INSERT IGNORE).
-- ============================================================

CREATE DATABASE IF NOT EXISTS `campusbazar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `campusbazar`;

-- ---------------- Admins ----------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `admin_id` (`admin_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `admin` (`admin_id`, `name`, `email`, `phone`, `role`, `password`, `filename`) VALUES
('ADM-2026-01', 'M. Hasibul Khan',   'admin@campusbazar.test',    '01700000001', 'Super Admin', '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', ''),
('ADM-2026-02', 'Listing Moderator', 'listings@campusbazar.test', '01700000002', 'Product Manager', '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', ''),
('ADM-2026-03', 'Dispute Manager',   'orders@campusbazar.test',   '01700000003', 'Order Manager',   '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', '');

-- ---------------- Students ----------------
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `department` varchar(20) NOT NULL,
  `cgpa` decimal(3,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `students` (`student_id`, `name`, `email`, `phone`, `gender`, `department`, `cgpa`) VALUES
('22-47811-1', 'Tanvir Ahmed',    'tanvir@student.aiub.edu', '01711000001', 'Male',   'CSE', 3.45),
('23-51234-3', 'Rafiul Islam',    'rafiul@student.aiub.edu', '01711000002', 'Male',   'EEE', 3.10),
('21-44012-2', 'Mahin Chowdhury', 'mahin@student.aiub.edu',  '01711000003', 'Male',   'CSE', 2.85),
('22-46530-1', 'Nusrat Jahan',    'nusrat@student.aiub.edu', '01711000004', 'Female', 'BBA', 3.72),
('23-52011-2', 'Sadia Rahman',    'sadia@student.aiub.edu',  '01711000005', 'Female', 'English', 3.60);

-- ---------------- Faculty ----------------
CREATE TABLE IF NOT EXISTS `faculty` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `faculty_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `department` varchar(20) NOT NULL,
  `designation` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `faculty_id` (`faculty_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `faculty` (`faculty_id`, `name`, `email`, `phone`, `department`, `designation`) VALUES
('T-1042', 'Dr. Kamal Hossain', 'kamal@aiub.edu',   '01811000001', 'CSE', 'Professor'),
('T-1107', 'Farhana Akter',     'farhana@aiub.edu', '01811000002', 'EEE', 'Assistant Professor'),
('T-1150', 'Rashed Karim',      'rashed@aiub.edu',  '01811000003', 'BBA', 'Lecturer');

-- ---------------- Courses ----------------
CREATE TABLE IF NOT EXISTS `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_code` varchar(20) NOT NULL,
  `title` varchar(150) NOT NULL,
  `credit` int(11) NOT NULL,
  `department` varchar(20) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_code` (`course_code`),
  KEY `faculty_id` (`faculty_id`),
  CONSTRAINT `courses_faculty_fk` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `courses` (`course_code`, `title`, `credit`, `department`, `faculty_id`) VALUES
('CSE 2103', 'Data Structures',         3, 'CSE', 1),
('CSE 4105', 'Compiler Design',         3, 'CSE', 1),
('EEE 3101', 'Digital Electronics',     3, 'EEE', 2),
('BBA 1101', 'Principles of Marketing', 3, 'BBA', 3),
('MAT 1102', 'Differential Calculus',   3, 'CSE', NULL);
