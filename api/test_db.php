<?php
header('Content-Type: application/json');

require_once '../includes/db.php';

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'lost_pets'");
$table_exists = $table_check->num_rows > 0;

// 获取表中的数据数量
$count = 0;
$pending_count = 0;
$approved_count = 0;

if ($table_exists) {
    $result = $conn->query("SELECT COUNT(*) as total FROM lost_pets");
    if ($result) {
        $count = $result->fetch_assoc()['total'];
    }
    
    $result = $conn->query("SELECT COUNT(*) as total FROM lost_pets WHERE is_approved = 0");
    if ($result) {
        $pending_count = $result->fetch_assoc()['total'];
    }
    
    $result = $conn->query("SELECT COUNT(*) as total FROM lost_pets WHERE is_approved = 1");
    if ($result) {
        $approved_count = $result->fetch_assoc()['total'];
    }
}

echo json_encode([
    'success' => true,
    'table_exists' => $table_exists,
    'total_records' => $count,
    'pending_records' => $pending_count,
    'approved_records' => $approved_count,
    'message' => $table_exists ? "表存在，共有 {$count} 条记录" : "表不存在"
]);
?>
