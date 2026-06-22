<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="<?= APP_URL ?>?url=products" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h5 class="mb-0 fw-bold">Edit Produk</h5>
        <code class="ms-1"><?= htmlspecialchars($product['product_code']) ?></code>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="<?= APP_URL ?>?url=products/update" method="POST">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_code" class="form-control"
                               style="text-transform:uppercase"
                               value="<?= htmlspecialchars($product['product_code']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control"
                               value="<?= htmlspecialchars($product['product_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control"
                               value="<?= htmlspecialchars($product['price']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control"
                               value="<?= htmlspecialchars($product['stock']) ?>" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Perbarui Produk
                    </button>
                    <a href="<?= APP_URL ?>?url=products" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
