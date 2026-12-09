<?php
// 检查数据库中的用户数据
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(['success' => false, 'message' => '数据库连接失败']);
    exit;
}

// 查询所有用户
$result = $conn->query("SELECT id, username, nickname, phone, LENGTH(password) as password_length, password as password_hash FROM users LIMIT 10");

$users = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // 隐藏部分密码信息
        $row['password_preview'] = substr($row['password_hash'], 0, 20) . '...';
        unset($row['password_hash']);
        $users[] = $row;
    }
}

echo json_encode([
    'success' => true,
    'count' => count($users),
    'users' => $users
]);
?>
