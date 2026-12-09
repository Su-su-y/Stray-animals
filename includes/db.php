<?php
// 数据库配置文件
$db_host = 'localhost';
$db_user = 'animal2026';
$db_pass = '3283dd94e957f7b0';  // 请修改为您的实际密码
$db_name = 'animal2026';

// 创建连接
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

// 设置字符集
$conn->set_charset("utf8mb4");
?>
