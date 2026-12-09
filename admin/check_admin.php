<?php
// 检查管理员账户
require_once '../includes/db.php';

echo "<h2>管理员账户检查</h2>";

// 检查 admins 表是否存在
$result = $conn->query("SHOW TABLES LIKE 'admins'");
if ($result->num_rows == 0) {
    die("错误：admins 表不存在！");
}
echo "<p style='color:green'>✓ admins 表存在</p>";

// 检查数据数量
$result = $conn->query("SELECT COUNT(*) as count FROM admins");
$row = $result->fetch_assoc();
echo "<p>当前管理员数量: " . $row['count'] . "</p>";

// 显示所有管理员
$result = $conn->query("SELECT id, username, created_at FROM admins ORDER BY id DESC");
if ($result->num_rows > 0) {
    echo "<h3>所有管理员：</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>用户名</th><th>创建时间</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>没有管理员记录</p>";
}

echo "<hr><h3>重置管理员密码</h3>";
echo "<form method='POST'>";
echo "<p>用户名: <input type='text' name='reset_username' value='admin'></p>";
echo "<p>新密码: <input type='text' name='new_password' value='admin123'></p>";
echo "<p><button type='submit' name='reset'>重置密码</button></p>";
echo "</form>";

if (isset($_POST['reset'])) {
    $username = $_POST['reset_username'];
    $new_password = $_POST['new_password'];
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed_password, $username);
    
    if ($stmt->execute()) {
        echo "<p style='color:green'>✓ 密码重置成功！新密码: $new_password</p>";
    } else {
        echo "<p style='color:red'>✗ 密码重置失败: " . $conn->error . "</p>";
    }
}

echo "<p><a href='login.php'>返回登录页面</a></p>";
?>
