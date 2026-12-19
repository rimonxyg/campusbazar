DROP DATABASE IF EXISTS campusbazar;
CREATE DATABASE campusbazar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- CREATE DATABASE IF NOT EXISTS campusbazar
--    CHARACTER SET utf8mb4
--    COLLATE utf8mb4_unicode_ci;

USE campusbazar;

-- ============================================================
-- CampusBazar — Schema + Seed + Procedures + Triggers
-- Assumes: USE campusbazar; is already active
-- ============================================================

-- 1. UNIVERSITIES & REFERENCE DATA
CREATE TABLE IF NOT EXISTS universities (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name            VARCHAR(255)    NOT NULL,
    short_name      VARCHAR(32)     NULL,
    email_domain    VARCHAR(128)    NULL,
    city            VARCHAR(128)    NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_univ_name (name),
    KEY idx_univ_domain (email_domain)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS departments (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    university_id   BIGINT UNSIGNED NOT NULL,
    name            VARCHAR(255)    NOT NULL,
    code            VARCHAR(32)     NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_dept_univ (university_id),
    CONSTRAINT fk_dept_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 2. USERS + ROLE PROFILES
CREATE TABLE IF NOT EXISTS users (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email             VARCHAR(255)    NOT NULL,
    password_hash     VARCHAR(255)    NOT NULL,
    full_name         VARCHAR(255)    NOT NULL,
    phone             VARCHAR(32)     NULL,
    role              ENUM('student','teacher','alumni','admin')
                                       NOT NULL DEFAULT 'student',
    status            ENUM('active','inactive','banned')
                                       NOT NULL DEFAULT 'active',
    is_verified       TINYINT(1)      NOT NULL DEFAULT 0,
    email_verified_at DATETIME        NULL,
    profile_image     VARCHAR(500)    NULL,
    last_login_at     DATETIME        NULL,
    created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role_status (role, status),
    KEY idx_users_verified (is_verified)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_profiles (
    user_id           BIGINT UNSIGNED NOT NULL,
    university_id     BIGINT UNSIGNED NOT NULL,
    department_id     BIGINT UNSIGNED NULL,
    student_id        VARCHAR(64)     NOT NULL,
    batch             VARCHAR(32)     NULL,
    semester          VARCHAR(32)     NULL,
    created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_student_id (university_id, student_id),
    KEY idx_stu_univ (university_id),
    CONSTRAINT fk_stu_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_stu_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE RESTRICT,
    CONSTRAINT fk_stu_dept FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS teacher_profiles (
    user_id           BIGINT UNSIGNED NOT NULL,
    university_id     BIGINT UNSIGNED NOT NULL,
    department_id     BIGINT UNSIGNED NULL,
    faculty_id        VARCHAR(64)     NOT NULL,
    designation       VARCHAR(128)    NULL,
    created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_faculty_id (university_id, faculty_id),
    KEY idx_tch_univ (university_id),
    CONSTRAINT fk_tch_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_tch_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE RESTRICT,
    CONSTRAINT fk_tch_dept FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alumni_profiles (
    user_id           BIGINT UNSIGNED NOT NULL,
    university_id     BIGINT UNSIGNED NOT NULL,
    department_id     BIGINT UNSIGNED NULL,
    student_id        VARCHAR(64)     NULL,
    graduation_year   SMALLINT UNSIGNED NULL,
    degree            VARCHAR(128)    NULL,
    created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                       ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    KEY idx_alm_univ (university_id),
    CONSTRAINT fk_alm_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_alm_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE RESTRICT,
    CONSTRAINT fk_alm_dept FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_profiles (
    user_id           BIGINT UNSIGNED NOT NULL,
    admin_level       ENUM('super','moderator','support')
                                       NOT NULL DEFAULT 'moderator',
    created_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_adm_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. AUTH SESSIONS / PASSWORD RESET / VERIFICATION
CREATE TABLE IF NOT EXISTS user_sessions (
    id              CHAR(64)        NOT NULL,
    user_id         BIGINT UNSIGNED NOT NULL,
    ip_address      VARCHAR(45)     NULL,
    user_agent      VARCHAR(500)    NULL,
    expires_at      DATETIME        NOT NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sess_user (user_id),
    KEY idx_sess_expires (expires_at),
    CONSTRAINT fk_sess_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED NOT NULL,
    token_hash      CHAR(64)        NOT NULL,
    expires_at      DATETIME        NOT NULL,
    used_at         DATETIME        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pwreset_token (token_hash),
    KEY idx_pwreset_user (user_id),
    CONSTRAINT fk_pwreset_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS verifications (
    id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id           BIGINT UNSIGNED NOT NULL,
    verification_type ENUM('student_id','faculty_id','alumni_status',
                           'institutional_email') NOT NULL,
    document_ref      VARCHAR(500)    NULL,
    submitted_value   VARCHAR(255)    NULL,
    status            ENUM('pending','approved','rejected')
                                      NOT NULL DEFAULT 'pending',
    verified_by       BIGINT UNSIGNED NULL,
    note              TEXT            NULL,
    submitted_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reviewed_at       DATETIME        NULL,
    PRIMARY KEY (id),
    KEY idx_ver_user (user_id),
    KEY idx_ver_status (status),
    CONSTRAINT fk_ver_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_ver_admin FOREIGN KEY (verified_by)
        REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. CATALOG
CREATE TABLE IF NOT EXISTS categories (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_id       BIGINT UNSIGNED NULL,
    name            VARCHAR(128)    NOT NULL,
    slug            VARCHAR(128)    NOT NULL,
    description     TEXT            NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cat_slug (slug),
    KEY idx_cat_parent (parent_id),
    CONSTRAINT fk_cat_parent FOREIGN KEY (parent_id)
        REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    university_id   BIGINT UNSIGNED NULL,
    course_code     VARCHAR(32)     NOT NULL,
    title           VARCHAR(255)    NOT NULL,
    department_id   BIGINT UNSIGNED NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_course_code (course_code),
    KEY idx_course_dept (department_id),
    CONSTRAINT fk_course_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE SET NULL,
    CONSTRAINT fk_course_dept FOREIGN KEY (department_id)
        REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listings (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    seller_id       BIGINT UNSIGNED NOT NULL,
    category_id     BIGINT UNSIGNED NULL,
    title           VARCHAR(255)    NOT NULL,
    slug            VARCHAR(255)    NOT NULL,
    description     TEXT            NULL,
    price           DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    quantity        INT UNSIGNED    NOT NULL DEFAULT 1,
    condition_type  ENUM('new','like_new','good','fair','poor')
                                    NOT NULL DEFAULT 'good',
    listing_type    ENUM('single','bundle')
                                    NOT NULL DEFAULT 'single',
    university_id   BIGINT UNSIGNED NULL,
    status          ENUM('draft','active','sold','hidden','removed')
                                    NOT NULL DEFAULT 'active',
    views_count     INT UNSIGNED    NOT NULL DEFAULT 0,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_listing_slug (slug),
    KEY idx_listing_seller (seller_id),
    KEY idx_listing_cat (category_id),
    KEY idx_listing_status (status),
    KEY idx_listing_univ (university_id),
    FULLTEXT KEY ft_listing_search (title, description),
    CONSTRAINT fk_listing_seller FOREIGN KEY (seller_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_listing_cat FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE SET NULL,
    CONSTRAINT fk_listing_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listing_images (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    listing_id      BIGINT UNSIGNED NOT NULL,
    image_url       VARCHAR(500)    NOT NULL,
    sort_order      SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_limg_listing (listing_id),
    CONSTRAINT fk_limg_listing FOREIGN KEY (listing_id)
        REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listing_courses (
    listing_id      BIGINT UNSIGNED NOT NULL,
    course_id       BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (listing_id, course_id),
    KEY idx_lc_course (course_id),
    CONSTRAINT fk_lc_listing FOREIGN KEY (listing_id)
        REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_lc_course FOREIGN KEY (course_id)
        REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bundle_items (
    bundle_listing_id BIGINT UNSIGNED NOT NULL,
    item_listing_id   BIGINT UNSIGNED NOT NULL,
    quantity          INT UNSIGNED    NOT NULL DEFAULT 1,
    PRIMARY KEY (bundle_listing_id, item_listing_id),
    KEY idx_bi_item (item_listing_id),
    CONSTRAINT fk_bi_bundle FOREIGN KEY (bundle_listing_id)
        REFERENCES listings(id) ON DELETE CASCADE,
    CONSTRAINT fk_bi_item FOREIGN KEY (item_listing_id)
        REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. CART & WISHLIST
CREATE TABLE IF NOT EXISTS cart_items (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED NOT NULL,
    listing_id      BIGINT UNSIGNED NOT NULL,
    quantity        INT UNSIGNED    NOT NULL DEFAULT 1,
    added_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_cart_user_listing (user_id, listing_id),
    KEY idx_cart_user (user_id),
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_listing FOREIGN KEY (listing_id)
        REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlist_items (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED NOT NULL,
    listing_id      BIGINT UNSIGNED NOT NULL,
    added_at        DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_wl_user_listing (user_id, listing_id),
    KEY idx_wl_user (user_id),
    CONSTRAINT fk_wl_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_wl_listing FOREIGN KEY (listing_id)
        REFERENCES listings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. MEETUP SPOTS & ORDERS
CREATE TABLE IF NOT EXISTS meetup_spots (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    university_id   BIGINT UNSIGNED NOT NULL,
    name            VARCHAR(255)    NOT NULL,
    description     VARCHAR(500)    NULL,
    is_active       TINYINT(1)      NOT NULL DEFAULT 1,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_ms_univ (university_id),
    CONSTRAINT fk_ms_univ FOREIGN KEY (university_id)
        REFERENCES universities(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_number    VARCHAR(64)     NOT NULL,
    buyer_id        BIGINT UNSIGNED NOT NULL,
    meetup_spot_id  BIGINT UNSIGNED NULL,
    meetup_time     DATETIME        NULL,
    subtotal        DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    total           DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    status          ENUM('pending','confirmed','ready','completed',
                         'cancelled','refunded') NOT NULL DEFAULT 'pending',
    notes           TEXT            NULL,
    placed_at       DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at    DATETIME        NULL,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_order_number (order_number),
    KEY idx_order_buyer (buyer_id),
    KEY idx_order_status (status),
    KEY idx_order_meetup (meetup_spot_id),
    CONSTRAINT fk_order_buyer FOREIGN KEY (buyer_id)
        REFERENCES users(id) ON DELETE RESTRICT,
    CONSTRAINT fk_order_meetup FOREIGN KEY (meetup_spot_id)
        REFERENCES meetup_spots(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id        BIGINT UNSIGNED NOT NULL,
    listing_id      BIGINT UNSIGNED NULL,
    seller_id       BIGINT UNSIGNED NULL,
    listing_title   VARCHAR(255)    NOT NULL,
    unit_price      DECIMAL(12,2)   NOT NULL,
    quantity        INT UNSIGNED    NOT NULL DEFAULT 1,
    line_total      DECIMAL(12,2)   NOT NULL,
    PRIMARY KEY (id),
    KEY idx_oi_order (order_id),
    KEY idx_oi_listing (listing_id),
    KEY idx_oi_seller (seller_id),
    CONSTRAINT fk_oi_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_listing FOREIGN KEY (listing_id)
        REFERENCES listings(id) ON DELETE SET NULL,
    CONSTRAINT fk_oi_seller FOREIGN KEY (seller_id)
        REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 7. REVIEWS, REPORTS, NOTIFICATIONS
CREATE TABLE IF NOT EXISTS reviews (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id        BIGINT UNSIGNED NULL,
    reviewer_id     BIGINT UNSIGNED NOT NULL,
    seller_id       BIGINT UNSIGNED NOT NULL,
    rating          TINYINT UNSIGNED NOT NULL,
    comment         TEXT            NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_review_order (order_id, reviewer_id),
    KEY idx_rev_seller (seller_id),
    KEY idx_rev_reviewer (reviewer_id),
    CONSTRAINT fk_rev_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON DELETE SET NULL,
    CONSTRAINT fk_rev_reviewer FOREIGN KEY (reviewer_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_rev_seller FOREIGN KEY (seller_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT chk_rev_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    reporter_id     BIGINT UNSIGNED NOT NULL,
    target_type     ENUM('listing','user','review') NOT NULL,
    target_id       BIGINT UNSIGNED NOT NULL,
    reason          ENUM('spam','fraud','offensive','counterfeit',
                         'harassment','other') NOT NULL DEFAULT 'other',
    details         TEXT            NULL,
    status          ENUM('open','in_review','resolved','dismissed')
                                    NOT NULL DEFAULT 'open',
    resolved_by     BIGINT UNSIGNED NULL,
    resolution_note TEXT            NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resolved_at     DATETIME        NULL,
    PRIMARY KEY (id),
    KEY idx_rep_reporter (reporter_id),
    KEY idx_rep_target (target_type, target_id),
    KEY idx_rep_status (status),
    CONSTRAINT fk_rep_reporter FOREIGN KEY (reporter_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_rep_admin FOREIGN KEY (resolved_by)
        REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id         BIGINT UNSIGNED NOT NULL,
    notif_type      VARCHAR(64)     NOT NULL,
    title           VARCHAR(255)    NOT NULL,
    body            TEXT            NULL,
    link            VARCHAR(500)    NULL,
    read_at         DATETIME        NULL,
    created_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notif_user (user_id),
    KEY idx_notif_unread (user_id, read_at),
    CONSTRAINT fk_notif_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. SETTINGS
CREATE TABLE IF NOT EXISTS settings (
    setting_key     VARCHAR(128)    NOT NULL,
    setting_value   TEXT            NULL,
    updated_at      DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
                                    ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (setting_key)
) ENGINE=InnoDB;

-- 9. SEED DATA
INSERT INTO universities (name, short_name, email_domain, city) VALUES
    ('American International University-Bangladesh', 'AIUB',
     'aiub.edu', 'Dhaka'),
    ('University of Dhaka', 'DU', 'du.ac.bd', 'Dhaka'),
    ('Bangladesh University of Engineering and Technology',
     'BUET', 'buet.ac.bd', 'Dhaka');

INSERT INTO departments (university_id, name, code) VALUES
    (1, 'Computer Science & Engineering', 'CSE'),
    (1, 'Electrical & Electronic Engineering', 'EEE'),
    (1, 'Business Administration', 'BBA'),
    (2, 'Computer Science & Engineering', 'CSE'),
    (3, 'Computer Science & Engineering', 'CSE');

INSERT INTO categories (name, slug) VALUES
    ('Books',            'books'),
    ('Lab Equipment',    'lab-equipment'),
    ('Course Notes',     'course-notes'),
    ('Dorm Essentials',  'dorm-essentials'),
    ('Semester Bundles', 'semester-bundles'),
    ('Other',            'other');

INSERT INTO courses (university_id, course_code, title, department_id) VALUES
    (1, 'CSE 3101', 'Algorithms',                   1),
    (1, 'CSE 3103', 'Database Management Systems',  1),
    (1, 'EEE 2103', 'Electrical Circuits',          2),
    (1, 'BBA 2101', 'Principles of Management',     3);

INSERT INTO meetup_spots (university_id, name, description) VALUES
    (1, 'Main Gate',      'Main entrance of AIUB campus'),
    (1, 'Cafeteria',      'Ground floor cafeteria seating area'),
    (1, 'Library Lobby',  'In front of the central library'),
    (1, 'Study Hall',     'Room 401, Study Hall block');

INSERT INTO settings (setting_key, setting_value) VALUES
    ('site_name',            'CampusBazar'),
    ('default_university_id','1'),
    ('currency',             'BDT'),
    ('support_email',        'support@campusbazar.local');

INSERT INTO users (email, password_hash, full_name, role, status, is_verified)
VALUES ('admin@campusbazar.local',
        'REPLACE_WITH_BCRYPT_HASH',
        'Super Admin', 'admin', 'active', 1);

INSERT INTO admin_profiles (user_id, admin_level)
SELECT id, 'super' FROM users WHERE email = 'admin@campusbazar.local';

-- 10. STORED PROCEDURES
DELIMITER $$

CREATE PROCEDURE sp_register_student(
    IN  p_email         VARCHAR(255),
    IN  p_password_hash VARCHAR(255),
    IN  p_full_name     VARCHAR(255),
    IN  p_phone         VARCHAR(32),
    IN  p_university_id BIGINT UNSIGNED,
    IN  p_department_id BIGINT UNSIGNED,
    IN  p_student_id    VARCHAR(64),
    IN  p_batch         VARCHAR(32),
    OUT p_user_id       BIGINT UNSIGNED
)
BEGIN
    START TRANSACTION;
    INSERT INTO users (email, password_hash, full_name, phone, role)
    VALUES (p_email, p_password_hash, p_full_name, p_phone, 'student');
    SET p_user_id = LAST_INSERT_ID();
    INSERT INTO student_profiles
        (user_id, university_id, department_id, student_id, batch)
    VALUES (p_user_id, p_university_id, p_department_id, p_student_id, p_batch);
    INSERT INTO verifications (user_id, verification_type, submitted_value)
    VALUES (p_user_id, 'student_id', p_student_id);
    COMMIT;
END$$

CREATE PROCEDURE sp_register_alumni(
    IN  p_email           VARCHAR(255),
    IN  p_password_hash   VARCHAR(255),
    IN  p_full_name       VARCHAR(255),
    IN  p_phone           VARCHAR(32),
    IN  p_university_id   BIGINT UNSIGNED,
    IN  p_department_id   BIGINT UNSIGNED,
    IN  p_student_id      VARCHAR(64),
    IN  p_graduation_year SMALLINT UNSIGNED,
    IN  p_degree          VARCHAR(128),
    OUT p_user_id         BIGINT UNSIGNED
)
BEGIN
    START TRANSACTION;
    INSERT INTO users (email, password_hash, full_name, phone, role)
    VALUES (p_email, p_password_hash, p_full_name, p_phone, 'alumni');
    SET p_user_id = LAST_INSERT_ID();
    INSERT INTO alumni_profiles
        (user_id, university_id, department_id, student_id,
         graduation_year, degree)
    VALUES (p_user_id, p_university_id, p_department_id, p_student_id,
            p_graduation_year, p_degree);
    INSERT INTO verifications (user_id, verification_type, submitted_value)
    VALUES (p_user_id, 'alumni_status', p_student_id);
    COMMIT;
END$$

CREATE PROCEDURE sp_register_teacher(
    IN  p_email         VARCHAR(255),
    IN  p_password_hash VARCHAR(255),
    IN  p_full_name     VARCHAR(255),
    IN  p_phone         VARCHAR(32),
    IN  p_university_id BIGINT UNSIGNED,
    IN  p_department_id BIGINT UNSIGNED,
    IN  p_faculty_id    VARCHAR(64),
    IN  p_designation   VARCHAR(128),
    OUT p_user_id       BIGINT UNSIGNED
)
BEGIN
    START TRANSACTION;
    INSERT INTO users (email, password_hash, full_name, phone, role)
    VALUES (p_email, p_password_hash, p_full_name, p_phone, 'teacher');
    SET p_user_id = LAST_INSERT_ID();
    INSERT INTO teacher_profiles
        (user_id, university_id, department_id, faculty_id, designation)
    VALUES (p_user_id, p_university_id, p_department_id, p_faculty_id, p_designation);
    INSERT INTO verifications (user_id, verification_type, submitted_value)
    VALUES (p_user_id, 'faculty_id', p_faculty_id);
    COMMIT;
END$$

CREATE PROCEDURE sp_recalc_order(IN p_order_id BIGINT UNSIGNED)
BEGIN
    DECLARE v_sub DECIMAL(12,2);
    SELECT COALESCE(SUM(line_total), 0) INTO v_sub
      FROM order_items WHERE order_id = p_order_id;
    UPDATE orders SET subtotal = v_sub, total = v_sub WHERE id = p_order_id;
END$$

CREATE PROCEDURE sp_approve_verification(
    IN p_verification_id BIGINT UNSIGNED,
    IN p_admin_id        BIGINT UNSIGNED,
    IN p_note            TEXT
)
BEGIN
    DECLARE v_user_id BIGINT UNSIGNED;
    UPDATE verifications
       SET status = 'approved', verified_by = p_admin_id,
           note = p_note, reviewed_at = NOW()
     WHERE id = p_verification_id AND status = 'pending';
    SELECT user_id INTO v_user_id
      FROM verifications WHERE id = p_verification_id;
    IF v_user_id IS NOT NULL THEN
        UPDATE users SET is_verified = 1 WHERE id = v_user_id;
    END IF;
END$$

DELIMITER ;

-- 11. TRIGGERS
DELIMITER $$

CREATE TRIGGER trg_order_items_ai
AFTER INSERT ON order_items FOR EACH ROW
BEGIN
    UPDATE orders
       SET subtotal = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = NEW.order_id),
           total    = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = NEW.order_id)
     WHERE id = NEW.order_id;
END$$

CREATE TRIGGER trg_order_items_au
AFTER UPDATE ON order_items FOR EACH ROW
BEGIN
    UPDATE orders
       SET subtotal = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = NEW.order_id),
           total    = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = NEW.order_id)
     WHERE id = NEW.order_id;
END$$

CREATE TRIGGER trg_order_items_ad
AFTER DELETE ON order_items FOR EACH ROW
BEGIN
    UPDATE orders
       SET subtotal = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = OLD.order_id),
           total    = (SELECT COALESCE(SUM(line_total),0)
                         FROM order_items WHERE order_id = OLD.order_id)
     WHERE id = OLD.order_id;
END$$

CREATE TRIGGER trg_listing_qty_au
AFTER UPDATE ON listings FOR EACH ROW
BEGIN
    IF NEW.quantity = 0 AND NEW.status = 'active' THEN
        UPDATE listings SET status = 'sold' WHERE id = NEW.id;
    END IF;
END$$

DELIMITER ;
