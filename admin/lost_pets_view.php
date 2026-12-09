<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: lost_pets.php");
    exit;
}

// 获取数据
$stmt = $conn->prepare("SELECT l.*, a.username as reviewer_name FROM lost_pets l LEFT JOIN admins a ON l.reviewed_by = a.id WHERE l.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pet = $result->fetch_assoc();

if (!$pet) {
    header("Location: lost_pets.php");
    exit;
}

// 状态标签
$status_labels = [
    'lost' => ['label' => '走失', 'class' => 'bg-red-100 text-red-700'],
    'found' => ['label' => '发现', 'class' => 'bg-blue-100 text-blue-700'],
    'stray' => ['label' => '流浪', 'class' => 'bg-yellow-100 text-yellow-700'],
    'rescued' => ['label' => '已救助', 'class' => 'bg-green-100 text-green-700']
];
$status = $status_labels[$pet['status']] ?? ['label' => $pet['status'], 'class' => 'bg-gray-100'];

// 类型标签
$type_labels = ['cat' => '猫', 'dog' => '狗', 'other' => '其他'];
$gender_labels = ['male' => '公', 'female' => '母', 'unknown' => '未知'];
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>查看走失动物信息 - 希望 paws</title>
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
                <a href="lost_pets.php" class="nav-item active flex items-center px-6 py-3 transition">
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
            <div class="flex items-center mb-8">
                <a href="lost_pets.php" class="text-gray-500 hover:text-gray-700 mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h2 class="text-3xl font-bold text-gray-800">查看走失动物信息</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- 左侧：宠物信息 -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- 基本信息卡片 -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <div class="flex items-start gap-6">
                            <?php
                            $imgSrc = $pet['img_url'] ?: '';
                            if ($imgSrc && strpos($imgSrc, 'http') !== 0) {
                                $imgSrc = '/' . $imgSrc;
                            }
                            ?>
                            <img src="<?php echo $imgSrc ?: 'https://via.placeholder.com/200?text=No+Image'; ?>" 
                                 alt="" class="w-48 h-48 object-cover rounded-xl"
                                 onerror="this.src='https://via.placeholder.com/200?text=No+Image'">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($pet['name'] ?: '未知'); ?></h3>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $status['class']; ?>">
                                        <?php echo $status['label']; ?>
                                    </span>
                                    <?php if ($pet['is_resolved']): ?>
                                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-700">
                                        已解决
                                    </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    <?php echo $type_labels[$pet['type']] ?? $pet['type']; ?>
                                    <?php if ($pet['breed']): ?>· <?php echo htmlspecialchars($pet['breed']); ?><?php endif; ?>
                                    <?php if ($pet['gender'] !== 'unknown'): ?>· <?php echo $gender_labels[$pet['gender']]; ?><?php endif; ?>
                                    <?php if ($pet['age']): ?>· <?php echo htmlspecialchars($pet['age']); ?><?php endif; ?>
                                </p>
                                <?php if ($pet['color']): ?>
                                <p class="text-gray-600 mb-2"><i class="fas fa-palette mr-2 text-[#8B5A2B]"></i><?php echo htmlspecialchars($pet['color']); ?></p>
                                <?php endif; ?>
                                <p class="text-gray-600">
                                    <i class="fas fa-map-marker-alt mr-2 text-[#8B5A2B]"></i><?php echo htmlspecialchars($pet['location']); ?>
                                </p>
                                <?php if ($pet['lost_time']): ?>
                                <p class="text-gray-600 mt-2">
                                    <i class="fas fa-clock mr-2 text-[#8B5A2B]"></i><?php echo date('Y年m月d日 H:i', strtotime($pet['lost_time'])); ?>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- 详细描述 -->
                    <?php if ($pet['description']): ?>
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-align-left mr-2 text-[#8B5A2B]"></i>详细描述</h4>
                        <p class="text-gray-600 leading-relaxed"><?php echo nl2br(htmlspecialchars($pet['description'])); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- 审核信息 -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-check-circle mr-2 text-[#8B5A2B]"></i>审核信息</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">审核状态</p>
                                <p class="font-medium">
                                    <?php if ($pet['is_approved'] == 0): ?>
                                        <span class="text-yellow-600">待审核</span>
                                    <?php elseif ($pet['is_approved'] == 1): ?>
                                        <span class="text-green-600">已通过</span>
                                    <?php else: ?>
                                        <span class="text-red-600">已拒绝</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <?php if ($pet['reviewed_by']): ?>
                            <div>
                                <p class="text-sm text-gray-500">审核人</p>
                                <p class="font-medium"><?php echo htmlspecialchars($pet['reviewer_name']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">审核时间</p>
                                <p class="font-medium"><?php echo date('Y-m-d H:i', strtotime($pet['reviewed_at'])); ?></p>
                            </div>
                            <?php endif; ?>
                            <?php if ($pet['admin_notes']): ?>
                            <div class="col-span-2">
                                <p class="text-sm text-gray-500">审核备注</p>
                                <p class="font-medium text-red-600"><?php echo htmlspecialchars($pet['admin_notes']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- 右侧：联系人信息 -->
                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-user mr-2 text-[#8B5A2B]"></i>联系人信息</h4>
                        <div class="space-y-4">
                            <div>
                                <p class="text-sm text-gray-500">姓名</p>
                                <p class="font-medium text-lg"><?php echo htmlspecialchars($pet['contact_name']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">电话</p>
                                <p class="font-medium text-lg text-[#8B5A2B]">
                                    <a href="tel:<?php echo $pet['contact_phone']; ?>"><?php echo htmlspecialchars($pet['contact_phone']); ?></a>
                                </p>
                            </div>
                            <?php if ($pet['contact_wechat']): ?>
                            <div>
                                <p class="text-sm text-gray-500">微信号</p>
                                <p class="font-medium"><?php echo htmlspecialchars($pet['contact_wechat']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 操作按钮 -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">操作</h4>
                        <div class="space-y-3">
                            <a href="lost_pets_edit.php?id=<?php echo $pet['id']; ?>" 
                               class="block w-full text-center bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition">
                                <i class="fas fa-edit mr-2"></i>编辑信息
                            </a>
                            
                            <?php if ($pet['is_approved'] == 0): ?>
                            <form method="POST" action="lost_pets.php">
                                <input type="hidden" name="action" value="approve">
                                <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                <button type="submit" class="block w-full bg-green-500 text-white py-3 rounded-lg hover:bg-green-600 transition">
                                    <i class="fas fa-check mr-2"></i>通过审核
                                </button>
                            </form>
                            <?php endif; ?>
                            
                            <?php if (!$pet['is_resolved'] && $pet['is_approved'] == 1): ?>
                            <form method="POST" action="lost_pets.php">
                                <input type="hidden" name="action" value="resolve">
                                <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                <button type="submit" class="block w-full bg-purple-500 text-white py-3 rounded-lg hover:bg-purple-600 transition">
                                    <i class="fas fa-check-double mr-2"></i>标记为已解决
                                </button>
                            </form>
                            <?php endif; ?>
                            
                            <form method="POST" action="lost_pets.php" onsubmit="return confirm('确定删除？此操作不可恢复！');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                                <button type="submit" class="block w-full bg-red-500 text-white py-3 rounded-lg hover:bg-red-600 transition">
                                    <i class="fas fa-trash mr-2"></i>删除
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- 统计信息 -->
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">统计</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-500">浏览次数</span>
                                <span class="font-medium"><?php echo $pet['views']; ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">发布时间</span>
                                <span class="font-medium"><?php echo date('Y-m-d H:i', strtotime($pet['created_at'])); ?></span>
                            </div>
                            <?php if ($pet['resolved_at']): ?>
                            <div class="flex justify-between">
                                <span class="text-gray-500">解决时间</span>
                                <span class="font-medium"><?php echo date('Y-m-d H:i', strtotime($pet['resolved_at'])); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
