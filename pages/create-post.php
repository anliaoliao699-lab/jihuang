<?php
session_start();

// 引入函数库和数据库配置
require_once '../includes/functions.php';
require_once '../includes/config.php';

// 检查用户是否已登录
if (!is_logged_in()) {
    set_flash_message("请先登录后再发布帖子", "error");
    redirect_to("login.php?redirect=" . urlencode("create-post.php"));
}

// 获取分类列表
$categories = array();
try {
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($categories) === 0) {
        set_flash_message("暂无可用分类，无法发布帖子", "error");
        redirect_to("forum.php");
    }
} catch(PDOException $e) {
    set_flash_message("获取分类列表时出错: " . $e->getMessage(), "error");
    redirect_to("forum.php");
}

// 处理表单提交
if (isset($_POST['submit_post'])) {
    $title = sanitize_input($_POST['title']);
    $content = sanitize_input($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    $errors = array();
    
    // 验证标题
    if (empty($title)) {
        $errors[] = "标题不能为空";
    } elseif (strlen($title) < 5 || strlen($title) > 100) {
        $errors[] = "标题长度必须在5-100个字符之间";
    }
    
    // 验证内容
    if (empty($content)) {
        $errors[] = "内容不能为空";
    } elseif (strlen($content) < 10) {
        $errors[] = "内容太短，请至少输入10个字符";
    }
    
    // 验证分类
    $category_valid = false;
    foreach ($categories as $category) {
        if ($category['id'] == $category_id) {
            $category_valid = true;
            break;
        }
    }
    
    if (!$category_valid) {
        $errors[] = "请选择有效的分类";
    }
    
    // 如果没有错误，保存帖子
    if (empty($errors)) {
        try {
            // 获取当前用户ID
            $user_id = get_current_user_id();
            if (!$user_id) {
                throw new Exception("无法获取用户ID");
            }

            // 准备SQL语句
            $stmt = $conn->prepare("INSERT INTO posts (title, content, user_id, category_id) VALUES (?, ?, ?, ?)");
            
            // 执行SQL并检查是否成功
            $result = $stmt->execute(array($title, $content, $user_id, $category_id));
            if (!$result) {
                throw new Exception("SQL执行失败");
            }
            
            $post_id = $conn->lastInsertId();
            if (!$post_id) {
                throw new Exception("无法获取新帖子ID");
            }

            // 记录成功信息
            error_log("帖子发布成功 - ID: $post_id, 用户ID: $user_id, 分类ID: $category_id");
            
            set_flash_message("帖子发布成功", "success");
            redirect_to("create-post.php");
        } catch(Exception $e) {
            error_log("发布帖子时出错: " . $e->getMessage());
            $errors[] = "发布帖子时出错: " . $e->getMessage();
        }
    }
}

// 预选分类（如果从分类页面点击"发帖"）
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>发布新帖子 - 饥荒论坛</title>
    <link rel="stylesheet" href="../styles/main.css">
          <link rel="stylesheet" href="../styles/createPost.css">
   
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
                <h1 class="neon-text">发布新帖子</h1>
                <p class="typing-effect" data-typing-speed="40">与其他玩家分享你的游戏经验和见解</p>
            </div>
        </section>
        <section class="post-container">
            <div class="back-link">
                <a href="forum.php" class="back-button btn btn-ripple">返回论坛</a>
            </div>
          <?php display_flash_message(); ?>
                    
                    <?php if(isset($errors) && !empty($errors)): ?>
                        <div class="alert alert-error">
                            <ul>
                                <?php foreach($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
            <div class="post-form card-3d scroll-animation">
                <div class="post-form-content">
                    <h1 class="form-title highlight-text">创建新主题</h1>
                    <div class="guidelines">
                        <h3>发帖指南</h3>
                        <ul>
                            <li>请选择合适的分类发帖</li>
                            <li>标题清晰简洁，不超过100个字符</li>
                            <li>内容详细，描述清楚，便于其他玩家理解</li>
                            <li>请遵守社区规则，不发布违规内容</li>
                            <li>发帖前可以先搜索是否已有类似主题</li>
                        </ul>
                    </div>
              
                
              
                    <form action="create-post.php" method="post">
                        <div class="form-group">
                           
                            <input type="text" id="title" name="title" 
                                   class="form-control <?php echo (isset($errors) && (in_array('标题不能为空', $errors) || in_array('标题长度必须在5-100个字符之间', $errors))) ? 'error' : ''; ?>" 
                                   placeholder="请输入帖子标题"
                                   value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" 
                                   data-validate="required" required>
                            <div class="form-help">标题长度必须在5-100个字符之间</div>
                        </div>
                        <div class="form-group">
                           
                            <select id="category_id" name="category_id" 
                                    class="form-control <?php echo (isset($errors) && in_array('请选择有效的分类', $errors)) ? 'error' : ''; ?>" 
                                    required>
                                <option value="">-- 请选择分类 --</option>
                                <?php foreach($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo (($selected_category == $category['id']) || 
                                                      (isset($category_id) && $category_id == $category['id'])) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                           
                            <textarea id="content" name="content" 
                                      class="form-control <?php echo (isset($errors) && (in_array('内容不能为空', $errors) || in_array('内容太短，请至少输入10个字符', $errors))) ? 'error' : ''; ?>" 
                                      rows="10" 
                                      placeholder="请输入帖子内容..."
                                      data-validate="required" required><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" name="submit_post" class="btn btn-submit btn-ripple">发布帖子</button>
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
                    <li><a href="contact.php" class="hover-underline">联系我们</a></li>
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
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form[data-validate="true"]');
            const titleInput = document.getElementById('title');
            const contentInput = document.getElementById('content');
            const categorySelect = document.getElementById('category_id');

            function showError(input, message) {
                input.classList.add('error');
                const helpText = input.nextElementSibling;
                if (helpText && helpText.classList.contains('form-help')) {
                    helpText.style.color = '#ff4444';
                    helpText.textContent = message;
                }
            }

            function clearError(input) {
                input.classList.remove('error');
                const helpText = input.nextElementSibling;
                if (helpText && helpText.classList.contains('form-help')) {
                    helpText.style.color = '#aaa';
                    helpText.textContent = input === titleInput ? '标题长度必须在5-100个字符之间' : '';
                }
            }

            function validateInput(input) {
                if (input === titleInput) {
                    if (!input.value) {
                        showError(input, '标题不能为空');
                        return false;
                    } else if (input.value.length < 5 || input.value.length > 100) {
                        showError(input, '标题长度必须在5-100个字符之间');
                        return false;
                    }
                } else if (input === contentInput) {
                    if (!input.value) {
                        showError(input, '内容不能为空');
                        return false;
                    } else if (input.value.length < 10) {
                        showError(input, '内容太短，请至少输入10个字符');
                        return false;
                    }
                } else if (input === categorySelect) {
                    if (!input.value) {
                        showError(input, '请选择分类');
                        return false;
                    }
                }
                clearError(input);
                return true;
            }

            [titleInput, contentInput, categorySelect].forEach(input => {
                input.addEventListener('input', () => validateInput(input));
                input.addEventListener('blur', () => validateInput(input));
            });

            form.addEventListener('submit', function(e) {
                let isValid = true;
                [titleInput, contentInput, categorySelect].forEach(input => {
                    if (!validateInput(input)) {
                        isValid = false;
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>