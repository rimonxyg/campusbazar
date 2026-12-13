-- ============================================================
-- CampusBazar — Admin module database
-- Import in phpMyAdmin (XAMPP): Import -> choose this file -> Go
-- Creates database `campusbazar` and table `admin` with 3 demo admins.
-- Demo password for all admins: Admin@123 (stored as password_hash)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `campusbazar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `campusbazar`;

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
('ADM-2026-01', 'M. Hasibul Khan',   'admin@campusbazar.test',    '01700000001', 'Super Admin',     '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', ''),
('ADM-2026-02', 'Listing Moderator', 'listings@campusbazar.test', '01700000002', 'Product Manager', '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', ''),
('ADM-2026-03', 'Dispute Manager',   'orders@campusbazar.test',   '01700000003', 'Order Manager',   '$2y$10$mmAjA8iL021h3MZFHktVVutt8eW7UbiM9kWhvTxiaJInK6havB5dG', '');
