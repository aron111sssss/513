<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(dirname(__FILE__)) . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Vinyl Vintage Records'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-custom {
            background: linear-gradient(90deg, #2c3e50 0%, #3498db 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .dropdown-menu { z-index: 1050; }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo BASE_PATH; ?>index.php">
            <i class="fas fa-record-vinyl me-2"></i>Vinyl Vintage
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto align-items-center">
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>index.php">Home</a></li>
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>products/index.php">Products</a></li>
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>about.php">About</a></li>
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>forum.php">Forum</a></li>
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>recruitment.php">Recruitment</a></li>
                <li class="nav-item px-2"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>contact.php">Contact</a></li>
            </ul>

            <ul class="navbar-nav ms-0 align-items-center d-flex flex-row gap-3">
                <li class="nav-item">
                    <a class="btn btn-outline-light position-relative border-0" href="<?php echo BASE_PATH; ?>cart/index.php">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <?php if(isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                <?php echo $_SESSION['cart_count']; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if(!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>auth/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="<?php echo BASE_PATH; ?>auth/register.php">Register</a></li>
                <?php else: ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; font-weight: bold;">
                                <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                            </div>
                            <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="<?php echo BASE_PATH; ?>users/profile.php"><i class="fas fa-user me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item" href="<?php echo BASE_PATH; ?>users/orders.php"><i class="fas fa-box me-2"></i>My Orders</a></li>
                            
                            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-primary fw-bold" href="<?php echo BASE_PATH; ?>admin/index.php"><i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard</a></li>
                            <?php endif; ?>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?php echo BASE_PATH; ?>auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4 flex-grow-1">
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>