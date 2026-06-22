<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="<?= APP_URL ?>?url=products" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h5 class="mb-0 fw-bold">Tambah Produk Baru</h5>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="<?= APP_URL ?>?url=products/store" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Kode Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_code" class="form-control"
                               placeholder="PRD001" style="text-transform:uppercase"
                               value="<?= htmlspecialchars($_POST['product_code'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control"
                               placeholder="Laptop ASUS VivoBook"
                               value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control"
                               placeholder="8500000" min="1"
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control"
                               placeholder="0" min="0"
                               value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>" required>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Simpan Produk
                    </button>
                    <a href="<?= APP_URL ?>?url=products" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
