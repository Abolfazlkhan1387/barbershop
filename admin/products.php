<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/i18n.php';
require_once __DIR__ . '/../lib/db.php';

// Require admin access
auth_require_admin();

$page = 'admin';
$title = t('admin.products', 'مدیریت محصولات');

$message = '';
$message_type = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = db_connect();
        
        if (isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'add':
                    $category_id = (int)$_POST['category_id'];
                    $title_fa = trim($_POST['title_fa']);
                    $title_en = trim($_POST['title_en']);
                    $slug = trim($_POST['slug']);
                    $price = (float)$_POST['price'];
                    $image = trim($_POST['image']);
                    $stock_quantity = (int)$_POST['stock_quantity'];
                    $description_fa = trim($_POST['description_fa']);
                    $description_en = trim($_POST['description_en']);
                    
                    if (empty($title_fa) || empty($title_en) || empty($slug) || empty($image) || $price <= 0) {
                        throw new Exception('لطفاً تمام فیلدهای ضروری را پر کنید');
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO products (category_id, title_fa, title_en, slug, price, image, stock_quantity, description_fa, description_en) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$category_id, $title_fa, $title_en, $slug, $price, $image, $stock_quantity, $description_fa, $description_en]);
                    
                    $message = t('admin.success', 'محصول با موفقیت اضافه شد');
                    $message_type = 'success';
                    break;
                    
                case 'edit':
                    $id = (int)$_POST['id'];
                    $category_id = (int)$_POST['category_id'];
                    $title_fa = trim($_POST['title_fa']);
                    $title_en = trim($_POST['title_en']);
                    $slug = trim($_POST['slug']);
                    $price = (float)$_POST['price'];
                    $image = trim($_POST['image']);
                    $stock_quantity = (int)$_POST['stock_quantity'];
                    $description_fa = trim($_POST['description_fa']);
                    $description_en = trim($_POST['description_en']);
                    
                    if (empty($title_fa) || empty($title_en) || empty($slug) || empty($image) || $price <= 0) {
                        throw new Exception('لطفاً تمام فیلدهای ضروری را پر کنید');
                    }
                    
                    $stmt = $pdo->prepare("UPDATE products SET category_id = ?, title_fa = ?, title_en = ?, slug = ?, price = ?, image = ?, stock_quantity = ?, description_fa = ?, description_en = ? WHERE id = ?");
                    $stmt->execute([$category_id, $title_fa, $title_en, $slug, $price, $image, $stock_quantity, $description_fa, $description_en, $id]);
                    
                    $message = t('admin.success', 'محصول با موفقیت ویرایش شد');
                    $message_type = 'success';
                    break;
                    
                case 'delete':
                    $id = (int)$_POST['id'];
                    
                    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    $message = t('admin.success', 'محصول با موفقیت حذف شد');
                    $message_type = 'success';
                    break;
            }
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// Get all categories for dropdown
try {
    $pdo = db_connect();
    $stmt = $pdo->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY title_fa ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $categories = [];
}

// Get all products with category names
try {
    $stmt = $pdo->query("SELECT p.*, c.title_fa as category_name_fa, c.title_en as category_name_en 
                        FROM products p 
                        LEFT JOIN categories c ON p.category_id = c.id 
                        ORDER BY p.created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $products = [];
}

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    foreach ($products as $product) {
        if ($product['id'] == $edit_id) {
            $edit_product = $product;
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
        .form-group select,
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
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e91e63;
            background: rgba(255, 255, 255, 0.15);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-group select option {
            background: #1a1a2e;
            color: #fff;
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
        
        .products-table {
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
        
        .price {
            color: #e91e63;
            font-weight: 600;
        }
        
        .stock {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .stock.in-stock {
            background: rgba(76, 175, 80, 0.2);
            color: #c8e6c9;
        }
        
        .stock.out-of-stock {
            background: rgba(244, 67, 54, 0.2);
            color: #ffcdd2;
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
            <h1><?php echo t('admin.products', 'مدیریت محصولات'); ?></h1>
            <p><?php echo t('site.brand', 'زیباآرا'); ?> - <?php echo t('admin.dashboard', 'داشبورد مدیریت'); ?></p>
        </div>
        
        <div class="admin-nav">
            <a href="dashboard.php"><?php echo t('admin.dashboard', 'داشبورد'); ?></a>
            <a href="categories.php"><?php echo t('admin.categories', 'دسته‌بندی‌ها'); ?></a>
            <a href="products.php" class="active"><?php echo t('admin.products', 'محصولات'); ?></a>
            <a href="logout.php"><?php echo t('admin.logout', 'خروج'); ?></a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-section">
            <h3><?php echo $edit_product ? t('admin.edit_product', 'ویرایش محصول') : t('admin.add_product', 'افزودن محصول جدید'); ?></h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="<?php echo $edit_product ? 'edit' : 'add'; ?>">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="category_id"><?php echo t('admin.product_category', 'دسته‌بندی'); ?> *</label>
                        <select id="category_id" name="category_id" required>
                            <option value=""><?php echo t('admin.product_category', 'انتخاب دسته‌بندی'); ?></option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($edit_product && $edit_product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo i18n_get_locale() === 'fa' ? htmlspecialchars($category['title_fa']) : htmlspecialchars($category['title_en']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="title_fa"><?php echo t('admin.product_name_fa', 'نام محصول (فارسی)'); ?> *</label>
                        <input type="text" id="title_fa" name="title_fa" required 
                               value="<?php echo htmlspecialchars($edit_product['title_fa'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="title_en"><?php echo t('admin.product_name_en', 'نام محصول (انگلیسی)'); ?> *</label>
                        <input type="text" id="title_en" name="title_en" required 
                               value="<?php echo htmlspecialchars($edit_product['title_en'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="slug"><?php echo t('admin.product_slug', 'شناسه محصول'); ?> *</label>
                        <input type="text" id="slug" name="slug" required 
                               value="<?php echo htmlspecialchars($edit_product['slug'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="price"><?php echo t('admin.product_price', 'قیمت (تومان)'); ?> *</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required 
                               value="<?php echo $edit_product['price'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="image"><?php echo t('admin.product_image', 'تصویر محصول'); ?> *</label>
                        <input type="text" id="image" name="image" required 
                               value="<?php echo htmlspecialchars($edit_product['image'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="stock_quantity"><?php echo t('admin.product_stock', 'موجودی'); ?></label>
                        <input type="number" id="stock_quantity" name="stock_quantity" min="0" 
                               value="<?php echo $edit_product['stock_quantity'] ?? 0; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description_fa"><?php echo t('admin.product_description_fa', 'توضیحات محصول (فارسی)'); ?></label>
                    <textarea id="description_fa" name="description_fa"><?php echo htmlspecialchars($edit_product['description_fa'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="description_en"><?php echo t('admin.product_description_en', 'توضیحات محصول (انگلیسی)'); ?></label>
                    <textarea id="description_en" name="description_en"><?php echo htmlspecialchars($edit_product['description_en'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_product ? t('admin.save', 'ذخیره') : t('admin.add', 'افزودن'); ?>
                    </button>
                    <?php if ($edit_product): ?>
                        <a href="products.php" class="btn btn-secondary"><?php echo t('admin.cancel', 'لغو'); ?></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <div class="products-table">
            <div class="table-header">
                <h3><?php echo t('admin.products', 'لیست محصولات'); ?></h3>
            </div>
            
            <?php if (empty($products)): ?>
                <div style="padding: 40px; text-align: center; color: rgba(255, 255, 255, 0.6);">
                    <?php echo t('admin.products', 'هیچ محصولی یافت نشد'); ?>
                </div>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th><?php echo t('admin.product_image', 'تصویر'); ?></th>
                            <th><?php echo t('admin.product_name_fa', 'نام (فارسی)'); ?></th>
                            <th><?php echo t('admin.product_name_en', 'نام (انگلیسی)'); ?></th>
                            <th><?php echo t('admin.product_category', 'دسته‌بندی'); ?></th>
                            <th><?php echo t('admin.product_price', 'قیمت'); ?></th>
                            <th><?php echo t('admin.product_stock', 'موجودی'); ?></th>
                            <th><?php echo t('admin.edit', 'عملیات'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['title_fa']); ?>">
                            </td>
                            <td><?php echo htmlspecialchars($product['title_fa']); ?></td>
                            <td><?php echo htmlspecialchars($product['title_en']); ?></td>
                            <td>
                                <?php echo i18n_get_locale() === 'fa' ? htmlspecialchars($product['category_name_fa']) : htmlspecialchars($product['category_name_en']); ?>
                            </td>
                            <td class="price"><?php echo number_format($product['price']); ?> <?php echo t('currency.toman', 'تومان'); ?></td>
                            <td>
                                <span class="stock <?php echo $product['stock_quantity'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                                    <?php echo $product['stock_quantity']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="?edit=<?php echo $product['id']; ?>" class="btn btn-secondary">
                                        <?php echo t('admin.edit', 'ویرایش'); ?>
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('<?php echo t('admin.confirm_delete', 'آیا از حذف این مورد اطمینان دارید؟'); ?>')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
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