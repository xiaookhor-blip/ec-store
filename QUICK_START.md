# 快速开始指南

## 5分钟快速部署

### 步骤 1: 导入数据库 (1分钟)

1. 打开 phpMyAdmin: `http://localhost/phpmyadmin`
2. 点击"新建"或选择已有数据库
3. 点击"导入"标签
4. 选择项目根目录下的 `database.sql` 文件
5. 点击"执行"

### 步骤 2: 配置数据库 (30秒)

编辑 `config/db.php`：

```php
define('DB_HOST', 'localhost');   // 通常不需要改
define('DB_USER', 'root');         // 通常不需要改
define('DB_PASS', '');             // 如果MySQL有密码，请修改
define('DB_NAME', 'ecommerce_db'); // 数据库名（SQL会自动创建）
```

### 步骤 3: 检查目录权限 (30秒)

确保 `assets/images/products/` 目录存在且可写。

如果不存在，系统会自动创建。如果是Linux/Mac，可能需要设置权限：

```bash
chmod -R 755 assets/images/products/
```

### 步骤 4: 访问网站 (30秒)

- **前端**: `http://localhost/ecmc/public/index.php`
- **后台**: `http://localhost/ecmc/admin/dashboard.php`

### 步骤 5: 登录测试 (1分钟)

**管理员登录:**
- 邮箱: `admin@example.com`
- 密码: `admin123`

**普通用户登录:**
- 邮箱: `user@example.com`
- 密码: `user123`

## 验证安装

访问以下页面确认一切正常：

- ✅ 首页: `http://localhost/ecmc/public/index.php`
- ✅ 商品列表: `http://localhost/ecmc/public/shop.php`
- ✅ 商品详情: 点击任意商品
- ✅ 购物车: `http://localhost/ecmc/public/cart.php`
- ✅ 用户登录: `http://localhost/ecmc/public/login.php`
- ✅ 管理员后台: `http://localhost/ecmc/admin/dashboard.php`

## 首次使用建议

### 1. 修改管理员密码

登录后台后，建议通过数据库直接修改管理员密码：

```sql
-- 新密码: mynewpassword123
UPDATE users 
SET password = '$2y$10$YOUR_HASHED_PASSWORD_HERE' 
WHERE email = 'admin@example.com';
```

或者使用PHP生成新密码哈希：

```php
<?php
echo password_hash('your_new_password', PASSWORD_DEFAULT);
?>
```

### 2. 添加真实商品

1. 登录管理员后台
2. 进入"商品管理"
3. 点击"添加商品"
4. 填写商品信息并上传图片

### 3. 测试购物流程

1. 注册一个新用户（或使用测试账号）
2. 浏览商品
3. 添加商品到购物车
4. 去结算并完成订单
5. 在个人中心查看订单

## 常见问题快速解决

### ❌ 无法连接数据库

**检查项:**
- MySQL服务是否启动？
- `config/db.php` 中的密码是否正确？
- 数据库 `ecommerce_db` 是否已创建？

### ❌ 图片无法上传

**检查项:**
- `assets/images/products/` 目录是否存在？
- 目录是否有写入权限？
- PHP的 `upload_max_filesize` 是否足够大？

### ❌ 页面显示空白

**检查项:**
- 查看浏览器控制台错误
- 查看PHP错误日志: `xampp/apache/logs/error.log`
- 确认所有文件都已正确上传

### ❌ 中文乱码

**检查项:**
- 数据库字符集是否为 `utf8mb4`？
- PHP文件是否保存为 UTF-8 编码？
- HTML页面是否设置了正确的字符集？

## 下一步

✅ 系统已安装并运行！

现在你可以：
- 📝 添加真实商品数据
- 🎨 自定义样式和布局
- 🔧 配置虚拟主机（可选）
- 📧 集成邮件通知功能
- 💳 集成支付接口
- 📊 添加数据统计分析

---

**提示**: 更多详细信息请查看 `README.md` 和 `INSTALL.md`

