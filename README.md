🛒 EC Store — E-Commerce Web System

A full-featured online shopping platform built with **PHP, MySQL, HTML5, CSS3, and JavaScript**. Customers browse products, manage a cart, and check out; admins manage products, categories, orders, and users from a dedicated dashboard.

---

## ✨ Features

### 🧑‍💻 Customer Side
Register/login, browse and search products, filter by category, view product details, manage a session-based shopping cart, check out, and view order history and profile.

### 🛠️ Admin Dashboard
Login-protected admin area with a stats dashboard (users, products, orders, revenue), full product management (add/edit/delete + image upload), category management, and order management with status updates.

### 🔒 Security
Passwords hashed with `password_hash()`, prepared statements against SQL injection, output escaping against XSS, and session-based access control separating admin and customer areas.

---

## 🏗️ Tech Stack

| Category | Technology |
|---|---|
| 💻 Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| 🔙 Backend | PHP 7.4+ |
| 🗄️ Database | MySQL 8.0+ / MariaDB |
| 🖼️ Image Uploads | Native PHP file handling → `assets/images/products/` |
| 🏠 Local Server | XAMPP (Apache + MySQL) |

---

## 📁 Project Structure

```
ecmc/
├── index.php                  # Redirects to public/
├── config/
│   ├── db.php                 # Database connection settings
│   └── paths.php              # Path configuration
├── includes/
│   ├── header.php / footer.php / navbar.php        # Customer layout
│   ├── admin_header.php / admin_footer.php / admin_navbar.php  # Admin layout
│   └── functions.php          # Shared helper functions (auth, cart, etc.)
├── public/                    # Customer-facing pages
│   ├── index.php               # Homepage
│   ├── shop.php                 # Product listing + search/filter
│   ├── product.php              # Product detail page
│   ├── cart.php                 # Shopping cart
│   ├── checkout.php             # Order checkout
│   ├── login.php / register.php / logout.php
│   ├── profile.php              # Customer account center
│   └── order_detail.php         # Order history detail
├── admin/                     # Admin dashboard
│   ├── index.php / dashboard.php
│   ├── products.php / product_add.php / product_edit.php
│   ├── categories.php
│   ├── orders.php / order_view.php
│   ├── users.php / user_view.php
│   └── logout.php
├── assets/
│   ├── css/                    # style.css, admin.css, page-styles.css
│   ├── js/                     # main.js, cart.js
│   └── images/products/        # Uploaded product images
└── database.sql                # Full schema + demo seed data
```

---

## ⬇️ Download & Run on Localhost

1. **Download this project from GitHub:**
   Code → Download ZIP, or clone:
   ```bash
   git clone https://github.com/xiaookhor-blip/ec-store.git
   ```
2. **Put the folder into XAMPP:**
   ```
   C:\xampp\htdocs\ecmc\
   ```
3. **Open XAMPP Control Panel** and start **Apache** and **MySQL**.
4. **Import the database:**
   - Open phpMyAdmin → create a database → import `database.sql`
   - Or via command line:
     ```bash
     mysql -u root -p < database.sql
     ```
5. **Set your database credentials** in `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ecommerce_db');
   ```
6. **Make sure the upload folder is writable:**
   ```bash
   chmod -R 755 assets/images/products/
   ```
7. **Open the app:**
   ```
   http://localhost/ecmc/public/index.php
   ```
   Admin dashboard: `http://localhost/ecmc/admin/dashboard.php`

> ⚠️ On shared hosting (e.g. cPanel), create the database first, import `database.sql` through phpMyAdmin, then update `config/db.php` with your host's DB credentials instead of localhost.

**Demo accounts** (seeded by `database.sql`):

| Role | Email | Password |
|---|---|---|
| Admin | `admin@example.com` | `admin123` |
| Customer | `user@example.com` | `user123` |

⚠️ Change these before using the system beyond local testing.

---

## 🚀 How to Use the System

### 1) Customer — shop and check out
1. Register a new account or log in with the demo customer account.
2. Browse **Shop**, filter by category or search, and open a product for details.
3. Add items to the cart, adjust quantities, then **Checkout**.
4. View past orders and account info from **Profile**.

### 2) Admin — manage the store
1. Log in as **admin**.
2. **Products** → add/edit/delete products, including image upload and stock quantity.
3. **Categories** → organize products into categories.
4. **Orders** → review incoming orders and update their status.
5. **Dashboard** → check totals for users, products, orders, and revenue at a glance.

---

## 🔗 Demo / Links

| Resource | Link |
|---|---|
| 💻 Local (XAMPP) | `http://localhost/ecmc/public/index.php` |
| 📦 GitHub Repository | [xiaookhor-blip/ec-store](https://github.com/xiaookhor-blip/ec-store) |

---

## ✅ Quick Test Plan

- [ ] Import `database.sql`, then log in as `admin@example.com` / `admin123`
- [ ] Add a product with an image, assign it a category
- [ ] Log in as `user@example.com` / `user123`, add that product to the cart
- [ ] Complete checkout and confirm the order appears in order history
- [ ] Back in admin, open **Orders** and update the order status
- [ ] Confirm the dashboard stats update accordingly

---

## 📄 License / Copyright

Copyright © 2026 KhorHC. All Rights Reserved.
