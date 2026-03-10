<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kalani Cosmetic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #c2185b 0%, #e91e8c 60%, #f48fb1 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .login-wrap { width: 100%; max-width: 420px; }
        .login-card { border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
        .login-head { background: linear-gradient(135deg, #880e4f, #c2185b); padding: 2.2rem; text-align: center; color: #fff; }
        .login-head .icon { font-size: 3rem; }
        .login-head h4 { font-weight: 800; margin: .5rem 0 .2rem; }
        .login-head p  { margin: 0; opacity: .85; font-size: .9rem; }
        .login-body { background: #fff; padding: 2rem; }
        .form-control:focus { border-color: #e91e8c; box-shadow: 0 0 0 .2rem rgba(233,30,140,.15); }
        .btn-login { background: linear-gradient(135deg,#c2185b,#e91e8c); border: none; color: #fff; font-weight: 700; padding: .75rem; border-radius: 10px; }
        .btn-login:hover { opacity: .9; color:#fff; }
        .input-group-text { background: #fce4ec; border-color: #f8bbd9; color: #c2185b; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-head">
            <div class="icon"><i class="bi bi-stars"></i></div>
            <h4>Kalani Cosmetic</h4>
            <p>Sistem Manajemen Produk &amp; Stok</p>
        </div>
        <div class="login-body">
            <h5 class="fw-bold mb-1">Selamat Datang 👋</h5>
            <p class="text-muted small mb-4">Masuk untuk mengelola toko</p>

            <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 small"><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($_GET['success'])): ?>
            <div class="alert alert-success py-2 small"><i class="bi bi-check-circle me-1"></i><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control"
                               placeholder="Masukkan username" value="<?= htmlspecialchars($_POST['username']??'') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Default: <code>admin</code> / <code>admin123</code>
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
