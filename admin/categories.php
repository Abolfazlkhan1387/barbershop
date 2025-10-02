<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/i18n.php';
require_once __DIR__ . '/../lib/db.php';

// Require admin access
auth_require_admin();

$page = 'admin';
$title = t('admin.categories', 'مدیریت دسته‌بندی‌ها');

$message = '';
$message_type = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = db_connect();
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add':
                    $title_fa = trim($_POST['title_fa']);
                    $title_en = trim($_POST['title_en']);
                    $slug = trim($_POST['slug']);
                    $image = trim($_POST['image']);
                    $description_fa = trim($_POST['description_fa']);
                    $description_en = trim($_POST['description_en']);
                    
                    if (empty($title_fa) || empty($title_en) || empty($slug) || empty($image)) {
                        throw new Exception('لطفاً تمام فیلدهای ضروری را پر کنید');
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO categories (title_fa, title_en, slug, image, description_fa, description_en) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title_fa, $title_en, $slug, $image, $description_fa, $description_en]);
                    
                    $message = t('admin.success', 'دسته‌بندی با موفقیت اضافه شد');
                    $message_type = 'success';
                    break;
                    
                case 'edit':
                    $id = (int)$_POST['id'];
                    $title_fa = trim($_POST['title_fa']);
                    $title_en = trim($_POST['title_en']);
                    $slug = trim($_POST['slug']);
                    $image = trim($_POST['image']);
                    $description_fa = trim($_POST['description_fa']);
                    $description_en = trim($_POST['description_en']);
                    
                    if (empty($title_fa) || empty($title_en) || empty($slug) || empty($image)) {
                        throw new Exception('لطفاً تمام فیلدهای ضروری را پر کنید');
                    }
                    
                    $stmt = $pdo->prepare("UPDATE categories SET title_fa = ?, title_en = ?, slug = ?, image = ?, description_fa = ?, description_en = ? WHERE id = ?");
                    $stmt->execute([$title_fa, $title_en, $slug, $image, $description_fa, $description_en, $id]);
                    
                    $message = t('admin.success', 'دسته‌بندی با موفقیت ویرایش شد');
                    $message_type = 'success';
                    break;
                    
                case 'delete':
                    $id = (int)$_POST['id'];
                    
                    // Check if category has products
                    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
                    $stmt->execute([$id]);
                    $product_count = $stmt->fetch()['count'];
                    
                    if ($product_count > 0) {
                        throw new Exception('نمی‌توان دسته‌بندی‌ای که دارای محصول است را حذف کرد');
                    }
                    
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    $message = t('admin.success', 'دسته‌بندی با موفقیت حذف شد');
                    $message_type = 'success';
                    break;
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// Get all categories
try {
    $pdo = db_connect();
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC, title_fa ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    foreach ($categories as $cat) {
        if ($cat['id'] == $edit_id) {
            $edit_category = $cat;
            break;
        }
    }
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
        .admin-page {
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
        
        .admin-nav {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .admin-nav a {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            background: rgba(233, 30, 99, 0.2);
            border-color: #e91e63;
        }
        
        .form-section {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .form-section h3 {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #fff;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e91e63;
            background: rgba(255, 255, 255, 0.15);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #e91e63, #ad1457);
            color: #fff;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #ad1457, #880e4f);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f44336, #d32f2f);
            color: #fff;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #d32f2f, #b71c1c);
        }
        
        .categories-table {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table-header {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .table-header h3 {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
            margin: 0;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .table th {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-weight: 600;
        }
        
        .table td {
            color: rgba(255, 255, 255, 0.8);
        }
        
        .table img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .table-actions {
            display: flex;
            gap: 10px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.3);
            color: #c8e6c9;
        }
        
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            color: #ffcdd2;
        }
        
        @media (max-width: 768px) {
            .admin-page {
                padding: 10px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .table {
                font-size: 14px;
            }
            
            .table th,
            .table td {
                padding: 10px;
            }
            
            .table-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-page">
        <div class="admin-header">
            <h1><?php echo t('admin.categories', 'مدیریت دسته‌بندی‌ها'); ?></h1>
            <p><?php echo t('site.brand', 'زیباآرا'); ?> - <?php echo t('admin.dashboard', 'داشبورد مدیریت'); ?></p>
        </div>
        
        <div class="admin-nav">
            <a href="dashboard.php"><?php echo t('admin.dashboard', 'داشبورد'); ?></a>
            <a href="categories.php" class="active"><?php echo t('admin.categories', 'دسته‌بندی‌ها'); ?></a>
            <a href="products.php"><?php echo t('admin.products', 'محصولات'); ?></a>
            <a href="logout.php"><?php echo t('admin.logout', 'خروج'); ?></a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <h3><?php echo $edit_category ? t('admin.edit_category', 'ویرایش دسته‌بندی') : t('admin.add_category', 'افزودن دسته‌بندی جدید'); ?></h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit' : 'add'; ?>">
                <?php if ($edit_category): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title_fa"><?php echo t('admin.category_name_fa', 'نام دسته‌بندی (فارسی)'); ?> *</label>
                        <input type="text" id="title_fa" name="title_fa" required 
                               value="<?php echo htmlspecialchars($edit_category['title_fa'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="title_en"><?php echo t('admin.category_name_en', 'نام دسته‌بندی (انگلیسی)'); ?> *</label>
                        <input type="text" id="title_en" name="title_en" required 
                               value="<?php echo htmlspecialchars($edit_category['title_en'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug"><?php echo t('admin.category_slug', 'شناسه دسته‌بندی'); ?> *</label>
                        <input type="text" id="slug" name="slug" required 
                               value="<?php echo htmlspecialchars($edit_category['slug'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image"><?php echo t('admin.category_image', 'تصویر دسته‌بندی'); ?> *</label>
                        <input type="text" id="image" name="image" required 
                               value="<?php echo htmlspecialchars($edit_category['image'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description_fa"><?php echo t('admin.category_description_fa', 'توضیحات (فارسی)'); ?></label>
                    <textarea id="description_fa" name="description_fa"><?php echo htmlspecialchars($edit_category['description_fa'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="description_en"><?php echo t('admin.category_description_en', 'توضیحات (انگلیسی)'); ?></label>
                    <textarea id="description_en" name="description_en"><?php echo htmlspecialchars($edit_category['description_en'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_category ? t('admin.save', 'ذخیره') : t('admin.add', 'افزودن'); ?>
                    </button>
                    <?php if ($edit_category): ?>
                        <a href="categories.php" class="btn btn-secondary"><?php echo t('admin.cancel', 'لغو'); ?></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="categories-table">
            <div class="table-header">
                <h3><?php echo t('admin.categories', 'لیست دسته‌بندی‌ها'); ?></h3>
            </div>
            
            <?php if (empty($categories)): ?>
                <div style="padding: 40px; text-align: center; color: rgba(255, 255, 255, 0.6);">
                    <?php echo t('admin.categories', 'هیچ دسته‌بندی‌ای یافت نشد'); ?>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th><?php echo t('admin.category_image', 'تصویر'); ?></th>
                            <th><?php echo t('admin.category_name_fa', 'نام (فارسی)'); ?></th>
                            <th><?php echo t('admin.category_name_en', 'نام (انگلیسی)'); ?></th>
                            <th><?php echo t('admin.category_slug', 'شناسه'); ?></th>
                            <th><?php echo t('admin.edit', 'عملیات'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo htmlspecialchars($category['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($category['title_fa']); ?>">
                            </td>
                            <td><?php echo htmlspecialchars($category['title_fa']); ?></td>
                            <td><?php echo htmlspecialchars($category['title_en']); ?></td>
                            <td><?php echo htmlspecialchars($category['slug']); ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="?edit=<?php echo $category['id']; ?>" class="btn btn-secondary">
                                        <?php echo t('admin.edit', 'ویرایش'); ?>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('<?php echo t('admin.confirm_delete', 'آیا از حذف این مورد اطمینان دارید؟'); ?>')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                        <button type="submit" class="btn btn-danger">
                                            <?php echo t('admin.delete', 'حذف'); ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>