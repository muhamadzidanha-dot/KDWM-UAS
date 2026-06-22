<?php

/**
 * Definisi Route — Query String Mode
 * Format URL: index.php?url=products/create
 */

// ─── Auth ────────────────────────────────────────────────────
$router->add('GET',  '',       'AuthController', 'loginForm');
$router->add('GET',  'login',  'AuthController', 'loginForm');
$router->add('POST', 'login',  'AuthController', 'login');
$router->add('GET',  'logout', 'AuthController', 'logout');

// ─── Dashboard ───────────────────────────────────────────────
$router->add('GET', 'dashboard', 'DashboardController', 'index');

// ─── Produk ──────────────────────────────────────────────────
$router->add('GET',  'products',        'ProductController', 'index');
$router->add('GET',  'products/create', 'ProductController', 'create');
$router->add('POST', 'products/store',  'ProductController', 'store');
$router->add('GET',  'products/edit',   'ProductController', 'edit');
$router->add('POST', 'products/update', 'ProductController', 'update');
$router->add('GET',  'products/delete', 'ProductController', 'delete');

// ─── Customer ────────────────────────────────────────────────
$router->add('GET',  'customers',        'CustomerController', 'index');
$router->add('GET',  'customers/create', 'CustomerController', 'create');
$router->add('POST', 'customers/store',  'CustomerController', 'store');
$router->add('GET',  'customers/edit',   'CustomerController', 'edit');
$router->add('POST', 'customers/update', 'CustomerController', 'update');
$router->add('GET',  'customers/delete', 'CustomerController', 'delete');

// ─── Sales Order ─────────────────────────────────────────────
$router->add('GET',  'orders',               'OrderController', 'index');
$router->add('GET',  'orders/create',        'OrderController', 'create');
$router->add('POST', 'orders/store',         'OrderController', 'store');
$router->add('GET',  'orders/detail',        'OrderController', 'detail');
$router->add('POST', 'orders/update-status', 'OrderController', 'updateStatus');

// ─── Laporan ─────────────────────────────────────────────────
$router->add('GET', 'reports',     'ReportController', 'index');
$router->add('GET', 'reports/pdf', 'ReportController', 'exportPdf');

// ─── User Management ─────────────────────────────────────────
$router->add('GET',  'users',        'UserController', 'index');
$router->add('GET',  'users/create', 'UserController', 'create');
$router->add('POST', 'users/store',  'UserController', 'store');
$router->add('GET',  'users/edit',   'UserController', 'edit');
$router->add('POST', 'users/update', 'UserController', 'update');
$router->add('GET',  'users/delete', 'UserController', 'delete');
