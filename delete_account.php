<?php
// Turn off error reporting to prevent technical errors from showing
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';

// Check if user is logged in
if (!auth_is_logged_in()) {
    header('Location: auth/login.php');
    exit;
}

$current_user = auth_get_current_user();
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    
    if (empty($password)) {
        $error_message = 'رمز عبور الزامی است';
    } else {
        // Get database connection
        $pdo = db_get_connection();
        if (!$pdo) {
            $error_message = 'خطا در اتصال به پایگاه داده';
        } else {
            try {
                // Verify password
                $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
                $stmt->execute([$current_user['id']]);
                $user = $stmt->fetch();
            
                if ($user && password_verify($password, $user['password_hash'])) {
                    // Password is correct, proceed with account deletion
                    
                    try {
                        // Start transaction
                        $pdo->beginTransaction();
                        
                        // Only delete from users table (other tables might not exist)
                        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                        $stmt->execute([$current_user['id']]);
                        
                        // Commit transaction
                        $pdo->commit();
                        
                        // Destroy session
                        session_destroy();
                        
                        // Redirect to home page with success message
                        header('Location: index.php?account_deleted=1');
                        exit;
                        
                    } catch (Exception $e) {
                        // Rollback transaction on error
                        if ($pdo->inTransaction()) {
                            $pdo->rollback();
                        }
                        $error_message = 'خطا در حذف حساب کاربری. لطفاً دوباره تلاش کنید.';
                    }
                    
                } else {
                    $error_message = 'رمز عبور اشتباه است';
                }
                
            } catch (Exception $e) {
                $error_message = 'خطا در حذف حساب کاربری. لطفاً دوباره تلاش کنید.';
            }
        }
    }
}

// If we reach here, there was an error
header('Location: profile.php?delete_error=' . urlencode($error_message));
exit;
?>
