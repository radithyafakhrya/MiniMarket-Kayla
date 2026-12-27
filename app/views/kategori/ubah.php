<!-- ============================================================ -->
<!-- HALAMAN UBAH KATEGORI BARANG                                 -->
<!-- Berkas: app/views/kategori/ubah.php                          -->
<!-- Akses: Hanya Pemilik Toko                                    -->
<!-- ============================================================ -->

<div class="area-konten">
    <!-- Pembungkus Tengah (memusatkan judul dan kartu formulir di area konten) -->
    <div style="max-width: 560px; margin: 0 auto;">
        <!-- Judul Halaman -->
        <div style="margin-bottom: 24px;">
            <a href="index.php?halaman=kategori"
               style="font-size: 16px; color: var(--warna-utama); text-decoration: none; font-weight: 500;
                      display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px;"
               onmouseover="this.style.color='var(--warna-hover)'"
               onmouseout="this.style.color='var(--warna-utama)'">
                &larr; Kembali ke Daftar Kategori
            </a>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                Ubah Kategori Barang
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 4px;">
                Perbarui kode atau nama kategori di bawah ini, lalu tekan Simpan Perubahan.
            </p>
        </div>

        <!-- Pesan Kilat -->
        <?php echo tampilkan_pesan_kilat(); ?>

        <!-- Formulir Ubah Kategori -->
        <div class="kartu" style="background-color: var(--warna-kartu); border-radius: 12px;
                                  box-shadow: 0 1px 3px rgba(0,0,0,0.06); border: 1px solid #E5E7EB;
                                  padding: 32px; width: 100%;">

            <form method="POST" action="index.php?halaman=kategori&aksi=perbarui">
                <?php echo kolom_csrf(); ?>
                <input type="hidden" name="id" value="<?php echo (int) $kategori['id']; ?>">

                <!-- Kode Kategori -->
                <div style="margin-bottom: 20px;">
                    <label for="kode_kategori"
                           style="display: block; font-size: 16px; font-weight: 600;
                                  color: var(--warna-teks-utama); margin-bottom: 8px;">
                        Kode Kategori <span style="color: var(--warna-bahaya);">*</span>
                    </label>
                    <input type="text"
                           id="kode_kategori"
                           name="kode_kategori"
                           value="<?php echo e((string) ($kategori['kode_kategori'] ?? '')); ?>"
                           placeholder="Masukkan kode kategori (contoh: KAT001)"
                           maxlength="50"
                           required
                           style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
                                  color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                  border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                  transition: border-color 0.2s ease;"
                           onfocus="this.style.borderColor='var(--warna-utama)'"
                           onblur="this.style.borderColor='#D1D5DB'">
                    <p style="font-size: 14px; color: var(--warna-teks-sekunder); margin-top: 6px;">
                        Gunakan huruf atau angka tanpa spasi. Barang terkait tetap terhubung otomatis saat kode diubah.
                    </p>
                </div>

                <!-- Nama Kategori -->
                <div style="margin-bottom: 28px;">
                    <label for="nama"
                           style="display: block; font-size: 16px; font-weight: 600;
                                  color: var(--warna-teks-utama); margin-bottom: 8px;">
                        Nama Kategori <span style="color: var(--warna-bahaya);">*</span>
                    </label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           value="<?php echo e((string) ($kategori['nama'] ?? '')); ?>"
                           placeholder="Masukkan nama kategori (contoh: Bumbu Dapur)"
                           maxlength="100"
                           required
                           style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
                                  color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                  border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                  transition: border-color 0.2s ease;"
                           onfocus="this.style.borderColor='var(--warna-utama)'"
                           onblur="this.style.borderColor='#D1D5DB'">
                </div>

                <!-- Tombol -->
                <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                    <button type="submit"
                            style="flex: 1; min-width: 140px; height: 56px; font-size: 18px; font-weight: 600;
                                   font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
                                   color: #FFFFFF; background-color: var(--warna-utama);
                                   border: none; border-radius: 10px; cursor: pointer;
                                   transition: background-color 0.2s ease;"
                            onmouseover="this.style.backgroundColor='var(--warna-hover)'"
                            onmouseout="this.style.backgroundColor='var(--warna-utama)'">
                        Simpan Perubahan
                    </button>
                    <a href="index.php?halaman=kategori"
                       style="flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center;
                              height: 56px; padding: 0 28px; font-size: 18px; font-weight: 600;
                              color: var(--warna-teks-sekunder); background-color: transparent;
                              border: 2px solid #D1D5DB; border-radius: 10px; text-decoration: none;
                              transition: border-color 0.2s ease, color 0.2s ease;"
                       onmouseover="this.style.borderColor='var(--warna-utama)'; this.style.color='var(--warna-utama)'"
                       onmouseout="this.style.borderColor='#D1D5DB'; this.style.color='var(--warna-teks-sekunder)'">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
