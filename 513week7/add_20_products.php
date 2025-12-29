<?php
// 文件名: add_20_products.php
require_once 'config/database.php';

// 开启错误显示
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>Product Database Update Tool (20 Items)</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. 确保分类完整
    $db->exec("INSERT IGNORE INTO categories (id, name, description) VALUES 
        (1, 'Rock', 'Classic and modern rock albums'),
        (2, 'Jazz', 'Jazz and blues records'),
        (3, 'Classical', 'Classical music recordings'),
        (4, 'Hip-Hop', 'Hip-hop and rap vinyl'),
        (5, 'Electronic', 'Electronic and dance music'),
        (6, 'Pop', 'Popular music hits'),
        (7, 'Reggae', 'Reggae and Ska roots')
    ");
    echo "<p style='color:green'>? Categories updated.</p>";

    // 2. 清空现有产品 (防止 ID 冲突)
    $db->exec("SET FOREIGN_KEY_CHECKS = 0"); 
    $db->exec("TRUNCATE TABLE products");
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    echo "<p style='color:orange'>? Old products cleared.</p>";

    // 3. 准备 20 个产品的数据
    // 注意：这里的文件名 (例如 'dark_side.jpg') 必须和你上传的图片文件名完全一致！
    $products = [
        ['The Dark Side of the Moon', 'Pink Floyd', 29.99, 1, 'very_good', 1973, 'Progressive Rock', 15, 'dark_side.jpg'],
        ['Kind of Blue', 'Miles Davis', 24.99, 2, 'mint', 1959, 'Jazz', 8, 'kind_of_blue.jpg'],
        ['Thriller', 'Michael Jackson', 19.99, 6, 'good', 1982, 'Pop', 20, 'thriller.jpg'],
        ['Abbey Road', 'The Beatles', 32.99, 1, 'very_good', 1969, 'Rock', 12, 'abbey_road.jpg'],
        ['Led Zeppelin IV', 'Led Zeppelin', 35.00, 1, 'good', 1971, 'Hard Rock', 5, 'zeppelin_iv.jpg'],
        ['Nevermind', 'Nirvana', 28.50, 1, 'mint', 1991, 'Grunge', 10, 'nevermind.jpg'],
        ['Rumours', 'Fleetwood Mac', 25.99, 1, 'very_good', 1977, 'Soft Rock', 14, 'rumours.jpg'],
        ['A Love Supreme', 'John Coltrane', 27.99, 2, 'mint', 1965, 'Jazz', 6, 'love_supreme.jpg'],
        ['Time Out', 'Dave Brubeck', 22.50, 2, 'good', 1959, 'Jazz', 9, 'time_out.jpg'],
        ['The Chronic', 'Dr. Dre', 31.99, 4, 'very_good', 1992, 'Hip-Hop', 7, 'chronic.jpg'],
        ['To Pimp a Butterfly', 'Kendrick Lamar', 39.99, 4, 'mint', 2015, 'Hip-Hop', 11, 'butterfly.jpg'],
        ['Illmatic', 'Nas', 29.99, 4, 'good', 1994, 'Hip-Hop', 8, 'illmatic.jpg'],
        ['Random Access Memories', 'Daft Punk', 34.99, 5, 'mint', 2013, 'Electronic', 15, 'random_access.jpg'],
        ['The Man-Machine', 'Kraftwerk', 26.50, 5, 'very_good', 1978, 'Electronic', 4, 'man_machine.jpg'],
        ['Symphony No. 9', 'Beethoven', 45.00, 3, 'mint', 1980, 'Classical', 3, 'symphony9.jpg'],
        ['Purple Rain', 'Prince', 21.99, 6, 'very_good', 1984, 'Pop Rock', 13, 'purple_rain.jpg'],
        ['Back in Black', 'AC/DC', 23.50, 1, 'good', 1980, 'Hard Rock', 18, 'back_in_black.jpg'],
        ['Legend', 'Bob Marley', 24.99, 7, 'very_good', 1984, 'Reggae', 25, 'legend.jpg'],
        ['Hotel California', 'Eagles', 18.99, 1, 'fair', 1976, 'Rock', 6, 'hotel_california.jpg'],
        ['OK Computer', 'Radiohead', 29.50, 1, 'mint', 1997, 'Alt Rock', 9, 'ok_computer.jpg']
    ];

    // 4. 插入数据库
    $sql = "INSERT INTO products (name, artist, price, category_id, record_condition, release_year, genre, stock_quantity, image_url, description, is_featured) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);

    // 图片存储的前缀路径
    $base_path = 'assets/images/products/'; 

    $count = 0;
    foreach ($products as $p) {
        // 组合完整路径: assets/images/products/filename.jpg
        $image_full_path = $base_path . $p[8];
        $description = "This is a " . $p[4] . " condition vinyl record of " . $p[0] . " by " . $p[1] . ". Released in " . $p[5] . ".";
        
        // 前 8 个设为推荐
        $is_featured = ($count < 8) ? 1 : 0;

        $stmt->execute([
            $p[0], // name
            $p[1], // artist
            $p[2], // price
            $p[3], // category_id
            $p[4], // condition
            $p[5], // year
            $p[6], // genre
            $p[7], // stock
            $image_full_path, // image_url
            $description,
            $is_featured
        ]);
        $count++;
    }

    echo "<h3 style='color:green'>Success! Added $count new products.</h3>";
    echo "<p>Now, please ensure you upload the actual .jpg files to: <strong>$base_path</strong></p>";
    echo "<a href='products/index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Products</a>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
echo "</div>";
?>