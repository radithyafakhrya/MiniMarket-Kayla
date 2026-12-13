<?php
// ============================================================
// CONTROLLER BARANG
// Berkas: app/controllers/BarangController.php
// Penanggung Jawab: Elfina
// ============================================================
// Menangani tampilan daftar barang, pencarian, penyaringan,
// paginasi, serta penghapusan barang.
// ============================================================

require_once APP_PATH . '/models/Barang.php';

/**
 * Menampilkan halaman daftar barang.
 */
function halaman_daftar_barang(PDO $pdo): void
{
    // Pastikan pengguna sudah masuk (Pemilik & Kasir boleh melihat daftar barang)
    wajib_masuk();

    // Ambil kata kunci pencarian dan filter dari parameter URL (GET)
    $kata_kunci           = trim($_GET['cari'] ?? '');
    $kategori_terpilih    = trim($_GET['kode_kategori'] ?? '');
    $status_stok_terpilih = trim($_GET['status_stok'] ?? '');

    // Pengaturan paginasi (6 barang per halaman agar pas di satu layar)
    $per_halaman          = 6;
    $halaman_aktif        = max(1, (int) ($_GET['hal'] ?? 1));

    // Ambil data kategori, statistik ringkasan, dan jumlah data hasil filter
    $daftar_kategori      = ambil_semua_kategori($pdo);
    $total_barang         = hitung_total_barang($pdo);
    $jumlah_stok_menipis  = hitung_barang_stok_menipis($pdo);
    $total_data_tersaring = hitung_daftar_barang($pdo, $kata_kunci, $kategori_terpilih, $status_stok_terpilih);

    // Hitung total halaman dan pastikan nomor halaman aktif tidak melebihi batas
    $total_halaman        = max(1, (int) ceil($total_data_tersaring / $per_halaman));
    if ($halaman_aktif > $total_halaman) {
        $halaman_aktif = $total_halaman;
    }

    // Hitung offset SQL lalu ambil daftar barang untuk halaman yang dibuka
    $awal           = ($halaman_aktif - 1) * $per_halaman;
    $daftar_barang  = ambil_daftar_barang($pdo, $kata_kunci, $kategori_terpilih, $status_stok_terpilih, $per_halaman, $awal);

    // Hitung rentang nomor barang yang sedang ditampilkan (contoh: "Menampilkan 1 - 6")
    $mulai_data     = $total_data_tersaring > 0 ? $awal + 1 : 0;
    $akhir_data     = $total_data_tersaring > 0 ? min($awal + count($daftar_barang), $total_data_tersaring) : 0;

    // Susun query string agar filter tetap terbawa saat berpindah halaman paginasi
    $parameter_filter = [];
    if ($kata_kunci !== '') {
        $parameter_filter['cari'] = $kata_kunci;
    }
    if ($kategori_terpilih !== '') {
        $parameter_filter['kode_kategori'] = $kategori_terpilih;
    }
    if ($status_stok_terpilih !== '') {
        $parameter_filter['status_stok'] = $status_stok_terpilih;
    }
    $query_filter = !empty($parameter_filter) ? '&' . http_build_query($parameter_filter) : '';

    // Muat tata letak dan tampilan daftar barang
    $judul_halaman = 'Kelola Data Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/barang/daftar.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Memproses penghapusan barang (Hanya Pemilik Toko).
 */
function proses_hapus_barang(PDO $pdo): void
{
    // Hanya Pemilik Toko yang berhak menghapus barang
    wajib_pemilik();

    // Validasi token keamanan CSRF dari formulir hapus
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan('index.php?halaman=barang');
    }

    // Ambil dan validasi ID barang yang akan dihapus
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    // Pastikan barang memang ada di basis data
    $barang = ambil_barang_berdasarkan_id($pdo, $id);
    if ($barang === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    // Hapus barang; tangani error jika barang sudah terikat dengan riwayat transaksi
    try {
        $berhasil = hapus_barang($pdo, $id);
        if ($berhasil) {
            simpan_pesan_kilat('sukses', 'Barang berhasil dihapus dari daftar.');
        } else {
            simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat menghapus barang. Silakan coba lagi.');
        }
    } catch (PDOException $e) {
        simpan_pesan_kilat('gagal', 'Maaf, barang ini tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.');
    }

    alihkan('index.php?halaman=barang');
}
