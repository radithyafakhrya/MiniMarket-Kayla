<?php
// ============================================================
// CONTROLLER BARANG
// Berkas: app/controllers/BarangController.php
// Penanggung Jawab: Rafli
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
 * Menampilkan halaman formulir tambah barang baru (Hanya Pemilik Toko).
 */
function halaman_tambah_barang(PDO $pdo): void
{
    // Pastikan hanya Pemilik Toko yang bisa membuka halaman tambah barang
    wajib_pemilik();

    // Ambil daftar kategori untuk pilihan dropdown pada formulir
    $daftar_kategori = ambil_semua_kategori($pdo);
    $judul_halaman   = 'Tambah Barang Baru';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/barang/tambah.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Mengambil dan memvalidasi input formulir barang untuk tambah maupun ubah.
 */
function ambil_dan_validasi_input_barang(PDO $pdo, string $url_kembali, ?int $kecuali_id = null): array
{
    $kode_barang          = trim($_POST['kode_barang'] ?? '');
    $nama_barang          = trim($_POST['nama_barang'] ?? '');
    $kode_kategori        = trim($_POST['kode_kategori'] ?? '');
    $harga_modal_input    = trim($_POST['harga_modal'] ?? '0');
    $harga_jual_input     = trim($_POST['harga_jual'] ?? '');
    $jumlah_stok_input    = trim($_POST['jumlah_stok'] ?? '0');
    $batas_stok_min_input = trim($_POST['batas_stok_min'] ?? '5');

    // Validasi kolom wajib (kode_barang, nama_barang, dan harga_jual)
    if ($kode_barang === '' || $nama_barang === '' || $harga_jual_input === '') {
        simpan_pesan_kilat('gagal', 'Mohon lengkapi semua kolom yang bertanda bintang (*).');
        alihkan($url_kembali);
    }

    // Validasi nilai angka pada harga dan stok
    $harga_modal    = $harga_modal_input === '' ? 0 : (int) $harga_modal_input;
    $harga_jual     = (int) $harga_jual_input;
    $jumlah_stok    = $jumlah_stok_input === '' ? 0 : (int) $jumlah_stok_input;
    $batas_stok_min = $batas_stok_min_input === '' ? 5 : (int) $batas_stok_min_input;

    if ($harga_jual <= 0) {
        simpan_pesan_kilat('gagal', 'Mohon masukkan harga jual yang valid (harus lebih besar dari Rp0).');
        alihkan($url_kembali);
    }

    if ($harga_modal < 0) {
        simpan_pesan_kilat('gagal', 'Mohon masukkan harga modal yang valid (tidak boleh kurang dari Rp0).');
        alihkan($url_kembali);
    }

    if ($jumlah_stok < 0) {
        simpan_pesan_kilat('gagal', 'Mohon masukkan jumlah stok yang valid (tidak boleh kurang dari 0).');
        alihkan($url_kembali);
    }

    if ($batas_stok_min < 0) {
        simpan_pesan_kilat('gagal', 'Mohon masukkan batas stok minimum yang valid (tidak boleh kurang dari 0).');
        alihkan($url_kembali);
    }

    // Pastikan kode barang dan nama barang belum terdaftar pada barang lain
    if (kode_barang_sudah_ada($pdo, $kode_barang, $kecuali_id)) {
        simpan_pesan_kilat('gagal', 'Maaf, kode barang tersebut sudah terdaftar. Silakan gunakan kode yang berbeda.');
        alihkan($url_kembali);
    }

    if (nama_barang_sudah_ada($pdo, $nama_barang, $kecuali_id)) {
        simpan_pesan_kilat('gagal', 'Maaf, barang dengan nama tersebut sudah terdaftar. Silakan gunakan nama yang berbeda atau perbarui barang yang sudah ada.');
        alihkan($url_kembali);
    }

    return [
        'kode_kategori'  => $kode_kategori,
        'kode_barang'    => $kode_barang,
        'nama_barang'    => $nama_barang,
        'harga_modal'    => $harga_modal,
        'harga_jual'     => $harga_jual,
        'jumlah_stok'    => $jumlah_stok,
        'batas_stok_min' => $batas_stok_min,
    ];
}

/**
 * Memproses penyimpanan data barang baru (Hanya Pemilik Toko).
 */
function proses_tambah_barang(PDO $pdo): void
{
    // Pastikan hanya Pemilik Toko yang dapat menyimpan barang baru
    wajib_pemilik();

    // Hanya terima pengiriman formulir melalui metode POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan('index.php?halaman=barang&aksi=tambah');
    }

    // Validasi token keamanan CSRF
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan('index.php?halaman=barang&aksi=tambah');
    }

    $data = ambil_dan_validasi_input_barang($pdo, 'index.php?halaman=barang&aksi=tambah');

    // Simpan barang baru ke basis data
    $berhasil = tambah_barang($pdo, $data);

    if ($berhasil) {
        simpan_pesan_kilat('sukses', 'Barang berhasil ditambahkan ke daftar.');
        alihkan('index.php?halaman=barang');
    } else {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat menyimpan data barang. Silakan coba lagi.');
        alihkan('index.php?halaman=barang&aksi=tambah');
    }
}

/**
 * Menampilkan halaman formulir ubah data barang (Hanya Pemilik Toko).
 */
function halaman_ubah_barang(PDO $pdo): void
{
    wajib_pemilik();

    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    $barang = ambil_barang_berdasarkan_id($pdo, $id);
    if ($barang === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    $daftar_kategori = ambil_semua_kategori($pdo);
    $judul_halaman   = 'Ubah Data Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/barang/ubah.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Memproses pembaruan data barang (Hanya Pemilik Toko).
 */
function proses_ubah_barang(PDO $pdo): void
{
    wajib_pemilik();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan('index.php?halaman=barang');
    }

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    $url_kembali = 'index.php?halaman=barang&aksi=ubah&id=' . $id;

    // Validasi token keamanan CSRF
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan($url_kembali);
    }

    // Pastikan barang memang ada di basis data
    $barang = ambil_barang_berdasarkan_id($pdo, $id);
    if ($barang === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data barang tidak ditemukan.');
        alihkan('index.php?halaman=barang');
    }

    $data = ambil_dan_validasi_input_barang($pdo, $url_kembali, $id);

    try {
        $berhasil = ubah_barang($pdo, $id, $data);
        if ($berhasil) {
            simpan_pesan_kilat('sukses', 'Data barang berhasil diperbarui.');
            alihkan('index.php?halaman=barang');
        } else {
            simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat memperbarui data barang. Silakan coba lagi.');
            alihkan($url_kembali);
        }
    } catch (PDOException $e) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala pada sistem saat memperbarui data barang. Silakan coba lagi.');
        alihkan($url_kembali);
    }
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
