# 默认页面配置说明

## 📄 默认页面已配置完成

现在你可以通过以下方式访问网站首页：

### 访问方式

1. **根目录访问**（最简单）
   ```
   http://localhost/ecmc/
   ```
   会自动加载 `index.php`，然后重定向到前端首页

2. **直接访问前端首页**
   ```
   http://localhost/ecmc/public/index.php
   ```

3. **管理员后台**
   ```
   http://localhost/ecmc/admin/
   ```
   或
   ```
   http://localhost/ecmc/admin/index.php
   ```

## 🔧 配置说明

### 根目录 `index.php`
- **位置**: `/ecmc/index.php`
- **功能**: 自动重定向到前端首页
- **作用**: 当访问根目录时，Apache 会优先加载此文件

### Apache 配置

#### 根目录 `.htaccess`
- 设置了 `DirectoryIndex index.php index.html`
- 配置了 URL 重写规则
- 启用了安全防护

#### 子目录 `.htaccess`
- `public/.htaccess` - 公共目录配置
- `admin/.htaccess` - 管理员目录配置

## 🎯 工作原理

1. 用户访问 `http://localhost/ecmc/`
2. Apache 查找默认文件，找到 `index.php`
3. `index.php` 执行，发送重定向响应
4. 浏览器自动跳转到 `http://localhost/ecmc/public/index.php`
5. 显示网站首页

## ⚙️ 自定义默认页面

如果你想直接显示首页内容而不重定向，可以修改根目录的 `index.php`：

### 方案一：直接包含（推荐）
```php
<?php
// 直接包含前端首页
require_once __DIR__ . '/public/index.php';
```

### 方案二：修改重定向路径
```php
<?php
// 重定向到其他页面
header('Location: /ecmc/public/shop.php');
exit;
```

## ✅ 验证配置

访问以下 URL 测试默认页面是否正常工作：

- ✅ `http://localhost/ecmc/` - 应自动跳转到首页
- ✅ `http://localhost/ecmc/public/` - 应显示首页
- ✅ `http://localhost/ecmc/admin/` - 应重定向到登录或仪表盘

## 🔍 故障排查

### 问题：访问根目录显示 404 错误

**解决方案：**
1. 检查 `index.php` 文件是否存在于根目录
2. 检查 Apache 的 `mod_rewrite` 模块是否启用
3. 检查 `.htaccess` 文件是否存在且可读

### 问题：访问根目录显示目录列表

**解决方案：**
1. 确认 `DirectoryIndex` 已在 `.htaccess` 中设置
2. 检查 `index.php` 文件是否存在
3. 确认文件权限正确（可读）

### 问题：重定向循环

**解决方案：**
- 检查 `index.php` 中的重定向路径是否正确
- 确保没有无限重定向循环

## 📝 注意事项

1. **虚拟主机配置**：如果使用虚拟主机，路径可能需要调整
2. **权限问题**：确保 `.htaccess` 文件有读取权限
3. **Apache 模块**：确保 `mod_rewrite` 模块已启用

## 🎉 完成

默认页面配置已完成！现在可以直接访问 `http://localhost/ecmc/` 使用网站。

---

**提示**: 如果遇到问题，请检查 Apache 错误日志：`xampp/apache/logs/error.log`

