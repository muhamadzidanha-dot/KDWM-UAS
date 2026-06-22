<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Laporan Penjualan</h5>
    <?php if (!empty($start) && !empty($end)) : ?>
        <a href="<?= APP_URL ?>?url=reports/pdf&start=<?= urlencode($start) ?>&end=<?= urlencode($end) ?>"
           target="_blank" class="btn btn-danger btn-sm">
            <i class="bi bi-file-pdf me-1"></i>Export PDF
        </a>
    <?php endif; ?>
</div>

<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= APP_URL ?>" class="row g-3 align-items-end">
            <input type="hidden" name="url" value="reports">
            <div class="col-md-4">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="start" class="form-control" value="<?= htmlspecialchars($start) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="end" class="form-control" value="<?= htmlspecialchars($end) ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="<?= APP_URL ?>?url=reports" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($start) && !empty($end)) : ?>
<div class="alert alert-info small">
    Menampilkan data dari <strong><?= date('d M Y', strtotime($start)) ?></strong>
    hingga <strong><?= date('d M Y', strtotime($end)) ?></strong>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Laporan Per Sales -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-badge me-2"></i>Penjualan Per Sales
            </div>
            <div class="card-body p-0">
                <?php if (empty($reportSales)) : ?>
                    <div class="text-center py-4 text-muted">Tidak ada data</div>
                <?php else : ?>
                <table class="table mb-0">
                    <thead><tr><th>Sales</th><th>Jml Order</th><th>Total Penjualan</th></tr></thead>
                    <tbody>
                        <?php foreach ($reportSales as $s) : ?>
                        <tr>
                            <td><?= htmlspecialchars($s['sales_name']) ?></td>
                            <td><span class="badge bg-primary"><?= $s['total_order'] ?></span></td>
                            <td class="fw-500">Rp <?= number_format($s['total_penjualan'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Laporan Per Produk -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <i class="bi bi-cpu me-2"></i>Penjualan Per Produk
            </div>
            <div class="card-body p-0">
                <?php if (empty($reportProduct)) : ?>
                    <div class="text-center py-4 text-muted">Tidak ada data</div>
                <?php else : ?>
                <table class="table mb-0">
                    <thead><tr><th>Produk</th><th>Total Qty</th><th>Total Penjualan</th></tr></thead>
                    <tbody>
                        <?php foreach ($reportProduct as $p) : ?>
                        <tr>
                            <td>
                                <div><?= htmlspecialchars($p['product_name']) ?></div>
                                <small class="text-muted"><code><?= $p['product_code'] ?></code></small>
                            </td>
                            <td><span class="badge bg-success"><?= $p['total_qty'] ?></span></td>
                            <td class="fw-500">Rp <?= number_format($p['total_penjualan'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
