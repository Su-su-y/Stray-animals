# 网站打包脚本 (Windows PowerShell)
# 使用方法: 右键选择"使用 PowerShell 运行"

Write-Host "开始打包网站..." -ForegroundColor Green

# 创建打包目录
$deployDir = "website_deploy"
if (Test-Path $deployDir) {
    Remove-Item -Recurse -Force $deployDir
}
New-Item -ItemType Directory -Path $deployDir | Out-Null

# 复制核心文件
Write-Host "复制网站文件..." -ForegroundColor Yellow

$dirs = @('admin', 'api', 'includes', 'pages', 'uploads', 'img', 'css', 'js')
foreach ($dir in $dirs) {
    if (Test-Path $dir) {
        Copy-Item -Recurse $dir $deployDir/
        Write-Host "  复制 $dir/" -ForegroundColor Gray
    }
}

# 复制根目录文件
$files = @('index.html', 'favicon.ico', '.htaccess')
foreach ($file in $files) {
    if (Test-Path $file) {
        Copy-Item $file $deployDir/
    }
}

# 创建部署文档
$readme = @"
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
`$host = 'localhost';
`$dbname = 'hope_paws';
`$username = 'your_db_username';
`$password = 'your_db_password';
```

### 4. 设置目录权限
确保以下目录可写：
- uploads/
- uploads/pets/
- uploads/lost_pets/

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
"@

$readme | Out-File -FilePath "$deployDir/README.md" -Encoding UTF8

Write-Host ""
Write-Host "打包完成！" -ForegroundColor Green
Write-Host "打包目录: $deployDir/" -ForegroundColor Cyan
Write-Host ""
Write-Host "下一步:" -ForegroundColor Yellow
Write-Host "1. 导出数据库" -ForegroundColor White
Write-Host "2. 将 database.sql 放入 $deployDir/ 目录" -ForegroundColor White
Write-Host "3. 压缩 $deployDir/ 目录上传到服务器" -ForegroundColor White
Write-Host ""

# 自动打开文件夹
Invoke-Item $deployDir

pause
