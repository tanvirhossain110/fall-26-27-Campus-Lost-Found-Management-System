CREATE DATABASE IF NOT EXISTS campus_lost_found CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_lost_found;

-- This setup is non-destructive: existing project tables and records are kept.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role VARCHAR(20) NOT NULL,
    full_name VARCHAR(120) NOT NULL DEFAULT '',
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(25) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add profile columns to an older installation, only when they do not exist.
SET @has_full_name = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'full_name');
SET @sql_full_name = IF(@has_full_name = 0, 'ALTER TABLE users ADD COLUMN full_name VARCHAR(120) NOT NULL DEFAULT '''' AFTER role', 'SELECT 1');
PREPARE profile_stmt FROM @sql_full_name;
EXECUTE profile_stmt;
DEALLOCATE PREPARE profile_stmt;

SET @has_phone = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'phone');
SET @sql_phone = IF(@has_phone = 0, 'ALTER TABLE users ADD COLUMN phone VARCHAR(25) NOT NULL DEFAULT '''' AFTER email', 'SELECT 1');
PREPARE profile_stmt FROM @sql_phone;
EXECUTE profile_stmt;
DEALLOCATE PREPARE profile_stmt;

INSERT IGNORE INTO users (role, full_name, email, phone, password)
VALUES ('Admin', 'System Administrator', 'admin@campus.edu', '01700000000', '$2y$12$3epyqnImGkDzFYWiXflLB.0e9skkwk7j9.GEQMZaio45f5qPct1uq');
UPDATE users SET full_name = 'System Administrator' WHERE email = 'admin@campus.edu' AND (full_name IS NULL OR full_name = '');

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT IGNORE INTO categories (name) VALUES ('Electronics'),('Documents'),('Bags'),('Books'),('Keys'),('Clothing'),('Other');
INSERT IGNORE INTO locations (name) VALUES ('Library'),('Cafeteria'),('Classroom'),('Computer Lab'),('Admin Building'),('Auditorium');

CREATE TABLE IF NOT EXISTS lost_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    location VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    details TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS found_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    location VARCHAR(120) NOT NULL,
    event_date DATE NOT NULL,
    details TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'In Storage',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    found_id INT NOT NULL,
    proof TEXT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Pending',
    decision_reason TEXT NULL,
    verified_by INT NULL,
    decided_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (found_id) REFERENCES found_items(id),
    FOREIGN KEY (verified_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    found_id INT NOT NULL,
    shelf VARCHAR(100) NOT NULL,
    item_condition VARCHAR(100) NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (found_id) REFERENCES found_items(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    found_id INT NOT NULL,
    appointment_name VARCHAR(150) NOT NULL,
    claim_pass_code VARCHAR(30) NOT NULL UNIQUE,
    visit_date DATE NOT NULL,
    visit_time TIME NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (found_id) REFERENCES found_items(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS handovers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_id INT NOT NULL UNIQUE,
    appointment_id INT NOT NULL UNIQUE,
    receiver VARCHAR(150) NOT NULL,
    handover_date DATE NOT NULL,
    officer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (claim_id) REFERENCES claims(id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(id),
    FOREIGN KEY (officer_id) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_id INT NOT NULL,
    note TEXT NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (claim_id) REFERENCES claims(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS decisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_id INT NOT NULL,
    decision VARCHAR(20) NOT NULL,
    reason TEXT NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (claim_id) REFERENCES claims(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS disputes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_id INT NOT NULL,
    finding TEXT NOT NULL,
    status VARCHAR(30) NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (claim_id) REFERENCES claims(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS storage_allocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    found_id INT NOT NULL UNIQUE,
    storage_location VARCHAR(150) NOT NULL,
    shelf VARCHAR(100) NOT NULL,
    allocated_by INT NOT NULL,
    allocated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (found_id) REFERENCES found_items(id),
    FOREIGN KEY (allocated_by) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS verification_checks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_id INT NOT NULL UNIQUE,
    brand VARCHAR(150) NOT NULL,
    colour VARCHAR(100) NOT NULL,
    serial_number VARCHAR(150) NOT NULL,
    special_marks TEXT NOT NULL,
    verified_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (claim_id) REFERENCES claims(id),
    FOREIGN KEY (verified_by) REFERENCES users(id)
);
