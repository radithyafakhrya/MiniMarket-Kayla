<!-- ============================================================ -->
<!-- HALAMAN DAFTAR BARANG                                        -->
<!-- Berkas: app/views/barang/daftar.php                          -->
<!-- Penanggung Jawab: Rafli                                      -->
<!-- Akses: Pemilik Toko (kelola penuh), Kasir (lihat saja)       -->
<!-- ============================================================ -->


<?php
require_once __DIR__ . '/../../helpers/fungsi.php';
?>
<div class="area-konten">
    <!-- Judul Halaman & Tombol Tambah -->
    <div class="judul-area"
        style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px;">

            <!-- Judul Tabel di Halaman Barang Jika Sebagai Pemilik -->
        <?php if (adalah_pemilik()): ?>
                <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                    Kelola Data Barang
                </h1>
        <?php else: ?>
            <!-- Judul Tabel di Halaman Barang Jika Sebagai Kasir -->
                <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                    Daftar Data Barang
                </h1>
        <?php endif; ?>

        <?php if (adalah_pemilik()): ?>
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
                <a href="index.php?halaman=kategori"
                    style="display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 12px 20px;
                          background-color: var(--warna-kartu); color: var(--warna-utama); text-decoration: none;
                          border: 2px solid var(--warna-utama); border-radius: 10px; font-size: 16px; font-weight: 600;
                          transition: background-color 0.2s ease, color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='var(--warna-utama)'; this.style.color='#FFFFFF'"
                    onmouseout="this.style.backgroundColor='var(--warna-kartu)'; this.style.color='var(--warna-utama)'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                        <line x1="7" y1="7" x2="7.01" y2="7"></line>
                    </svg>
                    Kelola Kategori
                </a>

                <a href="index.php?halaman=barang&aksi=tambah" class="tombol-utama" style="display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 12px 22px;
                          background-color: var(--warna-utama); color: #FFFFFF; text-decoration: none;
                          border-radius: 10px; font-size: 16px; font-weight: 600;
                          transition: background-color 0.2s ease;"
                    onmouseover="this.style.backgroundColor='var(--warna-hover)'"
                    onmouseout="this.style.backgroundColor='var(--warna-utama)'">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Tambah Barang Baru
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pesan Kilat -->
    <?php echo tampilkan_pesan_kilat(); ?>

    <!-- Bilah Pencarian, Penyaringan & Ringkasan -->
    <div
        style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px;">
        <form method="GET" action="index.php"
            style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 14px; flex: 1 1 620px;">
            <input type="hidden" name="halaman" value="barang">

            <!-- Cari Barang -->
            <div style="flex: 1 1 260px;">
                <label for="cari"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Cari Barang
                </label>
                <div class="kotak-cari">
                    <button type="submit" class="tombol-ikon-cari" aria-label="Cari barang">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="text" id="cari" name="cari" class="input-cari"
                        value="<?php echo e($kata_kunci ?? ''); ?>" placeholder="Cari Nama atau Kode Barang...">
                </div>
            </div>

            <!-- Kategori -->
            <div style="flex: 0 1 210px;">
                <label for="kode_kategori"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Kategori
                </label>
                <select id="kode_kategori" name="kode_kategori" class="pilihan-saring" onchange="this.form.submit()">
                    <option value="">Semua Kategori (<?php echo count($daftar_kategori ?? []); ?>)</option>
                    <?php foreach (($daftar_kategori ?? []) as $kategori): ?>
                        <option value="<?php echo e((string) $kategori['kode_kategori']); ?>"
                            <?php echo (string) ($kategori_terpilih ?? '') === (string) $kategori['kode_kategori'] ? 'selected' : ''; ?>>
                            <?php echo e($kategori['nama']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Status Stok -->
            <div style="flex: 0 1 190px;">
                <label for="status_stok"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Status Stok
                </label>
                <select id="status_stok" name="status_stok" class="pilihan-saring" onchange="this.form.submit()">
                    <option value="" <?php echo ($status_stok_terpilih ?? '') === '' ? 'selected' : ''; ?>>Semua Stok</option>
                    <option value="tersedia" <?php echo ($status_stok_terpilih ?? '') === 'tersedia' ? 'selected' : ''; ?>>Stok Tersedia</option>
                    <option value="menipis" <?php echo ($status_stok_terpilih ?? '') === 'menipis' ? 'selected' : ''; ?>>Stok Menipis</option>
                    <option value="habis" <?php echo ($status_stok_terpilih ?? '') === 'habis' ? 'selected' : ''; ?>>Stok Habis</option>
                </select>
            </div>
        </form>

        <!-- Ringkasan Statistik Barang -->
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Total Barang
                </div>
                <div style="font-size: 20px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.2;">
                    <?php echo (int) ($total_barang ?? count($daftar_barang ?? [])); ?> Barang
                </div>
            </div>

            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Stok Menipis
                </div>
                <div style="font-size: 20px; font-weight: 700; line-height: 1.2;
                            color: <?php echo ((int) ($jumlah_stok_menipis ?? 0)) > 0 ? 'var(--warna-peringatan)' : 'var(--warna-teks-utama)'; ?>;">
                    <?php echo (int) ($jumlah_stok_menipis ?? 0); ?> Barang
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Barang -->
    <div class="kartu" style="background-color: var(--warna-kartu); border-radius: 12px;
                              box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #E5E7EB;
                              overflow-x: auto;">

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--warna-kartu); border-bottom: 1.5px solid #E5E7EB;">
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kode
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Nama Barang
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kategori
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Harga Modal
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Harga Jual
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Stok
                    </th>
                    <?php if (adalah_pemilik()): ?>
                        <th
                            style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                            Aksi
                        </th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_barang)): ?>
                    <tr>
                        <td colspan="<?php echo adalah_pemilik() ? '7' : '6'; ?>"
                            style="padding: 40px 20px; text-align: center; font-size: 16px; color: var(--warna-teks-sekunder);">
                            Belum ada barang yang terdaftar.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_barang as $barang): ?>
                        <tr style="border-bottom: 1px solid #E5E7EB; min-height: 48px;">

                            <!-- Kode -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($barang['kode_barang'] ?? '-'); ?>
                            </td>

                            <!-- Nama Barang -->
                            <td style="padding: 14px 20px; font-size: 16px; font-weight: 500; color: var(--warna-teks-utama);">
                                <?php echo e($barang['nama_barang']); ?>
                            </td>

                            <!-- Kategori -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama);">
                                <?php echo e($barang['nama_kategori'] ?? 'Tanpa Kategori'); ?>
                            </td>

                            <!-- Harga Modal -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo isset($barang['harga_modal']) ? format_rupiah((int) $barang['harga_modal']) : '—'; ?>
                            </td>

                            <!-- Harga Jual -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo format_rupiah((int) $barang['harga_jual']); ?>
                            </td>

                            <!-- Stok -->
                            <td style="padding: 14px 20px; font-size: 16px; white-space: nowrap;">
                                <?php if ((int) $barang['jumlah_stok'] <= 0): ?>
                                    <span style="color: var(--warna-bahaya); font-weight: 600;">
                                        0 pcs (Habis)
                                    </span>
                                <?php elseif ((int) $barang['jumlah_stok'] <= (int) ($barang['batas_stok_min'] ?? 5)): ?>
                                    <span style="color: var(--warna-peringatan); font-weight: 600;">
                                        <?php echo (int) $barang['jumlah_stok']; ?> pcs (Menipis)
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--warna-teks-utama);">
                                        <?php echo (int) $barang['jumlah_stok']; ?> pcs
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Aksi -->
                            <?php if (adalah_pemilik()): ?>
                                <td style="padding: 10px 20px; white-space: nowrap;">
                                    <div style="display: inline-flex; align-items: center; gap: 10px;">
                                        <a href="index.php?halaman=barang&aksi=ubah&id=<?php echo $barang['id']; ?>"
                                            class="tombol-aksi-ubah">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                            <span>Edit / Ubah</span>
                                        </a>

                                        <form method="POST" action="index.php?halaman=barang&aksi=hapus" style="display: inline;"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang <?php echo e($barang['nama_barang']); ?> dari daftar? Tindakan ini tidak dapat dibatalkan.');">
                                            <?php echo kolom_csrf(); ?>
                                            <input type="hidden" name="id" value="<?php echo $barang['id']; ?>">
                                            <button type="submit" class="tombol-aksi-hapus">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Informasi Tambahan & Navigasi Halaman -->
    <div
        style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-top: 20px;">
        <p style="font-size: 15px; color: var(--warna-teks-sekunder);">
            Menampilkan <?php echo (int) ($mulai_data ?? (empty($daftar_barang) ? 0 : 1)); ?> - <?php echo (int) ($akhir_data ?? count($daftar_barang ?? [])); ?> dari <?php echo (int) ($total_data_tersaring ?? $total_barang ?? count($daftar_barang ?? [])); ?> barang
        </p>

        <?php if (($total_halaman ?? 1) > 1): ?>
            <nav aria-label="Navigasi halaman barang" style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                <!-- Tombol Halaman Sebelumnya -->
                <?php if (($halaman_aktif ?? 1) > 1): ?>
                    <a href="index.php?halaman=barang<?php echo e($query_filter ?? ''); ?>&hal=<?php echo (int) $halaman_aktif - 1; ?>"
                        class="tombol-halaman">
                        &lsaquo; Sebelumnya
                    </a>
                <?php else: ?>
                    <span class="tombol-halaman nonaktif">&lsaquo; Sebelumnya</span>
                <?php endif; ?>

                <!-- Daftar Nomor Halaman -->
                <?php for ($hal = 1; $hal <= (int) $total_halaman; $hal++): ?>
                    <?php if ($hal === (int) ($halaman_aktif ?? 1)): ?>
                        <span class="tombol-halaman aktif" aria-current="page"><?php echo $hal; ?></span>
                    <?php elseif ($hal === 1 || $hal === (int) $total_halaman || abs($hal - (int) ($halaman_aktif ?? 1)) <= 1): ?>
                        <a href="index.php?halaman=barang<?php echo e($query_filter ?? ''); ?>&hal=<?php echo $hal; ?>"
                            class="tombol-halaman">
                            <?php echo $hal; ?>
                        </a>
                    <?php elseif ($hal === 2 || $hal === (int) $total_halaman - 1): ?>
                        <span style="padding: 0 6px; font-size: 15px; color: var(--warna-teks-sekunder);">...</span>
                    <?php endif; ?>
                <?php endfor; ?>

                <!-- Tombol Halaman Berikutnya -->
                <?php if (($halaman_aktif ?? 1) < (int) $total_halaman): ?>
                    <a href="index.php?halaman=barang<?php echo e($query_filter ?? ''); ?>&hal=<?php echo (int) ($halaman_aktif ?? 1) + 1; ?>"
                        class="tombol-halaman">
                        Berikutnya &rsaquo;
                    </a>
                <?php else: ?>
                    <span class="tombol-halaman nonaktif">Berikutnya &rsaquo;</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</div>
