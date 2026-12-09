<?php
// 检查领养申请数据
session_start();
require_once '../includes/db.php';

echo "<h2>数据库检查</h2>";

// 检查表是否存在
$result = $conn->query("SHOW TABLES LIKE 'adoption_applications'");
if ($result->num_rows == 0) {
    die("错误：adoption_applications 表不存在！");
}
echo "<p style='color:green'>✓ adoption_applications 表存在</p>";

// 检查数据数量
$result = $conn->query("SELECT COUNT(*) as count FROM adoption_applications");
$row = $result->fetch_assoc();
echo "<p>当前申请数量: " . $row['count'] . "</p>";

// 显示最近5条记录
$result = $conn->query("SELECT * FROM adoption_applications ORDER BY id DESC LIMIT 5");
if ($result->num_rows > 0) {
    echo "<h3>最近5条申请记录：</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>宠物ID</th><th>申请人</th><th>电话</th><th>状态</th><th>创建时间</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['pet_id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['applicant_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['applicant_phone']) . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>没有申请记录</p>";
}

echo "<p><a href='applications.php'>返回领养申请管理</a></p>";
?>
