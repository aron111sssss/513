<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';
$page_title = "Shopping Cart - Vinyl Vintage Records";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$cart_items = [];
$subtotal = 0;
$total_items = 0;

try {
    $database = new Database();
    $db = $database->getConnection();

    // 逻辑修复：严格分离数据源
    if (isset($_SESSION['user_id'])) {
        // SCENARIO 1: 已登录用户 -> 只从数据库读取
        // 绝对不要 fallback 到 session，否则删除操作会无效
        $user_id = $_SESSION['user_id'];
        
        $query = "SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.stock_quantity, p.artist, p.image_url 
                  FROM cart c 
                  JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$user_id]);
        $db_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($db_items as $item) {
            $item['total_price'] = $item['price'] * $item['quantity'];
            $cart_items[] = $item;
        }
    } 
    else {
        // SCENARIO 2: 游客 -> 只从 Session 读取
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $product_id => $item) {
                $cart_items[] = [
                    'cart_id' => $product_id, // 游客模式下 cart_id 就是 product_id
                    'product_id' => $product_id,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'stock_quantity' => $item['stock_quantity'] ?? 100,
                    'artist' => $item['artist'],
                    'image_url' => $item['image_url'] ?? null,
                    'total_price' => $item['price'] * $item['quantity']
                ];
            }
        }
    }

    // 计算总金额
    foreach ($cart_items as $item) {
        $subtotal += $item['total_price'];
        $total_items += $item['quantity'];
    }
    
    // 更新导航栏红点
    $_SESSION['cart_count'] = $total_items;

} catch (Exception $e) {
    $_SESSION['error'] = "Error loading cart: " . $e->getMessage();
}

include dirname(dirname(__FILE__)) . '/includes/header.php';
?>

<div class="py-5">
    <h1 class="mb-4 fw-bold"><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h1>
    
    <div class="row">
        <?php if (empty($cart_items)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center bg-white">
                    <div class="card-body">
                        <div class="mb-3 text-muted opacity-25">
                            <i class="fas fa-shopping-basket fa-4x"></i>
                        </div>
                        <h3>Your cart is empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added any records yet.</p>
                        <a href="<?php echo BASE_PATH; ?>products/index.php" class="btn btn-primary px-4 py-2 fw-bold">
                            Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-light rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-compact-disc fa-2x text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                    <small class="text-muted"><?php echo htmlspecialchars($item['artist']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td>
                                            <form method="POST" action="<?php echo BASE_PATH; ?>cart/update_cart.php" class="d-flex align-items-center">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                       min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                                       class="form-control form-control-sm text-center me-2" style="width: 60px;">
                                                <button type="submit" class="btn btn-link p-0 text-decoration-none small">Update</button>
                                            </form>
                                        </td>
                                        <td class="fw-bold">$<?php echo number_format($item['total_price'], 2); ?></td>
                                        <td>
                                            <form method="POST" action="<?php echo BASE_PATH; ?>cart/remove_from_cart.php">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <button type="submit" class="btn btn-sm text-danger border-0 bg-transparent p-0" onclick="return confirm('Remove this item?');">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 bg-white">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Tax (8%)</span>
                            <span>$<?php echo number_format($subtotal * 0.08, 2); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="h5 mb-0 fw-bold">Total</span>
                            <span class="h5 mb-0 text-primary fw-bold">$<?php echo number_format($subtotal * 1.08, 2); ?></span>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <button class="btn btn-primary py-2 fw-bold" onclick="alert('Checkout feature coming soon!')">Proceed to Checkout</button>
                            <?php else: ?>
                                <a href="<?php echo BASE_PATH; ?>auth/login.php" class="btn btn-warning py-2 fw-bold text-dark">
                                    Login to Checkout
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_PATH; ?>products/index.php" class="btn btn-outline-secondary">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>