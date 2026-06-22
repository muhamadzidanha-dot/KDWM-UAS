<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .error-box { text-align: center; max-width: 420px; }
        .error-code { font-size: 7rem; font-weight: 900; color: #1e3a8a; line-height: 1; opacity: .15; }
        .error-icon { font-size: 4rem; color: #3b82f6; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="error-box p-4">
    <div class="error-code">404</div>
    <div class="error-icon"><i class="bi bi-search"></i></div>
    <h4 class="fw-bold mb-2">Halaman Tidak Ditemukan</h4>
    <p class="text-muted mb-4">URL yang Anda akses tidak tersedia atau sudah dipindahkan.</p>
    <a href="<?= defined('APP_URL') ? APP_URL . '?url=dashboard' : '/' ?>" class="btn btn-primary px-4">
        <i class="bi bi-house me-2"></i>Kembali ke Dashboard
    </a>
</div>
</body>
</html>
