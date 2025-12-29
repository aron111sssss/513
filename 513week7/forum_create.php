<?php
require_once 'config/config.php';

// 1. 检查是否登录
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must be logged in to create a topic.";
    header("Location: auth/login.php");
    exit();
}

$page_title = "Create New Topic";
$error = '';
$categories = ['General Discussion', 'Record Collecting', 'Audio Setup & Gear', 'Music Reviews'];

// 2. 处理表单提交
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $content = trim($_POST['content']);
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        $error = "Title and Content cannot be empty.";
    } else {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            $stmt = $db->prepare("INSERT INTO forum_topics (user_id, title, category, content) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $category, $content])) {
                header("Location: forum.php"); // 发布成功回论坛首页
                exit();
            } else {
                $error = "Something went wrong.";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5" style="max-width: 800px;">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-pen me-2"></i>Create New Topic</h4>
        </div>
        <div class="card-body p-4">
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label fw-bold">Topic Title</label>
                    <input type="text" name="title" class="form-control form-control-lg" placeholder="What's on your mind?" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Category</label>
                    <select name="category" class="form-select">
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Content</label>
                    <textarea name="content" class="form-control" rows="8" placeholder="Write your post here..." required></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="forum.php" class="text-secondary text-decoration-none">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Post Topic</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>