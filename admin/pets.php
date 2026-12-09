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
$error = '';

// 处理添加/编辑/删除
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add' || $action === 'edit') {
        $id = $_POST['id'] ?? null;
        $name = trim($_POST['name']);
        $type = $_POST['type'];
        $breed = trim($_POST['breed']);
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $size = $_POST['size'];
        $health = $_POST['health'];
        $personality = $_POST['personality'];
        $skill = trim($_POST['skill']);
        $description = trim($_POST['description']);
        $img_url = trim($_POST['img_url']);
        $status = $_POST['status'];
        
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO pets (name, type, breed, age, gender, size, health, personality, skill, description, img_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssss", $name, $type, $breed, $age, $gender, $size, $health, $personality, $skill, $description, $img_url, $status);
            if ($stmt->execute()) {
                $message = '宠物添加成功';
                $action = 'list';
            } else {
                $error = '添加失败：' . $stmt->error;
            }
        } else {
            $stmt = $conn->prepare("UPDATE pets SET name=?, type=?, breed=?, age=?, gender=?, size=?, health=?, personality=?, skill=?, description=?, img_url=?, status=? WHERE id=?");
            $stmt->bind_param("ssssssssssssi", $name, $type, $breed, $age, $gender, $size, $health, $personality, $skill, $description, $img_url, $status, $id);
            if ($stmt->execute()) {
                $message = '宠物信息更新成功';
                $action = 'list';
            } else {
                $error = '更新失败：' . $stmt->error;
            }
        }
    }
}

// 处理删除
if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM pets WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = '宠物删除成功';
        $action = 'list';
    } else {
        $error = '删除失败';
    }
}

// 获取宠物列表和统计
$pets = [];
$pet_stats = ['total' => 0, 'available' => 0, 'adopted' => 0, 'pending' => 0];
if ($action === 'list') {
    $result = $conn->query("SELECT * FROM pets ORDER BY id DESC");
    $pets = $result->fetch_all(MYSQLI_ASSOC);

    // 获取统计数据
    $stats_result = $conn->query("SELECT status, COUNT(*) as count FROM pets GROUP BY status");
    while ($row = $stats_result->fetch_assoc()) {
        $pet_stats['total'] += $row['count'];
        if ($row['status'] === 'available') {
            $pet_stats['available'] = $row['count'];
        } elseif ($row['status'] === 'adopted') {
            $pet_stats['adopted'] = $row['count'];
        } elseif ($row['status'] === 'pending') {
            $pet_stats['pending'] = $row['count'];
        }
    }
}

// 获取单个宠物信息（编辑时）
$pet = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM pets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $pet = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>宠物管理 - 希望 paws</title>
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
                <a href="pets.php" class="nav-item active flex items-center px-6 py-3 transition">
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
                <h2 class="text-3xl font-bold text-gray-800">
                    <?php echo $action === 'add' ? '添加宠物' : ($action === 'edit' ? '编辑宠物' : '宠物管理'); ?>
                </h2>
                <?php if ($action === 'list'): ?>
                <a href="pets.php?action=add" class="bg-[#8B5A2B] text-white px-6 py-2 rounded-lg hover:bg-[#6B4423] transition">
                    <i class="fas fa-plus mr-2"></i>添加宠物
                </a>
                <?php else: ?>
                <a href="pets.php" class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition">
                    <i class="fas fa-arrow-left mr-2"></i>返回列表
                </a>
                <?php endif; ?>
            </div>

            <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <?php if ($action === 'list'): ?>
            <!-- 统计卡片 -->
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">全部宠物</p>
                            <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $pet_stats['total']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-paw text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">可领养</p>
                            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $pet_stats['available']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">已领养</p>
                            <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo $pet_stats['adopted']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-heart text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">审核中</p>
                            <p class="text-3xl font-bold text-yellow-600 mt-1"><?php echo $pet_stats['pending']; ?></p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 宠物列表 -->
            <div class="mb-4 flex justify-end">
                <button onclick="exportToExcel('petsTable', '宠物列表.xlsx')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center">
                    <i class="fas fa-file-excel mr-2"></i>导出Excel
                </button>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="w-full" id="petsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">图片</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">名字</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">类型</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">品种</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">状态</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">操作</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($pets as $p): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4"><?php echo $p['id']; ?></td>
                            <td class="px-6 py-4">
                                <?php if (!empty($p['img_url'])): 
                                    $imgPath = '../' . $p['img_url'];
                                    // 检查文件是否存在
                                    $fullPath = __DIR__ . '/../' . $p['img_url'];
                                    if (file_exists($fullPath)):
                                ?>
                                    <img src="<?php echo $imgPath; ?>" alt="<?php echo $p['name']; ?>" class="w-16 h-16 object-cover rounded" onerror="this.src='https://via.placeholder.com/64?text=No+Image'">
                                <?php else: ?>
                                    <div class="w-16 h-16 bg-red-100 rounded flex items-center justify-center" title="文件不存在: <?php echo $p['img_url']; ?>">
                                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                                    </div>
                                <?php endif; else: ?>
                                    <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 font-medium"><?php echo htmlspecialchars($p['name']); ?></td>
                            <td class="px-6 py-4"><?php echo $p['type'] === 'cat' ? '猫' : '狗'; ?></td>
                            <td class="px-6 py-4"><?php echo htmlspecialchars($p['breed']); ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs <?php echo $p['status'] === 'available' ? 'bg-green-100 text-green-800' : ($p['status'] === 'adopted' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                    <?php echo $p['status'] === 'available' ? '可领养' : ($p['status'] === 'adopted' ? '已领养' : '审核中'); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="pets.php?action=edit&id=<?php echo $p['id']; ?>" class="text-blue-600 hover:text-blue-800 mr-3">
                                    <i class="fas fa-edit"></i> 编辑
                                </a>
                                <a href="pets.php?action=delete&id=<?php echo $p['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('确定要删除吗？')">
                                    <i class="fas fa-trash"></i> 删除
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php else: ?>
            <!-- 添加/编辑表单 -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <form method="POST" action="">
                    <?php if ($pet): ?>
                    <input type="hidden" name="id" value="<?php echo $pet['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">名字 *</label>
                            <input type="text" name="name" value="<?php echo $pet['name'] ?? ''; ?>" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">类型 *</label>
                            <select name="type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="cat" <?php echo ($pet['type'] ?? '') === 'cat' ? 'selected' : ''; ?>>猫</option>
                                <option value="dog" <?php echo ($pet['type'] ?? '') === 'dog' ? 'selected' : ''; ?>>狗</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">品种 *</label>
                            <input type="text" name="breed" value="<?php echo $pet['breed'] ?? ''; ?>" required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">年龄 *</label>
                            <select name="age" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="baby" <?php echo ($pet['age'] ?? '') === 'baby' ? 'selected' : ''; ?>>幼年</option>
                                <option value="young" <?php echo ($pet['age'] ?? '') === 'young' ? 'selected' : ''; ?>>青年</option>
                                <option value="adult" <?php echo ($pet['age'] ?? '') === 'adult' ? 'selected' : ''; ?>>成年</option>
                                <option value="senior" <?php echo ($pet['age'] ?? '') === 'senior' ? 'selected' : ''; ?>>老年</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">性别 *</label>
                            <select name="gender" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="male" <?php echo ($pet['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>公</option>
                                <option value="female" <?php echo ($pet['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>母</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">体型 *</label>
                            <select name="size" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="small" <?php echo ($pet['size'] ?? '') === 'small' ? 'selected' : ''; ?>>小型</option>
                                <option value="medium" <?php echo ($pet['size'] ?? '') === 'medium' ? 'selected' : ''; ?>>中型</option>
                                <option value="large" <?php echo ($pet['size'] ?? '') === 'large' ? 'selected' : ''; ?>>大型</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">健康状态 *</label>
                            <select name="health" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="healthy" <?php echo ($pet['health'] ?? '') === 'healthy' ? 'selected' : ''; ?>>健康</option>
                                <option value="treating" <?php echo ($pet['health'] ?? '') === 'treating' ? 'selected' : ''; ?>>治疗中</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">性格 *</label>
                            <select name="personality" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="gentle" <?php echo ($pet['personality'] ?? '') === 'gentle' ? 'selected' : ''; ?>>温顺粘人</option>
                                <option value="lively" <?php echo ($pet['personality'] ?? '') === 'lively' ? 'selected' : ''; ?>>活泼好动</option>
                                <option value="independent" <?php echo ($pet['personality'] ?? '') === 'independent' ? 'selected' : ''; ?>>安静独立</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">技能</label>
                            <input type="text" name="skill" value="<?php echo $pet['skill'] ?? ''; ?>"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">状态 *</label>
                            <select name="status" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]">
                                <option value="available" <?php echo ($pet['status'] ?? '') === 'available' ? 'selected' : ''; ?>>可领养</option>
                                <option value="pending" <?php echo ($pet['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>审核中</option>
                                <option value="adopted" <?php echo ($pet['status'] ?? '') === 'adopted' ? 'selected' : ''; ?>>已领养</option>
                            </select>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-bold mb-2">宠物图片</label>
                            <div class="flex gap-4 items-start">
                                <div class="flex-1">
                                    <input type="text" name="img_url" id="img_url" value="<?php echo $pet['img_url'] ?? ''; ?>"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]"
                                           placeholder="图片URL或上传图片">
                                </div>
                                <div>
                                    <input type="file" id="imageUpload" accept="image/*" class="hidden" onchange="uploadImage(this)">
                                    <button type="button" onclick="document.getElementById('imageUpload').click()"
                                            class="px-4 py-2 bg-[#8B5A2B] text-white rounded-lg hover:bg-[#6B4423] transition-custom">
                                        <i class="fas fa-upload"></i> 上传图片
                                    </button>
                                </div>
                            </div>
                            <div id="uploadStatus" class="mt-2 text-sm"></div>
                            <?php if (!empty($pet['img_url'])): ?>
                            <div class="mt-2">
                                <img src="../<?php echo $pet['img_url']; ?>" alt="当前图片" class="h-32 w-32 object-cover rounded-lg">
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 font-bold mb-2">详细介绍</label>
                            <textarea name="description" rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-[#8B5A2B]"><?php echo $pet['description'] ?? ''; ?></textarea>
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <button type="submit" class="bg-[#8B5A2B] text-white px-8 py-2 rounded-lg hover:bg-[#6B4423] transition">
                            <i class="fas fa-save mr-2"></i>保存
                        </button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        // 上传图片
        async function uploadImage(input) {
            const file = input.files[0];
            if (!file) return;

            const statusDiv = document.getElementById('uploadStatus');
            statusDiv.innerHTML = '<span class="text-blue-600"><i class="fas fa-spinner fa-spin"></i> 正在上传...</span>';

            const formData = new FormData();
            formData.append('image', file);

            try {
                const response = await fetch('upload.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    document.getElementById('img_url').value = result.url;
                    statusDiv.innerHTML = '<span class="text-green-600"><i class="fas fa-check"></i> 上传成功！请记得点击下方的"保存"按钮保存修改</span>';

                    // 显示预览图
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'mt-2';
                    previewDiv.innerHTML = `<img src="../${result.url}" alt="预览" class="h-32 w-32 object-cover rounded-lg">`;

                    // 移除旧的预览图
                    const oldPreview = statusDiv.parentElement.querySelector('div.mt-2');
                    if (oldPreview) oldPreview.remove();

                    statusDiv.parentElement.appendChild(previewDiv);
                } else {
                    statusDiv.innerHTML = `<span class="text-red-600"><i class="fas fa-times"></i> ${result.message}</span>`;
                }
            } catch (error) {
                console.error('上传错误:', error);
                statusDiv.innerHTML = '<span class="text-red-600"><i class="fas fa-times"></i> 上传失败，请重试</span>';
            }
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

            // 移除图片列和操作列
            const headerRow = clonedTable.querySelector('thead tr');
            const bodyRows = clonedTable.querySelectorAll('tbody tr');

            // 找到图片列和操作列的索引
            let imageColIndex = -1;
            let actionColIndex = -1;
            const headers = headerRow.querySelectorAll('th');
            headers.forEach((th, index) => {
                const text = th.textContent.trim();
                if (text === '图片') imageColIndex = index;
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
                    if (headerText === '图片') imgIdx = index;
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
