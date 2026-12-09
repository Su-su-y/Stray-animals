<?php
session_start();
require_once '../includes/db.php';

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 获取所有宠物
$result = $conn->query("SELECT id, name, img_url FROM pets ORDER BY id");
$pets = $result->fetch_all(MYSQLI_ASSOC);

echo "<h2>宠物图片路径检查</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>名字</th><th>数据库中的路径</th><th>完整路径</th><th>文件是否存在</th><th>图片预览</th></tr>";

foreach ($pets as $pet) {
    $dbPath = $pet['img_url'];
    $fullPath = '../' . $dbPath;
    $exists = !empty($dbPath) && file_exists($fullPath);
    
    echo "<tr>";
    echo "<td>{$pet['id']}</td>";
    echo "<td>{$pet['name']}</td>";
    echo "<td>" . ($dbPath ?: '空') . "</td>";
    echo "<td>{$fullPath}</td>";
    echo "<td>" . ($exists ? '存在' : '不存在') . "</td>";
    echo "<td>";
    if ($exists) {
        echo "<img src='{$fullPath}' style='width:50px;height:50px;object-fit:cover;'>";
    } else {
        echo "无图片";
    }
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

// 显示 uploads/pets 目录中的所有图片
echo "<h2>uploads/pets 目录中的图片</h2>";
$images = glob('../uploads/pets/*');
foreach ($images as $img) {
    $imgName = basename($img);
    echo "<div style='display:inline-block;margin:10px;text-align:center;'>";
    echo "<img src='{$img}' style='width:100px;height:100px;object-fit:cover;'><br>";
    echo $imgName;
    echo "</div>";
}
?>
