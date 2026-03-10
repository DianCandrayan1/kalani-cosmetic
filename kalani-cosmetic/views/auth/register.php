<?php
$pageTitle = 'Kelola Admin';
$page      = 'register';
require_once __DIR__ . '/../layout/header.php';
?>
<h4 class="section-title mb-4">Kelola Admin</h4>
<div class="row g-4">
    <!-- Form Daftar Admin Baru -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header py-3 fw-bold"><i class="bi bi-person-plus me-2" style="color:var(--pink)"></i>Daftar Admin Baru</div>
            <div class="card-body p-4">
                <?php if (!empty($error)):   ?><div class="alert alert-danger small py-2"><?= $error ?></div><?php endif; ?>
                <?php if (!empty($success)): ?><div class="alert alert-success small py-2"><?= $success ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required placeholder="Nama admin">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="Username unik">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 6 karakter">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Konfirmasi Password</label>
                        <input type="password" name="konfirmasi" class="form-control" required placeholder="Ulangi password">
                    </div>
                    <button type="submit" class="btn btn-pink w-100"><i class="bi bi-save me-1"></i>Daftarkan Admin</button>
                </form>
            </div>
        </div>
    </div>
    <!-- Daftar Admin -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header py-3 fw-bold"><i class="bi bi-people me-2" style="color:var(--pink)"></i>Daftar Admin Terdaftar</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Terdaftar</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($adminList as $i => $a): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($a['nama']) ?></td>
                            <td><code><?= htmlspecialchars($a['username']) ?></code></td>
                            <td class="small text-muted"><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
                            <td>
                                <?php if ($a['id'] != ($_SESSION['admin_id']??0)): ?>
                                <a href="index.php?page=register&action=delete&id=<?= $a['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Hapus admin ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php else: ?>
                                <span class="badge bg-secondary">Anda</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
