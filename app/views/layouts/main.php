<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 250px;
            --brand-blue: #1e3a8a;
            --brand-accent: #3b82f6;
        }
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        /* ── Sidebar ── */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform .3s ease;
        }
        #sidebar .brand {
            padding: 20px 20px 10px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        #sidebar .brand h5 { color:#fff; font-weight:700; margin:0; letter-spacing:.5px; }
        #sidebar .brand p  { color:rgba(255,255,255,.6); font-size:.75rem; margin:0; }

        #sidebar .nav-section { padding:10px 16px 4px; color:rgba(255,255,255,.4); font-size:.68rem; font-weight:600; text-transform:uppercase; letter-spacing:1px; }

        #sidebar .nav-link {
            display:flex; align-items:center; gap:10px;
            padding: 9px 20px;
            color: rgba(255,255,255,.8);
            text-decoration: none;
            font-size: .88rem;
            border-radius: 0 8px 8px 0;
            margin: 2px 10px 2px 0;
            transition: all .2s;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background: rgba(255,255,255,.15);
            color: #fff;
            padding-left: 24px;
        }
        #sidebar .nav-link i { font-size:1rem; width:20px; text-align:center; }

        #sidebar .sidebar-footer {
            margin-top: auto;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.12);
        }
        #sidebar .user-badge {
            background: rgba(255,255,255,.12);
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }
        #sidebar .user-badge .u-name { color:#fff; font-weight:600; font-size:.88rem; }
        #sidebar .user-badge .u-role {
            font-size:.72rem; font-weight:600; text-transform:uppercase; letter-spacing:.5px;
            background: var(--brand-accent); color:#fff;
            padding: 1px 7px; border-radius:20px;
            display:inline-block; margin-top:4px;
        }

        /* ── Main content ── */
        #main-content { margin-left: var(--sidebar-w); min-height:100vh; }

        /* ── Topbar ── */
        #topbar {
            background:#fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 28px;
            height: 58px;
            display:flex; align-items:center; justify-content:space-between;
            position: sticky; top:0; z-index:900;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        #topbar .page-title { font-weight:700; font-size:1.05rem; color:#1e293b; }
        #topbar .breadcrumb  { margin:0; font-size:.8rem; }

        /* ── Content area ── */
        .content-area { padding: 28px; }

        /* ── Cards ── */
        .card { border:none; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.07); }
        .card-header { background:transparent; border-bottom:1px solid #f0f4f8; font-weight:600; padding:16px 20px; }

        /* ── Stat cards ── */
        .stat-card { border-radius:12px; color:#fff; padding:22px; position:relative; overflow:hidden; }
        .stat-card .stat-icon { position:absolute; right:20px; top:50%; transform:translateY(-50%); font-size:3rem; opacity:.2; }
        .stat-card .stat-num  { font-size:2.2rem; font-weight:800; }
        .stat-card .stat-lbl  { font-size:.82rem; opacity:.85; }
        .stat-blue   { background:linear-gradient(135deg,#1e3a8a,#3b82f6); }
        .stat-green  { background:linear-gradient(135deg,#065f46,#10b981); }
        .stat-orange { background:linear-gradient(135deg,#92400e,#f59e0b); }
        .stat-red    { background:linear-gradient(135deg,#7f1d1d,#ef4444); }

        /* ── Tables ── */
        .table thead th { background:#f8fafc; font-size:.8rem; text-transform:uppercase; letter-spacing:.5px; color:#64748b; font-weight:600; border-bottom:2px solid #e2e8f0; }
        .table td { vertical-align:middle; font-size:.88rem; }

        /* ── Badge status ── */
        .badge-draft      { background:#e2e8f0; color:#475569; }
        .badge-dikirim    { background:#fef3c7; color:#92400e; }
        .badge-selesai    { background:#d1fae5; color:#065f46; }
        .badge-dibatalkan { background:#fee2e2; color:#7f1d1d; }
        .badge-status { padding:5px 12px; border-radius:20px; font-size:.75rem; font-weight:600; }

        /* ── Buttons ── */
        .btn-primary { background:var(--brand-blue); border-color:var(--brand-blue); }
        .btn-primary:hover { background:#1e40af; border-color:#1e40af; }

        /* ── Form ── */
        .form-label { font-weight:600; font-size:.85rem; color:#374151; }
        .form-control, .form-select { border-radius:8px; border:1px solid #d1d5db; font-size:.88rem; }
        .form-control:focus, .form-select:focus { border-color:var(--brand-accent); box-shadow:0 0 0 3px rgba(59,130,246,.15); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- ════ SIDEBAR ════ -->
<nav id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-box-seam me-2"></i><?= APP_NAME ?></h5>
        <p>PT Maju Jaya • v<?= APP_VERSION ?></p>
    </div>

    <?php
    $currentUser = $_SESSION['user'] ?? [];
    $role = $currentUser['role'] ?? '';
    // Deteksi URL aktif
    $currentUri = isset($_GET["url"]) ? $_GET["url"] : "";
    $active = function($path) use ($currentUri) {
        return (strpos($currentUri, $path) !== false) ? 'active' : '';
    };
    ?>

    <div class="mt-2">
        <a href="<?= APP_URL ?>?url=dashboard" class="nav-link <?= $active('dashboard') ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <?php if ($role === 'admin') : ?>
            <div class="nav-section">Master Data</div>
            <a href="<?= APP_URL ?>?url=products" class="nav-link <?= $active('products') ?>">
                <i class="bi bi-cpu"></i> Produk
            </a>
            <a href="<?= APP_URL ?>?url=customers" class="nav-link <?= $active('customers') ?>">
                <i class="bi bi-people"></i> Customer
            </a>
            <a href="<?= APP_URL ?>?url=users" class="nav-link <?= $active('users') ?>">
                <i class="bi bi-person-gear"></i> User
            </a>
        <?php endif; ?>

        <?php if (in_array($role, ['admin', 'sales'])) : ?>
            <div class="nav-section">Transaksi</div>
            <a href="<?= APP_URL ?>?url=orders" class="nav-link <?= $active('orders') ?>">
                <i class="bi bi-receipt"></i> Sales Order
            </a>
        <?php endif; ?>

        <?php if ($role === 'manager') : ?>
            <div class="nav-section">Transaksi</div>
            <a href="<?= APP_URL ?>?url=orders" class="nav-link <?= $active('orders') ?>">
                <i class="bi bi-receipt"></i> Sales Order
            </a>
        <?php endif; ?>

        <?php if (in_array($role, ['admin', 'manager'])) : ?>
            <div class="nav-section">Analitik</div>
            <a href="<?= APP_URL ?>?url=reports" class="nav-link <?= $active('reports') ?>">
                <i class="bi bi-bar-chart-line"></i> Laporan
            </a>
        <?php endif; ?>
    </div>

    <div class="sidebar-footer">
        <div class="user-badge">
            <div class="u-name"><?= htmlspecialchars($currentUser['name'] ?? '') ?></div>
            <span class="u-role"><?= ucfirst($role) ?></span>
        </div>
        <a href="<?= APP_URL ?>?url=logout" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
    </div>
</nav>

<!-- ════ MAIN ════ -->
<div id="main-content">
    <!-- Topbar -->
    <div id="topbar">
        <div>
            <button class="btn btn-sm btn-outline-secondary d-md-none me-2" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <span class="page-title"><?= htmlspecialchars($pageTitle ?? '') ?></span>
        </div>
        <div class="text-muted" style="font-size:.82rem;">
            <i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        <?php
        $flash = \BaseController::getFlash();
        if ($flash) : ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?> me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('sidebar').classList.toggle('open');
});
</script>
</body>
</html>
