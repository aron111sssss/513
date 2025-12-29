[file name]: subscribe_list.php
[file content begin]
<?php
require_once 'config/config.php';
$page_title = "Subscribe List - Vinyl Vintage Records";

// 硬编码的20个用户数据（从前五个代码中提取）
$subscribers = [
    ['first_name' => 'Emily', 'last_name' => 'Johnson', 'email' => 'emily.johnson@email.com'],
    ['first_name' => 'Michael', 'last_name' => 'Chen', 'email' => 'michael.chen@example.com'],
    ['first_name' => 'Sarah', 'last_name' => 'Williams', 'email' => 'sarah.williams@mail.com'],
    ['first_name' => 'David', 'last_name' => 'Rodriguez', 'email' => 'd.rodriguez@test.com'],
    ['first_name' => 'Jennifer', 'last_name' => 'Brown', 'email' => 'jennifer.b@sample.com'],
    ['first_name' => 'James', 'last_name' => 'Taylor', 'email' => 'james.taylor@demo.com'],
    ['first_name' => 'Maria', 'last_name' => 'Garcia', 'email' => 'maria.garcia@email.com'],
    ['first_name' => 'Robert', 'last_name' => 'Smith', 'email' => 'robert.smith@example.com'],
    ['first_name' => 'Lisa', 'last_name' => 'Anderson', 'email' => 'lisa.anderson@mail.com'],
    ['first_name' => 'Thomas', 'last_name' => 'Wilson', 'email' => 'thomas.wilson@test.com'],
    ['first_name' => 'Amanda', 'last_name' => 'Martinez', 'email' => 'a.martinez@sample.com'],
    ['first_name' => 'Christopher', 'last_name' => 'Lee', 'email' => 'chris.lee@demo.com'],
    ['first_name' => 'Jessica', 'last_name' => 'Davis', 'email' => 'jessica.davis@email.com'],
    ['first_name' => 'Daniel', 'last_name' => 'Thompson', 'email' => 'daniel.t@example.com'],
    ['first_name' => 'Olivia', 'last_name' => 'Parker', 'email' => 'olivia.parker@mail.com'],
    ['first_name' => 'Yisheng', 'last_name' => 'Yang', 'email' => '2071526528@qq.com'],
    ['first_name' => 'Yejian', 'last_name' => 'Ru', 'email' => '2071529528@qq.com'],
    ['first_name' => 'Jianan', 'last_name' => 'Xu', 'email' => '2065224649@qq.com'],
    ['first_name' => 'Zeyu', 'last_name' => 'Liang', 'email' => '200524465@qq.com'],
    ['first_name' => 'Junyi', 'last_name' => 'Hu', 'email' => '2245652155@qq.com']
];

include 'includes/header.php';
?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-users me-2"></i>Subscribe List</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($subscribers as $index => $subscriber): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td>
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            <?php echo htmlspecialchars($subscriber['first_name']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($subscriber['last_name']); ?></td>
                                        <td>
                                            <i class="fas fa-envelope me-2 text-muted"></i>
                                            <?php echo htmlspecialchars($subscriber['email']); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>
                                                Subscribed
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-primary"><?php echo count($subscribers); ?></h5>
                                    <p class="text-muted mb-0">Total Subscribers</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-success">100%</h5>
                                    <p class="text-muted mb-0">Active Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="/602/513week7/index.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
[file content end]