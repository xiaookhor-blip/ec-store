

-- ====================================
-- TABLE: users
-- ====================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: categories
-- ====================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: products
-- ====================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_category (category_id),
    INDEX idx_name (name),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: orders
-- ====================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'paid', 'shipped', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    shipping_phone VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- TABLE: order_items
-- ====================================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ====================================
-- SEED DATA
-- ====================================

-- Insert admin user (password: admin123)
-- Password hash generated using: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@example.com', '$2y$10$dHVLZdU7tgF5Vs3vr3.5AO2xtVQUamxGXeQ5SJm4zQxaHGarcxMle', 'admin');

-- Insert regular user (password: user123)
INSERT INTO users (name, email, password, address, phone, role) VALUES
('User One', 'user@example.com', '$2y$10$kGYUYleS4Zdh1D7U8nvM1.QQ5OhGgydaKXKOsJMjWvFmsPf4vI.Z.', '123 Main Street', '13800138000', 'user'),
('User Two', 'lisi@example.com', '$2y$10$kGYUYleS4Zdh1D7U8nvM1.QQ5OhGgydaKXKOsJMjWvFmsPf4vI.Z.', '456 Second Street', '13900139000', 'user');

-- Insert categories
INSERT INTO categories (name, description) VALUES
('电子产品', '手机、电脑、平板等电子设备'),
('服装', '男装、女装、童装等'),
('家居用品', '家具、装饰品、生活用品'),
('图书', '各类图书、杂志、电子书'),
('运动用品', '运动器材、健身用品');

-- Insert products
INSERT INTO products (category_id, name, description, price, stock, image) VALUES
-- 电子产品
(1, '智能手机', '最新款智能手机，128GB存储，高清摄像头', 2999.00, 50, 'product1.jpg'),
(1, '笔记本电脑', '高性能笔记本电脑，16GB内存，512GB SSD', 5999.00, 30, 'product2.jpg'),
(1, '无线耳机', '蓝牙无线耳机，降噪功能，长续航', 399.00, 100, 'product3.jpg'),
(1, '智能手表', '运动智能手表，健康监测，GPS定位', 1299.00, 60, 'product4.jpg'),

-- 服装
(2, '休闲T恤', '纯棉材质，舒适透气，多色可选', 89.00, 200, 'product5.jpg'),
(2, '牛仔裤', '经典款式，弹性面料，修身版型', 199.00, 150, 'product6.jpg'),
(2, '运动鞋', '轻便运动鞋，减震设计，适合跑步', 299.00, 120, 'product7.jpg'),

-- 家居用品
(3, '床上四件套', '纯棉材质，舒适柔软，多款图案', 299.00, 80, 'product8.jpg'),
(3, '台灯', 'LED护眼台灯，可调光，节能环保', 159.00, 90, 'product9.jpg'),
(3, '收纳盒', '塑料收纳盒，透明设计，多种规格', 49.00, 200, 'product10.jpg'),

-- 图书
(4, '编程入门', '适合初学者的编程教材', 59.00, 100, 'product11.jpg'),
(4, '文学小说', '经典文学作品集', 39.00, 150, 'product12.jpg'),

-- 运动用品
(5, '瑜伽垫', '防滑瑜伽垫，加厚设计', 89.00, 70, 'product13.jpg'),
(5, '哑铃', '可调节重量哑铃，适合家庭健身', 299.00, 40, 'product14.jpg'),
(5, '跑步机', '家用跑步机，可折叠设计', 2999.00, 15, 'product15.jpg');

-- Note: 
-- Default admin credentials: admin@example.com / admin123
-- Default user credentials: user@example.com / user123
-- Note: In production, change these default passwords immediately!

