-- 走失/流浪动物信息表
CREATE TABLE IF NOT EXISTS lost_pets (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='走失/流浪动物信息表';

-- 插入示例数据
INSERT INTO lost_pets (name, type, breed, gender, color, description, status, location, lost_time, img_url, contact_name, contact_phone, is_approved) VALUES
('旺财', 'dog', '金毛', 'male', '金黄色', '金毛犬，公，2岁，脖子上有红色项圈，性格温顺，叫名字会回应', 'lost', '北京市朝阳区望京SOHO附近', '2024-03-20 18:30:00', 'https://picsum.photos/id/237/400/300', '张先生', '13800138000', 1),
('咪咪', 'cat', '橘猫', 'female', '橘色', '橘猫，母，1岁，体重约4公斤，毛发柔软蓬松，左耳有一个小缺口', 'lost', '上海市浦东新区张江高科技园区', '2024-03-19 09:15:00', 'https://picsum.photos/id/40/400/300', '李女士', '13900139000', 1),
('小白', 'rabbit', 'other', 'unknown', '白色', '白色垂耳兔，6个月大，体重约1.5公斤，耳朵下垂，眼睛是红色的', 'found', '广州市天河区天环广场附近', '2024-03-18 14:20:00', 'https://picsum.photos/id/433/400/300', '王先生', '13700137000', 0),
('流浪橘猫', 'cat', '橘猫', 'male', '橘白相间', '在小区门口发现的流浪橘猫，很亲人，会蹭人，看起来饿了很久', 'stray', '深圳市南山区科技园南区', '2024-03-21 10:00:00', 'https://picsum.photos/id/1069/400/300', '陈女士', '13600136000', 1);
