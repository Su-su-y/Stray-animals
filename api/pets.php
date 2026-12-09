<?php
// 宠物信息 API
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        // 获取宠物列表
        $type = $_GET['type'] ?? null;
        $status = $_GET['status'] ?? 'available';
        
        $sql = "SELECT * FROM pets WHERE 1=1";
        $params = [];
        $types = "";
        
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
            $types .= "s";
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
            $types .= "s";
        }
        
        $sql .= " ORDER BY id DESC";
        
        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $pets = $result->fetch_all(MYSQLI_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $pets]);
        break;
        
    case 'detail':
        // 获取单个宠物详情
        $id = intval($_GET['id'] ?? 0);
        
        $stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pet = $result->fetch_assoc();
        
        if ($pet) {
            echo json_encode(['success' => true, 'data' => $pet]);
        } else {
            echo json_encode(['success' => false, 'message' => '宠物不存在']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => '未知操作']);
}
?>
