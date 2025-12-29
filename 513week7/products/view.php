<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 1. 检查是否有 ID 参数
if (!isset($_GET['id'])) {
    header("Location: " . BASE_PATH . "products/index.php");
    exit();
}

$product_id = $_GET['id'];

try {
    $database = new Database();
    $db = $database->getConnection();

    // 2. 查询产品详情 (关联分类表获取分类名称)
    $query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.id = ?";
    $stmt = $db->prepare($query);
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        // 如果找不到产品，跳回列表
        header("Location: " . BASE_PATH . "products/index.php");
        exit();
    }
    
    $page_title = $product['name'];

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

include dirname(dirname(__FILE__)) . '/includes/header.php';
?>

<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="row g-0">
            
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center" style="min-height: 400px;">
                <?php if(!empty($product['image_url'])): ?>
                    <img src="<?php echo BASE_PATH . htmlspecialchars($product['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="img-fluid" 
                         style="max-height: 400px; padding: 20px; object-fit: contain;">
                <?php else: ?>
                    <i class="fas fa-compact-disc fa-10x text-primary opacity-25"></i>
                <?php endif; ?>
            </div>

            <div class="col-md-7">
                <div class="card-body p-4 p-lg-5">
                    <h1 class="fw-bold mb-1"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="text-muted fs-5 mb-3">by <?php echo htmlspecialchars($product['artist']); ?></p>
                    
                    <h2 class="text-primary fw-bold mb-4">$<?php echo number_format($product['price'], 2); ?></h2>

                    <div class="row mb-4">
                        <div class="col-6 mb-3">
                            <span class="fw-bold d-block text-secondary small text-uppercase">Category</span>
                            <?php echo htmlspecialchars($product['category_name']); ?>
                        </div>
                        <div class="col-6 mb-3">
                            <span class="fw-bold d-block text-secondary small text-uppercase">Genre</span>
                            <?php echo htmlspecialchars($product['genre']); ?>
                        </div>
                        <div class="col-12">
                            <span class="fw-bold d-block text-secondary small text-uppercase mb-1">Description</span>
                            <p class="text-muted"><?php echo htmlspecialchars($product['description']); ?></p>
                        </div>
                    </div>

                    <div class="mb-4">
                        <span class="fw-bold me-2">Stock Status:</span>
                        <?php if($product['stock_quantity'] > 0): ?>
                            <span class="badge bg-success">In Stock (<?php echo $product['stock_quantity']; ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Out of Stock</span>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <?php if($product['stock_quantity'] > 0): ?>
                            <form method="POST" action="<?php echo BASE_PATH; ?>cart/add_to_cart.php" class="d-flex align-items-center">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg px-4" disabled>Out of Stock</button>
                        <?php endif; ?>
                        
                        <a href="<?php echo BASE_PATH; ?>products/index.php" class="btn btn-outline-secondary btn-lg px-4">Back to List</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>