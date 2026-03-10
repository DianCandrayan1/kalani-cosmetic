<?php
/**
 * @package    KalaniCosmetic\Controllers
 * @description Controller Kategori — CRUD kategori produk
 */

namespace KalaniCosmetic\Controllers;

use KalaniCosmetic\Models\Admin;
use KalaniCosmetic\Models\Kategori;

/**
 * Class KategoriController
 * Mengelola semua request CRUD kategori.
 */
class KategoriController
{
    private Kategori $model;

    public function __construct()
    {
        Admin::requireLogin();
        $this->model = new Kategori();
    }

    /** Daftar kategori */
    public function index(): void
    {
        $kategoriList = $this->model->getAll();
        require_once __DIR__ . '/../views/kategori/index.php';
    }

    /** Tambah kategori */
    public function create(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama'      => $_POST['nama']      ?? '',
                'deskripsi' => $_POST['deskripsi'] ?? '',
            ];

            if (empty(trim($data['nama']))) {
                $error = 'Nama kategori wajib diisi.';
            } elseif ($this->model->create($data)) {
                header('Location: index.php?page=kategori&success=Kategori berhasil ditambahkan');
                exit;
            } else {
                $error = 'Gagal menyimpan kategori.';
            }
        }
        require_once __DIR__ . '/../views/kategori/create.php';
    }

    /** Edit kategori */
    public function edit(int $id): void
    {
        $kategori = $this->model->getById($id);
        if (!$kategori) {
            header('Location: index.php?page=kategori&error=Kategori tidak ditemukan');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama'      => $_POST['nama']      ?? '',
                'deskripsi' => $_POST['deskripsi'] ?? '',
            ];

            if (empty(trim($data['nama']))) {
                $error = 'Nama kategori wajib diisi.';
            } elseif ($this->model->update($id, $data)) {
                header('Location: index.php?page=kategori&success=Kategori berhasil diperbarui');
                exit;
            } else {
                $error = 'Gagal memperbarui kategori.';
            }
        }
        require_once __DIR__ . '/../views/kategori/edit.php';
    }

    /** Hapus kategori */
    public function delete(int $id): void
    {
        if ($this->model->exists($id)) {
            $this->model->delete($id);
            header('Location: index.php?page=kategori&success=Kategori berhasil dihapus');
        } else {
            header('Location: index.php?page=kategori&error=Kategori tidak ditemukan');
        }
        exit;
    }
}
