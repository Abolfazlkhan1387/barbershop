-- Update database schema for multilingual support
USE `zibaara_beauty`;

-- Check if columns exist and add them if they don't
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = 'zibaara_beauty' 
     AND TABLE_NAME = 'categories' 
     AND COLUMN_NAME = 'title_fa') = 0,
    'ALTER TABLE categories ADD COLUMN title_fa VARCHAR(128) NULL',
    'SELECT "title_fa column already exists" as message'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = 'zibaara_beauty' 
     AND TABLE_NAME = 'categories' 
     AND COLUMN_NAME = 'title_en') = 0,
    'ALTER TABLE categories ADD COLUMN title_en VARCHAR(128) NULL',
    'SELECT "title_en column already exists" as message'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update categories with multilingual titles
UPDATE categories SET 
    title_fa = CASE slug
        WHEN 'face' THEN 'آرایش صورت'
        WHEN 'eyes' THEN 'آرایش چشم'
        WHEN 'lips' THEN 'لب و رژ'
        WHEN 'skin' THEN 'مراقبت پوست'
        WHEN 'hair' THEN 'مراقبت مو'
        WHEN 'tools' THEN 'ابزار براش'
        ELSE title
    END,
    title_en = CASE slug
        WHEN 'face' THEN 'Face Makeup'
        WHEN 'eyes' THEN 'Eye Makeup'
        WHEN 'lips' THEN 'Lips'
        WHEN 'skin' THEN 'Skincare'
        WHEN 'hair' THEN 'Haircare'
        WHEN 'tools' THEN 'Tools & Brushes'
        ELSE title
    END
WHERE slug IN ('face', 'eyes', 'lips', 'skin', 'hair', 'tools');

-- Add multilingual columns to products if they don't exist
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = 'zibaara_beauty' 
     AND TABLE_NAME = 'products' 
     AND COLUMN_NAME = 'title_fa') = 0,
    'ALTER TABLE products ADD COLUMN title_fa VARCHAR(160) NULL',
    'SELECT "title_fa column already exists in products" as message'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = 'zibaara_beauty' 
     AND TABLE_NAME = 'products' 
     AND COLUMN_NAME = 'title_en') = 0,
    'ALTER TABLE products ADD COLUMN title_en VARCHAR(160) NULL',
    'SELECT "title_en column already exists in products" as message'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update products with multilingual titles
UPDATE products SET 
    title_fa = CASE 
        WHEN title LIKE '%رژ لب%' THEN 'رژ لب مایع مات'
        WHEN title LIKE '%ریمل%' THEN 'ریمل حجم‌دهنده'
        WHEN title LIKE '%کرم پودر%' THEN 'کرم پودر سبک'
        WHEN title LIKE '%سرم%' THEN 'سرم ویتامین C'
        WHEN title LIKE '%شامپو%' THEN 'شامپو ترمیمی'
        WHEN title LIKE '%براش%' THEN 'براش کابوکی'
        ELSE title
    END,
    title_en = CASE 
        WHEN title LIKE '%رژ لب%' THEN 'Matte liquid lipstick'
        WHEN title LIKE '%ریمل%' THEN 'Volumizing mascara'
        WHEN title LIKE '%کرم پودر%' THEN 'Lightweight foundation'
        WHEN title LIKE '%سرم%' THEN 'Vitamin C serum'
        WHEN title LIKE '%شامپو%' THEN 'Repair shampoo'
        WHEN title LIKE '%براش%' THEN 'Kabuki brush'
        ELSE title
    END;

-- Show results
SELECT 'Categories updated:' as status;
SELECT slug, title, title_fa, title_en FROM categories;

SELECT 'Products updated:' as status;
SELECT id, title, title_fa, title_en FROM products;
