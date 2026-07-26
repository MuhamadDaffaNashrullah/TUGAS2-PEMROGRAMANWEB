-- =============================================
-- Database Schema for CV Multi-User Application
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS cv_multiuser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_multiuser;

-- =============================================
-- Table: users
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_data
-- =============================================
CREATE TABLE IF NOT EXISTS cv_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    photo VARCHAR(255) DEFAULT 'assets/default-avatar.svg',
    title VARCHAR(100) DEFAULT 'Mahasiswa Teknik Informatika',
    university VARCHAR(100) DEFAULT 'Universitas Bale Bandung',
    phone VARCHAR(20),
    email VARCHAR(100),
    instagram VARCHAR(100),
    github VARCHAR(100),
    profile_text TEXT,
    ipk DECIMAL(3,2) DEFAULT 0.00,
    semester INT DEFAULT 1,
    has_scholarship TINYINT(1) DEFAULT 0,
    scholarship_name VARCHAR(100) DEFAULT 'Beasiswa KIP Kuliah',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_cv (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_skills
-- =============================================
CREATE TABLE IF NOT EXISTS cv_skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    skill_percentage INT DEFAULT 0,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_achievements
-- =============================================
CREATE TABLE IF NOT EXISTS cv_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_text TEXT NOT NULL,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_education
-- =============================================
CREATE TABLE IF NOT EXISTS cv_education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    institution VARCHAR(200) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    period VARCHAR(50) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_organizations
-- =============================================
CREATE TABLE IF NOT EXISTS cv_organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    position VARCHAR(200) NOT NULL,
    organization VARCHAR(200) NOT NULL,
    period VARCHAR(50) NOT NULL,
    responsibilities TEXT,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_certifications
-- =============================================
CREATE TABLE IF NOT EXISTS cv_certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cert_name VARCHAR(200) NOT NULL,
    cert_source VARCHAR(100) NOT NULL,
    icon_class VARCHAR(50) DEFAULT 'fa-solid fa-certificate',
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: settings
-- =============================================
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Insert Default Settings
-- =============================================
INSERT INTO settings (setting_key, setting_value) VALUES 
('default_cv_username', 'user'),
('site_title', 'CV Multi-User Platform'),
('allow_registration', '1')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- =============================================
-- Insert Default Admin User
-- Password: admin123 (hashed with PASSWORD_DEFAULT)
-- =============================================
INSERT INTO users (username, email, password, full_name, is_admin) VALUES 
('admin', 'admin@cv.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 1)
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- =============================================
-- Insert Sample User: User
-- Password: password (hashed with PASSWORD_DEFAULT)
-- =============================================
INSERT INTO users (username, email, password, full_name, is_admin) VALUES 
('user', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Nama Lengkap', 0)
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- Get the user_id for user
SET @user_id = (SELECT id FROM users WHERE username = 'user');

-- =============================================
-- Insert CV Data for User
-- =============================================
INSERT INTO cv_data (user_id, photo, title, university, phone, email, instagram, github, profile_text, ipk, semester, has_scholarship, scholarship_name) VALUES 
(@user_id, 'assets/default-avatar.svg', 'Mahasiswa Teknik Informatika', 'Universitas Anda', '+62 812 3456 7890', 'user@example.com', '@username.ig', 'github.com/username', 
'Saya adalah mahasiswa Teknik Informatika yang tertarik dalam pengembangan web dan teknologi informasi. Memiliki pengalaman dalam organisasi kemahasiswaan serta beberapa sertifikasi bidang teknologi.',
3.50, 6, 0, '')
ON DUPLICATE KEY UPDATE profile_text = VALUES(profile_text);

-- =============================================
-- Insert Skills for User
-- =============================================
INSERT INTO cv_skills (user_id, skill_name, skill_percentage, display_order) VALUES 
(@user_id, 'HTML, CSS, JavaScript', 80, 1),
(@user_id, 'PHP & MySQL', 75, 2),
(@user_id, 'Communication & Teamwork', 85, 3)
ON DUPLICATE KEY UPDATE skill_name = VALUES(skill_name);

-- =============================================
-- Insert Achievements for User
-- =============================================
INSERT INTO cv_achievements (user_id, achievement_text, display_order) VALUES 
(@user_id, 'Juara Lomba Website Tingkat Kampus', 1),
(@user_id, 'Peserta Pelatihan Coding Nasional', 2)
ON DUPLICATE KEY UPDATE achievement_text = VALUES(achievement_text);

-- =============================================
-- Insert Organizations for User
-- =============================================
INSERT INTO cv_organizations (user_id, position, organization, period, responsibilities, display_order) VALUES 
(@user_id, 'Anggota Divisi Hubungan Masyarakat', 'Himpunan Mahasiswa Teknik Informatika', '2024 — Sekarang', 'Mengelola komunikasi internal organisasi|Membantu koordinasi kegiatan kemahasiswaan', 1)
ON DUPLICATE KEY UPDATE position = VALUES(position);

-- =============================================
-- Insert Certifications for User
-- =============================================
INSERT INTO cv_certifications (user_id, cert_name, cert_source, icon_class, display_order) VALUES 
(@user_id, 'Belajar Dasar Pemrograman Web', 'Dicoding', 'fa-brands fa-html5', 1),
(@user_id, 'Introduction to IT', 'Coursera', 'fa-solid fa-laptop-code', 2)
ON DUPLICATE KEY UPDATE cert_name = VALUES(cert_name);

-- =============================================
-- Done!
-- =============================================
