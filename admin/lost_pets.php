<?php
session_start();
require_once '../includes/db.php';

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 检查表是否存在
$table_exists = $conn->query("SHOW TABLES LIKE 'lost_pets'")->num_rows > 0;
if (!$table_exists) {
    header("Location: install_lost_pets.php");
    exit;
}

// 获取筛选参数
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$approval_filter = isset($_GET['approval']) ? $_GET['approval'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// 构建查询条件
$where = [];
if ($status_filter) {
    $where[] = "status = '$status_filter'";
}
if ($approval_filter !== '') {
    $where[] = "is_approved = $approval_filter";
}
if ($search) {
    $where[] = "(name LIKE '%$search%' OR location LIKE '%$search%' OR contact_name LIKE '%$search%')";
}

$where_clause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// 获取统计数据
$stats = [
    'total' => $conn->query("SELECT COUNT(*) FROM lost_pets $where_clause")->fetch_row()[0],
    'pending' => $conn->query("SELECT COUNT(*) FROM lost_pets WHERE is_approved = 0")->fetch_row()[0],
    'approved' => $conn->query("SELECT COUNT(*) FROM lost_pets WHERE is_approved = 1")->fetch_row()[0],
    'rejected' => $conn->query("SELECT COUNT(*) FROM lost_pets WHERE is_approved = 2")->fetch_row()[0]
];

// 分页
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// 获取数据
$sql = "SELECT * FROM lost_pets $where_clause ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);
$lost_pets = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// 总页数
$total_pages = ceil($stats['total'] / $per_page);

// 处理操作
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    
    if ($action === 'approve' && $id) {
        $stmt = $conn->prepare("UPDATE lost_pets SET is_approved = 1, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->bind_param("ii", $_SESSION['admin_id'], $id);
        $stmt->execute();
        header("Location: lost_pets.php?msg=approved");
        exit;
    }
    
    if ($action === 'reject' && $id) {
        $notes = $_POST['notes'] ?? '';
        $stmt = $conn->prepare("UPDATE lost_pets SET is_approved = 2, admin_notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->bind_param("sii", $notes, $_SESSION['admin_id'], $id);
        $stmt->execute();
        header("Location: lost_pets.php?msg=rejected");
        exit;
    }
    
    if ($action === 'delete' && $id) {
        $stmt = $conn->prepare("DELETE FROM lost_pets WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: lost_pets.php?msg=deleted");
        exit;
    }
    
    if ($action === 'resolve' && $id) {
        $stmt = $conn->prepare("UPDATE lost_pets SET is_resolved = 1, resolved_at = NOW() WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: lost_pets.php?msg=resolved");
        exit;
    }
}

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>走失动物管理 - 希望 paws</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .nav-item:hover { background: rgba(255,255,255,0.1); }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #f0a868; }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-resolved { background: #e0e7ff; color: #3730a3; }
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
                <a href="lost_pets.php" class="nav-item active flex items-center px-6 py-3 transition">
                    <i class="fas fa-search w-6"></i> 走失动物
                    <?php if ($stats['pending'] > 0): ?>
                    <span class="ml-auto bg-red-500 text-xs px-2 py-1 rounded-full"><?php echo $stats['pending']; ?></span>
                    <?php endif; ?>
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
                <a href="applications.php" class="nav-item flex items-center px-6 py-3 transition">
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
                <h2 class="text-3xl font-bold text-gray-800">走失动物管理</h2>
                <a href="lost_pets_add.php" class="bg-[#8B5A2B] text-white px-6 py-3 rounded-lg hover:bg-[#6B4423] transition">
                    <i class="fas fa-plus mr-2"></i>添加信息
                </a>
            </div>

            <!-- 提示消息 -->
            <?php if ($msg): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $msg === 'deleted' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?>">
                <i class="fas fa-<?php echo $msg === 'deleted' ? 'exclamation' : 'check'; ?>-circle mr-2"></i>
                <?php 
                $msg_text = [
                    'approved' => '审核通过！',
                    'rejected' => '已拒绝！',
                    'deleted' => '已删除！',
                    'resolved' => '已标记为已解决！'
                ];
                echo $msg_text[$msg] ?? '操作成功！';
                ?>
            </div>
            <?php endif; ?>

            <!-- 统计卡片 -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-gray-500">
                    <p class="text-gray-500 text-sm">全部信息</p>
                    <p class="text-3xl font-bold text-gray-700"><?php echo $stats['total']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                    <p class="text-gray-500 text-sm">待审核</p>
                    <p class="text-3xl font-bold text-yellow-600"><?php echo $stats['pending']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                    <p class="text-gray-500 text-sm">已通过</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo $stats['approved']; ?></p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                    <p class="text-gray-500 text-sm">已拒绝</p>
                    <p class="text-3xl font-bold text-red-600"><?php echo $stats['rejected']; ?></p>
                </div>
            </div>

            <!-- 筛选和搜索 -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <form method="GET" class="flex flex-wrap gap-4">
                    <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                        <option value="">全部状态</option>
                        <option value="lost" <?php echo $status_filter === 'lost' ? 'selected' : ''; ?>>走失</option>
                        <option value="found" <?php echo $status_filter === 'found' ? 'selected' : ''; ?>>发现</option>
                        <option value="stray" <?php echo $status_filter === 'stray' ? 'selected' : ''; ?>>流浪</option>
                        <option value="rescued" <?php echo $status_filter === 'rescued' ? 'selected' : ''; ?>>已救助</option>
                    </select>
                    <select name="approval" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                        <option value="">全部审核状态</option>
                        <option value="0" <?php echo $approval_filter === '0' ? 'selected' : ''; ?>>待审核</option>
                        <option value="1" <?php echo $approval_filter === '1' ? 'selected' : ''; ?>>已通过</option>
                        <option value="2" <?php echo $approval_filter === '2' ? 'selected' : ''; ?>>已拒绝</option>
                    </select>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="搜索宠物名、地点、联系人..." 
                           class="border border-gray-300 rounded-lg px-4 py-2 flex-1 min-w-[200px] focus:outline-none focus:border-[#8B5A2B]">
                    <button type="submit" class="bg-[#8B5A2B] text-white px-6 py-2 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-search mr-2"></i>搜索
                    </button>
                    <a href="lost_pets.php" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                        重置
                    </a>
                </form>
            </div>

            <!-- 导出按钮 -->
            <div class="mb-4 flex justify-end">
                <button onclick="exportToExcel('lostPetsTable', '走失动物列表.xlsx')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>导出Excel
                </button>
            </div>

            <!-- 数据表格 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="w-full" id="lostPetsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">宠物信息</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">状态</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">地点/时间</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">联系人</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">审核状态</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">操作</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($lost_pets as $pet): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <?php
                                    $imgSrc = $pet['img_url'] ?: '';
                                    if ($imgSrc && strpos($imgSrc, 'http') !== 0) {
                                        $imgSrc = '/' . $imgSrc;
                                    }
                                    ?>
                                    <img src="<?php echo $imgSrc ?: 'https://via.placeholder.com/60?text=No+Image'; ?>" 
                                         alt="" class="w-14 h-14 rounded-lg object-cover mr-4" 
                                         onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                                    <div>
                                        <p class="font-medium text-gray-800"><?php echo htmlspecialchars($pet['name'] ?: '未知'); ?></p>
                                        <p class="text-sm text-gray-500">
                                            <?php 
                                            $type_text = ['cat' => '猫', 'dog' => '狗', 'other' => '其他'];
                                            echo $type_text[$pet['type']] ?? $pet['type']; 
                                            ?>
                                            <?php if ($pet['breed']): ?>
                                            · <?php echo htmlspecialchars($pet['breed']); ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <?php 
                                $status_labels = [
                                    'lost' => ['label' => '走失', 'class' => 'bg-red-100 text-red-700'],
                                    'found' => ['label' => '发现', 'class' => 'bg-blue-100 text-blue-700'],
                                    'stray' => ['label' => '流浪', 'class' => 'bg-yellow-100 text-yellow-700'],
                                    'rescued' => ['label' => '已救助', 'class' => 'bg-green-100 text-green-700']
                                ];
                                $status = $status_labels[$pet['status']] ?? ['label' => $pet['status'], 'class' => 'bg-gray-100'];
                                ?>
                                <span class="status-badge <?php echo $status['class']; ?>">
                                    <?php echo $status['label']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-800"><?php echo htmlspecialchars($pet['location']); ?></p>
                                <p class="text-sm text-gray-500">
                                    <?php echo $pet['lost_time'] ? date('Y-m-d H:i', strtotime($pet['lost_time'])) : '-'; ?>
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-800"><?php echo htmlspecialchars($pet['contact_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo htmlspecialchars($pet['contact_phone']); ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($pet['is_approved'] == 0): ?>
                                    <span class="status-badge status-pending">待审核</span>
                                <?php elseif ($pet['is_approved'] == 1): ?>
                                    <span class="status-badge status-approved">已通过</span>
                                <?php else: ?>
                                    <span class="status-badge status-rejected">已拒绝</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="lost_pets_view.php?id=<?php echo $pet['id']; ?>" 
                                       class="text-blue-600 hover:text-blue-800" title="查看">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="lost_pets_edit.php?id=<?php echo $pet['id']; ?>" 
                                       class="text-green-600 hover:text-green-800" title="编辑">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($pet['is_approved'] == 0): ?>
                                    <form method="POST" class="inline" onsubmit="return confirm('确定通过审核？');">
                                        <input type="hidden" name="action" value="approve">
                                        <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                        <button type="submit" class="text-green-600 hover:text-green-800" title="通过">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <button onclick="showRejectModal(<?php echo $pet['id']; ?>)" 
                                            class="text-red-600 hover:text-red-800" title="拒绝">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <?php endif; ?>
                                    <?php if (!$pet['is_resolved'] && $pet['is_approved'] == 1): ?>
                                    <form method="POST" class="inline" onsubmit="return confirm('确定标记为已解决？');">
                                        <input type="hidden" name="action" value="resolve">
                                        <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                        <button type="submit" class="text-purple-600 hover:text-purple-800" title="标记已解决">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <form method="POST" class="inline" onsubmit="return confirm('确定删除？此操作不可恢复！');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="删除">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if (empty($lost_pets)): ?>
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-4"></i>
                    <p>暂无数据</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- 分页 -->
            <?php if ($total_pages > 1): ?>
            <div class="flex justify-center mt-6 gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page-1; ?>&status=<?php echo $status_filter; ?>&approval=<?php echo $approval_filter; ?>&search=<?php echo urlencode($search); ?>" 
                   class="px-4 py-2 bg-white rounded-lg text-gray-600 hover:bg-gray-100">上一页</a>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&approval=<?php echo $approval_filter; ?>&search=<?php echo urlencode($search); ?>" 
                   class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-[#8B5A2B] text-white' : 'bg-white text-gray-600 hover:bg-gray-100'; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page+1; ?>&status=<?php echo $status_filter; ?>&approval=<?php echo $approval_filter; ?>&search=<?php echo urlencode($search); ?>" 
                   class="px-4 py-2 bg-white rounded-lg text-gray-600 hover:bg-gray-100">下一页</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- 拒绝弹窗 -->
    <div id="rejectModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="text-xl font-bold mb-4">拒绝原因</h3>
            <form method="POST">
                <input type="hidden" name="action" value="reject">
                <input type="hidden" name="id" id="rejectId">
                <textarea name="notes" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2 mb-4" 
                          placeholder="请输入拒绝原因..."></textarea>
                <div class="flex justify-end gap-4">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">取消</button>
                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">确认拒绝</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showRejectModal(id) {
            document.getElementById('rejectId').value = id;
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('rejectModal').classList.add('flex');
        }
        
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
            document.getElementById('rejectModal').classList.remove('flex');
        }
    </script>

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

            // 移除操作列
            const headerRow = clonedTable.querySelector('thead tr');
            const bodyRows = clonedTable.querySelectorAll('tbody tr');

            // 找到操作列的索引
            let actionColIndex = -1;
            const headers = headerRow.querySelectorAll('th');
            headers.forEach((th, index) => {
                const text = th.textContent.trim();
                if (text === '操作') actionColIndex = index;
            });

            // 删除表头中的操作列
            if (actionColIndex >= 0) {
                headerRow.children[actionColIndex].remove();
            }

            // 删除数据行中的操作列
            bodyRows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let actIdx = -1;
                cells.forEach((cell, index) => {
                    const headerText = table.querySelectorAll('thead th')[index]?.textContent.trim();
                    if (headerText === '操作') actIdx = index;
                });
                if (actIdx >= 0 && cells[actIdx]) {
                    cells[actIdx].remove();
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
