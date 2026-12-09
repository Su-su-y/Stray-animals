<?php
// 测试注册API
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

// 测试数据
$testData = [
    'username' => 'testuser' . time(),
    'password' => '123456',
    'nickname' => '测试用户',
    'email' => 'test@test.com',
    'phone' => '13800138000'
];

echo "测试注册功能...\n";
echo "测试数据: " . json_encode($testData, JSON_UNESCAPED_UNICODE) . "\n\n";

// 模拟POST请求
$rawData = json_encode($testData);
$data = json_decode($rawData, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => '无法解析请求数据']);
    exit;
}

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';
$nickname = trim($data['nickname'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');

echo "解析后的数据:\n";
echo "username: $username\n";
echo "password: " . ($password ? '已设置' : '未设置') . "\n";
echo "nickname: $nickname\n";
echo "email: $email\n";
echo "phone: $phone\n\n";

// 验证必填字段
if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => '用户名和密码不能为空']);
    exit;
}

// 检查用户名是否已存在
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => '用户名已存在']);
    exit;
}

// 密码加密
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 插入用户数据
$stmt = $conn->prepare("INSERT INTO users (username, password, nickname, email, phone, status) VALUES (?, ?, ?, ?, ?, 'active')");
$stmt->bind_param("sssss", $username, $hashedPassword, $nickname, $email, $phone);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => '注册成功', 'user_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => '注册失败：' . $stmt->error]);
}
?>
