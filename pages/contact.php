<?php
session_start();

// 引入函数库和数据库配置
require_once '../includes/functions.php';
require_once '../includes/config.php';

// 处理表单提交
if (isset($_POST['submit_contact'])) {
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    $errors = array();
    
    // 验证姓名
    if (empty($name)) {
        $errors[] = "姓名不能为空";
    }
    
    // 验证邮箱
    if (empty($email)) {
        $errors[] = "电子邮件不能为空";
    } elseif (!is_valid_email($email)) {
        $errors[] = "请输入有效的电子邮件地址";
    }
    
    // 验证主题
    if (empty($subject)) {
        $errors[] = "主题不能为空";
    }
    
    // 验证消息
    if (empty($message)) {
        $errors[] = "消息内容不能为空";
    }
    
    // 如果没有错误，保存联系信息
    if (empty($errors)) {
        try {
            // 创建联系表（如果不存在）
            $conn->exec("
                CREATE TABLE IF NOT EXISTS contacts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    subject VARCHAR(200) NOT NULL,
                    message TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // 插入联系信息
            $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute(array($name, $email, $subject, $message));
            
            // 设置成功消息
            $success_message = "感谢您的留言！我们会尽快回复您。";
            
            // 清空表单数据
            $name = $email = $subject = $message = "";
        } catch(PDOException $e) {
            $errors[] = "提交留言时出错: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>联系我们 - 饥荒</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
</head>
<body>
    <!-- 粒子背景 -->
    <div class="particle-background"></div>
    <!-- 雾气效果 -->
    <div class="fog-overlay"></div>
    <!-- 主题切换按钮 -->
    <div class="theme-toggle">
        <i class="fas fa-moon"></i>
    </div>
    <!-- 统一美化导航栏 -->
    <nav class="main-nav">
        <div class="nav-container">
            <a href="../index.php" class="nav-logo">
                <img src="../images/logo.png" alt="饥荒Logo">
                <span>饥荒</span>
            </a>
            <button class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-menu" id="navMenu">
                <li><a href="../index.php" class="hover-underline">首页</a></li>
                <li><a href="game-intro.php" class="hover-underline">游戏介绍</a></li>
                <li><a href="characters.php" class="hover-underline">角色技能</a></li>
                <li><a href="forum.php" class="hover-underline">玩家论坛</a></li>
                <li><a href="contact.php" class="hover-underline active">联系我们</a></li>
            </ul>
        </div>
    </nav>
    <main>
        <section class="page-header">
            <div class="container">
                <h1 class="neon-text">联系我们</h1>
                <p class="typing-effect" data-typing-speed="40">有问题或建议？请随时与我们联系</p>
            </div>
        </section>
        <section class="contact-container">
            <div class="contact-info card-3d scroll-animation">
                <img src="../images/jihuang/周边商品/Dont_Starve_Winter_Hat_Black_Bonus_Digital_Item.webp" alt="装饰图片" class="contact-decoration decoration-1">
                <div class="contact-info-content">
                    <h2>联系方式</h2>
                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div class="info-content">
                            <h3>电子邮件</h3>
                            <p>contact@jihuang-game.com</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📱</div>
                        <div class="info-content">
                            <h3>电话</h3>
                            <p>+86 123 4567 8910</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h3>地址</h3>
                            <p>中国北京市海淀区中关村南大街5号</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">⏱️</div>
                        <div class="info-content">
                            <h3>工作时间</h3>
                            <p>周一至周五: 9:00 - 18:00</p>
                            <p>周六至周日: 休息</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-form-container card-3d scroll-animation">
                <img src="../images/jihuang/周边商品/Survival_Wilson__14_of_9.webp" alt="装饰图片" class="contact-decoration decoration-2">
                <div class="contact-form-content">
                    <h2>给我们留言</h2>
                    <?php if(isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-error">
                            <ul>
                                <?php foreach($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if(isset($success_message)): ?>
                        <div class="alert alert-success">
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    <form action="contact.php" method="post"  class="contact-form">
                        <div class="form-group">
                           
                            <input placeholder="请输入您的姓名" type="text" id="name" name="name" class="form-control" 
                                   value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                                   placeholder="请输入您的姓名"
                                   data-validate="required" required>
                        </div>
                        <div class="form-group">
                           
                            <input placeholder="请输入您的电子邮件" type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" 
                                   placeholder="请输入您的电子邮件"
                                   data-validate="email" required>
                        </div>
                        <div class="form-group">
                           
                            <input placeholder="请输入留言主题" type="text" id="subject" name="subject" class="form-control" 
                                   value="<?php echo isset($subject) ? htmlspecialchars($subject) : ''; ?>" 
                                   placeholder="请输入留言主题"
                                   data-validate="required" required>
                        </div>
                        <div class="form-group">
                           
                            <textarea placeholder="请输入您的留言内容" id="message" name="message" class="form-control" rows="6" 
                                    
                                      data-validate="required" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="submit_contact" class="btn btn-submit btn-ripple">发送消息</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-nav">
                <h3>快速导航</h3>
                <ul>
                    <li><a href="../index.php" class="hover-underline">首页</a></li>
                    <li><a href="game-intro.php" class="hover-underline">游戏介绍</a></li>
                    <li><a href="characters.php" class="hover-underline">角色技能</a></li>
                    <li><a href="forum.php" class="hover-underline">玩家论坛</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>联系我们</h3>
                <p>如有问题或建议，请联系我们</p>
                <a href="contact.php" class="btn btn-ripple">联系页面</a>
            </div>
            <div class="footer-copyright">
          <p>姓名：王梦晨 学号：23160130</p>
                  <p>姓名：时玮晗 学号：23160148</p>
                <p>&copy; <?php echo date('Y'); ?> 饥荒游戏网站. 保留所有权利.</p>
            </div>
        </div>
    </footer>
    <div id="notifications-container"></div>
    <script src="../scripts/main.js"></script>
</body>
</html>