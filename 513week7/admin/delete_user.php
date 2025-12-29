<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 权限检查
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access Denied");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['user_id'])) {
    $user_id_to_delete = $_POST['user_id'];
    
    // 防止删除自己
    if ($user_id_to_delete == $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own account.";
        header("Location: index.php");
        exit();
    }

    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // 删除用户 (因为设置了外键 CASCADE，所以购物车、订单等关联数据也会自动删除)
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id_to_delete]);
        
        $_SESSION['success'] = "User has been deleted successfully.";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error deleting user: " . $e->getMessage();
    }
}

header("Location: index.php");
exit();
?>