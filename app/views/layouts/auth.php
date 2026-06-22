<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .auth-wrapper { width: 100%; max-width: 440px; padding: 20px; }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .auth-header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            padding: 36px 40px 28px;
            text-align: center;
            color: #fff;
        }
        .auth-header .logo {
            width: 70px; height: 70px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin-bottom: 14px;
            backdrop-filter: blur(10px);
        }
        .auth-header h4  { font-weight: 800; margin: 0; letter-spacing: .5px; }
        .auth-header p   { opacity: .75; font-size: .88rem; margin: 4px 0 0; }
        .auth-body  { padding: 32px 36px 36px; }
        .form-label { font-weight: 600; font-size: .85rem; color: #374151; }
        .form-control {
            border-radius: 10px;
            padding: 11px 14px;
            font-size: .9rem;
            border: 1.5px solid #e5e7eb;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59,130,246,.12);
        }
        .input-group-text {
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px 0 0 10px;
            color: #6b7280;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }
        .btn-login {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 700;
            font-size: .95rem;
            letter-spacing: .3px;
            transition: transform .15s, box-shadow .15s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(30,58,138,.35);
        }
        .credentials-hint {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            font-size: .78rem;
            color: #64748b;
        }
        .credentials-hint code {
            background: #e0e7ff;
            color: #3730a3;
            padding: 1px 5px;
            border-radius: 4px;
            font-size: .78rem;
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="logo"><i class="bi bi-box-seam"></i></div>
            <h4><?= APP_NAME ?></h4>
            <p>PT Maju Jaya — Sistem Distribusi Elektronik</p>
        </div>
        <div class="auth-body">
            <?= $content ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
