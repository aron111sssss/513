<?php
// update_forum_categories.php - 数据库升级工具
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    echo "<h3>Updating Database Structure...</h3>";

    // 1. 给 forum_topics 表添加 category 列 (如果不存在)
    // 我们先尝试查询一下，如果报错说明列不存在
    try {
        $db->query("SELECT category FROM forum_topics LIMIT 1");
        echo "<p style='color:orange'>Column 'category' already exists.</p>";
    } catch (Exception $e) {
        $db->exec("ALTER TABLE forum_topics ADD COLUMN category VARCHAR(50) NOT NULL DEFAULT 'General Discussion'");
        echo "<p style='color:green'>? Added 'category' column to forum_topics.</p>";
    }

    // 2. 给现有的帖子随机分配分类
    $categories = ['General Discussion', 'Record Collecting', 'Audio Setup & Gear', 'Music Reviews'];
    
    $stmt = $db->query("SELECT id FROM forum_topics");
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($ids as $id) {
        $random_cat = $categories[array_rand($categories)];
        $update = $db->prepare("UPDATE forum_topics SET category = ? WHERE id = ?");
        $update->execute([$random_cat, $id]);
    }

    echo "<p style='color:green'>? Assigned random categories to existing " . count($ids) . " topics.</p>";
    echo "<h3>Done! You can now delete this file.</h3>";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>