<!-- ============================================================ -->
<!-- HALAMAN DAFTAR KATEGORI BARANG                               -->
<!-- Berkas: app/views/kategori/daftar.php                        -->
<!-- Akses: Hanya Pemilik Toko                                    -->
<!-- ============================================================ -->

<div class="area-konten">
    <!-- Judul Halaman & Tombol Tambah -->
    <div class="judul-area"
        style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                Kelola Kategori Barang
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 4px;">
                Atur pengelompokan barang dagangan agar lebih mudah dicari di halaman kasir dan daftar barang.
            </p>
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px;">
            <a href="index.php?halaman=barang"
               style="display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 12px 20px;
                      color: var(--warna-teks-sekunder); background-color: var(--warna-kartu);
                      border: 2px solid #D1D5DB; border-radius: 10px; font-size: 16px; font-weight: 600;
                      text-decoration: none; transition: border-color 0.2s ease, color 0.2s ease;"
               onmouseover="this.style.borderColor='var(--warna-utama)'; this.style.color='var(--warna-utama)'"
               onmouseout="this.style.borderColor='#D1D5DB'; this.style.color='var(--warna-teks-sekunder)'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Barang
            </a>

            <a href="index.php?halaman=kategori&aksi=tambah"
               style="display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 12px 22px;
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
                Tambah Kategori Baru
            </a>
        </div>
    </div>

    <!-- Pesan Kilat -->
    <?php echo tampilkan_pesan_kilat(); ?>

    <!-- Bilah Pencarian & Ringkasan -->
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px;">
        <form method="GET" action="index.php"
            style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; flex: 1 1 360px; max-width: 520px;">
            <input type="hidden" name="halaman" value="kategori">

            <div style="flex: 1 1 260px;">
                <label for="cari"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Cari Kategori
                </label>
                <div class="kotak-cari">
                    <button type="submit" class="tombol-ikon-cari" aria-label="Cari kategori">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="text" id="cari" name="cari" class="input-cari"
                        value="<?php echo e($kata_kunci ?? ''); ?>"
                        placeholder="Ketik nama atau kode kategori yang dicari...">
                </div>
            </div>

            <?php if (($kata_kunci ?? '') !== ''): ?>
                <a href="index.php?halaman=kategori"
                   style="display: inline-flex; align-items: center; justify-content: center; height: 48px; padding: 0 18px;
                          font-size: 15px; font-weight: 600; color: var(--warna-teks-sekunder);
                          background-color: var(--warna-kartu); border: 1px solid #D1D5DB; border-radius: 10px;
                          text-decoration: none; transition: border-color 0.2s ease, color 0.2s ease;"
                   onmouseover="this.style.borderColor='var(--warna-utama)'; this.style.color='var(--warna-utama)'"
                   onmouseout="this.style.borderColor='#D1D5DB'; this.style.color='var(--warna-teks-sekunder)'">
                    Atur Ulang
                </a>
            <?php endif; ?>
        </form>

        <!-- Ringkasan Total Kategori -->
        <div class="kartu-ringkasan">
            <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                Total Kategori
            </div>
            <div style="font-size: 20px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.2;">
                <?php echo (int) ($total_kategori ?? count($daftar_kategori ?? [])); ?> Kategori
            </div>
        </div>
    </div>

    <!-- Tabel Kategori -->
    <div class="kartu" style="background-color: var(--warna-kartu); border-radius: 12px;
                              box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #E5E7EB;
                              overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--warna-kartu); border-bottom: 1.5px solid #E5E7EB;">
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        No
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kode Kategori
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Nama Kategori
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Jumlah Barang
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Dibuat Pada
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_kategori)): ?>
                    <tr>
                        <td colspan="6"
                            style="padding: 40px 20px; text-align: center; font-size: 16px; color: var(--warna-teks-sekunder);">
                            <?php if (($kata_kunci ?? '') !== ''): ?>
                                Maaf, kategori yang Anda cari tidak ditemukan. Silakan coba dengan kata kunci lain.
                            <?php else: ?>
                                Belum ada kategori yang terdaftar. Silakan tambahkan kategori baru.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $nomor = 1; ?>
                    <?php foreach ($daftar_kategori as $kategori): ?>
                        <?php
                        $jumlah_barang = (int) ($kategori['jumlah_barang'] ?? 0);
                        $pesan_konfirmasi = 'Apakah Anda yakin ingin menghapus kategori ' . $kategori['nama'] . ' dari daftar?';
                        if ($jumlah_barang > 0) {
                            $pesan_konfirmasi .= ' Sebanyak ' . $jumlah_barang . ' barang dalam kategori ini akan berubah menjadi Tanpa Kategori.';
                        }
                        ?>
                        <tr style="border-bottom: 1px solid #E5E7EB; min-height: 48px;">
                            <!-- No -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo $nomor; ?>
                            </td>

                            <!-- Kode Kategori -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($kategori['kode_kategori']); ?>
                            </td>

                            <!-- Nama Kategori -->
                            <td style="padding: 14px 20px; font-size: 16px; font-weight: 600; color: var(--warna-teks-utama);">
                                <?php echo e($kategori['nama']); ?>
                            </td>

                            <!-- Jumlah Barang -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-sekunder); white-space: nowrap;">
                                <?php echo $jumlah_barang; ?> barang
                            </td>

                            <!-- Dibuat Pada -->
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-sekunder); white-space: nowrap;">
                                <?php echo format_tanggal($kategori['dibuat_pada']); ?>
                            </td>

                            <!-- Aksi -->
                            <td style="padding: 10px 20px; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 10px;">
                                    <a href="index.php?halaman=kategori&aksi=ubah&id=<?php echo (int) $kategori['id']; ?>"
                                        class="tombol-aksi-ubah">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                        <span>Edit / Ubah</span>
                                    </a>

                                    <form method="POST" action="index.php?halaman=kategori&aksi=hapus" style="display: inline;"
                                        onsubmit="return confirm(<?php echo e(json_encode($pesan_konfirmasi, JSON_UNESCAPED_UNICODE)); ?>);">
                                        <?php echo kolom_csrf(); ?>
                                        <input type="hidden" name="id" value="<?php echo (int) $kategori['id']; ?>">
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
                        </tr>
                        <?php $nomor++; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Informasi Tambahan -->
    <p style="margin-top: 20px; font-size: 15px; color: var(--warna-teks-sekunder);">
        Menampilkan <?php echo count($daftar_kategori ?? []); ?> dari <?php echo (int) ($total_kategori ?? count($daftar_kategori ?? [])); ?> kategori
    </p>
</div>
