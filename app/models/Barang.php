<?php
// ============================================================
// MODEL BARANG
// Berkas: app/models/Barang.php
// Penanggung Jawab: Rafli
// ============================================================
// Berisi fungsi-fungsi untuk mengelola data barang dan kategori
// di basis data.
// ============================================================

/**
 * Mengambil seluruh data kategori barang.
 */
function ambil_semua_kategori(PDO $pdo): array
{
    $sql = "SELECT id, kode_kategori, nama FROM kategori ORDER BY nama ASC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll();
}

/**
 * Membangun klausa WHERE dan parameter pencarian/penyaringan barang.
 */
function bangun_filter_barang(string $kata_kunci = '', string $kode_kategori = '', string $status_stok = ''): array
{
    $kondisi = [];
    $parameter = [];

    // Filter pencarian berdasarkan nama barang atau kode barang (parameter dipisah untuk PDO native prepare)
    if ($kata_kunci !== '') {
        $pola = '%' . $kata_kunci . '%';
        $kondisi[] = "(b.nama_barang LIKE :kata_kunci_nama OR b.kode_barang LIKE :kata_kunci_kode)";
        $parameter['kata_kunci_nama'] = $pola;
        $parameter['kata_kunci_kode'] = $pola;
    }

    // Filter berdasarkan kode kategori
    if ($kode_kategori !== '') {
        $kondisi[] = "b.kode_kategori = :kode_kategori";
        $parameter['kode_kategori'] = $kode_kategori;
    }

    // Filter berdasarkan status stok (habis, menipis, atau tersedia)
    if ($status_stok === 'habis') {
        $kondisi[] = "b.jumlah_stok <= 0";
    } elseif ($status_stok === 'menipis') {
        $kondisi[] = "b.jumlah_stok > 0 AND b.jumlah_stok <= b.batas_stok_min";
    } elseif ($status_stok === 'tersedia') {
        $kondisi[] = "b.jumlah_stok > b.batas_stok_min";
    }

    // Gabungkan seluruh kondisi filter dengan AND
    $where = empty($kondisi) ? '' : 'WHERE ' . implode(' AND ', $kondisi);

    return [$where, $parameter];
}

/**
 * Mengambil daftar barang beserta nama kategorinya dengan filter dan paginasi.
 */
function ambil_daftar_barang(
    PDO $pdo,
    string $kata_kunci = '',
    string $kode_kategori = '',
    string $status_stok = '',
    int $batas = 10,
    int $awal = 0
): array {
    [$where, $parameter] = bangun_filter_barang($kata_kunci, $kode_kategori, $status_stok);

    $sql = "SELECT b.id, b.kode_kategori, b.kode_barang, b.nama_barang, b.harga_modal, b.harga_jual, b.jumlah_stok,
                   b.batas_stok_min, b.dibuat_pada, b.diperbarui_pada,
                   k.nama AS nama_kategori
            FROM barang b
            LEFT JOIN kategori k ON b.kode_kategori = k.kode_kategori
            $where
            ORDER BY b.id DESC
            LIMIT :batas OFFSET :awal";

    // Ikat parameter filter dan angka LIMIT/OFFSET secara eksplisit sebagai integer
    $stmt = $pdo->prepare($sql);
    foreach ($parameter as $kunci => $nilai) {
        $stmt->bindValue(':' . $kunci, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':batas', $batas, PDO::PARAM_INT);
    $stmt->bindValue(':awal', $awal, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Menghitung jumlah barang sesuai filter pencarian.
 */
function hitung_daftar_barang(
    PDO $pdo,
    string $kata_kunci = '',
    string $kode_kategori = '',
    string $status_stok = ''
): int {
    [$where, $parameter] = bangun_filter_barang($kata_kunci, $kode_kategori, $status_stok);

    $sql = "SELECT COUNT(*) FROM barang b $where";
    $stmt = $pdo->prepare($sql);
    foreach ($parameter as $kunci => $nilai) {
        $stmt->bindValue(':' . $kunci, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

/**
 * Menghitung total seluruh barang di basis data.
 */
function hitung_total_barang(PDO $pdo): int
{
    $sql = "SELECT COUNT(*) FROM barang";
    $stmt = $pdo->query($sql);
    return (int) $stmt->fetchColumn();
}

/**
 * Menghitung jumlah barang yang stoknya menipis atau habis.
 */
function hitung_barang_stok_menipis(PDO $pdo): int
{
    $sql = "SELECT COUNT(*) FROM barang WHERE jumlah_stok <= batas_stok_min";
    $stmt = $pdo->query($sql);
    return (int) $stmt->fetchColumn();
}

/**
 * Mengambil satu data barang berdasarkan ID.
 */
function ambil_barang_berdasarkan_id(PDO $pdo, int $id): ?array
{
    $sql = "SELECT b.id, b.kode_kategori, b.kode_barang, b.nama_barang, b.harga_modal, b.harga_jual, b.jumlah_stok,
                   b.batas_stok_min, b.dibuat_pada, b.diperbarui_pada,
                   k.nama AS nama_kategori
            FROM barang b
            LEFT JOIN kategori k ON b.kode_kategori = k.kode_kategori
            WHERE b.id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $hasil = $stmt->fetch();
    return $hasil ?: null;
}

/**
 * Mengambil satu data barang berdasarkan kode barang (untuk scan barcode / kasir).
 */
function ambil_barang_berdasarkan_kode(PDO $pdo, string $kode_barang): ?array
{
    $sql = "SELECT b.id, b.kode_kategori, b.kode_barang, b.nama_barang, b.harga_modal, b.harga_jual, b.jumlah_stok,
                   b.batas_stok_min, b.dibuat_pada, b.diperbarui_pada,
                   k.nama AS nama_kategori
            FROM barang b
            LEFT JOIN kategori k ON b.kode_kategori = k.kode_kategori
            WHERE b.kode_barang = :kode_barang";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['kode_barang' => $kode_barang]);
    $hasil = $stmt->fetch();
    return $hasil ?: null;
}

/**
 * Memeriksa apakah nilai kolom unik barang (kode_barang/nama_barang) sudah terdaftar.
 */
function nilai_barang_sudah_ada(PDO $pdo, string $kolom, string $nilai, ?int $kecuali_id = null): bool
{
    if (!in_array($kolom, ['kode_barang', 'nama_barang'], true)) {
        return false;
    }

    if ($kecuali_id !== null) {
        $sql = "SELECT COUNT(*) FROM barang WHERE $kolom = :nilai AND id != :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['nilai' => $nilai, 'id' => $kecuali_id]);
    } else {
        $sql = "SELECT COUNT(*) FROM barang WHERE $kolom = :nilai";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['nilai' => $nilai]);
    }

    return $stmt->fetchColumn() > 0;
}

/**
 * Memeriksa apakah kode barang sudah terdaftar.
 */
function kode_barang_sudah_ada(PDO $pdo, string $kode_barang, ?int $kecuali_id = null): bool
{
    return nilai_barang_sudah_ada($pdo, 'kode_barang', $kode_barang, $kecuali_id);
}

/**
 * Memeriksa apakah nama barang sudah terdaftar.
 */
function nama_barang_sudah_ada(PDO $pdo, string $nama_barang, ?int $kecuali_id = null): bool
{
    return nilai_barang_sudah_ada($pdo, 'nama_barang', $nama_barang, $kecuali_id);
}

/**
 * Menambahkan data barang baru ke basis data.
 */
function tambah_barang(PDO $pdo, array $data): bool
{
    $sql = "INSERT INTO barang (kode_kategori, kode_barang, nama_barang, harga_modal, harga_jual, jumlah_stok, batas_stok_min)
            VALUES (:kode_kategori, :kode_barang, :nama_barang, :harga_modal, :harga_jual, :jumlah_stok, :batas_stok_min)";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'kode_kategori' => $data['kode_kategori'] !== '' ? $data['kode_kategori'] : null,
        'kode_barang' => $data['kode_barang'],
        'nama_barang' => $data['nama_barang'],
        'harga_modal' => $data['harga_modal'],
        'harga_jual' => $data['harga_jual'],
        'jumlah_stok' => $data['jumlah_stok'],
        'batas_stok_min' => $data['batas_stok_min'],
    ]);
}

/**
 * Memperbarui data barang yang sudah ada berdasarkan ID.
 */
function ubah_barang(PDO $pdo, int $id, array $data): bool
{
    $sql = "UPDATE barang
            SET kode_kategori = :kode_kategori,
                kode_barang = :kode_barang,
                nama_barang = :nama_barang,
                harga_modal = :harga_modal,
                harga_jual = :harga_jual,
                jumlah_stok = :jumlah_stok,
                batas_stok_min = :batas_stok_min
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        'id' => $id,
        'kode_kategori' => $data['kode_kategori'] !== '' ? $data['kode_kategori'] : null,
        'kode_barang' => $data['kode_barang'],
        'nama_barang' => $data['nama_barang'],
        'harga_modal' => $data['harga_modal'],
        'harga_jual' => $data['harga_jual'],
        'jumlah_stok' => $data['jumlah_stok'],
        'batas_stok_min' => $data['batas_stok_min'],
    ]);
}

/**
 * Menghapus barang berdasarkan ID.
 */
function hapus_barang(PDO $pdo, int $id): bool
{
    $sql = "DELETE FROM barang WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}
