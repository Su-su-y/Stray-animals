<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../includes/db.php';

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'volunteers'");
if ($table_check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => '数据表不存在，请先访问 admin/install_volunteers.php 创建表']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '请求方式错误']);
    exit;
}

// 获取POST数据
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => '数据格式错误']);
    exit;
}

// 提取数据
$name = trim($data['name'] ?? '');
$gender = $data['gender'] ?? 'other';
$age = intval($data['age'] ?? 0);
$phone = trim($data['phone'] ?? '');
$email = trim($data['email'] ?? '');
$wechat = trim($data['wechat'] ?? '');
$city = trim($data['city'] ?? '');
$address = trim($data['address'] ?? '');
$skills = trim($data['skills'] ?? '');
$experience = trim($data['experience'] ?? '');
$availability = trim($data['availability'] ?? '');
$motivation = trim($data['motivation'] ?? '');
$type = $data['type'] ?? 'longterm'; // event-活动志愿者, longterm-长期志愿者
$event_name = trim($data['event_name'] ?? '');

// 验证必填字段
if (empty($name) || empty($phone) || empty($city)) {
    echo json_encode(['success' => false, 'message' => '请填写必填项（姓名、电话、城市）']);
    exit;
}

// 验证手机号格式
if (!preg_match('/^1[3-9]\d{9}$/', $phone)) {
    echo json_encode(['success' => false, 'message' => '请输入正确的手机号码']);
    exit;
}

// 检查手机号是否已申请
$stmt = $conn->prepare("SELECT id FROM volunteers WHERE phone = ? AND status != 'rejected'");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => '数据表不存在，请先访问 http://' . $_SERVER['HTTP_HOST'] . '/admin/install_volunteers.php 创建表']);
    exit;
}
$stmt->bind_param("s", $phone);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => '该手机号已提交申请，请勿重复提交']);
    exit;
}

// 插入数据库
$stmt = $conn->prepare("INSERT INTO volunteers (name, gender, age, phone, email, wechat, city, address, skills, experience, availability, motivation, type, event_name, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
if ($stmt === false) {
    echo json_encode(['success' => false, 'message' => '数据表不存在，请先访问 http://' . $_SERVER['HTTP_HOST'] . '/admin/install_volunteers.php 创建表']);
    exit;
}
$stmt->bind_param("ssisssssssssss", $name, $gender, $age, $phone, $email, $wechat, $city, $address, $skills, $experience, $availability, $motivation, $type, $event_name);

if ($stmt->execute()) {
    $volunteer_id = $stmt->insert_id;
    echo json_encode([
        'success' => true,
        'message' => '申请提交成功，等待审核',
        'data' => [
            'id' => $volunteer_id,
            'name' => $name,
            'status' => 'pending'
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => '保存失败：' . $conn->error]);
}
?>
