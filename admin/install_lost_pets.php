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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    // 创建走失/流浪动物信息表
    $sql = "CREATE TABLE IF NOT EXISTS lost_pets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) COMMENT '宠物名字（未知可留空）',
        type ENUM('cat', 'dog', 'other') NOT NULL COMMENT '类型：猫/狗/其他',
        breed VARCHAR(50) COMMENT '品种',
        gender ENUM('male', 'female', 'unknown') DEFAULT 'unknown' COMMENT '性别',
        age VARCHAR(50) COMMENT '年龄描述',
        color VARCHAR(100) COMMENT '毛色/特征',
        description TEXT COMMENT '详细描述（特征、习性等）',
        
        -- 走失/发现信息
        status ENUM('lost', 'found', 'stray', 'rescued') NOT NULL COMMENT '状态：走失/发现/流浪/已救助',
        location VARCHAR(255) NOT NULL COMMENT '走失/发现地点',
        lost_time DATETIME COMMENT '走失/发现时间',
        
        -- 图片
        img_url VARCHAR(255) COMMENT '宠物照片URL',
        
        -- 联系人信息
        contact_name VARCHAR(50) NOT NULL COMMENT '联系人姓名',
        contact_phone VARCHAR(20) NOT NULL COMMENT '联系人电话',
        contact_wechat VARCHAR(50) COMMENT '微信号',
        
        -- 审核状态
        is_approved TINYINT(1) DEFAULT 0 COMMENT '是否审核通过：0-待审核，1-已通过，2-已拒绝',
        admin_notes TEXT COMMENT '管理员审核备注',
        reviewed_by INT COMMENT '审核管理员ID',
        reviewed_at TIMESTAMP NULL COMMENT '审核时间',
        
        -- 其他
        views INT DEFAULT 0 COMMENT '浏览次数',
        is_resolved TINYINT(1) DEFAULT 0 COMMENT '是否已解决（找到主人/被领养）',
        resolved_at TIMESTAMP NULL COMMENT '解决时间',
        
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        INDEX idx_status (status),
        INDEX idx_is_approved (is_approved),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='走失/流浪动物信息表'";
    
    if ($conn->query($sql)) {
        // 插入前台lost页面的9条完整信息
        $insert_sql = "INSERT INTO lost_pets (name, type, breed, gender, color, description, status, location, lost_time, img_url, contact_name, contact_phone, is_approved) VALUES
        ('旺财', 'dog', '金毛', 'male', '金黄色', '金毛犬，公，2岁，体重约30公斤，脖子上有红色项圈，项圈上挂着刻有“旺财”名字的狗牌，右前腿有一块浅棕色斑点，性格温顺，不会咬人，会听“坐下”“握手”指令。', 'lost', '北京市朝阳区望京SOHO附近', '2024-03-20 18:30:00', 'https://picsum.photos/seed/dog1/600/400', '张先生', '13800138000', 1),
        ('咪咪', 'cat', '橘猫', 'female', '橘色', '橘猫，母，1岁，体重约4公斤，毛发柔软蓬松，左耳有一个小缺口（天生），眼睛是琥珀色，肚子上有一块白色毛发，平时喜欢蹭人，会发出轻微的呼噜声，不害怕陌生人，喜欢吃冻干和猫条。', 'lost', '上海市浦东新区张江高科技园区', '2024-03-19 09:15:00', 'https://picsum.photos/seed/cat1/600/400', '李女士', '13900139000', 1),
        ('小白', 'other', '垂耳兔', 'unknown', '白色', '白色垂耳兔，6个月大，体重约1.5公斤，耳朵下垂，眼睛是红色，毛发雪白，没有杂色，鼻子是粉色，平时喜欢吃提摩西草和胡萝卜，性格胆小，听到大声会蜷缩起来，不会咬人。', 'lost', '广州市天河区天河城附近', '2024-03-18 14:20:00', 'https://picsum.photos/seed/rabbit1/600/400', '王先生', '13700137000', 1),
        ('豆豆', 'dog', '泰迪', 'female', '棕色', '泰迪犬，母，3岁，体重约8公斤，棕色卷毛，毛发修剪过，头顶有一撮白色毛发，戴蓝色背带式牵引绳（走失时佩戴），性格活泼，喜欢扑人，会听“过来”指令，身上有淡淡的香水味。', 'lost', '深圳市南山区科技园附近', '2024-03-17 20:10:00', 'https://picsum.photos/seed/dog2/600/400', '刘女士', '13600136000', 1),
        ('花花', 'cat', '三花', 'female', '三色', '三花猫，公，2岁，体重约5公斤，身上有黑、白、橘三种颜色，尾巴有黑色环纹，眼睛是绿色，左前爪有一块白色毛发，佩戴银色项圈，项圈上有联系电话（部分磨损），性格有点怕生，不主动靠近陌生人。', 'lost', '杭州市西湖区湖滨路', '2024-03-16 11:25:00', 'https://picsum.photos/seed/cat2/600/400', '周先生', '13500135000', 1),
        ('咕咕', 'other', '虎皮鹦鹉', 'unknown', '黄绿色', '虎皮鹦鹉，黄绿相间羽毛，左脚有银色脚环（刻有编号0821），嘴巴是红色，眼睛是黑色，会模仿简单的声音（比如“你好”），飞行速度不快，喜欢停在树枝、广告牌上，不怕人。', 'lost', '成都市锦江区春熙路', '2024-03-15 16:40:00', 'https://picsum.photos/seed/bird1/600/400', '钱女士', '13400134000', 1),
        ('团团', 'dog', '柯基', 'male', '黄白双色', '柯基犬，公，1岁，体重约12公斤，短腿黄白双色，背部是黄色，肚子和四肢是白色，耳朵直立，尾巴短小，性格调皮，喜欢追着小球跑，佩戴黑色项圈，项圈上有反光条，晚上会发光。', 'lost', '南京市鼓楼区新街口', '2024-03-14 08:50:00', 'https://picsum.photos/seed/dog3/600/400', '赵先生', '13300133000', 1),
        ('煤球', 'cat', '英短', 'female', '蓝色', '英短蓝猫，母，2岁，体重约6公斤，毛发是纯蓝色，短毛，眼睛是黄绿色，脸部圆润，佩戴黑色项圈，项圈上挂着一个小铃铛，性格温顺，喜欢趴在人身上，不会反抗陌生人抚摸。', 'lost', '武汉市武昌区楚河汉街', '2024-03-13 19:30:00', 'https://picsum.photos/seed/cat3/600/400', '孙女士', '13200132000', 1),
        ('跳跳', 'other', '侏儒兔', 'unknown', '灰色', '灰色侏儒兔，4个月大，体重约1公斤，耳朵短小，毛发是浅灰色，眼睛是黑色，鼻子是黑色，平时喜欢蹦蹦跳跳，性格活泼，不害怕陌生人，喜欢吃青菜和苹果片，不会咬人。', 'lost', '西安市碑林区钟楼', '2024-03-12 15:15:00', 'https://picsum.photos/seed/rabbit2/600/400', '郑先生', '13100131000', 1)
        ";
        
        if ($conn->query($insert_sql)) {
            $message = '表创建成功！示例数据已插入。';
            $table_exists = true;
        } else {
            $message = '表创建成功，但插入示例数据失败：' . $conn->error;
        }
    } else {
        $error = '创建表失败：' . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>安装走失动物表 - 希望 paws</title>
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
                <a href="users.php" class="nav-item flex items-center px-6 py-3 transition">
                    <i class="fas fa-users w-6"></i> 用户管理
                </a>
                <a href="logout.php" class="nav-item flex items-center px-6 py-3 transition mt-10">
                    <i class="fas fa-sign-out-alt w-6"></i> 退出登录
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="flex-1 ml-64 p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">安装走失动物数据表</h2>

            <?php if ($message): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $message; ?>
            </div>
            <?php endif; ?>

            <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg p-8 max-w-2xl">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mr-4 <?php echo $table_exists ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'; ?>">
                        <i class="fas fa-<?php echo $table_exists ? 'check' : 'exclamation-triangle'; ?> text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            表状态：<?php echo $table_exists ? '已存在' : '未创建'; ?>
                        </h3>
                        <p class="text-gray-500">
                            <?php echo $table_exists ? 'lost_pets 表已存在于数据库中' : '需要先创建 lost_pets 表才能使用此功能'; ?>
                        </p>
                    </div>
                </div>

                <?php if (!$table_exists): ?>
                <form method="POST">
                    <p class="text-gray-600 mb-6">
                        点击下面的按钮将创建走失动物信息表，包含以下字段：
                    </p>
                    <ul class="text-gray-600 mb-6 space-y-2">
                        <li><i class="fas fa-check text-green-500 mr-2"></i>宠物基本信息（名字、类型、品种、性别等）</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>走失/发现信息（状态、地点、时间）</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>联系人信息（姓名、电话、微信）</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>审核状态（待审核/已通过/已拒绝）</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i>示例数据（4条测试数据）</li>
                    </ul>
                    <button type="submit" name="install" class="w-full bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition">
                        <i class="fas fa-database mr-2"></i>创建数据表
                    </button>
                </form>
                <?php else: ?>
                <div class="flex gap-4">
                    <a href="lost_pets.php" class="flex-1 bg-[#8B5A2B] text-white py-3 rounded-lg hover:bg-[#6B4423] transition text-center">
                        <i class="fas fa-search mr-2"></i>进入走失动物管理
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
