<?php
// ============================================================
// CONTROLLER KASIR
// Berkas: app/controllers/KasirController.php
// Penanggung Jawab: Rafli
// ============================================================
// Menangani halaman kasir: scan barcode, pilih barang,
// keranjang belanja, pembayaran tunai, dan struk cetak.
// ============================================================

date_default_timezone_set('Asia/Jakarta');

require_once APP_PATH . '/models/Barang.php';
require_once APP_PATH . '/models/Transaksi.php';

/**
 * Membuat URL kasir agar filter pencarian tetap tersimpan saat refresh.
 */
function url_kasir(): string
{
    $filter = array_filter([
        'cari'          => trim($_POST['cari'] ?? ($_GET['cari'] ?? '')),
        'kode_kategori' => trim($_POST['kode_kategori'] ?? ($_GET['kode_kategori'] ?? '')),
    ]);
    return 'index.php?halaman=kasir' . (!empty($filter) ? '&' . http_build_query($filter) : '');
}

/**
 * Memvalidasi metode POST dan token CSRF sebelum aksi keranjang/bayar.
 */
function cek_post_kasir(string $url_kembali): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        alihkan($url_kembali);
    }
    if (!verifikasi_token_csrf($_POST['token_csrf'] ?? '')) {
        simpan_pesan_kilat('gagal', 'Maaf, terjadi kesalahan keamanan. Silakan coba lagi.');
        alihkan($url_kembali);
    }
}

/**
 * Mengecek ketersediaan kode barang secara cepat untuk fitur scan tanpa Enter.
 */
function proses_cek_kode_kasir(PDO $pdo): void
{
    wajib_masuk();
    header('Content-Type: application/json; charset=utf-8');

    $kode   = trim($_GET['kode'] ?? '');
    $barang = $kode !== '' ? ambil_barang_berdasarkan_kode($pdo, $kode) : null;

    echo json_encode(['ada' => $barang !== null]);
    exit;
}

/**
 * Menampilkan halaman utama kasir beserta keranjang dan struk (jika baru selesai bayar).
 */
function halaman_kasir(PDO $pdo): void
{
    wajib_masuk();

    $kata_kunci        = trim($_GET['cari'] ?? '');
    $kategori_terpilih = trim($_GET['kode_kategori'] ?? '');
    $kode_struk        = trim($_GET['struk'] ?? '');

    $daftar_kategori = ambil_semua_kategori($pdo);
    $sedang_mencari  = ($kata_kunci !== '' || $kategori_terpilih !== '');
    $daftar_barang   = $sedang_mencari
        ? ambil_daftar_barang($pdo, $kata_kunci, $kategori_terpilih, '', 24, 0)
        : [];

    // Segarkan isi keranjang dari basis data agar kode barang yang berubah/dihapus tidak menghalangi pembayaran
    $keranjang_mentah = $_SESSION['keranjang'] ?? [];
    $keranjang        = [];
    $total_belanja    = 0;
    $jumlah_item      = 0;

    foreach ($keranjang_mentah as $kunci => $item) {
        $kode_item = trim((string) ($item['kode_barang'] ?? $kunci));
        $barang_db = $kode_item !== '' ? ambil_barang_berdasarkan_kode($pdo, $kode_item) : null;
        if ($barang_db === null) {
            continue;
        }

        $kunci_aman              = 'k_' . $barang_db['kode_barang'];
        $item['kode_barang']     = $barang_db['kode_barang'];
        $item['nama_barang']     = $barang_db['nama_barang'];
        $item['harga_satuan']    = (int) $barang_db['harga_jual'];
        $item['stok_maks']       = (int) $barang_db['jumlah_stok'];
        $keranjang[$kunci_aman]  = $item;

        $total_belanja += $item['harga_satuan'] * (int) $item['jumlah'];
        $jumlah_item   += (int) $item['jumlah'];
    }
    $_SESSION['keranjang'] = $keranjang;

    $struk_transaksi = $kode_struk !== '' ? ambil_transaksi_dengan_detail($pdo, $kode_struk) : null;
    $judul_halaman   = 'Kasir';

    require APP_PATH . '/views/layouts/header.php';
    require APP_PATH . '/views/layouts/sidebar.php';
    require APP_PATH . '/views/kasir/index.php';
    require APP_PATH . '/views/layouts/footer.php';
}

/**
 * Menambah barang ke keranjang lewat scan barcode atau klik tombol Tambah.
 */
function proses_tambah_keranjang(PDO $pdo): void
{
    wajib_masuk();
    $url_kembali = url_kasir();
    cek_post_kasir($url_kembali);

    $kode_barang = trim($_POST['kode_barang'] ?? '');
    if ($kode_barang === '') {
        simpan_pesan_kilat('gagal', 'Mohon scan barcode atau masukkan kode barang terlebih dahulu.');
        alihkan($url_kembali);
    }

    $barang = ambil_barang_berdasarkan_kode($pdo, $kode_barang);
    if ($barang === null) {
        simpan_pesan_kilat('gagal', 'Maaf, barang dengan kode ' . $kode_barang . ' tidak ditemukan.');
        alihkan($url_kembali);
    }

    $stok = (int) $barang['jumlah_stok'];
    if ($stok <= 0) {
        simpan_pesan_kilat('gagal', 'Maaf, stok barang ' . $barang['nama_barang'] . ' sudah habis.');
        alihkan($url_kembali);
    }

    $kunci_item  = 'k_' . $barang['kode_barang'];
    $jumlah_baru = ((int) ($_SESSION['keranjang'][$kunci_item]['jumlah'] ?? 0)) + 1;
    if ($jumlah_baru > $stok) {
        simpan_pesan_kilat('gagal', 'Maaf, jumlah yang diminta melebihi stok tersedia. Stok ' . $barang['nama_barang'] . ' saat ini: ' . $stok . ' buah.');
        alihkan($url_kembali);
    }

    $_SESSION['keranjang'][$kunci_item] = [
        'kode_barang'  => $barang['kode_barang'],
        'nama_barang'  => $barang['nama_barang'],
        'harga_satuan' => (int) $barang['harga_jual'],
        'jumlah'       => $jumlah_baru,
        'stok_maks'    => $stok,
    ];

    alihkan($url_kembali);
}

/**
 * Mengubah jumlah barang di keranjang (+ / - / ketik jumlah).
 */
function proses_ubah_jumlah_keranjang(PDO $pdo): void
{
    wajib_masuk();
    $url_kembali = url_kasir();
    cek_post_kasir($url_kembali);

    $kode_barang = trim($_POST['kode_barang'] ?? '');
    $kunci_item  = 'k_' . $kode_barang;
    if ($kode_barang === '' || !isset($_SESSION['keranjang'][$kunci_item])) {
        alihkan($url_kembali);
    }

    $mode        = $_POST['mode'] ?? '';
    $jumlah_lama = (int) $_SESSION['keranjang'][$kunci_item]['jumlah'];
    $jumlah_baru = match ($mode) {
        'tambah' => $jumlah_lama + 1,
        'kurang' => $jumlah_lama - 1,
        default  => (int) ($_POST['jumlah'] ?? 0),
    };

    if ($jumlah_baru <= 0) {
        unset($_SESSION['keranjang'][$kunci_item]);
        alihkan($url_kembali);
    }

    $barang = ambil_barang_berdasarkan_kode($pdo, $kode_barang);
    if ($barang === null || (int) $barang['jumlah_stok'] <= 0) {
        unset($_SESSION['keranjang'][$kunci_item]);
        simpan_pesan_kilat('gagal', 'Maaf, stok barang tersebut sudah habis atau tidak tersedia.');
        alihkan($url_kembali);
    }

    $stok = (int) $barang['jumlah_stok'];
    if ($jumlah_baru > $stok) {
        simpan_pesan_kilat('gagal', 'Maaf, jumlah yang diminta melebihi stok tersedia. Stok ' . $barang['nama_barang'] . ' saat ini: ' . $stok . ' buah.');
        alihkan($url_kembali);
    }

    $_SESSION['keranjang'][$kunci_item]['harga_satuan'] = (int) $barang['harga_jual'];
    $_SESSION['keranjang'][$kunci_item]['jumlah']       = $jumlah_baru;
    $_SESSION['keranjang'][$kunci_item]['stok_maks']    = $stok;

    alihkan($url_kembali);
}

/**
 * Menghapus satu barang dari keranjang belanja.
 */
function proses_hapus_item_keranjang(): void
{
    wajib_masuk();
    $url_kembali = url_kasir();
    cek_post_kasir($url_kembali);

    $kode_barang = trim($_POST['kode_barang'] ?? '');
    unset($_SESSION['keranjang']['k_' . $kode_barang]);
    unset($_SESSION['keranjang'][$kode_barang]);

    alihkan($url_kembali);
}

/**
 * Mengosongkan seluruh isi keranjang belanja.
 */
function proses_batal_transaksi(): void
{
    wajib_masuk();
    $url_kembali = url_kasir();
    cek_post_kasir($url_kembali);

    unset($_SESSION['keranjang']);
    simpan_pesan_kilat('info', 'Transaksi dibatalkan dan keranjang belanja telah dikosongkan.');

    alihkan($url_kembali);
}

/**
 * Memproses pembayaran tunai, menyimpan transaksi, dan menampilkan struk.
 */
function proses_bayar_transaksi(PDO $pdo): void
{
    wajib_masuk();
    $url_kembali = url_kasir();
    cek_post_kasir($url_kembali);

    $keranjang  = $_SESSION['keranjang'] ?? [];
    $uang_input = trim($_POST['uang_diterima'] ?? '');

    if ($uang_input === '' || !is_numeric($uang_input) || (int) $uang_input < 0) {
        simpan_pesan_kilat('gagal', 'Mohon masukkan nominal uang yang diterima dengan benar.');
        alihkan($url_kembali);
    }

    // Pastikan kode pengguna tersedia untuk relasi ke tabel pengguna
    $kode_pengguna = kode_pengguna_saat_ini();
    if ($kode_pengguna === '') {
        $kode_pengguna             = ambil_kode_pengguna_berdasarkan_id($pdo, id_pengguna_saat_ini());
        $_SESSION['pengguna_kode'] = $kode_pengguna;
    }

    if ($kode_pengguna === '') {
        simpan_pesan_kilat('gagal', 'Sesi akun tidak lengkap. Silakan keluar lalu masuk kembali.');
        alihkan($url_kembali);
    }

    $hasil = simpan_transaksi_penjualan($pdo, $kode_pengguna, $keranjang, (int) $uang_input);

    if ($hasil['sukses']) {
        unset($_SESSION['keranjang']);
        simpan_pesan_kilat('sukses', $hasil['pesan']);
        alihkan('index.php?halaman=kasir&struk=' . urlencode($hasil['kode_transaksi']));
    } else {
        simpan_pesan_kilat('gagal', $hasil['pesan']);
        alihkan($url_kembali);
    }
}
