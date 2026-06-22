<div class="row justify-content-center">
<div class="col-lg-6">
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="<?= APP_URL ?>?url=users" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h5 class="mb-0 fw-bold">Edit User</h5>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="<?= APP_URL ?>?url=users/update" method="POST">
                <input type="hidden" name="id" value="<?= $editUser['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="<?= htmlspecialchars($editUser['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($editUser['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Kosongkan jika tidak ingin mengubah">
                    <div class="form-text text-warning">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Isi hanya jika ingin mengganti password.
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required>
                        <option value="admin"   <?= $editUser['role'] === 'admin'   ? 'selected' : '' ?>>Admin</option>
                        <option value="sales"   <?= $editUser['role'] === 'sales'   ? 'selected' : '' ?>>Sales</option>
                        <option value="manager" <?= $editUser['role'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                    </select>
                </div>

                <hr class="mb-4">

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Perbarui User</button>
                    <a href="<?= APP_URL ?>?url=users" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
