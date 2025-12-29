<?php
require_once 'config/config.php';
$page_title = "Community Forum - Vinyl Vintage";

// 获取当前选中的分类 (如果有)
$current_category = isset($_GET['category']) ? $_GET['category'] : 'All';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // 构建查询语句 (支持分类筛选)
    $sql = "SELECT t.*, u.username, COUNT(r.id) as reply_count 
            FROM forum_topics t 
            JOIN users u ON t.user_id = u.id 
            LEFT JOIN forum_replies r ON t.id = r.topic_id";
            
    // 如果选了分类，加 WHERE 条件
    if ($current_category != 'All') {
        $sql .= " WHERE t.category = :cat";
    }
    
    $sql .= " GROUP BY t.id ORDER BY t.created_at DESC";
    
    $stmt = $db->prepare($sql);
    
    if ($current_category != 'All') {
        $stmt->bindParam(':cat', $current_category);
    }
    
    $stmt->execute();
    $topics = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 统计数据
    $total_posts = $db->query("SELECT COUNT(*) FROM forum_topics")->fetchColumn();
    $total_members = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

} catch (Exception $e) {
    $topics = [];
    $error = "Error: " . $e->getMessage();
}

include 'includes/header.php';
?>

<div class="bg-light py-4" style="min-height: 80vh;">
    <div class="container">
        <div class="row g-3 text-center mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3 class="fw-bold text-primary mb-0"><?php echo $total_posts; ?></h3>
                    <small class="text-muted">Topics</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3 class="fw-bold text-primary mb-0"><?php echo $total_members; ?></h3>
                    <small class="text-muted">Members</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <h3 class="fw-bold text-success mb-0">Live</h3>
                    <small class="text-muted">Status</small>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold">
                        <i class="fas fa-comments me-2"></i>
                        <?php echo htmlspecialchars($current_category == 'All' ? 'Latest Discussions' : $current_category); ?>
                    </h4>
                    <a href="forum_create.php" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-plus me-1"></i>New Topic
                    </a>
                </div>

                <?php if (empty($topics)): ?>
                    <div class="alert alert-info py-4 text-center">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i><br>
                        No topics found in this category.<br>Be the first to post!
                    </div>
                <?php else: ?>
                    <div class="card shadow-sm border-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($topics as $topic): ?>
                                <div class="list-group-item p-3 list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <div class="d-flex align-items-start">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3 text-primary fw-bold fs-5" style="width: 45px; height: 45px; flex-shrink: 0;">
                                                <?php echo strtoupper(substr($topic['username'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <h5 class="mb-1">
                                                    <a href="forum_topic.php?id=<?php echo $topic['id']; ?>" class="text-decoration-none text-dark fw-bold stretched-link">
                                                        <?php echo htmlspecialchars($topic['title']); ?>
                                                    </a>
                                                </h5>
                                                <div class="mb-1">
                                                    <span class="badge bg-secondary bg-opacity-10 text-dark border me-1">
                                                        <?php echo htmlspecialchars($topic['category']); ?>
                                                    </span>
                                                    <small class="text-muted text-truncate d-inline-block" style="max-width: 400px; vertical-align: bottom;">
                                                        <?php echo htmlspecialchars(substr($topic['content'], 0, 80)) . '...'; ?>
                                                    </small>
                                                </div>
                                                <small class="text-muted">
                                                    by <span class="text-primary"><?php echo htmlspecialchars($topic['username']); ?></span> 
                                                    &bull; <?php echo date('M d, Y', strtotime($topic['created_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                        <div class="align-self-center ms-3">
                                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                                <i class="fas fa-comment-alt me-1 text-muted"></i> <?php echo $topic['reply_count']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-3">
                <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 90px;">
                    <div class="card-header bg-white fw-bold py-3">Categories</div>
                    <div class="list-group list-group-flush">
                        <a href="forum.php?category=All" class="list-group-item list-group-item-action <?php echo $current_category == 'All' ? 'active' : ''; ?>">
                            All Topics
                        </a>
                        <a href="forum.php?category=General Discussion" class="list-group-item list-group-item-action <?php echo $current_category == 'General Discussion' ? 'active' : ''; ?>">
                            General Discussion
                        </a>
                        <a href="forum.php?category=Record Collecting" class="list-group-item list-group-item-action <?php echo $current_category == 'Record Collecting' ? 'active' : ''; ?>">
                            Record Collecting
                        </a>
                        <a href="forum.php?category=Audio Setup %26 Gear" class="list-group-item list-group-item-action <?php echo $current_category == 'Audio Setup & Gear' ? 'active' : ''; ?>">
                            Audio Setup & Gear
                        </a>
                        <a href="forum.php?category=Music Reviews" class="list-group-item list-group-item-action <?php echo $current_category == 'Music Reviews' ? 'active' : ''; ?>">
                            Music Reviews
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>