<?php $pageTitle='Kategori'; $page='kategori'; require_once __DIR__.'/../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="section-title mb-0">Manajemen Kategori</h4>
    <a href="index.php?page=kategori&action=create" class="btn btn-pink"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead><tr><th>#</th><th>Nama Kategori</th><th>Deskripsi</th><th class="text-center">Jumlah Produk</th><th class="text-center">Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($kategoriList)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4"><i class="bi bi-inbox d-block fs-2 mb-2"></i>Belum ada kategori</td></tr>
                <?php else: $no=1; foreach ($kategoriList as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($k['nama']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($k['deskripsi']??'-') ?></td>
                    <td class="text-center">
                        <span class="badge" style="background:var(--pink-light);color:var(--pink-dark);font-size:.8rem">
                            <?= $k['jumlah_produk'] ?> produk
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="index.php?page=kategori&action=edit&id=<?= $k['id'] ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?page=kategori&action=delete&id=<?= $k['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
