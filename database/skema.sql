-- ============================================================
-- SKEMA BASIS DATA — MESIN KASIR BERBASIS WEB
-- ============================================================
-- Berkas ini berisi seluruh struktur tabel untuk sistem kasir.
-- Jalankan berkas ini di phpMyAdmin atau terminal MySQL.
-- ============================================================

-- Membuat basis data
CREATE DATABASE IF NOT EXISTS kasir_toko
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE kasir_toko;

-- ============================================================
-- BAGIAN 1: TABEL PENGGUNA (Radit)
-- ============================================================

-- Tabel utama pengguna (pemilik toko dan kasir)
CREATE TABLE IF NOT EXISTS pengguna (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_pengguna   VARCHAR(50)     NOT NULL UNIQUE,
    nama_lengkap    VARCHAR(100)    NOT NULL,
    nama_pengguna   VARCHAR(50)     NOT NULL UNIQUE,
    kata_sandi      VARCHAR(255)    NOT NULL,
    peran           ENUM('pemilik', 'kasir') NOT NULL DEFAULT 'kasir',
    dibuat_pada     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel pencatatan percobaan masuk (untuk perlindungan brute force)
CREATE TABLE IF NOT EXISTS percobaan_masuk (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengguna   VARCHAR(50)     NOT NULL,
    alamat_ip       VARCHAR(45)     NOT NULL,
    waktu_percobaan DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_percobaan (nama_pengguna, alamat_ip, waktu_percobaan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Menyisipkan akun pemilik toko bawaan
-- Kata sandi bawaan: "pemilik123" (sudah di-hash dengan password_hash)
-- PENTING: Segera ubah kata sandi ini setelah pertama kali masuk!
-- ============================================================
INSERT INTO pengguna (kode_pengguna, nama_lengkap, nama_pengguna, kata_sandi, peran) VALUES
('PGN001', 'Pemilik Toko', 'pemilik', '$2y$10$YJGfrOjVbNxkPGE8gN8oXOKz.sBdTq9fVHfGk3kR6Oa0eBm.Xz6Wy', 'pemilik');

-- ============================================================
-- BAGIAN 2: TABEL KATEGORI DAN BARANG (Rafli)
-- ============================================================
-- Silakan tambahkan tabel kategori dan barang di sini.

CREATE TABLE IF NOT EXISTS kategori (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_kategori   VARCHAR(50)     NOT NULL UNIQUE,
    nama            VARCHAR(100)    NOT NULL UNIQUE,
    dibuat_pada     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS barang (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_kategori   VARCHAR(50)     NULL,         -- Relasi ke kategori.kode_kategori
    kode_barang     VARCHAR(50)     NOT NULL UNIQUE,
    nama_barang     VARCHAR(150)    NOT NULL UNIQUE,
    harga_modal     INT             NOT NULL DEFAULT 0,
    harga_jual      INT             NOT NULL DEFAULT 0,
    jumlah_stok     INT             NOT NULL DEFAULT 0,
    batas_stok_min  INT             NOT NULL DEFAULT 5,
    dibuat_pada     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (kode_kategori) REFERENCES kategori(kode_kategori) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BAGIAN 3: TABEL TRANSAKSI (Rafli)
-- ============================================================
-- Silakan tambahkan tabel transaksi dan detail_transaksi di sini.

CREATE TABLE IF NOT EXISTS transaksi (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_transaksi  VARCHAR(50)     NOT NULL UNIQUE,
    kode_pengguna   VARCHAR(50)     NOT NULL,
    total           INT             NOT NULL DEFAULT 0,
    uang_diterima   INT             NOT NULL DEFAULT 0,
    kembalian       INT             NOT NULL DEFAULT 0,
    tanggal         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (kode_pengguna) REFERENCES pengguna(kode_pengguna) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    kode_detail_transaksi   VARCHAR(50)     NOT NULL UNIQUE,
    kode_transaksi          VARCHAR(50)     NOT NULL,
    kode_barang             VARCHAR(50)     NOT NULL,
    nama_barang             VARCHAR(150)    NOT NULL,
    harga_satuan            INT             NOT NULL DEFAULT 0,
    jumlah                  INT             NOT NULL DEFAULT 1,
    subtotal                INT             NOT NULL DEFAULT 0,

    FOREIGN KEY (kode_transaksi) REFERENCES transaksi(kode_transaksi) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (kode_barang) REFERENCES barang(kode_barang) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- BAGIAN 4: TABEL PEMBELIAN BARANG (Stok Masuk)
-- ============================================================

-- Tabel utama pembelian barang dari pemasok
CREATE TABLE IF NOT EXISTS pembelian (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    kode_pembelian  VARCHAR(50)     NOT NULL UNIQUE,
    kode_pengguna   VARCHAR(50)     NOT NULL,
    pemasok         VARCHAR(150)    NOT NULL,
    total           INT             NOT NULL DEFAULT 0,
    tanggal         DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (kode_pengguna) REFERENCES pengguna(kode_pengguna) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel rincian barang yang dibeli pada setiap transaksi pembelian
CREATE TABLE IF NOT EXISTS detail_pembelian (
    id                      INT AUTO_INCREMENT PRIMARY KEY,
    kode_detail_pembelian   VARCHAR(50)     NOT NULL UNIQUE,
    kode_pembelian          VARCHAR(50)     NOT NULL,
    kode_barang             VARCHAR(50)     NOT NULL,
    nama_barang             VARCHAR(150)    NOT NULL,
    harga_beli              INT             NOT NULL DEFAULT 0,
    jumlah                  INT             NOT NULL DEFAULT 1,
    subtotal                INT             NOT NULL DEFAULT 0,

    FOREIGN KEY (kode_pembelian) REFERENCES pembelian(kode_pembelian) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (kode_barang) REFERENCES barang(kode_barang) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Sisipkan kategori contoh
-- ============================================================
INSERT INTO kategori (kode_kategori, nama) VALUES
('KAT001', 'Makanan Ringan'),
('KAT002', 'Minuman'),
('KAT003', 'Kebutuhan Pokok'),
('KAT004', 'Peralatan Mandi'),
('KAT005', 'Peralatan Rumah Tangga');
