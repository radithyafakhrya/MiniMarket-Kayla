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

            <!-- Menu Khusus Kasir Toko:Menu Kasir / Transaksi -->
            <?php if (peran_pengguna_saat_ini() === 'kasir'): ?>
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
            <?php endif; ?>

            <!-- Menu Daftar Barang (Pemilik & Kasir) -->

            <li>
                <a href="index.php?halaman=barang" title="Barang"
                    class="tautan-menu <?php echo $halaman_sekarang === 'barang' ? 'aktif' : ''; ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z">
                        </path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>Barang</span>
                </a>
            </li>

            <!-- Menu Khusus Kasir Toko: Menu Laporan -->
            <?php if (peran_pengguna_saat_ini() === 'kasir'): ?>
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
            <?php endif; ?>

            <!-- Menu Khusus Pemilik Toko: Kategori, Penjualan Barang, Detail Penjualan Barang,
             Pembelian Barang, Detail Pembelian Barang, dan Kelola Pengguna -->
            <?php if (adalah_pemilik()): ?>


                <!-- Menu Kategori Barang -->
                <li>
                    <a href="index.php?halaman=kategori" title="Kategori"
                        class="tautan-menu <?php echo $halaman_sekarang === 'kategori' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span>Kategori</span>
                    </a>
                </li>

                <!-- Menu Penjualan Barang -->
                <li>
                    <a href="index.php?halaman=penjualanbarang" title="Penjualan Barang"
                        class="tautan-menu <?php echo $halaman_sekarang === 'penjualanbarang' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span>Penjualan Barang</span>
                    </a>
                </li>

                <!-- Menu Detail Penjualan Barang -->
                <li>
                    <a href="index.php?halaman=detailpenjualanbarang" title="Detail Penjualan Barang"
                        class="tautan-menu <?php echo $halaman_sekarang === 'detailpenjualanbarang' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <line x1="10" y1="9" x2="8" y2="9"></line>
                        </svg>
                        <span>Detail Penjualan Barang</span>
                    </a>
                </li>

                <!-- Menu Pembelian Barang -->
                <li>
                    <a href="index.php?halaman=pembelianbarang" title="Pembelian Barang"
                        class="tautan-menu <?php echo $halaman_sekarang === 'pembelianbarang' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                        <span>Pembelian Barang</span>
                    </a>
                </li>

                <!-- Menu Detail Pembelian Barang -->
                <li>
                    <a href="index.php?halaman=detailpembelianbarang" title="Detail Pembelian Barang"
                        class="tautan-menu <?php echo $halaman_sekarang === 'detailpembelianbarang' ? 'aktif' : ''; ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <line x1="9" y1="12" x2="15" y2="12"></line>
                            <line x1="9" y1="16" x2="15" y2="16"></line>
                        </svg>
                        <span>Detail Pembelian Barang</span>
                    </a>
                </li>

                <!-- Menu Kelola Pengguna -->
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