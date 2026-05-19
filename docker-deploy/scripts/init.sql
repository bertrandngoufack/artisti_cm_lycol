-- ========================================
-- LyCol Database Initialization Script
-- ========================================
-- This script is executed when the MariaDB container starts for the first time

-- ========================================
-- Create database if not exists
-- ========================================
CREATE DATABASE IF NOT EXISTS lycol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE lycol_db;

-- ========================================
-- Grant privileges to lycol_user
-- ========================================
GRANT ALL PRIVILEGES ON lycol_db.* TO 'lycol_user'@'%' IDENTIFIED BY 'Bateau123';
GRANT ALL PRIVILEGES ON lycol_db.* TO 'lycol_user'@'localhost' IDENTIFIED BY 'Bateau123';

-- ========================================
-- Create basic tables (if they don't exist)
-- ========================================

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    role_id INT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role_id (role_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Roles table
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Permissions table
CREATE TABLE IF NOT EXISTS permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Role permissions junction table
CREATE TABLE IF NOT EXISTS role_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    UNIQUE KEY unique_role_permission (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Academic Years table
CREATE TABLE IF NOT EXISTS academic_years (
    id INT AUTO_INCREMENT PRIMARY KEY,
    year_code VARCHAR(9) UNIQUE NOT NULL COMMENT 'e.g., 2025-2026',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_active TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_year_code (year_code),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================
-- Insert default roles
-- ========================================
INSERT IGNORE INTO roles (name, description) VALUES
('admin', 'Administrator with full system access'),
('director', 'School Director'),
('teacher', 'Teacher'),
('parent', 'Parent/Guardian'),
('student', 'Student'),
('accountant', 'Financial Accountant'),
('librarian', 'Librarian');

-- ========================================
-- Flush privileges
-- ========================================
FLUSH PRIVILEGES;

-- ========================================
-- Database initialization complete
-- ========================================
-- Tables are ready for CodeIgniter migration system
