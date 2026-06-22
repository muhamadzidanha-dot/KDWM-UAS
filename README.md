# 🖥️ Sales Order System — PT Maju Jaya

Aplikasi **Sales Order** berbasis web menggunakan **PHP Native + MVC Architecture** (custom mini-framework).  
Dibuat untuk memenuhi CPMK mata kuliah Pemrograman Web.

---

## 📌 Capaian Pembelajaran (CPMK)

| No | Capaian | Implementasi dalam Proyek |
|----|---------|--------------------------|
| 1 | Menjelaskan konsep OOP | `BaseModel`, `BaseController` menggunakan *Inheritance, Encapsulation, Abstraction, Polymorphism* |
| 2 | Implementasi OOP di web | Setiap fitur (Produk, Customer, Order) diimplementasikan sebagai kelas yang mewarisi base class |
| 3 | Implementasi framework | Custom MVC mini-framework dengan `Router`, autoloading, layout engine, flash message |
| 4 | Menjelaskan konsep MVC | Model (data), View (tampilan), Controller (logika bisnis) terpisah sempurna |
| 5 | Implementasi MVC di web | Semua request masuk via `index.php → Router → Controller → Model → View` |

---

## 🏗️ Arsitektur MVC

```
sales-order/
├── public/
│   ├── index.php          ← Front Controller (entry point semua request)
│   └── .htaccess          ← URL rewriting
│
├── core/                  ← Mini Framework
│   ├── Router.php         ← Routing engine
│   ├── BaseController.php ← Parent semua Controller
│   ├── BaseModel.php      ← Parent semua Model
│   └── Database.php       ← PDO Singleton
│
├── config/
│   ├── config.php         ← Konfigurasi aplikasi & database
│   └── routes.php         ← Definisi semua route URL
│
├── app/
│   ├── controllers/       ← C (Controller)
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   ├── CustomerController.php
│   │   ├── OrderController.php
│   │   ├── ReportController.php
│   │   └── UserController.php
│   │
│   ├── models/            ← M (Model)
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   ├── CustomerModel.php
│   │   ├── SalesOrderModel.php
│   │   └── SalesOrderDetailModel.php
│   │
│   └── views/             ← V (View)
│       ├── layouts/       ← Template layout utama & auth
│       ├── auth/          ← Halaman login
│       ├── dashboard/     ← Dashboard
│       ├── products/      ← CRUD Produk
│       ├── customers/     ← CRUD Customer
│       ├── orders/        ← Sales Order
│       ├── reports/       ← Laporan & PDF
│       ├── users/         ← Manajemen User
│       └── errors/        ← Halaman 403 & 404
│
├── database/
│   └── db_sales_order.sql ← Schema & data (alternatif setup.php)
│
└── setup.php              ← Script inisialisasi database otomatis
```

---

## 🚀 Instalasi

### Prasyarat
- **XAMPP / Laragon / WAMP** (PHP 8.1+, MySQL 5.7+, Apache)
- Modul Apache: `mod_rewrite` harus aktif

### Langkah Instalasi

**1. Clone / ekstrak proyek**
```bash
# Ekstrak file ZIP ke folder htdocs XAMPP:
C:\xampp\htdocs\sales-order\
```

**2. Konfigurasi database** (jika perlu ubah)
```php
// config/config.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_sales_order');
define('DB_USER', 'root');
define('DB_PASS', '');          // kosong untuk XAMPP default
define('APP_URL', 'http://localhost/sales-order/public');
```

**3. Inisialisasi database**

**Opsi A — via Script (Direkomendasikan):**
```bash
# Buka terminal di folder proyek, lalu:
php setup.php
```

**Opsi B — via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`
2. Buat database baru: `db_sales_order`
3. Import file: `database/db_sales_order.sql`
4. Lalu jalankan `setup.php` hanya untuk generate password hash yang benar:
   ```
   php setup.php
   ```

**4. Aktifkan `mod_rewrite`** di XAMPP:
- Buka `C:\xampp\apache\conf\httpd.conf`
- Pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak dikomentari
- Restart Apache

**5. Akses aplikasi:**
```
http://localhost/sales-order/public
```

---

## 🔐 Akun Demo

| Email | Password | Role |
|-------|----------|------|
| `admin@ptmajujaya.id` | `admin123` | Admin |
| `budi@ptmajujaya.id` | `sales123` | Sales |
| `citra@ptmajujaya.id` | `sales123` | Sales |
| `manager@ptmajujaya.id` | `manager123` | Manager |

---

## 👥 Hak Akses Per Role

| Fitur | Admin | Sales | Manager |
|-------|:-----:|:-----:|:-------:|
| Dashboard | ✅ | ✅ | ✅ |
| Kelola Produk (CRUD) | ✅ | ❌ | ❌ |
| Kelola Customer (CRUD) | ✅ | ❌ | ❌ |
| Kelola User (CRUD) | ✅ | ❌ | ❌ |
| Buat Sales Order | ✅ | ✅ | ❌ |
| Lihat Semua Order | ✅ | ❌ | ✅ |
| Lihat Order Sendiri | ✅ | ✅ | ❌ |
| Ubah Status Order | ✅ | ❌ | ❌ |
| Laporan Penjualan | ✅ | ❌ | ✅ |
| Export PDF | ✅ | ❌ | ✅ |

---

## 🧠 Konsep OOP yang Diimplementasikan

### 1. Encapsulation
```php
// BaseModel.php — properti $db dan $table dibungkus dalam kelas
abstract class BaseModel {
    public PDO    $db;
    protected string $table = '';
    // akses database hanya lewat method publik
}
```

### 2. Inheritance
```php
// ProductModel mewarisi BaseModel
class ProductModel extends BaseModel {
    protected string $table = 'products';
    // mendapat method all(), find(), deleteById() secara gratis
}
```

### 3. Abstraction
```php
// BaseController menyembunyikan detail redirect, render, auth
abstract class BaseController {
    protected function render(string $view, array $data = []): void { ... }
    protected function redirect(string $path = ''): void { ... }
    protected function requireRole(string|array $roles): void { ... }
}
```

### 4. Polymorphism
```php
// Setiap controller override method index() sesuai kebutuhan
class ProductController  extends BaseController { public function index(): void {...} }
class CustomerController extends BaseController { public function index(): void {...} }
class OrderController    extends BaseController { public function index(): void {...} }
```

---

## 🔒 Keamanan

- **Password**: Di-hash menggunakan `password_hash()` bcrypt (bukan plaintext)
- **SQL Injection**: Semua query menggunakan **PDO Prepared Statements**
- **XSS**: Semua output menggunakan `htmlspecialchars()`
- **Role-based Access**: Setiap route diproteksi `requireRole()` di controller
- **Session hijacking**: Session dihancurkan total saat logout

---

## 📊 Fitur Lengkap

- ✅ Login / Logout dengan autentikasi bcrypt
- ✅ Dashboard dengan statistik sesuai role
- ✅ CRUD Produk (kode unik, stok, harga)
- ✅ CRUD Customer (nama, alamat, telepon)
- ✅ CRUD User dengan manajemen role
- ✅ Buat Sales Order multi-produk dengan kalkulasi otomatis
- ✅ Manajemen status order (draft → dikirim → selesai / dibatalkan)
- ✅ Rollback stok otomatis saat order dibatalkan
- ✅ Transaksi database (BEGIN/COMMIT/ROLLBACK)
- ✅ Laporan penjualan per sales & per produk
- ✅ Filter laporan berdasarkan periode tanggal
- ✅ Export laporan ke PDF (print-friendly)
- ✅ Flash message untuk notifikasi aksi
- ✅ Halaman 403 & 404 custom
- ✅ Responsive design (Bootstrap 5)

---

## 🛠️ Teknologi

| Layer | Teknologi |
|-------|-----------|
| Backend | PHP 8.1+ (Native, tanpa framework eksternal) |
| Database | MySQL 5.7+ via PDO |
| Frontend | Bootstrap 5.3, Bootstrap Icons |
| Pattern | MVC (Model-View-Controller) |
| Auth | PHP Session + bcrypt |
| PDF | HTML Print-to-PDF (browser native) |

---

*PT Maju Jaya — Sales Order System v2.0.0*
