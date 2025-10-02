-- ایجاد کاربر ادمین ساده
INSERT INTO `users` (
    `username`,
    `email`, 
    `password_hash`,
    `role`,
    `created_at`
) VALUES (
    'admin',
    'admin@zibaara.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    NOW()
);

