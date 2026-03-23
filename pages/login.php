<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// 如果用户已经登录，重定向到首页
if(is_logged_in()) {
    redirect_to("../index.php");
}

// 处理登录表单提交
if(isset($_POST['login'])) {
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $errors = array();
    
    // 基本验证
    if(empty($username)) {
        $errors[] = "用户名不能为空";
    }
    
    if(empty($password)) {
        $errors[] = "密码不能为空";
    }
    
    // 如果通过基本验证，尝试登录
    if(empty($errors)) {
        try {
            // 查找用户
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute(array($username));
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // 验证密码
            if($user && password_verify($password, $user['password'])) {
                // 登录成功
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // 更新最后登录时间
                $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $update_stmt->execute(array($user['id']));
                
                // 设置成功消息
                set_flash_message("登录成功！欢迎回来，{$user['username']}", "success");
                
                // 重定向
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : "../index.php";
                redirect_to($redirect);
            } else {
                $errors[] = "用户名或密码错误";
            }
        } catch(PDOException $e) {
            $errors[] = "登录时出错: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - 饥荒</title>
    <link rel="stylesheet" href="../styles/main.css">
      <link rel="stylesheet" href="../styles/login.css">
</head>
<body>
 

    <main>
        <section class="login-section">
            <div class="container">
                <div class="form-container">
                    <div class="login-card">
                        <h1 class="login-title">登录</h1>
                        <?php if(isset($errors) && !empty($errors)): ?>
                            <div class="alert alert-error">
                                <ul>
                                    <?php foreach($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        <?php display_flash_message(); ?>
                        <form action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : ''; ?>" method="post">
                            <div class="form-group">
                             
                                <input type="text" placeholder="用户名" id="username" name="username" class="form-control" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                
                                <input type="password" placeholder="密码" id="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <button type="submit" name="login" class="btn btn-submit">登录</button>
                            </div>
                            <div class="form-links">
                                <p>还没有账户？<a href="register.php<?php echo isset($_GET['redirect']) ? '?redirect=' . htmlspecialchars($_GET['redirect']) : ''; ?>">注册账户</a></p>
                                <p><a href="forgot-password.php">忘记密码？</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-nav">
                <h3>快速导航</h3>
                <ul>
                    <li><a href="../index.php">首页</a></li>
                    <li><a href="game-intro.php">游戏介绍</a></li>
                    <li><a href="characters.php">角色技能</a></li>
                    <li><a href="forum.php">玩家论坛</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>联系我们</h3>
                <p>如有问题或建议，请联系我们</p>
                <a href="contact.php" class="btn">联系页面</a>
            </div>
            <div class="footer-copyright">
               <p>姓名：王梦晨 学号：23160130</p>
                  <p>姓名：时玮晗 学号：23160148</p>
                <p>&copy; <?php echo date('Y'); ?> 饥荒游戏网站. 保留所有权利.</p>
            </div>
        </div>
    </footer>

    <script src="../scripts/main.js"></script>
</body>
</html>