<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

echo "<h2>查找上传的文件</h2>";

// 获取数据库中的最新文件名
$result = $conn->query("SELECT id, name, img_url FROM pets ORDER BY id DESC LIMIT 5");
$db_files = [];
while ($row = $result->fetch_assoc()) {
    $db_files[] = $row;
    echo "<p>数据库 ID {$row['id']} ({$row['name']}): {$row['img_url']}</p>";
}

echo "<hr>";

// 在服务器上搜索这些文件
function searchFile($dir, $filename) {
    $files = glob($dir . '/*');
    foreach ($files as $file) {
        if (is_dir($file)) {
            $result = searchFile($file, $filename);
            if ($result) return $result;
        } elseif (basename($file) === $filename) {
            return $file;
        }
    }
    return false;
}

echo "<h3>文件搜索结果：</h3>";
foreach ($db_files as $db_file) {
    $filename = basename($db_file['img_url']);
    echo "<p>搜索: $filename</p>";
    
    // 在网站根目录搜索
    $found = searchFile('/www/wwwroot/hopepaws.top', $filename);
    if ($found) {
        echo "<p style='color:green'>✓ 找到: $found</p>";
    } else {
        echo "<p style='color:red'>✗ 未找到</p>";
    }
}

echo "<hr>";

// 检查上传目录权限
echo "<h3>目录权限检查：</h3>";
$uploadDir = '../uploads/pets/';
echo "<p>上传目录: $uploadDir</p>";
echo "<p>绝对路径: " . realpath($uploadDir) . "</p>";
echo "<p>是否存在: " . (is_dir($uploadDir) ? '是' : '否') . "</p>";
echo "<p>是否可写: " . (is_writable($uploadDir) ? '是' : '否') . "</p>";
echo "<p>权限: " . substr(sprintf('%o', fileperms($uploadDir)), -4) . "</p>";

// 尝试写入测试文件
$testFile = $uploadDir . 'test_' . time() . '.txt';
if (file_put_contents($testFile, 'test')) {
    echo "<p style='color:green'>✓ 测试写入成功</p>";
    unlink($testFile);
} else {
    echo "<p style='color:red'>✗ 测试写入失败</p>";
}

echo "<p><a href='pets.php'>返回宠物管理</a></p>";
?>
