<?php

/**
 * Konfigurasi Aplikasi
 * Kompatibel: PHP 7.3+ — TANPA mod_rewrite
 */

// ─── Database ───────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'db_sales_order');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// ─── Aplikasi ───────────────────────────────────────────────
define('APP_NAME',    'Sales Order System');
define('APP_VERSION', '2.0.0');

// APP_URL mengarah ke index.php — query string mode, tidak butuh mod_rewrite
define('APP_URL', 'http://localhost/sales-order/public/index.php');

// ─── Timezone ───────────────────────────────────────────────
date_default_timezone_set('Asia/Jakarta');

// ─── Error Reporting ────────────────────────────────────────
error_reporting(E_ALL);
ini_set('display_errors', 1);
