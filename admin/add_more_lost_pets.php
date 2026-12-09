<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

// 检查表是否存在
$table_exists = $conn->query("SHOW TABLES LIKE 'lost_pets'")->num_rows > 0;

if (!$table_exists) {
    $error = '请先安装走失动物表！';
} else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    // 插入10条新的走失动物信息
    $insert_sql = "INSERT INTO lost_pets (name, type, breed, gender, color, description, status, location, lost_time, img_url, contact_name, contact_phone, is_approved) VALUES
    ('大黄', 'dog', '中华田园犬', 'male', '黄色', '中华田园犬，公，3岁，体重约20公斤，全身金黄色毛发，耳朵直立，尾巴卷曲，性格忠诚，会看家，走失时佩戴红色项圈，项圈上有联系电话，喜欢吃骨头和剩饭，对陌生人会叫但不会咬人。', 'lost', '北京市海淀区中关村大街', '2024-03-25 14:30:00', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&h=400&fit=crop', '陈先生', '13812345678', 1),
    ('雪球', 'cat', '布偶猫', 'female', '白色', '布偶猫，母，2岁，体重约5公斤，全身雪白，眼睛是深蓝色，毛发长而柔软，性格温顺，喜欢被人抱，走失时佩戴粉色项圈，项圈上有铃铛，喜欢吃罐头和猫条。', 'lost', '上海市静安区南京西路', '2024-03-24 09:45:00', 'https://images.unsplash.com/photo-1513245543132-31f507417b26?w=600&h=400&fit=crop', '林女士', '13987654321', 1),
    ('黑子', 'dog', '拉布拉多', 'male', '黑色', '黑色拉布拉多，公，4岁，体重约35公斤，全身黑色短毛，眼睛棕色，性格活泼好动，喜欢捡球，会听基本指令，走失时佩戴蓝色项圈，右耳有一个小缺口，非常亲人。', 'lost', '广州市越秀区北京路', '2024-03-23 16:20:00', 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=600&h=400&fit=crop', '黄先生', '13711112222', 1),
    ('橘子', 'cat', '橘猫', 'male', '橘色', '橘猫，公，1岁半，体重约6公斤，全身橘色毛发，肚子和爪子有白色，眼睛是琥珀色，性格贪吃，看到食物就会过来，走失时佩戴绿色项圈，项圈上有名字牌，喜欢蹭人。', 'lost', '深圳市福田区华强北', '2024-03-22 11:10:00', 'https://images.unsplash.com/photo-1574158622682-e40e69881006?w=600&h=400&fit=crop', '吴女士', '13622223333', 1),
    ('豆豆', 'dog', '柴犬', 'female', '黄白色', '柴犬，母，2岁，体重约10公斤，黄白相间，脸部白色，身体黄色，耳朵直立呈三角形，性格独立，有时候会耍小脾气，走失时佩戴棕色皮质项圈，喜欢追小鸟。', 'lost', '杭州市江干区钱江新城', '2024-03-21 18:50:00', 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?w=600&h=400&fit=crop', '郑先生', '13533334444', 1),
    ('咪咪', 'cat', '英短蓝白', 'female', '蓝白双色', '英短蓝白猫，母，3岁，体重约5.5公斤，蓝白双色，脸部有对称白色花纹，眼睛铜色，性格安静，喜欢趴在窗台上晒太阳，走失时佩戴银色项圈，项圈上有联系方式。', 'lost', '南京市秦淮区夫子庙', '2024-03-20 13:25:00', 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=600&h=400&fit=crop', '王女士', '13444445555', 1),
    ('可乐', 'dog', '哈士奇', 'male', '灰白黑', '哈士奇，公，3岁，体重约25公斤，灰白黑三色，眼睛是蓝色，性格活泼好动，喜欢拆家，会狼嚎，走失时佩戴黑色项圈，项圈上有反光条，精力旺盛，需要多遛。', 'lost', '成都市武侯区锦里', '2024-03-19 20:15:00', 'https://images.unsplash.com/photo-1605568427561-40dd23c2acea?w=600&h=400&fit=crop', '李先生', '13355556666', 1),
    ('小白', 'cat', '白猫', 'female', '纯白色', '白猫，母，2岁，体重约4公斤，全身纯白色，眼睛是异色瞳（一只蓝色一只黄色），性格胆小，怕生，走失时佩戴粉色蝴蝶结项圈，喜欢躲在角落里，需要耐心寻找。', 'lost', '武汉市江汉区江汉路', '2024-03-18 10:40:00', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600&h=400&fit=crop', '张女士', '13266667777', 1),
    ('旺财', 'dog', '边牧', 'male', '黑白', '边境牧羊犬，公，2岁半，体重约18公斤，黑白相间，脸部有白色条纹，智商很高，会很多指令，性格聪明活泼，走失时佩戴橙色项圈，喜欢追飞盘，运动量大。', 'lost', '西安市雁塔区大雁塔', '2024-03-17 15:55:00', 'https://images.unsplash.com/photo-1503256207526-0d5d80fa2f47?w=600&h=400&fit=crop', '刘先生', '13177778888', 1),
    ('花花', 'cat', '狸花猫', 'female', '虎斑纹', '狸花猫，母，1岁，体重约4.5公斤，虎斑纹，棕色和黑色相间，眼睛绿色，性格独立，喜欢自己玩，走失时佩戴黄色项圈，项圈上有小铃铛，抓老鼠很厉害。', 'lost', '重庆市渝中区解放碑', '2024-03-16 08:30:00', 'https://images.unsplash.com/photo-1519052537078-e6302a4968d4?w=600&h=400&fit=crop', '赵女士', '13088889999', 1)
    ";
    
    if ($conn->query($insert_sql)) {
        $message = '成功添加10条走失动物信息！';
    } else {
        $error = '添加失败：' . $conn->error;
    }
}

// 获取当前数量
$current_count = 0;
if ($table_exists) {
    $result = $conn->query("SELECT COUNT(*) FROM lost_pets");
    $current_count = $result->fetch_row()[0];
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>添加走失动物数据 - 希望 paws</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-[#8B5A2B]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-paw text-[#8B5A2B] text-2xl"></i>
                </div>
                <h1 class="text-xl font-bold text-gray-800">添加走失动物数据</h1>
                <p class="text-gray-500 mt-2">当前数据库中有 <?php echo $current_count; ?> 条记录</p>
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

            <?php if ($table_exists): ?>
            <form method="POST" action="">
                <button type="submit" name="add" 
                        class="w-full bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition duration-300">
                    <i class="fas fa-plus mr-2"></i>添加10条走失动物信息
                </button>
            </form>
            <?php endif; ?>

            <div class="mt-6 text-center">
                <a href="lost_pets.php" class="text-[#8B5A2B] hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i>返回走失动物管理
                </a>
            </div>
        </div>
    </div>
</body>
</html>
