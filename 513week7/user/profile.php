<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 强制登录检查
if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE_PATH . "auth/login.php");
    exit();
}

$page_title = "My Profile - Vinyl Vintage";
include dirname(dirname(__FILE__)) . '/includes/header.php';

// 获取最新用户信息
$database = new Database();
$db = $database->getConnection();
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white p-4">
                    <h3 class="mb-0"><i class="fas fa-user-circle me-2"></i>My Profile</h3>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4 align-items-center">
                        <div class="col-auto">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                <span class="display-4 text-primary fw-bold">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </span>
                            </div>
                        </div>
                        <div class="col">
                            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
                            <p class="text-muted mb-0">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                            <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'danger' : 'success'; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>