-- MÈO ĐEN COFFEE - Add New Tables
-- Run this SQL if migration fails due to existing tables

-- Ensure migrations table exists
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
    `migration` varchar(255) NOT NULL,
    `batch` int(11) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mark existing migrations as ran (batch 1)
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_01_02_000001_create_categories_table', 1),
('2026_01_02_000002_create_menus_table', 1),
('2026_01_02_000003_create_banners_table', 1),
('2026_01_02_000004_create_news_table', 1),
('2026_01_02_000005_create_contacts_table', 1),
('2026_01_02_000006_create_settings_table', 1),
('2026_01_02_000007_add_role_to_users_table', 1);

-- Create reviews table
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) NOT NULL,
    `email` varchar(255) DEFAULT NULL,
    `content` text NOT NULL,
    `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
    `is_featured` tinyint(1) NOT NULL DEFAULT 0,
    `is_approved` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create newsletters table
CREATE TABLE IF NOT EXISTS `newsletters` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `email` varchar(255) NOT NULL,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `newsletters_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create activity_logs table
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `user_id` bigint(20) unsigned DEFAULT NULL,
    `action` varchar(50) NOT NULL,
    `model_type` varchar(255) DEFAULT NULL,
    `model_id` bigint(20) unsigned DEFAULT NULL,
    `description` text DEFAULT NULL,
    `old_values` json DEFAULT NULL,
    `new_values` json DEFAULT NULL,
    `ip_address` varchar(45) DEFAULT NULL,
    `user_agent` text DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `activity_logs_user_id_foreign` (`user_id`),
    KEY `activity_logs_model_type_model_id_index` (`model_type`, `model_id`),
    CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create media table
CREATE TABLE IF NOT EXISTS `media` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `filename` varchar(255) NOT NULL,
    `original_name` varchar(255) NOT NULL,
    `mime_type` varchar(100) DEFAULT NULL,
    `size` bigint(20) unsigned DEFAULT NULL,
    `path` varchar(500) NOT NULL,
    `disk` varchar(50) NOT NULL DEFAULT 'public',
    `alt_text` varchar(255) DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create opening_hours table
CREATE TABLE IF NOT EXISTS `opening_hours` (
    `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `day_of_week` tinyint(3) unsigned NOT NULL,
    `open_time` time DEFAULT NULL,
    `close_time` time DEFAULT NULL,
    `is_closed` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `opening_hours_day_of_week_unique` (`day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add soft deletes columns (if not exist)
ALTER TABLE `menus` ADD COLUMN IF NOT EXISTS `deleted_at` timestamp NULL DEFAULT NULL;
ALTER TABLE `categories` ADD COLUMN IF NOT EXISTS `deleted_at` timestamp NULL DEFAULT NULL;
ALTER TABLE `news` ADD COLUMN IF NOT EXISTS `deleted_at` timestamp NULL DEFAULT NULL;
ALTER TABLE `banners` ADD COLUMN IF NOT EXISTS `deleted_at` timestamp NULL DEFAULT NULL;

-- Add views column to menus (if not exist)
ALTER TABLE `menus` ADD COLUMN IF NOT EXISTS `views` int(10) unsigned NOT NULL DEFAULT 0;

-- Mark new migrations as ran (batch 2)
INSERT IGNORE INTO `migrations` (`migration`, `batch`) VALUES
('2026_01_04_000001_create_reviews_table', 2),
('2026_01_04_000002_create_newsletters_table', 2),
('2026_01_04_000003_create_activity_logs_table', 2),
('2026_01_04_000004_create_media_table', 2),
('2026_01_04_000005_create_opening_hours_table', 2),
('2026_01_04_000006_add_soft_deletes_to_tables', 2);

-- Insert default opening hours
INSERT INTO `opening_hours` (`day_of_week`, `open_time`, `close_time`, `is_closed`, `created_at`, `updated_at`) VALUES
(0, '08:00:00', '22:00:00', 0, NOW(), NOW()),
(1, '07:00:00', '22:00:00', 0, NOW(), NOW()),
(2, '07:00:00', '22:00:00', 0, NOW(), NOW()),
(3, '07:00:00', '22:00:00', 0, NOW(), NOW()),
(4, '07:00:00', '22:00:00', 0, NOW(), NOW()),
(5, '07:00:00', '23:00:00', 0, NOW(), NOW()),
(6, '08:00:00', '23:00:00', 0, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

-- Insert some sample reviews
INSERT INTO `reviews` (`name`, `email`, `content`, `rating`, `is_featured`, `is_approved`, `created_at`, `updated_at`) VALUES
('Nguyễn Văn An', 'an.nguyen@email.com', 'Cà phê ngon, không gian rất ấm cúng và yên tĩnh. Nhân viên phục vụ chu đáo. Sẽ quay lại!', 5, 1, 1, NOW(), NOW()),
('Trần Thị Bình', 'binh.tran@email.com', 'Thích không gian vintage ở đây, bánh ngọt cũng rất ngon. Giá hơi cao nhưng chất lượng xứng đáng.', 4, 1, 1, NOW(), NOW()),
('Lê Hoàng Nam', 'nam.le@email.com', 'Địa điểm check-in đẹp, đồ uống tươi ngon. Menu đa dạng, có nhiều món để thử.', 5, 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `updated_at` = NOW();

SELECT 'All tables created successfully!' AS Status;
