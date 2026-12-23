CREATE DATABASE IF NOT EXISTS myshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE myshop;
SET NAMES utf8mb4;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(150) UNIQUE,
  description TEXT,
  image VARCHAR(255),
  status TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE brands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(150) UNIQUE,
  description TEXT,
  image VARCHAR(255),
  status TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  brand_id INT,
  sku VARCHAR(50) UNIQUE,
  name VARCHAR(200) NOT NULL,
  slug VARCHAR(250) UNIQUE,
  price DECIMAL(12,2) NOT NULL DEFAULT 0,
  sale_price DECIMAL(12,2),
  quantity INT NOT NULL DEFAULT 0,
  image VARCHAR(255),
  description TEXT,
  is_featured TINYINT NOT NULL DEFAULT 0,
  status TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (brand_id) REFERENCES brands(id)
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fullname VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address VARCHAR(255),
  avatar VARCHAR(255),
  role VARCHAR(20) NOT NULL DEFAULT 'customer',
  status TINYINT NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO categories (id, name, slug) VALUES
(1, 'Chuột máy tính', 'chuot-may-tinh'),
(2, 'Bàn phím', 'ban-phim'),
(3, 'Màn hình', 'man-hinh'),
(4, 'Tai nghe', 'tai-nghe'),
(5, 'Phụ kiện laptop', 'phu-kien-laptop');

INSERT INTO brands (id, name, slug) VALUES
(1, 'Logitech', 'logitech'),
(2, 'Razer', 'razer'),
(3, 'Asus', 'asus'),
(4, 'Dell', 'dell'),
(5, 'HyperX', 'hyperx');

INSERT INTO products (category_id, brand_id, sku, name, slug, price, quantity, is_featured) VALUES
(1, 1, 'SP001', 'Chuột Logitech G102', 'sp001', 400000, 11, 1),
(1, 1, 'SP002', 'Chuột Logitech M331', 'sp002', 350000, 12, 0),
(1, 2, 'SP003', 'Chuột Razer DeathAdder Essential', 'sp003', 500000, 13, 0),
(1, 3, 'SP004', 'Chuột Asus TUF M3', 'sp004', 390000, 14, 0),
(2, 1, 'SP005', 'Bàn phím Logitech K380', 'sp005', 750000, 15, 1),
(2, 2, 'SP006', 'Bàn phím Razer BlackWidow V3', 'sp006', 2200000, 16, 0),
(2, 3, 'SP007', 'Bàn phím Asus TUF K1', 'sp007', 900000, 17, 0),
(2, 5, 'SP008', 'Bàn phím HyperX Alloy Origins', 'sp008', 2000000, 18, 0),
(3, 4, 'SP009', 'Màn hình Dell P2422H', 'sp009', 4200000, 19, 1),
(3, 4, 'SP010', 'Màn hình Dell S2721DGF', 'sp010', 7500000, 20, 0),
(3, 3, 'SP011', 'Màn hình Asus VA24EHE', 'sp011', 2600000, 21, 0),
(3, 3, 'SP012', 'Màn hình Asus TUF VG249Q', 'sp012', 3900000, 22, 0),
(4, 5, 'SP013', 'Tai nghe HyperX Cloud II', 'sp013', 1900000, 23, 1),
(4, 5, 'SP014', 'Tai nghe HyperX Cloud Stinger', 'sp014', 900000, 24, 0),
(4, 2, 'SP015', 'Tai nghe Razer Kraken X', 'sp015', 1100000, 25, 0),
(4, 1, 'SP016', 'Tai nghe Logitech G435', 'sp016', 1500000, 26, 0),
(5, 4, 'SP017', 'Balo Dell Pro 15', 'sp017', 800000, 27, 1),
(5, 4, 'SP018', 'Sạc Dell 65W Type-C', 'sp018', 850000, 28, 0),
(5, 3, 'SP019', 'Đế tản nhiệt Asus ROG', 'sp019', 1200000, 29, 0),
(5, 1, 'SP020', 'Webcam Logitech C920', 'sp020', 1700000, 30, 0);

INSERT INTO users (fullname, username, email, password_hash, role) VALUES
('Quản trị viên', 'admin', 'admin@myshop.test', '$2y$10$I.Lflt/1.IQtUmjFBy/WGOC8aAOxi1XsKmSgeGs1/QoKLgsxKwWxS', 'admin'),
('Nhân viên', 'staff', 'staff@myshop.test', '$2y$10$6sqfVIcvPM069cIEWkxs.uTUxk1xmgS0SiXO1a1nvfvBpkgpqf8BG', 'staff'),
('Khách hàng', 'customer', 'customer@myshop.test', '$2y$10$1GTOX5rBD1VjZOoA6Lop2u7UC9EpdcxckJxYaOWHUxxy0vDxVwZ8u', 'customer');
