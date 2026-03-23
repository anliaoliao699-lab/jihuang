-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： 127.0.0.1:3307
-- 生成日期： 2025-07-12 11:45:47
-- 服务器版本： 10.4.32-MariaDB
-- PHP 版本： 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `jihuang_db`
--

-- --------------------------------------------------------

--
-- 表的结构 `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, '游戏公告', '官方公告和更新信息'),
(2, '新手指南', '为新玩家提供的指南和建议'),
(3, '生存技巧', '分享生存技巧和经验'),
(4, '创意建筑', '展示你的创意建筑和设计'),
(5, '角色讨论', '关于游戏角色的讨论'),
(6, 'Bug反馈', '报告游戏中遇到的问题');

-- --------------------------------------------------------

--
-- 表的结构 `characters`
--

CREATE TABLE `characters` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `quote` varchar(255) NOT NULL,
  `image` varchar(100) NOT NULL,
  `health` int(11) NOT NULL,
  `hunger` int(11) NOT NULL,
  `sanity` int(11) NOT NULL,
  `description` text NOT NULL,
  `history` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `characters`
--

INSERT INTO `characters` (`id`, `name`, `quote`, `image`, `health`, `hunger`, `sanity`, `description`, `history`) VALUES
(1, '威尔逊', '我要用科学征服这个世界！', 'wilson.jpg', 150, 150, 200, '威尔逊是一位狂热的科学家，被麦斯威尔诱骗进入了这个神秘世界。他的胡子能提供御寒效果，也是制作肉偶像的材料。作为基础角色，威尔逊没有任何明显的优势或劣势，适合新手学习游戏基本机制。', '威尔逊原是一位失意的科学家，独自一人住在森林小屋中。某天，一台神秘的收音机（实际上是麦斯威尔）向他提供了\"禁忌知识\"，诱使他建造了一台奇怪的机器。当威尔逊启动机器后，麦斯威尔出现并将他拖入了饥荒世界。'),
(2, '薇洛', '看，我的火把总是亮着的！', 'willow.jpg', 150, 150, 120, '薇洛是一个纵火狂，喜欢一切与火有关的东西。她完全不受火焰伤害，并且拥有一个无限使用的打火机。当她精神值低下时，会不受控制地点燃周围物体，这既是优势也是危险。', '薇洛从小就有纵火的习惯，这种行为导致她被送入多家精神病院。她的玩具熊\"伯尼\"是她唯一的朋友，即使来到饥荒世界，她也带着它。麦斯威尔看中了她对火的狂热，将她引入了这个世界。'),
(3, '沃尔夫冈', '我强壮！我威猛！', 'wolfgang.jpg', 200, 300, 150, '沃尔夫冈是一名马戏团大力士，体型会随着饱食度变化。当他吃饱时，会变得强壮且造成更高伤害；而当他饥饿时，则会变得瘦弱且攻击力下降。他比其他角色消耗更多食物，但在战斗中表现出色。', '沃尔夫冈曾是马戏团里的大力士，以其惊人的力量而闻名。然而，他其实非常胆小，特别害怕黑暗和怪物。麦斯威尔欣赏他的力量，但也嘲笑他的恐惧，将他带入了充满黑暗和怪物的饥荒世界。');

-- --------------------------------------------------------

--
-- 表的结构 `character_categories`
--

CREATE TABLE `character_categories` (
  `id` int(11) NOT NULL,
  `character_id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `character_categories`
--

INSERT INTO `character_categories` (`id`, `character_id`, `category`) VALUES
(1, 1, 'beginner'),
(2, 2, 'beginner'),
(3, 3, 'fighter');

-- --------------------------------------------------------

--
-- 表的结构 `character_perks`
--

CREATE TABLE `character_perks` (
  `id` int(11) NOT NULL,
  `character_id` int(11) NOT NULL,
  `perk` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `character_perks`
--

INSERT INTO `character_perks` (`id`, `character_id`, `perk`) VALUES
(1, 1, '可以生长胡子以御寒'),
(2, 1, '胡子可用来制作肉偶像'),
(3, 2, '免疫火焰伤害'),
(4, 2, '低精神值时会自动生火'),
(5, 2, '拥有一个永不熄灭的打火机'),
(6, 3, '可以变得更强壮'),
(7, 3, '强壮状态下伤害提升'),
(8, 3, '饥饿时会变得虚弱');

-- --------------------------------------------------------

--
-- 表的结构 `character_weaknesses`
--

CREATE TABLE `character_weaknesses` (
  `id` int(11) NOT NULL,
  `character_id` int(11) NOT NULL,
  `weakness` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `character_weaknesses`
--

INSERT INTO `character_weaknesses` (`id`, `character_id`, `weakness`) VALUES
(1, 1, '没有特殊能力'),
(2, 2, '较低的精神值上限'),
(3, 2, '火焰在她周围会蔓延得更快'),
(4, 3, '消耗更多食物'),
(5, 3, '害怕黑暗和怪物'),
(6, 3, '虚弱状态下伤害降低');

-- --------------------------------------------------------

--
-- 表的结构 `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 1, 3, '冬天前需要准备保暖衣物、足够的食物和一个营火。我通常会收集大量的树枝和草，并确保有足够的木头来保持篝火燃烧。', '2025-07-09 13:06:44'),
(2, 1, 4, '不要忘记建造一个冰箱来存储肉类，这样你就有足够的食物度过冬天。狩猎河象也是个好主意，它们提供大量的肉和象牙。', '2025-07-09 13:06:44'),
(3, 2, 2, '这个设计看起来非常坚固！我特别喜欢你如何整合防御工事和资源存储区。', '2025-07-09 13:06:44'),
(4, 3, 2, '作为薇洛，我总是利用她的打火机在晚上节省资源。另外，烧掉树林是获取大量木炭的快速方法。', '2025-07-09 13:06:44'),
(5, 3, 4, '但要小心不要在基地附近纵火，尤其是在夏天！我曾经不小心烧毁了整个基地...', '2025-07-09 13:06:44'),
(6, 5, 5, '我也遇到过', '2025-07-10 14:17:07'),
(7, 1, 5, '多重生几次就有经验了lol', '2025-07-10 14:53:56'),
(8, 3, 5, '好技巧！感谢楼主分享', '2025-07-10 14:56:14'),
(9, 4, 5, '沃尔夫冈是这个游戏中最强壮的角色，在他最强壮的状态下（饥饿值满），能够造成相当于其他无伤害加成的角色两倍的伤害，除此之外还能得到额外的 生命值 以及轻微的加速效果。这些加成取决于他在强势状态下的具体 饥饿值 。举例来说，当他的饥饿值为300点（也就是饥饿值满）时，沃尔夫冈能造成两倍伤害、拥有300点生命值上限并且得到最大的加速效果，但是随着他的饥饿值慢慢下降，这三个加成也会随之降低。', '2025-07-10 14:59:10'),
(10, 2, 6, '哇！', '2025-07-10 15:00:24'),
(11, 1, 6, '你可以去月岛砍海带，种自己家旁边，这样你冬天就不会饿到了', '2025-07-10 15:01:51'),
(12, 5, 6, '好发现，呼叫一下游戏设计师', '2025-07-10 15:02:32'),
(13, 4, 6, '吃肉丸，性价比高', '2025-07-10 15:03:15'),
(14, 1, 7, '多砍树搭建营火，还可以下洞穴捡荧光果做矿灯', '2025-07-10 15:05:04'),
(15, 2, 9, '赞', '2025-07-11 16:18:28'),
(16, 3, 12, '学到了', '2025-07-12 09:10:48'),
(17, 7, 12, '求助，/(ㄒoㄒ)/~~', '2025-07-12 09:11:17'),
(18, 6, 12, '你先沿着地图边缘绕一圈，最后看地图大陆缺口处对着的方向就是月岛', '2025-07-12 09:12:24'),
(19, 8, 12, '首先，旺达并没有生命值，她的生命值被“年龄值”所取代。年龄最年轻为 20 而最老为 80，初始值为 38。在到达 80 岁时，旺达会直接死亡。旺达每 40 秒会老一岁，显示为年龄数字 +1。年龄只可以通过使用不老表来降低，一次可以快速降低 8 岁的年龄，除此之外没有任何方法降低年龄。', '2025-07-12 09:15:41'),
(20, 8, 12, '每当旺达遇到本应导致生命值减少的情况（比如被攻击）时，旺达会快速线性增加等同于减少量 40% 的年龄。这一换算不受到任何因素影响，即旺达的年龄基本等效于 150 点生命值。但与生命值不同的是，旺达年龄的增加或减少都是一个持续性的过程，这意味着即使旺达受到致命伤害也不会立即死亡。', '2025-07-12 09:15:57'),
(21, 8, 12, '旺达在 20 ~ 35 岁为青年，36 ~ 64 岁为中年，65 ~ 80 岁为老年。随着年龄的提高，旺达装备暗影物品手部装备时造成的物理伤害会提升、装备暗影物品受到的理智值惩罚会更低，使用魔杖类道具消耗的理智会更低。', '2025-07-12 09:16:21'),
(22, 8, 12, '旺达有八件特殊的冒险家物品，分别是制作和拆解怀表的工具，怀表的材料，和六个功能各不相同的怀表。这些物品全部只能由旺达自己使用。当旺达将这些怀表放在她的物品栏和装备栏中时，怀表不会因为旺达的落水、死亡或青蛙攻击而掉落（第二次机会表除外，它会在旺达死亡时掉落，以便玩家复活自己）。', '2025-07-12 09:16:38'),
(23, 8, 12, '钟表匠工具：用于拆解怀表并返还所有材料（噩梦燃料除外）和加工时间碎片，该工具不会被消耗。', '2025-07-12 09:16:55'),
(24, 8, 12, '不老表：无耐久，冷却时间 2 分钟。旺达可以使用不老表让自己返老还童，每次快速逐渐回复共8年龄。各个不老表的冷却时间相互独立。', '2025-07-12 09:17:14'),
(25, 8, 12, '我们开局出生会自带一块不老表，不老表有使用CD，一块不老表基本能保证我们不会轻易老死，只要我们再做出一块，就不需要担心受伤问题。', '2025-07-12 09:18:34'),
(26, 8, 12, '旺达最喜欢的食物是太妃糖。旺达食用太妃糖不会增长年龄，且会额外回复 15点生命值', '2025-07-12 09:19:03');

-- --------------------------------------------------------

--
-- 表的结构 `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, '王梦晨', 'wangmc_priscilla@163.com', '致谢', '感谢我们做出这个平台', '2025-07-11 16:08:37');

-- --------------------------------------------------------

--
-- 表的结构 `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, '饥荒新版本即将发布', '《饥荒》开发团队宣布，新版本将于下月推出。这次更新将带来全新的生物群落、角色和游戏机制，玩家将能探索前所未见的区域并面对新的挑战。', '2025-07-09 13:06:44', '2025-07-09 13:06:44'),
(2, '春季活动开启', '春季活动现已开启！在活动期间，玩家将有机会收集特殊的春季物品，并解锁限定皮肤。不要错过这个机会，参与活动赢取丰厚奖励。', '2025-07-09 13:06:44', '2025-07-09 13:06:44'),
(3, '多人服务器维护通知', '为了提升游戏体验，我们将于本周六对多人服务器进行维护。维护期间，服务器将暂时无法访问。我们将尽快完成维护工作，感谢您的理解与支持。', '2025-07-09 13:06:44', '2025-07-09 13:06:44');

-- --------------------------------------------------------

--
-- 表的结构 `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `user_id`, `category_id`, `views`, `created_at`, `updated_at`) VALUES
(1, '新手如何度过第一个冬天?', '我是饥荒新手，想了解如何在游戏中度过第一个冬天。有什么必备物品和技巧吗？', 2, 2, 11, '2025-07-09 13:06:44', '2025-07-12 08:04:31'),
(2, '分享我的石头堡垒设计', '经过多日建造，终于完成了我的石头堡垒，这里有一些设计理念和建造过程的截图。', 3, 4, 10, '2025-07-09 13:06:44', '2025-07-12 08:07:39'),
(3, '关于薇洛的火焰免疫技巧', '想分享一些使用薇洛时如何充分利用她的火焰免疫特性，以及一些常见的陷阱。', 3, 3, 6, '2025-07-09 13:06:44', '2025-07-12 09:10:48'),
(4, '沃尔夫冈力量怎么最大化?', '有谁知道如何最有效地保持沃尔夫冈的力量状态？需要什么食物搭配最好？', 4, 5, 6, '2025-07-09 13:06:44', '2025-07-10 15:03:15'),
(5, '发现一个有趣的地图生成BUG', '我最近发现了一个有趣的地图生成BUG，导致资源以奇怪的方式分布。有人也遇到过吗？', 2, 6, 8, '2025-07-09 13:06:44', '2025-07-12 08:03:50'),
(6, '新人入坑，想问下月岛在哪里呀', 'Hi!大家好，这边是新入坑的萌新一枚，这两天逛咱们论坛发现有人提到月岛，据说是要坐船从海上前往，想问下大家寻找月岛有什么规律吗？', 8, 2, 4, '2025-07-11 16:03:38', '2025-07-12 09:12:24'),
(7, '云存档消失', '我加了血量显示mod后和朋友们联机的云存档不能正常存储，友友们有什么解决方法吗？', 12, 6, 3, '2025-07-12 09:10:14', '2025-07-12 09:11:17'),
(8, '最特别的角色——旺达，使用技巧分享', '楼主买了拓展包终于有了角色旺达，这几天玩下来总结了一些小技巧供大家参考', 12, 5, 18, '2025-07-12 09:14:55', '2025-07-12 09:21:21');

-- --------------------------------------------------------

--
-- 表的结构 `updates`
--

CREATE TABLE `updates` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `update_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `updates`
--

INSERT INTO `updates` (`id`, `title`, `description`, `update_date`, `created_at`) VALUES
(1, '冬季更新', '引入新的冬季怪物和生存挑战，增加保暖机制和新的冬季专属物品。', '2023-12-15', '2025-07-09 13:06:44'),
(2, '海洋探索', '扩展了海洋内容，增加了船只系统，可以探索海岛并遭遇海洋生物。', '2023-09-20', '2025-07-09 13:06:44'),
(3, '洞穴重制', '重新设计了洞穴系统，增加新的区域和资源，提高地下世界的探索性。', '2023-06-10', '2025-07-09 13:06:44'),
(4, '农业系统更新', '改进了种植系统，增加新的作物和农业工具，使农场经营更加丰富。', '2023-03-05', '2025-07-09 13:06:44'),
(5, '生物群落扩展', '增加了三个全新的生物群落，每个都有独特的生物和资源。', '2022-11-28', '2025-07-09 13:06:44');

-- --------------------------------------------------------

--
-- 表的结构 `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- 转存表中的数据 `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `avatar`, `bio`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$8MeF5iih9q1NX8BdIKbJy.u.tBUKWEQPh6.C91KqvHCjd0g90qcwu', NULL, NULL, '2025-07-09 13:06:44', '2025-07-09 13:06:44', NULL),
(2, 'wilson', 'wilson@example.com', '$2y$10$8MeF5iih9q1NX8BdIKbJy.u.tBUKWEQPh6.C91KqvHCjd0g90qcwu', NULL, NULL, '2025-07-09 13:06:44', '2025-07-09 13:06:44', NULL),
(3, 'willow', 'willow@example.com', '$2y$10$8MeF5iih9q1NX8BdIKbJy.u.tBUKWEQPh6.C91KqvHCjd0g90qcwu', NULL, NULL, '2025-07-09 13:06:44', '2025-07-09 13:06:44', NULL),
(4, 'wolfgang', 'wolfgang@example.com', '$2y$10$8MeF5iih9q1NX8BdIKbJy.u.tBUKWEQPh6.C91KqvHCjd0g90qcwu', NULL, NULL, '2025-07-09 13:06:44', '2025-07-09 13:06:44', NULL),
(5, 'wmc', 'wangmc_priscilla@163.com', '$2y$10$Zs1XshKJjm4nVtYpn84Nu.42nim8hEpo9cgBwP8P8l2/qy34ghCPy', NULL, NULL, '2025-07-10 14:15:12', '2025-07-10 14:15:12', NULL),
(6, 'swh', '123456@163.com', '$2y$10$T0RhgwKZgHoSXPKMjr/u8uZ0/aHZAoSBWuUEKrxUZ5WkFkI5qpIxG', NULL, NULL, '2025-07-10 14:59:54', '2025-07-10 14:59:54', NULL),
(7, 'priscilla', 'shijiediyiwmc@163.com', '$2y$10$LkoGyRv8/aG8xG0j9aGVbejPvLHq5D.4lNMsrbGvY1JWYdI.pAkxK', NULL, NULL, '2025-07-10 15:03:43', '2025-07-10 15:03:43', NULL),
(8, 'lily', 'never@163.com', '$2y$10$ACOsqPyasxyHApk9Lgzu3eu231mgibkmDSfIHiItMBMVWfOMsco.G', NULL, NULL, '2025-07-11 15:59:19', '2025-07-11 15:59:19', NULL),
(9, '小王', 'xiaowang@163', '$2y$10$AmZWRnbgIWK81IHU0FXDJeDFr/pp.wk1Hq7DVeqbt6eBs0RzBJRKm', NULL, NULL, '2025-07-11 16:16:55', '2025-07-11 16:16:55', NULL),
(10, '王梦晨的妈妈', 'wangma@163.com', '$2y$10$9zrcNVn3mulQJRNW7Em7c.cGrP5UTXuOCwGfKWZsTr3k2ogMVw.bi', NULL, NULL, '2025-07-12 07:49:02', '2025-07-12 07:49:02', NULL),
(11, 'gamemanager', 'gamemanager@163.com', '$2y$10$kWUt/C2g3KyRTSEAOw.m/.doHPUE19eJxpNXBTlnpYkpG7u75uI62', NULL, NULL, '2025-07-12 08:06:50', '2025-07-12 08:06:50', NULL),
(12, 'drop', 'drop@163.com', '$2y$10$h1VAZ3rQQvtE3mtwPXtpC.kO3nu3OONPoQU3BJBtges9Y5B/rhq4K', NULL, NULL, '2025-07-12 09:08:02', '2025-07-12 09:08:02', NULL);

--
-- 转储表的索引
--

--
-- 表的索引 `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `character_categories`
--
ALTER TABLE `character_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `character_id` (`character_id`);

--
-- 表的索引 `character_perks`
--
ALTER TABLE `character_perks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `character_id` (`character_id`);

--
-- 表的索引 `character_weaknesses`
--
ALTER TABLE `character_weaknesses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `character_id` (`character_id`);

--
-- 表的索引 `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- 表的索引 `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- 表的索引 `updates`
--
ALTER TABLE `updates`
  ADD PRIMARY KEY (`id`);

--
-- 表的索引 `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用表AUTO_INCREMENT `characters`
--
ALTER TABLE `characters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- 使用表AUTO_INCREMENT `character_categories`
--
ALTER TABLE `character_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- 使用表AUTO_INCREMENT `character_perks`
--
ALTER TABLE `character_perks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- 使用表AUTO_INCREMENT `character_weaknesses`
--
ALTER TABLE `character_weaknesses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- 使用表AUTO_INCREMENT `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- 使用表AUTO_INCREMENT `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- 使用表AUTO_INCREMENT `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- 使用表AUTO_INCREMENT `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- 使用表AUTO_INCREMENT `updates`
--
ALTER TABLE `updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- 使用表AUTO_INCREMENT `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- 限制导出的表
--

--
-- 限制表 `character_categories`
--
ALTER TABLE `character_categories`
  ADD CONSTRAINT `character_categories_ibfk_1` FOREIGN KEY (`character_id`) REFERENCES `characters` (`id`) ON DELETE CASCADE;

--
-- 限制表 `character_perks`
--
ALTER TABLE `character_perks`
  ADD CONSTRAINT `character_perks_ibfk_1` FOREIGN KEY (`character_id`) REFERENCES `characters` (`id`) ON DELETE CASCADE;

--
-- 限制表 `character_weaknesses`
--
ALTER TABLE `character_weaknesses`
  ADD CONSTRAINT `character_weaknesses_ibfk_1` FOREIGN KEY (`character_id`) REFERENCES `characters` (`id`) ON DELETE CASCADE;

--
-- 限制表 `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- 限制表 `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
