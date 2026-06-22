<?php
$roleBadge = function(string $role): string {
    $map = [
        'admin'   => 'danger',
        'sales'   => 'primary',
        'manager' => 'success',
    ];
    $color = $map[$role] ?? 'secondary';
    return "<span class='badge bg-{$color}'>" . ucfirst($role) . "</span>";
};
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0 fw-bold">Manajemen User</h5>
        <small class="text-muted"><?= count($users) ?> user terdaftar</small>
    </div>
    <a href="<?= APP_URL ?>?url=users/create" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Tambah User
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (empty($users)) : ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people display-5"></i>
                <p class="mt-3">Belum ada user.</p>
            </div>
        <?php else : ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $i => $u) : ?>
                    <tr>
                        <td class="text-muted"><?= $i + 1 ?></td>
                        <td class="fw-500">
                            <?= htmlspecialchars($u['name']) ?>
                            <?php if ($u['id'] == ($_SESSION['user']['id'] ?? 0)) : ?>
                                <span class="badge bg-light text-dark ms-1" style="font-size:.7rem;">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= $roleBadge($u['role']) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>?url=users/edit&id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($u['id'] != ($_SESSION['user']['id'] ?? 0)) : ?>
                            <a href="<?= APP_URL ?>?url=users/delete&id=<?= $u['id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus user \'<?= htmlspecialchars(addslashes($u['name'])) ?>\'?')">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php else : ?>
                            <button class="btn btn-danger btn-sm" disabled title="Tidak bisa hapus diri sendiri">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
