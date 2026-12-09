<?php
// 检查用户数据
require_once '../includes/db.php';

echo "<h2>用户数据检查</h2>";

// 检查表是否存在
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows == 0) {
    die("错误：users 表不存在！");
}
echo "<p style='color:green'>✓ users 表存在</p>";

// 检查数据数量
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $result->fetch_assoc();
echo "<p>当前用户数量: " . $row['count'] . "</p>";

// 显示所有用户
$result = $conn->query("SELECT id, username, nickname, email, phone, status, created_at FROM users ORDER BY id DESC");
if ($result->num_rows > 0) {
    echo "<h3>所有用户：</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>用户名</th><th>昵称</th><th>邮箱</th><th>电话</th><th>状态</th><th>注册时间</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['nickname'] ?? '') . "</td>";
        echo "<td>" . htmlspecialchars($row['email'] ?? '') . "</td>";
        echo "<td>" . htmlspecialchars($row['phone'] ?? '') . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>没有用户记录</p>";
}

echo "<p><a href='users.php'>返回用户管理</a></p>";
?>
