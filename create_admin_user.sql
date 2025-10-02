-- ایجاد کاربر ادمین برای سیستم آرایشی
-- این فایل یک کاربر ادمین با دسترسی کامل ایجاد می‌کند

USE `zibaara_beauty`;

-- حذف کاربر ادمین قبلی (اگر وجود دارد)
DELETE FROM `users` WHERE `username` = 'admin';

-- ایجاد کاربر ادمین جدید
-- رمز عبور: admin123 (hash شده با bcrypt)
INSERT INTO `users` (
    `username`,
    `email`, 
    `password_hash`,
    `role`,
    `is_active`,
    `created_at`
) VALUES (
    'admin',
    'admin@zibaara.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    TRUE,
    NOW()
);

-- نمایش اطلاعات کاربر ادمین ایجاد شده
SELECT 
    id,
    username,
    email,
    role,
    is_active,
    created_at
FROM `users` 
WHERE `username` = 'admin';

-- نمایش پیام موفقیت
SELECT 'کاربر ادمین با موفقیت ایجاد شد!' as message;
SELECT 'نام کاربری: admin' as username;
SELECT 'رمز عبور: password' as password;
SELECT 'نقش: admin' as role;
