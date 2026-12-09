<?php
session_start();
require_once '../includes/db.php';

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 获取统计数据（带错误处理）
function getCount($conn, $sql) {
    $result = $conn->query($sql);
    if ($result === false) {
        return 0;
    }
    return $result->fetch_row()[0] ?? 0;
}

$stats = [
    'pets' => getCount($conn, "SELECT COUNT(*) FROM pets"),
    'users' => getCount($conn, "SELECT COUNT(*) FROM users"),
    'applications' => getCount($conn, "SELECT COUNT(*) FROM adoption_applications WHERE status = 'pending'"),
    'adopted' => getCount($conn, "SELECT COUNT(*) FROM pets WHERE status = 'adopted'"),
    'lost_pets' => getCount($conn, "SELECT COUNT(*) FROM lost_pets"),
    'lost_pets_pending' => getCount($conn, "SELECT COUNT(*) FROM lost_pets WHERE is_approved = 0"),
    'volunteers' => getCount($conn, "SELECT COUNT(*) FROM volunteers WHERE status = 'pending'"),
    'volunteers_pending' => getCount($conn, "SELECT COUNT(*) FROM volunteers WHERE status = 'pending'"),
    'foster' => getCount($conn, "SELECT COUNT(*) FROM foster_applications"),
    'foster_pending' => getCount($conn, "SELECT COUNT(*) FROM foster_applications WHERE status = 'pending'")
];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台管理 - 希望 paws</title>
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
                <a href="index.php" class="nav-item active flex items-center px-6 py-3 transition">
                    <i class="fas fa-home w-6"></i> 概览
                </a>
                <a href="pets.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-cat w-6"></i> 宠物管理
                </a>
                <a href="lost_pets.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-search w-6"></i> 走失动物
                    <?php if ($stats['lost_pets_pending'] > 0): ?>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?php echo $stats['lost_pets_pending']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="volunteers.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-hand-holding-heart w-6"></i> 志愿者管理
                    <?php if ($stats['volunteers_pending'] > 0): ?>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?php echo $stats['volunteers_pending']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="foster.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-home w-6"></i> 寄养家庭
                    <?php if ($stats['foster_pending'] > 0): ?>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?php echo $stats['foster_pending']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="users.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-users w-6"></i> 用户管理
                </a>
                <a href="applications.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-file-alt w-6"></i> 领养申请
                    <?php if ($stats['applications'] > 0): ?>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?php echo $stats['applications']; ?></span>
                    <?php endif; ?>
                </a>
                <a href="logout.php" class="nav-item flex items-center px-6 py-3 transition mt-10">
                    <i class="fas fa-sign-out-alt w-6"></i> 退出登录
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="flex-1 ml-64 p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">管理概览</h2>
                <div class="text-gray-600">
                    欢迎，<?php echo $_SESSION['admin_username']; ?> | 
                    <span id="currentTime"></span>
                </div>
            </div>

            <!-- 统计卡片 -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <a href="pets.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-[#8B5A2B] hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">宠物总数</p>
                            <p class="text-3xl font-bold text-[#8B5A2B]"><?php echo $stats['pets']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-[#8B5A2B]/10 rounded-full flex items-center justify-center">
                            <i class="fas fa-paw text-[#8B5A2B] text-xl"></i>
                        </div>
                    </div>
                </a>

                <a href="users.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">注册用户</p>
                            <p class="text-3xl font-bold text-blue-500"><?php echo $stats['users']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-blue-500 text-xl"></i>
                        </div>
                    </div>
                </a>

                <a href="applications.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">待处理申请</p>
                            <p class="text-3xl font-bold text-orange-500"><?php echo $stats['applications']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-orange-500 text-xl"></i>
                        </div>
                    </div>
                </a>

                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">已领养</p>
                            <p class="text-3xl font-bold text-green-500"><?php echo $stats['adopted']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-heart text-green-500 text-xl"></i>
                        </div>
                    </div>
                </div>

                <a href="lost_pets.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">走失动物</p>
                            <p class="text-3xl font-bold text-purple-500"><?php echo $stats['lost_pets']; ?></p>
                            <?php if ($stats['lost_pets_pending'] > 0): ?>
                            <p class="text-sm text-red-500"><?php echo $stats['lost_pets_pending']; ?> 条待审核</p>
                            <?php endif; ?>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-search text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </a>

                <a href="volunteers.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500 hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">志愿者申请</p>
                            <p class="text-3xl font-bold text-pink-500"><?php echo $stats['volunteers']; ?></p>
                            <?php if ($stats['volunteers_pending'] > 0): ?>
                            <p class="text-sm text-red-500"><?php echo $stats['volunteers_pending']; ?> 条待审核</p>
                            <?php endif; ?>
                        </div>
                        <div class="w-12 h-12 bg-pink-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-hand-holding-heart text-pink-500 text-xl"></i>
                        </div>
                    </div>
                </a>

                <a href="foster.php" class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition cursor-pointer block">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-500 text-sm">寄养家庭申请</p>
                            <p class="text-3xl font-bold text-orange-500"><?php echo $stats['foster']; ?></p>
                            <?php if ($stats['foster_pending'] > 0): ?>
                            <p class="text-sm text-red-500"><?php echo $stats['foster_pending']; ?> 条待审核</p>
                            <?php endif; ?>
                        </div>
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-home text-orange-500 text-xl"></i>
                        </div>
                    </div>
                </a>
            </div>

            <!-- 快捷操作 -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">快捷操作</h3>
                <div class="flex gap-4 flex-wrap">
                    <a href="pets.php?action=add" class="bg-[#8B5A2B] text-white px-6 py-3 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-plus mr-2"></i>添加宠物
                    </a>
                    <a href="applications.php" class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 transition">
                        <i class="fas fa-clipboard-list mr-2"></i>查看申请
                    </a>
                    <a href="lost_pets.php" class="bg-purple-500 text-white px-6 py-3 rounded-lg hover:bg-purple-600 transition">
                        <i class="fas fa-search mr-2"></i>走失动物
                        <?php if ($stats['lost_pets_pending'] > 0): ?>
                        <span class="ml-2 bg-white text-purple-500 px-2 py-1 rounded-full text-sm"><?php echo $stats['lost_pets_pending']; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </main>
    </div>

    <script>
        // 显示当前时间
        function updateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toLocaleString('zh-CN');
        }
        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
