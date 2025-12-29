<?php

require_once dirname(dirname(__FILE__)) . '/config/config.php';

$page_title = "Register - " . SITE_NAME;



if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $database = new Database();

    $db = $database->getConnection();

    

    $username = trim($_POST['username']);

    $email = trim($_POST['email']);

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];

    $first_name = trim($_POST['first_name']);

    $last_name = trim($_POST['last_name']);

    

    $errors = [];

    

    if(empty($username)) $errors[] = "Username is required";

    if(empty($email)) $errors[] = "Email is required";

    if(empty($password)) $errors[] = "Password is required";

    if($password !== $confirm_password) $errors[] = "Passwords do not match";

    

    // Check if username or email already exists

    $query = "SELECT id FROM users WHERE username = ? OR email = ?";

    $stmt = $db->prepare($query);

    $stmt->execute([$username, $email]);

    if($stmt->rowCount() > 0) {

        $errors[] = "Username or email already exists";

    }

    

    if(empty($errors)) {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $verification_token = bin2hex(random_bytes(32));

        

        $query = "INSERT INTO users (username, email, password, first_name, last_name, verification_token) 

                  VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($query);

        

        if($stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $verification_token])) {

            $_SESSION['success'] = "Registration successful! Please login.";

            header("Location: " . BASE_PATH . "auth/login.php");
            exit();

        } else {

            $errors[] = "Registration failed. Please try again.";

        }

    }

}



include dirname(dirname(__FILE__)) . '/includes/header.php';

?>



<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card">

            <div class="card-header">

                <h4 class="mb-0">Create Account</h4>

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

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label for="first_name" class="form-label">First Name</label>

                            <input type="text" class="form-control" id="first_name" name="first_name" required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label for="last_name" class="form-label">Last Name</label>

                            <input type="text" class="form-control" id="last_name" name="last_name" required>

                        </div>

                    </div>

                    

                    <div class="mb-3">

                        <label for="username" class="form-label">Username</label>

                        <input type="text" class="form-control" id="username" name="username" required>

                    </div>

                    

                    <div class="mb-3">

                        <label for="email" class="form-label">Email</label>

                        <input type="email" class="form-control" id="email" name="email" required>

                    </div>

                    

                    <div class="mb-3">

                        <label for="password" class="form-label">Password</label>

                        <input type="password" class="form-control" id="password" name="password" required>

                    </div>

                    

                    <div class="mb-3">

                        <label for="confirm_password" class="form-label">Confirm Password</label>

                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>

                    </div>

                    

                    <button type="submit" class="btn btn-primary w-100">Register</button>

                </form>

                

                <div class="text-center mt-3">

                    <p>Already have an account? <a href="<?php echo BASE_PATH; ?>auth/login.php">Login here</a></p>

                </div>

            </div>

        </div>

    </div>

</div>



<?php include dirname(dirname(__FILE__)) . '/includes/footer.php'; ?>