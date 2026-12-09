<?php
// 修复数据库表结构
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';

if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

echo "<h2>修复数据库表结构</h2>";

// 修改 personality 字段长度
$sql = "ALTER TABLE pets MODIFY personality VARCHAR(50) NOT NULL";
if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ personality 字段已修改为 VARCHAR(50)</p>";
} else {
    echo "<p style='color:red'>✗ 修改失败: " . $conn->error . "</p>";
}

// 修改 skill 字段长度
$sql = "ALTER TABLE pets MODIFY skill VARCHAR(50) NOT NULL";
if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ skill 字段已修改为 VARCHAR(50)</p>";
} else {
    echo "<p style='color:red'>✗ 修改失败: " . $conn->error . "</p>";
}

// 修改 description 字段长度
$sql = "ALTER TABLE pets MODIFY description TEXT NOT NULL";
if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ description 字段已修改为 TEXT</p>";
} else {
    echo "<p style='color:red'>✗ 修改失败: " . $conn->error . "</p>";
}

echo "<p><a href='import_pets.php' style='display:inline-block;padding:10px 20px;background:#8B5A2B;color:white;text-decoration:none;border-radius:5px;'>去导入宠物数据</a></p>";
?>
