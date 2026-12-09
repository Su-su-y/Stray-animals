# 流浪宠物救助站 - 完整部署指南

## 一、服务器选择建议

### 推荐方案（长期稳定）

| 服务商 | 价格 | 配置 | 特点 |
|--------|------|------|------|
| **阿里云轻量应用服务器** | 99元/年 | 2核2G, 40GB SSD | 国内访问快，稳定 |
| **腾讯云轻量应用服务器** | 99元/年 | 2核2G, 40GB SSD | 新用户优惠多 |
| **Hostinger** | $2.99/月 | 无限带宽，免费SSL | 国外主机，免备案 |
| **SiteGround** | $3.99/月 | 自动备份，CDN | WordPress官方推荐 |

### 购买建议
- **国内用户**：选择阿里云/腾讯云，需要域名备案
- **国外用户**：选择 Hostinger/SiteGround，免备案
- **预算有限**：阿里云/腾讯云新用户首年 99元

---

## 二、打包网站

### 方法1：使用 PowerShell 脚本（推荐）
1. 双击运行 `deploy/Windows_package.ps1`
2. 脚本会自动复制所有必要文件到 `website_deploy/` 目录
3. 自动打开文件夹

### 方法2：手动打包
复制以下目录和文件：
```
admin/
api/
includes/
pages/
uploads/
img/
css/
js/
index.html
```

---

## 三、导出数据库

### 方法1：使用浏览器
1. 访问 `http://localhost/deploy/export_database.php`
2. 自动下载 database_时间戳.sql 文件

### 方法2：使用命令行
```bash
mysqldump -u root -p hope_paws > database.sql
```

### 方法3：使用 phpMyAdmin
1. 登录 phpMyAdmin
2. 选择 `hope_paws` 数据库
3. 点击"导出" → "快速" → "执行"

---

## 四、服务器部署步骤

### 步骤1：连接服务器
使用 SSH 连接（Windows 可用 PuTTY 或 Termius）：
```bash
ssh root@your-server-ip
```

### 步骤2：安装环境（以 Ubuntu 为例）
```bash
# 更新系统
apt update && apt upgrade -y

# 安装 Apache
apt install apache2 -y

# 安装 PHP 和扩展
apt install php php-mysql php-gd php-mbstring php-curl -y

# 安装 MySQL
apt install mysql-server -y

# 启动服务
systemctl start apache2
systemctl start mysql
systemctl enable apache2
systemctl enable mysql
```

### 步骤3：创建数据库
```bash
# 登录 MySQL
mysql -u root -p

# 创建数据库
CREATE DATABASE hope_paws CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 创建用户（建议不用 root）
CREATE USER 'hope_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON hope_paws.* TO 'hope_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 导入数据
mysql -u hope_user -p hope_paws < database.sql
```

### 步骤4：上传网站文件
使用 FTP 工具（FileZilla）或 SCP：
```bash
# 使用 SCP 上传
scp -r website_deploy/* root@your-server-ip:/var/www/html/

# 设置权限
chown -R www-data:www-data /var/www/html/
chmod -R 755 /var/www/html/
chmod -R 775 /var/www/html/uploads/
```

### 步骤5：配置数据库连接
编辑 `includes/db.php`：
```php
<?php
$host = 'localhost';
$dbname = 'hope_paws';
$username = 'hope_user';  // 你创建的数据库用户
$password = 'your_password';  // 你的密码

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("连接失败: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
```

### 步骤6：配置 Apache
创建虚拟主机配置 `/etc/apache2/sites-available/hope-paws.conf`：
```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /var/www/html
    
    <Directory /var/www/html>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/hope-paws-error.log
    CustomLog ${APACHE_LOG_DIR}/hope-paws-access.log combined
</VirtualHost>
```

启用配置：
```bash
a2ensite hope-paws.conf
a2enmod rewrite
systemctl restart apache2
```

### 步骤7：配置 SSL（HTTPS）
使用 Let's Encrypt 免费证书：
```bash
apt install certbot python3-certbot-apache -y
certbot --apache -d your-domain.com
```

---

## 五、访问网站

- **前台**：http://your-domain.com/pages/main.html
- **后台**：http://your-domain.com/admin/

**默认管理员账号**：
- 用户名：admin
- 密码：admin123

---

## 六、常见问题

### 1. 403 Forbidden 错误
```bash
chmod -R 755 /var/www/html/
chown -R www-data:www-data /var/www/html/
```

### 2. 数据库连接失败
- 检查 `includes/db.php` 中的数据库信息
- 确认 MySQL 服务正在运行：`systemctl status mysql`

### 3. 图片上传失败
- 检查 `uploads/` 目录权限：`chmod -R 775 uploads/`
- 检查 PHP 上传限制（php.ini）

### 4. 伪静态不工作
- 确认 Apache 启用了 mod_rewrite：`a2enmod rewrite`
- 确认 .htaccess 文件存在

---

## 七、备份建议

定期备份数据库：
```bash
# 创建备份脚本
cat > /root/backup.sh << 'EOF'
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u hope_user -p'your_password' hope_paws > /root/backups/db_$DATE.sql
tar -czf /root/backups/website_$DATE.tar.gz /var/www/html/
# 保留最近 7 天的备份
find /root/backups/ -name "*.sql" -mtime +7 -delete
find /root/backups/ -name "*.tar.gz" -mtime +7 -delete
EOF

chmod +x /root/backup.sh

# 添加定时任务（每天凌晨 3 点备份）
crontab -e
# 添加：0 3 * * * /root/backup.sh
```

---

## 八、需要帮助？

如果遇到问题：
1. 查看 Apache 错误日志：`tail -f /var/log/apache2/error.log`
2. 查看 MySQL 错误日志：`tail -f /var/log/mysql/error.log`
3. 检查 PHP 错误：`tail -f /var/log/php_errors.log`
