<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../includes/db.php';

// 只获取已审核通过的走失动物信息
$sql = "SELECT * FROM lost_pets WHERE is_approved = 1 ORDER BY created_at DESC LIMIT 50";
$result = $conn->query($sql);

$pets = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // 转换类型
        $type_map = [
            'dog' => '狗狗',
            'cat' => '猫咪',
            'other' => '其他'
        ];
        
        // 审核状态
        $status_map = [
            0 => '待审核',
            1 => '已通过',
            2 => '已拒绝'
        ];
        
        $pets[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'type' => $type_map[$row['type']] ?? '其他',
            'typeValue' => $row['type'],
            'location' => $row['location'],
            'time' => $row['lost_time'] ? date('Y-m-d H:i', strtotime($row['lost_time'])) : date('Y-m-d H:i', strtotime($row['created_at'])),
            'feature' => $row['description'] ?: ($row['breed'] . '，' . $row['color']),
            'image' => $row['img_url'] ? (strpos($row['img_url'], 'http') === 0 ? $row['img_url'] : '/' . $row['img_url']) : 'https://picsum.photos/seed/default/600/400',
            'contact' => $row['contact_phone'],
            'lostInfo' => $row['description'] ?: '暂无详细描述',
            'isApproved' => $row['is_approved'],
            'statusText' => $status_map[$row['is_approved']] ?? '未知'
        ];
    }
}

echo json_encode([
    'success' => true,
    'data' => $pets,
    'count' => count($pets)
]);
?>
