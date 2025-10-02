-- Complete database schema for ZibaAra Beauty website
-- Drop existing database and recreate with proper structure

DROP DATABASE IF EXISTS zibaara_beauty;
CREATE DATABASE zibaara_beauty CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zibaara_beauty;

-- Users table for admin management
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table with multilingual support
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_fa VARCHAR(128) NOT NULL,
    title_en VARCHAR(128) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    image VARCHAR(255) NOT NULL,
    description_fa TEXT,
    description_en TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table with multilingual support
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    title_fa VARCHAR(200) NOT NULL,
    title_en VARCHAR(200) NOT NULL,
    slug VARCHAR(150) UNIQUE NOT NULL,
    description_fa TEXT,
    description_en TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    stock_quantity INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@zibaara.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample categories
INSERT INTO categories (title_fa, title_en, slug, image, description_fa, description_en, sort_order) VALUES
('آرایش صورت', 'Face Makeup', 'face', 'face.jpg', 'محصولات آرایش صورت', 'Face makeup products', 1),
('آرایش چشم', 'Eye Makeup', 'eyes', 'eyes.jpg', 'محصولات آرایش چشم', 'Eye makeup products', 2),
('رژ لب', 'Lips', 'lips', 'rozhelab.jpg', 'رژ لب و محصولات لب', 'Lipstick and lip products', 3),
('مراقبت پوست', 'Skincare', 'skin', 'skin.jpg', 'محصولات مراقبت از پوست', 'Skincare products', 4),
('مراقبت مو', 'Haircare', 'hair', 'hair.jpg', 'محصولات مراقبت از مو', 'Haircare products', 5),
('ابزار و قلمو', 'Tools & Brushes', 'tools', 'tools.jpg', 'ابزار آرایش و قلمو', 'Makeup tools and brushes', 6);

-- Insert sample products
INSERT INTO products (category_id, title_fa, title_en, slug, description_fa, description_en, price, image, stock_quantity, sort_order) VALUES
-- Face products
(1, 'کرم پودر سبک', 'Lightweight foundation', 'lightweight-foundation', 'کرم پودر سبک با پوشش طبیعی', 'Lightweight foundation with natural coverage', 450000, 'face1.jpg', 50, 1),
(1, 'پودر فشرده ابریشمی', 'Silky compact powder', 'silky-compact-powder', 'پودر فشرده با بافت ابریشمی', 'Silky compact powder with smooth texture', 320000, 'face2.jpg', 30, 2),
(1, 'کانسیلر مرطوب‌کننده', 'Hydrating concealer', 'hydrating-concealer', 'کانسیلر مرطوب‌کننده برای پوشش عیوب', 'Hydrating concealer for flaw coverage', 280000, 'face3.jpg', 25, 3),

-- Eye products
(2, 'ریمل حجم‌دهنده', 'Volumizing mascara', 'volumizing-mascara', 'ریمل حجم‌دهنده برای مژه‌های پرپشت', 'Volumizing mascara for fuller lashes', 380000, 'eye1.jpg', 40, 1),
(2, 'مداد خط چشم', 'Eyeliner pen', 'eyeliner-pen', 'مداد خط چشم با نوک نرم', 'Eyeliner pen with soft tip', 250000, 'eye2.jpg', 35, 2),
(2, 'پالت سایه چشم', 'Eyeshadow palette', 'eyeshadow-palette', 'پالت سایه چشم با رنگ‌های متنوع', 'Eyeshadow palette with various colors', 650000, 'eye3.jpg', 20, 3),

-- Lip products
(3, 'رژ لب مایع مات', 'Matte liquid lipstick', 'matte-liquid-lipstick', 'رژ لب مایع با بافت مات', 'Matte liquid lipstick with smooth texture', 420000, 'lip1.jpg', 45, 1),
(3, 'برق لب کرمی', 'Creamy lip gloss', 'creamy-lip-gloss', 'برق لب کرمی با درخشش طبیعی', 'Creamy lip gloss with natural shine', 290000, 'lip2.jpg', 30, 2),
(3, 'مداد لب ماندگار', 'Long-wear lip liner', 'long-wear-lip-liner', 'مداد لب با ماندگاری بالا', 'Long-wear lip liner with high durability', 180000, 'lip3.jpg', 25, 3),

-- Skincare products
(4, 'سرم ویتامین سی', 'Vitamin C serum', 'vitamin-c-serum', 'سرم ویتامین سی برای روشن‌سازی پوست', 'Vitamin C serum for skin brightening', 550000, 'skin1.jpg', 20, 1),
(4, 'کرم مرطوب‌کننده روز', 'Moisturizing day cream', 'moisturizing-day-cream', 'کرم مرطوب‌کننده برای استفاده روزانه', 'Moisturizing day cream for daily use', 480000, 'skin2.jpg', 35, 2),
(4, 'شوینده ملایم صورت', 'Gentle face cleanser', 'gentle-face-cleanser', 'شوینده ملایم برای پوست‌های حساس', 'Gentle face cleanser for sensitive skin', 320000, 'skin3.jpg', 40, 3),

-- Haircare products
(5, 'شامپو ترمیم‌کننده', 'Repair shampoo', 'repair-shampoo', 'شامپو ترمیم‌کننده برای موهای آسیب‌دیده', 'Repair shampoo for damaged hair', 380000, 'hair1.jpg', 30, 1),
(5, 'ماسک مغذی مو', 'Nourishing hair mask', 'nourishing-hair-mask', 'ماسک مغذی برای تقویت موها', 'Nourishing hair mask for hair strengthening', 450000, 'hair2.jpg', 25, 2),
(5, 'سرم ضد وز', 'Anti-frizz serum', 'anti-frizz-serum', 'سرم ضد وز برای موهای صاف', 'Anti-frizz serum for smooth hair', 350000, 'hair3.jpg', 20, 3),

-- Tools products
(6, 'قلمو کابوکی', 'Kabuki brush', 'kabuki-brush', 'قلمو کابوکی برای پودر زدن', 'Kabuki brush for powder application', 180000, 'tool1.jpg', 15, 1),
(6, 'بیوتی بلندر', 'Beauty blender', 'beauty-blender', 'بیوتی بلندر برای پوشش یکنواخت', 'Beauty blender for even coverage', 120000, 'tool2.jpg', 20, 2),
(6, 'فر مژه', 'Eyelash curler', 'eyelash-curler', 'فر مژه برای خم کردن مژه‌ها', 'Eyelash curler for curling lashes', 95000, 'tool3.jpg', 18, 3);

-- Create indexes for better performance
CREATE INDEX idx_categories_slug ON categories(slug);
CREATE INDEX idx_categories_active ON categories(is_active);
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_slug ON products(slug);
CREATE INDEX idx_products_active ON products(is_active);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_email ON users(email);
