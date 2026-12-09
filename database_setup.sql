-- 宠物救助站数据库结构
-- 使用当前数据库（不创建新数据库）

-- 1. 宠物信息表
CREATE TABLE IF NOT EXISTS pets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL COMMENT '宠物名字',
    type ENUM('cat', 'dog') NOT NULL COMMENT '类型：猫/狗',
    breed VARCHAR(50) NOT NULL COMMENT '品种',
    age ENUM('baby', 'young', 'adult', 'senior') NOT NULL COMMENT '年龄阶段',
    gender ENUM('male', 'female') NOT NULL COMMENT '性别',
    size ENUM('small', 'medium', 'large') NOT NULL COMMENT '体型',
    health ENUM('healthy', 'treating') NOT NULL DEFAULT 'healthy' COMMENT '健康状态',
    personality ENUM('gentle', 'lively', 'independent') NOT NULL COMMENT '性格',
    skill VARCHAR(100) COMMENT '技能',
    description TEXT COMMENT '详细介绍',
    img_url VARCHAR(255) COMMENT '图片URL',
    status ENUM('available', 'adopted', 'pending') DEFAULT 'available' COMMENT '领养状态',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='宠物信息表';

-- 2. 用户表（网站注册用户）
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE COMMENT '用户名',
    password VARCHAR(255) NOT NULL COMMENT '密码（加密存储）',
    nickname VARCHAR(50) COMMENT '昵称',
    email VARCHAR(100) COMMENT '邮箱',
    phone VARCHAR(20) COMMENT '电话',
    avatar VARCHAR(255) COMMENT '头像URL',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active' COMMENT '账号状态',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL COMMENT '最后登录时间'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='用户表';

-- 3. 管理员表
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE COMMENT '管理员账号',
    password VARCHAR(255) NOT NULL COMMENT '密码',
    role ENUM('super', 'editor') DEFAULT 'editor' COMMENT '角色',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='管理员表';

-- 4. 领养申请表（先不添加外键）
CREATE TABLE IF NOT EXISTS adoption_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL COMMENT '申请的宠物ID',
    user_id INT COMMENT '用户ID（如果已登录）',
    applicant_name VARCHAR(50) NOT NULL COMMENT '申请人姓名',
    applicant_phone VARCHAR(20) NOT NULL COMMENT '申请人电话',
    applicant_email VARCHAR(100) COMMENT '申请人邮箱',
    applicant_age INT COMMENT '年龄',
    applicant_gender ENUM('male', 'female') COMMENT '性别',
    applicant_address TEXT COMMENT '居住地址',
    housing_type ENUM('apartment', 'house', 'other') COMMENT '住房类型',
    has_pet_experience ENUM('yes', 'no') COMMENT '是否有养宠经验',
    current_pets TEXT COMMENT '现有宠物情况',
    family_agreement ENUM('yes', 'no') COMMENT '家人是否同意',
    adoption_reason TEXT COMMENT '领养原因',
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending' COMMENT '申请状态',
    admin_notes TEXT COMMENT '管理员备注',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='领养申请表';

-- 插入默认管理员账号（用户名：admin，密码：123456）
-- 注意：实际使用时请修改密码
INSERT INTO admins (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super');

-- 插入示例宠物数据
INSERT INTO pets (name, type, breed, age, gender, size, health, personality, skill, description, img_url) VALUES
('橘子', 'cat', '橘猫', 'baby', 'male', 'small', 'healthy', 'gentle', 'litter', '超级粘人的小橘猫，会用猫砂，已驱虫疫苗，适合有耐心的新手家庭', 'https://picsum.photos/id/40/400/300'),
('小黄', 'dog', '金毛', 'young', 'male', 'large', 'healthy', 'gentle', 'shake', '温顺听话的金毛，会握手、坐下，已绝育，适合有孩子的家庭', 'https://picsum.photos/id/237/400/300'),
('煤球', 'cat', '英短', 'adult', 'female', 'medium', 'healthy', 'independent', 'litter', '安静独立的英短蓝猫，已绝育，适合上班族', 'https://picsum.photos/id/1074/400/300'),
('豆豆', 'dog', '泰迪', 'adult', 'female', 'small', 'treating', 'gentle', 'housebroken', '可爱的泰迪，正在治疗皮肤病，已驱虫，适合有饲养经验的家庭', 'https://picsum.photos/id/1025/400/300');
