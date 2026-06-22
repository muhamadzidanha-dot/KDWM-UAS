<?php
function statusBadgeOrder(string $status): string {
    return "<span class='badge-status badge-{$status}'>" . ucfirst($status) . "</span>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">
            <?= $user['role'] === 'sales' ? 'Order Saya' : 'Semua Sales Order' ?>
        </h5>
        <small class="text-muted"><?= count($orders) ?> order</small>
    </div>
    <?php if (in_array($user['role'], ['admin', 'sales'])) : ?>
        <a href="<?= APP_URL ?>?url=orders/create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Buat Order Baru
        </a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($orders)) : ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-receipt display-5"></i>
                <p class="mt-3">Belum ada order.</p>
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
                        <th width="220">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o) : ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?= $o['id'] ?></td>
                        <td><?= htmlspecialchars($o['customer_name']) ?></td>
                        <td><?= htmlspecialchars($o['sales_name']) ?></td>
                        <td><?= date('d M Y', strtotime($o['order_date'])) ?></td>
                        <td class="fw-500">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                        <td><?= statusBadgeOrder($o['status']) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>?url=orders/detail&id=<?= $o['id'] ?>"
                               class="btn btn-info btn-sm text-white">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>

                            <?php if ($user['role'] === 'admin') : ?>
                            <!-- Form update status -->
                            <div class="d-inline">
                                <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline">
                                    <input type="hidden" name="id"     value="<?= $o['id'] ?>">
                                    <input type="hidden" name="status" value="dikirim">
                                    <button class="btn btn-warning btn-sm"
                                            <?= $o['status'] !== 'draft' ? 'disabled' : '' ?>>
                                        <i class="bi bi-truck"></i>
                                    </button>
                                </form>
                                <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline">
                                    <input type="hidden" name="id"     value="<?= $o['id'] ?>">
                                    <input type="hidden" name="status" value="selesai">
                                    <button class="btn btn-success btn-sm"
                                            <?= $o['status'] === 'selesai' || $o['status'] === 'dibatalkan' ? 'disabled' : '' ?>>
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline"
                                      onsubmit="return confirm('Batalkan order #<?= $o['id'] ?>?')">
                                    <input type="hidden" name="id"     value="<?= $o['id'] ?>">
                                    <input type="hidden" name="status" value="dibatalkan">
                                    <button class="btn btn-danger btn-sm"
                                            <?= $o['status'] === 'dibatalkan' || $o['status'] === 'selesai' ? 'disabled' : '' ?>>
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Legend -->
        <?php if ($user['role'] === 'admin') : ?>
        <div class="p-3 border-top text-muted small">
            <i class="bi bi-truck text-warning me-1"></i> = Kirim &nbsp;
            <i class="bi bi-check-circle text-success me-1"></i> = Selesai &nbsp;
            <i class="bi bi-x-circle text-danger me-1"></i> = Batalkan
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
