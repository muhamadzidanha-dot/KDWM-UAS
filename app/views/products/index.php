<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Daftar Produk</h5>
        <small class="text-muted"><?= count($products) ?> produk terdaftar</small>
    </div>
    <a href="<?= APP_URL ?>?url=products/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($products)) : ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-cpu display-5"></i>
                <p class="mt-3">Belum ada produk. <a href="<?= APP_URL ?>?url=products/create">Tambah sekarang</a>.</p>
            </div>
        <?php else : ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $p) : ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td><code><?= htmlspecialchars($p['product_code']) ?></code></td>
                        <td class="fw-500"><?= htmlspecialchars($p['product_name']) ?></td>
                        <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td>
                            <?php
                            $stok = (int)$p['stock'];
                            $cls  = $stok <= 0 ? 'danger' : ($stok <= 5 ? 'warning' : 'success');
                            ?>
                            <span class="badge bg-<?= $cls ?>"><?= $stok ?></span>
                        </td>
                        <td>
                            <a href="<?= APP_URL ?>?url=products/edit&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= APP_URL ?>?url=products/delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus produk \'<?= htmlspecialchars(addslashes($p['product_name'])) ?>\'?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
