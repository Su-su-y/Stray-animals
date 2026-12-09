<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

echo "<h2>图片上传诊断工具</h2>";

// 检查上传目录
$uploadDirs = [
    '../uploads/' => '主上传目录',
    '../uploads/pets/' => '宠物图片目录',
    '../uploads/lost_pets/' => '走失动物图片目录'
];

foreach ($uploadDirs as $dir => $name) {
    echo "<h3>$name</h3>";
    echo "<p>路径: $dir</p>";
    
    if (!is_dir($dir)) {
        echo "<p style='color:red'>✗ 目录不存在</p>";
        // 尝试创建
        if (mkdir($dir, 0755, true)) {
            echo "<p style='color:green'>✓ 已自动创建</p>";
        } else {
            echo "<p style='color:red'>✗ 创建失败，请手动创建</p>";
        }
    } else {
        echo "<p style='color:green'>✓ 目录存在</p>";
        
        // 检查权限
        if (is_writable($dir)) {
            echo "<p style='color:green'>✓ 目录可写</p>";
        } else {
            echo "<p style='color:red'>✗ 目录不可写，请设置权限为 755 或 777</p>";
        }
        
        // 列出文件
        $files = glob($dir . '*');
        echo "<p>文件数量: " . count($files) . "</p>";
        if (count($files) > 0) {
            echo "<ul>";
            foreach (array_slice($files, 0, 10) as $file) {
                $filename = basename($file);
                $size = filesize($file);
                echo "<li>$filename (" . round($size/1024, 2) . " KB)</li>";
            }
            echo "</ul>";
        }
    }
    echo "<hr>";
}

// 测试上传功能
echo "<h3>测试上传</h3>";
echo "<form method='POST' enctype='multipart/form-data'>";
echo "<input type='file' name='test_image' accept='image/*'>";
echo "<button type='submit' name='test_upload'>测试上传</button>";
echo "</form>";

if (isset($_POST['test_upload']) && isset($_FILES['test_image'])) {
    $testDir = '../uploads/test/';
    if (!is_dir($testDir)) {
        mkdir($testDir, 0755, true);
    }
    
    $filename = 'test_' . time() . '.jpg';
    $filepath = $testDir . $filename;
    
    if (move_uploaded_file($_FILES['test_image']['tmp_name'], $filepath)) {
        echo "<p style='color:green'>✓ 上传成功!</p>";
        echo "<p>文件路径: $filepath</p>";
        echo "<img src='$filepath' style='max-width:200px;'>";
        
        // 检查文件是否真的存在
        if (file_exists($filepath)) {
            echo "<p style='color:green'>✓ 文件确实存在于服务器</p>";
        } else {
            echo "<p style='color:red'>✗ 文件不存在！</p>";
        }
    } else {
        echo "<p style='color:red'>✗ 上传失败!</p>";
        echo "<p>错误码: " . $_FILES['test_image']['error'] . "</p>";
    }
}

echo "<p><a href='pets.php'>返回宠物管理</a></p>";
?>
