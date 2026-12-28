<!-- ============================================================ -->
<!-- HALAMAN KASIR (TRANSAKSI PENJUALAN)                          -->
<!-- Berkas: app/views/kasir/index.php                            -->
<!-- Penanggung Jawab: Rafli                                      -->
<!-- ============================================================ -->

<div class="area-konten area-konten-penuh">
    <!-- Judul Halaman -->
    <div class="judul-area tanpa-cetak"
         style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.25;">
                Halaman Kasir
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 2px;">
                <?php if (!empty($struk_transaksi)): ?>
                    Transaksi selesai. Silakan cetak struk atau lanjut ke transaksi berikutnya.
                <?php else: ?>
                <?php endif; ?>
            </p>
        </div>
        <a href="index.php?halaman=barang" class="tombol-aksi-ubah" style="min-height: 48px; padding: 10px 18px; font-size: 16px;">
            Lihat Daftar Stok Barang
        </a>
    </div>

    <!-- Pesan Kilat -->
    <div class="tanpa-cetak">
        <?php echo tampilkan_pesan_kilat(); ?>
    </div>

    <?php if (!empty($struk_transaksi)): ?>
        <!-- ======================================================== -->
        <!-- STRUK BELANJA SAJA (Form transaksi disembunyikan)        -->
        <!-- ======================================================== -->
        <section class="area-struk" aria-label="Struk Belanja">
            <div style="text-align: center; border-bottom: 2px dashed #D1D5DB; padding-bottom: 14px; margin-bottom: 14px;">
                <h2 style="font-size: 22px; font-weight: 700; color: var(--warna-teks-utama);">
                    <?php echo e(NAMA_TOKO); ?>
                </h2>
                <p style="font-size: 14px; color: var(--warna-teks-sekunder);">Struk Pembayaran Resmi</p>
            </div>

            <div style="display: grid; gap: 6px; font-size: 15px; border-bottom: 1px dashed #D1D5DB; padding-bottom: 12px; margin-bottom: 12px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--warna-teks-sekunder);">Kode Transaksi</span>
                    <strong><?php echo e($struk_transaksi['kode_transaksi']); ?></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--warna-teks-sekunder);">Tanggal</span>
                    <span><?php echo e(format_tanggal_waktu($struk_transaksi['tanggal'])); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--warna-teks-sekunder);">Kasir</span>
                    <span><?php echo e($struk_transaksi['nama_kasir'] ?? nama_pengguna_saat_ini()); ?></span>
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 15px;">
                <thead>
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <th style="padding: 6px 0; text-align: left; color: var(--warna-teks-sekunder);">Barang</th>
                        <th style="padding: 6px; text-align: center; color: var(--warna-teks-sekunder);">Qty</th>
                        <th style="padding: 6px 0; text-align: right; color: var(--warna-teks-sekunder);">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($struk_transaksi['detail'] ?? []) as $rincian): ?>
                        <tr style="border-bottom: 1px solid #F3F4F6;">
                            <td style="padding: 8px 0;">
                                <div style="font-weight: 600;"><?php echo e($rincian['nama_barang']); ?></div>
                                <div style="font-size: 13px; color: var(--warna-teks-sekunder);">
                                    <?php echo format_rupiah((int) $rincian['harga_satuan']); ?> / pcs
                                </div>
                            </td>
                            <td style="padding: 8px 6px; text-align: center;"><?php echo (int) $rincian['jumlah']; ?></td>
                            <td style="padding: 8px 0; text-align: right; font-weight: 600; white-space: nowrap;">
                                <?php echo format_rupiah((int) $rincian['subtotal']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="display: grid; gap: 6px; border-top: 2px dashed #D1D5DB; padding-top: 12px; font-size: 16px;">
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 20px;">
                    <span>Total Belanja</span>
                    <span><?php echo format_rupiah((int) $struk_transaksi['total']); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Tunai</span>
                    <span><?php echo format_rupiah((int) $struk_transaksi['uang_diterima']); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-weight: 700; font-size: 18px; color: var(--warna-sukses);">
                    <span>Kembalian</span>
                    <span><?php echo format_rupiah((int) $struk_transaksi['kembalian']); ?></span>
                </div>
            </div>

            <p style="text-align: center; font-size: 14px; color: var(--warna-teks-sekunder); margin-top: 16px;">
                Terima kasih telah berbelanja di <?php echo e(NAMA_TOKO); ?>.
            </p>

            <div class="tanpa-cetak" style="display: flex; gap: 12px; margin-top: 18px;">
                <button type="button" onclick="window.print()"
                        style="flex: 1; height: 50px; font-size: 16px; font-weight: 600; color: #FFFFFF;
                               background-color: var(--warna-utama); border: none; border-radius: 10px; cursor: pointer;">
                    Cetak Struk
                </button>
                <a href="index.php?halaman=kasir"
                   style="flex: 1; display: inline-flex; align-items: center; justify-content: center; height: 50px;
                          font-size: 16px; font-weight: 600; color: var(--warna-teks-utama);
                          background-color: var(--warna-latar); border: 1.5px solid #D1D5DB; border-radius: 10px; text-decoration: none;">
                    Transaksi Baru
                </a>
            </div>
        </section>
    <?php else: ?>
        <!-- ======================================================== -->
        <!-- AREA UTAMA KASIR (Kiri: Keranjang, Kanan: Scan & Cari)  -->
        <!-- ======================================================== -->
        <div class="tata-letak-kasir tanpa-cetak">

            <!-- KIRI: KERANJANG BELANJA & PEMBAYARAN -->
            <div class="panel-kasir">
                <!-- Header Keranjang -->
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;
                            border-bottom: 1.5px solid #E5E7EB; padding-bottom: 12px; margin-bottom: 12px; flex-shrink: 0;">
                    <div>
                        <h2 style="font-size: 22px; font-weight: 600;">Keranjang Belanja</h2>
                        <p style="font-size: 14px; color: var(--warna-teks-sekunder);"><?php echo (int) $jumlah_item; ?> item dipilih</p>
                    </div>

                    <?php if (!empty($keranjang)): ?>
                        <form method="POST" action="index.php?halaman=kasir&aksi=batal"
                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini? Semua barang di keranjang akan dihapus.');">
                            <?php echo kolom_csrf(); ?>
                            <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                            <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">
                            <button type="submit" class="tombol-aksi-hapus">Batalkan</button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Daftar Item Keranjang (scroll internal) -->
                <div class="daftar-keranjang-scroll">
                    <?php if (empty($keranjang)): ?>
                        <div style="padding: 32px 12px; text-align: center; color: var(--warna-teks-sekunder);
                                    border: 1.5px dashed #D1D5DB; border-radius: 10px;">
                            Keranjang masih kosong. Scan barcode atau cari barang di sebelah kanan.
                        </div>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($keranjang as $item): ?>
                                <?php $subtotal = (int) $item['harga_satuan'] * (int) $item['jumlah']; ?>
                                <div style="border: 1px solid #E5E7EB; border-radius: 10px; padding: 12px; background-color: var(--warna-latar);">
                                    <div style="display: flex; justify-content: space-between; align-items: start; gap: 8px; margin-bottom: 8px;">
                                        <div>
                                            <div style="font-size: 17px; font-weight: 600;"><?php echo e($item['nama_barang']); ?></div>
                                            <div style="font-size: 14px; color: var(--warna-teks-sekunder);">
                                                <?php echo format_rupiah((int) $item['harga_satuan']); ?> / pcs
                                            </div>
                                        </div>
                                        <form method="POST" action="index.php?halaman=kasir&aksi=hapus">
                                            <?php echo kolom_csrf(); ?>
                                            <input type="hidden" name="kode_barang" value="<?php echo e($item['kode_barang']); ?>">
                                            <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                                            <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">
                                            <button type="submit" class="tombol-aksi-hapus" style="min-height: 40px; padding: 4px 10px; font-size: 14px;">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px;">
                                        <form method="POST" action="index.php?halaman=kasir&aksi=ubah" style="display: inline-flex; align-items: center; gap: 6px;">
                                            <?php echo kolom_csrf(); ?>
                                            <input type="hidden" name="kode_barang" value="<?php echo e($item['kode_barang']); ?>">
                                            <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                                            <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">

                                            <button type="submit" name="mode" value="kurang" aria-label="Kurangi jumlah"
                                                    style="width: 44px; height: 44px; font-size: 20px; font-weight: 700; background: #FFF; border: 1.5px solid #D1D5DB; border-radius: 8px; cursor: pointer;">
                                                &minus;
                                            </button>
                                            <input  name="jumlah" value="<?php echo (int) $item['jumlah']; ?>" min="1"
                                                   max="<?php echo (int) ($item['stok_maks'] ?? $item['jumlah']); ?>"
                                                   onchange="this.form.submit()" aria-label="Jumlah"
                                                   style="width: 60px; height: 44px; text-align: center; font-size: 17px; font-weight: 700; background: #FFF; border: 1.5px solid #D1D5DB; border-radius: 8px;">
                                            <button type="submit" name="mode" value="tambah" aria-label="Tambah jumlah"
                                                    style="width: 44px; height: 44px; font-size: 20px; font-weight: 700; color: var(--warna-utama); background: #FFF; border: 1.5px solid var(--warna-utama); border-radius: 8px; cursor: pointer;">
                                                +
                                            </button>
                                        </form>

                                        <strong style="font-size: 18px;"><?php echo format_rupiah($subtotal); ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Total & Form Pembayaran (tetap di bawah panel kiri) -->
                <div style="border-top: 2px solid #E5E7EB; padding-top: 10px; margin-top: 10px; flex-shrink: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 12px; margin-bottom: 8px;">
                        <span style="font-size: 16px; font-weight: 600; color: var(--warna-teks-sekunder);">Total Belanja</span>
                        <div id="nilai-total" data-total="<?php echo (int) $total_belanja; ?>"
                             style="font-size: 28px; font-weight: 700; line-height: 1.2;">
                            <?php echo format_rupiah((int) $total_belanja); ?>
                        </div>
                    </div>

                    <form method="POST" action="index.php?halaman=kasir&aksi=bayar">
                        <?php echo kolom_csrf(); ?>
                        <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                        <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">

                        <label for="uang-diterima" style="display: block; font-size: 15px; font-weight: 600; margin-bottom: 4px;">
                            Uang Diterima (Tunai / Rp) <span style="color: var(--warna-bahaya);">*</span>
                        </label>
                        <input type="number" id="uang-diterima" name="uang_diterima" min="0"
                               placeholder="Masukkan uang dari pembeli..."
                               <?php echo empty($keranjang) ? 'disabled' : 'required'; ?>
                               style="width: 100%; height: 48px; padding: 0 14px; font-size: 18px; font-weight: 600;
                                      border: 2px solid #D1D5DB; border-radius: 10px; margin-bottom: 8px;">

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;
                                    background-color: var(--warna-latar); border-radius: 10px; padding: 8px 14px; margin-bottom: 10px;">
                            <span style="font-size: 15px; font-weight: 600; color: var(--warna-teks-sekunder);">Kembalian</span>
                            <div id="teks-kembalian" style="font-size: 24px; font-weight: 700; color: var(--warna-sukses); line-height: 1.2;">
                                Rp0
                            </div>
                        </div>

                        <button type="submit" id="tombol-bayar" <?php echo empty($keranjang) ? 'disabled' : ''; ?>
                                style="width: 100%; height: 50px; font-size: 18px; font-weight: 700; color: #FFFFFF;
                                       background-color: var(--warna-utama); border: none; border-radius: 10px;
                                       cursor: <?php echo empty($keranjang) ? 'not-allowed' : 'pointer'; ?>;
                                       opacity: <?php echo empty($keranjang) ? '0.55' : '1'; ?>;">
                            Bayar &amp; Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>

            <!-- KANAN: SCAN BARCODE, PENCARIAN & HASIL CARI BARANG -->
            <div class="panel-kasir">
                <!-- Bagian Atas Tetap: Scan Barcode & Filter -->
                <div style="flex-shrink: 0; margin-bottom: 14px;">
                    <form id="form-scan-kasir" method="POST" action="index.php?halaman=kasir&aksi=tambah" style="margin-bottom: 12px;">
                        <?php echo kolom_csrf(); ?>
                        <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                        <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">

                        <label for="kode-scan" style="display: block; font-size: 16px; font-weight: 700; margin-bottom: 6px;">
                            Scan Barcode
                        </label>
                        <input type="text" id="kode-scan" name="kode_barang"
                               <?php echo ($kata_kunci ?? '') === '' ? 'autofocus' : ''; ?>
                               placeholder="Scan barcode barang"
                               autocomplete="off"
                               style="width: 100%; height: 48px; padding: 0 14px; font-size: 16px;
                                      border: 2px solid var(--warna-utama); border-radius: 10px; outline: none;">
                    </form>

                    <form method="GET" action="index.php" style="display: flex; flex-wrap: wrap; gap: 10px;">
                        <input type="hidden" name="halaman" value="kasir">
                        <div class="kotak-cari" style="flex: 1 1 200px;">
                            <button type="submit" class="tombol-ikon-cari" aria-label="Cari barang">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </button>
                            <input type="text" name="cari" class="input-cari" value="<?php echo e($kata_kunci ?? ''); ?>"
                                   placeholder="Cari nama atau kode barang...">
                        </div>

                        <div style="flex: 0 1 190px;">
                            <select name="kode_kategori" class="pilihan-saring" onchange="this.form.submit()" aria-label="Filter kategori">
                                <option value="">Semua Kategori</option>
                                <?php foreach (($daftar_kategori ?? []) as $kategori): ?>
                                    <option value="<?php echo e((string) $kategori['kode_kategori']); ?>"
                                        <?php echo (string) ($kategori_terpilih ?? '') === (string) $kategori['kode_kategori'] ? 'selected' : ''; ?>>
                                        <?php echo e($kategori['nama']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php if (!empty($sedang_mencari)): ?>
                            <a href="index.php?halaman=kasir" class="tombol-halaman">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Hasil Pencarian Barang (hanya tampil saat dicari/disaring, scroll internal) -->
                <div class="daftar-barang-scroll">
                    <?php if (empty($sedang_mencari)): ?>
                        <div style="border: 1.5px dashed #D1D5DB; border-radius: 10px; padding: 36px 20px;
                                    text-align: center; color: var(--warna-teks-sekunder);">
                            Daftar barang akan muncul saat Anda mengetik kata kunci pencarian atau memilih kategori.
                        </div>
                    <?php elseif (empty($daftar_barang)): ?>
                        <div style="border: 1.5px dashed #D1D5DB; border-radius: 10px; padding: 32px;
                                    text-align: center; color: var(--warna-teks-sekunder);">
                            Tidak ada barang yang sesuai dengan pencarian Anda.
                        </div>
                    <?php else: ?>
                        <div class="grid-barang-kasir">
                            <?php foreach ($daftar_barang as $barang): ?>
                                <?php
                                $stok    = (int) $barang['jumlah_stok'];
                                $habis   = $stok <= 0;
                                $menipis = !$habis && $stok <= (int) ($barang['batas_stok_min'] ?? 5);
                                ?>
                                <div class="kartu-barang-kasir">
                                    <div>
                                        <div style="font-size: 13px; color: var(--warna-teks-sekunder); margin-bottom: 4px;">
                                            <?php echo e($barang['kode_barang']); ?> &bull; <?php echo e($barang['nama_kategori'] ?? 'Tanpa Kategori'); ?>
                                        </div>
                                        <div style="font-size: 18px; font-weight: 600; line-height: 1.3; margin-bottom: 8px;">
                                            <?php echo e($barang['nama_barang']); ?>
                                        </div>
                                    </div>

                                    <div>
                                        <div style="font-size: 18px; font-weight: 700; color: var(--warna-utama); margin-bottom: 4px;">
                                            <?php echo format_rupiah((int) $barang['harga_jual']); ?>
                                        </div>
                                        <div style="font-size: 14px; font-weight: 600; margin-bottom: 10px;
                                                    color: <?php echo $habis ? 'var(--warna-bahaya)' : ($menipis ? 'var(--warna-peringatan)' : 'var(--warna-sukses)'); ?>;">
                                            <?php echo $habis ? 'Stok Habis' : 'Stok: ' . $stok . ' pcs'; ?>
                                        </div>

                                        <form method="POST" action="index.php?halaman=kasir&aksi=tambah">
                                            <?php echo kolom_csrf(); ?>
                                            <input type="hidden" name="kode_barang" value="<?php echo e($barang['kode_barang']); ?>">
                                            <input type="hidden" name="cari" value="<?php echo e($kata_kunci ?? ''); ?>">
                                            <input type="hidden" name="kode_kategori" value="<?php echo e($kategori_terpilih ?? ''); ?>">
                                            <button type="submit" <?php echo $habis ? 'disabled' : ''; ?>
                                                    style="width: 100%; min-height: 48px; font-size: 16px; font-weight: 600; border: none; border-radius: 10px;
                                                           cursor: <?php echo $habis ? 'not-allowed' : 'pointer'; ?>;
                                                           color: <?php echo $habis ? 'var(--warna-teks-sekunder)' : '#FFFFFF'; ?>;
                                                           background-color: <?php echo $habis ? '#E5E7EB' : 'var(--warna-utama)'; ?>;">
                                                <?php echo $habis ? 'Stok Habis' : '+ Tambah'; ?>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Hitung kembalian otomatis saat kasir mengetik uang diterima -->
<script>
(function () {
    var totalEl   = document.getElementById('nilai-total');
    var inputUang = document.getElementById('uang-diterima');
    var kembaliEl = document.getElementById('teks-kembalian');
    var btnBayar  = document.getElementById('tombol-bayar');
    if (!totalEl || !inputUang || !kembaliEl || !btnBayar) return;

    var total = Number(totalEl.getAttribute('data-total')) || 0;

    function hitung() {
        var uang = Number(inputUang.value);
        if (total <= 0 || inputUang.value.trim() === '' || isNaN(uang)) {
            kembaliEl.textContent = 'Rp0';
            kembaliEl.style.color = 'var(--warna-sukses)';
            btnBayar.disabled = (total <= 0);
            btnBayar.style.opacity = btnBayar.disabled ? '0.55' : '1';
            return;
        }
        var selisih = uang - total;
        kembaliEl.textContent = (selisih < 0 ? 'Kurang Rp' : 'Rp') + Math.abs(selisih).toLocaleString('id-ID');
        kembaliEl.style.color = selisih < 0 ? 'var(--warna-bahaya)' : 'var(--warna-sukses)';
        btnBayar.disabled = (selisih < 0);
        btnBayar.style.opacity = btnBayar.disabled ? '0.55' : '1';
        btnBayar.style.cursor = btnBayar.disabled ? 'not-allowed' : 'pointer';
    }

    inputUang.addEventListener('input', hitung);
    hitung();
})();

// Scan barcode / ketik kode barang langsung masuk keranjang tanpa tekan Enter
(function () {
    var formScan  = document.getElementById('form-scan-kasir');
    var inputScan = document.getElementById('kode-scan');
    if (!formScan || !inputScan) return;

    var timerScan   = null;
    var waktuAkhir  = 0;
    var ketikCepat  = false;
    var sedangKirim = false;

    formScan.addEventListener('submit', function () {
        sedangKirim = true;
    });

    inputScan.addEventListener('input', function () {
        var sekarang = Date.now();
        var jeda     = waktuAkhir > 0 ? (sekarang - waktuAkhir) : 999;
        waktuAkhir   = sekarang;
        ketikCepat   = (jeda < 60);

        clearTimeout(timerScan);
        var kode = inputScan.value.trim();
        if (kode === '' || sedangKirim) return;

        timerScan = setTimeout(function () {
            if (sedangKirim) return;
            fetch('index.php?halaman=kasir&aksi=cek_kode&kode=' + encodeURIComponent(kode))
                .then(function (respon) { return respon.json(); })
                .then(function (data) {
                    if (sedangKirim) return;
                    // Jika kode ditemukan, atau scanner membaca kode cepat, langsung masukkan ke keranjang
                    if (data.ada || (ketikCepat && kode.length >= 6)) {
                        sedangKirim = true;
                        formScan.submit();
                    }
                })
                .catch(function () {});
        }, 200);
    });
})();
</script>
