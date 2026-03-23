<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>游戏介绍 - 饥荒</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../styles/main.css">
<link rel="stylesheet" href="../styles/gameInfo.css">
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
    
    <!-- 导航菜单 -->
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
                <li><a href="../index.php">首页</a></li>
                <li><a href="game-intro.php" class="active">游戏介绍</a></li>
                <li><a href="characters.php">角色技能</a></li>
                <li><a href="forum.php">玩家论坛</a></li>
                <li><a href="contact.php">联系我们</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- <li><a href="create-post.php">发布帖子</a></li> -->
                    <li><a href="../includes/logout.php">退出登录</a></li>
                <?php else: ?>
                    <li><a href="login.php">登录</a></li>
                    <li><a href="register.php">注册</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>游戏介绍</h1>
                <p>了解《饥荒》的世界观、游戏玩法和生存技巧</p>
            </div>
        </section>

        <section class="game-story">
            <div class="container">
                <h2 class="section-title">游戏背景故事</h2>
                <div class="story-content">
                    <img src="../images/jihuang/游戏截图/584_2016112955231460.jpg" alt="威尔逊" class="story-img">
                    <div class="story-text">
                        <p>《饥荒》是一款充满哥特式风格的生存游戏。玩家控制科学家威尔逊，他被恶魔麦斯威尔困在了一个荒野世界中。</p>
                        <p>在这个世界里，玩家需要收集资源、制作物品、建造基地，同时对抗饥饿、严寒和各种奇怪生物的威胁。随着时间的推移，游戏世界会变得越来越危险，玩家必须不断适应和提升自己的生存技能。</p>
                        <p>每个游戏日被分为白天、黄昏和黑夜。夜晚特别危险，如果没有光源，一个名为查理的隐形生物会攻击玩家。</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="game-mechanics">
            <div class="container">
                <h2 class="section-title">游戏玩法</h2>
                <div class="mechanics-grid">
                    <div class="mechanics-card float-animation">
                        <div class="mechanics-icon">🌱</div>
                        <h3>生存要素</h3>
                        <p>玩家需要监控健康值、饥饿值和精神值，保持这些指标以避免死亡。寻找食物、避免伤害和保持精神健康是生存的关键。</p>
                    </div>
                    <div class="mechanics-card float-animation" style="animation-delay: 0.2s;">
                        <div class="mechanics-icon">⚒️</div>
                        <h3>收集与制作</h3>
                        <p>收集各种资源如树枝、石头、草等，用于制作工具、武器、防具和生存必需品。越高级的物品需要越稀有的资源。</p>
                    </div>
                    <div class="mechanics-card float-animation" style="animation-delay: 0.4s;">
                        <div class="mechanics-icon">🏠</div>
                        <h3>基地建设</h3>
                        <p>建立一个安全的基地是长期生存的关键。合理规划营地位置、食物来源、防御设施和资源获取路线十分重要。</p>
                    </div>
                    <div class="mechanics-card float-animation" style="animation-delay: 0.6s;">
                        <div class="mechanics-icon">🌍</div>
                        <h3>世界探索</h3>
                        <p>游戏世界是随机生成的，包含不同的生物群落和区域。探索可以发现新的资源、生物和秘密，但也伴随着风险。</p>
                    </div>
                    <div class="mechanics-card float-animation" style="animation-delay: 0.8s;">
                        <div class="mechanics-icon">⚔️</div>
                        <h3>战斗系统</h3>
                        <p>与各种生物战斗需要策略和技巧。不同的武器有不同的攻击范围和伤害，学习怪物的攻击模式至关重要。</p>
                    </div>
                    <div class="mechanics-card float-animation" style="animation-delay: 1s;">
                        <div class="mechanics-icon">🌙</div>
                        <h3>季节变化</h3>
                        <p>游戏中有四个季节，每个季节都有独特的挑战。冬季寒冷需要保暖，夏季炎热容易过热，春季多雨，秋季资源丰富。</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="survival-tips">
            <div class="container">
                <h2 class="section-title">生存技巧</h2>
                <div class="tips-accordion">
                    <?php
                    $tips = array(
                        array(
                            'title' => '初期生存指南',
                            'content' => '游戏开始时，优先收集树枝、石头和草，制作基础工具如斧头和镐。找到食物来源如浆果丛，并建立一个临时营地。确保在第一个夜晚到来前制作火把或营火。'
                        ),
                        array(
                            'title' => '食物来源',
                            'content' => '初期可以依靠采集浆果、胡萝卜和挖掘萝卜。之后可以通过狩猎、种植农场、捕鱼或养殖来获得稳定食物来源。烹饪食物能提高食物价值，肉类炖汤是高效的食物来源。'
                        ),
                        array(
                            'title' => '季节准备',
                            'content' => '提前为季节变化做准备：冬季需要保暖装备和足够的食物；夏季需要降温装备和防火措施；春季准备雨具；秋季多收集资源为冬季做准备。'
                        ),
                        array(
                            'title' => '精神值管理',
                            'content' => '保持高精神值可以通过穿着花环、吃好食物、睡觉或站在种植的鲜花附近实现。低精神值会导致幻觉和暗影生物出现。'
                        ),
                        array(
                            'title' => '与巨兽战斗',
                            'content' => '对抗巨兽如树精、独眼巨鹿等需要充分准备。准备治疗物品、盔甲和武器，学习它们的攻击模式，利用环境和其他生物来辅助战斗。'
                        )
                    );

                    foreach($tips as $index => $tip) {
                        echo '<div class="tip-item pulse-animation" style="animation-delay: ' . ($index * 0.2) . 's">';
                        echo '<div class="tip-header" data-index="' . $index . '">';
                        echo '<h3>' . htmlspecialchars($tip['title']) . '</h3>';
                        echo '<span class="tip-toggle">+</span>';
                        echo '</div>';
                        echo '<div class="tip-content">';
                        echo '<p>' . htmlspecialchars($tip['content']) . '</p>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <section class="game-updates">
            <div class="container">
                <h2 class="section-title">游戏更新</h2>
                <div class="updates-container">
                    <?php
                    // 获取游戏更新信息
                    try {
                        $stmt = $conn->prepare("SELECT * FROM updates ORDER BY update_date DESC LIMIT 5");
                        $stmt->execute();
                        $updates = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if(count($updates) > 0) {
                            foreach($updates as $index => $update) {
                                echo '<div class="update-item float-animation" style="animation-delay: ' . ($index * 0.2) . 's">';
                                echo '<h3>' . htmlspecialchars($update['title']) . '</h3>';
                                echo '<p class="update-date">' . date('Y-m-d', strtotime($update['update_date'])) . '</p>';
                                echo '<p>' . nl2br(htmlspecialchars($update['description'])) . '</p>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="update-item">';
                            echo '<h3>新版本：多人联机</h3>';
                            echo '<p class="update-date">2023-10-15</p>';
                            echo '<p>加入了多人联机功能，现在可以和朋友一起探索饥荒的世界！新增了专属服务器和聊天系统。</p>';
                            echo '</div>';
                            
                            echo '<div class="update-item" style="animation-delay: 0.2s">';
                            echo '<h3>新增角色：沃姆伍德</h3>';
                            echo '<p class="update-date">2023-09-20</p>';
                            echo '<p>植物人沃姆伍德加入了游戏，他可以种植特殊植物，并且在春季生长更快。</p>';
                            echo '</div>';
                            
                            echo '<div class="update-item" style="animation-delay: 0.4s">';
                            echo '<h3>新生物群落：月岛</h3>';
                            echo '<p class="update-date">2023-08-05</p>';
                            echo '<p>探索全新的月岛生物群落，发现月石、月兔和其他奇特生物。</p>';
                            echo '</div>';
                        }
                    } catch(PDOException $e) {
                        echo '<div class="update-item">';
                        echo '<h3>新版本：多人联机</h3>';
                        echo '<p class="update-date">2023-10-15</p>';
                        echo '<p>加入了多人联机功能，现在可以和朋友一起探索饥荒的世界！新增了专属服务器和聊天系统。</p>';
                        echo '</div>';
                        
                        echo '<div class="update-item" style="animation-delay: 0.2s">';
                        echo '<h3>新增角色：沃姆伍德</h3>';
                        echo '<p class="update-date">2023-09-20</p>';
                        echo '<p>植物人沃姆伍德加入了游戏，他可以种植特殊植物，并且在春季生长更快。</p>';
                        echo '</div>';
                        
                        echo '<div class="update-item" style="animation-delay: 0.4s">';
                        echo '<h3>新生物群落：月岛</h3>';
                        echo '<p class="update-date">2023-08-05</p>';
                        echo '<p>探索全新的月岛生物群落，发现月石、月兔和其他奇特生物。</p>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <!-- 页脚 -->
    <footer>
        <div class="footer-content">
            <div class="footer-nav">
                <h3>快速导航</h3>
                <ul>
                    <li><a href="../index.php">首页</a></li>
                    <li><a href="game-intro.php">游戏介绍</a></li>
                    <li><a href="characters.php">角色介绍</a></li>
                    <li><a href="forum.php">游戏论坛</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h3>联系我们</h3>
                <p><i class="fas fa-envelope"></i> contact@dontstarve.com</p>
                <p><i class="fas fa-phone"></i> +86 123 4567 8901</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-weibo"></i></a>
                    <a href="#"><i class="fab fa-weixin"></i></a>
                    <a href="#"><i class="fab fa-qq"></i></a>
                </div>
            </div>
            <div class="footer-copyright">
                <p>&copy; <?php echo date('Y'); ?> 饥荒游戏网站. 保留所有权利.</p>
            </div>
        </div>
    </footer>

    <script src="../scripts/main.js"></script>
    <script>
        // 手风琴效果
        document.addEventListener('DOMContentLoaded', function() {
            const tipHeaders = document.querySelectorAll('.tip-header');
            
            tipHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const toggle = this.querySelector('.tip-toggle');
                    
                    // 关闭其他打开的内容
                    document.querySelectorAll('.tip-content').forEach(item => {
                        if (item !== content && item.classList.contains('active')) {
                            item.classList.remove('active');
                            item.previousElementSibling.querySelector('.tip-toggle').textContent = '+';
                        }
                    });
                    
                    // 切换当前内容
                    content.classList.toggle('active');
                    toggle.textContent = content.classList.contains('active') ? '-' : '+';
                    
                    // 添加活动状态到标题
                    if (content.classList.contains('active')) {
                        this.classList.add('active');
                    } else {
                        this.classList.remove('active');
                    }
                });
            });
            
            // 默认打开第一项
            if (tipHeaders.length > 0) {
                tipHeaders[0].click();
            }
            
            // 视差滚动效果
            window.addEventListener('scroll', function() {
                const scrolled = window.scrollY;
                document.querySelectorAll('.float-animation').forEach(element => {
                    const speed = 0.05;
                    element.style.transform = `translateY(${scrolled * speed}px)`;
                });
            });
        });
    </script>
</body>
</html>