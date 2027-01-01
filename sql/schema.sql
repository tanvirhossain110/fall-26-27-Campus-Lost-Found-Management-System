-- 
--  Campus Lost & Found  —  Full Schema + Seed Data
--  Engine: InnoDB  |  Charset: utf8mb4
--  WARNING: Drops the database `campus_lost_found` if it exists.
-- 

DROP DATABASE IF EXISTS `campus_lost_found`;
CREATE DATABASE `campus_lost_found`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `campus_lost_found`;

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION';

-- 
-- 1. USERS
--    Holds Admin, Officer, Student, Faculty. Type-specific
--    columns are nullable (only filled for the matching role).
-- 
CREATE TABLE `users` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_code`         VARCHAR(10)  NOT NULL,              -- e.g. U-001
    `name`              VARCHAR(100) NOT NULL,
    `username`          VARCHAR(50)  NOT NULL,
    `password`          VARCHAR(255) NOT NULL,             -- store hashes later
    `email`             VARCHAR(150) NOT NULL,
    `phone`             VARCHAR(11)  NOT NULL,
    `gender`            ENUM('Male','Female','Other') DEFAULT NULL,
    `dob`               DATE         DEFAULT NULL,
    `role`              ENUM('Admin','Officer','Student','Faculty') NOT NULL,
    `status`            ENUM('Active','Pending','Blocked') NOT NULL DEFAULT 'Active',
    -- Student-only
    `student_id`        VARCHAR(10)  DEFAULT NULL,          -- 23-51234-1
    `department`        VARCHAR(50)  DEFAULT NULL,
    `semester`          VARCHAR(10)  DEFAULT NULL,
    `usual_items`       VARCHAR(255) DEFAULT NULL,          -- comma list (demo)
    -- Faculty-only
    `employee_id`       VARCHAR(10)  DEFAULT NULL,          -- EMP-1001
    `designation`       VARCHAR(50)  DEFAULT NULL,
    `experience`        TINYINT UNSIGNED DEFAULT NULL,
    `preferred_contact` ENUM('Email','Phone') DEFAULT NULL,
    -- Officer-only
    `staff_id`          VARCHAR(10)  DEFAULT NULL,          -- STF-1001
    `office_location`   VARCHAR(100) DEFAULT NULL,
    `shift`             ENUM('Morning','Evening','Night') DEFAULT NULL,
    `address`           VARCHAR(200) DEFAULT NULL,
    `created_at`        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_user_code`  (`user_code`),
    UNIQUE KEY `uq_users_username`   (`username`),
    UNIQUE KEY `uq_users_email`      (`email`),
    UNIQUE KEY `uq_users_student_id` (`student_id`),
    UNIQUE KEY `uq_users_employee_id`(`employee_id`),
    UNIQUE KEY `uq_users_staff_id`   (`staff_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 2. CATEGORIES  (admin-managed)
-- 
CREATE TABLE `categories` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_code` VARCHAR(10) NOT NULL,                   -- C001
    `name`        VARCHAR(80)  NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_code` (`category_code`),
    UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 3. ROLES  (admin-managed, informational)
-- 
CREATE TABLE `roles` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_code`   VARCHAR(10) NOT NULL,                     -- R001
    `name`        VARCHAR(80) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_code` (`role_code`),
    UNIQUE KEY `uq_roles_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 4. LOCATIONS  (admin-managed)
-- 
CREATE TABLE `locations` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `location_code` VARCHAR(10) NOT NULL,                   -- L001
    `name`        VARCHAR(80) NOT NULL,
    `building`    VARCHAR(80) DEFAULT NULL,
    `floor`       VARCHAR(40) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_locations_code` (`location_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 5. LOST ITEMS
-- 
CREATE TABLE `lost_items` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `item_code`     VARCHAR(10) NOT NULL,                   -- L-001
    `reporter_id`   INT UNSIGNED NOT NULL,                  -- FK users.id
    `item_name`     VARCHAR(100) NOT NULL,
    `category_id`   INT UNSIGNED DEFAULT NULL,              -- FK categories.id
    `category_name` VARCHAR(80)  DEFAULT NULL,              -- denormalised label
    `location`      VARCHAR(150) NOT NULL,
    `date_lost`     DATE NOT NULL,
    `description`   VARCHAR(255) NOT NULL,
    `status`        ENUM('Open','Matched','Claimed') NOT NULL DEFAULT 'Open',
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_lost_code` (`item_code`),
    KEY `idx_lost_reporter` (`reporter_id`),
    KEY `idx_lost_status`   (`status`),
    CONSTRAINT `fk_lost_reporter` FOREIGN KEY (`reporter_id`)
        REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_lost_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 6. FOUND ITEMS
-- 
CREATE TABLE `found_items` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `item_code`        VARCHAR(10) NOT NULL,                -- F-001
    `finder_id`        INT UNSIGNED NOT NULL,               -- FK users.id
    `item_name`        VARCHAR(100) NOT NULL,
    `category_id`      INT UNSIGNED DEFAULT NULL,
    `category_name`    VARCHAR(80)  DEFAULT NULL,
    `location`         VARCHAR(150) NOT NULL,
    `date_found`       DATE NOT NULL,
    `description`      VARCHAR(255) NOT NULL,
    `handed_to_officer` TINYINT(1) NOT NULL DEFAULT 0,      -- 0/1 boolean
    `status`           ENUM('Available','Claim Pending','Claimed','Handed Over')
                        NOT NULL DEFAULT 'Available',
    `created_at`       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_found_code` (`item_code`),
    KEY `idx_found_finder` (`finder_id`),
    KEY `idx_found_status` (`status`),
    CONSTRAINT `fk_found_finder` FOREIGN KEY (`finder_id`)
        REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_found_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 7. CLAIM REQUESTS
-- 
CREATE TABLE `claim_requests` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `claim_code`    VARCHAR(10) NOT NULL,                   -- C-001
    `claimant_id`   INT UNSIGNED NOT NULL,                  -- FK users.id
    `found_item_id` INT UNSIGNED NOT NULL,                  -- FK found_items.id
    `proof`         VARCHAR(300) NOT NULL,
    `contact`       VARCHAR(11)  NOT NULL,
    `collect_where` VARCHAR(100) NOT NULL,
    `status`        ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    `claim_date`    DATE NOT NULL,
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_claim_code` (`claim_code`),
    KEY `idx_claim_claimant` (`claimant_id`),
    KEY `idx_claim_found`    (`found_item_id`),
    CONSTRAINT `fk_claim_claimant` FOREIGN KEY (`claimant_id`)
        REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_claim_found` FOREIGN KEY (`found_item_id`)
        REFERENCES `found_items`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 8. APPOINTMENTS  (officer module)
-- 
CREATE TABLE `appointments` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_code` VARCHAR(10) NOT NULL,                -- A001
    `student_name`   VARCHAR(100) NOT NULL,
    `student_id`     VARCHAR(10)  NOT NULL,                 -- 24-10001-1
    `item_name`      VARCHAR(100) NOT NULL,
    `appointment_date` DATE NOT NULL,
    `appointment_time` TIME NOT NULL,
    `status`         ENUM('Scheduled','Completed','Cancelled') NOT NULL DEFAULT 'Scheduled',
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_appt_code` (`appointment_code`),
    KEY `idx_appt_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 9. HANDOVERS  (officer module)
-- 
CREATE TABLE `handovers` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `handover_code`  VARCHAR(10) NOT NULL,                  -- H001
    `found_item_id`  INT UNSIGNED DEFAULT NULL,             -- FK found_items.id
    `found_item_code` VARCHAR(10) NOT NULL,                 -- F003 (denormalised)
    `item_name`      VARCHAR(100) NOT NULL,
    `receiver_name`  VARCHAR(100) NOT NULL,
    `receiver_id`    VARCHAR(10)  NOT NULL,                 -- student/employee id
    `handover_date`  DATE NOT NULL,
    `handover_time`  TIME NOT NULL,
    `verification`   ENUM('Verified','Not Verified') NOT NULL DEFAULT 'Verified',
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_handover_code` (`handover_code`),
    CONSTRAINT `fk_handover_found` FOREIGN KEY (`found_item_id`)
        REFERENCES `found_items`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
-- 10. ACTIVITY LOG  (optional, referenced by common.js nowString)
-- 
CREATE TABLE `activity_log` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED DEFAULT NULL,
    `action`     VARCHAR(100) NOT NULL,
    `details`    VARCHAR(255) DEFAULT NULL,
    `logged_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_log_user` (`user_id`),
    CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`)
        REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 
--  SEED DATA
-- 

--  Users (password values are plain text to match JS) 
INSERT INTO `users`
(`user_code`,`name`,`username`,`password`,`email`,`phone`,`gender`,`dob`,`role`,`status`,
 `student_id`,`department`,`semester`,`usual_items`,
 `employee_id`,`designation`,`experience`,`preferred_contact`,
 `staff_id`,`office_location`,`shift`,`address`)
VALUES
('U-001','Jamila','admin','admin1234','admin@campus.edu','01711000001',NULL,NULL,'Admin','Active',
 NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL),
('U-002','Tanvir Hossain','officer','officer123','tanvir@campus.edu','01711000002',NULL,NULL,'Officer','Active',
 NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL, 'STF-1001','Main Gate Office','Morning',NULL),
('U-003','Md. Muhtasim Sami','student','student123','24-56464-1@student.aiub.edu','01711000003',NULL,NULL,'Student','Active',
 '23-51234-1','CSE','9th',NULL, NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL),
('U-004','Wahidul Alam','faculty','faculty123','wahid.riyad@aiub.edu','01711000004',NULL,NULL,'Faculty','Active',
 NULL,NULL,NULL,NULL, 'EMP-1001','Lecturer',4,'Email', NULL,NULL,NULL,NULL),
('U-010','Emrul Hasan','jamal','jamal1234','jamal@campus.edu','01711000010',NULL,NULL,'Officer','Pending',
 NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL, 'STF-1003','Library Front Desk','Morning',NULL),
('U-101','Rahim Ahmed','rahim','rahim1234','rahim@gmail.com','01711000101',NULL,NULL,'Student','Active',
 '24-10001-1','CSE','1st',NULL, NULL,NULL,NULL,NULL, NULL,NULL,NULL,NULL),
('U-102','Karim Hasan','karim','karim1234','karim@gmail.com','01711000102',NULL,NULL,'Faculty','Active',
 NULL,NULL,NULL,NULL, 'EMP-1002','Assistant Professor',6,'Email', NULL,NULL,NULL,NULL);

--  Categories 
INSERT INTO `categories` (`category_code`,`name`,`description`) VALUES
('C001','Electronics','Mobile, Laptop, Charger'),
('C002','Documents','ID Card, Certificates, Books'),
('C003','Personal Items','Wallet, Bag, Keys'),
('C004','Bags','Backpacks, Handbags, Laptop bags');

--  Roles 
INSERT INTO `roles` (`role_code`,`name`,`description`) VALUES
('R001','Student / Faculty','Report and search items'),
('R002','Lost & Found Officer','Manage found items'),
('R003','Claim Verification Officer','Verify ownership claims'),
('R004','Admin','Manage complete system');

--  Locations 
INSERT INTO `locations` (`location_code`,`name`,`building`,`floor`) VALUES
('L001','Library','Building A','2nd Floor'),
('L002','Cafeteria','Building B','Ground Floor'),
('L003','Computer Lab','Building C','3rd Floor');

--  Lost items 
-- reporter_id resolves via sub-query on user_code so it stays correct
INSERT INTO `lost_items`
(`item_code`,`reporter_id`,`item_name`,`category_id`,`category_name`,`location`,`date_lost`,`description`,`status`)
VALUES
('L-001',
 (SELECT id FROM users WHERE user_code='U-003'),
 'Black backpack',
 (SELECT id FROM categories WHERE category_code='C004'),
 'Bags','Library 5th floor','2026-11-01',
 'Black Nike backpack with a laptop inside.','Open');

--  Found items 
INSERT INTO `found_items`
(`item_code`,`finder_id`,`item_name`,`category_id`,`category_name`,`location`,`date_found`,
 `description`,`handed_to_officer`,`status`)
VALUES
('F-001',
 (SELECT id FROM users WHERE user_code='U-004'),
 'Black bag',
 (SELECT id FROM categories WHERE category_code='C004'),
 'Bags','Cafeteria Annex 1','2026-11-02',
 'Black bag with a laptop charger inside.',1,'Available');

--  Claim request 
INSERT INTO `claim_requests`
(`claim_code`,`claimant_id`,`found_item_id`,`proof`,`contact`,`collect_where`,`status`,`claim_date`)
VALUES
('C-001',
 (SELECT id FROM users WHERE user_code='U-004'),
 (SELECT id FROM found_items WHERE item_code='F-001'),
 'It has my initials KH on the inner pocket.','01711000004',
 'Lost & Found Office','Pending','2026-11-03');

--  Appointments (officer module seed) 
INSERT INTO `appointments`
(`appointment_code`,`student_name`,`student_id`,`item_name`,`appointment_date`,`appointment_time`,`status`)
VALUES
('A001','Rahim Ahmed','24-10001-1','Mobile Phone','2026-11-15','10:00:00','Scheduled'),
('A002','Karim Hasan','24-10002-1','Student ID Card','2026-11-16','11:30:00','Scheduled');

--  Handover (officer module seed) 
INSERT INTO `handovers`
(`handover_code`,`found_item_id`,`found_item_code`,`item_name`,`receiver_name`,`receiver_id`,
 `handover_date`,`handover_time`,`verification`)
VALUES
('H001', NULL, 'F003','Backpack','Tanvir Hossain','24-10003-1',
 '2026-10-25','12:00:00','Verified');

--  Activity log sample 
INSERT INTO `activity_log` (`user_id`,`action`,`details`) VALUES
((SELECT id FROM users WHERE user_code='U-001'),'DB_INIT','Database seeded');

SET FOREIGN_KEY_CHECKS = 1;

-- 
--  
-- 
