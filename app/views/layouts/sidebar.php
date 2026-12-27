<?php
// ============================================================
// TATA LETAK MENU SAMPING (SIDEBAR)
// Berkas: app/views/layouts/sidebar.php
// Penanggung Jawab: Delia
// ============================================================

// Menentukan halaman yang sedang dibuka untuk menyorot menu aktif di sidebar
$halaman_sekarang = $halaman ?? ($_GET['halaman'] ?? 'beranda');
?>
<!-- Menu Samping (tertutup menjadi ikon saja saat tidak digunakan) -->
<aside class="menu-samping" id="menu-samping" aria-label="Navigasi utama">
    <nav>
        <!-- Tombol untuk membuka/menutup sidebar secara manual (berguna di layar sentuh) -->
        <button type="button" id="tombol-sidebar" class="tombol-toggle-sidebar" title="Buka / Tutup Menu"
            aria-label="Buka atau tutup menu samping" aria-expanded="false">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
            <span>Menu</span>
        </button>

        <ul class="daftar-menu">
            <!-- Menu Beranda (Pemilik & Kasir) -->
            <li>
                <a href="index.php?halaman=beranda" title="Beranda"
                    class="tautan-menu <?php echo $halaman_sekarang === 'beranda' ? 'aktif' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Beranda</span>
                </a>
            </li>

            <!-- Menu Kasir / Transaksi (Pemilik & Kasir) -->
            <li>
                <a href="index.php?halaman=kasir" title="Kasir"
                    class="tautan-menu <?php echo $halaman_sekarang === 'kasir' ? 'aktif' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>Kasir</span>
                </a>
            </li>

            <!-- Menu Daftar Barang (Pemilik & Kasir) -->
            <li>
                <a href="index.php?halaman=barang" title="Barang"
                    class="tautan-menu <?php echo $halaman_sekarang === 'barang' ? 'aktif' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>Barang</span>
                </a>
            </li>

            <!-- Menu Khusus Pemilik Toko: Kategori, Laporan dan Kelola Pengguna -->
            <?php if (adalah_pemilik()): ?>
                <li>
                    <a href="index.php?halaman=kategori" title="Kategori"
                        class="tautan-menu <?php echo $halaman_sekarang === 'kategori' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                            <line x1="7" y1="7" x2="7.01" y2="7"></line>
                        </svg>
                        <span>Kategori</span>
                    </a>
                </li>

                <li>
                    <a href="index.php?halaman=laporan" title="Laporan"
                        class="tautan-menu <?php echo $halaman_sekarang === 'laporan' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                        <span>Laporan</span>
                    </a>
                </li>

                <li>
                    <a href="index.php?halaman=pengguna" title="Pengguna"
                        class="tautan-menu <?php echo $halaman_sekarang === 'pengguna' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Pengguna</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Tombol Keluar (Logout) di Bagian Bawah Sidebar -->
    <div class="bagian-keluar">
        <a href="index.php?halaman=keluar" title="Keluar" class="tautan-menu tautan-keluar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            <span>Keluar</span>
        </a>
    </div>
</aside>

<!-- Konten Utama -->
<main class="konten-utama">
