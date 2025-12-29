<?php
// check_images.php - 图片路径诊断工具
require_once 'config/config.php';

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>Image Path Diagnostic Tool (图片路径诊断)</h2>";

// 1. 检查文件夹是否存在
$target_dir = dirname(__FILE__) . '/assets/images/products/';
echo "<p><strong>Checking Directory:</strong> " . $target_dir . "</p>";

if (is_dir($target_dir)) {
    echo "<p style='color:green'>? Directory found (文件夹存在).</p>";
} else {
    echo "<p style='color:red; font-size: 1.2em;'>? Directory NOT found (文件夹不存在)!</p>";
    echo "<p>Please create the folders inside your root directory: <strong>assets</strong> -> <strong>images</strong> -> <strong>products</strong></p>";
    exit(); // 如果文件夹都没有，后面不用查了
}

// 2. 检查具体的 3 张图片是否存在
$test_images = ['dark_side.jpg', 'kind_of_blue.jpg', 'thriller.jpg'];

echo "<h3>Checking specific files:</h3>";
echo "<ul>";

foreach ($test_images as $img) {
    $full_path = $target_dir . $img;
    if (file_exists($full_path)) {
        echo "<li style='color:green'>? Found: $img <br><small>(Size: " . filesize($full_path) . " bytes)</small></li>";
        
        // 尝试显示图片
        $url = BASE_PATH . 'assets/images/products/' . $img;
        echo "<br><img src='$url' style='height: 50px; border: 1px solid #ccc;'> <a href='$url' target='_blank'>Click to open</a><br><br>";
        
    } else {
        echo "<li style='color:red'>? Missing: $img</li>";
        echo "<small>Server looked for: $full_path</small><br><br>";
    }
}
echo "</ul>";

// 3. 列出该文件夹下实际有什么文件 (防止大小写问题)
echo "<h3>Files actually inside 'assets/images/products/':</h3>";
$files = scandir($target_dir);
$found_any = false;
echo "<ul>";
foreach ($files as $file) {
    if ($file != '.' && $file != '..') {
        echo "<li>$file</li>";
        $found_any = true;
    }
}
if (!$found_any) {
    echo "<li style='color:orange'>The folder is empty (文件夹是空的).</li>";
}
echo "</ul>";

echo "</div>";
?>