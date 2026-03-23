<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// 如果用户已经登录，重定向到首页
if(is_logged_in()) {
    redirect_to("../index.php");
}

// 处理注册表单提交
if(isset($_POST['register'])) {
    $username = sanitize_input($_POST['username'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $errors = array();
    // 简单校验：非空和两次密码一致
    if(empty($username)) {
        $errors[] = "用户名不能为空";
    }
    if(empty($email)) {
        $errors[] = "电子邮件不能为空";
    } elseif(!is_valid_email($email)) {
        $errors[] = "请输入有效的电子邮件地址";
    }
    if(empty($password)) {
        $errors[] = "密码不能为空";
    }
    if($password !== $confirm_password) {
        $errors[] = "两次输入的密码不一致";
    }
    // 如果验证通过，注册用户
    if(empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute(array($username, $email, $hashed_password));
            $user_id = $conn->lastInsertId();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            set_flash_message("注册成功！欢迎来到饥荒游戏社区，{$username}！", "success");
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : "../index.php";
            redirect_to($redirect);
        } catch(PDOException $e) {
            $errors[] = "注册用户时出错: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册 - 饥荒</title>
    <link rel="stylesheet" href="../styles/main.css">
     <link rel="stylesheet" href="../styles/register.css">
</head>
<body>
    <main>
        <section class="register-section">
            <div class="container">
                <div class="form-container">
                    <div class="register-card">
                        <h1 class="register-title">注册账户</h1>
                        <?php if(isset($errors) && !empty($errors)): ?>
                            <div class="alert alert-error">
                                <ul>
                                    <?php foreach($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <form action="register.php<?php echo isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : ''; ?>" method="post">
                            <div class="form-group">
                               
                                <input type="text" placeholder="用户名" id="username" name="username" class="form-control" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                               
                                <input type="email" placeholder="电子邮件" id="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                               
                                <input type="password" placeholder="密码" id="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group">
                               
                                <input type="password" placeholder="确认密码" id="confirm_password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="register" class="btn btn-submit">注册</button>
                            </div>
                            <div class="form-links">
                                <p>已有账户？<a href="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : ''; ?>">立即登录</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>