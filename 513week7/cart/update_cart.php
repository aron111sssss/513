<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 确保 Session 开启
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $cart_id = $_POST['cart_id'];
        $quantity = intval($_POST['quantity']);
        
        // 1. 如果已登录 -> 更新数据库
        if (isset($_SESSION['user_id'])) {
            $database = new Database();
            $db = $database->getConnection();
            $user_id = $_SESSION['user_id'];
            
            if ($quantity <= 0) {
                // 数量 <= 0 则删除
                $delete_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
                $delete_stmt = $db->prepare($delete_query);
                $delete_stmt->execute([$cart_id, $user_id]);
                $_SESSION['success'] = "Item removed from cart.";
            } else {
                // 更新数量
                $update_query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->execute([$quantity, $cart_id, $user_id]);
                $_SESSION['success'] = "Cart updated successfully.";
            }
        } 
        // 2. 如果未登录 -> 更新 Session
        else {
            // 注意：对于游客，cart_id 就是 product_id
            $product_id = $cart_id;
            
            if (isset($_SESSION['cart'][$product_id])) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$product_id]);
                    $_SESSION['success'] = "Item removed from cart.";
                } else {
                    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                    $_SESSION['success'] = "Cart updated successfully.";
                }
            }
        }
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating cart: " . $e->getMessage();
    }
}

header("Location: " . BASE_PATH . "cart/index.php");
exit();
?>