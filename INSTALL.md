# 安装指南

## 快速开始

### 第一步：导入数据库

1. 打开 phpMyAdmin (通常访问 `http://localhost/phpmyadmin`)
2. 创建新数据库（可选，SQL文件会自动创建）
3. 选择数据库或直接导入 `database.sql` 文件
4. 点击"导入"按钮，选择 `database.sql` 文件
5. 等待导入完成

**或者使用命令行：**
```bash
mysql -u root -p < database.sql
```

### 第二步：配置数据库连接

编辑 `config/db.php` 文件，修改以下信息：

```php
define('DB_HOST', 'localhost');      // 数据库主机
define('DB_USER', 'root');            // 数据库用户名
define('DB_PASS', '');                // 数据库密码（XAMPP默认为空）
define('DB_NAME', 'ecommerce_db');    // 数据库名称
```

### 第三步：设置文件权限

#### Windows (XAMPP):
通常不需要特殊设置，确保有写入权限即可。

#### Linux/Mac:
```bash
chmod -R 755 assets/images/products/
chmod 644 config/db.php
```

### 第四步：创建必要的目录

确保以下目录存在：
- `assets/images/products/` - 商品图片存储目录

如果目录不存在，系统会自动创建（在上传图片时）。

### 第五步：访问网站

#### 方式一：直接访问
- 首页: `http://localhost/ecmc/public/index.php`
- 管理员: `http://localhost/ecmc/admin/dashboard.php`

#### 方式二：配置虚拟主机（推荐）

1. 编辑 Apache 配置文件（XAMPP在 `xampp/apache/conf/extra/httpd-vhosts.conf`）
2. 添加以下配置：

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/ecmc/public"
    ServerName ecmc.local
    <Directory "C:/xampp/htdocs/ecmc/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. 编辑 `C:\Windows\System32\drivers\etc\hosts` 文件，添加：
```
127.0.0.1 ecmc.local
```

4. 重启 Apache
5. 访问: `http://ecmc.local`

### 第六步：修改路径配置（如果使用虚拟主机）

如果配置了虚拟主机，需要修改路径配置：

1. 编辑 `config/paths.php`，将 `BASE_PATH` 改为 `''`（空字符串）
2. 或者手动修改所有文件中的 `/ecmc/` 路径

## 测试账号

导入数据库后，可以使用以下账号登录：

### 管理员
- **邮箱**: admin@example.com
- **密码**: admin123

### 普通用户
- **邮箱**: user@example.com
- **密码**: user123

**⚠️ 重要**: 生产环境请立即修改这些默认密码！

## 常见问题排查

### 1. 数据库连接失败

**错误**: "连接失败" 或 "Access denied"

**解决方案**:
- 检查 MySQL 服务是否启动
- 检查 `config/db.php` 中的用户名和密码
- 确认数据库 `ecommerce_db` 已创建

### 2. 图片无法上传

**错误**: "文件上传错误" 或图片无法显示

**解决方案**:
- 检查 `assets/images/products/` 目录是否存在
- 检查目录权限（Linux/Mac 需要 755 或 777）
- 检查 PHP 的 `upload_max_filesize` 和 `post_max_size` 设置

查看 PHP 配置：
```php
<?php
phpinfo();
// 查找 upload_max_filesize 和 post_max_size
```

### 3. 页面显示 404

**解决方案**:
- 检查文件路径是否正确
- 检查 Apache 的 mod_rewrite 是否启用
- 检查 `.htaccess` 文件是否存在

启用 mod_rewrite（XAMPP通常已启用）：
1. 编辑 `httpd.conf`
2. 找到 `#LoadModule rewrite_module modules/mod_rewrite.so`
3. 取消注释（删除 #）

### 4. 会话(Session)问题

**错误**: 登录后立即退出

**解决方案**:
- 检查 PHP 的 session 目录是否可写
- 检查 `session.save_path` 配置
- 确保没有重复调用 `session_start()`

### 5. 中文乱码

**解决方案**:
- 确认数据库字符集为 `utf8mb4`
- 确认所有 PHP 文件保存为 UTF-8 编码
- 确认 HTML 页面设置了正确的字符集

### 6. 权限错误（Linux/Mac）

**错误**: "Permission denied"

**解决方案**:
```bash
# 设置正确的权限
chmod -R 755 assets/images/products/
chmod 644 config/*.php
chmod 644 includes/*.php
chmod 644 public/*.php
chmod 644 admin/*.php
```

## 验证安装

安装完成后，请验证以下功能：

1. ✅ 可以访问首页
2. ✅ 可以注册新用户
3. ✅ 可以登录（使用测试账号）
4. ✅ 可以浏览商品
5. ✅ 可以添加商品到购物车
6. ✅ 可以下单
7. ✅ 管理员可以登录后台
8. ✅ 管理员可以添加商品
9. ✅ 管理员可以查看订单

## 下一步

安装成功后，建议：

1. **修改默认密码** - 立即修改管理员和测试用户的密码
2. **配置邮箱** - 如果需要邮件通知功能
3. **设置备份** - 定期备份数据库
4. **优化性能** - 配置缓存、压缩等
5. **安全检查** - 进行安全测试
6. **添加真实数据** - 上传真实商品和图片

## 需要帮助？

如果遇到问题：

1. 查看 PHP 错误日志: `xampp/apache/logs/error.log`
2. 查看 MySQL 错误日志: `xampp/mysql/data/mysql_error.log`
3. 启用 PHP 错误显示（开发环境）:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

---

祝使用愉快！🎉

