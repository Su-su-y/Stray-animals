<?php
// 测试文件，检查 PHP 错误
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP 运行正常<br>";

// 检查数据库连接
require_once '../includes/db.php';
echo "数据库连接成功<br>";

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'lost_pets'");
if ($table_check->num_rows === 0) {
    echo "错误：lost_pets 表不存在！<br>";
} else {
    echo "lost_pets 表存在<br>";
    
    // 检查表结构
    $result = $conn->query("DESCRIBE lost_pets");
    echo "表结构：<br>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
}
?>
