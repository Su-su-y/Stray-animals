<?php
// 用户注册登录 API
require_once '../includes/db.php';

header('Content-Type: application/json; charset=utf-8');

// 检查数据库连接
if (!isset($conn) || $conn->connect_error) {
    echo json_encode(['success' => false, 'message' => '数据库连接失败: ' . ($conn->connect_error ?? '未知错误')]);
    exit;
}

// 启用错误报告（调试用）
error_reporting(E_ALL);
ini_set('display_errors', 0);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        // 用户注册
        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        if (!$data) {
            echo json_encode(['success' => false, 'message' => '无法解析请求数据，原始数据：' . substr($rawData, 0, 200)]);
            exit;
        }

        // 使用 username 作为登录名（兼容 nickname 字段）
        $username = trim($data['username'] ?? $data['nickname'] ?? '');
        $password = $data['password'] ?? '';
        $phone = trim($data['phone'] ?? '');

        // 验证必填字段
        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'message' => '用户名和密码不能为空，收到数据：nickname=' . $username . ', password长度=' . strlen($password)]);
            exit;
        }

        // 检查用户名是否已存在
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => '数据库错误（检查用户名）：' . $conn->error]);
            exit;
        }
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
        $stmt = $conn->prepare("INSERT INTO users (username, password, phone, nickname) VALUES (?, ?, ?, ?)");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => '数据库错误（插入用户）：' . $conn->error]);
            exit;
        }
        $stmt->bind_param("ssss", $username, $hashedPassword, $phone, $username);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => '注册成功']);
        } else {
            echo json_encode(['success' => false, 'message' => '注册失败：' . $stmt->error]);
        }
        break;

    case 'login':
        // 用户登录
        $rawData = file_get_contents('php://input');
        $data = json_decode($rawData, true);

        if (!$data) {
            echo json_encode(['success' => false, 'message' => '无法解析请求数据']);
            exit;
        }

        // 使用 username 作为登录名
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($username) || empty($password)) {
            echo json_encode(['success' => false, 'message' => '用户名和密码不能为空']);
            exit;
        }

        // 查询用户（同时支持 username 和 nickname 字段）
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR nickname = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => '数据库错误：' . $conn->error]);
            exit;
        }
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            echo json_encode(['success' => false, 'message' => '用户名或密码错误（用户不存在）']);
            exit;
        }

        // 调试：检查密码字段
        $passwordLength = strlen($user['password']);
        $isHashed = password_verify('test', $user['password']);
        
        // 验证密码
        if (!password_verify($password, $user['password'])) {
            // 调试信息：检查密码是否明文存储（旧数据兼容）
            if ($password === $user['password']) {
                // 明文密码匹配，需要更新为加密密码
                $newHashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateStmt->bind_param("si", $newHashedPassword, $user['id']);
                $updateStmt->execute();
                
                // 返回用户信息（不包含密码）
                unset($user['password']);
                echo json_encode(['success' => true, 'message' => '登录成功（密码已更新加密）', 'data' => $user]);
                exit;
            }
            
            echo json_encode(['success' => false, 'message' => '用户名或密码错误（调试：密码不匹配，数据库密码长度=' . $passwordLength . ', 输入密码长度=' . strlen($password) . '）']);
            exit;
        }

        // 返回用户信息（不包含密码）
        unset($user['password']);
        echo json_encode(['success' => true, 'message' => '登录成功', 'data' => $user]);
        break;

    case 'profile':
        // 获取用户信息（需要登录）
        session_start();
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => '未登录']);
            exit;
        }

        $userId = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT id, username, nickname, phone, avatar, bio, created_at FROM users WHERE id = ?");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => '数据库错误：' . $conn->error]);
            exit;
        }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            echo json_encode(['success' => true, 'data' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => '用户不存在']);
        }
        break;

    case 'logout':
        // 退出登录
        session_start();
        session_destroy();
        echo json_encode(['success' => true, 'message' => '退出成功']);
        break;

    default:
        echo json_encode(['success' => false, 'message' => '未知操作']);
}
?>
