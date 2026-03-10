<?php
use KalaniCosmetic\Models\Stok;
use KalaniCosmetic\Models\BaseModel;
$stokModel = new Stok();
$riwayat   = $stokModel->getRiwayatByProduk((int)$produk['id']);
$pageTitle = 'Detail Produk'; $page = 'produk';
require_once __DIR__.'/../layout/header.php'; ?>

<div class="d-flex align-items-center mb-4">
    <a href="index.php?page=produk" class="btn btn-sm btn-outline-secondary me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="section-title mb-0">Detail Produk</h4>
</div>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-4">
                <?php $stok=(int)$produk['stok_total']; $bc=$stok<=0?'badge-habis':($stok<=10?'badge-menipis':'badge-tersedia'); ?>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars($produk['nama']) ?></h5>
                <p class="text-muted small mb-3"><?= htmlspecialchars($produk['merek']??'') ?> &bull; <code><?= htmlspecialchars($produk['kode_produk']) ?></code></p>
                <table class="table table-sm table-borderless small">
                    <tr><th style="width:110px;color:var(--pink-dark)">Kategori</th><td><?= htmlspecialchars($produk['nama_kategori']??'-') ?></td></tr>
                    <tr><th style="color:var(--pink-dark)">Harga</th><td class="fw-bold"><?= BaseModel::formatRupiah((float)$produk['harga']) ?></td></tr>
                    <tr><th style="color:var(--pink-dark)">Stok</th><td><strong><?= $stok ?></strong> <span class="badge <?= $bc ?> ms-1"><?= $stok<=0?'Habis':($stok<=10?'Menipis':'Tersedia') ?></span></td></tr>
                    <tr><th style="color:var(--pink-dark)">Deskripsi</th><td><?= nl2br(htmlspecialchars($produk['deskripsi']??'-')) ?></td></tr>
                </table>
                <div class="d-flex gap-2 mt-3">
                    <a href="index.php?page=produk&action=edit&id=<?= $produk['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
                    <a href="index.php?page=stok&action=create" class="btn btn-sm btn-pink"><i class="bi bi-plus me-1"></i>Tambah Stok</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3 fw-bold"><i class="bi bi-clock-history me-2" style="color:var(--pink)"></i>Riwayat Mutasi Stok</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Tanggal</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        <?php if (empty($riwayat)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat</td></tr>
                        <?php else: foreach ($riwayat as $r):
                            $c = $r['tipe']==='masuk'?'success':($r['tipe']==='keluar'?'danger':'info'); ?>
                        <tr>
                            <td class="small"><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
                            <td><span class="badge text-bg-<?= $c ?>"><?= ucfirst($r['tipe']) ?></span></td>
                            <td><?= $r['jumlah'] ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($r['keterangan']??'-') ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
