-- =====================================================
-- BLOG PHP NATIVE - DATABASE STRUCTURE
-- =====================================================
-- Created: 2026-06-13
-- Engine: InnoDB, Charset: utf8mb4
-- =====================================================

CREATE DATABASE IF NOT EXISTS blogphpnative 
  CHARACTER SET utf8mb4 
  COLLATE utf8mb4_unicode_ci;

USE blogphpnative;

-- -----------------------------------------------------
-- Table: users (Admin)
-- -----------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: categories
-- -----------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: posts
-- -----------------------------------------------------
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    excerpt TEXT DEFAULT NULL,
    featured_image VARCHAR(255) DEFAULT NULL,
    category_id INT NOT NULL,
    user_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_status (status),
    INDEX idx_created (created_at),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Table: comments
-- -----------------------------------------------------
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    author_name VARCHAR(100) NOT NULL,
    author_email VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('pending', 'approved', 'spam') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_post_status (post_id, status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------
-- Initial Sample Data (Optional)
-- -----------------------------------------------------

-- Sample Admin User (password: admin123)
-- IMPORTANT: Change this password immediately after installation!
INSERT INTO users (username, password, email, full_name) VALUES 
('admin', '$2y$12$ZtO29PKHMIkOtik1V1Un/unslDoUXk96zwlS3NnbCbJ7LVUycL3Ra', 'admin@example.com', 'Administrator');

-- Sample Categories
INSERT INTO categories (name, slug, description) VALUES 
('Teknologi', 'teknologi', 'Artikel seputar teknologi, pemrograman, dan gadget'),
('Tutorial', 'tutorial', 'Panduan dan tutorial step-by-step'),
('Tips & Trik', 'tips-trik', 'Tips dan trik berguna sehari-hari'),
('Berita', 'berita', 'Berita terbaru dan update');

-- Sample Posts (published)
INSERT INTO posts (title, slug, content, excerpt, category_id, user_id, status, created_at) VALUES 
('Selamat Datang di Blog Sederhana', 'selamat-datang-di-blog-sederhana', 
'<p>Ini adalah postingan pertama di blog PHP Native ini. Blog ini dibuat menggunakan teknologi sederhana namun lengkap dengan fitur modern seperti Quill.js editor, Tailwind CSS, dan manajemen konten yang lengkap.</p><p>Anda bisa mengelola postingan, kategori, dan komentar melalui panel admin.</p>', 
'Selamat datang di blog PHP Native sederhana tapi lengkap.', 1, 1, 'published', NOW() - INTERVAL 5 DAY),

('Cara Membuat Blog dengan PHP Native', 'cara-membuat-blog-dengan-php-native', 
'<p>PHP Native adalah cara paling murni untuk belajar web development. Tidak ada framework yang menyembunyikan logika di baliknya.</p><h2>Keuntungan PHP Native</h2><ul><li>Lebih ringan dan cepat</li><li>Penuh kontrol</li><li>Cocok untuk belajar</li></ul><p>Di tutorial ini kita akan membahas langkah demi langkah membuat blog lengkap.</p>', 
'Panduan lengkap membuat blog dengan PHP murni tanpa framework.', 2, 1, 'published', NOW() - INTERVAL 3 DAY),

('Mengapa Tailwind CSS Sangat Populer', 'mengapa-tailwind-css-sangat-populer', 
'<p>Tailwind CSS telah menjadi pilihan utama developer modern karena pendekatan utility-first-nya.</p><p>Berbeda dengan framework CSS tradisional, Tailwind memberikan fleksibilitas tinggi tanpa harus menulis banyak CSS custom.</p>', 
'Kenapa Tailwind CSS mendominasi dunia frontend saat ini.', 1, 1, 'published', NOW() - INTERVAL 1 DAY),

('Tips Keamanan Web dengan PHP', 'tips-keamanan-web-dengan-php', 
'<p>Keamanan adalah hal krusial dalam pengembangan web. Berikut beberapa praktik terbaik:</p><ol><li>Gunakan prepared statement (PDO)</li><li>Hash password dengan password_hash()</li><li>Validasi dan sanitize input</li><li>Gunakan CSRF token</li></ol>', 
'Praktik terbaik mengamankan aplikasi PHP Anda.', 3, 1, 'published', NOW());

-- Sample Comments (mix of approved and pending)
INSERT INTO comments (post_id, author_name, author_email, content, status) VALUES 
(1, 'Budi Santoso', 'budi@example.com', 'Bagus sekali blognya! Sangat membantu untuk belajar.', 'approved'),
(1, 'Siti Aminah', 'siti@example.com', 'Kapan update artikel berikutnya?', 'approved'),
(2, 'Ahmad Wijaya', 'ahmad@example.com', 'Terima kasih tutorialnya. Sangat jelas!', 'approved'),
(3, 'Dewi Lestari', 'dewi@example.com', 'Tailwind emang keren banget!', 'pending'),
(4, 'Rizki Pratama', 'rizki@example.com', 'Tipsnya sangat berguna, terutama prepared statement.', 'approved'),
(1, 'Spam User', 'spam@bad.com', 'Buy cheap viagra now!!! CLICK HERE', 'spam');

-- =====================================================
-- END OF DATABASE.SQL
-- =====================================================
