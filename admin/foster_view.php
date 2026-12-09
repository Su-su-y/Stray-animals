<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: foster.php');
    exit;
}

// 获取详情
$stmt = $conn->prepare("SELECT f.*, a.username as reviewer_name FROM foster_applications f LEFT JOIN admins a ON f.reviewed_by = a.id WHERE f.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$foster = $result->fetch_assoc();

if (!$foster) {
    header('Location: foster.php');
    exit;
}

// 处理审核操作
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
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
        header('Location: foster_view.php?id=' . $id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>寄养家庭详情 - 希望 paws</title>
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
            <div class="mb-6">
                <a href="foster.php" class="text-gray-500 hover:text-primary">
                    <i class="fas fa-arrow-left mr-1"></i>返回列表
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">寄养家庭申请详情</h2>
                            <p class="text-gray-500 mt-1">申请编号：#<?php echo $foster['id']; ?></p>
                        </div>
                        <div>
                            <?php if ($foster['status'] === 'pending'): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>待审核
                            </span>
                            <?php elseif ($foster['status'] === 'approved'): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>已通过
                            </span>
                            <?php else: ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times mr-1"></i>已拒绝
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4">申请人信息</h3>
                            <div class="space-y-3">
                                <div class="flex">
                                    <span class="text-gray-500 w-24">姓名：</span>
                                    <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($foster['name']); ?></span>
                                </div>
                                <div class="flex">
                                    <span class="text-gray-500 w-24">联系电话：</span>
                                    <span class="text-gray-800 font-medium"><?php echo htmlspecialchars($foster['phone']); ?></span>
                                </div>
                                <div class="flex">
                                    <span class="text-gray-500 w-24">居住地址：</span>
                                    <span class="text-gray-800"><?php echo htmlspecialchars($foster['address']); ?></span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4">寄养信息</h3>
                            <div class="space-y-3">
                                <div class="flex">
                                    <span class="text-gray-500 w-24">可寄养类型：</span>
                                    <div class="flex flex-wrap gap-2">
                                        <?php 
                                        $types = explode(',', $foster['animal_types']);
                                        foreach ($types as $type): 
                                            $type_label = ['cat' => '🐱 猫咪', 'dog' => '🐕 狗狗', 'other' => '🐾 其他'][$type] ?? $type;
                                        ?>
                                        <span class="bg-gray-100 text-gray-700 text-sm px-3 py-1 rounded-full"><?php echo $type_label; ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">养宠经验</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($foster['experience'] ?: '未填写')); ?></p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4">申请时间</h3>
                            <p class="text-gray-600"><?php echo date('Y年m月d日 H:i:s', strtotime($foster['created_at'])); ?></p>
                        </div>
                        <?php if ($foster['reviewed_at']): ?>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800 mb-4">审核信息</h3>
                            <div class="space-y-2">
                                <p class="text-gray-600">审核人：<?php echo htmlspecialchars($foster['reviewer_name'] ?? '未知'); ?></p>
                                <p class="text-gray-600">审核时间：<?php echo date('Y年m月d日 H:i:s', strtotime($foster['reviewed_at'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($foster['notes']): ?>
                    <div class="mt-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">审核备注</h3>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($foster['notes'])); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($foster['status'] === 'pending'): ?>
                <div class="p-6 border-t border-gray-100 bg-gray-50">
                    <div class="flex gap-4">
                        <button onclick="showApproveModal()" class="flex-1 bg-green-600 text-white py-3 rounded-lg font-medium hover:bg-green-700 transition">
                            <i class="fas fa-check mr-2"></i>通过申请
                        </button>
                        <button onclick="showRejectModal()" class="flex-1 bg-red-600 text-white py-3 rounded-lg font-medium hover:bg-red-700 transition">
                            <i class="fas fa-times mr-2"></i>拒绝申请
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- 审核弹窗 -->
    <div id="approveModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold mb-4">通过申请</h3>
            <form method="POST">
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
        function showApproveModal() {
            document.getElementById('approveModal').classList.remove('hidden');
        }

        function showRejectModal() {
            document.getElementById('rejectModal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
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
</body>
</html>
