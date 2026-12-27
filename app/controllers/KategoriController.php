<?php
// ============================================================
// CONTROLLER KATEGORI
// Berkas: app/controllers/KategoriController.php
// ============================================================
// Menangani tampilan daftar kategori, pencarian, penambahan,
// serta penghapusan kategori barang (Hanya Pemilik Toko).
// ============================================================

require_once APP_PATH . '/models/Kategori.php';

/**
 * Menampilkan halaman daftar kategori barang.
 */
function halaman_daftar_kategori(PDO $pdo): void
{
    wajib_pemilik();

    $kata_kunci      = trim($_GET['cari'] ?? '');
    $total_kategori  = hitung_total_kategori($pdo);
    $daftar_kategori = ambil_daftar_kategori($pdo, $kata_kunci);

    $judul_halaman = 'Kelola Kategori Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/kategori/daftar.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Menampilkan halaman formulir tambah kategori baru.
 */
function halaman_tambah_kategori(PDO $pdo): void
{
    wajib_pemilik();

    $kode_otomatis = buat_kode_kategori_otomatis($pdo);
    $judul_halaman = 'Tambah Kategori Baru';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/kategori/tambah.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Mengambil dan memvalidasi input formulir kategori untuk tambah maupun ubah.
 */
function ambil_dan_validasi_input_kategori(PDO $pdo, string $url_kembali, ?int $kecuali_id = null): array
{
    $kode_kategori = strtoupper(trim($_POST['kode_kategori'] ?? ''));
    $nama          = trim($_POST['nama'] ?? '');

    // Validasi kolom wajib
    if ($kode_kategori === '' || $nama === '') {
        simpan_pesan_kilat('gagal', 'Mohon lengkapi semua kolom yang bertanda bintang (*).');
        alihkan($url_kembali);
    }

    // Validasi format dan panjang kode kategori
    if (!preg_match('/^[A-Z0-9_-]{1,50}$/', $kode_kategori)) {
        simpan_pesan_kilat('gagal', 'Kode kategori hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_) tanpa spasi, maksimal 50 karakter.');
        alihkan($url_kembali);
    }

    // Validasi panjang nama kategori
    if (mb_strlen($nama, 'UTF-8') > 100) {
        simpan_pesan_kilat('gagal', 'Nama kategori maksimal terdiri dari 100 karakter.');
        alihkan($url_kembali);
    }

    // Validasi kode kategori unik
    if (kode_kategori_sudah_ada($pdo, $kode_kategori, $kecuali_id)) {
        simpan_pesan_kilat('gagal', 'Maaf, kode kategori tersebut sudah terdaftar. Silakan gunakan kode lain.');
        alihkan($url_kembali);
    }

    // Validasi nama kategori unik
    if (nama_kategori_sudah_ada($pdo, $nama, $kecuali_id)) {
        simpan_pesan_kilat('gagal', 'Maaf, kategori dengan nama tersebut sudah terdaftar. Silakan gunakan nama lain.');
        alihkan($url_kembali);
    }

    return [
        'kode_kategori' => $kode_kategori,
        'nama'          => $nama,
    ];
}

/**
 * Memproses penambahan kategori baru.
 */
function proses_tambah_kategori(PDO $pdo): void
{
    wajib_pemilik();

    // Validasi token keamanan CSRF
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan('index.php?halaman=kategori&aksi=tambah');
    }

    $data = ambil_dan_validasi_input_kategori($pdo, 'index.php?halaman=kategori&aksi=tambah');

    try {
        $berhasil = tambah_kategori($pdo, $data['kode_kategori'], $data['nama']);
        if ($berhasil) {
            simpan_pesan_kilat('sukses', 'Kategori baru berhasil ditambahkan ke daftar.');
            alihkan('index.php?halaman=kategori');
        } else {
            simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat menyimpan kategori. Silakan coba lagi.');
            alihkan('index.php?halaman=kategori&aksi=tambah');
        }
    } catch (PDOException $e) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala pada sistem saat menyimpan kategori. Silakan coba lagi.');
        alihkan('index.php?halaman=kategori&aksi=tambah');
    }
}

/**
 * Menampilkan halaman formulir ubah kategori barang.
 */
function halaman_ubah_kategori(PDO $pdo): void
{
    wajib_pemilik();

    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    $kategori = ambil_kategori_berdasarkan_id($pdo, $id);
    if ($kategori === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    $judul_halaman = 'Ubah Kategori Barang';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/kategori/ubah.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Memproses pembaruan data kategori barang.
 */
function proses_ubah_kategori(PDO $pdo): void
{
    wajib_pemilik();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan('index.php?halaman=kategori');
    }

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    $url_kembali = 'index.php?halaman=kategori&aksi=ubah&id=' . $id;

    // Validasi token keamanan CSRF
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan($url_kembali);
    }

    // Pastikan kategori memang ada di basis data
    $kategori = ambil_kategori_berdasarkan_id($pdo, $id);
    if ($kategori === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    $data = ambil_dan_validasi_input_kategori($pdo, $url_kembali, $id);

    try {
        $berhasil = ubah_kategori($pdo, $id, $data['kode_kategori'], $data['nama']);
        if ($berhasil) {
            simpan_pesan_kilat('sukses', 'Data kategori berhasil diperbarui.');
            alihkan('index.php?halaman=kategori');
        } else {
            simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat memperbarui kategori. Silakan coba lagi.');
            alihkan($url_kembali);
        }
    } catch (PDOException $e) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala pada sistem saat memperbarui kategori. Silakan coba lagi.');
        alihkan($url_kembali);
    }
}

/**
 * Memproses penghapusan kategori barang.
 */
function proses_hapus_kategori(PDO $pdo): void
{
    wajib_pemilik();

    // Validasi token keamanan CSRF
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan('index.php?halaman=kategori');
    }

    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    // Pastikan kategori memang ada di basis data
    $kategori = ambil_kategori_berdasarkan_id($pdo, $id);
    if ($kategori === null) {
        simpan_pesan_kilat('gagal', 'Maaf, data kategori tidak ditemukan.');
        alihkan('index.php?halaman=kategori');
    }

    $jumlah_barang = (int) ($kategori['jumlah_barang'] ?? 0);

    try {
        $berhasil = hapus_kategori($pdo, $id);
        if ($berhasil) {
            if ($jumlah_barang > 0) {
                simpan_pesan_kilat(
                    'sukses',
                    'Kategori ' . $kategori['nama'] . ' berhasil dihapus. Sebanyak ' . $jumlah_barang . ' barang terkait sekarang berstatus Tanpa Kategori.'
                );
            } else {
                simpan_pesan_kilat('sukses', 'Kategori berhasil dihapus dari daftar.');
            }
        } else {
            simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala saat menghapus kategori. Silakan coba lagi.');
        }
    } catch (PDOException $e) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kendala pada sistem saat menghapus kategori. Silakan coba lagi.');
    }

    alihkan('index.php?halaman=kategori');
}
