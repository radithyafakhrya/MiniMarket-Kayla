<!-- ============================================================ -->
<!-- HALAMAN DAFTAR PENJUALAN BARANG                              -->
<!-- Berkas: app/views/penjualan/daftar.php                       -->
<!-- Akses: Hanya Pemilik Toko (Hanya Baca / Read-Only)           -->
<!-- ============================================================ -->

<div class="area-konten">
    <!-- Judul Halaman -->
    <div class="judul-area"
        style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                Penjualan Barang
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 4px;">
                Pantau daftar transaksi penjualan dari kasir secara lengkap.
            </p>
        </div>

        <a href="index.php?halaman=detailpenjualanbarang" style="display: inline-flex; align-items: center; gap: 8px; min-height: 48px; padding: 12px 20px;
                  color: var(--warna-utama); background-color: var(--warna-kartu);
                  border: 2px solid var(--warna-utama); border-radius: 10px; font-size: 16px; font-weight: 600;
                  text-decoration: none; transition: background-color 0.2s ease, color 0.2s ease;"
            onmouseover="this.style.backgroundColor='var(--warna-utama)'; this.style.color='#FFFFFF'"
            onmouseout="this.style.backgroundColor='var(--warna-kartu)'; this.style.color='var(--warna-utama)'">
            Lihat Semua Detail Penjualan
        </a>
    </div>

    <!-- Pesan Kilat -->
    <?php echo tampilkan_pesan_kilat(); ?>

    <!-- Bilah Pencarian, Filter Tanggal & Ringkasan -->
    <div
        style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 20px;">
        <form method="GET" action="index.php"
            style="display: flex; flex-wrap: wrap; align-items: flex-end; gap: 14px; flex: 1 1 520px;">
            <input type="hidden" name="halaman" value="penjualanbarang">

            <!-- Cari Kode Transaksi atau Kasir -->
            <div style="flex: 1 1 250px;">
                <label for="cari"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Cari Transaksi
                </label>
                <div class="kotak-cari">
                    <button type="submit" class="tombol-ikon-cari" aria-label="Cari transaksi">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="text" id="cari" name="cari" class="input-cari"
                        value="<?php echo e($kata_kunci ?? ''); ?>"
                        placeholder="Cari kode transaksi atau nama kasir...">
                </div>
            </div>

            <!-- Filter Tanggal -->
            <div style="flex: 0 1 200px;">
                <label for="tanggal"
                    style="display: block; font-size: 14px; font-weight: 500; color: var(--warna-teks-sekunder); margin-bottom: 6px;">
                    Tanggal Transaksi
                </label>
                <input type="date" id="tanggal" name="tanggal" class="pilihan-saring"
                    value="<?php echo e($tanggal ?? ''); ?>" onchange="this.form.submit()">
            </div>

            <?php if (!empty($sedang_disaring)): ?>
                <a href="index.php?halaman=penjualanbarang" style="display: inline-flex; align-items: center; justify-content: center; height: 48px; padding: 0 18px;
                          font-size: 15px; font-weight: 600; color: var(--warna-teks-sekunder);
                          background-color: var(--warna-kartu); border: 1px solid #D1D5DB; border-radius: 10px;
                          text-decoration: none; transition: border-color 0.2s ease, color 0.2s ease;"
                    onmouseover="this.style.borderColor='var(--warna-utama)'; this.style.color='var(--warna-utama)'"
                    onmouseout="this.style.borderColor='#D1D5DB'; this.style.color='var(--warna-teks-sekunder)'">
                    Atur Ulang
                </a>
            <?php endif; ?>
        </form>

        <!-- Ringkasan Statistik Penjualan -->
        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Total Transaksi
                </div>
                <div style="font-size: 20px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.2;">
                    <?php echo (int) ($ringkasan['total_transaksi'] ?? 0); ?> Transaksi
                </div>
            </div>

            <div class="kartu-ringkasan">
                <div style="font-size: 14px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                    Total Pendapatan
                </div>
                <div style="font-size: 20px; font-weight: 700; color: var(--warna-sukses); line-height: 1.2;">
                    <?php echo format_rupiah((int) ($ringkasan['total_pendapatan'] ?? 0)); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Penjualan Barang -->
    <div class="kartu" style="background-color: var(--warna-kartu); border-radius: 12px;
                              box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #E5E7EB;
                              overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: var(--warna-kartu); border-bottom: 1.5px solid #E5E7EB;">
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        No
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kode Transaksi
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Tanggal &amp; Jam
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kasir
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Total
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Uang Diterima
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Kembalian
                    </th>
                    <th
                        style="padding: 16px 20px; text-align: left; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama);">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_penjualan)): ?>
                    <tr>
                        <td colspan="8"
                            style="padding: 40px 20px; text-align: center; font-size: 16px; color: var(--warna-teks-sekunder);">
                            <?php if (!empty($sedang_disaring)): ?>
                                Maaf, belum ada transaksi penjualan yang sesuai dengan pencarian atau tanggal tersebut.
                            <?php else: ?>
                                Belum ada transaksi penjualan yang tercatat.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $nomor = 1; ?>
                    <?php foreach ($daftar_penjualan as $penjualan): ?>
                        <tr style="border-bottom: 1px solid #E5E7EB; min-height: 48px;">
                            <td
                                style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo $nomor++; ?>
                            </td>
                            <td
                                style="padding: 14px 20px; font-size: 16px; font-weight: 600; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo e($penjualan['kode_transaksi']); ?>
                            </td>
                            <td
                                style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-sekunder); white-space: nowrap;">
                                <?php echo e(format_tanggal_waktu($penjualan['tanggal'])); ?>
                            </td>
                            <td style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama);">
                                <?php echo e($penjualan['nama_kasir'] ?? $penjualan['kode_pengguna']); ?>
                            </td>
                            <td
                                style="padding: 14px 20px; font-size: 16px; font-weight: 700; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo format_rupiah((int) $penjualan['total']); ?>
                            </td>
                            <td
                                style="padding: 14px 20px; font-size: 16px; color: var(--warna-teks-utama); white-space: nowrap;">
                                <?php echo format_rupiah((int) $penjualan['uang_diterima']); ?>
                            </td>
                            <td
                                style="padding: 14px 20px; font-size: 16px; font-weight: 600; color: var(--warna-sukses); white-space: nowrap;">
                                <?php echo format_rupiah((int) $penjualan['kembalian']); ?>
                            </td>
                            <td style="padding: 10px 20px; white-space: nowrap;">
                                <a href="index.php?halaman=detailpenjualanbarang&kode_transaksi=<?php echo urlencode($penjualan['kode_transaksi']); ?>"
                                    class="tombol-aksi-ubah">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <span>Lihat Detail</span>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Informasi Tambahan -->
    <p style="margin-top: 20px; font-size: 15px; color: var(--warna-teks-sekunder);">
        Menampilkan <?php echo count($daftar_penjualan ?? []); ?> transaksi penjualan
    </p>
</div>