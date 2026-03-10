<?php
/**
 * @package    KalaniCosmetic\Controllers
 * @description Controller Produk — CRUD produk kosmetik & skincare
 */

namespace KalaniCosmetic\Controllers;

use KalaniCosmetic\Models\Admin;
use KalaniCosmetic\Models\Produk;
use KalaniCosmetic\Models\Kategori;
use KalaniCosmetic\Models\BaseModel;

/**
 * Class ProdukController
 * Mengelola semua request CRUD produk.
 */
class ProdukController
{
    private Produk   $model;
    private Kategori $kategoriModel;

    public function __construct()
    {
        Admin::requireLogin();
        $this->model         = new Produk();
        $this->kategoriModel = new Kategori();
    }

    /** Daftar produk */
    public function index(): void
    {
        $keyword    = $_GET['search'] ?? '';
        $produkList = !empty($keyword)
            ? $this->model->search($keyword)
            : $this->model->getAll();

        $totalProduk = $this->model->count();
        $lowStock    = $this->model->getLowStock(10);
        require_once __DIR__ . '/../views/produk/index.php';
    }

    /** Form tambah produk */
    public function create(): void
    {
        $kategoriList = $this->kategoriModel->getDropdown();
        $kodeAuto     = BaseModel::generateKode('KLC');
        $error        = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data  = $this->sanitize($_POST);
            $errs  = $this->validate($data);

            if (!empty($errs)) {
                $error = implode('<br>', $errs);
            } elseif ($this->model->create($data)) {
                header('Location: index.php?page=produk&success=Produk berhasil ditambahkan');
                exit;
            } else {
                $error = 'Gagal menyimpan produk.';
            }
        }
        require_once __DIR__ . '/../views/produk/create.php';
    }

    /** Form edit produk */
    public function edit(int $id): void
    {
        $produk       = $this->model->getById($id);
        $kategoriList = $this->kategoriModel->getDropdown();
        $error        = '';

        if (!$produk) {
            header('Location: index.php?page=produk&error=Produk tidak ditemukan');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->sanitize($_POST);
            $errs = $this->validate($data);

            if (!empty($errs)) {
                $error = implode('<br>', $errs);
            } elseif ($this->model->update($id, $data)) {
                header('Location: index.php?page=produk&success=Produk berhasil diperbarui');
                exit;
            } else {
                $error = 'Gagal memperbarui produk.';
            }
        }
        require_once __DIR__ . '/../views/produk/edit.php';
    }

    /** Detail produk */
    public function detail(int $id): void
    {
        $produk = $this->model->getById($id);
        if (!$produk) {
            header('Location: index.php?page=produk&error=Produk tidak ditemukan');
            exit;
        }
        require_once __DIR__ . '/../views/produk/detail.php';
    }

    /** Hapus produk */
    public function delete(int $id): void
    {
        $this->model->exists($id)
            ? $this->model->delete($id) && header('Location: index.php?page=produk&success=Produk berhasil dihapus')
            : header('Location: index.php?page=produk&error=Produk tidak ditemukan');
        exit;
    }

    /** Sanitasi input */
    private function sanitize(array $post): array
    {
        $clean = [];
        $fields = ['kode_produk', 'nama', 'merek', 'deskripsi', 'harga', 'kategori_id'];
        foreach ($fields as $f) {
            if ($f === 'harga') {
                $clean[$f] = (float) str_replace(['.', ','], ['', '.'], $post[$f] ?? '0');
            } elseif ($f === 'kategori_id') {
                $clean[$f] = !empty($post[$f]) ? (int)$post[$f] : null;
            } else {
                $clean[$f] = htmlspecialchars(trim($post[$f] ?? ''), ENT_QUOTES, 'UTF-8');
            }
        }
        return $clean;
    }

    /** Validasi input produk @return array error */
    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['kode_produk'])) $errors[] = 'Kode produk wajib diisi';
        if (empty($data['nama']))        $errors[] = 'Nama produk wajib diisi';
        if ($data['harga'] < 0)          $errors[] = 'Harga tidak boleh negatif';
        return $errors;
    }
}
