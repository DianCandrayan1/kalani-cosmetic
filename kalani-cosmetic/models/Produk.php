<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Model Produk — CRUD produk kosmetik & skincare
 */

namespace KalaniCosmetic\Models;

/**
 * Class Produk
 * Mewarisi BaseModel dan mengimplementasikan CrudInterface.
 * Polymorphism: getAll() di-override di class Stok.
 */
class Produk extends BaseModel implements CrudInterface
{
    protected string $table = 'produk';

    /** @var array Kolom yang diizinkan diisi */
    private array $fillable = ['kode_produk', 'nama', 'merek', 'deskripsi', 'harga', 'kategori_id'];

    /**
     * Ambil semua produk + nama kategori + total stok
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT p.*, k.nama AS nama_kategori,
                       COALESCE(SUM(
                           CASE WHEN s.tipe = 'masuk'       THEN  s.jumlah
                                WHEN s.tipe = 'keluar'      THEN -s.jumlah
                                WHEN s.tipe = 'penyesuaian' THEN  s.jumlah
                                ELSE 0 END
                       ), 0) AS stok_total
                FROM produk p
                LEFT JOIN kategori k ON p.kategori_id = k.id
                LEFT JOIN stok s     ON p.id = s.produk_id
                GROUP BY p.id
                ORDER BY p.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Ambil produk by ID + stok total
     * @param int $id
     * @return array|false
     */
    public function getById(int $id): array|false
    {
        $sql  = "SELECT p.*, k.nama AS nama_kategori,
                        COALESCE(SUM(
                            CASE WHEN s.tipe='masuk'       THEN  s.jumlah
                                 WHEN s.tipe='keluar'      THEN -s.jumlah
                                 WHEN s.tipe='penyesuaian' THEN  s.jumlah
                                 ELSE 0 END
                        ), 0) AS stok_total
                 FROM produk p
                 LEFT JOIN kategori k ON p.kategori_id = k.id
                 LEFT JOIN stok s     ON p.id = s.produk_id
                 WHERE p.id = ?
                 GROUP BY p.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Tambah produk baru
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        $filtered = $this->filterFillable($data);
        $cols     = implode(', ', array_keys($filtered));
        $params   = implode(', ', array_fill(0, count($filtered), '?'));
        $stmt     = $this->db->prepare("INSERT INTO {$this->table} ({$cols}) VALUES ({$params})");
        return $stmt->execute(array_values($filtered));
    }

    /**
     * Update produk
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $filtered = $this->filterFillable($data);
        $set      = implode(' = ?, ', array_keys($filtered)) . ' = ?';
        $values   = array_values($filtered);
        $values[] = $id;
        $stmt     = $this->db->prepare("UPDATE {$this->table} SET {$set} WHERE id = ?");
        return $stmt->execute($values);
    }

    /**
     * Hapus produk
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Cari produk by nama / kode / merek
     * @param string $keyword
     * @return array
     */
    public function search(string $keyword): array
    {
        $like = "%{$keyword}%";
        $sql  = "SELECT p.*, k.nama AS nama_kategori,
                        COALESCE(SUM(
                            CASE WHEN s.tipe='masuk' THEN s.jumlah
                                 WHEN s.tipe='keluar' THEN -s.jumlah
                                 ELSE 0 END
                        ), 0) AS stok_total
                 FROM produk p
                 LEFT JOIN kategori k ON p.kategori_id = k.id
                 LEFT JOIN stok s     ON p.id = s.produk_id
                 WHERE p.nama LIKE ? OR p.kode_produk LIKE ? OR p.merek LIKE ?
                 GROUP BY p.id ORDER BY p.nama ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    /**
     * Produk dengan stok menipis
     * @param int $threshold
     * @return array
     */
    public function getLowStock(int $threshold = 10): array
    {
        // Gunakan array untuk menampung hasil filter
        $all      = $this->getAll();
        $result   = [];
        foreach ($all as $p) {
            if ((int)$p['stok_total'] <= $threshold) {
                $result[] = $p;
            }
        }
        return $result;
    }

    /**
     * Data produk per kategori untuk grafik
     * @return array
     */
    public function getPerKategori(): array
    {
        $sql = "SELECT k.nama AS kategori, COUNT(p.id) AS jumlah
                FROM kategori k
                LEFT JOIN produk p ON k.id = p.kategori_id
                GROUP BY k.id ORDER BY jumlah DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Filter hanya kolom yang diizinkan
     * @param array $data
     * @return array
     */
    private function filterFillable(array $data): array
    {
        return array_filter(
            $data,
            fn($k) => in_array($k, $this->fillable),
            ARRAY_FILTER_USE_KEY
        );
    }
}
