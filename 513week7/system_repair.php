<?php
// 引入数据库连接
require_once dirname(__FILE__) . '/config/database.php';

// 开启错误显示
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>System Repair & Data Restoration Tool</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();

    // ==========================================
    // 1. 修复论坛 (创建缺失的表)
    // ==========================================
    echo "<h3>1. Fixing Forum Tables...</h3>";

    // 创建论坛分类表
    $db->exec("CREATE TABLE IF NOT EXISTS forum_categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description VARCHAR(255),
        icon VARCHAR(50) DEFAULT 'fas fa-folder',
        color VARCHAR(20) DEFAULT 'primary',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // 创建论坛帖子表
    $db->exec("CREATE TABLE IF NOT EXISTS forum_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        category_id INT,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        views INT DEFAULT 0,
        replies INT DEFAULT 0,
        is_pinned BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (category_id) REFERENCES forum_categories(id) ON DELETE SET NULL
    )");

    // 创建论坛回复表
    $db->exec("CREATE TABLE IF NOT EXISTS forum_replies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        post_id INT NOT NULL,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (post_id) REFERENCES forum_posts(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    echo "<span style='color: green;'>? Forum tables created successfully.</span><br>";

    // ==========================================
    // 2. 填充论坛数据
    // ==========================================
    $check_cat = $db->query("SELECT count(*) FROM forum_categories")->fetchColumn();
    if ($check_cat == 0) {
        $sql = "INSERT INTO forum_categories (name, description, icon, color) VALUES 
        ('General Discussion', 'Talk about anything related to vinyl and music.', 'fas fa-comments', 'primary'),
        ('Record Collecting', 'Show off your haul, discuss grading, and storage tips.', 'fas fa-record-vinyl', 'warning'),
        ('Audio Setup & Gear', 'Turntables, speakers, amps, and technical advice.', 'fas fa-sliders-h', 'info'),
        ('Music Reviews', 'Share your thoughts on albums, old and new.', 'fas fa-star', 'success'),
        ('Buy / Sell / Trade', 'Community marketplace for trading records.', 'fas fa-exchange-alt', 'danger')";
        $db->exec($sql);
        echo "<span style='color: green;'>? Forum categories inserted.</span><br>";
    }

    // ==========================================
    // 3. 补充产品数据 (扩展到 10+ 个产品)
    // ==========================================
    echo "<h3>2. Restoring Product Data...</h3>";

    // 确保分类存在 (防止 install.php 没跑完整)
    $db->exec("INSERT IGNORE INTO categories (id, name) VALUES (1, 'Rock'), (2, 'Jazz'), (3, 'Classical'), (4, 'Hip-Hop'), (5, 'Electronic')");

    $products = [
        // Rock
        ['The Beatles', 'Abbey Road', 32.99, 1, 'very_good', 'The legendary final album recorded by the band.', 1969, 'Rock'],
        ['Led Zeppelin', 'Led Zeppelin IV', 35.00, 1, 'good', 'Includes the hit Stairway to Heaven.', 1971, 'Rock'],
        ['Nirvana', 'Nevermind', 28.50, 1, 'mint', 'The album that defined 90s grunge.', 1991, 'Rock'],
        ['Fleetwood Mac', 'Rumours', 25.99, 1, 'very_good', 'One of the best-selling albums of all time.', 1977, 'Rock'],
        
        // Jazz
        ['John Coltrane', 'A Love Supreme', 27.99, 2, 'mint', 'A masterpiece of spiritual jazz.', 1965, 'Jazz'],
        ['Dave Brubeck', 'Time Out', 22.50, 2, 'good', 'Features the classic Take Five.', 1959, 'Jazz'],
        
        // Hip-Hop
        ['Dr. Dre', 'The Chronic', 31.99, 4, 'very_good', 'The definitive West Coast G-Funk album.', 1992, 'Hip-Hop'],
        ['Kendrick Lamar', 'To Pimp a Butterfly', 39.99, 4, 'mint', 'A modern classic of conscious hip-hop.', 2015, 'Hip-Hop'],
        ['Nas', 'Illmatic', 29.99, 4, 'good', 'The quintessence of East Coast hip-hop.', 1994, 'Hip-Hop'],
        
        // Electronic
        ['Daft Punk', 'Random Access Memories', 34.99, 5, 'mint', 'A tribute to late 70s and early 80s American music.', 2013, 'Electronic'],
        ['Kraftwerk', 'The Man-Machine', 26.50, 5, 'very_good', 'Pioneering electronic music from Germany.', 1978, 'Electronic']
    ];

    $insert_sql = "INSERT INTO products (name, description, price, category_id, artist, genre, release_year, record_condition, stock_quantity, image_url, is_featured) 
                   SELECT ?, ?, ?, ?, ?, ?, ?, ?, 10, '', 1 
                   WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = ?)";
    
    $stmt = $db->prepare($insert_sql);

    $count = 0;
    foreach ($products as $p) {
        // 参数: name, desc, price, cat_id, artist, genre, year, condition, name(check)
        $stmt->execute([$p[1], $p[5], $p[2], $p[3], $p[0], $p[7], $p[6], $p[4], $p[1]]);
        if ($stmt->rowCount() > 0) $count++;
    }

    echo "<span style='color: green;'>? Added $count new products to the database.</span><br>";

    // ==========================================
    // 4. 插入示例论坛帖子 (需要关联一个用户)
    // ==========================================
    echo "<h3>3. Seeding Forum Posts...</h3>";
    
    // 查找任意一个用户 ID
    $user_check = $db->query("SELECT id FROM users LIMIT 1");
    $user = $user_check->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $user_id = $user['id'];
        $check_posts = $db->query("SELECT count(*) FROM forum_posts")->fetchColumn();
        
        if ($check_posts == 0) {
            $sql = "INSERT INTO forum_posts (user_id, category_id, title, content, views, replies, is_pinned) VALUES 
            ($user_id, 1, 'Welcome to the Vinyl Vintage Community!', 'Introduce yourself here!', 154, 0, 1),
            ($user_id, 2, 'Best way to clean old records?', 'Do you use glue or special kits?', 45, 0, 0),
            ($user_id, 1, 'Beatles vs Stones?', 'Who do you prefer and why?', 89, 0, 0)";
            $db->exec($sql);
            echo "<span style='color: green;'>? Sample forum posts created.</span><br>";
        } else {
            echo "<span style='color: gray;'>- Forum posts already exist.</span><br>";
        }
    } else {
        echo "<span style='color: red;'>? No users found. Please register an account on the website first to generate forum posts.</span><br>";
    }

    echo "<hr><h3>? All Repairs Complete!</h3>";
    echo "<p><a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Homepage</a></p>";
    echo "</div>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>