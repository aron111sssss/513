<?php
require_once 'config/config.php';

// 检查 ID
if (!isset($_GET['id'])) {
    header("Location: forum.php");
    exit();
}
$topic_id = $_GET['id'];

try {
    $database = new Database();
    $db = $database->getConnection();

    // 1. 获取话题详情
    $stmt = $db->prepare("SELECT t.*, u.username FROM forum_topics t JOIN users u ON t.user_id = u.id WHERE t.id = ?");
    $stmt->execute([$topic_id]);
    $topic = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$topic) die("Topic not found.");

    // 2. 获取回复列表
    $stmt = $db->prepare("SELECT r.*, u.username FROM forum_replies r JOIN users u ON r.user_id = u.id WHERE r.topic_id = ? ORDER BY r.created_at ASC");
    $stmt->execute([$topic_id]);
    $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $page_title = $topic['title'];

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

include 'includes/header.php';
?>

<div class="bg-light py-5" style="min-height: 80vh;">
    <div class="container">
        <div class="mb-3">
            <a href="forum.php" class="text-decoration-none"><i class="fas fa-arrow-left me-1"></i> Back to Forum</a>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($topic['title']); ?></h2>
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                        <?php echo strtoupper(substr($topic['username'], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?php echo htmlspecialchars($topic['username']); ?></div>
                        <div class="small text-muted"><?php echo date('F j, Y, g:i a', strtotime($topic['created_at'])); ?></div>
                    </div>
                </div>
                <div class="fs-5 text-dark" style="line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($topic['content'])); ?>
                </div>
            </div>
        </div>

        <h5 class="mb-3 fw-bold"><i class="fas fa-reply-all me-2"></i><?php echo count($replies); ?> Replies</h5>

        <?php foreach ($replies as $reply): ?>
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="me-3 text-center">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 40px; height: 40px;">
                                <span class="text-secondary fw-bold"><?php echo strtoupper(substr($reply['username'], 0, 1)); ?></span>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="text-dark"><?php echo htmlspecialchars($reply['username']); ?></strong>
                                <small class="text-muted"><?php echo date('M d, g:i a', strtotime($reply['created_at'])); ?></small>
                            </div>
                            <p class="mb-0 text-secondary"><?php echo nl2br(htmlspecialchars($reply['content'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body bg-light">
                <h6 class="fw-bold">Leave a reply</h6>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <form>
                        <textarea class="form-control mb-2" rows="3" placeholder="Join the discussion..."></textarea>
                        <button type="button" class="btn btn-primary" onclick="alert('Reply feature coming soon!')">Post Reply</button>
                    </form>
                <?php else: ?>
                    <p class="mb-0"><a href="auth/login.php">Login</a> to verify your account and reply.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>