<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';
$page_title = "Products - Vinyl Vintage Records";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
    
    if ($category_id > 0) {
        $query = "SELECT p.*, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.stock_quantity > 0 AND p.category_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$category_id]);
    } else {
        $query = "SELECT p.*, c.name as category_name FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.stock_quantity > 0";
        $stmt = $db->prepare($query);
        $stmt->execute();
    }
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $categories_query = "SELECT * FROM categories";
    $categories_stmt = $db->prepare($categories_query);
    $categories_stmt->execute();
    $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $products = [];
    $categories = [];
}

include dirname(dirname(__FILE__)) . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Categories</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="<?php echo BASE_PATH; ?>products/index.php" class="list-group-item list-group-item-action <?php echo $category_id == 0 ? 'active' : ''; ?>">All Products</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?php echo BASE_PATH; ?>products/index.php?category=<?php echo $cat['id']; ?>" class="list-group-item list-group-item-action <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-lg-9">
            <h2 class="mb-4 fw-bold">Vinyl Collection</h2>
            
            <?php if (!empty($products)): ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-4">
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
                                    <h5 class="card-title fw-bold mb-1 text-truncate"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="text-muted small mb-2"><?php echo htmlspecialchars($product['artist']); ?></p>
                                    <h4 class="text-primary fw-bold mb-3">$<?php echo number_format($product['price'], 2); ?></h4>
                                    
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="<?php echo BASE_PATH; ?>products/view.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">Details</a>
                                        
                                        <form method="POST" action="<?php echo BASE_PATH; ?>cart/add_to_cart.php">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-cart-plus"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No products found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>