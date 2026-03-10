<?php
use KalaniCosmetic\Models\BaseModel;
$pageTitle='Produk'; $page='produk';
require_once __DIR__.'/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="section-title mb-0">Manajemen Produk</h4>
    <a href="index.php?page=produk&action=create" class="btn btn-pink"><i class="bi bi-plus-lg me-1"></i>Tambah Produk</a>
</div>

<form method="GET" class="mb-3">
    <input type="hidden" name="page" value="produk">
    <div class="input-group" style="max-width:420px">
        <input type="text" name="search" class="form-control" placeholder="Cari nama, kode, atau merek..."
               value="<?= htmlspecialchars($keyword??'') ?>">
        <button class="btn btn-outline-pink" type="submit"><i class="bi bi-search"></i></button>
        <?php if (!empty($keyword)): ?>
        <a href="index.php?page=produk" class="btn btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Kode</th><th>Nama Produk</th><th>Merek</th><th>Kategori</th><th>Harga</th><th>Stok</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($produkList)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4"><i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada produk</td></tr>
                <?php else: $no=1; foreach ($produkList as $p):
                    $stok = (int)$p['stok_total'];
                    $bc   = $stok<=0?'badge-habis':($stok<=10?'badge-menipis':'badge-tersedia');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code style="font-size:.8rem"><?= htmlspecialchars($p['kode_produk']) ?></code></td>
                    <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($p['merek']??'-') ?></td>
                    <td><span class="badge" style="background:var(--pink-light);color:var(--pink-dark)"><?= htmlspecialchars($p['nama_kategori']??'-') ?></span></td>
                    <td><?= BaseModel::formatRupiah((float)$p['harga']) ?></td>
                    <td><span class="badge <?= $bc ?>"><?= $stok ?></span></td>
                    <td class="text-center">
                        <a href="index.php?page=produk&action=detail&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="index.php?page=produk&action=edit&id=<?= $p['id'] ?>"   class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?page=produk&action=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus produk ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer text-muted small">Total: <strong><?= $totalProduk ?></strong> produk</div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
