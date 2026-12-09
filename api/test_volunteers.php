<?php
header('Content-Type: application/json');

require_once '../includes/db.php';

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'volunteers'");
$table_exists = $table_check->num_rows > 0;

$result = [
    'table_exists' => $table_exists,
    'message' => $table_exists ? '表存在' : '表不存在'
];

if ($table_exists) {
    // 获取记录数
    $count_result = $conn->query("SELECT COUNT(*) as total FROM volunteers");
    $result['total_records'] = $count_result->fetch_assoc()['total'];
    
    // 获取最近5条记录
    $recent = $conn->query("SELECT id, name, phone, status, created_at FROM volunteers ORDER BY id DESC LIMIT 5");
    $result['recent_records'] = [];
    while ($row = $recent->fetch_assoc()) {
        $result['recent_records'][] = $row;
    }
}

echo json_encode($result);
?>
