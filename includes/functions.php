<?php
// 常用函数集合

/**
 * 安全过滤输入数据
 * @param string $data 需要过滤的数据
 * @return string 过滤后的数据
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * 验证电子邮件格式
 * @param string $email 需要验证的电子邮件
 * @return bool 是否为有效的电子邮件格式
 */
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * 验证用户名格式（仅允许字母、数字和下划线，3-20个字符）
 * @param string $username 需要验证的用户名
 * @return bool 是否为有效的用户名格式
 */
function is_valid_username($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

/**
 * 验证密码强度
 * @param string $password 需要验证的密码
 * @return bool 密码是否足够强
 */
function is_strong_password($password) {
    // 至少8个字符，包含大小写字母和数字
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password);
}

/**
 * 生成随机令牌
 * @param int $length 令牌长度
 * @return string 生成的随机令牌
 */
function generate_token($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * 重定向到指定页面
 * @param string $location 目标URL
 */
function redirect_to($location) {
    header("Location: $location");
    exit;
}

/**
 * 检查用户是否已登录
 * @return bool 用户是否已登录
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * 获取当前登录用户的ID
 * @return int|null 用户ID，如果未登录则为null
 */
function get_current_user_id() {
    return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
}

/**
 * 设置提示消息到会话中
 * @param string $message 消息内容
 * @param string $type 消息类型 (success, error, warning, info)
 */
function set_flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = array(
        'message' => $message,
        'type' => $type
    );
}

/**
 * 获取并清除会话中的提示消息
 * @return array|null 消息数组，如果没有则为null
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * 输出提示消息的HTML
 */
function display_flash_message() {
    $flash = get_flash_message();
    if ($flash) {
        echo '<div class="alert alert-' . $flash['type'] . '">';
        echo $flash['message'];
        echo '</div>';
    }
}
?> 