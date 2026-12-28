<?php
// ============================================================
// MODEL TRANSAKSI
// Berkas: app/models/Transaksi.php
// Penanggung Jawab: Rafli
// ============================================================
// Berisi fungsi-fungsi sederhana untuk menyimpan transaksi
// penjualan, mengurangi stok barang, dan mengambil data struk.
// ============================================================

/**
 * Membuat kode transaksi otomatis (contoh: TRX001, TRX002).
 */
function buat_kode_transaksi_otomatis(PDO $pdo): string
{
    $urut = (int) $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM transaksi")->fetchColumn();
    return 'TRX' . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
}

/**
 * Mengambil kode pengguna dari ID pengguna (cadangan jika belum ada di sesi).
 */
function ambil_kode_pengguna_berdasarkan_id(PDO $pdo, int $id): string
{
    $stmt = $pdo->prepare("SELECT kode_pengguna FROM pengguna WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return (string) ($stmt->fetchColumn() ?: '');
}

/**
 * Menyimpan transaksi penjualan, detail transaksi, dan mengurangi stok barang.
 */
function simpan_transaksi_penjualan(PDO $pdo, string $kode_pengguna, array $keranjang, int $uang_diterima): array
{
    if (empty($keranjang)) {
        return ['sukses' => false, 'pesan' => 'Keranjang belanja masih kosong. Silakan pilih barang terlebih dahulu.'];
    }

    // 1. Cek stok & harga terbaru dari database lalu hitung total
    $daftar_item = [];
    $total       = 0;
    $stmt_barang = $pdo->prepare("SELECT kode_barang, nama_barang, harga_jual, jumlah_stok FROM barang WHERE kode_barang = :kode");

    foreach ($keranjang as $kunci => $item) {
        $kode_barang = trim((string) ($item['kode_barang'] ?? $kunci));
        $jumlah      = (int) ($item['jumlah'] ?? 0);
        if ($kode_barang === '' || $jumlah <= 0) {
            continue;
        }

        $stmt_barang->execute(['kode' => $kode_barang]);
        $barang = $stmt_barang->fetch();

        if (!$barang) {
            return ['sukses' => false, 'pesan' => 'Maaf, barang ' . ($item['nama_barang'] ?? $kode_barang) . ' tidak ditemukan.'];
        }
        if ((int) $barang['jumlah_stok'] <= 0) {
            return ['sukses' => false, 'pesan' => 'Maaf, stok barang ' . $barang['nama_barang'] . ' sudah habis.'];
        }
        if ($jumlah > (int) $barang['jumlah_stok']) {
            return ['sukses' => false, 'pesan' => 'Maaf, jumlah yang diminta melebihi stok tersedia. Stok ' . $barang['nama_barang'] . ' saat ini: ' . (int) $barang['jumlah_stok'] . ' buah.'];
        }

        $subtotal     = (int) $barang['harga_jual'] * $jumlah;
        $total       += $subtotal;
        $daftar_item[] = [
            'kode_barang'  => $barang['kode_barang'],
            'nama_barang'  => $barang['nama_barang'],
            'harga_satuan' => (int) $barang['harga_jual'],
            'jumlah'       => $jumlah,
            'subtotal'     => $subtotal,
        ];
    }

    if (empty($daftar_item) || $total <= 0) {
        return ['sukses' => false, 'pesan' => 'Keranjang belanja masih kosong. Silakan pilih barang terlebih dahulu.'];
    }
    if ($uang_diterima < $total) {
        return ['sukses' => false, 'pesan' => 'Uang yang diterima belum mencukupi. Kekurangan: ' . format_rupiah($total - $uang_diterima) . '.'];
    }

    // 2. Simpan ke tabel transaksi, detail_transaksi, dan kurangi stok barang
    try {
        $pdo->beginTransaction();

        $kode_transaksi = buat_kode_transaksi_otomatis($pdo);
        $kembalian      = $uang_diterima - $total;

        $stmt_transaksi = $pdo->prepare(
            "INSERT INTO transaksi (kode_transaksi, kode_pengguna, total, uang_diterima, kembalian, tanggal)
             VALUES (:kode_transaksi, :kode_pengguna, :total, :uang_diterima, :kembalian, :tanggal)"
        );
        $stmt_transaksi->execute([
            'kode_transaksi' => $kode_transaksi,
            'kode_pengguna'  => $kode_pengguna,
            'total'          => $total,
            'uang_diterima'  => $uang_diterima,
            'kembalian'      => $kembalian,
            'tanggal'        => date('Y-m-d H:i:s'),
        ]);

        $stmt_detail = $pdo->prepare(
            "INSERT INTO detail_transaksi (kode_detail_transaksi, kode_transaksi, kode_barang, nama_barang, harga_satuan, jumlah, subtotal)
             VALUES (:kode_detail, :kode_transaksi, :kode_barang, :nama_barang, :harga_satuan, :jumlah, :subtotal)"
        );
        $stmt_stok = $pdo->prepare("UPDATE barang SET jumlah_stok = jumlah_stok - :jumlah WHERE kode_barang = :kode_barang");

        $urut_detail = (int) $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM detail_transaksi")->fetchColumn();

        foreach ($daftar_item as $detail) {
            $stmt_detail->execute([
                'kode_detail'    => 'DTR' . str_pad((string) $urut_detail++, 3, '0', STR_PAD_LEFT),
                'kode_transaksi' => $kode_transaksi,
                'kode_barang'    => $detail['kode_barang'],
                'nama_barang'    => $detail['nama_barang'],
                'harga_satuan'   => $detail['harga_satuan'],
                'jumlah'         => $detail['jumlah'],
                'subtotal'       => $detail['subtotal'],
            ]);

            $stmt_stok->execute([
                'jumlah'      => $detail['jumlah'],
                'kode_barang' => $detail['kode_barang'],
            ]);
        }

        $pdo->commit();
        return ['sukses' => true, 'kode_transaksi' => $kode_transaksi, 'pesan' => 'Transaksi berhasil disimpan. Terima kasih!'];
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['sukses' => false, 'pesan' => 'Maaf, terjadi kendala saat menyimpan transaksi. Silakan coba lagi.'];
    }
}

/**
 * Mengambil data transaksi beserta rincian barangnya untuk struk belanja.
 */
function ambil_transaksi_dengan_detail(PDO $pdo, string $kode_transaksi): ?array
{
    $stmt = $pdo->prepare(
        "SELECT t.kode_transaksi, t.total, t.uang_diterima, t.kembalian, t.tanggal, p.nama_lengkap AS nama_kasir
         FROM transaksi t
         LEFT JOIN pengguna p ON t.kode_pengguna = p.kode_pengguna
         WHERE t.kode_transaksi = :kode_transaksi"
    );
    $stmt->execute(['kode_transaksi' => $kode_transaksi]);
    $transaksi = $stmt->fetch();

    if (!$transaksi) {
        return null;
    }

    $stmt_detail = $pdo->prepare(
        "SELECT kode_barang, nama_barang, harga_satuan, jumlah, subtotal
         FROM detail_transaksi
         WHERE kode_transaksi = :kode_transaksi
         ORDER BY id ASC"
    );
    $stmt_detail->execute(['kode_transaksi' => $kode_transaksi]);
    $transaksi['detail'] = $stmt_detail->fetchAll();

    return $transaksi;
}

// ============================================================
// FUNGSI DAFTAR PENJUALAN & DETAIL PENJUALAN (Pemilik Toko)
// ============================================================

/**
 * Membangun klausa WHERE dan parameter filter untuk daftar penjualan barang.
 */
function bangun_filter_penjualan(string $kata_kunci = '', string $tanggal = ''): array
{
    $kondisi   = [];
    $parameter = [];

    if ($kata_kunci !== '') {
        $pola = '%' . $kata_kunci . '%';
        $kondisi[]                = "(t.kode_transaksi LIKE :cari_kode OR p.nama_lengkap LIKE :cari_kasir)";
        $parameter['cari_kode']   = $pola;
        $parameter['cari_kasir']  = $pola;
    }

    if ($tanggal !== '') {
        $kondisi[]            = "DATE(t.tanggal) = :tanggal";
        $parameter['tanggal'] = $tanggal;
    }

    $where = empty($kondisi) ? '' : 'WHERE ' . implode(' AND ', $kondisi);
    return [$where, $parameter];
}

/**
 * Mengambil daftar transaksi penjualan barang beserta nama kasir (urut terbaru).
 */
function ambil_daftar_penjualan(PDO $pdo, string $kata_kunci = '', string $tanggal = ''): array
{
    [$where, $parameter] = bangun_filter_penjualan($kata_kunci, $tanggal);

    $sql = "SELECT t.id, t.kode_transaksi, t.kode_pengguna, t.total, t.uang_diterima, t.kembalian, t.tanggal,
                   p.nama_lengkap AS nama_kasir
            FROM transaksi t
            LEFT JOIN pengguna p ON t.kode_pengguna = p.kode_pengguna
            $where
            ORDER BY t.tanggal DESC, t.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    return $stmt->fetchAll();
}

/**
 * Menghitung jumlah transaksi dan total pendapatan sesuai filter penjualan.
 */
function hitung_ringkasan_penjualan(PDO $pdo, string $kata_kunci = '', string $tanggal = ''): array
{
    [$where, $parameter] = bangun_filter_penjualan($kata_kunci, $tanggal);

    $sql = "SELECT COUNT(*) AS total_transaksi,
                   COALESCE(SUM(t.total), 0) AS total_pendapatan
            FROM transaksi t
            LEFT JOIN pengguna p ON t.kode_pengguna = p.kode_pengguna
            $where";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    $hasil = $stmt->fetch();

    return [
        'total_transaksi'  => (int) ($hasil['total_transaksi'] ?? 0),
        'total_pendapatan' => (int) ($hasil['total_pendapatan'] ?? 0),
    ];
}

/**
 * Membangun klausa WHERE dan parameter filter untuk daftar detail penjualan barang.
 */
function bangun_filter_detail_penjualan(string $kode_transaksi = '', string $tanggal = '', string $kata_kunci = ''): array
{
    $kondisi   = [];
    $parameter = [];

    if ($kode_transaksi !== '') {
        $kondisi[]                   = "dt.kode_transaksi = :kode_transaksi";
        $parameter['kode_transaksi'] = $kode_transaksi;
    }

    if ($tanggal !== '') {
        $kondisi[]            = "DATE(t.tanggal) = :tanggal";
        $parameter['tanggal'] = $tanggal;
    }

    if ($kata_kunci !== '') {
        $pola = '%' . $kata_kunci . '%';
        $kondisi[]                   = "(dt.kode_barang LIKE :cari_kode OR dt.nama_barang LIKE :cari_nama OR dt.kode_transaksi LIKE :cari_trx)";
        $parameter['cari_kode']      = $pola;
        $parameter['cari_nama']      = $pola;
        $parameter['cari_trx']       = $pola;
    }

    $where = empty($kondisi) ? '' : 'WHERE ' . implode(' AND ', $kondisi);
    return [$where, $parameter];
}

/**
 * Mengambil daftar rincian barang terjual beserta tanggal transaksinya.
 */
function ambil_daftar_detail_penjualan(PDO $pdo, string $kode_transaksi = '', string $tanggal = '', string $kata_kunci = ''): array
{
    [$where, $parameter] = bangun_filter_detail_penjualan($kode_transaksi, $tanggal, $kata_kunci);
    $urutan              = $kode_transaksi !== '' ? 'ORDER BY dt.id ASC' : 'ORDER BY t.tanggal DESC, dt.id DESC';

    $sql = "SELECT dt.id, dt.kode_detail_transaksi, dt.kode_transaksi, dt.kode_barang,
                   dt.nama_barang, dt.harga_satuan, dt.jumlah, dt.subtotal,
                   t.tanggal
            FROM detail_transaksi dt
            INNER JOIN transaksi t ON dt.kode_transaksi = t.kode_transaksi
            $where
            $urutan";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    return $stmt->fetchAll();
}

/**
 * Menghitung ringkasan jumlah barang terjual dan total subtotal sesuai filter detail penjualan.
 */
function hitung_ringkasan_detail_penjualan(PDO $pdo, string $kode_transaksi = '', string $tanggal = '', string $kata_kunci = ''): array
{
    [$where, $parameter] = bangun_filter_detail_penjualan($kode_transaksi, $tanggal, $kata_kunci);

    $sql = "SELECT COUNT(*) AS total_baris,
                   COALESCE(SUM(dt.jumlah), 0) AS total_jumlah,
                   COALESCE(SUM(dt.subtotal), 0) AS total_subtotal
            FROM detail_transaksi dt
            INNER JOIN transaksi t ON dt.kode_transaksi = t.kode_transaksi
            $where";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parameter);
    $hasil = $stmt->fetch();

    return [
        'total_baris'    => (int) ($hasil['total_baris'] ?? 0),
        'total_jumlah'   => (int) ($hasil['total_jumlah'] ?? 0),
        'total_subtotal' => (int) ($hasil['total_subtotal'] ?? 0),
    ];
}
