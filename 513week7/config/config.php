<?php
// config/config.php

// 1. 硬编码你的准确网址 (这是最安全的做法)
// 注意：末尾必须保留斜杠 '/'
define('BASE_PATH', 'http://aron1.42web.io/602/513week7/');

// 2. 定义网站名称
define('SITE_NAME', 'Vinyl Vintage Records');

// 3. 错误调试设置
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 4. Session 设置
if (session_status() == PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'httponly' => true
    ]);
    session_start();
}

// 5. 引入数据库
require_once dirname(__FILE__) . '/database.php';
?>