<?php
// 显示所有错误
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '请求方式错误']);
    exit;
}

// 处理文件上传
$img_url = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['image'];
    
    // 检查文件类型
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => '只允许上传 JPG, PNG, GIF, WEBP 格式的图片']);
        exit;
    }
    
    // 检查文件大小（最大 5MB）
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'message' => '图片大小不能超过 5MB']);
        exit;
    }
    
    // 创建上传目录
    $uploadDir = '../uploads/lost_pets/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // 生成唯一文件名
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'lost_' . date('YmdHis') . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadDir . $filename;
    
    // 移动上传的文件
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $img_url = 'uploads/lost_pets/' . $filename;
    } else {
        echo json_encode(['success' => false, 'message' => '图片上传失败']);
        exit;
    }
}

// 获取其他表单数据
$name = isset($_POST['name']) ? $_POST['name'] : '';
$type = isset($_POST['type']) ? $_POST['type'] : 'other';
$breed = isset($_POST['breed']) ? $_POST['breed'] : '';
$location = isset($_POST['location']) ? $_POST['location'] : '';
$lost_time = isset($_POST['time']) ? $_POST['time'] : null;
$description = isset($_POST['description']) ? $_POST['description'] : '';
$contact_name = isset($_POST['contactName']) ? $_POST['contactName'] : '';
$contact_phone = isset($_POST['contact']) ? $_POST['contact'] : '';

// 如果联系人为空，使用默认值
if (empty($contact_name)) {
    $contact_name = '匿名';
}

// 类型映射
$type_map = array(
    'dog' => 'dog',
    'cat' => 'cat',
    'bird' => 'other',
    'rabbit' => 'other',
    'other' => 'other'
);
$type = isset($type_map[$type]) ? $type_map[$type] : 'other';

// 验证必填字段
if (empty($name) || empty($location) || empty($contact_phone)) {
    echo json_encode(['success' => false, 'message' => '请填写必填项']);
    exit;
}

// 如果没有上传图片，使用默认图片
if (empty($img_url)) {
    $img_url = 'https://picsum.photos/seed/default/600/400';
}

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'lost_pets'");
if ($table_check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => '数据库表不存在，请先安装走失动物表']);
    exit;
}

// 插入数据库
$stmt = $conn->prepare("INSERT INTO lost_pets (name, type, breed, location, lost_time, description, contact_name, contact_phone, img_url, status, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'lost', 0)");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'SQL准备失败：' . $conn->error]);
    exit;
}
$stmt->bind_param("sssssssss", $name, $type, $breed, $location, $lost_time, $description, $contact_name, $contact_phone, $img_url);

if ($stmt->execute()) {
    $pet_id = $stmt->insert_id;
    echo json_encode(array(
        'success' => true,
        'message' => '发布成功，等待审核',
        'data' => array(
            'id' => $pet_id,
            'name' => $name,
            'img_url' => $img_url,
            'status' => 'pending'
        )
    ));
} else {
    echo json_encode(['success' => false, 'message' => '数据库错误：' . $stmt->error]);
}
?>
