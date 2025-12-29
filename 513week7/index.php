<?php
require_once dirname(__FILE__) . '/config/config.php';
$page_title = "Home - Vinyl Vintage Records";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        // 获取推荐产品
        $featured_query = "SELECT * FROM products WHERE is_featured = TRUE AND stock_quantity > 0 LIMIT 8";
        $featured_stmt = $db->prepare($featured_query);
        $featured_stmt->execute();
        $featured_products = $featured_stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 获取分类
        $categories_query = "SELECT * FROM categories LIMIT 6";
        $categories_stmt = $db->prepare($categories_query);
        $categories_stmt->execute();
        $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $featured_products = [];
        $categories = [];
    }
} catch (Exception $e) {
    $featured_products = [];
    $categories = [];
}

include dirname(__FILE__) . '/includes/header.php';
?>

<section class="hero-section text-white py-5 mb-5 rounded-3" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);">
    <div class="container py-5">
        <div class="row align-items-center text-center text-lg-start">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Discover Rare Vinyl Records</h1>
                <p class="lead mb-4 opacity-90">Explore our curated collection of vintage vinyl records from classic artists across all genres.</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="<?php echo BASE_PATH; ?>products/index.php" class="btn btn-light btn-lg text-primary fw-bold px-4">Shop Now</a>
                    <a href="<?php echo BASE_PATH; ?>about.php" class="btn btn-outline-light btn-lg px-4">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-record-vinyl fa-10x text-warning fa-spin" style="animation-duration: 10s; opacity: 0.9;"></i>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Browse Categories</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?php echo BASE_PATH; ?>products/index.php?category=<?php echo $cat['id']; ?>" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm text-center py-4 hover-lift">
                        <div class="card-body">
                            <i class="fas fa-music fa-2x text-primary mb-3"></i>
                            <h6 class="card-title text-dark fw-bold mb-0"><?php echo htmlspecialchars($cat['name']); ?></h6>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold mb-0">Featured Collection</h2>
            <a href="<?php echo BASE_PATH; ?>products/index.php" class="btn btn-outline-primary">View All</a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featured_products as $product): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="card-img-top bg-white d-flex align-items-center justify-content-center position-relative overflow-hidden" style="height: 250px;">
                            
                            <div class="position-absolute top-0 start-0 m-2 px-2 py-1 bg-white rounded-pill shadow-sm text-primary fw-bold" style="font-size: 0.75rem; z-index: 10;">
                                <i class="fas fa-record-vinyl me-1"></i> Vinyl Vintage
                            </div>

                            <?php if(!empty($product['image_url'])): ?>
                                <img src="<?php echo BASE_PATH . htmlspecialchars($product['image_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="img-fluid w-100 h-100" style="object-fit: cover;">
                            <?php else: ?>
                                <i class="fas fa-compact-disc fa-6x text-secondary opacity-25"></i>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body text-center">
                            <h6 class="card-title fw-bold mb-1 text-truncate"><?php echo htmlspecialchars($product['name']); ?></h6>
                            <p class="text-muted small mb-2 text-truncate"><?php echo htmlspecialchars($product['artist']); ?></p>
                            <h5 class="text-primary fw-bold mb-3">$<?php echo number_format($product['price'], 2); ?></h5>
                            
                            <div class="d-grid gap-2">
                                <a href="<?php echo BASE_PATH; ?>products/view.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include dirname(__FILE__) . '/includes/footer.php'; ?>