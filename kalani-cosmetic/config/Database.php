<?php
/**
 * @package    KalaniCosmetic\Config
 * @description Konfigurasi koneksi database MySQL menggunakan PDO (Singleton Pattern)
 */

namespace KalaniCosmetic\Config;

use PDO;
use PDOException;

/**
 * Class Database
 * Mengelola koneksi ke database MySQL — Singleton Pattern
 * memastikan hanya satu instance koneksi per request.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private string $host     = 'localhost';
    private string $dbname   = 'kalani_cosmetic';
    private string $username = 'root';
    private string $password = '';
    private string $charset  = 'utf8mb4';

    /** Constructor private — tidak bisa di-new dari luar */
    private function __construct()
    {
        $dsn     = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;padding:20px;background:#ffebee;color:#c62828;border-radius:8px;">
                <strong>Koneksi Database Gagal:</strong> ' . $e->getMessage() . '<br><br>
                Pastikan MySQL sudah berjalan dan database <b>kalani_cosmetic</b> sudah dibuat.</div>');
        }
    }

    /**
     * Mendapatkan instance tunggal (Singleton)
     * @return Database
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Mengembalikan objek koneksi PDO
     * @return PDO
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
