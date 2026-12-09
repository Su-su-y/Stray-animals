<?php
// 检查 users 表结构
require_once '../includes/db.php';

echo "<h2>数据库连接检查</h2>";

if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}
echo "<p style='color:green'>✓ 数据库连接成功</p>";

// 检查 users 表结构
$result = $conn->query("DESCRIBE users");
if ($result) {
    echo "<h3>users 表结构：</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>字段</th><th>类型</th><th>允许空</th><th>键</th><th>默认值</th><th>额外</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red'>无法获取表结构: " . $conn->error . "</p>";
}

// 检查是否有数据
echo "<h3>当前数据：</h3>";
$result = $conn->query("SELECT * FROM users");
echo "<p>用户数量: " . $result->num_rows . "</p>";

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'>";
    $first = true;
    while ($row = $result->fetch_assoc()) {
        if ($first) {
            echo "<tr>";
            foreach (array_keys($row) as $key) {
                echo "<th>$key</th>";
            }
            echo "</tr>";
            $first = false;
        }
        echo "<tr>";
        foreach ($row as $value) {
            echo "<td>" . htmlspecialchars($value ?? '') . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>
