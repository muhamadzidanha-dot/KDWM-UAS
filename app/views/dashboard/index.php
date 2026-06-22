<?php
$statusBadge = function(string $status): string {
    $map = [
        'draft'      => ['draft-badge',      'Draft'],
        'dikirim'    => ['dikirim-badge',     'Dikirim'],
        'selesai'    => ['selesai-badge',     'Selesai'],
        'dibatalkan' => ['dibatalkan-badge',  'Dibatalkan'],
    ];
    $cfg = $map[$status] ?? ['badge-secondary', ucfirst($status)];
    return "<span class='badge-status badge-{$status}'>{$cfg[1]}</span>";
};
?>

<!-- Stat Cards -->
<div class="row g-4 mb-4">

    <div class="col-6 col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-num"><?= number_format($totalProduk) ?></div>
            <div class="stat-lbl"><i class="bi bi-cpu me-1"></i>Total Produk</div>
            <i class="bi bi-cpu stat-icon"></i>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-num"><?= number_format($totalCustomer) ?></div>
            <div class="stat-lbl"><i class="bi bi-people me-1"></i>Total Customer</div>
            <i class="bi bi-people stat-icon"></i>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card stat-orange">
            <div class="stat-num"><?= number_format($totalOrder) ?></div>
            <div class="stat-lbl">
                <?= $user['role'] === 'sales' ? 'Order Saya' : 'Total Order' ?>
            </div>
            <i class="bi bi-receipt stat-icon"></i>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="stat-card stat-red">
            <div class="stat-num"><?= strtoupper($user['role']) ?></div>
            <div class="stat-lbl"><i class="bi bi-shield-check me-1"></i>Role Akses</div>
            <i class="bi bi-shield-check stat-icon"></i>
        </div>
    </div>

</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge text-warning"></i> Akses Cepat
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <?php if ($user['role'] === 'admin') : ?>
                    <a href="<?= APP_URL ?>?url=products/create" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                    <a href="<?= APP_URL ?>?url=customers/create" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Customer
                    </a>
                    <a href="<?= APP_URL ?>?url=orders" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-receipt me-1"></i>Semua Order
                    </a>
                    <a href="<?= APP_URL ?>?url=reports" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-bar-chart me-1"></i>Laporan
                    </a>
                    <a href="<?= APP_URL ?>?url=users" class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-people me-1"></i>Kelola User
                    </a>
                <?php elseif ($user['role'] === 'sales') : ?>
                    <a href="<?= APP_URL ?>?url=orders/create" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Buat Order Baru
                    </a>
                    <a href="<?= APP_URL ?>?url=orders" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-list-ul me-1"></i>Order Saya
                    </a>
                <?php elseif ($user['role'] === 'manager') : ?>
                    <a href="<?= APP_URL ?>?url=reports" class="btn btn-sm btn-primary">
                        <i class="bi bi-bar-chart me-1"></i>Laporan Penjualan
                    </a>
                    <a href="<?= APP_URL ?>?url=orders" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-receipt me-1"></i>Lihat Semua Order
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2 text-primary"></i>Order Terbaru</span>
        <a href="<?= APP_URL ?>?url=orders" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentOrders)) : ?>
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox display-6"></i>
                <p class="mt-2">Belum ada order.</p>
            </div>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#ID</th>
                            <th>Customer</th>
                            <th>Sales</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order) : ?>
                            <tr>
                                <td class="fw-600">#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td><?= htmlspecialchars($order['sales_name']) ?></td>
                                <td><?= date('d M Y', strtotime($order['order_date'])) ?></td>
                                <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                <td><?= $statusBadge($order['status']) ?></td>
                                <td>
                                    <a href="<?= APP_URL ?>?url=orders/detail&id=<?= $order['id'] ?>"
                                       class="btn btn-xs btn-outline-primary btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
