<div class="row justify-content-center">
<div class="col-lg-7">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="<?= APP_URL ?>?url=customers" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h5 class="mb-0 fw-bold">Edit Customer</h5>
    </div>
    <div class="card">
        <div class="card-body p-4">
            <form action="<?= APP_URL ?>?url=customers/update" method="POST">
                <input type="hidden" name="id" value="<?= $customer['id'] ?>">
                <div class="mb-3">
                    <label class="form-label">Nama Customer <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" class="form-control"
                           value="<?= htmlspecialchars($customer['customer_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" rows="3" required><?= htmlspecialchars($customer['address']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($customer['phone']) ?>" required>
                </div>
                <hr class="my-4">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Perbarui</button>
                    <a href="<?= APP_URL ?>?url=customers" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
