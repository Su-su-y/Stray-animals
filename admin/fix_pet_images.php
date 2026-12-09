<?php
session_start();
require_once '../includes/db.php';

// 检查是否登录
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

// 获取所有宠物
$result = $conn->query("SELECT id, name, img_url FROM pets ORDER BY id");
$pets = $result->fetch_all(MYSQLI_ASSOC);

// 获取所有图片文件
$imageDir = '../uploads/pets/';
$images = glob($imageDir . '*');

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['fix_all'])) {
        // 自动修复：按顺序分配图片
        $i = 0;
        foreach ($pets as $pet) {
            if (isset($images[$i])) {
                $imgPath = str_replace('../', '', $images[$i]);
                $stmt = $conn->prepare("UPDATE pets SET img_url = ? WHERE id = ?");
                $stmt->bind_param("si", $imgPath, $pet['id']);
                $stmt->execute();
                $i++;
            }
        }
        $message = '已自动修复 ' . $i . ' 个宠物的图片';
        // 刷新数据
        $result = $conn->query("SELECT id, name, img_url FROM pets ORDER BY id");
        $pets = $result->fetch_all(MYSQLI_ASSOC);
    } elseif (isset($_POST['manual_fix'])) {
        // 手动修复
        foreach ($_POST['pet_images'] as $petId => $imgUrl) {
            $stmt = $conn->prepare("UPDATE pets SET img_url = ? WHERE id = ?");
            $stmt->bind_param("si", $imgUrl, $petId);
            $stmt->execute();
        }
        $message = '手动修复完成';
        // 刷新数据
        $result = $conn->query("SELECT id, name, img_url FROM pets ORDER BY id");
        $pets = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>修复宠物图片 - 希望 paws</title>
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
        <aside class="sidebar w-64 bg-gradient-to-b from-[#8B5A2B] to-[#6B4423] text-white fixed inset-y-0 left-0">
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
                <a href="logout.php" class="nav-item flex items-center px-6 py-3 transition mt-10">
                    <i class="fas fa-sign-out-alt w-6"></i> 退出登录
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="ml-64 flex-1 p-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800">修复宠物图片</h2>
                <p class="text-gray-500 mt-1">重新关联丢失的图片</p>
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

            <!-- 统计信息 -->
            <div class="grid grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-gray-500 text-sm">宠物总数</p>
                    <p class="text-3xl font-bold text-gray-800"><?php echo count($pets); ?></p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-gray-500 text-sm">可用图片</p>
                    <p class="text-3xl font-bold text-blue-600"><?php echo count($images); ?></p>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-gray-500 text-sm">缺失图片</p>
                    <p class="text-3xl font-bold text-red-600">
                        <?php 
                        $missing = 0;
                        foreach ($pets as $pet) {
                            if (empty($pet['img_url']) || !file_exists('../' . $pet['img_url'])) {
                                $missing++;
                            }
                        }
                        echo $missing;
                        ?>
                    </p>
                </div>
            </div>

            <!-- 自动修复按钮 -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">自动修复</h3>
                <p class="text-gray-500 mb-4">按顺序将图片分配给宠物（第一张图给第一个宠物，以此类推）</p>
                <form method="POST">
                    <button type="submit" name="fix_all" class="bg-[#8B5A2B] text-white px-6 py-3 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-magic mr-2"></i>一键修复
                    </button>
                </form>
            </div>

            <!-- 手动修复 -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">手动修复</h3>
                <form method="POST">
                    <div class="space-y-4">
                        <?php foreach ($pets as $pet): ?>
                        <div class="flex items-center gap-4 p-4 border rounded-lg">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                                <?php if (!empty($pet['img_url']) && file_exists('../' . $pet['img_url'])): ?>
                                    <img src="../<?php echo $pet['img_url']; ?>" class="w-full h-full object-cover rounded-lg">
                                <?php else: ?>
                                    <i class="fas fa-image text-gray-400 text-2xl"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium"><?php echo htmlspecialchars($pet['name']); ?> (ID: <?php echo $pet['id']; ?>)</p>
                                <p class="text-sm text-gray-500">
                                    当前图片: <?php echo $pet['img_url'] ?: '无'; ?>
                                </p>
                            </div>
                            <select name="pet_images[<?php echo $pet['id']; ?>]" class="border rounded-lg px-3 py-2">
                                <option value="">-- 选择图片 --</option>
                                <?php foreach ($images as $img): 
                                    $imgName = basename($img);
                                    $imgPath = str_replace('../', '', $img);
                                ?>
                                <option value="<?php echo $imgPath; ?>" <?php echo $pet['img_url'] === $imgPath ? 'selected' : ''; ?>>
                                    <?php echo $imgName; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-6">
                        <button type="submit" name="manual_fix" class="bg-[#8B5A2B] text-white px-6 py-3 rounded-lg hover:bg-[#6B4423] transition">
                            <i class="fas fa-save mr-2"></i>保存修改
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
