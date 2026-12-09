<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once '../includes/db.php';
    
    // 获取POST数据
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => '数据格式错误', 'raw_input' => file_get_contents('php://input')]);
        exit;
    }
    
    // 提取数据
    $name = trim($data['name'] ?? '');
    $phone = trim($data['phone'] ?? '');
    $city = trim($data['city'] ?? '未知');
    $age_range = trim($data['age_range'] ?? '');
    $experience = trim($data['experience'] ?? '');
    $message = trim($data['message'] ?? '');
    $type = $data['type'] ?? 'longterm';
    $event_name = trim($data['event_name'] ?? '');
    
    // 验证必填字段
    if (empty($name) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => '请填写姓名和电话']);
        exit;
    }
    
    // 验证手机号格式
    if (!preg_match('/^1[3-9]\d{9}$/', $phone)) {
        echo json_encode(['success' => false, 'message' => '请输入正确的手机号码']);
        exit;
    }
    
    // 检查表是否存在
    $table_check = $conn->query("SHOW TABLES LIKE 'volunteers'");
    if ($table_check->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => '数据表不存在']);
        exit;
    }
    
    // 检查表结构
    $columns_result = $conn->query("DESCRIBE volunteers");
    $columns = [];
    while ($row = $columns_result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
    
    if (!in_array('type', $columns)) {
        echo json_encode(['success' => false, 'message' => '表结构不正确，缺少type字段', 'columns' => $columns]);
        exit;
    }
    
    // 插入数据库
    $stmt = $conn->prepare("INSERT INTO volunteers (name, phone, city, age_range, experience, motivation, type, event_name, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt === false) {
        echo json_encode(['success' => false, 'message' => 'prepare失败: ' . $conn->error]);
        exit;
    }
    
    $stmt->bind_param("ssssssss", $name, $phone, $city, $age_range, $experience, $message, $type, $event_name);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => '申请提交成功',
            'id' => $stmt->insert_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => '执行失败: ' . $stmt->error]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '异常: ' . $e->getMessage()]);
}
?>
