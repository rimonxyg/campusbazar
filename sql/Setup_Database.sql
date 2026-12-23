
DROP DATABASE IF EXISTS `user`;
-- =====================================================
-- CAMPUSBAZAR DATABASE SETUP
-- Student Registration, Unified Login, Logout & Home
-- =====================================================

CREATE DATABASE IF NOT EXISTS `user`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `user`;

SET NAMES utf8mb4;


-- =====================================================
-- 1. USERS TABLE
-- Common login information for all user categories
-- =====================================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    role ENUM('student', 'teacher', 'alumni', 'admin') NOT NULL,
    profile_image VARCHAR(500) DEFAULT NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('active', 'pending', 'blocked') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- 2. UNIVERSITIES TABLE
-- =====================================================

CREATE TABLE IF NOT EXISTS universities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(190) NOT NULL,
    short_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 3. DEPARTMENTS TABLE
-- =====================================================

CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    university_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (university_id)
        REFERENCES universities(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_department (university_id, name)
);

-- =====================================================
-- 4. STUDENT PROFILES TABLE
-- Student-specific registration information
-- =====================================================

CREATE TABLE IF NOT EXISTS teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(80) NOT NULL,
    lname VARCHAR(80) NOT NULL,
    gender ENUM('male', 'female') NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    dept ENUM('FST', 'FBA', 'FE', 'FASS') NOT NULL,
    experience INT UNSIGNED NOT NULL DEFAULT 0,
    agree TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS student_profiles (
    user_id INT PRIMARY KEY,
    university_id INT NOT NULL,
    department_id INT NOT NULL,
    student_id VARCHAR(80) NOT NULL,
    batch VARCHAR(50) DEFAULT NULL,
    semester VARCHAR(80) DEFAULT NULL,
    profile_image VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY unique_student_id (university_id, student_id),

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (university_id)
        REFERENCES universities(id),

    FOREIGN KEY (department_id)
        REFERENCES departments(id)
);

ALTER TABLE student_profiles
    ADD COLUMN intent ENUM('buyer','seller','both') NOT NULL DEFAULT 'buyer',
    ADD COLUMN terms  TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE student_profiles
    ADD COLUMN avatar VARCHAR(500) DEFAULT NULL AFTER profile_image;

-- =====================================================
-- 5. VERIFICATIONS TABLE
-- Student ID and other verification information
-- =====================================================

CREATE TABLE IF NOT EXISTS verifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    verification_type VARCHAR(50) NOT NULL,
    submitted_value VARCHAR(255) NOT NULL,
    verification_image VARCHAR(500) DEFAULT NULL,
    status ENUM('pending', 'approved', 'rejected')
        NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

-- =====================================================
-- 6. CATEGORIES TABLE
-- Home page category section
-- =====================================================

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    icon VARCHAR(20) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 7. COURSES TABLE
-- Course code search on Home Page
-- =====================================================

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(50) NOT NULL UNIQUE,
    title VARCHAR(190) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- 8. LISTINGS TABLE
-- Marketplace products and materials
-- =====================================================

CREATE TABLE IF NOT EXISTS listings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    university_id INT DEFAULT NULL,
    category_id INT DEFAULT NULL,
    title VARCHAR(190) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,

    condition_type ENUM(
        'new',
        'like_new',
        'good',
        'fair',
        'used'
    ) NOT NULL DEFAULT 'good',

    listing_type ENUM(
        'single',
        'bundle'
    ) NOT NULL DEFAULT 'single',

    status ENUM(
        'active',
        'inactive',
        'sold',
        'deleted'
    ) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (seller_id)
        REFERENCES users(id),

    FOREIGN KEY (university_id)
        REFERENCES universities(id)
        ON DELETE SET NULL,

    FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE SET NULL
);

-- =====================================================
-- 9. LISTING IMAGES TABLE
-- Multiple images for each marketplace listing
-- =====================================================

CREATE TABLE IF NOT EXISTS listing_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    listing_id INT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (listing_id)
        REFERENCES listings(id)
        ON DELETE CASCADE
);

-- =====================================================
-- 10. LISTING COURSES TABLE
-- Connects listings with course information
-- =====================================================

CREATE TABLE IF NOT EXISTS listing_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    listing_id INT NOT NULL,
    course_id INT NOT NULL,

    FOREIGN KEY (listing_id)
        REFERENCES listings(id)
        ON DELETE CASCADE,

    FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE CASCADE,

    UNIQUE KEY unique_listing_course (listing_id, course_id)
);

CREATE TABLE IF NOT EXISTS remember_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =====================================================
-- 11. INDEXES FOR FASTER SEARCH
-- =====================================================

CREATE INDEX idx_users_role
    ON users(role);

CREATE INDEX idx_users_status
    ON users(status);

CREATE INDEX idx_student_university
    ON student_profiles(university_id);

CREATE INDEX idx_verification_user
    ON verifications(user_id);

CREATE INDEX idx_listing_status
    ON listings(status);

CREATE INDEX idx_listing_category
    ON listings(category_id);

CREATE INDEX idx_listing_created
    ON listings(created_at);

CREATE INDEX idx_listing_image_order
    ON listing_images(listing_id, sort_order);

CREATE INDEX idx_listing_courses_course
    ON listing_courses(course_id);

-- =====================================================
-- DATABASE SETUP COMPLETED
-- =====================================================

-- =====================================================
-- SEED DATA FOR HOME PAGE
-- =====================================================

SET NAMES utf8mb4;

-- Categories (slug = ASCII/unique, icon = emoji)
INSERT INTO categories (name, slug, icon, is_active) VALUES
    ('Textbooks',                'textbooks',              '📚', 1),
    ('Course Notes & Slides',    'course-notes-slides',    '📝', 1),
    ('Lab & Stationery',         'lab-stationery',         '🔬', 1),
    ('Electronics & Calculators','electronics-calculators','💻', 1),
    ('Bicycles & Transport',     'bicycles-transport',     '🚲', 1),
    ('Semester Bundles',         'semester-bundles',       '🎁', 1);

-- Courses
INSERT INTO courses (course_code, title) VALUES
    ('CSE 3101', 'Algorithms'),
    ('MAT 1205', 'Integral Calculus'),
    ('EEE 2103', 'Electronics Lab'),
    ('MAT 1102', 'Differential Calculus');

-- Sample users (sellers) — fake hashes, cannot log in; only for listings.seller_id
INSERT INTO users (email, password_hash, full_name, phone, role, is_verified, status)
VALUES
    ('senior1@aiub.edu', '$2y$10$abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ012345', 'Senior Graduating', '01711000001', 'student', 1, 'active'),
    ('alumni1@aiub.edu', '$2y$10$abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ012345', 'Alumni CSE 25', '01711000002', 'alumni', 1, 'active');

-- Listings — category_id 1-6 (now matches the 6 category rows)
INSERT INTO listings (seller_id, category_id, title, description, price, condition_type, listing_type, status)
VALUES
    (1, 6, 'Full 4th Semester CSE Kit (Data Structures + Algorithms + Lab Manuals)',
     'Complete bundle from a graduating senior.', 1450.00, 'good', 'bundle', 'active'),
    (2, 1, 'Differential & Integral Calculus (Howard Anton, 10th Ed)',
     'Like new condition, no markings.', 420.00, 'like_new', 'single', 'active'),
    (1, 3, 'Breadboard, Digital Multimeter & Component Kit',
     'Perfect for EEE lab.', 750.00, 'good', 'bundle', 'active'),
    (2, 4, 'Casio fx-991EX ClassWiz Scientific Calculator (Original)',
     'Original, barely used.', 1100.00, 'like_new', 'single', 'active');

-- Link listings to courses so search_api works
INSERT INTO listing_courses (listing_id, course_id) VALUES
    (1, 1),
    (2, 4),
    (3, 3),
    (4, 1);

-- AIUB university + departments
INSERT INTO universities (name, short_name)
    VALUES ('American International University-Bangladesh', 'AIUB');

INSERT INTO departments (university_id, name) VALUES
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'CSE'),
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'EEE'),
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'BBA'),
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'IPE'),
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'English'),
    ((SELECT id FROM universities WHERE short_name='AIUB'), 'Law');
