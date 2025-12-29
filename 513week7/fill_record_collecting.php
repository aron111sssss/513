<?php
// fill_record_collecting.php - 专门给 "Record Collecting" 分类补充内容
require_once 'config/database.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<div style='font-family: sans-serif; padding: 20px; line-height: 1.6;'>";
echo "<h2>Category Filler: Record Collecting</h2>";

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. 获取普通用户列表 (用来发帖)
    $stmt = $db->query("SELECT id, username FROM users WHERE role != 'admin'");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) < 1) {
        die("<h3 style='color:red'>Error: No users found. Please run add_40_users.php first.</h3>");
    }

    // 2. 准备专门针对 "Record Collecting" 的话题
    $topics_data = [
        [
            "title" => "The Holy Grail you are still hunting for?",
            "content" => "We all have that one record that eludes us. For me, it is the original pressing of 'Velvet Underground & Nico' with the peelable banana. What is yours?"
        ],
        [
            "title" => "Best way to clean old records?",
            "content" => "I just bought a haul from a garage sale but they are super dusty. Do you use wood glue, spin clean, or just soap and water? I don't want to damage them."
        ],
        [
            "title" => "How do you organize your collection?",
            "content" => "Autobiographical? Genre? Color? I am currently drowning in records and need a better system. Thinking of switching to alphabetical by artist."
        ],
        [
            "title" => "Discogs vs eBay for rare finds",
            "content" => "Where do you guys have better luck? I feel like eBay prices are getting crazy lately, but Discogs shipping can be a nightmare."
        ],
        [
            "title" => "Warning: Scammers on eBay",
            "content" => "Just a heads up to the community. Beware of seller 'VinylKing99', they are selling bootlegs as originals. Always check the matrix numbers!"
        ],
        [
            "title" => "Japanese Pressings - are they worth the hype?",
            "content" => "I keep hearing that Japanese pressings sound better because of the virgin vinyl they used in the 80s. Is it true or just a myth?"
        ],
        [
            "title" => "My best flea market find ever!",
            "content" => "You won't believe it. I found a mint copy of 'Kind of Blue' for $2 yesterday. The seller had no idea what he had. What's your best score?"
        ],
        [
            "title" => "Plastic outer sleeves: Polypropylene vs Polyethylene?",
            "content" => "I need to buy a new pack of 100 sleeves. Which material is clearer and doesn't get cloudy over time?"
        ]
    ];

    // 3. 插入话题
    echo "<ul>";
    $category = "Record Collecting"; // 指定分类

    foreach ($topics_data as $topic) {
        $random_user = $users[array_rand($users)]; // 随机选个用户
        $time = date('Y-m-d H:i:s', mt_rand(strtotime('-7 days'), time())); // 最近7天内

        $sql = "INSERT INTO forum_topics (user_id, title, category, content, created_at) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$random_user['id'], $topic['title'], $category, $topic['content'], $time]);

        echo "<li>Added: <strong>{$topic['title']}</strong> (by {$random_user['username']})</li>";
    }
    echo "</ul>";

    echo "<h3 style='color:green'>Success! Added " . count($topics_data) . " topics to 'Record Collecting'.</h3>";
    echo "<p><a href='forum.php?category=Record Collecting' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Category</a></p>";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
echo "</div>";
?>