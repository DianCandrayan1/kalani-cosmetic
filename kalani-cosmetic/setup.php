<?php
/**
 * setup.php — Reset password admin Kalani Cosmetic
 * Jalankan sekali di browser, lalu hapus file ini setelah selesai!
 */

$host   = 'localhost';
$dbname = 'kalani_cosmetic';
$user   = 'root';
$pass   = '';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['password'] ?? 'admin123';
    $hash        = password_hash($newPassword, PASSWORD_BCRYPT);

    try {
        $pdo  = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
        $stmt->execute([$hash]);
        $message = "✅ Password berhasil direset! Sekarang login dengan <b>admin</b> / <b>$newPassword</b><br><br><a href='index.php'>Klik di sini untuk login →</a>";
        $success = true;
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Setup Kalani Cosmetic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height:100vh">
<div class="card shadow" style="width:420px;border-radius:16px;overflow:hidden">
    <div class="p-4 text-white text-center" style="background:linear-gradient(135deg,#c2185b,#e91e8c)">
        <h4 class="fw-bold mb-1">⚙️ Kalani Cosmetic Setup</h4>
        <p class="mb-0 small opacity-75">Reset Password Admin</p>
    </div>
    <div class="p-4">
        <?php if ($message): ?>
            <div class="alert alert-<?= $success ? 'success' : 'danger' ?>"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Password Baru untuk Admin</label>
                <input type="text" name="password" class="form-control" value="admin123">
                <div class="form-text">Bisa diubah sesuai keinginan</div>
            </div>
            <button type="submit" class="btn w-100 text-white fw-bold" style="background:var(--bs-pink,#e91e8c)">
                Reset Password Sekarang
            </button>
        </form>
        <?php endif; ?>

        <p class="text-muted small text-center mt-3 mb-0">
            ⚠️ Hapus file <code>setup.php</code> setelah selesai!
        </p>
    </div>
</div>
</body>
</html>