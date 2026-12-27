<?php
// ============================================================
// TATA LETAK BILAH ATAS (HEADER)
// Berkas: app/views/layouts/header.php
// Penanggung Jawab: Delia
// ============================================================

// Setel zona waktu bawaan server ke Waktu Indonesia Barat (WIB)
date_default_timezone_set('Asia/Jakarta');

// Daftar terjemahan nama hari bahasa Inggris ke bahasa Indonesia
$nama_hari_id = [
    'Sunday'    => 'Minggu',
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
];
$hari_sekarang = $nama_hari_id[date('l')] ?? '';

// Label peran pengguna yang sedang masuk untuk ditampilkan di pojok kanan atas
$peran_label   = adalah_pemilik() ? 'Pemilik' : 'Kasir';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($judul_halaman ?? NAMA_TOKO); ?> — <?php echo e(NAMA_TOKO); ?></title>

    <!-- Gaya Huruf Inter dari Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Muat CSS utama dengan parameter waktu modifikasi agar cache browser selalu diperbarui -->
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(PUBLIC_PATH . '/css/style.css'); ?>">
</head>

<body>
    <div class="pembungkus-aplikasi">
        <!-- Bilah Atas -->
        <header class="bilah-atas">
            <!-- Logo dan Nama Toko -->
            <a href="index.php?halaman=beranda" class="merek-toko">
                <span class="ikon-merek" aria-hidden="true">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </span>
                <div>
                    <div class="judul-merek"><?php echo e(strtoupper(NAMA_TOKO)); ?></div>
                    <div class="subjudul-merek">Sistem Kasir</div>
                </div>
            </a>

            <!-- Tanggal & Jam Real-Time (diperbarui tiap detik oleh skrip di footer.php) -->
            <div class="waktu-atas" id="jam-sekarang" data-server-ms="<?php echo time() * 1000; ?>">
                <?php echo e($hari_sekarang . ', ' . format_tanggal(date('Y-m-d')) . ' | ' . format_waktu(date('Y-m-d H:i:s'))); ?>
            </div>

            <!-- Profil Pengguna yang Sedang Masuk -->
            <div class="profil-atas">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                    style="color: var(--warna-teks-sekunder);">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <span>
                    <?php echo e($peran_label . ': ' . nama_pengguna_saat_ini() . ' | ' . NAMA_TOKO); ?>
                </span>
            </div>
        </header>

        <!-- Wadah Tengah -->
        <div class="wadah-utama">
