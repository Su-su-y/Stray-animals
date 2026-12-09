<?php
// 图片上传处理 - 修复版
session_start();

// 显示所有错误
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit;
}

// 设置上传目录 - 使用绝对路径
$uploadDir = dirname(__DIR__) . '/uploads/pets/';

// 检查并创建目录
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        echo json_encode(['success' => false, 'message' => '创建目录失败: ' . $uploadDir]);
        exit;
    }
}

// 检查目录是否可写
if (!is_writable($uploadDir)) {
    echo json_encode(['success' => false, 'message' => '目录不可写: ' . $uploadDir]);
    exit;
}

// 检查是否有文件上传
if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'message' => '没有文件上传']);
    exit;
}

if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errorMessages = [
        UPLOAD_ERR_INI_SIZE => '文件大小超过服务器限制',
        UPLOAD_ERR_FORM_SIZE => '文件大小超过表单限制',
        UPLOAD_ERR_PARTIAL => '文件部分上传失败',
        UPLOAD_ERR_NO_FILE => '没有文件被上传',
        UPLOAD_ERR_NO_TMP_DIR => '找不到临时目录',
        UPLOAD_ERR_CANT_WRITE => '文件写入失败',
        UPLOAD_ERR_EXTENSION => '上传被扩展阻止'
    ];
    $error = $errorMessages[$_FILES['image']['error']] ?? '未知错误: ' . $_FILES['image']['error'];
    echo json_encode(['success' => false, 'message' => '上传失败: ' . $error]);
    exit;
}

$file = $_FILES['image'];

// 检查文件类型
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($file['type'], $allowedTypes)) {
    echo json_encode(['success' => false, 'message' => '只允许上传 JPG, PNG, GIF, WEBP 格式的图片，当前类型: ' . $file['type']]);
    exit;
}

// 检查文件大小（最大 5MB）
$maxSize = 5 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'message' => '图片大小不能超过 5MB']);
    exit;
}

// 生成唯一文件名
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'pet_' . date('YmdHis') . '_' . uniqid() . '.' . $extension;
$filepath = $uploadDir . $filename;

// 检查临时文件是否存在
if (!file_exists($file['tmp_name'])) {
    echo json_encode(['success' => false, 'message' => '临时文件不存在: ' . $file['tmp_name']]);
    exit;
}

// 移动上传的文件
if (move_uploaded_file($file['tmp_name'], $filepath)) {
    // 验证文件是否真的保存成功
    if (file_exists($filepath)) {
        $relativePath = 'uploads/pets/' . $filename;
        echo json_encode([
            'success' => true,
            'message' => '上传成功',
            'url' => $relativePath,
            'full_url' => '../' . $relativePath,
            'debug' => [
                'save_path' => $filepath,
                'file_size' => filesize($filepath)
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => '文件保存后验证失败']);
    }
} else {
    $error = error_get_last();
    echo json_encode([
        'success' => false,
        'message' => '文件保存失败',
        'debug' => [
            'tmp_name' => $file['tmp_name'],
            'target' => $filepath,
            'error' => $error
        ]
    ]);
}
?>
