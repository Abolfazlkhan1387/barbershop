-- Step 1: Add columns to categories table
ALTER TABLE categories ADD COLUMN title_fa VARCHAR(128) NULL;
ALTER TABLE categories ADD COLUMN title_en VARCHAR(128) NULL;

-- Step 2: Add columns to products table  
ALTER TABLE products ADD COLUMN title_fa VARCHAR(160) NULL;
ALTER TABLE products ADD COLUMN title_en VARCHAR(160) NULL;

-- Step 3: Update categories with Persian titles
UPDATE categories SET title_fa = 'آرایش صورت' WHERE slug = 'face';
UPDATE categories SET title_fa = 'آرایش چشم' WHERE slug = 'eyes';
UPDATE categories SET title_fa = 'لب و رژ' WHERE slug = 'lips';
UPDATE categories SET title_fa = 'مراقبت پوست' WHERE slug = 'skin';
UPDATE categories SET title_fa = 'مراقبت مو' WHERE slug = 'hair';
UPDATE categories SET title_fa = 'ابزار براش' WHERE slug = 'tools';

-- Step 4: Update categories with English titles
UPDATE categories SET title_en = 'Face Makeup' WHERE slug = 'face';
UPDATE categories SET title_en = 'Eye Makeup' WHERE slug = 'eyes';
UPDATE categories SET title_en = 'Lips' WHERE slug = 'lips';
UPDATE categories SET title_en = 'Skincare' WHERE slug = 'skin';
UPDATE categories SET title_en = 'Haircare' WHERE slug = 'hair';
UPDATE categories SET title_en = 'Tools & Brushes' WHERE slug = 'tools';

-- Step 5: Update products with Persian titles
UPDATE products SET title_fa = 'رژ لب مایع مات' WHERE title LIKE '%رژ لب%' OR title LIKE '%lipstick%';
UPDATE products SET title_fa = 'ریمل حجم‌دهنده' WHERE title LIKE '%ریمل%' OR title LIKE '%mascara%';
UPDATE products SET title_fa = 'کرم پودر سبک' WHERE title LIKE '%کرم پودر%' OR title LIKE '%foundation%';
UPDATE products SET title_fa = 'سرم ویتامین C' WHERE title LIKE '%سرم%' OR title LIKE '%serum%';
UPDATE products SET title_fa = 'شامپو ترمیمی' WHERE title LIKE '%شامپو%' OR title LIKE '%shampoo%';
UPDATE products SET title_fa = 'براش کابوکی' WHERE title LIKE '%براش%' OR title LIKE '%brush%';

-- Step 6: Update products with English titles
UPDATE products SET title_en = 'Matte liquid lipstick' WHERE title LIKE '%رژ لب%' OR title LIKE '%lipstick%';
UPDATE products SET title_en = 'Volumizing mascara' WHERE title LIKE '%ریمل%' OR title LIKE '%mascara%';
UPDATE products SET title_en = 'Lightweight foundation' WHERE title LIKE '%کرم پودر%' OR title LIKE '%foundation%';
UPDATE products SET title_en = 'Vitamin C serum' WHERE title LIKE '%سرم%' OR title LIKE '%serum%';
UPDATE products SET title_en = 'Repair shampoo' WHERE title LIKE '%شامپو%' OR title LIKE '%shampoo%';
UPDATE products SET title_en = 'Kabuki brush' WHERE title LIKE '%براش%' OR title LIKE '%brush%';

-- Step 7: Show results
SELECT 'Categories:' as table_name, slug, title, title_fa, title_en FROM categories;
SELECT 'Products:' as table_name, id, title, title_fa, title_en FROM products;
