<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Daftar Customer</h5>
        <small class="text-muted"><?= count($customers) ?> pelanggan terdaftar</small>
    </div>
    <a href="<?= APP_URL ?>?url=customers/create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Customer
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($customers)) : ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people display-5"></i>
                <p class="mt-3">Belum ada customer. <a href="<?= APP_URL ?>?url=customers/create">Tambah sekarang</a>.</p>
            </div>
        <?php else : ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Customer</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $i => $c) : ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td class="fw-500"><?= htmlspecialchars($c['customer_name']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($c['address']) ?></td>
                        <td><?= htmlspecialchars($c['phone']) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>?url=customers/edit&id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= APP_URL ?>?url=customers/delete&id=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus customer \'<?= htmlspecialchars(addslashes($c['customer_name'])) ?>\'?')">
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
