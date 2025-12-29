<?php
// fill_forum.php - 论坛自动灌水工具 (修复版：强制重置表结构)
require_once 'config/database.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>Forum Content Generator (论坛内容生成器)</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();

    // ==========================================
    // 第一步：强制重置论坛表 (解决列名不匹配问题)
    // ==========================================
    
    // 1. 先删除旧表 (注意顺序：先删回帖，再删主题，避免外键报错)
    $db->exec("DROP TABLE IF EXISTS forum_replies");
    $db->exec("DROP TABLE IF EXISTS forum_topics");
    echo "<p style='color:orange'>? Old forum tables dropped (cleared).</p>";

    // 2. 创建主题表 (Topics) - 确保包含 id, user_id, title, content
    $sql_topics = "CREATE TABLE forum_topics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(255) NOT NULL,
        content TEXT NOT NULL,
        views INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $db->exec($sql_topics);

    // 3. 创建回复表 (Replies) - 确保包含 topic_id
    $sql_replies = "CREATE TABLE forum_replies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        topic_id INT NOT NULL,
        user_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (topic_id) REFERENCES forum_topics(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    $db->exec($sql_replies);
    
    echo "<p style='color:green'>? New forum tables created successfully.</p>";

    // ==========================================
    // 第二步：获取“普通用户”列表 (排除 Admin)
    // ==========================================
    
    $stmt = $db->query("SELECT id, username FROM users WHERE role != 'admin'");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) < 1) {
        die("<h3 style='color:red'>Error: No customers found!</h3><p>Please run <a href='add_40_users.php'>add_40_users.php</a> first.</p>");
    }
    
    echo "<p>Found " . count($users) . " customers ready to post.</p>";

    // ==========================================
    // 第三步：准备内容库
    // ==========================================
    
    $topic_titles = [
        "Best turntable for beginners?", "How to clean vintage vinyl records?", "My copy of Dark Side of the Moon skips...",
        "Just received my order! Packaging was great.", "Anyone else love Jazz from the 50s?", "Looking for a rare Beatles album",
        "Digital vs Vinyl: What do you prefer?", "Shipping times to Australia?", "Review: The new Kendrick Lamar pressing",
        "Storage tips for a growing collection"
    ];

    $topic_contents = [
        "I'm looking to get into vinyl collecting. Any recommendations for a good starter setup under $300?",
        "I found some old records in my attic but they are dusty. Is wood glue method safe?",
        "Does anyone else have issues with the 2016 remaster? Mine seems to loop on track 3.",
        "Shoutout to Vinyl Vintage team! My records arrived in perfect condition today.",
        "Miles Davis is the goat. Discuss.",
        "I've been hunting for a mint condition Abbey Road first pressing. Hard to find!",
        "I love the ritual of playing a record, but digital is so convenient. Thoughts?",
        "Does anyone know how long standard shipping takes? I ordered 3 days ago.",
        "The sound quality on this new release is insane. Highly recommended!",
        "I'm running out of shelf space. Do you guys use crates or shelves?"
    ];

    $reply_contents = [
        "Totally agree with you!", "I prefer the Audio-Technica LP60 for beginners.", "Great post, thanks for sharing.",
        "Mine arrived quickly too.", "Have you checked the 'Products' page?", "Wood glue works but be careful.",
        "Jazz on vinyl just sounds warmer.", "Good question, I'm wondering the same thing.", "Nice! I need to buy that one.",
        "Welcome to the community!", "I actually disagree, the original pressing sounds better.",
        "Try replacing your needle, that might fix the skipping.", "Wow, nice collection!",
        "Shipping took about 5 days for me.", "I use IKEA Kallax shelves, they fit records perfectly."
    ];

    // ==========================================
    // 第四步：生成数据
    // ==========================================

    // 1. 生成话题
    echo "<h3>Creating Topics...</h3><ul>";
    $topic_ids = [];
    
    for ($i = 0; $i < 10; $i++) {
        $random_user = $users[array_rand($users)];
        $title = $topic_titles[$i];
        $content = $topic_contents[$i];
        $time = date('Y-m-d H:i:s', mt_rand(strtotime('-30 days'), time()));

        $stmt = $db->prepare("INSERT INTO forum_topics (user_id, title, content, created_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$random_user['id'], $title, $content, $time]);
        $topic_ids[] = $db->lastInsertId();
        
        echo "<li>Topic: '<strong>$title</strong>' by <em>{$random_user['username']}</em></li>";
    }
    echo "</ul>";

    // 2. 生成回复
    echo "<h3>Creating Replies...</h3><ul>";
    
    for ($i = 0; $i < 50; $i++) {
        $random_topic_id = $topic_ids[array_rand($topic_ids)];
        $random_user = $users[array_rand($users)];
        $content = $reply_contents[array_rand($reply_contents)];
        $time = date('Y-m-d H:i:s', mt_rand(strtotime('-29 days'), time()));

        // 这里现在的表结构肯定是新的，包含了 topic_id，所以不会报错了
        $stmt = $db->prepare("INSERT INTO forum_replies (topic_id, user_id, content, created_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$random_topic_id, $random_user['id'], $content, $time]);
        
        if ($i < 5) echo "<li>Reply by <em>{$random_user['username']}</em> on Topic #$random_topic_id</li>";
    }
    echo "<li>... and 45 more replies.</li></ul>";

    echo "<h2 style='color:green'>Success! The forum is now populated.</h2>";
    echo "<a href='forum.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Visit Forum</a>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
echo "</div>";
?>