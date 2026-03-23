<?php
session_start();

// 引入函数库和数据库配置
require_once '../includes/functions.php';
require_once '../includes/config.php';

// 获取帖子ID
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id <= 0) {
    set_flash_message("无效的帖子ID", "error");
    redirect_to("forum.php");
}

// 获取帖子详情
try {
    $stmt = $conn->prepare("
        SELECT p.*, u.username, c.name as category_name
        FROM posts p
        JOIN users u ON p.user_id = u.id
        JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?
    ");
    $stmt->execute(array($post_id));
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        set_flash_message("帖子不存在", "error");
        redirect_to("forum.php");
    }
    
    // 更新浏览量
    $update_stmt = $conn->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
    $update_stmt->execute(array($post_id));
    $post['views']++;
    
} catch(PDOException $e) {
    set_flash_message("获取帖子详情时出错: " . $e->getMessage(), "error");
    redirect_to("forum.php");
}

// 处理评论提交
if (isset($_POST['submit_comment'])) {
    if (!is_logged_in()) {
        set_flash_message("请先登录后再评论", "error");
        redirect_to("login.php?redirect=" . urlencode("post.php?id=$post_id"));
    }
    
    $comment_content = sanitize_input($_POST['comment'] ?? '');
    
    if (empty($comment_content)) {
        $comment_error = "评论内容不能为空";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
            $stmt->execute(array($post_id, get_current_user_id(), $comment_content));
            
            set_flash_message("评论发布成功", "success");
            redirect_to("post.php?id=$post_id");
        } catch(PDOException $e) {
            $comment_error = "发布评论时出错: " . $e->getMessage();
        }
    }
}

// 获取评论列表
try {
    $stmt = $conn->prepare("
        SELECT c.*, u.username
        FROM comments c
        JOIN users u ON c.user_id = u.id
        WHERE c.post_id = ?
        ORDER BY c.created_at ASC
    ");
    $stmt->execute(array($post_id));
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $comments_error = "获取评论列表时出错: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - 饥荒论坛</title>
    <link rel="stylesheet" href="../styles/main.css">
   <link rel="stylesheet" href="../styles/post.css">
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
                <li><a href="forum.php" class="hover-underline active">玩家论坛</a></li>
                <li><a href="contact.php" class="hover-underline">联系我们</a></li>
            </ul>
        </div>
    </nav>
    <main>
        <section class="page-header">
            <div class="container">
                <h1 class="neon-text">帖子详情</h1>
                <p class="typing-effect" data-typing-speed="40">阅读和参与讨论</p>
            </div>
        </section>
        <section class="post-container">
            <div class="back-link">
                <a href="forum.php" class="back-button btn btn-ripple">返回论坛</a>
            </div>
            <?php display_flash_message(); ?>
            <?php if(isset($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php else: ?>
                <article class="post">
                    <div class="post-header card-3d scroll-animation">
                        <div class="post-header-content">
                            <h1 class="post-title highlight-text"><?php echo htmlspecialchars($post['title']); ?></h1>
                            <div class="post-meta">
                                <div>
                                    <span class="post-author">作者: <?php echo htmlspecialchars($post['username']); ?></span>
                                    <span class="post-date">发表于: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
                                    <span class="category-badge" onclick="window.location.href='forum.php?category=<?php echo urlencode($post['category_name']); ?>'"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                </div>
                                <div>
                                    <span class="post-views"><?php echo $post['views']; ?> 次浏览</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="post-content card-3d scroll-animation">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                    </div>
                </article>
                <section class="comments-section">
                    <div class="comments-header">
                        <h2>评论 <span class="comments-count"><?php echo count($comments); ?></span></h2>
                    </div>
                    <?php if(!empty($comments)): ?>
                        <div class="comments-list">
                            <?php foreach($comments as $comment): ?>
                                <div class="comment-item card-3d scroll-animation">
                                    <div class="comment-header">
                                        <div class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></div>
                                        <div class="comment-date"><?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?></div>
                                    </div>
                                    <div class="comment-content">
                                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info card-3d scroll-animation">
                            暂无评论，成为第一个评论的人吧！
                        </div>
                    <?php endif; ?>
                    <?php if(is_logged_in()): ?>
                        <div class="comment-form card-3d scroll-animation">
                            <h3>发表评论</h3>
                            <?php if(isset($comment_error)): ?>
                                <div class="alert alert-error">
                                    <?php echo $comment_error; ?>
                                </div>
                            <?php endif; ?>
                            <form action="post.php?id=<?php echo $post_id; ?>" method="post">
                                <div class="form-group">

                                    <textarea id="comment" name="comment" class="form-control" rows="6" 
                                              placeholder="请输入您的评论内容..."
                                              required></textarea>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit_comment" class="btn btn-comment btn-ripple">发表评论</button>
                                </div>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="login-prompt card-3d scroll-animation">
                            <p>请登录后参与评论讨论</p>
                            <a href="login.php?redirect=post.php?id=<?php echo $post_id; ?>" class="btn btn-ripple">登录账号</a>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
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
    <script>
        // 调试代码
        document.addEventListener('DOMContentLoaded', function() {
            console.log('post.php 页面加载完成');
            
            // 检查评论表单
            const commentForm = document.querySelector('form[action*="post.php"]');
            if (commentForm) {
                console.log('找到评论表单:', commentForm);
                
                commentForm.addEventListener('submit', function(e) {
                    console.log('评论表单提交事件触发');
                    const commentText = this.querySelector('textarea[name="comment"]').value;
                    console.log('评论内容:', commentText);
                });
            } else {
                console.log('未找到评论表单');
            }
            
            // 检查导航元素
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');
            console.log('导航切换按钮:', navToggle);
            console.log('导航菜单:', navMenu);
            
            if (navToggle) {
                navToggle.addEventListener('click', function() {
                    console.log('汉堡菜单被点击');
                });
            }
        });
    </script>
</body>
</html>
