-- ============================================================================
-- Hanna Hair & Nail - Database Schema & Seed Data (MySQL 8.4)
-- Dựa theo 2 model: models/Category.php & models/Service.php
-- Khớp cấu hình kết nối: config/database.php (dbname = hanna)
-- ============================================================================

USE `hanna`;

-- ----------------------------------------------------------------------------
-- 1. Bảng `categories` (models/Category.php)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `image` VARCHAR(500) NOT NULL DEFAULT '',
    `description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Bảng `services` (models/Service.php)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `price` INT UNSIGNED NOT NULL DEFAULT 0,
    `main_image` VARCHAR(500) NOT NULL DEFAULT '',
    `images` JSON NULL,
    `description` TEXT NULL,
    `content` LONGTEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_services_category_id` (`category_id`),
    CONSTRAINT `fk_services_category`
        FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Dữ liệu mẫu `categories`
-- ----------------------------------------------------------------------------
INSERT INTO `categories` (`id`, `name`, `image`, `description`) VALUES
(1, 'Cắt tạo kiểu & sấy phồng', '/public/assets/images/featured-1.png', 'Cắt tạo kiểu layer nữ và sấy phồng tự nhiên, tôn đường nét khuôn mặt.'),
(2, 'Sơn gel bền đẹp, lên màu', '/public/assets/images/featured-2.png', 'Chăm sóc móng và sơn gel lên màu chuẩn, bóng mượt, bền đẹp tự nhiên.'),
(3, 'Gội đầu dưỡng sinh thảo dược', '/public/assets/images/featured-3.png', 'Gội đầu thảo dược dưỡng sinh giúp làm sạch da đầu, thư giãn và phục hồi năng lượng.'),
(4, 'Thư giãn cổ vai gáy chuyên sâu', '/public/assets/images/featured-4.png', 'Massage bấm huyệt thư giãn cổ vai gáy chuyên sâu, giảm nhức mỏi hiệu quả.');

-- ----------------------------------------------------------------------------
-- 4. Dữ liệu mẫu `services`
-- ----------------------------------------------------------------------------
INSERT INTO `services` (`id`, `category_id`, `name`, `price`, `main_image`, `images`, `description`, `content`) VALUES
(
    1,
    1,
    'Tóc uốn lọn lớn dự tiệc',
    250000,
    '/public/assets/images/detail-main.png',
    JSON_ARRAY(
        '/public/assets/images/detail-thumb-1.png',
        '/public/assets/images/detail-thumb-2.png',
        '/public/assets/images/detail-thumb-3.png'
    ),
    'Dịch vụ uốn tóc lọn lớn dự tiệc mang đến vẻ đẹp sang trọng, quyến rũ và đầy nữ tính với những lọn tóc bồng bềnh, mềm mại tự nhiên.',
    'Tại Hanna Hair & Nail, mỗi mái tóc đều được kiểm tra tình trạng sợi tóc, tư vấn độ xoăn phù hợp gương mặt và phủ dưỡng bảo vệ nhiệt cao cấp trước khi tạo lọn.'
),
(
    2,
    1,
    'Uốn sóng lơi mềm mượt',
    450000,
    '/public/assets/images/hair-1.png',
    JSON_ARRAY(
        '/public/assets/images/hair-1.png',
        '/public/assets/images/detail-thumb-1.png'
    ),
    'Kiểu uốn sóng lơi Hàn Quốc nhẹ nhàng, tạo độ bồng bềnh tự nhiên và dễ chăm sóc mỗi ngày.',
    'Quy trình uốn kết hợp hấp dưỡng collagen giúp lọn sóng giữ nếp lâu mà vẫn mềm mượt, không khô xơ.'
),
(
    3,
    1,
    'Cắt layer & nhuộm bền màu',
    350000,
    '/public/assets/images/hair-2.png',
    JSON_ARRAY(
        '/public/assets/images/hair-2.png',
        '/public/assets/images/detail-thumb-2.png'
    ),
    'Cắt tỉa layer ôm mặt thời thượng kết hợp thuốc nhuộm cao cấp lên màu chuẩn và bóng khỏe.',
    'Tư vấn dáng tóc và tông màu phù hợp sắc da, kết hợp khóa màu dưỡng ẩm giúp tóc bền màu và rạng rỡ.'
),
(
    4,
    1,
    'Phục hồi keratin bóng mượt',
    300000,
    '/public/assets/images/hair-3.png',
    JSON_ARRAY(
        '/public/assets/images/hair-3.png',
        '/public/assets/images/detail-thumb-3.png'
    ),
    'Liệu trình bổ sung keratin chuyên sâu giúp tái tạo cấu trúc tóc hư tổn, giảm xơ rối và trả lại độ bóng mượt.',
    'Phù hợp cho mái tóc yếu do uốn, nhuộm, tẩy nhiều lần; giúp sợi tóc chắc khỏe và mềm mại ngay sau lần đầu.'
);
