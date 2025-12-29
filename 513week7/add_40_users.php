<?php
// add_40_users.php
require_once 'config/database.php';

// 开启错误显示
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>User Generator Tool (40 Accounts)</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. 准备真实感姓名库
    $first_names = ['James', 'Mary', 'John', 'Patricia', 'Robert', 'Jennifer', 'Michael', 'Linda', 'William', 'Elizabeth', 'David', 'Barbara', 'Richard', 'Susan', 'Joseph', 'Jessica', 'Thomas', 'Sarah', 'Charles', 'Karen'];
    $last_names = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin'];

    // 2. 统一密码 (password123)
    $password_hash = password_hash("password123", PASSWORD_DEFAULT);

    // 3. 准备 SQL 语句
    $sql = "INSERT INTO users (username, email, password, first_name, last_name, role, created_at, is_verified) 
            VALUES (?, ?, ?, ?, ?, 'customer', ?, 1)";
    $stmt = $db->prepare($sql);

    $count = 0;
    $existing = 0;

    echo "<ul>";

    // 4. 循环生成 40 个用户
    for ($i = 1; $i <= 40; $i++) {
        // 随机组合姓名
        $fn = $first_names[array_rand($first_names)];
        $ln = $last_names[array_rand($last_names)];
        
        // 生成唯一的用户名和邮箱 (加随机数防止重复)
        $rand_suffix = rand(100, 999);
        $username = strtolower($fn) . "_" . strtolower($ln) . $rand_suffix;
        $email = $username . "@example.com";
        
        // 随机生成过去 2 年内的注册时间
        $random_timestamp = mt_rand(strtotime('-2 years'), time());
        $created_at = date('Y-m-d H:i:s', $random_timestamp);

        try {
            // 尝试插入
            $stmt->execute([$username, $email, $password_hash, $fn, $ln, $created_at]);
            echo "<li style='color:green'>? Created: <strong>$username</strong> ($email)</li>";
            $count++;
        } catch (PDOException $e) {
            // 如果用户名已存在 (虽然概率很小)，跳过
            if ($e->getCode() == 23000) {
                echo "<li style='color:orange'>? Skipped (Duplicate): $username</li>";
                $existing++;
            } else {
                echo "<li style='color:red'>? Error: " . $e->getMessage() . "</li>";
            }
        }
    }

    echo "</ul>";
    echo "<hr>";
    echo "<h3>Result: Successfully added $count new users. ($existing skipped)</h3>";
    echo "<p><strong>Default Password for all users:</strong> <code>password123</code></p>";
    echo "<p><a href='admin/index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Admin Dashboard</a></p>";
    echo "</div>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Database Connection Error: " . $e->getMessage() . "</h3>";
}
?>