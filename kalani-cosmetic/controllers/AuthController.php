<?php
/**
 * @package    KalaniCosmetic\Controllers
 * @description Controller autentikasi — login, logout, daftar admin
 */

namespace KalaniCosmetic\Controllers;

use KalaniCosmetic\Models\Admin;

/**
 * Class AuthController
 * Mengelola proses autentikasi admin.
 */
class AuthController
{
    private Admin $model;

    public function __construct()
    {
        $this->model = new Admin();
    }

    /** Halaman login */
    public function login(): void
    {
        if (Admin::isLoggedIn()) { header('Location: index.php'); exit; }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($password)) {
                $error = 'Username dan password wajib diisi.';
            } else {
                $admin = $this->model->login($username, $password);
                if ($admin) {
                    Admin::setSession($admin);
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Username atau password salah!';
                }
            }
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /** Halaman daftar admin baru */
    public function register(): void
    {
        Admin::requireLogin();
        $error   = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama'     => htmlspecialchars(trim($_POST['nama']     ?? ''), ENT_QUOTES, 'UTF-8'),
                'username' => htmlspecialchars(trim($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'password' => $_POST['password'] ?? '',
            ];
            $konfirmasi = $_POST['konfirmasi'] ?? '';

            // Validasi menggunakan array error
            $errors = [];
            if (empty($data['nama']))     $errors[] = 'Nama wajib diisi';
            if (empty($data['username'])) $errors[] = 'Username wajib diisi';
            if (strlen($data['password']) < 6) $errors[] = 'Password minimal 6 karakter';
            if ($data['password'] !== $konfirmasi) $errors[] = 'Konfirmasi password tidak cocok';

            if (!empty($errors)) {
                $error = implode('<br>', $errors);
            } elseif ($this->model->usernameExists($data['username'])) {
                $error = 'Username sudah digunakan!';
            } else {
                if ($this->model->create($data)) {
                    $success = 'Admin baru berhasil didaftarkan!';
                } else {
                    $error = 'Gagal mendaftarkan admin.';
                }
            }
        }

        $adminList = $this->model->getAll();
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /** Hapus admin */
    public function deleteAdmin(int $id): void
    {
        Admin::requireLogin();
        // Tidak bisa hapus diri sendiri
        if ($id === (int)$_SESSION['admin_id']) {
            header('Location: index.php?page=register&error=Tidak bisa menghapus akun sendiri');
            exit;
        }
        $this->model->delete($id);
        header('Location: index.php?page=register&success=Admin berhasil dihapus');
        exit;
    }

    /** Logout */
    public function logout(): void
    {
        Admin::destroySession();
        header('Location: index.php?page=login&success=Berhasil logout');
        exit;
    }
}
