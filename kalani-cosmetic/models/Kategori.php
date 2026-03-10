<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Model Kategori — CRUD kategori produk kosmetik
 */

namespace KalaniCosmetic\Models;

/**
 * Class Kategori
 * Mewarisi BaseModel dan mengimplementasikan CrudInterface.
 */
class Kategori extends BaseModel implements CrudInterface
{
    protected string $table = 'kategori';

    /**
     * Ambil semua kategori beserta jumlah produknya
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT k.*, COUNT(p.id) AS jumlah_produk
                FROM kategori k
                LEFT JOIN produk p ON k.id = p.kategori_id
                GROUP BY k.id
                ORDER BY k.nama ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Ambil kategori by ID
     * @param int $id
     * @return array|false
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM kategori WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Tambah kategori baru
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("INSERT INTO kategori (nama, deskripsi) VALUES (?, ?)");
        return $stmt->execute([
            htmlspecialchars(trim($data['nama']), ENT_QUOTES, 'UTF-8'),
            htmlspecialchars(trim($data['deskripsi'] ?? ''), ENT_QUOTES, 'UTF-8'),
        ]);
    }

    /**
     * Update kategori
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE kategori SET nama = ?, deskripsi = ? WHERE id = ?");
        return $stmt->execute([
            htmlspecialchars(trim($data['nama']), ENT_QUOTES, 'UTF-8'),
            htmlspecialchars(trim($data['deskripsi'] ?? ''), ENT_QUOTES, 'UTF-8'),
            $id
        ]);
    }

    /**
     * Hapus kategori
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM kategori WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Ambil semua kategori untuk dropdown (simple)
     * @return array
     */
    public function getDropdown(): array
    {
        return $this->db->query("SELECT id, nama FROM kategori ORDER BY nama ASC")->fetchAll();
    }
}
