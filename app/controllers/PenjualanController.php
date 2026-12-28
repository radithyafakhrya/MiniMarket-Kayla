<?php
// ============================================================
// CONTROLLER PENJUALAN BARANG
// Berkas: app/controllers/PenjualanController.php
// ============================================================
// Menangani tampilan daftar penjualan barang dan detail
// penjualan barang (Hanya Baca / khusus Pemilik Toko).
// ============================================================

require_once APP_PATH . '/models/Transaksi.php';

/**
 * Menampilkan halaman daftar penjualan barang (transaksi).
 */
function halaman_penjualan_barang(PDO $pdo): void
{
    wajib_pemilik();

    $kata_kunci       = trim($_GET['cari'] ?? '');
    $tanggal          = trim($_GET['tanggal'] ?? '');
    $sedang_disaring  = ($kata_kunci !== '' || $tanggal !== '');

    $daftar_penjualan = ambil_daftar_penjualan($pdo, $kata_kunci, $tanggal);
    $ringkasan        = hitung_ringkasan_penjualan($pdo, $kata_kunci, $tanggal);
    $judul_halaman    = 'Penjualan Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/penjualan/daftar.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Menampilkan halaman rincian detail penjualan barang.
 */
function halaman_detail_penjualan_barang(PDO $pdo): void
{
    wajib_pemilik();

    $kode_transaksi  = trim($_GET['kode_transaksi'] ?? '');
    $tanggal         = trim($_GET['tanggal'] ?? '');
    $kata_kunci      = trim($_GET['cari'] ?? '');
    $sedang_disaring = ($kode_transaksi !== '' || $tanggal !== '' || $kata_kunci !== '');

    $daftar_detail    = ambil_daftar_detail_penjualan($pdo, $kode_transaksi, $tanggal, $kata_kunci);
    $ringkasan        = hitung_ringkasan_detail_penjualan($pdo, $kode_transaksi, $tanggal, $kata_kunci);
    $judul_halaman    = 'Detail Penjualan Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/penjualan/detail.php';
    require APP_PATH . '/views/layouts/footer.php';
}
