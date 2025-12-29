<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';
$page_title = "Login - Vinyl Vintage Records";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    $errors = [];
    
    if(empty($username) || empty($password)) {
        $errors[] = "Please enter both username and password";
    }
    
    if(empty($errors)) {
        $query = "SELECT id, username, password, role, first_name FROM users WHERE username = ? OR email = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$username, $username]);
        
        if($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['first_name'] = $user['first_name'];
                
                if($remember) {
                    setcookie('user_login', $username, time() + (30 * 24 * 60 * 60), '/');
                }
                
                // Update cart count in session
                $cart_query = "SELECT SUM(quantity) as cart_count FROM cart WHERE user_id = ?";
                $cart_stmt = $db->prepare($cart_query);
                $cart_stmt->execute([$user['id']]);
                $cart_data = $cart_stmt->fetch(PDO::FETCH_ASSOC);
                $_SESSION['cart_count'] = $cart_data['cart_count'] ?? 0;
                
                header("Location: " . BASE_PATH . "index.php");
                exit();
            } else {
                $errors[] = "Invalid password";
            }
        } else {
            $errors[] = "User not found";
        }
    }
}

include dirname(dirname(__FILE__)) . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Login to Your Account</h4>
            </div>
            <div class="card-body">
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $error): ?>
                            <div><?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username or Email</label>
                        <input type="text" class="form-control" id="username" name="username" 
                               value="<?php echo isset($_COOKIE['user_login']) ? $_COOKIE['user_login'] : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" 
                               <?php echo isset($_COOKIE['user_login']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="<?php echo BASE_PATH; ?>auth/register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>