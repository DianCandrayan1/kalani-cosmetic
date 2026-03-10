<?php $pageTitle='Manajemen Stok'; $page='stok'; require_once __DIR__.'/../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="section-title mb-0">Manajemen Stok</h4>
    <a href="index.php?page=stok&action=create" class="btn btn-pink"><i class="bi bi-plus-lg me-1"></i>Tambah Mutasi</a>
</div>

<!-- Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-start border-success border-4 shadow-sm">
            <p class="mb-0 text-muted small">Total Stok Masuk</p>
            <h4 class="fw-bold text-success mb-0"><?= $totalMasuk ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-danger border-4 shadow-sm">
            <p class="mb-0 text-muted small">Total Stok Keluar</p>
            <h4 class="fw-bold text-danger mb-0"><?= $totalKeluar ?></h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-4 shadow-sm" style="border-color:var(--pink)!important">
            <p class="mb-0 text-muted small">Net Stok</p>
            <h4 class="fw-bold mb-0" style="color:var(--pink)"><?= $totalMasuk - $totalKeluar ?></h4>
        </div>
    </div>
</div>

<!-- Rekap Stok -->
<div class="card mb-4">
    <div class="card-header py-3 fw-bold"><i class="bi bi-clipboard-data me-2" style="color:var(--pink)"></i>Rekap Stok Saat Ini</div>
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Kode</th><th>Nama Produk</th><th>Merek</th><th class="text-center">Stok</th><th>Status</th></tr></thead>
            <tbody>
                <?php $no=1; foreach ($rekapStok as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><code style="font-size:.8rem"><?= htmlspecialchars($r['kode_produk']) ?></code></td>
                    <td class="fw-semibold"><?= htmlspecialchars($r['nama']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($r['merek']??'-') ?></td>
                    <td class="text-center fw-bold"><?= $r['stok_total'] ?></td>
                    <td><span class="badge badge-<?= strtolower($r['status']) === 'tersedia' ? 'tersedia' : (strtolower($r['status'])==='menipis'?'menipis':'habis') ?>"><?= $r['status'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Mutasi -->
<div class="card">
    <div class="card-header py-3 fw-bold"><i class="bi bi-clock-history me-2" style="color:var(--pink)"></i>Riwayat Mutasi Stok</div>
    <div class="card-body p-0">
        <table class="table align-middle mb-0">
            <thead><tr><th>#</th><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php if (empty($riwayatStok)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat stok</td></tr>
                <?php else: $no=1; foreach ($riwayatStok as $s):
                    $c = $s['tipe']==='masuk'?'success':($s['tipe']==='keluar'?'danger':'info'); ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><span class="fw-semibold small"><?= htmlspecialchars($s['nama_produk']) ?></span><br><span class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($s['kode_produk']) ?></span></td>
                    <td><span class="badge text-bg-<?= $c ?>"><?= ucfirst($s['tipe']) ?></span></td>
                    <td><?= $s['jumlah'] ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($s['keterangan']??'-') ?></td>
                    <td class="small"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                    <td>
                        <a href="index.php?page=stok&action=delete&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus riwayat ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__.'/../layout/footer.php'; ?>
