<?php
require_once dirname(__FILE__) . '/config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Create tables
    $sql = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(50),
            last_name VARCHAR(50),
            address TEXT,
            phone VARCHAR(20),
            role ENUM('customer', 'admin') DEFAULT 'customer',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_verified BOOLEAN DEFAULT FALSE,
            verification_token VARCHAR(100)
        )",
        
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        "CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            category_id INT,
            artist VARCHAR(100),
            genre VARCHAR(50),
            release_year INT,
            record_condition ENUM('mint', 'very_good', 'good', 'fair') DEFAULT 'good',
            stock_quantity INT DEFAULT 0,
            image_url VARCHAR(500),
            is_featured BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id)
        )",
        
        "CREATE TABLE IF NOT EXISTS cart (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            product_id INT,
            quantity INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (product_id) REFERENCES products(id)
        )",
        
        "INSERT IGNORE INTO categories (id, name, description) VALUES 
        (1, 'Rock', 'Classic and modern rock albums'),
        (2, 'Jazz', 'Jazz and blues records'),
        (3, 'Classical', 'Classical music recordings'),
        (4, 'Hip-Hop', 'Hip-hop and rap vinyl'),
        (5, 'Electronic', 'Electronic and dance music')",
        
        "INSERT IGNORE INTO products (name, description, price, category_id, artist, genre, release_year, record_condition, stock_quantity, is_featured) VALUES
        ('The Dark Side of the Moon', 'Iconic Pink Floyd album', 29.99, 1, 'Pink Floyd', 'Progressive Rock', 1973, 'very_good', 5, 1),
        ('Kind of Blue', 'Miles Davis jazz masterpiece', 24.99, 2, 'Miles Davis', 'Jazz', 1959, 'mint', 3, 1),
        ('Thriller', 'Michael Jackson bestseller', 19.99, 1, 'Michael Jackson', 'Pop', 1982, 'good', 8, 1)"
    ];
    
    foreach ($sql as $query) {
        $db->exec($query);
    }
    
    echo "<h1>Database Setup Complete</h1>";
    echo "<p>All tables have been created and sample data inserted.</p>";
    echo "<a href='index.php'>Go to Website</a>";
    
} catch (Exception $e) {
    echo "<h1>Database Setup Error</h1>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>