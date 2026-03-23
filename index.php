<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>饥荒 - 生存游戏</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles/main.css">
       <link rel="stylesheet" href="styles/index.css">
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
    
    <!-- 导航栏 -->
    <nav class="main-nav">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <img src="images/logo.png" alt="饥荒Logo">
                <span>饥荒</span>
            </a>
            <button class="nav-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-menu">
                <li><a href="index.php" class="hover-underline">首页</a></li>
                <li><a href="pages/game-intro.php" class="hover-underline">游戏介绍</a></li>
                <li><a href="pages/characters.php" class="hover-underline">角色介绍</a></li>
                <li><a href="pages/forum.php" class="hover-underline">游戏论坛</a></li>
                <li><a href="pages/contact.php" class="hover-underline">联系我们</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="includes/logout.php" class="hover-underline">退出登录</a></li>
                <?php else: ?>
                    <li><a href="pages/login.php" class="hover-underline">登录</a></li>
                    <li><a href="pages/register.php" class="hover-underline">注册</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- 视频区域 -->
    <div class="video-container">
        <video autoplay muted loop>
            <source src="images/jihuang/VIDEO/1.mp4" type="video/mp4">
            您的浏览器不支持视频播放。
        </video>
        <div class="video-overlay">
            <h1 class="neon-text">饥荒：勇敢生存</h1>
            <p class="typing-effect" data-typing-speed="50">在这个充满危险的世界，你能坚持多久？</p>
            <div class="login-buttons">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="welcome-user glow-animation">
                        <p>欢迎回来，<?php echo htmlspecialchars($_SESSION['username']); ?></p>
                    </div>
                <?php else: ?>
                    <a href="pages/login.php" class="btn btn-ripple">登录</a>
                    <a href="pages/register.php" class="btn btn-ripple">注册</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <main>
        <!-- 特色区域 -->
        <section class="features">
            <div class="container">
                <h2 class="highlight-text">游戏特色</h2>
                <div class="features-grid">
                    <div class="feature-card card-3d scroll-animation">
                        <div class="zoom-hover-container">
                            <img src="images/jihuang/游戏截图/584_2017080331134246.jpg" alt="生存挑战" class="feature-img">
                        </div>
                        <div class="feature-content">
                            <h3>生存挑战</h3>
                            <p>在这个危险的世界中，你需要收集资源、制作工具、寻找食物并抵御各种威胁。每一天都是新的挑战！</p>
                        </div>
                    </div>
                    <div class="feature-card card-3d scroll-animation">
                        <div class="zoom-hover-container">
                            <img src="images/jihuang/游戏截图/584_2017080331144243.jpg" alt="丰富角色" class="feature-img">
                        </div>
                        <div class="feature-content">
                            <h3>丰富角色</h3>
                            <p>选择不同的角色，每个角色都有独特的能力和特点。找到最适合你的生存方式！</p>
                        </div>
                    </div>
                    <div class="feature-card card-3d scroll-animation">
                        <div class="zoom-hover-container">
                            <img src="images/jihuang/游戏截图/584_2017080331153687.jpg" alt="探索世界" class="feature-img">
                        </div>
                        <div class="feature-content">
                            <h3>探索世界</h3>
                            <p>探索广阔的世界，发现隐藏的宝藏和秘密。每个角落都可能隐藏着惊喜或危险！</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 最新新闻 -->
        <section class="latest-news parallax" data-speed="0.3">
            <div class="container">
                <h2 class="highlight-text">最新动态</h2>
                <div class="news-container">
                    <div class="news-item gradient-border scroll-animation">
                        <h3>新角色即将登场</h3>
                        <p class="news-date">2023-10-15</p>
                        <p>全新角色"沃尔特"将在下个版本中加入游戏，带来全新的游戏体验和挑战！</p>
                        <div class="progress-bar">
                            <div class="progress-bar-fill" style="width: 80%"></div>
                        </div>
                        <p>开发进度: 80%</p>
                    </div>
                    <div class="news-item gradient-border scroll-animation">
                        <h3>冬季更新预告</h3>
                        <p class="news-date">2023-10-10</p>
                        <p>冬季大型更新即将到来，带来全新的冬季生存挑战和装备！做好准备迎接寒冬吧！</p>
                        <div class="progress-bar">
                            <div class="progress-bar-fill" style="width: 65%"></div>
                        </div>
                        <p>开发进度: 65%</p>
                    </div>
                    <div class="news-item gradient-border scroll-animation">
                        <h3>游戏优化更新</h3>
                        <p class="news-date">2023-10-05</p>
                        <p>最新补丁修复了多个游戏bug，并优化了游戏性能，提供更流畅的游戏体验！</p>
                        <div class="progress-bar">
                            <div class="progress-bar-fill" style="width: 100%"></div>
                        </div>
                        <p>开发进度: 已完成</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 角色预览 -->
        <section class="characters-section">
            <div class="container">
                <h2 class="highlight-text">角色预览</h2>
                <div class="characters-slider">
                    <div class="characters-track">
                        <?php
                        $characters = [
                            'wudi' => '伍迪',
                            'weinuona' => '薇诺娜',
                            'woerfugang' => '沃尔夫冈',
                            'wendi' => '温蒂',
                            
                           
                        ];
                        
                        foreach ($characters as $img => $name): 
                        ?>
                        <div class="character-slide">
                            <div class="flip-card">
                                <div class="flip-card-inner">
                                    <div class="flip-card-front">
                                        <img src="images/jihuang/characters/<?php echo $img; ?>.jpg" alt="<?php echo $name; ?>" class="character-img">
                                    </div>
                                    <div class="flip-card-back">
                                        <h3><?php echo $name; ?></h3>
                                        <p>点击了解更多关于<?php echo $name; ?>的信息和特殊能力。</p>
                                        <a href="pages/characters.php#<?php echo $img; ?>" class="btn btn-ripple">查看详情</a>
                                    </div>
                                </div>
                            </div>
                            <h4 class="character-name"><?php echo $name; ?></h4>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- 社区部分 -->
        <section class="community parallax" data-speed="0.2">
            <div class="community-content">
                <h2 class="highlight-text">加入我们的社区</h2>
                <p>与全球数百万玩家一起分享游戏技巧、创意和故事。一起探索饥荒的世界！</p>
                <div class="social-icons">
                    <!-- <a href="#" class="ripple"><i class="fab fa-discord"></i></a>
                    <a href="#" class="ripple"><i class="fab fa-steam"></i></a>
                    <a href="#" class="ripple"><i class="fab fa-weibo"></i></a>
                    <a href="#" class="ripple"><i class="fab fa-qq"></i></a> -->
                </div>
                <a href="pages/forum.php" class="btn btn-ripple">访问论坛</a>
            </div>
        </section>
    </main>

    <!-- 页脚 -->
    <footer>
        <div class="footer-content">
            <div class="footer-nav">
                <h3>快速链接</h3>
                <ul>
                    <li><a href="index.php" class="hover-underline">首页</a></li>
                    <li><a href="pages/game-intro.php" class="hover-underline">游戏介绍</a></li>
                    <li><a href="pages/characters.php" class="hover-underline">角色介绍</a></li>
                    <li><a href="pages/forum.php" class="hover-underline">游戏论坛</a></li>
                    <li><a href="pages/contact.php" class="hover-underline">联系我们</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>联系我们</h3>
                <p><i class="fas fa-envelope"></i> contact@jihuang.com</p>
                <p><i class="fas fa-phone"></i> +86 123 4567 8910</p>
                <!-- <div class="social-icons">
                    <a href="#" class="ripple"><i class="fab fa-weibo"></i></a>
                    <a href="#" class="ripple"><i class="fab fa-qq"></i></a>
                    <a href="#" class="ripple"><i class="fab fa-weixin"></i></a>
                </div> -->
            </div>
             <div>
              <p>姓名：王梦晨 学号：23160130</p>
                  <p>姓名：时玮晗 学号：23160148</p>
        </div>
        </div>
       
        <div class="footer-copyright">
            <p>&copy; 2025 饥荒游戏. 保留所有权利.</p>
        </div>
    </footer>

    <!-- 通知容器 -->
    <div id="notifications-container"></div>
    
    <!-- 脚本 -->
    <script src="scripts/main.js"></script>
</body>
</html>