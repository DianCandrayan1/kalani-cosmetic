<?php $pageTitle='Edit Produk'; $page='produk'; require_once __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center mb-4">
    <a href="index.php?page=produk" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="section-title mb-0">Edit Produk</h4>
</div>
<div class="card" style="max-width:680px">
    <div class="card-body p-4">
        <?php if (!empty($error)): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">Kode Produk <span class="text-danger">*</span></label>
                    <input type="text" name="kode_produk" class="form-control" value="<?= htmlspecialchars($_POST['kode_produk']??$produk['kode_produk']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">Merek</label>
                    <input type="text" name="merek" class="form-control" value="<?= htmlspecialchars($_POST['merek']??$produk['merek']??'') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama']??$produk['nama']) ?>" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" min="0" step="500" value="<?= htmlspecialchars($_POST['harga']??$produk['harga']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategoriList as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= (($_POST['kategori_id']??$produk['kategori_id'])==$k['id'])?'selected':'' ?>><?= htmlspecialchars($k['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($_POST['deskripsi']??$produk['deskripsi']??'') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Update Produk</button>
                <a href="index.php?page=produk" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
