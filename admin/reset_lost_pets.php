<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['drop_table'])) {
        // 删除旧表
        if ($conn->query("DROP TABLE IF EXISTS lost_pets")) {
            $message = '旧表已删除，请前往安装页面重新创建。';
        } else {
            $error = '删除表失败：' . $conn->error;
        }
    }
    
    if (isset($_POST['truncate_table'])) {
        // 清空表数据
        if ($conn->query("TRUNCATE TABLE lost_pets")) {
            $message = '表数据已清空。';
        } else {
            $error = '清空表失败：' . $conn->error;
        }
    }
}

// 检查表是否存在
$table_exists = $conn->query("SHOW TABLES LIKE 'lost_pets'")->num_rows > 0;
$current_count = 0;
if ($table_exists) {
    $current_count = $conn->query("SELECT COUNT(*) FROM lost_pets")->fetch_row()[0];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>重置走失动物数据 - 希望 paws</title>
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
            <h2 class="text-3xl font-bold text-gray-800 mb-8">重置走失动物数据</h2>

            <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mr-4 <?php echo $table_exists ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-400'; ?>">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            表状态：<?php echo $table_exists ? '已存在 (' . $current_count . '条数据)' : '不存在'; ?>
                        </h3>
                        <p class="text-gray-500">
                            <?php echo $table_exists ? 'lost_pets 表已存在于数据库中' : '需要先创建 lost_pets 表'; ?>
                        </p>
                    </div>
                </div>

                <?php if ($table_exists): ?>
                <div class="space-y-4">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="font-bold text-yellow-800 mb-2"><i class="fas fa-exclamation-triangle mr-2"></i>警告</h4>
                        <p class="text-yellow-700">删除表将永久删除所有数据，此操作不可恢复！</p>
                    </div>
                    
                    <form method="POST" class="space-y-4" onsubmit="return confirm('确定要删除表吗？所有数据将永久丢失！');">
                        <input type="hidden" name="drop_table" value="1">
                        <button type="submit" class="w-full bg-red-500 text-white py-3 rounded-lg hover:bg-red-600 transition">
                            <i class="fas fa-trash mr-2"></i>删除表并重新创建
                        </button>
                    </form>
                    
                    <form method="POST" class="space-y-4" onsubmit="return confirm('确定要清空所有数据吗？');">
                        <input type="hidden" name="truncate_table" value="1">
                        <button type="submit" class="w-full bg-orange-500 text-white py-3 rounded-lg hover:bg-orange-600 transition">
                            <i class="fas fa-eraser mr-2"></i>仅清空数据
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="flex gap-4">
                    <a href="install_lost_pets.php" class="flex-1 bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition text-center">
                        <i class="fas fa-plus mr-2"></i>创建数据表
                    </a>
                </div>
                <?php endif; ?>
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="lost_pets.php" class="text-[#8B5A2B] hover:text-[#6B4423]">
                        <i class="fas fa-arrow-left mr-2"></i>返回走失动物管理
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
