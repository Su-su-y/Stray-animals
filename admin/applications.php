<?php
session_start();
require_once '../includes/db.php';

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$action = $_GET['action'] ?? 'list';
$message = '';

// 处理审核
if ($action === 'approve' || $action === 'reject') {
    $id = intval($_GET['id'] ?? 0);
    $status = $action === 'approve' ? 'approved' : 'rejected';
    
    // 获取申请信息
    $stmt = $conn->prepare("SELECT pet_id FROM adoption_applications WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $application = $result->fetch_assoc();
    
    if ($application) {
        // 更新申请状态
        $stmt = $conn->prepare("UPDATE adoption_applications SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            // 如果通过审核，更新宠物状态为已领养
            if ($action === 'approve') {
                $stmt = $conn->prepare("UPDATE pets SET status = 'adopted' WHERE id = ?");
                $stmt->bind_param("i", $application['pet_id']);
                $stmt->execute();
            }
            $message = $action === 'approve' ? '申请已通过' : '申请已拒绝';
        }
    }
    $action = 'list';
}

// 获取申请列表
$applications = [];
if ($action === 'list') {
    $sql = "SELECT a.*, p.name as pet_name, p.type as pet_type, p.img_url as pet_img 
            FROM adoption_applications a 
            LEFT JOIN pets p ON a.pet_id = p.id 
            ORDER BY a.created_at DESC";
    $result = $conn->query($sql);
    $applications = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>领养申请管理 - 希望 paws</title>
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
                <a href="volunteers.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-hand-holding-heart w-6"></i> 志愿者管理
                </a>
                <a href="foster.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-home w-6"></i> 寄养家庭
                </a>
                <a href="users.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-users w-6"></i> 用户管理
                </a>
                <a href="applications.php" class="nav-item active flex items-center px-6 py-3 transition">
                    <i class="fas fa-file-alt w-6"></i> 领养申请
                </a>
                <a href="logout.php" class="nav-item flex items-center px-6 py-3 transition mt-10">
                    <i class="fas fa-sign-out-alt w-6"></i> 退出登录
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="flex-1 ml-64 p-8">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800">领养申请管理</h2>
            </div>

            <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
            <?php endif; ?>

            <!-- 导出按钮 -->
            <div class="mb-4 flex justify-end">
                <button onclick="exportToExcel('applicationsTable', '领养申请列表.xlsx')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>导出Excel
                </button>
            </div>

            <!-- 申请列表 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="w-full" id="applicationsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">宠物</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">申请人</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">电话</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">申请时间</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">操作</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($applications as $app): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><?php echo $app['id']; ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <?php
                                    // 处理图片路径
                                    $pet_img = $app['pet_img'] ?? '';
                                    if (empty($pet_img)) {
                                        $pet_img = '../images/default-pet.png';
                                    } elseif (!preg_match('/^https?:\/\//', $pet_img) && !preg_match('/^\.\.\//', $pet_img)) {
                                        // 如果不是完整URL也不是相对路径，添加前缀
                                        $pet_img = '../' . $pet_img;
                                    }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($pet_img); ?>" alt="<?php echo htmlspecialchars($app['pet_name'] ?? '宠物'); ?>" class="w-10 h-10 rounded object-cover mr-2" onerror="this.src='https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=100&h=100&fit=crop'">
                                    <span><?php echo htmlspecialchars($app['pet_name'] ?? '未知宠物'); ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($app['applicant_name']); ?></td>
                            <td class="px-4 py-3"><?php echo htmlspecialchars($app['applicant_phone']); ?></td>
                            <td class="px-4 py-3 text-sm"><?php echo date('Y-m-d H:i', strtotime($app['created_at'])); ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs <?php 
                                    echo $app['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                         ($app['status'] === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'); 
                                ?>">
                                    <?php echo $app['status'] === 'pending' ? '待审核' : ($app['status'] === 'approved' ? '已通过' : '已拒绝'); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ($app['status'] === 'pending'): ?>
                                <a href="applications.php?action=approve&id=<?php echo $app['id']; ?>" class="text-green-600 hover:text-green-800 mr-2" onclick="return confirm('确定通过此申请？')">
                                    <i class="fas fa-check"></i> 通过
                                </a>
                                <a href="applications.php?action=reject&id=<?php echo $app['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('确定拒绝此申请？')">
                                    <i class="fas fa-times"></i> 拒绝
                                </a>
                                <?php else: ?>
                                <span class="text-gray-400">已处理</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Excel导出功能 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script>
        function exportToExcel(tableId, filename) {
            const table = document.getElementById(tableId);
            if (!table) {
                alert('找不到表格数据');
                return;
            }

            // 克隆表格以处理
            const clonedTable = table.cloneNode(true);

            // 移除图片列和操作列
            const headerRow = clonedTable.querySelector('thead tr');
            const bodyRows = clonedTable.querySelectorAll('tbody tr');

            // 找到图片列和操作列的索引
            let imageColIndex = -1;
            let actionColIndex = -1;
            const headers = headerRow.querySelectorAll('th');
            headers.forEach((th, index) => {
                const text = th.textContent.trim();
                if (text === '宠物') imageColIndex = index;
                if (text === '操作') actionColIndex = index;
            });

            // 删除表头中的图片列和操作列
            if (imageColIndex >= 0) {
                headerRow.children[imageColIndex].remove();
                // 如果操作列在图片列之后，索引需要调整
                if (actionColIndex > imageColIndex) actionColIndex--;
            }
            if (actionColIndex >= 0) {
                headerRow.children[actionColIndex].remove();
            }

            // 删除数据行中的图片列和操作列
            bodyRows.forEach(row => {
                let imgIdx = imageColIndex;
                let actIdx = actionColIndex;

                // 重新计算索引（因为DOM已经改变）
                const cells = row.querySelectorAll('td');
                cells.forEach((cell, index) => {
                    const headerText = table.querySelectorAll('thead th')[index]?.textContent.trim();
                    if (headerText === '宠物') imgIdx = index;
                    if (headerText === '操作') actIdx = index;
                });

                if (imgIdx >= 0 && cells[imgIdx]) cells[imgIdx].remove();
                if (actIdx >= 0) {
                    const newCells = row.querySelectorAll('td');
                    // 如果图片列被删除了，操作列的索引需要调整
                    const adjustedActIdx = imgIdx >= 0 && actIdx > imgIdx ? actIdx - 1 : actIdx;
                    if (newCells[adjustedActIdx]) newCells[adjustedActIdx].remove();
                }
            });

            // 创建Workbook
            const wb = XLSX.utils.table_to_book(clonedTable, {sheet: "Sheet1"});

            // 下载文件
            XLSX.writeFile(wb, filename);
        }
    </script>
</body>
</html>
