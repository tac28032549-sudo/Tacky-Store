-- =============================================
-- TopupStor Database
-- เว็บเติมเกมออนไลน์
-- =============================================

CREATE DATABASE IF NOT EXISTS topupstor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE topupstor;

-- ตาราง users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    balance DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ตาราง admins
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ตาราง products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_slug VARCHAR(50) NOT NULL,
    game_name VARCHAR(100) NOT NULL,
    package_name VARCHAR(100) NOT NULL,
    amount INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ตาราง orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    game_uid VARCHAR(100) NOT NULL,
    status ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =============================================
-- Seed Data
-- =============================================

-- Admin default (password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$s48WDxqqpZngAvXzeyVWzuQek9.8vqyPMjfQ96hTXFFSMPLSe5uDe');

-- Free Fire Diamonds
INSERT INTO products (game_slug, game_name, package_name, amount, price, sort_order) VALUES
('freefire', 'Garena Free Fire', '100 Diamonds', 100, 34.00, 1),
('freefire', 'Garena Free Fire', '210 Diamonds', 210, 68.00, 2),
('freefire', 'Garena Free Fire', '530 Diamonds', 530, 170.00, 3),
('freefire', 'Garena Free Fire', '1,060 Diamonds', 1060, 340.00, 4),
('freefire', 'Garena Free Fire', '2,180 Diamonds', 2180, 680.00, 5),
('freefire', 'Garena Free Fire', '5,600 Diamonds', 5600, 1700.00, 6);

-- RoV Coupons
INSERT INTO products (game_slug, game_name, package_name, amount, price, sort_order) VALUES
('rov', 'Garena RoV', '11 คูปอง', 11, 10.00, 1),
('rov', 'Garena RoV', '24 คูปอง', 24, 20.00, 2),
('rov', 'Garena RoV', '60 คูปอง', 60, 50.00, 3),
('rov', 'Garena RoV', '110 คูปอง', 110, 100.00, 4),
('rov', 'Garena RoV', '185 คูปอง', 185, 150.00, 5),
('rov', 'Garena RoV', '370 คูปอง', 370, 300.00, 6),
('rov', 'Garena RoV', '620 คูปอง', 620, 500.00, 7),
('rov', 'Garena RoV', '1,240 คูปอง', 1240, 1000.00, 8);

-- PUBG Mobile UC
INSERT INTO products (game_slug, game_name, package_name, amount, price, sort_order) VALUES
('pubg', 'PUBG Mobile', '60 UC', 60, 33.00, 1),
('pubg', 'PUBG Mobile', '325 UC', 325, 165.00, 2),
('pubg', 'PUBG Mobile', '660 UC', 660, 330.00, 3),
('pubg', 'PUBG Mobile', '1,500 UC', 1500, 790.00, 4),
('pubg', 'PUBG Mobile', '3,000 UC', 3000, 1580.00, 5),
('pubg', 'PUBG Mobile', '6,000 UC', 6000, 3160.00, 6);
