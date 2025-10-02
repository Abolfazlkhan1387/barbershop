<?php
  $title = 'پروفایل کاربری';
  $page = 'profile';
  require_once __DIR__ . '/lib/i18n.php';
  require_once __DIR__ . '/lib/auth.php';
  
  // Check if user is logged in
  if (!auth_is_logged_in()) {
    header('Location: auth/login.php');
    exit;
  }
  
  $current_user = auth_get_current_user();
  $success_message = '';
  $error_message = '';
  
  // Check for error messages from delete_account.php
  if (isset($_GET['delete_error'])) {
    $error_message = $_GET['delete_error'];
  }
  
  // Handle form submissions
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
      if ($_POST['action'] === 'update_profile') {
        // Update profile information
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        
        // Here you would typically update the database
        // For now, we'll just show a success message
        $success_message = t('profile.success_update', 'پروفایل با موفقیت به‌روزرسانی شد');
        
      } elseif ($_POST['action'] === 'change_password') {
        // Change password
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if ($new_password !== $confirm_password) {
          $error_message = t('profile.passwords_not_match', 'رمزهای عبور مطابقت ندارند');
        } elseif (strlen($new_password) < 6) {
          $error_message = t('auth.password_too_short', 'رمز عبور باید حداقل 6 کاراکتر باشد');
        } else {
          // Here you would typically verify current password and update in database
          // For now, we'll just show a success message
          $success_message = t('profile.success_password', 'رمز عبور با موفقیت تغییر کرد');
        }
      } elseif ($_POST['action'] === 'delete_account') {
        // Redirect to delete_account.php for proper account deletion
        $password = $_POST['delete_password'] ?? '';
        if (empty($password)) {
          $error_message = t('profile.delete_account_wrong_password', 'رمز عبور اشتباه است');
        } else {
          // Redirect to delete_account.php with password
          echo '<form id="deleteForm" method="POST" action="delete_account.php">';
          echo '<input type="hidden" name="password" value="' . htmlspecialchars($password) . '">';
          echo '</form>';
          echo '<script>document.getElementById("deleteForm").submit();</script>';
          exit;
        }
      }
    }
  }
  
  include __DIR__ . '/partials/header.php';
?>

<main class="container section">
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <div class="avatar-circle large">
                    <span class="avatar-initial"><?php echo strtoupper(substr($current_user['username'], 0, 1)); ?></span>
                </div>
            </div>
            <div class="profile-info">
                <h1 class="profile-title"><?php echo t('profile.title', 'پروفایل کاربری'); ?></h1>
                <p class="profile-subtitle"><?php echo htmlspecialchars($current_user['username']); ?></p>
            </div>
        </div>

        <?php if ($success_message): ?>
        <div class="alert alert-success">
            <span class="alert-icon">✅</span>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
        <div class="alert alert-error">
            <span class="alert-icon">❌</span>
            <?php echo htmlspecialchars($error_message); ?>
        </div>
        <?php endif; ?>

        <div class="profile-content">
            <!-- Personal Information Section -->
            <div class="profile-section">
                <h2 class="section-title"><?php echo t('profile.personal_info', 'اطلاعات شخصی'); ?></h2>
                <form method="POST" class="profile-form">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-group">
                        <label for="username"><?php echo t('profile.username', 'نام کاربری'); ?></label>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($current_user['username']); ?>" readonly class="form-input readonly">
                        <small class="form-help"><?php echo t('profile.username_help', 'نام کاربری قابل تغییر نیست'); ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><?php echo t('profile.email', 'ایمیل'); ?></label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($current_user['email'] ?? ''); ?>" readonly class="form-input readonly">
                        <small class="form-help"><?php echo t('profile.email_help', 'ایمیل قابل تغییر نیست'); ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="full_name"><?php echo t('profile.full_name', 'نام و نام خانوادگی'); ?></label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($current_user['full_name'] ?? ''); ?>" class="form-input" placeholder="<?php echo t('profile.full_name_placeholder', 'نام و نام خانوادگی خود را وارد کنید'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><?php echo t('profile.phone', 'شماره تماس'); ?></label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($current_user['phone'] ?? ''); ?>" class="form-input" placeholder="<?php echo t('profile.phone_placeholder', 'شماره تماس خود را وارد کنید'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address"><?php echo t('profile.address', 'آدرس'); ?></label>
                        <textarea id="address" name="address" class="form-textarea" rows="3" placeholder="<?php echo t('profile.address_placeholder', 'آدرس خود را وارد کنید'); ?>"><?php echo htmlspecialchars($current_user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="button primary"><?php echo t('profile.save_changes', 'ذخیره تغییرات'); ?></button>
                    </div>
                </form>
            </div>

            <!-- Change Password Section -->
            <div class="profile-section">
                <h2 class="section-title"><?php echo t('profile.change_password', 'تغییر رمز عبور'); ?></h2>
                <form method="POST" class="profile-form" id="passwordForm">
                    <input type="hidden" name="action" value="change_password">
                    
                    <div class="form-group">
                        <label for="current_password"><?php echo t('profile.current_password', 'رمز عبور فعلی'); ?></label>
                        <input type="password" id="current_password" name="current_password" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password"><?php echo t('profile.new_password', 'رمز عبور جدید'); ?></label>
                        <input type="password" id="new_password" name="new_password" class="form-input" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password"><?php echo t('profile.confirm_password', 'تکرار رمز عبور جدید'); ?></label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required minlength="6">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="button primary"><?php echo t('profile.change_password_btn', 'تغییر رمز عبور'); ?></button>
                        <button type="button" class="button secondary" onclick="resetPasswordForm()"><?php echo t('profile.cancel', 'لغو'); ?></button>
                    </div>
                </form>
            </div>

            <!-- Delete Account Section -->
            <div class="profile-section danger-section">
                <h2 class="section-title danger-title"><?php echo t('profile.delete_account', 'حذف حساب کاربری'); ?></h2>
                <div class="danger-warning">
                    <div class="warning-icon">⚠️</div>
                    <div class="warning-content">
                        <h3><?php echo t('profile.delete_account_warning', 'هشدار: این عمل غیرقابل بازگشت است'); ?></h3>
                        <p><?php echo t('profile.delete_account_description', 'با حذف حساب کاربری، تمام اطلاعات شما از جمله سفارشات، آدرس‌ها و سایر داده‌ها به طور دائمی حذف خواهد شد.'); ?></p>
                    </div>
                </div>
                
                <form method="POST" class="profile-form" id="deleteAccountForm" onsubmit="return confirmDeleteAccount()">
                    <input type="hidden" name="action" value="delete_account">
                    
                    <div class="form-group">
                        <label for="delete_password"><?php echo t('profile.delete_account_password', 'برای تایید، رمز عبور خود را وارد کنید'); ?></label>
                        <input type="password" id="delete_password" name="delete_password" class="form-input danger-input" required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="button danger"><?php echo t('profile.delete_account_btn', 'حذف حساب کاربری'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
