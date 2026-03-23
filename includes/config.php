<?php
// 数据库连接配置

$db_host = 'localhost';
$port = '3307';
$db_username = 'root';
$db_password = '';
$db_name = 'jihuang_db';

try {
    $conn = new PDO("mysql:host=$db_host:$port;dbname=$db_name;charset=utf8mb4", $db_username, $db_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("和换行  failed: " . $e->getMessage());
}
?>