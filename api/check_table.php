<?php
header('Content-Type: application/json');

require_once '../includes/db.php';

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'volunteers'");
if ($table_check->num_rows === 0) {
    echo json_encode(['error' => '表不存在']);
    exit;
}

// 获取表结构
$result = $conn->query("DESCRIBE volunteers");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

// 获取记录数
$count_result = $conn->query("SELECT COUNT(*) as total FROM volunteers");
$total_records = $count_result->fetch_assoc()['total'];

// 获取最近3条记录
$recent = $conn->query("SELECT id, name, phone, age_range, experience, type, event_name, created_at FROM volunteers ORDER BY id DESC LIMIT 3");
$recent_records = [];
while ($row = $recent->fetch_assoc()) {
    $recent_records[] = $row;
}

echo json_encode([
    'table_exists' => true,
    'columns' => $columns,
    'has_age_range' => in_array('age_range', $columns),
    'has_experience' => in_array('experience', $columns),
    'total_records' => $total_records,
    'recent_records' => $recent_records
]);
?>
