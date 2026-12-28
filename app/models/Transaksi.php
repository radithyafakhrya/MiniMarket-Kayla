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
