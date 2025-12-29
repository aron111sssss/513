<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 确保 Session 开启
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $cart_id = $_POST['cart_id'];
        
        // 1. 如果已登录 -> 从数据库删除
        if (isset($_SESSION['user_id'])) {
            $database = new Database();
            $db = $database->getConnection();
            $user_id = $_SESSION['user_id'];
            
            $delete_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
            $delete_stmt = $db->prepare($delete_query);
            $delete_stmt->execute([$cart_id, $user_id]);
        } 
        // 2. 如果未登录 -> 从 Session 删除
        else {
            // 游客模式下 cart_id 即 product_id
            if (isset($_SESSION['cart'][$cart_id])) {
                unset($_SESSION['cart'][$cart_id]);
            }
        }
        
        $_SESSION['success'] = "Item removed from cart.";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error removing item from cart: " . $e->getMessage();
    }
}

header("Location: " . BASE_PATH . "cart/index.php");
exit();
?>