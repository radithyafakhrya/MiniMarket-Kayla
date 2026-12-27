<?php
// ============================================================
// MODEL KATEGORI
// Berkas: app/models/Kategori.php
// ============================================================
// Berisi fungsi-fungsi untuk mengelola data kategori barang
// di basis data.
// ============================================================

/**
 * Mengambil daftar kategori beserta jumlah barang di masing-masing kategori.
 * Mendukung pencarian berdasarkan kode atau nama kategori.
 */
function ambil_daftar_kategori(PDO $pdo, string $kata_kunci = ''): array
{
    $parameter = [];
    $where     = '';

    if ($kata_kunci !== '') {
        $pola = '%' . $kata_kunci . '%';
        $where = "WHERE (k.nama LIKE :kata_kunci_nama OR k.kode_kategori LIKE :kata_kunci_kode)";
        $parameter['kata_kunci_nama'] = $pola;
        $parameter['kata_kunci_kode'] = $pola;
    }

    $sql = "SELECT k.id, k.kode_kategori, k.nama, k.dibuat_pada,
                   COUNT(b.id) AS jumlah_barang
            FROM kategori k
            LEFT JOIN barang b ON b.kode_kategori = k.kode_kategori
            $where
            GROUP BY k.id, k.kode_kategori, k.nama, k.dibuat_pada
            ORDER BY k.kode_kategori ASC";

    $stmt = $pdo->prepare($sql);
    foreach ($parameter as $kunci => $nilai) {
        $stmt->bindValue(':' . $kunci, $nilai, PDO::PARAM_STR);
    }
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Mengambil satu data kategori berdasarkan ID beserta jumlah barangnya.
 */
function ambil_kategori_berdasarkan_id(PDO $pdo, int $id): ?array
{
    $sql = "SELECT k.id, k.kode_kategori, k.nama, k.dibuat_pada,
                   COUNT(b.id) AS jumlah_barang
            FROM kategori k
            LEFT JOIN barang b ON b.kode_kategori = k.kode_kategori
            WHERE k.id = :id
            GROUP BY k.id, k.kode_kategori, k.nama, k.dibuat_pada";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);
    $hasil = $stmt->fetch();

    return $hasil ?: null;
}

/**
 * Menghitung total seluruh kategori di basis data.
 */
function hitung_total_kategori(PDO $pdo): int
{
    $sql  = "SELECT COUNT(*) FROM kategori";
    $stmt = $pdo->query($sql);
    return (int) $stmt->fetchColumn();
}

/**
 * Memeriksa apakah kode kategori sudah terdaftar.
 */
function kode_kategori_sudah_ada(PDO $pdo, string $kode_kategori, ?int $kecuali_id = null): bool
{
    if ($kecuali_id !== null) {
        $sql  = "SELECT COUNT(*) FROM kategori WHERE kode_kategori = :kode_kategori AND id != :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'kode_kategori' => $kode_kategori,
            'id'            => $kecuali_id,
        ]);
    } else {
        $sql  = "SELECT COUNT(*) FROM kategori WHERE kode_kategori = :kode_kategori";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['kode_kategori' => $kode_kategori]);
    }

    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Memeriksa apakah nama kategori sudah terdaftar.
 */
function nama_kategori_sudah_ada(PDO $pdo, string $nama, ?int $kecuali_id = null): bool
{
    if ($kecuali_id !== null) {
        $sql  = "SELECT COUNT(*) FROM kategori WHERE nama = :nama AND id != :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nama' => $nama,
            'id'   => $kecuali_id,
        ]);
    } else {
        $sql  = "SELECT COUNT(*) FROM kategori WHERE nama = :nama";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['nama' => $nama]);
    }

    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Menghasilkan saran kode kategori otomatis berikutnya (contoh: KAT006).
 */
function buat_kode_kategori_otomatis(PDO $pdo): string
{
    $sql  = "SELECT kode_kategori FROM kategori WHERE kode_kategori LIKE 'KAT%'";
    $stmt = $pdo->query($sql);
    $kode_list = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $angka_maks = 0;
    foreach ($kode_list as $kode) {
        if (preg_match('/^KAT(\d+)$/i', $kode, $cocok)) {
            $angka = (int) $cocok[1];
            if ($angka > $angka_maks) {
                $angka_maks = $angka;
            }
        }
    }

    $berikutnya = $angka_maks + 1;
    return 'KAT' . str_pad((string) $berikutnya, 3, '0', STR_PAD_LEFT);
}

/**
 * Menambahkan kategori baru ke basis data.
 */
function tambah_kategori(PDO $pdo, string $kode_kategori, string $nama): bool
{
    $sql  = "INSERT INTO kategori (kode_kategori, nama) VALUES (:kode_kategori, :nama)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'kode_kategori' => $kode_kategori,
        'nama'          => $nama,
    ]);
}

/**
 * Memperbarui data kategori berdasarkan ID.
 * Relasi pada tabel barang menggunakan ON UPDATE CASCADE,
 * sehingga perubahan kode_kategori otomatis memperbarui data barang terkait.
 */
function ubah_kategori(PDO $pdo, int $id, string $kode_kategori, string $nama): bool
{
    $sql  = "UPDATE kategori SET kode_kategori = :kode_kategori, nama = :nama WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id'            => $id,
        'kode_kategori' => $kode_kategori,
        'nama'          => $nama,
    ]);
}

/**
 * Menghapus kategori berdasarkan ID.
 * Relasi pada tabel barang menggunakan ON DELETE SET NULL,
 * sehingga barang terkait akan otomatis menjadi "Tanpa Kategori".
 */
function hapus_kategori(PDO $pdo, int $id): bool
{
    $sql  = "DELETE FROM kategori WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute(['id' => $id]);
}
