<?php
// 测试图片访问
$testImages = [
    'uploads/pets/pet_20260413164658_69dcad8260335.jpg',
    'uploads/pets/pet_20260413165311_69dcacf7b29e6.jpg',
];

echo "<h2>图片访问测试</h2>";

foreach ($testImages as $img) {
    echo "<h3>测试: $img</h3>";
    
    // 检查文件是否存在
    $fullPath = __DIR__ . '/' . $img;
    if (file_exists($fullPath)) {
        echo "<p style='color:green'>✓ 文件存在</p>";
        echo "<p>文件大小: " . filesize($fullPath) . " bytes</p>";
        echo "<p>文件权限: " . substr(sprintf('%o', fileperms($fullPath)), -4) . "</p>";
        
        // 尝试读取文件
        $content = file_get_contents($fullPath);
        if ($content !== false) {
            echo "<p style='color:green'>✓ 可以读取文件</p>";
            echo "<p>前几个字节: " . bin2hex(substr($content, 0, 8)) . "</p>";
            
            // 检查是否是有效的图片
            $imageInfo = getimagesize($fullPath);
            if ($imageInfo) {
                echo "<p style='color:green'>✓ 是有效的图片</p>";
                echo "<p>图片类型: " . $imageInfo['mime'] . "</p>";
                echo "<p>图片尺寸: " . $imageInfo[0] . "x" . $imageInfo[1] . "</p>";
            } else {
                echo "<p style='color:red'>✗ 不是有效的图片文件</p>";
            }
            
            // 显示图片
            echo "<p>图片预览:</p>";
            echo "<img src='$img' style='max-width:200px;border:2px solid red;'><br>";
            echo "<p>直接链接: <a href='$img' target='_blank'>$img</a></p>";
        } else {
            echo "<p style='color:red'>✗ 无法读取文件</p>";
        }
    } else {
        echo "<p style='color:red'>✗ 文件不存在: $fullPath</p>";
    }
    echo "<hr>";
}

echo "<h3>当前目录: " . __DIR__ . "</h3>";
echo "<h3>当前URL: " . $_SERVER['REQUEST_URI'] . "</h3>";
?>
