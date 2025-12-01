-- ============================================================
-- SISTEM INFORMASI PRODI MANAJEMEN INFORMATIKA
-- Installation & Complete Database Setup
-- Author: Hafiz Batubara
-- Email: hapisbatubara@gmail.com
-- Version: 1.0.0
-- Last Updated: 2024-12-01
-- ============================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS jwd_company CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jwd_company;

-- ============================================================
-- 1. USERS TABLE - Akun Admin/Editor
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Email: admin@polmed.ac.id
-- Password: password123 (hashed with password_hash)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
('Admin', 'admin@polmed.ac.id', '$2y$10$AAvMJ/.9dxrFWKSvHIDq.u2R.ixnS4bn/UEV4VxjKBK/AIDCCs36C', 'admin', NOW(), NOW());

-- ============================================================
-- 2. CATEGORIES TABLE - Kategori Artikel
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default categories
INSERT INTO `categories` (`name`, `slug`, `created_at`, `updated_at`) VALUES
('Umum', 'umum', NOW(), NOW()),
('Teknologi Web & Mobile', 'teknologi-web-mobile', NOW(), NOW()),
('Keamanan & Database', 'keamanan-database', NOW(), NOW()),
('Karir & Industri', 'karir-industri', NOW(), NOW()),
('Event & Seminar', 'event-seminar', NOW(), NOW()),
('Tutorial & Tips', 'tutorial-tips', NOW(), NOW());

-- ============================================================
-- 3. ARTICLES TABLE - Artikel & Blog
-- ============================================================
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT NOT NULL,
    image VARCHAR(255),
    category_id INT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_category_id (category_id),
    INDEX idx_user_id (user_id),
    INDEX idx_slug (slug),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. GALLERY TABLE - Galeri Foto
-- ============================================================
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    filename VARCHAR(255) NOT NULL UNIQUE,
    caption TEXT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_title (title),
    INDEX idx_uploaded_at (uploaded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. EVENTS TABLE - Event & Acara
-- ============================================================
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255),
    description LONGTEXT,
    image VARCHAR(255),
    event_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_event_date (event_date),
    INDEX idx_created_at (created_at),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. CLIENTS TABLE - Klien & Mitra
-- ============================================================
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    website VARCHAR(255),
    logo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. PROFILE TABLE - Profil Prodi
-- ============================================================
CREATE TABLE IF NOT EXISTS profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    about LONGTEXT,
    history LONGTEXT,
    vision LONGTEXT,
    mission LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default profile (empty, untuk diisi admin)
INSERT INTO `profile` (`id`, `about`, `history`, `vision`, `mission`) VALUES
(1, '', '', '', '');

-- ============================================================
-- 8. CONTACT TABLE - Informasi Kontak Prodi
-- ============================================================
CREATE TABLE IF NOT EXISTS contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    address VARCHAR(500),
    phone VARCHAR(20),
    email VARCHAR(100),
    map_embed LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default contact (empty, untuk diisi admin)
INSERT INTO `contact` (`id`, `address`, `phone`, `email`) VALUES
(1, '', '', '');

-- ============================================================
-- 9. CONTACTS_MESSAGES TABLE - Pesan dari Form Kontak
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message LONGTEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- VERIFICATION - Check all tables
-- ============================================================
SHOW TABLES;
SELECT COUNT(*) as total_users FROM users;
SELECT COUNT(*) as total_categories FROM categories;
SELECT * FROM users WHERE email = 'admin@polmed.ac.id';

-- ============================================================
-- SETUP COMPLETE
-- ============================================================
-- Admin Login Credentials:
-- Email: admin@polmed.ac.id
-- Password: password123
--
-- Selesai! Database sudah siap digunakan.
-- Lanjutkan ke step berikutnya di README.md
-- ============================================================
