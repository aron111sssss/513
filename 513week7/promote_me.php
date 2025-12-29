<?php
require_once 'config/config.php';

// 1. 请在这里输入你的用户名！
$my_username = "aron"; // <--- 如果你的用户名不是 aron，请改成你注册时的用户名

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // 检查用户是否存在
    $stmt = $db->prepare("SELECT id, role FROM users WHERE username = ?");
    $stmt->execute([$my_username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        // 更新角色为 admin
        $update = $db->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
        $update->execute([$user['id']]);
        
        echo "<h1 style='color: green'>成功！用户 '$my_username' 现在是管理员了。</h1>";
        echo "<p>请 <a href='auth/logout.php'>点击这里退出登录</a>，然后重新登录以查看管理员按钮。</p>";
    } else {
        echo "<h1 style='color: red'>错误：找不到用户名 '$my_username'</h1>";
        echo "<p>请检查 promote_me.php 文件第 5 行，确保填写的用户名正确。</p>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>