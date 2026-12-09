<?php
// 关闭错误显示，确保只返回 JSON
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json');

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => '未登录']);
    exit;
}

// 允许的图片类型
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$max_size = 5 * 1024 * 1024; // 5MB

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => '请求方式错误']);
        exit;
    }
    
    if (!isset($_FILES['image'])) {
        echo json_encode(['success' => false, 'message' => '没有收到文件']);
        exit;
    }
    
    $file = $_FILES['image'];
    
    // 检查错误
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => '文件大小超过服务器限制',
            UPLOAD_ERR_FORM_SIZE => '文件大小超过表单限制',
            UPLOAD_ERR_PARTIAL => '文件只上传了一部分',
            UPLOAD_ERR_NO_FILE => '没有文件被上传',
            UPLOAD_ERR_NO_TMP_DIR => '找不到临时文件夹',
            UPLOAD_ERR_CANT_WRITE => '文件写入失败',
            UPLOAD_ERR_EXTENSION => '上传被扩展阻止'
        ];
        $error_msg = $error_messages[$file['error']] ?? '未知错误代码: ' . $file['error'];
        echo json_encode(['success' => false, 'message' => '上传失败：' . $error_msg]);
        exit;
    }
    
    // 检查文件类型 - 使用浏览器传来的 MIME 类型（不需要 fileinfo 扩展）
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => '只允许上传 JPG、PNG、GIF、WEBP 格式的图片，当前类型: ' . $file['type']]);
        exit;
    }
    
    // 检查文件大小
    if ($file['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => '图片大小不能超过 5MB']);
        exit;
    }
    
    // 创建上传目录 - 使用绝对路径
    $upload_dir = dirname(__DIR__) . '/uploads/lost_pets/';
    
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            echo json_encode(['success' => false, 'message' => '创建上传目录失败: ' . $upload_dir]);
            exit;
        }
    }
    
    if (!is_writable($upload_dir)) {
        echo json_encode(['success' => false, 'message' => '上传目录没有写入权限: ' . $upload_dir]);
        exit;
    }
    
    // 生成文件名
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // 根据 MIME 类型设置扩展名
    $ext_map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $ext = $ext_map[$file['type']] ?? 'jpg';
    }
    
    $filename = 'lost_pet_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    $filepath = $upload_dir . $filename;
    
    // 移动文件
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        echo json_encode(['success' => false, 'message' => '保存文件失败，请检查目录权限']);
        exit;
    }
    
    // 返回相对路径
    $relative_path = 'uploads/lost_pets/' . $filename;
    echo json_encode([
        'success' => true,
        'message' => '上传成功',
        'url' => $relative_path
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '系统错误: ' . $e->getMessage()]);
}
?>
