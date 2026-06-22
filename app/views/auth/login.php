<?php
$flash = \BaseController::getFlash();
?>
<?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <?= htmlspecialchars($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form action="<?= APP_URL ?>?url=login" method="POST" novalidate>
    <div class="mb-4">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="email@domain.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-login w-100 text-white mb-4">
        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
    </button>
</form>

<div class="credentials-hint">
    <div class="fw-600 mb-2" style="font-weight:600">🔑 Akun Demo:</div>
    <div><code>admin@ptmajujaya.id</code> / <code>admin123</code> — Admin</div>
    <div><code>budi@ptmajujaya.id</code> / <code>sales123</code> — Sales</div>
    <div><code>manager@ptmajujaya.id</code> / <code>manager123</code> — Manager</div>
</div>
