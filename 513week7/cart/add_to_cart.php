<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $product_id = $_POST['product_id'] ?? null;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        
        if (!$product_id || $quantity <= 0) {
            throw new Exception("Invalid product ID or Quantity.");
        }
        
        // 1. 查询商品
        $product_stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $product_stmt->execute([$product_id]);
        $product = $product_stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            throw new Exception("Product not found (ID: $product_id).");
        }
        
        if ($product['stock_quantity'] < $quantity) {
            throw new Exception("Insufficient stock. Only {$product['stock_quantity']} left.");
        }
        
        // 2. 存入 Session (通用)
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'artist' => $product['artist'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'image_url' => $product['image_url'] ?? null,
                'stock_quantity' => $product['stock_quantity']
            ];
        }
        
        // 3. 如果已登录，存入数据库
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            
            // 检查数据库中是否已存在
            $check_cart = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $check_cart->execute([$user_id, $product_id]);
            $existing = $check_cart->fetch(PDO::FETCH_ASSOC);
            
            if ($existing) {
                $new_qty = $existing['quantity'] + $quantity;
                $update = $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $update->execute([$new_qty, $existing['id']]);
            } else {
                $insert = $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
                if (!$insert->execute([$user_id, $product_id, $quantity])) {
                     throw new Exception("Database insert failed.");
                }
            }
        }

        // 更新总数
        $total_count = 0;
        foreach($_SESSION['cart'] as $item) {
            $total_count += $item['quantity'];
        }
        $_SESSION['cart_count'] = $total_count;
        $_SESSION['success'] = "Added to cart successfully!";
        
        // 跳转回上一页
        if(isset($_SERVER['HTTP_REFERER'])) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            header("Location: " . BASE_PATH . "products/index.php");
        }
        exit();

    } catch (Exception $e) {
        // ! 重要修改：如果出错，不要跳转，直接显示错误方便调试
        $_SESSION['error'] = $e->getMessage();
        die("<div style='color:red; padding:20px; font-size:20px;'>
                Error adding to cart: " . $e->getMessage() . "<br>
                <a href='javascript:history.back()'>Go Back</a>
             </div>");
    }
} else {
    header("Location: " . BASE_PATH);
}
?>