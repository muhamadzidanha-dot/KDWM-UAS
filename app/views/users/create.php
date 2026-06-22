<div class="row justify-content-center">
<div class="col-lg-6">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="<?= APP_URL ?>?url=users" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h5 class="mb-0 fw-bold">Tambah User Baru</h5>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="<?= APP_URL ?>?url=users/store" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           placeholder="Budi Santoso"
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           placeholder="budi@ptmajujaya.id"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Minimal 6 karakter" minlength="6" required>
                    <div class="form-text">Password akan dienkripsi dengan bcrypt.</div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="">— Pilih Role —</option>
                        <option value="admin"   <?= (($_POST['role'] ?? '') === 'admin')   ? 'selected' : '' ?>>Admin</option>
                        <option value="sales"   <?= (($_POST['role'] ?? '') === 'sales')   ? 'selected' : '' ?>>Sales</option>
                        <option value="manager" <?= (($_POST['role'] ?? '') === 'manager') ? 'selected' : '' ?>>Manager</option>
                    </select>
                    <div class="form-text">
                        <strong>Admin:</strong> akses penuh &nbsp;|&nbsp;
                        <strong>Sales:</strong> kelola order sendiri &nbsp;|&nbsp;
                        <strong>Manager:</strong> lihat laporan
                    </div>
                </div>

                <hr class="mb-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan User</button>
                    <a href="<?= APP_URL ?>?url=users" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
