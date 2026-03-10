<?php
/**
 * @package    KalaniCosmetic\Controllers
 * @description Controller Stok — manajemen mutasi stok produk
 */

namespace KalaniCosmetic\Controllers;

use KalaniCosmetic\Models\Admin;
use KalaniCosmetic\Models\Stok;
use KalaniCosmetic\Models\Produk;

/**
 * Class StokController
 * Mengelola semua request terkait manajemen stok.
 */
class StokController
{
    private Stok   $model;
    private Produk $produkModel;

    public function __construct()
    {
        Admin::requireLogin();
        $this->model       = new Stok();
        $this->produkModel = new Produk();
    }

    /** Halaman rekap & riwayat stok */
    public function index(): void
    {
        $rekapStok   = $this->model->getRekapStok();
        $riwayatStok = $this->model->getAll();

        // Hitung statistik menggunakan loop & array
        $totalMasuk  = 0;
        $totalKeluar = 0;
        foreach ($riwayatStok as $s) {
            if ($s['tipe'] === 'masuk')  $totalMasuk  += (int)$s['jumlah'];
            if ($s['tipe'] === 'keluar') $totalKeluar += (int)$s['jumlah'];
        }

        require_once __DIR__ . '/../views/stok/index.php';
    }

    /** Form tambah mutasi stok */
    public function create(): void
    {
        $produkList = $this->produkModel->getAll();
        $error      = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'produk_id'  => (int)($_POST['produk_id']  ?? 0),
                'jumlah'     => (int)($_POST['jumlah']     ?? 0),
                'tipe'       => $_POST['tipe']       ?? 'masuk',
                'keterangan' => htmlspecialchars(trim($_POST['keterangan'] ?? ''), ENT_QUOTES, 'UTF-8'),
            ];

            // Validasi percabangan
            if ($data['produk_id'] <= 0) {
                $error = 'Pilih produk terlebih dahulu.';
            } elseif ($data['jumlah'] <= 0) {
                $error = 'Jumlah stok harus lebih dari 0.';
            } elseif ($data['tipe'] === 'keluar' && !$this->model->isStokCukup($data['produk_id'], $data['jumlah'])) {
                $error = 'Stok tidak mencukupi untuk transaksi keluar!';
            } elseif ($this->model->create($data)) {
                header('Location: index.php?page=stok&success=Mutasi stok berhasil disimpan');
                exit;
            } else {
                $error = 'Gagal menyimpan mutasi stok.';
            }
        }

        require_once __DIR__ . '/../views/stok/create.php';
    }

    /** Hapus riwayat stok */
    public function delete(int $id): void
    {
        if ($this->model->exists($id)) {
            $this->model->delete($id);
            header('Location: index.php?page=stok&success=Riwayat stok berhasil dihapus');
        } else {
            header('Location: index.php?page=stok&error=Data tidak ditemukan');
        }
        exit;
    }
}
