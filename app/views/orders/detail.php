<?php
function badgeDetail(string $status): string {
    return "<span class='badge-status badge-{$status}'>" . ucfirst($status) . "</span>";
}
?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= APP_URL ?>?url=orders" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-bold">Detail Sales Order</h5>
    <span class="ms-1 text-primary fw-bold">#<?= $order['id'] ?></span>
</div>

<div class="row g-4">
    <!-- Info Order -->
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Order</div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-muted fw-500" width="120">Nomor Order</td>
                        <td class="fw-bold text-primary">#<?= $order['id'] ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Customer</td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Alamat</td>
                        <td class="small"><?= htmlspecialchars($order['address']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Telepon</td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Sales</td>
                        <td><?= htmlspecialchars($order['sales_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Tanggal</td>
                        <td><?= date('d F Y', strtotime($order['order_date'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted fw-500">Status</td>
                        <td><?= badgeDetail($order['status']) ?></td>
                    </tr>
                </table>

                <?php if ($user['role'] === 'admin' && $order['status'] !== 'selesai' && $order['status'] !== 'dibatalkan') : ?>
                <hr>
                <p class="fw-500 small text-muted mb-2">Ubah Status:</p>
                <div class="d-flex flex-wrap gap-2">
                    <?php if ($order['status'] === 'draft') : ?>
                    <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        <input type="hidden" name="status" value="dikirim">
                        <button class="btn btn-warning btn-sm"><i class="bi bi-truck me-1"></i>Kirim</button>
                    </form>
                    <?php endif; ?>
                    <?php if (in_array($order['status'], ['draft', 'dikirim'])) : ?>
                    <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        <input type="hidden" name="status" value="selesai">
                        <button class="btn btn-success btn-sm"><i class="bi bi-check-circle me-1"></i>Selesai</button>
                    </form>
                    <form action="<?= APP_URL ?>?url=orders/update-status" method="POST" class="d-inline"
                          onsubmit="return confirm('Batalkan order ini?')">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        <input type="hidden" name="status" value="dibatalkan">
                        <button class="btn btn-danger btn-sm"><i class="bi bi-x-circle me-1"></i>Batalkan</button>
                    </form>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Detail Produk -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-cart3 me-2 text-success"></i>Item Produk</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th width="40">No</th>
                                <th>Produk</th>
                                <th>Harga Satuan</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($details as $i => $d) : ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-500"><?= htmlspecialchars($d['product_name']) ?></div>
                                    <small class="text-muted"><code><?= htmlspecialchars($d['product_code']) ?></code></small>
                                </td>
                                <td class="text-muted small">Rp <?= number_format($d['unit_price'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-secondary"><?= $d['qty'] ?></span></td>
                                <td class="fw-500">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-success">
                                <td colspan="4" class="text-end fw-bold">Grand Total</td>
                                <td class="fw-bold text-success">
                                    Rp <?= number_format($order['total'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
