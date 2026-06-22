<?php
/**
 * INSTALLER — Sales Order System
 * Akses langsung: http://localhost/sales-order/public/install.php
 * File ini STANDALONE - tidak butuh mod_rewrite, tidak lewat router.
 */

// ── Konfigurasi DB (sesuaikan jika berbeda) ──────────────────
$DB_HOST    = 'localhost';
$DB_NAME    = 'db_sales_order';
$DB_USER    = 'root';
$DB_PASS    = '';           // kosong = default XAMPP
$DB_CHARSET = 'utf8mb4';
$APP_URL    = 'http://localhost/sales-order/public';
// ─────────────────────────────────────────────────────────────

$logs   = [];
$status = 'idle';

if (isset($_POST['install'])) {
    try {
        // 1. Koneksi tanpa pilih DB dulu
        $pdo = new PDO(
            "mysql:host={$DB_HOST};charset={$DB_CHARSET}",
            $DB_USER, $DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $logs[] = ['ok', "✅ Koneksi MySQL berhasil ke host <b>{$DB_HOST}</b>"];

        // 2. Buat database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$DB_NAME}`
                    DEFAULT CHARACTER SET {$DB_CHARSET}
                    DEFAULT COLLATE {$DB_CHARSET}_unicode_ci");
        $pdo->exec("USE `{$DB_NAME}`");
        $logs[] = ['ok', "✅ Database <code>{$DB_NAME}</code> siap"];

        // 3. Drop & buat tabel bersih
        $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
        $pdo->exec("DROP TABLE IF EXISTS sales_order_details");
        $pdo->exec("DROP TABLE IF EXISTS sales_orders");
        $pdo->exec("DROP TABLE IF EXISTS products");
        $pdo->exec("DROP TABLE IF EXISTS customers");
        $pdo->exec("DROP TABLE IF EXISTS users");

        $pdo->exec("CREATE TABLE `users` (
            `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name`       VARCHAR(100) NOT NULL,
            `email`      VARCHAR(150) NOT NULL,
            `password`   VARCHAR(255) NOT NULL,
            `role`       ENUM('admin','sales','manager') NOT NULL DEFAULT 'sales',
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `email` (`email`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$DB_CHARSET}");

        $pdo->exec("CREATE TABLE `products` (
            `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `product_code` VARCHAR(20)  NOT NULL,
            `product_name` VARCHAR(150) NOT NULL,
            `price`        DECIMAL(15,2) NOT NULL DEFAULT 0,
            `stock`        INT NOT NULL DEFAULT 0,
            `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `product_code` (`product_code`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$DB_CHARSET}");

        $pdo->exec("CREATE TABLE `customers` (
            `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `customer_name` VARCHAR(150) NOT NULL,
            `address`       TEXT NOT NULL,
            `phone`         VARCHAR(20)  NOT NULL,
            `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET={$DB_CHARSET}");

        $pdo->exec("CREATE TABLE `sales_orders` (
            `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `customer_id` INT UNSIGNED NOT NULL,
            `sales_id`    INT UNSIGNED NOT NULL,
            `order_date`  DATE NOT NULL,
            `total`       DECIMAL(15,2) NOT NULL DEFAULT 0,
            `status`      ENUM('draft','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'draft',
            `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE RESTRICT,
            FOREIGN KEY (`sales_id`)    REFERENCES `users`(`id`)     ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET={$DB_CHARSET}");

        $pdo->exec("CREATE TABLE `sales_order_details` (
            `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `sales_order_id` INT UNSIGNED NOT NULL,
            `product_id`     INT UNSIGNED NOT NULL,
            `qty`            INT NOT NULL DEFAULT 1,
            `subtotal`       DECIMAL(15,2) NOT NULL DEFAULT 0,
            PRIMARY KEY (`id`),
            FOREIGN KEY (`sales_order_id`) REFERENCES `sales_orders`(`id`) ON DELETE CASCADE,
            FOREIGN KEY (`product_id`)     REFERENCES `products`(`id`)     ON DELETE RESTRICT
        ) ENGINE=InnoDB DEFAULT CHARSET={$DB_CHARSET}");

        $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
        $logs[] = ['ok', "✅ Semua tabel berhasil dibuat"];

        // 4. Seed users — password di-hash bcrypt LANGSUNG di sini
        $userData = [
            ['Administrator', 'admin@ptmajujaya.id',   'admin123',   'admin'],
            ['Budi Santoso',  'budi@ptmajujaya.id',    'sales123',   'sales'],
            ['Citra Dewi',    'citra@ptmajujaya.id',   'sales123',   'sales'],
            ['Eko Prasetyo',  'manager@ptmajujaya.id', 'manager123', 'manager'],
        ];
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (:n,:e,:p,:r)"
        );
        foreach ($userData as $u) {
            $stmt->execute([
                ':n' => $u[0],
                ':e' => $u[1],
                ':p' => password_hash($u[2], PASSWORD_BCRYPT), // PHP generate hash-nya sendiri
                ':r' => $u[3],
            ]);
        }
        $logs[] = ['ok', "✅ 4 akun user berhasil dibuat (password ter-enkripsi bcrypt)"];

        // 5. Seed products
        $products = [
            ['ELEC-001','Laptop ASUS VivoBook 14',        8500000, 15],
            ['ELEC-002','Laptop Lenovo IdeaPad Slim 5',   9200000, 12],
            ['ELEC-003','Monitor LG UltraWide 27"',       4750000, 20],
            ['ELEC-004','Keyboard Mechanical Logitech G',  950000, 35],
            ['ELEC-005','Mouse Wireless Logitech MX',      650000, 40],
            ['ELEC-006','Headset Sony WH-1000XM5',        4200000, 18],
            ['ELEC-007','Webcam Logitech C920',           1350000, 25],
            ['ELEC-008','SSD External Samsung T7 1TB',    1850000, 30],
            ['ELEC-009','Printer Canon PIXMA G3020',      1650000, 10],
            ['ELEC-010','UPS APC Back-UPS 650VA',         1200000, 22],
        ];
        $stmt = $pdo->prepare(
            "INSERT INTO products (product_code,product_name,price,stock) VALUES (:c,:n,:p,:s)"
        );
        foreach ($products as $p) {
            $stmt->execute([':c'=>$p[0],':n'=>$p[1],':p'=>$p[2],':s'=>$p[3]]);
        }
        $logs[] = ['ok', "✅ 10 produk demo berhasil dibuat"];

        // 6. Seed customers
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
        $stmt = $pdo->prepare(
            "INSERT INTO customers (customer_name,address,phone) VALUES (:n,:a,:p)"
        );
        foreach ($customers as $c) {
            $stmt->execute([':n'=>$c[0],':a'=>$c[1],':p'=>$c[2]]);
        }
        $logs[] = ['ok', "✅ 8 customer demo berhasil dibuat"];

        // 7. Seed sales orders
        $orders = [
            [1,2,'2025-05-01',19450000,'selesai'],
            [2,2,'2025-05-08',10800000,'dikirim'],
            [3,3,'2025-05-10', 9150000,'selesai'],
            [4,2,'2025-05-15', 1900000,'draft'],
            [5,3,'2025-05-20', 6050000,'dikirim'],
            [6,2,'2025-06-01', 4200000,'draft'],
            [7,3,'2025-06-03',12700000,'selesai'],
            [8,2,'2025-06-05', 3700000,'dibatalkan'],
        ];
        $stmt = $pdo->prepare(
            "INSERT INTO sales_orders (customer_id,sales_id,order_date,total,status) VALUES (:c,:s,:d,:t,:st)"
        );
        foreach ($orders as $o) {
            $stmt->execute([':c'=>$o[0],':s'=>$o[1],':d'=>$o[2],':t'=>$o[3],':st'=>$o[4]]);
        }

        // 8. Seed order details
        $details = [
            [1,1,1,8500000],[1,2,1,9200000],[1,5,2,1300000],[1,4,1,450000],
            [2,2,1,9200000],[2,8,1,1600000],
            [3,3,1,4750000],[3,6,1,4200000],[3,7,1,200000],
            [4,5,1,650000], [4,4,1,950000], [4,8,1,300000],
            [5,3,1,4750000],[5,6,1,300000], [5,9,1,1000000],
            [6,6,1,4200000],
            [7,1,1,8500000],[7,3,1,4200000],
            [8,9,1,1650000],[8,10,1,1200000],[8,7,1,850000],
        ];
        $stmt = $pdo->prepare(
            "INSERT INTO sales_order_details (sales_order_id,product_id,qty,subtotal) VALUES (:o,:p,:q,:s)"
        );
        foreach ($details as $d) {
            $stmt->execute([':o'=>$d[0],':p'=>$d[1],':q'=>$d[2],':s'=>$d[3]]);
        }
        $logs[] = ['ok', "✅ 8 sales order beserta detail berhasil dibuat"];

        $status = 'success';

    } catch (PDOException $e) {
        $logs[] = ['err', "❌ Error: " . htmlspecialchars($e->getMessage())];
        $status = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Installer — Sales Order System</title>
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{background:#0f172a;font-family:'Segoe UI',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        .card{background:#1e293b;border-radius:16px;width:100%;max-width:560px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.5)}
        .header{background:linear-gradient(135deg,#1e3a8a,#2563eb);padding:32px;text-align:center;color:#fff}
        .header .icon{font-size:3rem;margin-bottom:12px}
        .header h2{font-size:1.4rem;font-weight:800;margin-bottom:4px}
        .header p{opacity:.75;font-size:.88rem}
        .body{padding:28px}
        .log-box{background:#0f172a;border-radius:10px;padding:16px;margin-bottom:20px;max-height:280px;overflow-y:auto}
        .log-item{padding:6px 0;font-size:.85rem;border-bottom:1px solid #1e293b;line-height:1.5}
        .log-item:last-child{border:none}
        .log-ok{color:#4ade80}
        .log-err{color:#f87171}
        .btn{display:block;width:100%;padding:14px;border:none;border-radius:10px;font-size:1rem;font-weight:700;cursor:pointer;text-decoration:none;text-align:center;transition:opacity .2s}
        .btn:hover{opacity:.88}
        .btn-install{background:linear-gradient(135deg,#1e3a8a,#3b82f6);color:#fff;margin-bottom:10px}
        .btn-app{background:linear-gradient(135deg,#065f46,#10b981);color:#fff}
        .accounts{background:#0f172a;border-radius:10px;padding:16px;margin-bottom:20px}
        .accounts h4{color:#94a3b8;font-size:.75rem;text-transform:uppercase;letter-spacing:1px;margin-bottom:12px}
        .acc-row{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #1e293b;font-size:.85rem}
        .acc-row:last-child{border:none}
        .acc-email{color:#e2e8f0}
        .acc-pass{color:#94a3b8;font-family:monospace}
        .badge{padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700}
        .badge-admin{background:#7f1d1d;color:#fca5a5}
        .badge-sales{background:#1e3a8a;color:#93c5fd}
        .badge-manager{background:#064e3b;color:#6ee7b7}
        .warn{background:#451a03;color:#fed7aa;border-radius:8px;padding:12px;font-size:.82rem;margin-top:12px}
        code{background:#0f172a;color:#93c5fd;padding:2px 6px;border-radius:4px;font-size:.82rem}
        b{color:#e2e8f0}
    </style>
</head>
<body>
<div class="card">
    <div class="header">
        <div class="icon">⚙️</div>
        <h2>Sales Order System</h2>
        <p>Installer — PT Maju Jaya</p>
    </div>
    <div class="body">

        <?php if ($status === 'idle'): ?>
            <p style="color:#94a3b8;font-size:.9rem;margin-bottom:20px;line-height:1.6">
                Klik tombol di bawah untuk membuat database, tabel, dan data demo secara otomatis.
                Pastikan <b>MySQL sudah berjalan</b> di XAMPP.
            </p>
            <form method="POST">
                <button type="submit" name="install" class="btn btn-install">
                    🚀 Mulai Instalasi Database
                </button>
            </form>

        <?php elseif ($status === 'success'): ?>
            <div class="log-box">
                <?php foreach ($logs as $log): ?>
                    <div class="log-item log-<?= $log[0] ?>"><?= $log[1] ?></div>
                <?php endforeach; ?>
            </div>

            <div class="accounts">
                <h4>🔑 Akun Login Demo</h4>
                <div class="acc-row">
                    <span class="acc-email">admin@ptmajujaya.id</span>
                    <span class="acc-pass">admin123</span>
                    <span class="badge badge-admin">Admin</span>
                </div>
                <div class="acc-row">
                    <span class="acc-email">budi@ptmajujaya.id</span>
                    <span class="acc-pass">sales123</span>
                    <span class="badge badge-sales">Sales</span>
                </div>
                <div class="acc-row">
                    <span class="acc-email">citra@ptmajujaya.id</span>
                    <span class="acc-pass">sales123</span>
                    <span class="badge badge-sales">Sales</span>
                </div>
                <div class="acc-row">
                    <span class="acc-email">manager@ptmajujaya.id</span>
                    <span class="acc-pass">manager123</span>
                    <span class="badge badge-manager">Manager</span>
                </div>
            </div>

            <a href="<?= $APP_URL ?>" class="btn btn-app">
                ▶ Buka Aplikasi
            </a>
            <div class="warn">
                ⚠️ Setelah berhasil, hapus file <code>public/install.php</code> agar tidak bisa diakses orang lain.
            </div>

        <?php else: ?>
            <div class="log-box">
                <?php foreach ($logs as $log): ?>
                    <div class="log-item log-<?= $log[0] ?>"><?= $log[1] ?></div>
                <?php endforeach; ?>
            </div>
            <p style="color:#f87171;font-size:.88rem;margin-bottom:16px">
                Cek konfigurasi di bagian atas file <code>install.php</code> — sesuaikan <code>DB_HOST</code>, <code>DB_USER</code>, <code>DB_PASS</code>.
            </p>
            <form method="POST">
                <button type="submit" name="install" class="btn btn-install">🔄 Coba Lagi</button>
            </form>
        <?php endif; ?>

    </div>
</div>
</body>
</html>
