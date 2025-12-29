<?php
// 1. 强制告诉浏览器使用 UTF-8 编码，防止乱码
header('Content-Type: text/html; charset=utf-8');

require_once 'config/config.php';

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>System Repair Tool (系统修复工具)</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    echo "<h3>正在检查数据库完整性...</h3>";
    
    // 1. 确保 Cart 表存在
    $sql = "CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            product_id INT,
            quantity INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        )";
    $db->exec($sql);
    echo "<p style='color:green'>? Cart 表检查完毕 (如果不存在则已创建)。</p>";

    // 2. 确保 Products 表存在
    $check = $db->query("SHOW TABLES LIKE 'products'");
    if($check->rowCount() > 0) {
        echo "<p style='color:green'>? Products 表存在。</p>";
    } else {
        echo "<p style='color:red'>? 警告：Products 表缺失！请先运行 install.php。</p>";
    }

    echo "<hr><h3>修复完成！</h3>";
    echo "<p>现在请点击下方按钮去尝试添加商品：</p>";
    echo "<a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>返回主页测试购物车</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<h3 style='color:red'>错误: " . $e->getMessage() . "</h3>";
    echo "<p>请检查 database.php 中的密码是否正确。</p>";
}
?>