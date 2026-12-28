<!-- ============================================================ -->
<!-- HALAMAN DETAIL PENJUALAN BARANG                              -->
<!-- Berkas: app/views/penjualan/detail.php                       -->
<!-- Akses: Hanya Pemilik Toko (Hanya Baca / Read-Only)           -->
<!-- ============================================================ -->

<div class="area-konten">
    <!-- Judul Halaman -->
    <div class="judul-area"
         style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                Detail Penjualan Barang
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 4px;">
                <?php if (($kode_transaksi ?? '') !== ''): ?>
                    Menampilkan rincian barang terjual untuk transaksi <strong><?php echo e($kode_transaksi); ?></strong>.
                <?php else: ?>
                    Rincian setiap barang yang terjual pada transaksi kasir.
                <?php endif; ?>
            </p>
        </div>

        <a href="index.php?halaman=penjualanbarang"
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
            Kembali ke Penjualan Barang
        </a>
    </div>

    <!-- Pesan Kilat -->
    <?php echo tampilkan_pesan_kilat(); ?>

    <!-- Bilah Pencarian, Filter & Ringkasan -->
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px;">
        <form method="GET" action="index.php"
              style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 14px; flex: 1 1 520px;">
            <input type="hidden" name="halaman" value="detailpenjualanbarang">
            <?php if (($kode_transaksi ?? '') !== ''): ?>
                <input type="hidden" name="kode_transaksi" value="<?php echo e($kode_transaksi); ?>">
            <?php endif; ?>

            <!-- Cari Barang atau Kode -->
            <div style="flex: 1 1 240px;">
                <label for="cari"
                       style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Cari Barang
                </label>
                <div class="kotak-cari">
                    <button type="submit" class="tombol-ikon-cari" aria-label="Cari rincian penjualan">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="text" id="cari" name="cari" class="input-cari"
                           value="<?php echo e($kata_kunci ?? ''); ?>"
                           placeholder="Cari nama barang, kode barang, atau transaksi...">
                </div>
            </div>

            <!-- Filter Tanggal -->
            <div style="flex: 0 1 190px;">
                <label for="tanggal"
                       style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Tanggal
                </label>
                <input type="date" id="tanggal" name="tanggal" class="pilihan-saring"
                       value="<?php echo e($tanggal ?? ''); ?>"
                       onchange="this.form.submit()">
            </div>

            <?php if (!empty($sedang_disaring)): ?>
                <a href="index.php?halaman=detailpenjualanbarang"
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

        <!-- Ringkasan Statistik Detail -->
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Barang Terjual
                </div>
                <div style="font-size: 20px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.2;">
                    <?php echo (int) ($ringkasan['total_jumlah'] ?? 0); ?> pcs
                </div>
            </div>

            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Total Subtotal
                </div>
                <div style="font-size: 20px; font-weight: 700; color: var(--warna-sukses); line-height: 1.2;">
                    <?php echo format_rupiah((int) ($ringkasan['total_subtotal'] ?? 0)); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Penjualan Barang -->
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
                        Kode Detail
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kode Transaksi
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Tanggal &amp; Jam
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kode Barang
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Nama Barang
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Harga Satuan
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Jumlah
                    </th>
                    <th style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Subtotal
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_detail)): ?>
                    <tr>
                        <td colspan="9"
                            style="padding: 40px 20px; text-align: center; font-size: 16px; color: var(--warna-teks-sekunder);">
                            <?php if (!empty($sedang_disaring)): ?>
                                Maaf, tidak ada rincian penjualan yang sesuai dengan filter atau kata kunci Anda.
                            <?php else: ?>
                                Belum ada rincian penjualan barang yang tercatat.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $nomor = 1; ?>
                    <?php foreach ($daftar_detail as $detail): ?>
                        <tr style="border-bottom: 1px solid #E5E7EB; min-height: 48px;">
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo $nomor++; ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($detail['kode_detail_transaksi']); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; font-weight: 600; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($detail['kode_transaksi']); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-sekunder); white-space: nowrap;">
                                <?php echo e(format_tanggal_waktu($detail['tanggal'])); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($detail['kode_barang']); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; font-weight: 600; color: var(--warna-teks-utama);">
                                <?php echo e($detail['nama_barang']); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo format_rupiah((int) $detail['harga_satuan']); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo (int) $detail['jumlah']; ?> pcs
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo format_rupiah((int) $detail['subtotal']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Informasi Tambahan -->
    <p style="margin-top: 20px; font-size: 15px; color: var(--warna-teks-sekunder);">
        Menampilkan <?php echo count($daftar_detail ?? []); ?> baris rincian barang terjual
    </p>
</div>
