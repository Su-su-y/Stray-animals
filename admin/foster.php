<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// 检查表是否存在
$table_check = $conn->query("SHOW TABLES LIKE 'foster_applications'");
if ($table_check->num_rows === 0) {
    header('Location: install_foster.php');
    exit;
}

// 处理审核操作
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];
    $notes = trim($_POST['notes'] ?? '');
    
    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE foster_applications SET status = 'approved', notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->bind_param("sii", $notes, $_SESSION['admin_id'], $id);
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE foster_applications SET status = 'rejected', notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
        $stmt->bind_param("sii", $notes, $_SESSION['admin_id'], $id);
    }
    
    if (isset($stmt) && $stmt->execute()) {
        $message = '操作成功';
    } else {
        $error = '操作失败';
    }
}

// 获取筛选条件
$status_filter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

// 构建查询
$where = "WHERE 1=1";
if ($status_filter) {
    $where .= " AND status = '$status_filter'";
}
if ($search) {
    $where .= " AND (name LIKE '%$search%' OR phone LIKE '%$search%' OR address LIKE '%$search%')";
}

// 获取统计
$stats_sql = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
FROM foster_applications WHERE 1=1";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// 分页
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 10;
$offset = ($page - 1) * $per_page;

// 获取列表
$sql = "SELECT * FROM foster_applications $where ORDER BY created_at DESC LIMIT $offset, $per_page";
$result = $conn->query($sql);

// 获取总数
$total_result = $conn->query("SELECT COUNT(*) as total FROM foster_applications $where");
$total = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total / $per_page);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>寄养家庭管理 - 希望 paws</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; }
        .nav-item:hover { background: rgba(255,255,255,0.1); }
        .nav-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid #f0a868; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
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
                <a href="foster.php" class="nav-item active flex items-center px-6 py-3 transition">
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
        <main class="ml-64 flex-1 p-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">寄养家庭管理</h2>
                <p class="text-gray-500 mt-1">管理寄养家庭申请信息</p>
            </div>

            <!-- 统计卡片 -->
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">全部申请</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $stats['total'] ?? 0; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                            <i class="fas fa-home text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">待审核</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-1"><?php echo $stats['pending'] ?? 0; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center text-yellow-600">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">已通过</p>
                            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $stats['approved'] ?? 0; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center text-green-600">
                            <i class="fas fa-check text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">已拒绝</p>
                            <p class="text-3xl font-bold text-red-600 mt-1"><?php echo $stats['rejected'] ?? 0; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center text-red-600">
                            <i class="fas fa-times text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 筛选栏 -->
            <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
                <form method="GET" class="flex flex-wrap gap-4">
                    <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-primary">
                        <option value="">全部状态</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>待审核</option>
                        <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>已通过</option>
                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>已拒绝</option>
                    </select>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="搜索姓名、电话、地址..." class="border border-gray-300 rounded-lg px-4 py-2 flex-1 focus:outline-none focus:border-primary">
                    <button type="submit" class="bg-[#8B5A2B] text-white px-6 py-2 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-search mr-2"></i>搜索
                    </button>
                    <a href="foster.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">重置</a>
                </form>
            </div>

            <!-- 导出按钮 -->
            <div class="mb-4 flex justify-end">
                <button onclick="exportToExcel('fosterTable', '寄养家庭列表.xlsx')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>导出Excel
                </button>
            </div>

            <!-- 数据表格 -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full" id="fosterTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">申请人信息</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">联系方式</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">可寄养类型</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">申请时间</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">状态</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500">操作</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-[#8B5A2B] text-white flex items-center justify-center mr-3">
                                            <?php echo mb_substr($row['name'], 0, 1); ?>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-800"><?php echo htmlspecialchars($row['name']); ?></div>
                                            <div class="text-sm text-gray-500 truncate max-w-[200px]"><?php echo htmlspecialchars($row['address']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td class="px-6 py-4">
                                    <?php 
                                    $types = explode(',', $row['animal_types']);
                                    foreach ($types as $type): 
                                        $type_label = ['cat' => '🐱 猫咪', 'dog' => '🐕 狗狗', 'other' => '🐾 其他'][$type] ?? $type;
                                    ?>
                                    <span class="inline-block bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded mr-1"><?php echo $type_label; ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo date('Y-m-d H:i', strtotime($row['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <?php if ($row['status'] === 'pending'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>待审核
                                    </span>
                                    <?php elseif ($row['status'] === 'approved'): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check mr-1"></i>已通过
                                    </span>
                                    <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times mr-1"></i>已拒绝
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <button onclick="viewDetail(<?php echo $row['id']; ?>)" class="text-blue-600 hover:text-blue-800" title="查看详情">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($row['status'] === 'pending'): ?>
                                        <button onclick="showApproveModal(<?php echo $row['id']; ?>)" class="text-green-600 hover:text-green-800" title="通过">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button onclick="showRejectModal(<?php echo $row['id']; ?>)" class="text-red-600 hover:text-red-800" title="拒绝">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-4"></i>
                                    <p>暂无寄养家庭申请数据</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- 分页 -->
            <?php if ($total_pages > 1): ?>
            <div class="flex justify-center mt-6 gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>" class="px-4 py-2 bg-white rounded-lg hover:bg-gray-50">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>" class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-[#8B5A2B] text-white' : 'bg-white hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo urlencode($search); ?>" class="px-4 py-2 bg-white rounded-lg hover:bg-gray-50">
                    <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- 审核弹窗 -->
    <div id="approveModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold mb-4">通过申请</h3>
            <form method="POST">
                <input type="hidden" name="id" id="approveId">
                <input type="hidden" name="action" value="approve">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">审核备注（可选）</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-primary" placeholder="请输入审核备注..."></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeModal('approveModal')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 transition">取消</button>
                    <button type="submit" class="flex-1 bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition">确认通过</button>
                </div>
            </form>
        </div>
    </div>

    <div id="rejectModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold mb-4">拒绝申请</h3>
            <form method="POST">
                <input type="hidden" name="id" id="rejectId">
                <input type="hidden" name="action" value="reject">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">拒绝原因</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-primary" placeholder="请输入拒绝原因..." required></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="closeModal('rejectModal')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400 transition">取消</button>
                    <button type="submit" class="flex-1 bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 transition">确认拒绝</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showApproveModal(id) {
            document.getElementById('approveId').value = id;
            document.getElementById('approveModal').classList.remove('hidden');
        }

        function showRejectModal(id) {
            document.getElementById('rejectId').value = id;
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function viewDetail(id) {
            window.location.href = 'foster_view.php?id=' + id;
        }

        // 点击弹窗外部关闭
        document.querySelectorAll('.fixed').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        });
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
