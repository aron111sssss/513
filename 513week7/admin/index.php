<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// 权限检查：必须登录且角色为 admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Access denied. Administrator privileges required.";
    header("Location: " . BASE_PATH . "index.php");
    exit();
}

$page_title = "Admin Dashboard - Manage Users";
include dirname(dirname(__FILE__)) . '/includes/header.php';

// 获取所有用户
$database = new Database();
$db = $database->getConnection();
$stmt = $db->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-users-cog me-2"></i>User Management</h2>
        <span class="badge bg-primary fs-6">Total Users: <?php echo count($users); ?></span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>User Info</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                            <tr>
                                <td class="ps-4 text-muted">#<?php echo $user['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-white border rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="fw-bold text-primary"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></span>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($user['email']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if($user['role'] === 'admin'): ?>
                                        <span class="badge bg-danger">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Customer</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small">
                                    <?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if($user['id'] == $_SESSION['user_id']): ?>
                                        <button class="btn btn-sm btn-secondary" disabled>Current User</button>
                                    <?php else: ?>
                                        <form method="POST" action="delete_user.php" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete user <?php echo $user['username']; ?>? This action cannot be undone.');">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>