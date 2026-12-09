<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

// 获取POST数据
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => '数据格式错误']);
    exit;
}

// 提取数据
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$address = trim($data['address'] ?? '');
$animal_types = $data['animal_types'] ?? [];
$experience = trim($data['experience'] ?? '');

// 验证必填字段
if (empty($name) || empty($phone) || empty($address)) {
    echo json_encode(['success' => false, 'message' => '请填写所有必填项']);
    exit;
}

// 验证手机号格式
if (!preg_match('/^1[3-9]\d{9}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => '请输入正确的手机号码']);
    exit;
}

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'foster_applications'");
if ($table_check->num_rows === 0) {
    // 创建表
    $sql = "CREATE TABLE foster_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL COMMENT '姓名',
        phone VARCHAR(20) NOT NULL COMMENT '联系电话',
        address TEXT NOT NULL COMMENT '居住地址',
        animal_types VARCHAR(200) COMMENT '可寄养动物类型',
        experience TEXT COMMENT '养宠经验',
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT '审核状态',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='寄养家庭申请表'";
    
    if (!$conn->query($sql)) {
        echo json_encode(['success' => false, 'message' => '创建数据表失败：' . $conn->error]);
        exit;
    }
}

// 将动物类型数组转为字符串
$animal_types_str = implode(',', $animal_types);

// 插入数据库
$stmt = $conn->prepare("INSERT INTO foster_applications (name, phone, address, animal_types, experience, status) VALUES (?, ?, ?, ?, ?, 'pending')");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => '数据库错误：' . $conn->error]);
    exit;
}

$stmt->bind_param("sssss", $name, $phone, $address, $animal_types_str, $experience);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => '申请提交成功',
        'id' => $stmt->insert_id
    ]);
} else {
    echo json_encode(['success' => false, 'message' => '提交失败：' . $stmt->error]);
}
?>
