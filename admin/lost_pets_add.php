<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $type = $_POST['type'] ?? '';
    $breed = trim($_POST['breed'] ?? '');
    $gender = $_POST['gender'] ?? 'unknown';
    $age = trim($_POST['age'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? '';
    $location = trim($_POST['location'] ?? '');
    $lost_time = $_POST['lost_time'] ?? null;
    $img_url = trim($_POST['img_url'] ?? '');
    $contact_name = trim($_POST['contact_name'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $contact_wechat = trim($_POST['contact_wechat'] ?? '');
    $is_approved = isset($_POST['is_approved']) ? 1 : 0;
    
    if (empty($type) || empty($status) || empty($location) || empty($contact_name) || empty($contact_phone)) {
        $error = '请填写必填项';
    } else {
        $stmt = $conn->prepare("INSERT INTO lost_pets (name, type, breed, gender, age, color, description, status, location, lost_time, img_url, contact_name, contact_phone, contact_wechat, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssssssi", $name, $type, $breed, $gender, $age, $color, $description, $status, $location, $lost_time, $img_url, $contact_name, $contact_phone, $contact_wechat, $is_approved);
        
        if ($stmt->execute()) {
            header("Location: lost_pets.php?msg=added");
            exit;
        } else {
            $error = '添加失败：' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加走失动物信息 - 希望 paws</title>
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
                <h2 class="text-3xl font-bold text-gray-800">添加走失动物信息</h2>
            </div>

            <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg p-8">
                <form method="POST" action="" id="lostPetForm" class="space-y-6">
                    <!-- 宠物信息 -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-paw mr-2 text-[#8B5A2B]"></i>宠物信息</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">宠物名字</label>
                                <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="未知可留空">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">类型 <span class="text-red-500">*</span></label>
                                <select name="type" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                                    <option value="">请选择</option>
                                    <option value="cat">猫</option>
                                    <option value="dog">狗</option>
                                    <option value="other">其他</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">品种</label>
                                <input type="text" name="breed" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="如：金毛、橘猫">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">性别</label>
                                <select name="gender" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                                    <option value="unknown">未知</option>
                                    <option value="male">公</option>
                                    <option value="female">母</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">年龄</label>
                                <input type="text" name="age" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="如：2岁、6个月">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">毛色/特征</label>
                                <input type="text" name="color" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="如：金黄色、三花">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">详细描述</label>
                            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="描述宠物的特征、习性、走失时的情况等..."></textarea>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">照片</label>
                            <div class="flex gap-4 items-start">
                                <div class="flex-1">
                                    <input type="text" name="img_url" id="img_url" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B] mb-2" placeholder="输入图片URL或上传本地图片">
                                    <div class="flex gap-2">
                                        <input type="file" id="image_upload" accept="image/*" class="hidden">
                                        <button type="button" onclick="document.getElementById('image_upload').click()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">
                                            <i class="fas fa-upload mr-2"></i>上传本地照片
                                        </button>
                                        <span id="upload_status" class="text-sm text-gray-500 self-center"></span>
                                    </div>
                                </div>
                                <div id="image_preview_container" class="w-32 h-32 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center">
                                    <img id="image_preview" src="" alt="" class="w-full h-full object-cover hidden">
                                    <span id="no_image_text" class="text-gray-400 text-sm">暂无图片</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 走失/发现信息 -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-map-marker-alt mr-2 text-[#8B5A2B]"></i>走失/发现信息</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">状态 <span class="text-red-500">*</span></label>
                                <select name="status" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                                    <option value="">请选择</option>
                                    <option value="lost">走失</option>
                                    <option value="found">发现</option>
                                    <option value="stray">流浪</option>
                                    <option value="rescued">已救助</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">时间</label>
                                <input type="datetime-local" name="lost_time" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">地点 <span class="text-red-500">*</span></label>
                            <input type="text" name="location" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]" placeholder="详细地址，如：北京市朝阳区望京SOHO附近">
                        </div>
                    </div>

                    <!-- 联系人信息 -->
                    <div class="border-b pb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-user mr-2 text-[#8B5A2B]"></i>联系人信息</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">联系人姓名 <span class="text-red-500">*</span></label>
                                <input type="text" name="contact_name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">联系电话 <span class="text-red-500">*</span></label>
                                <input type="tel" name="contact_phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">微信号</label>
                                <input type="text" name="contact_wechat" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-[#8B5A2B]">
                            </div>
                        </div>
                    </div>

                    <!-- 审核设置 -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4"><i class="fas fa-check-circle mr-2 text-[#8B5A2B]"></i>审核设置</h3>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_approved" class="w-5 h-5 text-[#8B5A2B] rounded focus:ring-[#8B5A2B]">
                            <span class="ml-2 text-gray-700">直接通过审核</span>
                        </label>
                    </div>

                    <!-- 提交按钮 -->
                    <div class="flex justify-end gap-4 pt-4">
                        <a href="lost_pets.php" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">取消</a>
                        <button type="submit" class="px-6 py-3 bg-[#8B5A2B] text-white rounded-lg hover:bg-[#6B4423] transition">
                            <i class="fas fa-save mr-2"></i>保存
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
    // 图片上传处理
    document.getElementById('image_upload').addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const statusEl = document.getElementById('upload_status');
        const previewEl = document.getElementById('image_preview');
        const noImageText = document.getElementById('no_image_text');
        const urlInput = document.getElementById('img_url');

        statusEl.textContent = '上传中...';
        statusEl.className = 'text-sm text-blue-500 self-center';

        const formData = new FormData();
        formData.append('image', file);

        try {
            const response = await fetch('upload_image.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                statusEl.textContent = '上传成功！';
                statusEl.className = 'text-sm text-green-500 self-center';
                
                // 更新预览
                previewEl.src = '../' + result.url;
                previewEl.classList.remove('hidden');
                if (noImageText) noImageText.classList.add('hidden');
                
                // 更新URL输入框
                urlInput.value = '../' + result.url;
            } else {
                statusEl.textContent = result.message || '上传失败';
                statusEl.className = 'text-sm text-red-500 self-center';
            }
        } catch (error) {
            console.error('上传错误:', error);
            statusEl.textContent = '上传失败，请重试';
            statusEl.className = 'text-sm text-red-500 self-center';
        }
    });

    // URL输入框变化时更新预览
    document.getElementById('img_url').addEventListener('input', function(e) {
        const url = e.target.value;
        const previewEl = document.getElementById('image_preview');
        const noImageText = document.getElementById('no_image_text');

        if (url) {
            previewEl.src = url;
            previewEl.classList.remove('hidden');
            if (noImageText) noImageText.classList.add('hidden');
        } else {
            previewEl.classList.add('hidden');
            if (noImageText) noImageText.classList.remove('hidden');
        }
    });

    // 确保表单正常提交
    document.getElementById('lostPetForm').addEventListener('submit', function(e) {
        console.log('表单正在提交...');
        // 不阻止默认提交行为
    });
    </script>
</body>
</html>
