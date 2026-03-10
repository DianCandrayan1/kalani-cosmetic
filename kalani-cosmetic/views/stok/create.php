<?php $pageTitle='Tambah Mutasi Stok'; $page='stok'; require_once __DIR__.'/../layout/header.php'; ?>
<div class="d-flex align-items-center mb-4">
    <a href="index.php?page=stok" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="section-title mb-0">Tambah Mutasi Stok</h4>
</div>
<div class="card" style="max-width:580px">
    <div class="card-body p-4">
        <?php if (!empty($error)): ?><div class="alert alert-danger py-2 small"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Produk <span class="text-danger">*</span></label>
                <select name="produk_id" class="form-select" id="produkSelect" required>
                    <option value="">-- Pilih Produk --</option>
                    <?php foreach ($produkList as $p): ?>
                    <option value="<?= $p['id'] ?>" data-stok="<?= $p['stok_total'] ?>"
                        <?= (($_POST['produk_id']??'')==$p['id'])?'selected':'' ?>>
                        <?= htmlspecialchars($p['kode_produk'].' - '.$p['nama'].' ('.$p['merek'].')') ?>
                        (Stok: <?= $p['stok_total'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <div id="stokInfo" class="form-text"></div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Tipe Mutasi <span class="text-danger">*</span></label>
                <select name="tipe" class="form-select" required>
                    <option value="masuk"       <?= (($_POST['tipe']??'masuk')==='masuk')?'selected':'' ?>>📦 Stok Masuk</option>
                    <option value="keluar"      <?= (($_POST['tipe']??'')==='keluar')?'selected':'' ?>>📤 Stok Keluar</option>
                    <option value="penyesuaian" <?= (($_POST['tipe']??'')==='penyesuaian')?'selected':'' ?>>🔄 Penyesuaian</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="jumlah" class="form-control" min="1" value="<?= htmlspecialchars($_POST['jumlah']??'1') ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Restock dari supplier" value="<?= htmlspecialchars($_POST['keterangan']??'') ?>">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-pink"><i class="bi bi-save me-1"></i>Simpan</button>
                <a href="index.php?page=stok" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<script>
document.getElementById('produkSelect').addEventListener('change', function() {
    const opt  = this.options[this.selectedIndex];
    const stok = opt.dataset.stok;
    const info = document.getElementById('stokInfo');
    if (stok !== undefined && stok !== '') {
        const s = parseInt(stok);
        info.innerHTML = `Stok tersedia: <strong>${s}</strong>`;
        info.className = s <= 10 ? 'form-text text-danger fw-semibold' : 'form-text text-success';
    } else { info.innerHTML = ''; }
});
</script>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
