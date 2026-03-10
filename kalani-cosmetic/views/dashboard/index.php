<?php
/**
 * @view Dashboard utama — statistik & grafik
 */
use KalaniCosmetic\Models\Produk;
use KalaniCosmetic\Models\Stok;
use KalaniCosmetic\Models\Kategori;
use KalaniCosmetic\Models\BaseModel;

$produkModel  = new Produk();
$stokModel    = new Stok();
$kategoriModel= new Kategori();

$totalProduk   = $produkModel->count();
$totalKategori = $kategoriModel->count();
$semuaProduk   = $produkModel->getAll();
$lowStockList  = $produkModel->getLowStock(10);
$grafikBulanan = $stokModel->getGrafikBulanan();
$perKategori   = $produkModel->getPerKategori();

// Hitung total nilai stok & stok habis
$totalNilaiStok = 0.0;
$stokHabis      = 0;
foreach ($semuaProduk as $p) {
    $totalNilaiStok += (float)$p['harga'] * (int)$p['stok_total'];
    if ((int)$p['stok_total'] <= 0) $stokHabis++;
}

// Data grafik
$grafikLabels = [];
$grafikMasuk  = [];
$grafikKeluar = [];
foreach ($grafikBulanan as $g) {
    $grafikLabels[] = date('M Y', strtotime($g['bulan'] . '-01'));
    $grafikMasuk[]  = (int)$g['masuk'];
    $grafikKeluar[] = (int)$g['keluar'];
}

$katLabels = [];
$katData   = [];
foreach ($perKategori as $k) {
    $katLabels[] = $k['kategori'];
    $katData[]   = (int)$k['jumlah'];
}

$pageTitle = 'Dashboard';
$page      = 'dashboard';
require_once __DIR__ . '/../layout/header.php';
?>

<h4 class="section-title mb-4">Dashboard</h4>

<!-- Statistik cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e91e8c,#f06292)">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <div class="stat-num"><?= $totalProduk ?></div>
            <div class="stat-lbl">Total Produk</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#8e24aa,#ba68c8)">
            <div class="stat-icon"><i class="bi bi-tags"></i></div>
            <div class="stat-num"><?= $totalKategori ?></div>
            <div class="stat-lbl">Kategori</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e65100,#ff8a65)">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="stat-num"><?= count($lowStockList) ?></div>
            <div class="stat-lbl">Stok Menipis</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#00897b,#4db6ac)">
            <div class="stat-icon"><i class="bi bi-currency-dollar"></i></div>
            <div class="stat-num" style="font-size:1.1rem"><?= BaseModel::formatRupiah($totalNilaiStok) ?></div>
            <div class="stat-lbl">Nilai Total Stok</div>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header py-3 fw-bold">
                <i class="bi bi-bar-chart-line me-2 text-pink" style="color:var(--pink)"></i>Pergerakan Stok 6 Bulan Terakhir
            </div>
            <div class="card-body">
                <canvas id="grafikStok" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header py-3 fw-bold">
                <i class="bi bi-pie-chart me-2" style="color:var(--pink)"></i>Produk per Kategori
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="grafikKategori" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Produk Terbaru & Peringatan -->
<div class="row g-3">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-box-seam me-2" style="color:var(--pink)"></i>Produk Terbaru</span>
                <a href="index.php?page=produk" class="btn btn-sm btn-outline-pink">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>Nama Produk</th><th>Merek</th><th>Harga</th><th>Stok</th></tr></thead>
                    <tbody>
                        <?php $i=0; foreach ($semuaProduk as $p): if($i>=5)break; $i++;
                            $stok=$p['stok_total'];
                            $bc = $stok<=0?'badge-habis':($stok<=10?'badge-menipis':'badge-tersedia');
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
                            <td class="text-muted small"><?= htmlspecialchars($p['merek']??'-') ?></td>
                            <td><?= BaseModel::formatRupiah((float)$p['harga']) ?></td>
                            <td><span class="badge <?= $bc ?>"><?= $stok ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <?php if (!empty($lowStockList)): ?>
        <div class="card border-0" style="background:#fff5fb">
            <div class="card-header py-3 fw-bold" style="background:#fff5fb">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Stok Perlu Diisi
            </div>
            <div class="card-body py-2">
                <?php foreach ($lowStockList as $p): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="fw-semibold small"><?= htmlspecialchars($p['nama']) ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?= htmlspecialchars($p['merek']??'') ?></div>
                    </div>
                    <span class="badge <?= (int)$p['stok_total']<=0?'badge-habis':'badge-menipis' ?>">
                        <?= $p['stok_total'] ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="card text-center p-4">
            <i class="bi bi-check-circle-fill text-success display-4"></i>
            <p class="mt-3 fw-semibold text-success">Semua stok aman!</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Chart.js (External Library) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels  = <?= json_encode($grafikLabels) ?>;
const masuk   = <?= json_encode($grafikMasuk)  ?>;
const keluar  = <?= json_encode($grafikKeluar) ?>;
const katLbl  = <?= json_encode($katLabels)    ?>;
const katDat  = <?= json_encode($katData)      ?>;

// Grafik bar stok bulanan
new Chart(document.getElementById('grafikStok'), {
    type: 'bar',
    data: {
        labels,
        datasets: [
            { label: 'Stok Masuk',  data: masuk,  backgroundColor: 'rgba(233,30,140,.7)', borderRadius: 6 },
            { label: 'Stok Keluar', data: keluar, backgroundColor: 'rgba(194,24,91,.4)',  borderRadius: 6 },
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'top' } } }
});

// Grafik donut per kategori
new Chart(document.getElementById('grafikKategori'), {
    type: 'doughnut',
    data: {
        labels: katLbl,
        datasets: [{ data: katDat,
            backgroundColor: ['#e91e8c','#f48fb1','#8e24aa','#ba68c8','#e65100','#ff8a65'],
            borderWidth: 2
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels:{ font:{size:11} } } } }
});
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>
