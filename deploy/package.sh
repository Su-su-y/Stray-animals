#!/bin/bash

# 网站打包脚本
# 使用方法: bash package.sh

echo "开始打包网站..."

# 创建打包目录
mkdir -p website_deploy

# 复制核心文件
echo "复制网站文件..."
cp -r admin website_deploy/
cp -r api website_deploy/
cp -r includes website_deploy/
cp -r pages website_deploy/
cp -r uploads website_deploy/
cp -r img website_deploy/
cp -r css website_deploy/
cp -r js website_deploy/

# 复制根目录文件
cp index.html website_deploy/ 2>/dev/null || true
cp favicon.ico website_deploy/ 2>/dev/null || true
cp .htaccess website_deploy/ 2>/dev/null || true

# 创建部署文档
cat > website_deploy/README.md << 'EOF'
# 流浪宠物救助站 - 部署说明

## 系统要求
- PHP 7.4 或更高版本
- MySQL 5.7 或更高版本
- Apache/Nginx Web服务器
- 支持 mod_rewrite (Apache)

## 部署步骤

### 1. 上传文件
将本目录下的所有文件上传到服务器网站根目录

### 2. 创建数据库
- 创建数据库: `hope_paws`
- 导入数据库结构 (见 database.sql)

### 3. 配置数据库连接
编辑 `includes/db.php`，修改数据库连接信息：
```php
$host = 'localhost';
$dbname = 'hope_paws';
$username = 'your_db_username';
$password = 'your_db_password';
```

### 4. 设置目录权限
```bash
chmod 755 uploads/
chmod 755 uploads/pets/
chmod 755 uploads/lost_pets/
```

### 5. 访问网站
- 前台: http://your-domain.com/pages/main.html
- 后台: http://your-domain.com/admin/

## 默认管理员账号
- 用户名: admin
- 密码: admin123

## 目录结构
```
├── admin/          # 后台管理
├── api/            # API接口
├── includes/       # 公共文件
├── pages/          # 前台页面
├── uploads/        # 上传文件
├── img/            # 图片资源
├── css/            # 样式文件
├── js/             # 脚本文件
└── index.html      # 首页入口
```
EOF

echo "打包完成！"
echo "打包目录: website_deploy/"
echo ""
echo "下一步:"
echo "1. 导出数据库: mysqldump -u root -p hope_paws > database.sql"
echo "2. 将 database.sql 放入 website_deploy/ 目录"
echo "3. 压缩 website_deploy/ 目录上传到服务器"
