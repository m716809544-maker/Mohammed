CREATE DATABASE IF NOT EXISTS mohammed_store_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE mohammed_store_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL,
  account_type ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(120) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  coupon_discount DECIMAL(10,2) NOT NULL DEFAULT 0,
  remaining_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO users (username, password, account_type) VALUES
('admin', 'admin123', 'admin'),
('user', 'user123', 'enduser');

INSERT INTO products (product_name, price, coupon_discount, remaining_amount, image) VALUES
('سماعات لاسلكية', 200, 100, 100, NULL),
('ساعة ذكية', 500, 100, 400, NULL),
('لوحة مفاتيح ميكانيكية', 200, 100, 100, NULL),
('حامل هاتف معدني', 100, 100, 0, NULL);
