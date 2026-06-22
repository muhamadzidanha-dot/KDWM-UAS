<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= APP_URL ?>?url=orders" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <h5 class="mb-0 fw-bold">Buat Sales Order Baru</h5>
</div>

<form action="<?= APP_URL ?>?url=orders/store" method="POST" id="orderForm">

<div class="row g-4">
    <!-- Kiri: Customer -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-person me-2 text-primary"></i>Informasi Order</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Customer <span class="text-danger">*</span></label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">— Pilih Customer —</option>
                        <?php foreach ($customers as $c) : ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['customer_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="alert alert-info small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Tambahkan produk di kanan, lalu klik <strong>Simpan Order</strong>.
                </div>
            </div>
        </div>
    </div>

    <!-- Kanan: Produk -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2 text-success"></i>Item Produk</span>
                <button type="button" class="btn btn-outline-success btn-sm" id="addRow">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0" id="itemTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th width="110">Qty</th>
                                <th width="160">Subtotal</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody id="itemBody">
                            <!-- Row awal -->
                            <?php for ($i = 0; $i < 3; $i++) : ?>
                            <tr class="item-row">
                                <td>
                                    <select name="product_id[]" class="form-select form-select-sm product-select">
                                        <option value="">— Pilih —</option>
                                        <?php foreach ($products as $p) : ?>
                                        <option value="<?= $p['id'] ?>"
                                                data-price="<?= $p['price'] ?>"
                                                data-stock="<?= $p['stock'] ?>">
                                            <?= htmlspecialchars($p['product_name']) ?>
                                            (Stok: <?= $p['stock'] ?>)
                                            — Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="qty[]" class="form-control form-control-sm qty-input"
                                           min="1" value="">
                                </td>
                                <td class="subtotal-cell text-muted small">—</td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-row">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td colspan="2" class="text-end">Grand Total:</td>
                                <td id="grandTotal" class="text-success">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary px-5">
        <i class="bi bi-check-lg me-2"></i>Simpan Order
    </button>
    <a href="<?= APP_URL ?>?url=orders" class="btn btn-outline-secondary">Batal</a>
</div>

</form>

<script>
// ─── Kalkulasi subtotal & grand total ───────────────────
function recalcRow(row) {
    const sel   = row.querySelector('.product-select');
    const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
    const opt   = sel.options[sel.selectedIndex];
    const price = parseFloat(opt?.dataset.price || 0);
    const sub   = price * qty;
    const cell  = row.querySelector('.subtotal-cell');
    cell.textContent = sub > 0 ? 'Rp ' + sub.toLocaleString('id-ID') : '—';
    cell.className   = sub > 0 ? 'subtotal-cell fw-500 text-success' : 'subtotal-cell text-muted small';
    recalcTotal();
}

function recalcTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const sel   = row.querySelector('.product-select');
        const qty   = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(sel.options[sel.selectedIndex]?.dataset.price || 0);
        total += price * qty;
    });
    document.getElementById('grandTotal').textContent =
        total > 0 ? 'Rp ' + total.toLocaleString('id-ID') : 'Rp 0';
}

// ─── Template baris baru ─────────────────────────────────
function newRowHTML() {
    const opts = [...document.querySelector('.product-select').options]
        .map(o => `<option value="${o.value}" data-price="${o.dataset.price||''}" data-stock="${o.dataset.stock||''}">${o.textContent}</option>`)
        .join('');
    return `<tr class="item-row">
        <td><select name="product_id[]" class="form-select form-select-sm product-select">${opts}</select></td>
        <td><input type="number" name="qty[]" class="form-control form-control-sm qty-input" min="1" value=""></td>
        <td class="subtotal-cell text-muted small">—</td>
        <td><button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-trash"></i></button></td>
    </tr>`;
}

// ─── Event delegation ────────────────────────────────────
const body = document.getElementById('itemBody');

body.addEventListener('change', e => {
    const row = e.target.closest('.item-row');
    if (row) recalcRow(row);
});
body.addEventListener('input', e => {
    const row = e.target.closest('.item-row');
    if (row) recalcRow(row);
});
body.addEventListener('click', e => {
    if (e.target.closest('.remove-row')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length <= 1) { alert('Minimal 1 baris produk.'); return; }
        e.target.closest('.item-row').remove();
        recalcTotal();
    }
});

document.getElementById('addRow').addEventListener('click', () => {
    body.insertAdjacentHTML('beforeend', newRowHTML());
});
</script>
