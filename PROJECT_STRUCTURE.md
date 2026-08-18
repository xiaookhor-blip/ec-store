# 项目结构说明

## 完整目录结构

```
ecmc/
│
├── admin/                          # 管理员后台页面
│   ├── index.php                   # 管理员首页（重定向）
│   ├── dashboard.php               # 仪表盘（统计信息）
│   ├── products.php                # 商品管理列表
│   ├── product_add.php             # 添加商品
│   ├── product_edit.php            # 编辑商品
│   ├── categories.php              # 分类管理
│   ├── orders.php                  # 订单管理列表
│   ├── order_view.php              # 订单详情查看
│   └── logout.php                  # 管理员退出
│
├── assets/                         # 静态资源
│   ├── css/
│   │   ├── style.css              # 前端样式
│   │   └── admin.css              # 管理员样式
│   ├── js/
│   │   ├── main.js                # 主JavaScript文件
│   │   └── cart.js                # 购物车相关JS
│   └── images/
│       ├── products/               # 商品图片目录（需要写入权限）
│       └── README.md               # 图片目录说明
│
├── config/                         # 配置文件
│   ├── db.php                      # 数据库连接配置
│   └── paths.php                   # 路径配置（可选）
│
├── includes/                       # 公共包含文件
│   ├── functions.php               # 核心辅助函数
│   ├── header.php                  # 前端页面头部
│   ├── footer.php                  # 前端页面底部
│   ├── navbar.php                  # 前端导航栏
│   ├── admin_header.php            # 管理员页面头部
│   ├── admin_footer.php            # 管理员页面底部
│   └── admin_navbar.php            # 管理员导航栏
│
├── public/                         # 前端公共页面
│   ├── index.php                   # 首页
│   ├── shop.php                    # 商品列表/商城
│   ├── product.php                 # 商品详情
│   ├── cart.php                    # 购物车
│   ├── checkout.php                # 订单结算
│   ├── login.php                   # 用户登录
│   ├── register.php                # 用户注册
│   ├── logout.php                  # 用户退出
│   ├── profile.php                 # 个人中心
│   └── order_detail.php            # 订单详情
│
├── database.sql                    # 数据库结构脚本
├── .htaccess                       # Apache配置
├── .htaccess.products              # 商品图片目录配置（参考）
├── README.md                       # 项目说明文档
├── INSTALL.md                      # 安装指南
└── PROJECT_STRUCTURE.md            # 本文件（项目结构说明）
```

## 文件说明

### 核心文件

#### config/db.php
数据库连接配置文件。首次使用前必须修改数据库连接信息。

#### includes/functions.php
核心辅助函数库，包含：
- 用户认证函数（`isLoggedIn()`, `isAdmin()`, `requireLogin()`, `requireAdmin()`）
- 购物车函数（`getCart()`, `addToCart()`, `updateCartItem()`, `removeFromCart()`）
- 工具函数（`escape()`, `formatPrice()`, `uploadProductImage()`）

### 公共页面

#### public/index.php
网站首页，显示特色商品推荐。

#### public/shop.php
商品列表页面，支持：
- 分页显示
- 分类筛选
- 关键词搜索

#### public/product.php
商品详情页面，显示商品完整信息并提供"加入购物车"功能。

#### public/cart.php
购物车页面，可以：
- 查看购物车商品
- 修改商品数量
- 删除商品
- 前往结算

#### public/checkout.php
订单结算页面，用户需要登录才能访问。

#### public/profile.php
用户个人中心，包含：
- 个人信息管理
- 订单历史查看

### 管理员页面

#### admin/dashboard.php
管理员仪表盘，显示：
- 统计数据（用户数、商品数、订单数等）
- 最近订单列表

#### admin/products.php
商品管理页面，可以查看、添加、编辑、删除商品。

#### admin/categories.php
分类管理页面，可以管理商品分类。

#### admin/orders.php
订单管理页面，可以查看所有订单并按状态筛选。

#### admin/order_view.php
订单详情页面，可以查看订单详细信息并更新订单状态。

### 数据库表结构

1. **users** - 用户表
   - 存储用户信息（包括管理员）
   - 字段：id, name, email, password, address, phone, role, created_at

2. **categories** - 分类表
   - 商品分类信息
   - 字段：id, name, description, created_at

3. **products** - 商品表
   - 商品详细信息
   - 字段：id, category_id, name, description, price, stock, image, created_at

4. **orders** - 订单表
   - 订单基本信息
   - 字段：id, user_id, total_amount, status, shipping_address, shipping_phone, created_at

5. **order_items** - 订单项表
   - 订单中的商品明细
   - 字段：id, order_id, product_id, quantity, price

## 数据流

### 用户购物流程
1. 浏览商品（`index.php` / `shop.php`）
2. 查看商品详情（`product.php`）
3. 添加到购物车（Session存储）
4. 查看购物车（`cart.php`）
5. 结算订单（`checkout.php`，需登录）
6. 查看订单历史（`profile.php`）

### 管理员管理流程
1. 登录（`public/login.php`）
2. 进入仪表盘（`admin/dashboard.php`）
3. 管理商品（`admin/products.php`）
4. 管理分类（`admin/categories.php`）
5. 处理订单（`admin/orders.php`）

## 安全特性

1. **SQL注入防护** - 所有数据库查询使用预处理语句
2. **XSS防护** - 所有输出使用 `escape()` 函数转义
3. **密码加密** - 使用 `password_hash()` 和 `password_verify()`
4. **会话管理** - 使用 PHP Session 管理用户状态
5. **权限控制** - 管理员页面需要验证管理员权限
6. **文件上传验证** - 验证文件类型和大小

## 扩展建议

如需扩展功能，可以考虑：

1. **邮件通知** - 订单确认邮件
2. **支付集成** - 集成支付宝、微信支付等
3. **商品评价** - 用户评价和评分功能
4. **优惠券系统** - 促销和优惠券
5. **库存预警** - 低库存提醒
6. **数据统计** - 更详细的销售统计
7. **多图片上传** - 商品多图片展示
8. **搜索增强** - 全文搜索功能
9. **推荐系统** - 商品推荐算法
10. **移动端适配** - 响应式设计优化

---

**注意**: 这是一个基础版本的电商系统，适合学习和中小型项目。生产环境使用前请进行充分的安全测试和性能优化。

