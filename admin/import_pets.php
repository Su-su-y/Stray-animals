<?php
// 导入56只宠物数据到数据库
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';

// 检查连接
if ($conn->connect_error) {
    die("数据库连接失败: " . $conn->connect_error);
}

echo "<p>数据库连接成功</p>";

// 先检查表是否存在
$result = $conn->query("SHOW TABLES LIKE 'pets'");
if ($result->num_rows == 0) {
    die("错误：pets 表不存在！请先导入 database_setup.sql");
}

// 检查当前数据数量
$result = $conn->query("SELECT COUNT(*) as count FROM pets");
$row = $result->fetch_assoc();
echo "<p>当前宠物数量: " . $row['count'] . "</p>";

// 清空现有数据
echo "<p>正在清空数据...</p>";
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("DELETE FROM adoption_applications");
$conn->query("DELETE FROM pets");
$conn->query("ALTER TABLE pets AUTO_INCREMENT = 1");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "<p>已清空旧数据</p>";

// 宠物数据
$pets = [
    ['大黄', 'cat', '橘猫', 'baby', 'male', 'small', 'healthy', '温顺', '会用猫砂', '性格温顺粘人，喜欢蹭人要吃的，不挑食，会用猫砂盆，适合新手饲养。', 'available', 'https://picsum.photos/id/1069/400/300'],
    ['旺财', 'dog', '金毛', 'young', 'male', 'large', 'healthy', '温顺', '会握手', '性格温顺，对人友好，适合有孩子的家庭。', 'available', 'https://picsum.photos/id/1026/400/300'],
    ['蓝宝', 'cat', '蓝猫', 'adult', 'female', 'medium', 'healthy', '独立', '不拆家', '英短蓝猫，性格安静独立，不吵闹，适合上班族饲养。', 'available', 'https://picsum.photos/id/1080/400/300'],
    ['豆豆', 'dog', '泰迪', 'baby', 'female', 'small', 'treating', '活泼', '会坐下', '棕色泰迪，性格活泼，不掉毛，适合公寓饲养。', 'available', 'https://picsum.photos/id/1024/400/300'],
    ['虎子', 'cat', '美短', 'young', 'male', 'medium', 'healthy', '活泼', '会用猫砂', '美短虎斑，性格活泼好动，喜欢玩逗猫棒，好奇心强。', 'available', 'https://picsum.photos/id/1081/400/300'],
    ['哈哈', 'dog', '哈士奇', 'adult', 'male', 'large', 'healthy', '活泼', '会捡球', '性格活泼，精力充沛，需要有经验的主人和足够的活动空间。', 'available', 'https://picsum.photos/id/1035/400/300'],
    ['小雪', 'cat', '布偶', 'baby', 'female', 'medium', 'healthy', '粘人', '不拆家', '布偶猫，性格温顺粘人，叫声轻柔，毛发柔顺。', 'available', 'https://picsum.photos/id/1082/400/300'],
    ['雪儿', 'dog', '萨摩耶', 'young', 'female', 'large', 'healthy', '温顺', '护主', '白色萨摩耶，性格活泼开朗，笑容治愈。', 'available', 'https://picsum.photos/id/1072/400/300'],
    ['圆圆', 'cat', '英短', 'adult', 'male', 'medium', 'healthy', '安静', '会用猫砂', '英短银渐层，性格安静稳重，不喜欢吵闹。', 'available', 'https://picsum.photos/id/1074/400/300'],
    ['基仔', 'dog', '柯基', 'baby', 'female', 'small', 'healthy', '活泼', '会坐下', '短腿柯基，性格活泼可爱，走路一扭一扭非常萌。', 'available', 'https://picsum.photos/id/1025/400/300'],
    ['肥肥', 'cat', '加菲猫', 'young', 'male', 'medium', 'treating', '温顺', '不拆家', '加菲猫，脸型圆润可爱，性格温顺懒散。', 'available', 'https://picsum.photos/id/1079/400/300'],
    ['柴总', 'dog', '柴犬', 'adult', 'male', 'medium', 'healthy', '独立', '护主', '柴犬，性格独立倔强，有自己的想法，对主人忠诚。', 'available', 'https://picsum.photos/id/1052/400/300'],
    ['花花', 'cat', '狸花猫', 'baby', 'female', 'small', 'healthy', '活泼', '会用猫砂', '狸花猫，中华田园猫，身体强壮好养活。', 'available', 'https://picsum.photos/id/1068/400/300'],
    ['拉拉', 'dog', '拉布拉多', 'young', 'female', 'large', 'healthy', '温顺', '会捡球', '拉布拉多，性格温顺友善，智商高易训练。', 'available', 'https://picsum.photos/id/1065/400/300'],
    ['小暹', 'cat', '暹罗猫', 'adult', 'male', 'small', 'healthy', '粘人', '不拆家', '暹罗猫，性格粘人话痨，喜欢和人互动。', 'available', 'https://picsum.photos/id/1059/400/300'],
    ['白白', 'dog', '比熊', 'baby', 'female', 'small', 'treating', '温顺', '会握手', '比熊犬，毛发雪白蓬松像棉花糖，性格温顺可爱。', 'available', 'https://picsum.photos/id/1058/400/300'],
    ['橘子', 'cat', '橘猫', 'young', 'female', 'medium', 'healthy', '温顺', '会用猫砂', '橘猫妹妹，性格温顺乖巧，不像公橘猫那么贪吃。', 'available', 'https://picsum.photos/id/1069/400/300'],
    ['金金', 'dog', '金毛', 'adult', 'female', 'large', 'healthy', '温顺', '护主', '金毛妈妈，性格温柔体贴，对人特别友善。', 'available', 'https://picsum.photos/id/1026/400/300'],
    ['蓝精灵', 'cat', '蓝猫', 'baby', 'male', 'small', 'healthy', '活泼', '不拆家', '蓝猫弟弟，活泼好动，喜欢追逐玩具。', 'available', 'https://picsum.photos/id/1080/400/300'],
    ['迪迪', 'dog', '泰迪', 'adult', 'male', 'small', 'healthy', '粘人', '会坐下', '灰色泰迪，性格特别粘人，喜欢被抱着。', 'available', 'https://picsum.photos/id/1024/400/300'],
    ['小美', 'cat', '美短', 'adult', 'female', 'medium', 'treating', '独立', '会用猫砂', '美短妹妹，性格独立，不需要太多陪伴。', 'available', 'https://picsum.photos/id/1081/400/300'],
    ['奇奇', 'dog', '哈士奇', 'baby', 'female', 'medium', 'healthy', '活泼', '会捡球', '哈士奇妹妹，虽然活泼但比公犬温顺一些。', 'available', 'https://picsum.photos/id/1035/400/300'],
    ['布布', 'cat', '布偶', 'young', 'male', 'large', 'healthy', '温顺', '不拆家', '布偶弟弟，体型较大，毛发蓬松柔软。', 'available', 'https://picsum.photos/id/1082/400/300'],
    ['耶耶', 'dog', '萨摩耶', 'adult', 'male', 'large', 'healthy', '活泼', '护主', '萨摩耶弟弟，笑容超级治愈，性格开朗。', 'available', 'https://picsum.photos/id/1072/400/300'],
    ['银银', 'cat', '英短', 'young', 'female', 'medium', 'healthy', '安静', '会用猫砂', '英短银渐层妹妹，毛色漂亮，性格安静优雅。', 'available', 'https://picsum.photos/id/1074/400/300'],
    ['柯柯', 'dog', '柯基', 'adult', 'male', 'small', 'treating', '活泼', '会握手', '柯基弟弟，腿短但精力充沛，走路一扭一扭特别可爱。', 'available', 'https://picsum.photos/id/1025/400/300'],
    ['菲菲', 'cat', '加菲猫', 'baby', 'female', 'small', 'healthy', '粘人', '不拆家', '加菲猫妹妹，脸圆圆的特别萌，性格粘人。', 'available', 'https://picsum.photos/id/1079/400/300'],
    ['犬犬', 'dog', '柴犬', 'young', 'female', 'medium', 'healthy', '独立', '会坐下', '柴犬妹妹，性格比公犬温顺，对主人很忠诚。', 'available', 'https://picsum.photos/id/1052/400/300'],
    ['狸狸', 'cat', '狸花猫', 'adult', 'male', 'medium', 'healthy', '活泼', '会用猫砂', '狸花猫弟弟，中华田园猫中的帅哥。', 'available', 'https://picsum.photos/id/1068/400/300'],
    ['多多', 'dog', '拉布拉多', 'baby', 'male', 'medium', 'healthy', '温顺', '会捡球', '拉布拉多弟弟，从小就很懂事，性格温顺。', 'available', 'https://picsum.photos/id/1065/400/300'],
    ['罗罗', 'cat', '暹罗猫', 'young', 'female', 'small', 'healthy', '粘人', '不拆家', '暹罗猫妹妹，性格温柔粘人，叫声轻柔。', 'available', 'https://picsum.photos/id/1059/400/300'],
    ['熊熊', 'dog', '比熊', 'adult', 'male', 'small', 'healthy', '温顺', '护主', '比熊弟弟，毛发蓬松像小熊一样可爱。', 'available', 'https://picsum.photos/id/1058/400/300'],
    ['胖胖', 'cat', '橘猫', 'adult', 'male', 'large', 'healthy', '温顺', '会用猫砂', '大橘为重，体型圆润，性格超级好。', 'available', 'https://picsum.photos/id/1069/400/300'],
    ['毛毛', 'dog', '金毛', 'baby', 'female', 'medium', 'treating', '活泼', '会握手', '小金毛妹妹，毛茸茸的特别可爱。', 'available', 'https://picsum.photos/id/1026/400/300'],
    ['妞妞', 'cat', '蓝猫', 'young', 'female', 'medium', 'healthy', '独立', '不拆家', '蓝猫妹妹，性格独立但也会撒娇。', 'available', 'https://picsum.photos/id/1080/400/300'],
    ['琪琪', 'dog', '泰迪', 'young', 'female', 'small', 'healthy', '粘人', '会坐下', '香槟色泰迪妹妹，颜色特别漂亮。', 'available', 'https://picsum.photos/id/1024/400/300'],
    ['斑斑', 'cat', '美短', 'baby', 'male', 'small', 'healthy', '活泼', '会用猫砂', '美短虎斑弟弟，花纹漂亮，性格活泼。', 'available', 'https://picsum.photos/id/1081/400/300'],
    ['斯斯', 'dog', '哈士奇', 'adult', 'male', 'large', 'healthy', '活泼', '会捡球', '哈士奇弟弟，虽然精力旺盛但很听话。', 'available', 'https://picsum.photos/id/1035/400/300'],
    ['偶偶', 'cat', '布偶', 'adult', 'female', 'medium', 'healthy', '温顺', '不拆家', '布偶猫妹妹，性格温柔得像水一样。', 'available', 'https://picsum.photos/id/1082/400/300'],
    ['摩摩', 'dog', '萨摩耶', 'young', 'female', 'large', 'healthy', '温顺', '护主', '萨摩耶妹妹，性格比公犬更温顺。', 'available', 'https://picsum.photos/id/1072/400/300'],
    ['短短', 'cat', '英短', 'baby', 'male', 'small', 'healthy', '活泼', '会用猫砂', '英短银渐层弟弟，从小就很可爱。', 'available', 'https://picsum.photos/id/1074/400/300'],
    ['基妹', 'dog', '柯基', 'young', 'female', 'small', 'healthy', '活泼', '会坐下', '柯基妹妹，腿短但跑得快，性格友好。', 'available', 'https://picsum.photos/id/1025/400/300'],
    ['加加', 'cat', '加菲猫', 'adult', 'male', 'medium', 'treating', '温顺', '不拆家', '加菲猫弟弟，脸型特别圆，性格温顺懒散。', 'available', 'https://picsum.photos/id/1079/400/300'],
    ['小柴', 'dog', '柴犬', 'baby', 'male', 'small', 'healthy', '独立', '会握手', '小柴犬弟弟，从小就有主见。', 'available', 'https://picsum.photos/id/1052/400/300'],
    ['花妹', 'cat', '狸花猫', 'young', 'female', 'medium', 'healthy', '活泼', '会用猫砂', '狸花猫妹妹，身手敏捷，性格活泼亲人。', 'available', 'https://picsum.photos/id/1068/400/300'],
    ['拉妹', 'dog', '拉布拉多', 'adult', 'female', 'large', 'healthy', '温顺', '会捡球', '拉布拉多妹妹，性格温柔体贴。', 'available', 'https://picsum.photos/id/1065/400/300'],
    ['小罗', 'cat', '暹罗猫', 'baby', 'male', 'small', 'healthy', '粘人', '不拆家', '暹罗猫弟弟，从小就很粘人。', 'available', 'https://picsum.photos/id/1059/400/300'],
    ['比比', 'dog', '比熊', 'young', 'female', 'small', 'healthy', '温顺', '护主', '比熊妹妹，性格比公犬更温顺。', 'available', 'https://picsum.photos/id/1058/400/300'],
    ['小橘', 'cat', '橘猫', 'young', 'female', 'medium', 'healthy', '温顺', '会用猫砂', '橘猫妹妹，身材匀称，性格温顺乖巧。', 'available', 'https://picsum.photos/id/1069/400/300'],
    ['小金', 'dog', '金毛', 'adult', 'male', 'large', 'healthy', '温顺', '会握手', '金毛弟弟，性格稳定，对人友善。', 'available', 'https://picsum.photos/id/1026/400/300'],
    ['大蓝', 'cat', '蓝猫', 'adult', 'male', 'medium', 'treating', '独立', '不拆家', '蓝猫弟弟，体型较大，性格独立。', 'available', 'https://picsum.photos/id/1080/400/300'],
    ['小迪', 'dog', '泰迪', 'baby', 'male', 'small', 'healthy', '活泼', '会坐下', '小泰迪弟弟，毛茸茸的特别可爱。', 'available', 'https://picsum.photos/id/1024/400/300'],
    ['美美', 'cat', '美短', 'adult', 'female', 'medium', 'healthy', '活泼', '会用猫砂', '美短妹妹，花纹漂亮，性格活泼。', 'available', 'https://picsum.photos/id/1081/400/300'],
    ['小哈', 'dog', '哈士奇', 'young', 'female', 'medium', 'healthy', '活泼', '会捡球', '哈士奇妹妹，性格比公犬温顺。', 'available', 'https://picsum.photos/id/1035/400/300'],
    ['小布', 'cat', '布偶', 'baby', 'male', 'small', 'healthy', '粘人', '不拆家', '小布偶弟弟，从小就很粘人。', 'available', 'https://picsum.photos/id/1082/400/300'],
    ['大萨', 'dog', '萨摩耶', 'adult', 'male', 'large', 'healthy', '活泼', '护主', '萨摩耶弟弟，体型较大，笑容治愈。', 'available', 'https://picsum.photos/id/1072/400/300']
];

echo "<p>准备导入 " . count($pets) . " 只宠物...</p>";

// 准备插入语句
$stmt = $conn->prepare("INSERT INTO pets (name, type, breed, age, gender, size, health, personality, skill, description, status, img_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("准备语句失败: " . $conn->error);
}

$success = 0;
$failed = 0;
$errors = [];

foreach ($pets as $i => $pet) {
    $stmt->bind_param("ssssssssssss", $pet[0], $pet[1], $pet[2], $pet[3], $pet[4], $pet[5], $pet[6], $pet[7], $pet[8], $pet[9], $pet[10], $pet[11]);
    if ($stmt->execute()) {
        $success++;
        if ($i < 3) {
            echo "<p>✓ 导入成功: " . $pet[0] . " (ID: " . $conn->insert_id . ")</p>";
        }
    } else {
        $failed++;
        $errors[] = $pet[0] . ": " . $stmt->error;
    }
}

if ($success > 3) {
    echo "<p>... 还有 " . ($success - 3) . " 只宠物导入成功</p>";
}

echo "<h2>导入完成！</h2>";
echo "<p style='color:green'>成功导入: $success 只宠物</p>";
if ($failed > 0) {
    echo "<p style='color:red'>失败: $failed 只</p>";
    echo "<ul>";
    foreach ($errors as $err) {
        echo "<li>$err</li>";
    }
    echo "</ul>";
}

// 验证导入结果
$result = $conn->query("SELECT COUNT(*) as count FROM pets");
$row = $result->fetch_assoc();
echo "<p>当前数据库中共有: " . $row['count'] . " 只宠物</p>";

echo "<p><a href='pets.php' style='display:inline-block;padding:10px 20px;background:#8B5A2B;color:white;text-decoration:none;border-radius:5px;'>返回宠物管理</a></p>";
?>
