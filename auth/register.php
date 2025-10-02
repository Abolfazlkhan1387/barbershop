<?php
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/i18n.php';

// Redirect if already logged in
if (auth_is_logged_in()) {
    header('Location: ../index.php');
    exit;
}

$error_message = '';
$success_message = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = t('auth.required_fields', 'لطفاً تمام فیلدها را پر کنید.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = t('auth.invalid_email', 'ایمیل معتبر نیست.');
    } elseif (strlen($password) < 6) {
        $error_message = t('auth.password_too_short', 'رمز عبور باید حداقل 6 کاراکتر باشد.');
    } elseif ($password !== $confirm_password) {
        $error_message = t('auth.passwords_not_match', 'رمزهای عبور مطابقت ندارند.');
    } else {
        $result = auth_create_user($username, $email, $password, 'user');
        if ($result['success']) {
            $success_message = t('auth.register_success', 'حساب کاربری با موفقیت ایجاد شد. حالا می‌توانید وارد شوید.');
        } else {
            $error_message = $result['message'];
        }
    }
}

$page = 'auth';
$title = t('auth.register_title', 'ثبت نام');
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
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .auth-header h1 {
            color: #fff;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .auth-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 16px;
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
        
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #e91e63;
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.2);
        }
        
        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .auth-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #e91e63, #ad1457);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .auth-button:hover {
            background: linear-gradient(135deg, #ad1457, #880e4f);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.4);
        }
        
        .auth-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .auth-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .auth-links a:hover {
            color: #e91e63;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .back-link a:hover {
            color: #e91e63;
        }
        
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid rgba(244, 67, 54, 0.3);
            color: #ffcdd2;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid rgba(76, 175, 80, 0.3);
            color: #c8e6c9;
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1><?php echo t('auth.register_title', 'ثبت نام'); ?></h1>
                <p><?php echo t('site.brand', 'زیباآرا'); ?> - <?php echo t('auth.register_title', 'ایجاد حساب کاربری'); ?></p>
            </div>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username"><?php echo t('admin.username', 'نام کاربری'); ?></label>
                    <input type="text" id="username" name="username" required 
                           placeholder="<?php echo t('admin.username', 'نام کاربری'); ?>"
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email"><?php echo t('auth.email', 'ایمیل'); ?></label>
                    <input type="email" id="email" name="email" required 
                           placeholder="<?php echo t('auth.email', 'ایمیل'); ?>"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password"><?php echo t('auth.password', 'رمز عبور'); ?></label>
                    <input type="password" id="password" name="password" required 
                           placeholder="<?php echo t('auth.password', 'رمز عبور'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password"><?php echo t('auth.confirm_password', 'تکرار رمز عبور'); ?></label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           placeholder="<?php echo t('auth.confirm_password', 'تکرار رمز عبور'); ?>">
                </div>
                
                <button type="submit" class="auth-button">
                    <?php echo t('auth.register_button', 'ثبت نام'); ?>
                </button>
            </form>
            
            <div class="auth-links">
                <p><?php echo t('auth.already_have_account', 'قبلاً حساب کاربری دارید؟'); ?> 
                   <a href="login.php"><?php echo t('auth.login_here', 'اینجا وارد شوید'); ?></a>
                </p>
            </div>
            
            <div class="back-link">
                <a href="../index.php">← <?php echo t('auth.back_to_home', 'بازگشت به صفحه اصلی'); ?></a>
            </div>
        </div>
    </div>
</body>
</html>

