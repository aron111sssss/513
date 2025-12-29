<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_PATH . "auth/login.php");
    exit();
}

$page_title = "My Orders - Vinyl Vintage";
include dirname(dirname(__FILE__)) . '/includes/header.php';
?>

<div class="container py-5">
    <h2 class="mb-4">My Orders</h2>
    <div class="alert alert-info">No orders found.</div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>