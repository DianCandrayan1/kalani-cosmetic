<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Model Admin — autentikasi dan manajemen akun admin
 */

namespace KalaniCosmetic\Models;

/**
 * Class Admin
 * Mewarisi BaseModel, menangani login, register, dan session admin.
 */
class Admin extends BaseModel implements CrudInterface
{
    protected string $table = 'admin';

    /**
     * Ambil semua admin
     * @return array
     */
    public function getAll(): array
    {
        return $this->db->query("SELECT id, nama, username, created_at FROM admin ORDER BY id ASC")->fetchAll();
    }

    /**
     * Ambil admin by ID
     * @param int $id
     * @return array|false
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT id, nama, username FROM admin WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Daftar admin baru
     * @param array $data [nama, username, password]
     * @return bool
     */
    public function create(array $data): bool
    {
        // Cek username sudah dipakai
        if ($this->usernameExists($data['username'])) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO admin (nama, username, password) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['nama'],
            $data['username'],
            password_hash($data['password'], PASSWORD_BCRYPT)
        ]);
    }

    /**
     * Update data admin
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE admin SET nama = ?, username = ? WHERE id = ?");
        return $stmt->execute([$data['nama'], $data['username'], $id]);
    }

    /**
     * Hapus admin
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM admin WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Verifikasi login
     * @param string $username
     * @param string $password
     * @return array|false
     */
    public function login(string $username, string $password): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        return false;
    }

    /**
     * Cek username sudah terdaftar
     * @param string $username
     * @param int    $excludeId
     * @return bool
     */
    public function usernameExists(string $username, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM admin WHERE username = ? AND id != ?");
        $stmt->execute([$username, $excludeId]);
        return (bool) $stmt->fetch();
    }

    /** Cek session login @return bool */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
    }

    /** Simpan session @param array $admin */
    public static function setSession(array $admin): void
    {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['nama'];
        $_SESSION['admin_user'] = $admin['username'];
    }

    /** Hapus session (logout) */
    public static function destroySession(): void
    {
        session_unset();
        session_destroy();
    }

    /** Redirect ke login jika belum login */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            header('Location: index.php?page=login');
            exit;
        }
    }
}
