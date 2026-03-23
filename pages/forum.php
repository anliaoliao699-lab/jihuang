<?php
session_start();

// 引入函数库和数据库配置
require_once '../includes/functions.php';
require_once '../includes/config.php';

// 获取分类列表
$categories = array();
try {
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "获取分类列表时出错: " . $e->getMessage();
}

// 根据分类筛选帖子
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// 获取帖子列表
$posts = array();
try {
    if ($category_id > 0) {
        $stmt = $conn->prepare("
            SELECT p.*, u.username, c.name as category_name, 
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            JOIN categories c ON p.category_id = c.id
            WHERE p.category_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute(array($category_id));
    } else {
        $stmt = $conn->prepare("
            SELECT p.*, u.username, c.name as category_name, 
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            JOIN categories c ON p.category_id = c.id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
    }
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "获取帖子列表时出错: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>玩家论坛 - 饥荒</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      <link rel="stylesheet" href="../styles/forum.css">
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
                <h1 class="neon-text">玩家论坛</h1>
                <p class="typing-effect" data-typing-speed="40">与其他玩家分享你的游戏经验和见解</p>
            </div>
        </section>
        <section class="forum-container" >
            <div class="container" style="magin-top:1400px;">
                <div class="forum-header">
                    <div class="forum-categories card-3d scroll-animation">
                        <h2>分类</h2>
                        <ul class="category-list">
                            <li><a href="forum.php" class="<?php echo $category_id === 0 ? 'active' : ''; ?>">全部帖子</a></li>
                            <?php foreach($categories as $category): ?>
                                <li>
                                    <a href="forum.php?category=<?php echo $category['id']; ?>" 
                                       class="<?php echo $category_id === (int)$category['id'] ? 'active' : ''; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="forum-actions">
                        <?php if(is_logged_in()): ?>
                            <a href="create-post.php" class="btn btn-new-post btn-ripple">发布新帖子</a>
                        <?php else: ?>
                            <a href="login.php?redirect=<?php echo urlencode('forum.php'); ?>" class="btn btn-new-post btn-ripple">登录发帖</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if(isset($error)): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php display_flash_message(); ?>
                <div class="posts-list">
                    <?php if(count($posts) > 0): ?>
                        <?php foreach($posts as $post): ?>
                             <a href="post.php?id=<?php echo $post['id']; ?>">
                            <div class="post-item card-3d scroll-animation">
                                 
                                <div class="post-info">
                                    <h3 class="post-title">
                                      
                                            <?php echo htmlspecialchars($post['title']); ?>
                                    
                                    </h3>
                                    <div class="post-meta">
                                        <span class="post-author">作者: <?php echo htmlspecialchars($post['username']); ?></span>
                                        <span class="post-date">发布于: <?php echo date('Y-m-d H:i', strtotime($post['created_at'])); ?></span>
                                        <span class="post-category"><?php echo htmlspecialchars($post['category_name']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="post-stats">
                                    <div class="stat-item">
                                        <span class="stat-value"><?php echo $post['views']; ?></span>
                                        <span class="stat-label">浏览</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-value"><?php echo $post['comment_count']; ?></span>
                                        <span class="stat-label">评论</span>
                                    </div>
                                </div>
                            </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="no-posts card-3d scroll-animation">
                            <p>暂无帖子</p>
                            <?php if($category_id > 0): ?>
                                <p>在此分类下还没有帖子，<a href="create-post.php?category=<?php echo $category_id; ?>">成为第一个发帖的人</a>！</p>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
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