-- =============================================
-- Database : kalani_cosmetic
-- Aplikasi : Kalani Cosmetic
-- Deskripsi: Sistem Manajemen Produk & Stok Kosmetik
-- =============================================

CREATE DATABASE IF NOT EXISTS kalani_cosmetic
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kalani_cosmetic;

-- -----------------------------------------------
-- Tabel admin
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS admin (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100)  NOT NULL,
    username   VARCHAR(50)   NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Tabel kategori
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(100) NOT NULL,
    deskripsi  TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Tabel produk
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk  VARCHAR(20)    NOT NULL UNIQUE,
    nama         VARCHAR(150)   NOT NULL,
    merek        VARCHAR(100)   DEFAULT NULL,
    deskripsi    TEXT,
    harga        DECIMAL(15,2)  NOT NULL DEFAULT 0,
    kategori_id  INT,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Tabel stok
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS stok (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    produk_id   INT NOT NULL,
    jumlah      INT NOT NULL DEFAULT 0,
    tipe        ENUM('masuk','keluar','penyesuaian') NOT NULL DEFAULT 'masuk',
    keterangan  VARCHAR(255),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -----------------------------------------------
-- Data awal admin (password: admin123)
-- -----------------------------------------------
INSERT INTO admin (nama, username, password) VALUES
('Super Admin', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- -----------------------------------------------
-- Data awal kategori
-- -----------------------------------------------
INSERT INTO kategori (nama, deskripsi) VALUES
('Skincare', 'Produk perawatan kulit wajah dan tubuh'),
('Makeup', 'Produk riasan wajah'),
('Lip Care', 'Produk perawatan dan riasan bibir'),
('Suncare', 'Produk perlindungan dari sinar matahari'),
('Body Care', 'Produk perawatan tubuh'),
('Hair Care', 'Produk perawatan rambut');

-- -----------------------------------------------
-- Data awal produk
-- -----------------------------------------------
INSERT INTO produk (kode_produk, nama, merek, deskripsi, harga, kategori_id) VALUES
('KLC-001', 'Serum Vitamin C Brightening', 'Somethinc', 'Serum vitamin C untuk mencerahkan kulit wajah', 189000, 1),
('KLC-002', 'Cushion Foundation SPF50', 'Wardah', 'Foundation cushion dengan SPF50, coverage sedang', 145000, 2),
('KLC-003', 'Lip Butter Peach', 'Emina', 'Lip butter pelembab bibir aroma peach', 55000, 3),
('KLC-004', 'Sunscreen SPF50 PA+++', 'Azarine', 'Sunscreen ringan tidak lengket, cocok kulit berminyak', 98000, 4),
('KLC-005', 'Body Lotion Glowing', 'Scarlett', 'Body lotion dengan efek glowing tahan lama', 75000, 5),
('KLC-006', 'Moisturizer Acne Control', 'NPURE', 'Pelembab khusus kulit berjerawat dengan niacinamide', 125000, 1),
('KLC-007', 'Eyeshadow Palette 12 Warna', 'BLP Beauty', 'Palet eyeshadow 12 warna pigmented', 210000, 2),
('KLC-008', 'Hair Mask Keratin', 'TRESemme', 'Masker rambut keratin untuk rambut rusak', 65000, 6);

-- -----------------------------------------------
-- Data awal stok
-- -----------------------------------------------
INSERT INTO stok (produk_id, jumlah, tipe, keterangan) VALUES
(1, 50, 'masuk', 'Stok awal'),
(2, 40, 'masuk', 'Stok awal'),
(3, 80, 'masuk', 'Stok awal'),
(4, 60, 'masuk', 'Stok awal'),
(5, 45, 'masuk', 'Stok awal'),
(6, 30, 'masuk', 'Stok awal'),
(7, 25, 'masuk', 'Stok awal'),
(8, 35, 'masuk', 'Stok awal');
