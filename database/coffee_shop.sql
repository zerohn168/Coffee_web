-- =============================================
-- DATABASE: COFFEE SHOP - MÈO ĐEN
-- Author: Auto Generated
-- Date: 2026-01-02
-- =============================================

-- Tạo database
CREATE DATABASE IF NOT EXISTS coffee_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE coffee_shop;

-- =============================================
-- BẢNG USERS (Admin)
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG CATEGORIES (Danh mục đồ uống)
-- =============================================
CREATE TABLE IF NOT EXISTS categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG MENU (Đồ uống)
-- =============================================
CREATE TABLE IF NOT EXISTS menus (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id BIGINT UNSIGNED NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    is_active TINYINT(1) DEFAULT 1,
    is_featured TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG BANNERS
-- =============================================
CREATE TABLE IF NOT EXISTS banners (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255) NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG NEWS (Tin tức)
-- =============================================
CREATE TABLE IF NOT EXISTS news (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) NULL,
    is_active TINYINT(1) DEFAULT 1,
    views INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG CONTACTS (Liên hệ)
-- =============================================
CREATE TABLE IF NOT EXISTS contacts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    subject VARCHAR(255) NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    replied_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- BẢNG SETTINGS (Cài đặt website)
-- =============================================
CREATE TABLE IF NOT EXISTS settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(255) NOT NULL UNIQUE,
    value TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- DỮ LIỆU MẪU
-- =============================================

-- Admin mặc định (password: admin123)
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Admin', 'admin@meoden.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW(), NOW());

-- Danh mục đồ uống
INSERT INTO categories (name, slug, description, is_active, sort_order, created_at, updated_at) VALUES
('Cà Phê', 'ca-phe', 'Các loại cà phê đặc biệt', 1, 1, NOW(), NOW()),
('Trà', 'tra', 'Trà ngon từ các vùng miền', 1, 2, NOW(), NOW()),
('Sinh Tố', 'sinh-to', 'Sinh tố trái cây tươi mát', 1, 3, NOW(), NOW()),
('Nước Ép', 'nuoc-ep', 'Nước ép tươi nguyên chất', 1, 4, NOW(), NOW()),
('Bánh Ngọt', 'banh-ngot', 'Bánh ngọt thơm ngon', 1, 5, NOW(), NOW());

-- Menu đồ uống
INSERT INTO menus (category_id, name, slug, description, price, is_active, is_featured, sort_order, created_at, updated_at) VALUES
(1, 'Cà Phê Đen', 'ca-phe-den', 'Cà phê đen đậm đà, hương vị truyền thống Việt Nam', 25000, 1, 1, 1, NOW(), NOW()),
(1, 'Cà Phê Sữa', 'ca-phe-sua', 'Cà phê sữa đá thơm béo, ngọt ngào', 30000, 1, 1, 2, NOW(), NOW()),
(1, 'Cappuccino', 'cappuccino', 'Cappuccino chuẩn Ý với lớp foam mịn màng', 45000, 1, 1, 3, NOW(), NOW()),
(1, 'Latte', 'latte', 'Latte mềm mại với sữa tươi béo ngậy', 45000, 1, 0, 4, NOW(), NOW()),
(1, 'Americano', 'americano', 'Americano đậm đà cho người sành cà phê', 40000, 1, 0, 5, NOW(), NOW()),
(1, 'Espresso', 'espresso', 'Espresso nguyên chất, đậm đặc', 35000, 1, 0, 6, NOW(), NOW()),
(2, 'Trà Đào Cam Sả', 'tra-dao-cam-sa', 'Trà đào thơm mát với cam và sả tươi', 35000, 1, 1, 1, NOW(), NOW()),
(2, 'Trà Sen Vàng', 'tra-sen-vang', 'Trà sen thanh mát, hương thơm dịu nhẹ', 40000, 1, 1, 2, NOW(), NOW()),
(2, 'Trà Ô Long', 'tra-o-long', 'Trà Ô Long nguyên chất từ Đài Loan', 35000, 1, 0, 3, NOW(), NOW()),
(2, 'Hồng Trà', 'hong-tra', 'Hồng trà thơm ngon, hậu vị ngọt dịu', 30000, 1, 0, 4, NOW(), NOW()),
(3, 'Sinh Tố Bơ', 'sinh-to-bo', 'Sinh tố bơ béo ngậy, bổ dưỡng', 40000, 1, 1, 1, NOW(), NOW()),
(3, 'Sinh Tố Xoài', 'sinh-to-xoai', 'Sinh tố xoài tươi mát, ngọt tự nhiên', 35000, 1, 0, 2, NOW(), NOW()),
(3, 'Sinh Tố Dâu', 'sinh-to-dau', 'Sinh tố dâu tây tươi, vitamin dồi dào', 40000, 1, 0, 3, NOW(), NOW()),
(4, 'Nước Ép Cam', 'nuoc-ep-cam', 'Nước ép cam tươi 100%, giàu vitamin C', 35000, 1, 1, 1, NOW(), NOW()),
(4, 'Nước Ép Dưa Hấu', 'nuoc-ep-dua-hau', 'Nước ép dưa hấu mát lạnh, giải nhiệt', 30000, 1, 0, 2, NOW(), NOW()),
(5, 'Bánh Tiramisu', 'banh-tiramisu', 'Bánh Tiramisu mềm mịn, vị cà phê đặc trưng', 55000, 1, 1, 1, NOW(), NOW()),
(5, 'Bánh Croissant', 'banh-croissant', 'Bánh sừng bò giòn tan, thơm bơ', 35000, 1, 0, 2, NOW(), NOW());

-- Banner mẫu
INSERT INTO banners (title, description, image, is_active, sort_order, created_at, updated_at) VALUES
('Chào mừng đến Mèo Đen Coffee', 'Thưởng thức hương vị cà phê đích thực', 'banners/banner1.jpg', 1, 1, NOW(), NOW()),
('Khuyến mãi mùa hè', 'Giảm 20% tất cả đồ uống vào thứ 7', 'banners/banner2.jpg', 1, 2, NOW(), NOW()),
('Menu mới', 'Khám phá các món đồ uống mới của chúng tôi', 'banners/banner3.jpg', 1, 3, NOW(), NOW());

-- Tin tức mẫu
INSERT INTO news (title, slug, excerpt, content, is_active, views, published_at, created_at, updated_at) VALUES
('Khai trương chi nhánh mới tại Quận 1', 'khai-truong-chi-nhanh-moi-tai-quan-1', 
'Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1.', 
'<p>Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1, TP.HCM.</p><p>Địa chỉ: 123 Nguyễn Huệ, Quận 1</p><p>Chương trình khai trương:</p><ul><li>Giảm 50% tất cả đồ uống trong 3 ngày đầu</li><li>Tặng 1 ly cà phê miễn phí cho 100 khách hàng đầu tiên mỗi ngày</li></ul>', 
1, 150, NOW(), NOW(), NOW()),
('Chương trình khuyến mãi tháng 1/2026', 'chuong-trinh-khuyen-mai-thang-1-2026', 
'Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần.', 
'<p>Nhân dịp năm mới 2026, Mèo Đen Coffee triển khai chương trình khuyến mãi đặc biệt:</p><ul><li>Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần</li><li>Giảm 15% cho hóa đơn từ 200.000đ</li><li>Tích điểm đổi quà hấp dẫn</li></ul>', 
1, 89, NOW(), NOW(), NOW()),
('Bí quyết pha cà phê ngon tại nhà', 'bi-quyet-pha-ca-phe-ngon-tai-nha', 
'Chia sẻ những bí quyết để pha được ly cà phê ngon đúng chuẩn barista.', 
'<p>Để có một ly cà phê ngon, bạn cần chú ý các yếu tố sau:</p><h3>1. Chọn hạt cà phê chất lượng</h3><p>Hạt cà phê tươi, rang mới trong vòng 2 tuần sẽ cho hương vị tốt nhất.</p><h3>2. Tỷ lệ nước và cà phê</h3><p>Tỷ lệ vàng là 1:15 (1g cà phê : 15ml nước)</p><h3>3. Nhiệt độ nước</h3><p>Nhiệt độ lý tưởng là 90-96°C</p>', 
1, 234, NOW(), NOW(), NOW());

-- Cài đặt website
INSERT INTO settings (`key`, value, created_at, updated_at) VALUES
('site_name', 'Mèo Đen Coffee', NOW(), NOW()),
('site_slogan', 'Nơi hội tụ của những tâm hồn yêu cà phê', NOW(), NOW()),
('site_description', 'Quán cà phê Mèo Đen - Không gian ấm cúng, cà phê thơm ngon', NOW(), NOW()),
('site_email', 'contact@meoden.com', NOW(), NOW()),
('site_phone', '0909 123 456', NOW(), NOW()),
('site_address', '123 Đường ABC, Quận XYZ, TP.HCM', NOW(), NOW()),
('site_facebook', 'https://facebook.com/meodencoffee', NOW(), NOW()),
('site_instagram', 'https://instagram.com/meodencoffee', NOW(), NOW()),
('working_hours', 'Thứ 2 - Chủ nhật: 7:00 - 22:00', NOW(), NOW());

-- Index để tối ưu truy vấn
CREATE INDEX idx_menus_category ON menus(category_id);
CREATE INDEX idx_menus_active ON menus(is_active);
CREATE INDEX idx_news_active ON news(is_active);
CREATE INDEX idx_news_published ON news(published_at);
CREATE INDEX idx_banners_active ON banners(is_active);
CREATE INDEX idx_contacts_read ON contacts(is_read);
