<?php
// ============================================================
// HALAMAN UTAMA (ROUTER / TITIK MASUK)
// Berkas: public/index.php
// ============================================================
// Berkas ini menerima semua permintaan dari peramban dan
// mengarahkannya ke controller yang sesuai.
//
// Pola URL:
//   index.php?halaman=masuk          → Halaman masuk
//   index.php?halaman=kasir          → Halaman kasir
//   index.php?halaman=barang         → Halaman barang
//   index.php?halaman=kategori       → Halaman kelola kategori
//   index.php?halaman=laporan        → Halaman laporan
//   index.php?halaman=pengguna       → Halaman kelola pengguna
//   index.php?halaman=beranda        → Halaman beranda
// ============================================================

// Muat pengaturan dan fungsi bantuan
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/fungsi.php';

// Ambil halaman dan aksi dari URL
$halaman = $_GET['halaman'] ?? 'beranda';
$aksi = $_GET['aksi'] ?? 'index';

// ============================================================
// ROUTING — Mengarahkan ke Controller yang sesuai
// ============================================================

switch ($halaman) {

    // --------------------------------------------------------
    // MASUK & KELUAR (Radit)
    // --------------------------------------------------------
    case 'masuk':
        require_once APP_PATH . '/controllers/AuthController.php';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $aksi === 'proses') {
            proses_masuk($pdo);
        } else {
            halaman_masuk($pdo);
        }
        break;

    case 'keluar':
        require_once APP_PATH . '/controllers/AuthController.php';
        proses_keluar();
        break;

    // --------------------------------------------------------
    // KELOLA PENGGUNA (Radit)
    // --------------------------------------------------------
    case 'pengguna':
        require_once APP_PATH . '/controllers/AuthController.php';
        switch ($aksi) {
            case 'tambah':
                halaman_tambah_pengguna($pdo);
                break;
            case 'simpan':
                proses_tambah_pengguna($pdo);
                break;
            case 'hapus':
                proses_hapus_pengguna($pdo);
                break;
            default:
                halaman_daftar_pengguna($pdo);
                break;
        }
        break;

    // --------------------------------------------------------
    // KASIR / TRANSAKSI (Rafli)
    // --------------------------------------------------------
    case 'kasir':
        require_once APP_PATH . '/controllers/KasirController.php';
        switch ($aksi) {
            case 'tambah':
                proses_tambah_keranjang($pdo);
                break;
            case 'ubah':
                proses_ubah_jumlah_keranjang($pdo);
                break;
            case 'hapus':
                proses_hapus_item_keranjang();
                break;
            case 'batal':
                proses_batal_transaksi();
                break;
            case 'bayar':
                proses_bayar_transaksi($pdo);
                break;
            case 'cek_kode':
                proses_cek_kode_kasir($pdo);
                break;
            default:
                halaman_kasir($pdo);
                break;
        }
        break;

    // --------------------------------------------------------
    // BARANG (Rafli)
    // Mengatur daftar, tambah, dan penghapusan data barang
    // --------------------------------------------------------
    case 'barang':
        require_once APP_PATH . '/controllers/BarangController.php';
        switch ($aksi) {
            // Halaman formulir tambah barang baru
            case 'tambah':
                halaman_tambah_barang($pdo);
                break;

            // Proses simpan barang baru
            case 'simpan':
                proses_tambah_barang($pdo);
                break;

            // Halaman formulir ubah data barang
            case 'ubah':
                halaman_ubah_barang($pdo);
                break;

            // Proses simpan pembaruan data barang
            case 'perbarui':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    proses_ubah_barang($pdo);
                } else {
                    halaman_daftar_barang($pdo);
                }
                break;

            // Proses hapus barang (hanya menerima metode POST)
            case 'hapus':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    proses_hapus_barang($pdo);
                } else {
                    halaman_daftar_barang($pdo);
                }
                break;

            // Tampilan utama daftar barang
            default:
                halaman_daftar_barang($pdo);
                break;
        }
        break;

    // --------------------------------------------------------
    // --------------------------------------------------------
    // KATEGORI BARANG
    // Mengatur daftar, tambah, dan hapus kategori (Hanya Pemilik)
    // --------------------------------------------------------
    case 'kategori':
        require_once APP_PATH . '/controllers/KategoriController.php';
        switch ($aksi) {
            case 'tambah':
                halaman_tambah_kategori($pdo);
                break;
            case 'simpan':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    proses_tambah_kategori($pdo);
                } else {
                    halaman_tambah_kategori($pdo);
                }
                break;
            case 'ubah':
                halaman_ubah_kategori($pdo);
                break;
            case 'perbarui':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    proses_ubah_kategori($pdo);
                } else {
                    halaman_daftar_kategori($pdo);
                }
                break;
            case 'hapus':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    proses_hapus_kategori($pdo);
                } else {
                    halaman_daftar_kategori($pdo);
                }
                break;
            default:
                halaman_daftar_kategori($pdo);
                break;
        }
        break;

    // --------------------------------------------------------
    // LAPORAN (Kasir & Pemilik)
    // --------------------------------------------------------
    case 'laporan':
        wajib_masuk();
        // require_once APP_PATH . '/controllers/LaporanController.php';
        // Belum dikerjakan — akan dibuat oleh Elfina
        $judul_halaman = 'Laporan Penjualan';
        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/layouts/sidebar.php';
        echo '<div class="area-konten"><h1 style="font-size:28px;font-weight:700;color:var(--warna-teks-utama);">Laporan Penjualan</h1>';
        echo '<p style="font-size:16px;color:var(--warna-teks-sekunder);margin-top:8px;">Halaman ini sedang dalam tahap pengembangan oleh Elfina.</p></div>';
        require APP_PATH . '/views/layouts/footer.php';
        break;

    // --------------------------------------------------------
    // PENJUALAN BARANG & DETAIL PENJUALAN BARANG (Pemilik Toko)
    // --------------------------------------------------------
    case 'penjualanbarang':
        require_once APP_PATH . '/controllers/PenjualanController.php';
        halaman_penjualan_barang($pdo);
        break;

    case 'detailpenjualanbarang':
        require_once APP_PATH . '/controllers/PenjualanController.php';
        halaman_detail_penjualan_barang($pdo);
        break;

    // --------------------------------------------------------
    // MENU KHUSUS PEMILIK LAINNYA (Dalam Tahap Pengembangan)
    // --------------------------------------------------------
    case 'pembelianbarang':
    case 'detailpembelianbarang':
        wajib_pemilik();
        $daftar_judul_placeholder = [
            'pembelianbarang' => 'Pembelian Barang',
            'detailpembelianbarang' => 'Detail Pembelian Barang',
        ];
        $judul_halaman = $daftar_judul_placeholder[$halaman];
        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/layouts/sidebar.php';
        echo '<div class="area-konten"><h1 style="font-size:28px;font-weight:700;color:var(--warna-teks-utama);">' . e($judul_halaman) . '</h1>';
        echo '<p style="font-size:16px;color:var(--warna-teks-sekunder);margin-top:8px;">Halaman ini sedang dalam tahap pengembangan.</p></div>';
        require APP_PATH . '/views/layouts/footer.php';
        break;

    // --------------------------------------------------------
    // BERANDA (Default)
    // --------------------------------------------------------
    case 'beranda':
    default:
        wajib_masuk();
        $judul_halaman = 'Beranda';
        require APP_PATH . '/views/layouts/header.php';
        require APP_PATH . '/views/layouts/sidebar.php';
        echo '<div class="area-konten">';
        echo tampilkan_pesan_kilat();
        echo '<h1 style="font-size:28px;font-weight:700;color:var(--warna-teks-utama);">Selamat Datang di ' . e(NAMA_TOKO) . '</h1>';
        echo '<p style="font-size:16px;color:var(--warna-teks-sekunder);margin-top:8px;">Silakan pilih menu di sebelah kiri untuk memulai.</p>';
        echo '</div>';
        require APP_PATH . '/views/layouts/footer.php';
        break;
}
