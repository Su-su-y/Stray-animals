-- 清空现有宠物数据并插入56只固定宠物
-- 注意：这会删除现有宠物数据，请确保已备份

-- 先清空领养申请（因为外键关联）
DELETE FROM adoption_applications;

-- 清空宠物表
DELETE FROM pets;

-- 重置自增ID
ALTER TABLE pets AUTO_INCREMENT = 1;

-- 插入56只固定宠物数据
INSERT INTO pets (name, type, breed, age, gender, size, health, personality, skill, description, status, img_url) VALUES
-- 第1页
('大黄', 'cat', '橘猫', 'baby', 'male', 'small', 'healthy', '温顺', '会用猫砂', '性格温顺粘人，喜欢蹭人要吃的，不挑食，会用猫砂盆，适合新手饲养。已驱虫疫苗，健康状况良好。', 'available', 'https://picsum.photos/id/1069/400/300'),
('旺财', 'dog', '金毛', 'young', 'male', 'large', 'healthy', '温顺', '会握手', '性格温顺，对人友好，适合有孩子的家庭。需要每天遛弯，已完成基础训练。', 'available', 'https://picsum.photos/id/1026/400/300'),
('蓝宝', 'cat', '蓝猫', 'adult', 'female', 'medium', 'healthy', '独立', '不拆家', '英短蓝猫，性格安静独立，不吵闹，适合上班族饲养。会自己玩耍，不需要太多陪伴，已驱虫疫苗。', 'available', 'https://picsum.photos/id/1080/400/300'),
('豆豆', 'dog', '泰迪', 'baby', 'female', 'small', 'treating', '活泼', '会坐下', '棕色泰迪，性格活泼，不掉毛，适合公寓饲养。聪明伶俐，可训练性强，已驱虫疫苗。', 'available', 'https://picsum.photos/id/1024/400/300'),
('虎子', 'cat', '美短', 'young', 'male', 'medium', 'healthy', '活泼', '会用猫砂', '美短虎斑，性格活泼好动，喜欢玩逗猫棒，好奇心强。会用猫砂盆，已驱虫，适合有耐心的主人。', 'available', 'https://picsum.photos/id/1081/400/300'),
('哈哈', 'dog', '哈士奇', 'adult', 'male', 'large', 'healthy', '活泼', '会捡球', '性格活泼，精力充沛，需要有经验的主人和足够的活动空间。已完成基础训练。', 'available', 'https://picsum.photos/id/1035/400/300'),
('小雪', 'cat', '布偶', 'baby', 'female', 'medium', 'healthy', '粘人', '不拆家', '布偶猫，性格温顺粘人，叫声轻柔。毛发柔顺，需要定期梳理，已完成疫苗接种。', 'available', 'https://picsum.photos/id/1082/400/300'),
('雪儿', 'dog', '萨摩耶', 'young', 'female', 'large', 'healthy', '温顺', '护主', '白色萨摩耶，性格活泼开朗，笑容治愈。需要有足够活动空间的家庭，已驱虫疫苗。', 'available', 'https://picsum.photos/id/1072/400/300'),

-- 第2页
('圆圆', 'cat', '英短', 'adult', 'male', 'medium', 'healthy', '安静', '会用猫砂', '英短银渐层，性格安静稳重，不喜欢吵闹，适合喜欢安静环境的主人。', 'available', 'https://picsum.photos/id/1074/400/300'),
('基仔', 'dog', '柯基', 'baby', 'female', 'small', 'healthy', '活泼', '会坐下', '短腿柯基，性格活泼可爱，走路一扭一扭非常萌，适合公寓饲养。', 'available', 'https://picsum.photos/id/1025/400/300'),
('肥肥', 'cat', '加菲猫', 'young', 'male', 'medium', 'treating', '温顺', '不拆家', '加菲猫，脸型圆润可爱，性格温顺懒散，喜欢被人抱着，需要定期清洁面部。', 'available', 'https://picsum.photos/id/1079/400/300'),
('柴总', 'dog', '柴犬', 'adult', 'male', 'medium', 'healthy', '独立', '护主', '柴犬，性格独立倔强，有自己的想法，对主人忠诚，适合有经验的主人。', 'available', 'https://picsum.photos/id/1052/400/300'),
('花花', 'cat', '狸花猫', 'baby', 'female', 'small', 'healthy', '活泼', '会用猫砂', '狸花猫，中华田园猫，身体强壮好养活，性格活泼好动，捕鼠能力强。', 'available', 'https://picsum.photos/id/1068/400/300'),
('拉拉', 'dog', '拉布拉多', 'young', 'female', 'large', 'healthy', '温顺', '会捡球', '拉布拉多，性格温顺友善，智商高易训练，适合作为家庭伴侣犬。', 'available', 'https://picsum.photos/id/1065/400/300'),
('小暹', 'cat', '暹罗猫', 'adult', 'male', 'small', 'healthy', '粘人', '不拆家', '暹罗猫，性格粘人话痨，喜欢和人互动，对主人忠诚，被称为"猫中之狗"。', 'available', 'https://picsum.photos/id/1059/400/300'),
('白白', 'dog', '比熊', 'baby', 'female', 'small', 'treating', '温顺', '会握手', '比熊犬，毛发雪白蓬松像棉花糖，性格温顺可爱，需要定期美容。', 'available', 'https://picsum.photos/id/1058/400/300'),

-- 第3页
('橘子', 'cat', '橘猫', 'young', 'female', 'medium', 'healthy', '温顺', '会用猫砂', '橘猫妹妹，性格温顺乖巧，不像公橘猫那么贪吃，身材保持得很好。', 'available', 'https://picsum.photos/id/1069/400/300'),
('金金', 'dog', '金毛', 'adult', 'female', 'large', 'healthy', '温顺', '护主', '金毛妈妈，性格温柔体贴，对人特别友善，适合有老人和小孩的家庭。', 'available', 'https://picsum.photos/id/1026/400/300'),
('蓝精灵', 'cat', '蓝猫', 'baby', 'male', 'small', 'healthy', '活泼', '不拆家', '蓝猫弟弟，活泼好动，喜欢追逐玩具，但也很粘人，会主动蹭人求抚摸。', 'available', 'https://picsum.photos/id/1080/400/300'),
('迪迪', 'dog', '泰迪', 'adult', 'male', 'small', 'healthy', '粘人', '会坐下', '灰色泰迪，性格特别粘人，喜欢被抱着，不喜欢独处，需要主人多陪伴。', 'available', 'https://picsum.photos/id/1024/400/300'),
('小美', 'cat', '美短', 'adult', 'female', 'medium', 'treating', '独立', '会用猫砂', '美短妹妹，性格独立，不需要太多陪伴，但也会主动找人玩耍，很懂事。', 'available', 'https://picsum.photos/id/1081/400/300'),
('奇奇', 'dog', '哈士奇', 'baby', 'female', 'medium', 'healthy', '活泼', '会捡球', '哈士奇妹妹，虽然活泼但比公犬温顺一些，喜欢和人玩耍，颜值很高。', 'available', 'https://picsum.photos/id/1035/400/300'),
('布布', 'cat', '布偶', 'young', 'male', 'large', 'healthy', '温顺', '不拆家', '布偶弟弟，体型较大，毛发蓬松柔软，性格温顺得像布偶一样任人抱。', 'available', 'https://picsum.photos/id/1082/400/300'),
('耶耶', 'dog', '萨摩耶', 'adult', 'male', 'large', 'healthy', '活泼', '护主', '萨摩耶弟弟，笑容超级治愈，性格开朗，对人友善，是快乐源泉。', 'available', 'https://picsum.photos/id/1072/400/300'),

-- 第4页
('银银', 'cat', '英短', 'young', 'female', 'medium', 'healthy', '安静', '会用猫砂', '英短银渐层妹妹，毛色漂亮，性格安静优雅，喜欢趴在窗边看风景。', 'available', 'https://picsum.photos/id/1074/400/300'),
('柯柯', 'dog', '柯基', 'adult', 'male', 'small', 'treating', '活泼', '会握手', '柯基弟弟，腿短但精力充沛，走路一扭一扭特别可爱，性格友好。', 'available', 'https://picsum.photos/id/1025/400/300'),
('菲菲', 'cat', '加菲猫', 'baby', 'female', 'small', 'healthy', '粘人', '不拆家', '加菲猫妹妹，脸圆圆的特别萌，性格粘人，喜欢被人抱着睡觉。', 'available', 'https://picsum.photos/id/1079/400/300'),
('犬犬', 'dog', '柴犬', 'young', 'female', 'medium', 'healthy', '独立', '会坐下', '柴犬妹妹，性格比公犬温顺，但也有自己的主见，对主人很忠诚。', 'available', 'https://picsum.photos/id/1052/400/300'),
('狸狸', 'cat', '狸花猫', 'adult', 'male', 'medium', 'healthy', '活泼', '会用猫砂', '狸花猫弟弟，中华田园猫中的帅哥，身体强壮，性格活泼亲人。', 'available', 'https://picsum.photos/id/1068/400/300'),
('多多', 'dog', '拉布拉多', 'baby', 'male', 'medium', 'healthy', '温顺', '会捡球', '拉布拉多弟弟，从小就很懂事，性格温顺，学习能力强，易训练。', 'available', 'https://picsum.photos/id/1065/400/300'),
('罗罗', 'cat', '暹罗猫', 'young', 'female', 'small', 'healthy', '粘人', '不拆家', '暹罗猫妹妹，性格温柔粘人，叫声轻柔，喜欢跟着主人走来走去。', 'available', 'https://picsum.photos/id/1059/400/300'),
('熊熊', 'dog', '比熊', 'adult', 'male', 'small', 'healthy', '温顺', '护主', '比熊弟弟，毛发蓬松像小熊一样可爱，性格温顺，适合公寓饲养。', 'available', 'https://picsum.photos/id/1058/400/300'),

-- 第5页
('胖胖', 'cat', '橘猫', 'adult', 'male', 'large', 'healthy', '温顺', '会用猫砂', '大橘为重，体型圆润，性格超级好，任人撸，是治愈系猫咪。', 'available', 'https://picsum.photos/id/1069/400/300'),
('毛毛', 'dog', '金毛', 'baby', 'female', 'medium', 'treating', '活泼', '会握手', '小金毛妹妹，毛茸茸的特别可爱，性格活泼好动，正在接受治疗。', 'available', 'https://picsum.photos/id/1026/400/300'),
('妞妞', 'cat', '蓝猫', 'young', 'female', 'medium', 'healthy', '独立', '不拆家', '蓝猫妹妹，性格独立但也会撒娇，喜欢安静的环境，适合上班族。', 'available', 'https://picsum.photos/id/1080/400/300'),
('琪琪', 'dog', '泰迪', 'young', 'female', 'small', 'healthy', '粘人', '会坐下', '香槟色泰迪妹妹，颜色特别漂亮，性格粘人，喜欢被抱着。', 'available', 'https://picsum.photos/id/1024/400/300'),
('斑斑', 'cat', '美短', 'baby', 'male', 'small', 'healthy', '活泼', '会用猫砂', '美短虎斑弟弟，花纹漂亮，性格活泼，喜欢玩耍，精力旺盛。', 'available', 'https://picsum.photos/id/1081/400/300'),
('斯斯', 'dog', '哈士奇', 'adult', 'male', 'large', 'healthy', '活泼', '会捡球', '哈士奇弟弟，虽然精力旺盛但很听话，已完成训练，不会拆家。', 'available', 'https://picsum.photos/id/1035/400/300'),
('偶偶', 'cat', '布偶', 'adult', 'female', 'medium', 'healthy', '温顺', '不拆家', '布偶猫妹妹，性格温柔得像水一样，抱起来软绵绵的，超级治愈。', 'available', 'https://picsum.photos/id/1082/400/300'),
('摩摩', 'dog', '萨摩耶', 'young', 'female', 'large', 'healthy', '温顺', '护主', '萨摩耶妹妹，性格比公犬更温顺，笑容甜美，是理想的家庭伴侣。', 'available', 'https://picsum.photos/id/1072/400/300'),

-- 第6页
('短短', 'cat', '英短', 'baby', 'male', 'small', 'healthy', '活泼', '会用猫砂', '英短银渐层弟弟，从小就很可爱，性格活泼但不调皮，很懂事。', 'available', 'https://picsum.photos/id/1074/400/300'),
('基妹', 'dog', '柯基', 'young', 'female', 'small', 'healthy', '活泼', '会坐下', '柯基妹妹，腿短但跑得快，性格友好，对人热情，是开心果。', 'available', 'https://picsum.photos/id/1025/400/300'),
('加加', 'cat', '加菲猫', 'adult', 'male', 'medium', 'treating', '温顺', '不拆家', '加菲猫弟弟，脸型特别圆，性格温顺懒散，需要定期清洁面部。', 'available', 'https://picsum.photos/id/1079/400/300'),
('小柴', 'dog', '柴犬', 'baby', 'male', 'small', 'healthy', '独立', '会握手', '小柴犬弟弟，从小就有主见，性格独立但也很可爱，适合有经验的主人。', 'available', 'https://picsum.photos/id/1052/400/300'),
('花妹', 'cat', '狸花猫', 'young', 'female', 'medium', 'healthy', '活泼', '会用猫砂', '狸花猫妹妹，身手敏捷，性格活泼亲人，是捕鼠小能手。', 'available', 'https://picsum.photos/id/1068/400/300'),
('拉妹', 'dog', '拉布拉多', 'adult', 'female', 'large', 'healthy', '温顺', '会捡球', '拉布拉多妹妹，性格温柔体贴，对人友善，是理想的家庭犬。', 'available', 'https://picsum.photos/id/1065/400/300'),
('小罗', 'cat', '暹罗猫', 'baby', 'male', 'small', 'healthy', '粘人', '不拆家', '暹罗猫弟弟，从小就很粘人，喜欢跟着人走来走去，话痨属性。', 'available', 'https://picsum.photos/id/1059/400/300'),
('比比', 'dog', '比熊', 'young', 'female', 'small', 'healthy', '温顺', '护主', '比熊妹妹，性格比公犬更温顺，毛发雪白，需要定期美容护理。', 'available', 'https://picsum.photos/id/1058/400/300'),

-- 第7页
('小橘', 'cat', '橘猫', 'young', 'female', 'medium', 'healthy', '温顺', '会用猫砂', '橘猫妹妹，身材匀称，性格温顺乖巧，不像公橘猫那么贪吃。', 'available', 'https://picsum.photos/id/1069/400/300'),
('小金', 'dog', '金毛', 'adult', 'male', 'large', 'healthy', '温顺', '会握手', '金毛弟弟，性格稳定，对人友善，已完成所有训练，是完美的家庭犬。', 'available', 'https://picsum.photos/id/1026/400/300'),
('大蓝', 'cat', '蓝猫', 'adult', 'male', 'medium', 'treating', '独立', '不拆家', '蓝猫弟弟，体型较大，性格独立，正在接受治疗，恢复良好。', 'available', 'https://picsum.photos/id/1080/400/300'),
('小迪', 'dog', '泰迪', 'baby', 'male', 'small', 'healthy', '活泼', '会坐下', '小泰迪弟弟，毛茸茸的特别可爱，性格活泼，喜欢和人玩耍。', 'available', 'https://picsum.photos/id/1024/400/300'),
('美美', 'cat', '美短', 'adult', 'female', 'medium', 'healthy', '活泼', '会用猫砂', '美短妹妹，花纹漂亮，性格活泼但不调皮，很懂事，适合家庭饲养。', 'available', 'https://picsum.photos/id/1081/400/300'),
('小哈', 'dog', '哈士奇', 'young', 'female', 'medium', 'healthy', '活泼', '会捡球', '哈士奇妹妹，性格比公犬温顺，颜值高，喜欢和人互动。', 'available', 'https://picsum.photos/id/1035/400/300'),
('小布', 'cat', '布偶', 'baby', 'male', 'small', 'healthy', '粘人', '不拆家', '小布偶弟弟，从小就很粘人，毛色漂亮，是颜值担当。', 'available', 'https://picsum.photos/id/1082/400/300'),
('大萨', 'dog', '萨摩耶', 'adult', 'male', 'large', 'healthy', '活泼', '护主', '萨摩耶弟弟，体型较大，笑容治愈，性格开朗，对人友善。', 'available', 'https://picsum.photos/id/1072/400/300');

-- 验证插入结果
SELECT COUNT(*) as total_pets FROM pets;
SELECT * FROM pets LIMIT 5;
