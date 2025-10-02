<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/i18n.php';
require_once __DIR__ . '/../lib/db.php';

// Require admin access
auth_require_admin();

$page = 'admin';
$title = t('admin.dashboard', 'داشبورد مدیریت');

// Get statistics
try {
    $pdo = db_connect();
    
    // Count categories
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories WHERE is_active = 1");
    $category_count = $stmt->fetch()['count'];
    
    // Count products
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products WHERE is_active = 1");
    $product_count = $stmt->fetch()['count'];
    
    // Count total products (including inactive)
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $total_products = $stmt->fetch()['count'];
    
    // Get recent products
    $stmt = $pdo->query("SELECT p.*, c.title_fa as category_name_fa, c.title_en as category_name_en 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        ORDER BY p.created_at DESC 
                        LIMIT 5");
    $recent_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $category_count = 0;
    $product_count = 0;
    $total_products = 0;
    $recent_products = [];
}
?>
<!DOCTYPE html>
<html lang="<?php echo i18n_get_locale() === 'fa' ? 'fa' : 'en'; ?>" dir="<?php echo i18n_get_locale() === 'fa' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title); ?> | <?php echo t('site.brand', 'زیباآرا'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-dashboard {
            min-height: 100vh;
            background: #0a0a0a;
            color: #fff;
            padding: 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .admin-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #e91e63, #ad1457);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .admin-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #e91e63;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            font-weight: 500;
        }
        
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .action-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .action-card:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-3px);
        }
        
        .action-card h3 {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .action-card p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .action-button {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #e91e63, #ad1457);
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .action-button:hover {
            background: linear-gradient(135deg, #ad1457, #880e4f);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.4);
        }
        
        .recent-section {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
        }
        
        .recent-section h3 {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .recent-list {
            list-style: none;
            padding: 0;
        }
        
        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .recent-item:last-child {
            border-bottom: none;
        }
        
        .recent-item-info {
            flex: 1;
        }
        
        .recent-item-name {
            color: #fff;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .recent-item-category {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }
        
        .recent-item-date {
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
        }
        
        .logout-link {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            color: #ffcdd2;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .logout-link:hover {
            background: rgba(244, 67, 54, 0.3);
            color: #fff;
        }
        
        @media (max-width: 768px) {
            .admin-dashboard {
                padding: 10px;
            }
            
            .admin-header {
                padding: 20px;
            }
            
            .admin-header h1 {
                font-size: 24px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <a href="logout.php" class="logout-link"><?php echo t('admin.logout', 'خروج'); ?></a>
    
    <div class="admin-dashboard">
        <div class="admin-header">
            <h1><?php echo t('admin.dashboard', 'داشبورد مدیریت'); ?></h1>
            <p><?php echo t('site.brand', 'زیباآرا'); ?> - <?php echo t('admin.dashboard', 'داشبورد مدیریت'); ?></p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $category_count; ?></div>
                <div class="stat-label"><?php echo t('admin.categories', 'دسته‌بندی‌های فعال'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $product_count; ?></div>
                <div class="stat-label"><?php echo t('admin.products', 'محصولات فعال'); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_products; ?></div>
                <div class="stat-label"><?php echo t('admin.products', 'کل محصولات'); ?></div>
            </div>
        </div>
        
        <div class="admin-actions">
            <div class="action-card">
                <h3><?php echo t('admin.categories', 'مدیریت دسته‌بندی‌ها'); ?></h3>
                <p><?php echo t('admin.categories', 'افزودن، ویرایش و حذف دسته‌بندی‌ها'); ?></p>
                <a href="categories.php" class="action-button"><?php echo t('admin.categories', 'مدیریت دسته‌بندی‌ها'); ?></a>
            </div>
            
            <div class="action-card">
                <h3><?php echo t('admin.products', 'مدیریت محصولات'); ?></h3>
                <p><?php echo t('admin.products', 'افزودن، ویرایش و حذف محصولات'); ?></p>
                <a href="products.php" class="action-button"><?php echo t('admin.products', 'مدیریت محصولات'); ?></a>
            </div>
        </div>
        
        <?php if (!empty($recent_products)): ?>
        <div class="recent-section">
            <h3><?php echo t('admin.products', 'آخرین محصولات اضافه شده'); ?></h3>
            <ul class="recent-list">
                <?php foreach ($recent_products as $product): ?>
                <li class="recent-item">
                    <div class="recent-item-info">
                        <div class="recent-item-name">
                            <?php echo i18n_get_locale() === 'fa' ? htmlspecialchars($product['title_fa']) : htmlspecialchars($product['title_en']); ?>
                        </div>
                        <div class="recent-item-category">
                            <?php echo i18n_get_locale() === 'fa' ? htmlspecialchars($product['category_name_fa']) : htmlspecialchars($product['category_name_en']); ?>
                        </div>
                    </div>
                    <div class="recent-item-date">
                        <?php echo date('Y/m/d', strtotime($product['created_at'])); ?>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
