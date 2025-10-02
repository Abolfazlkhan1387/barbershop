<?php
// Turn off error reporting to prevent technical errors from showing
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/i18n.php';

// Check if user is logged in
if (!auth_is_logged_in()) {
    header('Location: auth/login.php');
    exit;
}

$current_user = auth_get_current_user();
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $customer_phone = trim($_POST['customer_phone'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $cart_data = $_POST['cart_data'] ?? '';
    
    // Validate required fields
    if (empty($customer_name) || empty($customer_phone) || empty($customer_address)) {
        $error_message = 'لطفاً تمام فیلدهای الزامی را پر کنید.';
    } elseif (empty($cart_data)) {
        $error_message = 'سبد خرید خالی است.';
    } else {
        // Parse cart data
        $cart_items = json_decode($cart_data, true);
        if (!$cart_items || !is_array($cart_items)) {
            $error_message = 'خطا در پردازش سبد خرید.';
        } else {
            // Get database connection
            $pdo = db_get_connection();
            if (!$pdo) {
                $error_message = 'خطا در اتصال به پایگاه داده.';
            } else {
                try {
                    // Start transaction
                    $pdo->beginTransaction();
                    
                    // Calculate total amount
                    $total_amount = 0;
                    foreach ($cart_items as $item) {
                        $total_amount += ($item['price'] * $item['quantity']);
                    }
                    
                    // Generate unique order number
                    $order_number = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                    
                    // Insert order
                    $stmt = $pdo->prepare("
                        INSERT INTO orders (user_id, order_number, total_amount, customer_name, customer_phone, customer_address, notes) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $current_user['id'],
                        $order_number,
                        $total_amount,
                        $customer_name,
                        $customer_phone,
                        $customer_address,
                        $notes
                    ]);
                    
                    $order_id = $pdo->lastInsertId();
                    
                    // Insert order items
                    $stmt = $pdo->prepare("
                        INSERT INTO order_items (order_id, product_id, product_title, product_price, quantity, subtotal) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    
                    foreach ($cart_items as $item) {
                        $subtotal = $item['price'] * $item['quantity'];
                        $stmt->execute([
                            $order_id,
                            $item['id'],
                            $item['title'],
                            $item['price'],
                            $item['quantity'],
                            $subtotal
                        ]);
                    }
                    
                    // Update user profile if provided
                    if (!empty($customer_name) || !empty($customer_phone) || !empty($customer_address)) {
                        $stmt = $pdo->prepare("
                            INSERT INTO user_profiles (user_id, full_name, phone, address) 
                            VALUES (?, ?, ?, ?) 
                            ON DUPLICATE KEY UPDATE 
                            full_name = VALUES(full_name),
                            phone = VALUES(phone),
                            address = VALUES(address),
                            updated_at = CURRENT_TIMESTAMP
                        ");
                        $stmt->execute([
                            $current_user['id'],
                            $customer_name,
                            $customer_phone,
                            $customer_address
                        ]);
                    }
                    
                    // Commit transaction
                    $pdo->commit();
                    
                    // Clear cart from localStorage (will be handled by JavaScript)
                    $success_message = "سفارش شما با موفقیت ثبت شد. شماره سفارش: {$order_number}";
                    
                } catch (Exception $e) {
                    // Rollback transaction on error
                    if ($pdo->inTransaction()) {
                        $pdo->rollback();
                    }
                    $error_message = 'خطا در ثبت سفارش. لطفاً دوباره تلاش کنید.';
                }
            }
        }
    }
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'success' => empty($error_message),
    'message' => $success_message ?: $error_message,
    'order_number' => $success_message ? $order_number : null
]);
exit;
?>

