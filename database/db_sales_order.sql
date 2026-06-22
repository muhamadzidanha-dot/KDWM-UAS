-- =============================================================
--  Sales Order System — PT Maju Jaya
--  Database   : db_sales_order
--  Dibuat      : 2025
--  Deskripsi  : Schema lengkap + data awal (seed)
-- =============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ─── Buat & pilih database ───────────────────────────────────
CREATE DATABASE IF NOT EXISTS `db_sales_order`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE `db_sales_order`;

-- ─────────────────────────────────────────────────────────────
-- Tabel: users
-- Menyimpan data akun (admin / sales / manager)
-- ─────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)    NOT NULL,
  `email`      VARCHAR(150)    NOT NULL UNIQUE,
  `password`   VARCHAR(255)    NOT NULL COMMENT 'bcrypt hash',
  `role`       ENUM('admin','sales','manager') NOT NULL DEFAULT 'sales',
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────────────────────
-- Tabel: products
-- ─────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `product_code` VARCHAR(20)     NOT NULL UNIQUE,
  `product_name` VARCHAR(150)    NOT NULL,
  `price`        DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `stock`        INT             NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────────────────────
-- Tabel: customers
-- ─────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(150)  NOT NULL,
  `address`       TEXT          NOT NULL,
  `phone`         VARCHAR(20)   NOT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────────────────────
-- Tabel: sales_orders
-- ─────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `sales_orders`;
CREATE TABLE `sales_orders` (
  `id`          INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `customer_id` INT UNSIGNED   NOT NULL,
  `sales_id`    INT UNSIGNED   NOT NULL,
  `order_date`  DATE           NOT NULL,
  `total`       DECIMAL(15,2)  NOT NULL DEFAULT 0,
  `status`      ENUM('draft','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
  `created_at`  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`sales_id`)    REFERENCES `users`(`id`)     ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─────────────────────────────────────────────────────────────
-- Tabel: sales_order_details
-- ─────────────────────────────────────────────────────────────
DROP TABLE IF EXISTS `sales_order_details`;
CREATE TABLE `sales_order_details` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `sales_order_id` INT UNSIGNED  NOT NULL,
  `product_id`     INT UNSIGNED  NOT NULL,
  `qty`            INT           NOT NULL DEFAULT 1,
  `subtotal`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)     REFERENCES `products`(`id`)     ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- DATA AWAL (SEED)
-- =============================================================

-- ─── Users ───────────────────────────────────────────────────
-- Password semua akun: sesuai kolom komentar (sudah di-hash bcrypt)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
-- password: admin123
('Administrator',  'admin@ptmajujaya.id',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
-- password: sales123
('Budi Santoso',   'budi@ptmajujaya.id',    '$2y$10$TKh8H1.PfuA2iLXPMBFWouu82QIAfm0SdtpA4p2kx0nEJ7Fx/pKK2', 'sales'),
-- password: sales123
('Citra Dewi',     'citra@ptmajujaya.id',   '$2y$10$TKh8H1.PfuA2iLXPMBFWouu82QIAfm0SdtpA4p2kx0nEJ7Fx/pKK2', 'sales'),
-- password: manager123
('Eko Prasetyo',   'manager@ptmajujaya.id', '$2y$10$N2Gkf3jSXHG3MHLP.yH73OhUnJoRTi8dGhPJSMjYUGI0pBkBZuKS', 'manager');

-- ─── Products ────────────────────────────────────────────────
INSERT INTO `products` (`product_code`, `product_name`, `price`, `stock`) VALUES
('ELEC-001', 'Laptop ASUS VivoBook 14',        8500000,  15),
('ELEC-002', 'Laptop Lenovo IdeaPad Slim 5',   9200000,  12),
('ELEC-003', 'Monitor LG UltraWide 27"',       4750000,  20),
('ELEC-004', 'Keyboard Mechanical Logitech G',  950000,  35),
('ELEC-005', 'Mouse Wireless Logitech MX',      650000,  40),
('ELEC-006', 'Headset Sony WH-1000XM5',        4200000,  18),
('ELEC-007', 'Webcam Logitech C920',           1350000,  25),
('ELEC-008', 'SSD External Samsung T7 1TB',    1850000,  30),
('ELEC-009', 'Printer Canon PIXMA G3020',      1650000,  10),
('ELEC-010', 'UPS APC Back-UPS 650VA',         1200000,  22);

-- ─── Customers ───────────────────────────────────────────────
INSERT INTO `customers` (`customer_name`, `address`, `phone`) VALUES
('PT Sukses Abadi',        'Jl. Sudirman No. 45, Jakarta Pusat',       '021-5551234'),
('CV Mitra Teknologi',     'Jl. Gatot Subroto No. 12, Jakarta Selatan','021-5557890'),
('PT Berkah Elektronik',   'Jl. Veteran No. 88, Bandung',              '022-4441111'),
('UD Sumber Rezeki',       'Jl. Malioboro No. 20, Yogyakarta',         '0274-332211'),
('PT Nusa Digital',        'Jl. Ahmad Yani No. 55, Surabaya',          '031-8887766'),
('CV Karya Inovasi',       'Jl. Pemuda No. 100, Semarang',             '024-3334455'),
('PT Global Solusi',       'Jl. Asia Afrika No. 30, Bandung',          '022-7778899'),
('Toko Elektronik Jaya',   'Jl. Raya Bogor No. 77, Depok',             '021-8765432');

-- ─── Sales Orders ────────────────────────────────────────────
INSERT INTO `sales_orders` (`customer_id`, `sales_id`, `order_date`, `total`, `status`) VALUES
(1, 2, '2025-05-01', 19450000, 'selesai'),
(2, 2, '2025-05-08', 10800000, 'dikirim'),
(3, 3, '2025-05-10',  9150000, 'selesai'),
(4, 2, '2025-05-15',  1900000, 'draft'),
(5, 3, '2025-05-20',  6050000, 'dikirim'),
(6, 2, '2025-06-01',  4200000, 'draft'),
(7, 3, '2025-06-03', 12700000, 'selesai'),
(8, 2, '2025-06-05',  3700000, 'dibatalkan');

-- ─── Sales Order Details ─────────────────────────────────────
INSERT INTO `sales_order_details` (`sales_order_id`, `product_id`, `qty`, `subtotal`) VALUES
-- Order #1
(1, 1, 1,  8500000),
(1, 2, 1,  9200000),
(1, 5, 2,  1300000),
(1, 4, 1,   450000),
-- Order #2
(2, 2, 1,  9200000),
(2, 8, 1,  1600000),
-- Order #3
(3, 3, 1,  4750000),
(3, 6, 1,  4200000),
(3, 7, 1,   200000),
-- Order #4
(4, 5, 1,   650000),
(4, 4, 1,   950000),
(4, 8, 1,   300000),
-- Order #5
(5, 3, 1,  4750000),
(5, 6, 1,   300000),
(5, 9, 1,  1000000),
-- Order #6
(6, 6, 1,  4200000),
-- Order #7
(7, 1, 1,  8500000),
(7, 3, 1,  4200000),
-- Order #8 (dibatalkan - stok sudah dikembalikan)
(8, 9, 1,  1650000),
(8, 10,1,  1200000),
(8, 7, 1,   850000);
