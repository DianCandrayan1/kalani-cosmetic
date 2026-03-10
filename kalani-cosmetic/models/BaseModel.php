<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Abstract base model — parent class semua model
 */

namespace KalaniCosmetic\Models;

use KalaniCosmetic\Config\Database;
use PDO;

/**
 * Class BaseModel
 * Parent class abstrak yang menyediakan koneksi DB dan helper method.
 * Semua model mewarisi (inheritance) class ini.
 */
abstract class BaseModel
{
    /** @var PDO Koneksi database */
    protected PDO $db;

    /** @var string Nama tabel */
    protected string $table = '';

    /** Constructor: inisialisasi koneksi database */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Hitung total baris tabel
     * @return int
     */
    public function count(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM {$this->table}");
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Cek apakah ID ada di tabel
     * @param int $id
     * @return bool
     */
    public function exists(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return (bool) $stmt->fetch();
    }

    /**
     * Format angka ke format Rupiah
     * @param float $angka
     * @return string
     */
    public static function formatRupiah(float $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }

    /**
     * Generate kode produk unik
     * @param string $prefix
     * @return string
     */
    public static function generateKode(string $prefix = 'KLC'): string
    {
        return $prefix . '-' . strtoupper(substr(uniqid(), -6));
    }
}
