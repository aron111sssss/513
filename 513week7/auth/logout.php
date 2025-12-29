<?php
require_once dirname(dirname(__FILE__)) . '/config/config.php';

// Destroy all session data
$_SESSION = array();
session_destroy();

// Clear remember me cookie
setcookie('user_login', '', time() - 3600, '/');

header("Location: " . BASE_PATH . "index.php");
exit();
?>