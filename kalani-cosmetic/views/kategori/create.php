<?php $pageTitle='Tambah Kategori'; $page='kategori'; require_once __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center mb-4">
    <a href="index.php?page=kategori" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="section-title mb-0">Tambah Kategori</h4>
</div>
<div class="card" style="max-width:520px">
    <div class="card-body p-4">
        <?php if (!empty($error)): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama']??'') ?>" placeholder="Contoh: Skincare" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kategori..."><?= htmlspecialchars($_POST['deskripsi']??'') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="index.php?page=kategori" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
