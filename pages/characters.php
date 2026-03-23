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
    <title>角色技能 - 饥荒</title>
    <link rel="stylesheet" href="../styles/main.css">
    <link rel="stylesheet" href="../styles/characters.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   
</head>
<body>
    <!-- 粒子背景 -->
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
                <li><a href="../index.php" class="hover-underline">首页</a></li>
                <li><a href="game-intro.php" class="hover-underline">游戏介绍</a></li>
                <li><a href="characters.php" class="hover-underline active">角色技能</a></li>
                <li><a href="forum.php" class="hover-underline">玩家论坛</a></li>
                <li><a href="contact.php" class="hover-underline">联系我们</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section class="page-header">
            <div class="container">
                <h1 class="neon-text">角色技能</h1>
                <p class="typing-effect" data-typing-speed="40">探索饥荒世界中的独特角色，每个角色都有其特殊能力和生存策略</p>
            </div>
        </section>

        <div class="container">
            <h1 class="page-title">角色技能</h1>
            <p class="page-description">
                饥荒世界中的每个角色都有独特的能力和特点。选择适合你的游戏风格的角色，将极大地影响你的生存策略。
                了解每个角色的优势和劣势，找到最适合你的生存伙伴！
            </p>

            <div class="filter-container">
                <button class="filter-btn active" data-filter="all">全部</button>
                <button class="filter-btn" data-filter="high-health">高生命值</button>
                <button class="filter-btn" data-filter="high-hunger">高饥饿值</button>
                <button class="filter-btn" data-filter="high-sanity">高精神值</button>
            </div>

            <div class="characters-container">
                <!-- 伍迪 -->
                <div class="character-card scroll-animation card-3d" data-health="200" data-hunger="150" data-sanity="120">
                    <img src="../images/characters/wudi.jpg" alt="伍迪" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">伍迪</h2>
                        <p class="character-quote">"这些树不会自己砍倒的！"</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">200</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 75%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">120</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 60%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>拥有露西斧头，砍树效率极高。满月时会变身为海狸，可以快速砍伐和啃咬木材，但无法使用物品。</p>
                        </div>
                    </div>
                </div>
                
                <!-- 薇洛 -->
                <div class="character-card scroll-animation card-3d" data-health="150" data-hunger="150" data-sanity="120">
                    <img src="../images/characters/weiluo.jpg" alt="薇洛" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">薇洛</h2>
                        <p class="character-quote">"火是我最好的朋友。"</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 75%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 50%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">120</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 48%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>免疫火焰伤害，并且可以制作打火机，提供永久的光源。</p>
                        </div>
                    </div>
                </div>
                
                <!-- 沃尔夫冈 -->
                <div class="character-card scroll-animation card-3d" data-health="200" data-hunger="300" data-sanity="150">
                    <img src="../images/characters/woerfugang.jpg" alt="沃尔夫冈" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">沃尔夫冈</h2>
                        <p class="character-quote">"沃尔夫冈喜欢打架！"</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">200</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">300</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 100%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 60%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>造成更多伤害，但饥饿速度更快。可以制作特殊的哑铃来增强力量。</p>
                        </div>
                    </div>
                </div>
                
                <!-- 温蒂 -->
                <div class="character-card scroll-animation card-3d" data-health="120" data-hunger="150" data-sanity="250">
                    <img src="../images/characters/wendi.jpg" alt="温蒂" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">温蒂</h2>
                        <p class="character-quote">"阿比盖尔，你在哪里？"</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">120</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 60%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 50%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">250</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 100%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>可以召唤姐姐阿比盖尔的鬼魂帮助战斗，但自身造成的伤害减少。</p>
                        </div>
                    </div>
                </div>
                
                <!-- 麦斯威尔 -->
                <div class="character-card scroll-animation card-3d" data-health="75" data-hunger="150" data-sanity="200">
                    <img src="../images/characters/maisiweier.jpg" alt="麦斯威尔" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">麦斯威尔</h2>
                        <p class="character-quote">"这是个可怕的地方，不是吗？"</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">75</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 38%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 50%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">200</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 80%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>开始游戏时拥有暗影魔法物品，可以召唤暗影仆从帮助工作和战斗。</p>
                        </div>
                    </div>
                </div>
                
                <!-- 沃特 -->
                <div class="character-card scroll-animation card-3d" data-health="130" data-hunger="175" data-sanity="150">
                    <img src="../images/characters/wote.jpg" alt="沃特" class="character-image">
                    <div class="character-info">
                        <h2 class="character-name">沃特</h2>
                        <p class="character-quote">"..."</p>
                        
                        <div class="character-stats">
                            <div class="stat">
                                <div class="stat-value">130</div>
                                <div>生命值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 65%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">175</div>
                                <div>饥饿值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 58%"></div>
                                </div>
                            </div>
                            <div class="stat">
                                <div class="stat-value">150</div>
                                <div>精神值</div>
                                <div class="stat-bar">
                                    <div class="stat-fill" style="--fill-width: 60%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="character-ability">
                            <div class="ability-title">特殊能力</div>
                            <p>是一个哑剧演员，无法说话。可以制作表演道具，并且在表演时获得特殊能力。</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- 页脚 -->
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
        // 角色筛选功能
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const characterCards = document.querySelectorAll('.character-card');
            
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    // 移除所有按钮的active类
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // 为当前按钮添加active类
                    this.classList.add('active');
                    
                    const filter = this.getAttribute('data-filter');
                    
                    characterCards.forEach(card => {
                        // 重置所有卡片
                        card.classList.remove('hidden');
                        
                        if (filter === 'all') return;
                        
                        const health = parseInt(card.getAttribute('data-health'));
                        const hunger = parseInt(card.getAttribute('data-hunger'));
                        const sanity = parseInt(card.getAttribute('data-sanity'));
                        
                        // 根据筛选条件显示或隐藏卡片
                        if (filter === 'high-health' && health < 150) {
                            card.classList.add('hidden');
                        } else if (filter === 'high-hunger' && hunger < 175) {
                            card.classList.add('hidden');
                        } else if (filter === 'high-sanity' && sanity < 200) {
                            card.classList.add('hidden');
                        }
                    });
                });
            });
            
            // 添加卡片动画
            characterCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });

            // 添加滚动动画
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.scroll-animation').forEach(el => {
                observer.observe(el);
            });
        }); 
         
    </script>
</body>
</html>
