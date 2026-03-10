<?php
/**
 * @package    KalaniCosmetic\Models
 * @description Model Stok — mewarisi Produk, menambah fungsionalitas stok
 */

namespace KalaniCosmetic\Models;

/**
 * Class Stok
 * Mewarisi class Produk (inheritance).
 * Override getAll() — polymorphism: mengembalikan riwayat mutasi stok.
 */
class Stok extends Produk
{
    /** @var array Tipe mutasi yang valid */
    private array $tipeValid = ['masuk', 'keluar', 'penyesuaian'];

    /**
     * Ambil semua riwayat mutasi stok (OVERRIDE — Polymorphism)
     * @return array
     */
    public function getAll(): array
    {
        $sql = "SELECT s.*, p.nama AS nama_produk, p.kode_produk, p.merek
                FROM stok s
                JOIN produk p ON s.produk_id = p.id
                ORDER BY s.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Ambil stok by ID
     * @param int $id
     * @return array|false
     */
    public function getById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT s.*, p.nama AS nama_produk FROM stok s JOIN produk p ON s.produk_id = p.id WHERE s.id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Catat mutasi stok baru
     * @param array $data
     * @return bool
     */
    public function create(array $data): bool
    {
        // Validasi tipe — percabangan if/else
        if (!in_array($data['tipe'], $this->tipeValid)) {
            return false;
        }
        if ((int)$data['jumlah'] <= 0) {
            return false;
        }
        // Validasi stok keluar tidak melebihi stok tersedia
        if ($data['tipe'] === 'keluar' && !$this->isStokCukup((int)$data['produk_id'], (int)$data['jumlah'])) {
            return false;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO stok (produk_id, jumlah, tipe, keterangan) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['produk_id'],
            $data['jumlah'],
            $data['tipe'],
            $data['keterangan'] ?? ''
        ]);
    }

    /**
     * Update keterangan stok
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE stok SET keterangan = ? WHERE id = ?");
        return $stmt->execute([$data['keterangan'], $id]);
    }

    /**
     * Hapus riwayat stok
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM stok WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Hitung total stok produk
     * @param int $produkId
     * @return int
     */
    public function getTotalStok(int $produkId): int
    {
        $sql  = "SELECT COALESCE(SUM(
                    CASE WHEN tipe='masuk'       THEN  jumlah
                         WHEN tipe='keluar'      THEN -jumlah
                         WHEN tipe='penyesuaian' THEN  jumlah
                         ELSE 0 END
                 ), 0) AS total FROM stok WHERE produk_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$produkId]);
        return (int) $stmt->fetch()['total'];
    }

    /**
     * Riwayat stok per produk
     * @param int $produkId
     * @return array
     */
    public function getRiwayatByProduk(int $produkId): array
    {
        $stmt = $this->db->prepare("SELECT * FROM stok WHERE produk_id = ? ORDER BY created_at DESC");
        $stmt->execute([$produkId]);
        return $stmt->fetchAll();
    }

    /**
     * Rekap stok semua produk (menggunakan array + loop + percabangan)
     * @return array
     */
    public function getRekapStok(): array
    {
        $produkList = parent::getAll(); // panggil method parent
        $rekap      = [];

        foreach ($produkList as $p) {
            $total  = (int)$p['stok_total'];
            // Percabangan if/elseif/else
            if ($total <= 0) {
                $status = 'Habis';
                $color  = 'danger';
            } elseif ($total <= 10) {
                $status = 'Menipis';
                $color  = 'warning';
            } else {
                $status = 'Tersedia';
                $color  = 'success';
            }
            $rekap[] = [
                'id'          => $p['id'],
                'kode_produk' => $p['kode_produk'],
                'nama'        => $p['nama'],
                'merek'       => $p['merek'],
                'stok_total'  => $total,
                'status'      => $status,
                'color'       => $color,
            ];
        }
        return $rekap;
    }

    /**
     * Data mutasi per bulan untuk grafik (6 bulan terakhir)
     * @return array
     */
    public function getGrafikBulanan(): array
    {
        $sql = "SELECT
                    DATE_FORMAT(created_at, '%Y-%m') AS bulan,
                    SUM(CASE WHEN tipe='masuk'  THEN jumlah ELSE 0 END) AS masuk,
                    SUM(CASE WHEN tipe='keluar' THEN jumlah ELSE 0 END) AS keluar
                FROM stok
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY bulan ASC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Cek stok cukup untuk keluar
     * @param int $produkId
     * @param int $jumlah
     * @return bool
     */
    public function isStokCukup(int $produkId, int $jumlah): bool
    {
        return $this->getTotalStok($produkId) >= $jumlah;
    }
}
