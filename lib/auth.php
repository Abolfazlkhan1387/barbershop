<?php
/**
 * Authentication and Authorization System
 * Handles user login, logout, and role-based access control
 */

require_once __DIR__ . '/db.php';

/**
 * Start session if not already started
 */
function auth_start_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Check if user is logged in
 */
function auth_is_logged_in() {
    auth_start_session();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function auth_is_admin() {
    auth_start_session();
    return auth_is_logged_in() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current user data
 */
function auth_get_current_user() {
    auth_start_session();
    if (!auth_is_logged_in()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}

/**
 * Login user
 */
function auth_login($username, $password) {
    auth_start_session();
    
    try {
        $pdo = db_connect();
        $stmt = $pdo->prepare("SELECT id, username, email, password_hash, role FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            return [
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'ایمیل یا رمز عبور اشتباه است'
            ];
        }
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'خطا در ورود به سیستم'
        ];
    }
}

/**
 * Logout user
 */
function auth_logout() {
    auth_start_session();
    session_destroy();
    return true;
}

/**
 * Require admin access - redirect if not admin
 */
function auth_require_admin() {
    if (!auth_is_admin()) {
        header('Location: /admin/login.php');
        exit;
    }
}

/**
 * Require login - redirect if not logged in
 */
function auth_require_login() {
    if (!auth_is_logged_in()) {
        header('Location: /admin/login.php');
        exit;
    }
}

/**
 * Create new user (public registration)
 */
function auth_create_user($username, $email, $password, $role = 'user') {
    
    try {
        $pdo = db_connect();
        
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            return [
                'success' => false,
                'message' => 'این ایمیل قبلاً استفاده شده است'
            ];
        }
        
        // Create new user
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password_hash, $role]);
        
        return [
            'success' => true,
            'message' => 'کاربر با موفقیت ایجاد شد',
            'user_id' => $pdo->lastInsertId()
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'خطا در ایجاد کاربر'
        ];
    }
}

/**
 * Update user password
 */
function auth_update_password($user_id, $new_password) {
    try {
        $pdo = db_connect();
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$password_hash, $user_id]);
        
        return [
            'success' => true,
            'message' => 'رمز عبور با موفقیت تغییر کرد'
        ];
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'خطا در تغییر رمز عبور'
        ];
    }
}
?>
