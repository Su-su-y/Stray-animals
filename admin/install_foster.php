<?php
require_once '../includes/db.php';

$message = '';
$table_exists = false;

// 检查表是否存在
$check_result = $conn->query("SHOW TABLES LIKE 'foster_applications'");
if ($check_result && $check_result->num_rows > 0) {
    $table_exists = true;
}

// 处理创建表请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 如果表存在，先删除旧表
    if ($table_exists) {
        $conn->query("DROP TABLE foster_applications");
    }
    
    $sql = "CREATE TABLE foster_applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL COMMENT '姓名',
        phone VARCHAR(20) NOT NULL COMMENT '联系电话',
        address TEXT NOT NULL COMMENT '居住地址',
        animal_types VARCHAR(200) COMMENT '可寄养动物类型',
        experience TEXT COMMENT '养宠经验',
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' COMMENT '审核状态',
        notes TEXT COMMENT '审核备注',
        reviewed_by INT COMMENT '审核人ID',
        reviewed_at DATETIME COMMENT '审核时间',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='寄养家庭申请表'";
    
    if ($conn->query($sql)) {
        $message = '寄养家庭申请表创建成功！';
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
    <title>安装寄养家庭申请表 - 管理后台</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#8B5A2B',
                        secondary: '#D4A574',
                        accent: '#E8D5C4',
                        neutral: '#F5F5DC',
                        dark: '#2C1810'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- 侧边栏 -->
        <aside class="w-64 bg-dark text-white min-h-screen fixed">
            <div class="p-6">
                <h1 class="text-xl font-bold flex items-center gap-2">
                    <i class="fas fa-paw"></i>
                    管理后台
                </h1>
            </div>
            <nav class="mt-6">
                <a href="index.php" class="block px-6 py-3 hover:bg-white/10 transition">
                    <i class="fas fa-home mr-2"></i>首页
                </a>
                <a href="pets.php" class="block px-6 py-3 hover:bg-white/10 transition">
                    <i class="fas fa-dog mr-2"></i>宠物管理
                </a>
                <a href="lost_pets.php" class="block px-6 py-3 hover:bg-white/10 transition">
                    <i class="fas fa-search mr-2"></i>走失动物
                </a>
                <a href="volunteers.php" class="block px-6 py-3 hover:bg-white/10 transition">
                    <i class="fas fa-hand-holding-heart mr-2"></i>志愿者申请
                </a>
                <a href="foster.php" class="block px-6 py-3 bg-primary transition">
                    <i class="fas fa-home mr-2"></i>寄养家庭
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="ml-64 flex-1 p-8">
            <div class="max-w-2xl mx-auto">
                <div class="bg-white rounded-xl shadow-sm p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">安装寄养家庭申请表</h2>
                    
                    <?php if ($message): ?>
                    <div class="mb-6 p-4 rounded-lg <?php echo strpos($message, '成功') !== false ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'; ?>">
                        <i class="fas <?php echo strpos($message, '成功') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> mr-2"></i>
                        <?php echo $message; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="flex items-center gap-4 mb-8 p-4 bg-gray-50 rounded-lg">
                        <div class="w-12 h-12 rounded-full <?php echo $table_exists ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'; ?> flex items-center justify-center">
                            <i class="fas <?php echo $table_exists ? 'fa-check' : 'fa-database'; ?> text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">
                                表状态：<?php echo $table_exists ? '已存在' : '未创建'; ?>
                            </h3>
                            <p class="text-gray-500 text-sm">
                                <?php echo $table_exists ? 'foster_applications 表已存在于数据库中' : '需要先创建 foster_applications 表'; ?>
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
                        <a href="foster.php" class="flex-1 bg-gray-500 text-white py-3 rounded-lg hover:bg-gray-600 transition text-center">
                            <i class="fas fa-arrow-right mr-2"></i>前往寄养家庭管理
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
