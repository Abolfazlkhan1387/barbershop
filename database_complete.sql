-- Complete database schema with multilingual support
DROP DATABASE IF EXISTS `zibaara_beauty`;
CREATE DATABASE `zibaara_beauty` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `zibaara_beauty`;

-- Categories table with multilingual support
CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(64) NOT NULL UNIQUE,
  `title_fa` VARCHAR(128) NOT NULL,
  `title_en` VARCHAR(128) NOT NULL,
  `image_url` VARCHAR(512) DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products table with multilingual support
CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_slug` VARCHAR(64) NOT NULL,
  `title_fa` VARCHAR(160) NOT NULL,
  `title_en` VARCHAR(160) NOT NULL,
  `price` INT NOT NULL,
  `description_fa` TEXT DEFAULT NULL,
  `description_en` TEXT DEFAULT NULL,
  `image_url` VARCHAR(512) DEFAULT NULL,
  `stock_quantity` INT DEFAULT 0,
  `is_active` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (`category_slug`),
  INDEX (`is_active`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_slug`) REFERENCES `categories`(`slug`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Users table for admin panel
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(64) NOT NULL UNIQUE,
  `email` VARCHAR(128) DEFAULT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'editor', 'viewer') DEFAULT 'viewer',
  `is_active` BOOLEAN DEFAULT TRUE,
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (`username`),
  INDEX (`role`),
  INDEX (`is_active`)
) ENGINE=InnoDB;

-- Insert categories with multilingual data
INSERT INTO `categories` (`slug`,`title_fa`,`title_en`,`image_url`,`sort_order`) VALUES
('face','آرایش صورت','Face Makeup','face.jpg',1),
('eyes','آرایش چشم','Eye Makeup','eyes.jpg',2),
('lips','لب و رژ','Lips','rozhelab.jpg',3),
('skin','مراقبت پوست','Skincare','skin.jpg',4),
('hair','مراقبت مو','Haircare','hair.jpg',5),
('tools','ابزار براش','Tools & Brushes','berash.jpg',6);

-- Insert products with multilingual data
INSERT INTO `products` (`category_slug`,`title_fa`,`title_en`,`price`,`description_fa`,`description_en`) VALUES
('lips','رژ لب مایع مات','Matte liquid lipstick',289000,'رژ لب مایع با فرمول مات و ماندگاری بالا','Matte liquid lipstick with long-lasting formula'),
('eyes','ریمل حجم‌دهنده','Volumizing mascara',349000,'ریمل حجم‌دهنده برای مژه‌های پرپشت','Volumizing mascara for fuller lashes'),
('face','کرم پودر سبک','Lightweight foundation',519000,'کرم پودر سبک با پوشش طبیعی','Lightweight foundation with natural coverage'),
('skin','سرم ویتامین C','Vitamin C serum',689000,'سرم ویتامین C برای روشن‌سازی پوست','Vitamin C serum for skin brightening'),
('hair','شامپو ترمیمی','Repair shampoo',189000,'شامپو ترمیمی برای موهای آسیب‌دیده','Repair shampoo for damaged hair'),
('tools','براش کابوکی','Kabuki brush',89000,'براش کابوکی برای پودر و برنزر','Kabuki brush for powder and bronzer');

-- Create default admin user (password: admin123)
INSERT INTO `users` (`username`,`email`,`password_hash`,`role`,`is_active`) VALUES
('admin','admin@zibaara.com','$2y$10$kU6w9b8Gk3V2m6vJ3oR2wO3aF0p7xH1t3D2Xx0m3r6m2p5lYt0l3u','admin',TRUE);

-- Show results
SELECT 'Database created successfully!' as status;
SELECT 'Categories:' as table_name, slug, title_fa, title_en FROM categories;
SELECT 'Products:' as table_name, id, title_fa, title_en, price FROM products;
SELECT 'Users:' as table_name, username, role FROM users;
