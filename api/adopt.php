<?php
// 领养申请 API
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? 'submit';

if ($action === 'submit') {
    // 提交领养申请
    $rawData = file_get_contents('php://input');
    $data = json_decode($rawData, true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => '无法解析请求数据']);
        exit;
    }
    
    $pet_id = intval($data['pet_id'] ?? 0);
    $applicant_name = trim($data['applicant_name'] ?? '');
    $applicant_phone = trim($data['applicant_phone'] ?? '');
    $applicant_address = trim($data['applicant_address'] ?? '');
    $adoption_reason = trim($data['adoption_reason'] ?? '');
    $housing_type = trim($data['housing_type'] ?? '');
    $family_status = trim($data['family_status'] ?? '');

    // 验证必填字段
    if (!$pet_id || empty($applicant_name) || empty($applicant_phone) || empty($applicant_address) || empty($adoption_reason)) {
        echo json_encode(['success' => false, 'message' => '请填写所有必填项（姓名、电话、地址、领养原因）']);
        exit;
    }
    
    // 检查宠物是否可领养
    $stmt = $conn->prepare("SELECT status FROM pets WHERE id = ?");
    $stmt->bind_param("i", $pet_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
    
    if (!$pet) {
        echo json_encode(['success' => false, 'message' => '宠物不存在']);
        exit;
    }
    
    if ($pet['status'] !== 'available') {
        echo json_encode(['success' => false, 'message' => '该宠物已被领养或审核中']);
        exit;
    }
    
    // 插入申请记录
    $stmt = $conn->prepare("INSERT INTO adoption_applications
        (pet_id, applicant_name, applicant_phone, applicant_address, housing_type, current_pets, adoption_reason)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    // 转换住房类型为数据库枚举值
    $housing_db = '';
    if ($housing_type === '自有住房') $housing_db = 'house';
    elseif ($housing_type === '租房') $housing_db = 'apartment';
    elseif ($housing_type === '公寓') $housing_db = 'apartment';
    elseif ($housing_type === '别墅') $housing_db = 'house';

    $stmt->bind_param("issssss",
        $pet_id, $applicant_name, $applicant_phone, $applicant_address, $housing_db, $family_status, $adoption_reason
    );
    
    if ($stmt->execute()) {
        // 更新宠物状态为审核中
        $stmt2 = $conn->prepare("UPDATE pets SET status = 'pending' WHERE id = ?");
        $stmt2->bind_param("i", $pet_id);
        $stmt2->execute();
        
        echo json_encode(['success' => true, 'message' => '申请提交成功，请等待审核']);
    } else {
        echo json_encode(['success' => false, 'message' => '提交失败：' . $stmt->error]);
    }
}
?>
