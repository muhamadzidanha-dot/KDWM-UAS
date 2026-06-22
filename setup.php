#!/usr/bin/env php
<?php

/**
 * =============================================================
 *  SETUP SCRIPT — Sales Order System PT Maju Jaya
 * =============================================================
 *  Jalankan SEKALI dari terminal:
 *  $ php setup.php
 *
 *  Script ini akan:
 *  1. Membuat database & tabel
 *  2. Memasukkan data awal dengan password bcrypt yang benar
 * =============================================================
 */

define('ROOT_PATH', __DIR__);
require_once ROOT_PATH . '/config/config.php';

echo "\n";
echo "╔══════════════════════════════════════════════════╗\n";
echo "║       Sales Order System — Setup Script          ║\n";
echo "╚══════════════════════════════════════════════════╝\n\n";

// ─── Koneksi ke MySQL (tanpa pilih database dulu) ──────────
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✅ Koneksi ke MySQL berhasil.\n";
} catch (PDOException $e) {
    echo "❌ Gagal koneksi MySQL: " . $e->getMessage() . "\n";
    echo "   → Pastikan MySQL berjalan dan kredensial di config/config.php benar.\n";
    exit(1);
}

// ─── Buat database ─────────────────────────────────────────
$pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`
            DEFAULT CHARACTER SET utf8mb4
            DEFAULT COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `" . DB_NAME . "`");
echo "✅ Database `" . DB_NAME . "` siap.\n";

// ─── Buat tabel ────────────────────────────────────────────
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

$pdo->exec("CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100)    NOT NULL,
  `email`      VARCHAR(150)    NOT NULL UNIQUE,
  `password`   VARCHAR(255)    NOT NULL,
  `role`       ENUM('admin','sales','manager') NOT NULL DEFAULT 'sales',
  `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
  `id`           INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `product_code` VARCHAR(20)     NOT NULL UNIQUE,
  `product_name` VARCHAR(150)    NOT NULL,
  `price`        DECIMAL(15,2)   NOT NULL DEFAULT 0,
  `stock`        INT             NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS `customers` (
  `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(150)  NOT NULL,
  `address`       TEXT          NOT NULL,
  `phone`         VARCHAR(20)   NOT NULL,
  `created_at`    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS `sales_orders` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS `sales_order_details` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `sales_order_id` INT UNSIGNED  NOT NULL,
  `product_id`     INT UNSIGNED  NOT NULL,
  `qty`            INT           NOT NULL DEFAULT 1,
  `subtotal`       DECIMAL(15,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`)     REFERENCES `products`(`id`)     ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "✅ Semua tabel berhasil dibuat.\n";

// ─── Cek apakah sudah ada data user ────────────────────────
$count = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if ($count > 0) {
    echo "\n⚠️  Data sudah ada ($count user). Skip seed data.\n";
    echo "   Hapus data lama atau jalankan: DROP DATABASE " . DB_NAME . ";\n";
    goto done;
}

// ─── Seed data users (dengan password bcrypt benar) ────────
$users = [
    ['Administrator', 'admin@ptmajujaya.id',   'admin123',   'admin'],
    ['Budi Santoso',  'budi@ptmajujaya.id',    'sales123',   'sales'],
    ['Citra Dewi',    'citra@ptmajujaya.id',   'sales123',   'sales'],
    ['Eko Prasetyo',  'manager@ptmajujaya.id', 'manager123', 'manager'],
];

$stmtUser = $pdo->prepare(
    "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)"
);
foreach ($users as [$name, $email, $password, $role]) {
    $stmtUser->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => password_hash($password, PASSWORD_BCRYPT),
        ':role'     => $role,
    ]);
}
echo "✅ 4 user berhasil dibuat.\n";

// ─── Seed products ─────────────────────────────────────────
$products = [
    ['ELEC-001', 'Laptop ASUS VivoBook 14',        8500000, 15],
    ['ELEC-002', 'Laptop Lenovo IdeaPad Slim 5',   9200000, 12],
    ['ELEC-003', 'Monitor LG UltraWide 27"',       4750000, 20],
    ['ELEC-004', 'Keyboard Mechanical Logitech G',  950000, 35],
    ['ELEC-005', 'Mouse Wireless Logitech MX',      650000, 40],
    ['ELEC-006', 'Headset Sony WH-1000XM5',        4200000, 18],
    ['ELEC-007', 'Webcam Logitech C920',           1350000, 25],
    ['ELEC-008', 'SSD External Samsung T7 1TB',    1850000, 30],
    ['ELEC-009', 'Printer Canon PIXMA G3020',      1650000, 10],
    ['ELEC-010', 'UPS APC Back-UPS 650VA',         1200000, 22],
];

$stmtProd = $pdo->prepare(
    "INSERT INTO products (product_code, product_name, price, stock) VALUES (:code, :name, :price, :stock)"
);
foreach ($products as [$code, $name, $price, $stock]) {
    $stmtProd->execute([':code' => $code, ':name' => $name, ':price' => $price, ':stock' => $stock]);
}
echo "✅ 10 produk berhasil dibuat.\n";

// ─── Seed customers ────────────────────────────────────────
$customers = [
    ['PT Sukses Abadi',      'Jl. Sudirman No. 45, Jakarta Pusat',        '021-5551234'],
    ['CV Mitra Teknologi',   'Jl. Gatot Subroto No. 12, Jakarta Selatan', '021-5557890'],
    ['PT Berkah Elektronik', 'Jl. Veteran No. 88, Bandung',               '022-4441111'],
    ['UD Sumber Rezeki',     'Jl. Malioboro No. 20, Yogyakarta',          '0274-332211'],
    ['PT Nusa Digital',      'Jl. Ahmad Yani No. 55, Surabaya',           '031-8887766'],
    ['CV Karya Inovasi',     'Jl. Pemuda No. 100, Semarang',              '024-3334455'],
    ['PT Global Solusi',     'Jl. Asia Afrika No. 30, Bandung',           '022-7778899'],
    ['Toko Elektronik Jaya', 'Jl. Raya Bogor No. 77, Depok',             '021-8765432'],
];

$stmtCust = $pdo->prepare(
    "INSERT INTO customers (customer_name, address, phone) VALUES (:name, :address, :phone)"
);
foreach ($customers as [$name, $address, $phone]) {
    $stmtCust->execute([':name' => $name, ':address' => $address, ':phone' => $phone]);
}
echo "✅ 8 customer berhasil dibuat.\n";

// ─── Seed sales orders ─────────────────────────────────────
$orders = [
    [1, 2, '2025-05-01', 19450000, 'selesai'],
    [2, 2, '2025-05-08', 10800000, 'dikirim'],
    [3, 3, '2025-05-10',  9150000, 'selesai'],
    [4, 2, '2025-05-15',  1900000, 'draft'],
    [5, 3, '2025-05-20',  6050000, 'dikirim'],
    [6, 2, '2025-06-01',  4200000, 'draft'],
    [7, 3, '2025-06-03', 12700000, 'selesai'],
    [8, 2, '2025-06-05',  3700000, 'dibatalkan'],
];

$stmtOrder = $pdo->prepare(
    "INSERT INTO sales_orders (customer_id, sales_id, order_date, total, status) VALUES (:c, :s, :d, :t, :st)"
);
foreach ($orders as [$c, $s, $d, $t, $st]) {
    $stmtOrder->execute([':c' => $c, ':s' => $s, ':d' => $d, ':t' => $t, ':st' => $st]);
}
echo "✅ 8 sales order berhasil dibuat.\n";

// ─── Seed order details ────────────────────────────────────
$details = [
    [1,1,1,8500000],[1,2,1,9200000],[1,5,2,1300000],[1,4,1,450000],
    [2,2,1,9200000],[2,8,1,1600000],
    [3,3,1,4750000],[3,6,1,4200000],[3,7,1,200000],
    [4,5,1,650000],[4,4,1,950000],[4,8,1,300000],
    [5,3,1,4750000],[5,6,1,300000],[5,9,1,1000000],
    [6,6,1,4200000],
    [7,1,1,8500000],[7,3,1,4200000],
    [8,9,1,1650000],[8,10,1,1200000],[8,7,1,850000],
];

$stmtDet = $pdo->prepare(
    "INSERT INTO sales_order_details (sales_order_id, product_id, qty, subtotal) VALUES (:o, :p, :q, :s)"
);
foreach ($details as [$o, $p, $q, $s]) {
    $stmtDet->execute([':o' => $o, ':p' => $p, ':q' => $q, ':s' => $s]);
}
echo "✅ Detail order berhasil dibuat.\n";

done:
echo "\n";
echo "╔══════════════════════════════════════════════════╗\n";
echo "║            ✅  SETUP SELESAI!                    ║\n";
echo "╠══════════════════════════════════════════════════╣\n";
echo "║  Akses: http://localhost/sales-order/public      ║\n";
echo "║                                                  ║\n";
echo "║  Login Demo:                                     ║\n";
echo "║  admin@ptmajujaya.id    → admin123    (Admin)    ║\n";
echo "║  budi@ptmajujaya.id     → sales123   (Sales)    ║\n";
echo "║  manager@ptmajujaya.id  → manager123 (Manager)  ║\n";
echo "╚══════════════════════════════════════════════════╝\n\n";
