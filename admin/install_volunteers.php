<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$table_exists = $conn->query("SHOW TABLES LIKE 'volunteers'")->num_rows > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 如果表存在，先删除旧表
    if ($table_exists) {
        $conn->query("DROP TABLE volunteers");
    }
    
    $sql = "CREATE TABLE volunteers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL COMMENT '姓名',
        gender ENUM('male', 'female', 'other') DEFAULT 'other' COMMENT '性别',
        age VARCHAR(50) COMMENT '年龄范围',
        age_range VARCHAR(50) COMMENT '年龄范围（前台表单）',
        phone VARCHAR(20) NOT NULL COMMENT '联系电话',
        email VARCHAR(100) COMMENT '邮箱',
        wechat VARCHAR(50) COMMENT '微信号',
        city VARCHAR(100) COMMENT '所在城市',
        address TEXT COMMENT '详细地址',
        skills TEXT COMMENT '技能特长',
        experience TEXT COMMENT '相关经验',
        availability TEXT COMMENT '可服务时间',
        motivation TEXT COMMENT '申请动机',
        type ENUM('event', 'longterm') DEFAULT 'longterm' COMMENT '志愿者类型：event-活动志愿者，longterm-长期志愿者',
        event_name VARCHAR(200) COMMENT '报名活动名称（仅活动志愿者）',
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT '审核状态',
        notes TEXT COMMENT '审核备注',
        reviewed_by INT COMMENT '审核人ID',
        reviewed_at DATETIME COMMENT '审核时间',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='志愿者申请表'";
    
    if ($conn->query($sql)) {
        $message = '志愿者申请表创建成功！';
        $table_exists = true;
    } else {
        $message = '创建表失败：' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>安装志愿者申请表 - 希望 paws</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .nav-item:hover { background: rgba(255,255,255,0.1); }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #f0a868; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- 侧边栏 -->
        <aside class="sidebar w-64 bg-gradient-to-b from-[#8B5A2B] to-[#6B4423] text-white fixed">
            <div class="p-6 border-b border-white/20">
                <h1 class="text-2xl font-bold"><i class="fas fa-paw mr-2"></i>希望 paws</h1>
                <p class="text-sm text-white/70 mt-1">后台管理系统</p>
            </div>
            <nav class="mt-6">
                <a href="index.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-home w-6"></i> 概览
                </a>
                <a href="pets.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-cat w-6"></i> 宠物管理
                </a>
                <a href="lost_pets.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-search w-6"></i> 走失动物
                </a>
                <a href="volunteers.php" class="nav-item active flex items-center px-6 py-3 transition">
                    <i class="fas fa-hand-holding-heart w-6"></i> 志愿者管理
                </a>
                <a href="users.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-users w-6"></i> 用户管理
                </a>
                <a href="logout.php" class="nav-item flex items-center px-6 py-3 transition mt-10">
                    <i class="fas fa-sign-out-alt w-6"></i> 退出登录
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="flex-1 ml-64 p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">安装志愿者申请表</h2>

            <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mr-4 <?php echo $table_exists ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'; ?>">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            表状态：<?php echo $table_exists ? '已存在' : '未创建'; ?>
                        </h3>
                        <p class="text-gray-500">
                            <?php echo $table_exists ? 'volunteers 表已存在于数据库中' : '需要先创建 volunteers 表'; ?>
                        </p>
                    </div>
                </div>

                <form method="POST" class="space-y-4">
                    <?php if ($table_exists): ?>
                    <p class="text-yellow-600 text-sm mb-4">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        表已存在。如果需要重新创建（会删除旧数据），请点击下方按钮。
                    </p>
                    <?php endif; ?>
                    <button type="submit" class="w-full bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-<?php echo $table_exists ? 'sync' : 'plus'; ?> mr-2"></i>
                        <?php echo $table_exists ? '重新创建数据表' : '创建数据表'; ?>
                    </button>
                </form>
                <?php if ($table_exists): ?>
                <div class="flex gap-4 mt-4">
                    <a href="volunteers.php" class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition text-center">
                        <i class="fas fa-arrow-right mr-2"></i>前往志愿者管理
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
