<?php
session_start();
require_once 'functions.php';

// 清除所有会话变量
$_SESSION = array();

// 如果需要删除会话cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 销毁会话
session_destroy();

// 设置退出消息
session_start();
set_flash_message("您已成功退出登录", "info");

// 重定向回首页或指定页面
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : "../index.php";
redirect_to($redirect);
?> 