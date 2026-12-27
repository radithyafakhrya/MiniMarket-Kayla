<!-- ============================================================ -->
<!-- HALAMAN UBAH DATA BARANG                                     -->
<!-- Berkas: app/views/barang/ubah.php                            -->
<!-- Penanggung Jawab: Rafli                                      -->
<!-- Hanya bisa diakses oleh: Pemilik Toko                        -->
<!-- ============================================================ -->

<div class="area-konten">
    <!-- Pembungkus Tengah (memusatkan judul dan kartu formulir di area konten) -->
    <div style="max-width: 620px; margin: 0 auto;">
        <!-- Judul Halaman -->
        <div style="margin-bottom: 24px;">
            <a href="index.php?halaman=barang"
               style="font-size: 16px; color: var(--warna-utama); text-decoration: none; font-weight: 500;
                      display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px;"
               onmouseover="this.style.color='var(--warna-hover)'"
               onmouseout="this.style.color='var(--warna-utama)'">
                &larr; Kembali ke Daftar Barang
            </a>
            <h1 style="font-size: 28px; font-weight: 700; color: var(--warna-teks-utama); line-height: 1.3;">
                Ubah Data Barang
            </h1>
            <p style="font-size: 16px; color: var(--warna-teks-sekunder); margin-top: 4px;">
                Perbarui informasi barang di bawah ini, lalu tekan Simpan Perubahan.
            </p>
        </div>

        <!-- Pesan Kilat -->
        <?php echo tampilkan_pesan_kilat(); ?>

        <!-- Formulir Ubah Barang -->
        <div class="kartu" style="background-color: var(--warna-kartu); border-radius: 12px;
                                  box-shadow: 0 1px 3px rgba(0,0,0,0.08); border: 1px solid #E5E7EB;
                                  padding: 32px; width: 100%;">

            <form method="POST" action="index.php?halaman=barang&aksi=perbarui">
                <?php echo kolom_csrf(); ?>
                <input type="hidden" name="id" value="<?php echo (int) $barang['id']; ?>">

                <!-- Kode Barang -->
                <div style="margin-bottom: 20px;">
                    <label for="kode_barang"
                           style="display: block; font-size: 16px; font-weight: 600;
                                  color: var(--warna-teks-utama); margin-bottom: 8px;">
                        Kode Barang <span style="color: var(--warna-bahaya);">*</span>
                    </label>
                    <input type="text"
                           id="kode_barang"
                           name="kode_barang"
                           value="<?php echo e((string) ($barang['kode_barang'] ?? '')); ?>"
                           placeholder="Contoh: BRG001"
                           required
                           style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                  font-family: 'Inter', 'Segoe UI', sans-serif;
                                  color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                  border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                  transition: border-color 0.2s ease;"
                           onfocus="this.style.borderColor='var(--warna-utama)'"
                           onblur="this.style.borderColor='#D1D5DB'">
                </div>

                <!-- Nama Barang -->
                <div style="margin-bottom: 20px;">
                    <label for="nama_barang"
                           style="display: block; font-size: 16px; font-weight: 600;
                                  color: var(--warna-teks-utama); margin-bottom: 8px;">
                        Nama Barang <span style="color: var(--warna-bahaya);">*</span>
                    </label>
                    <input type="text"
                           id="nama_barang"
                           name="nama_barang"
                           value="<?php echo e((string) ($barang['nama_barang'] ?? '')); ?>"
                           placeholder="Contoh: Minyak Goreng 2L"
                           required
                           style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                  font-family: 'Inter', 'Segoe UI', sans-serif;
                                  color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                  border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                  transition: border-color 0.2s ease;"
                           onfocus="this.style.borderColor='var(--warna-utama)'"
                           onblur="this.style.borderColor='#D1D5DB'">
                </div>

                <!-- Kategori Barang -->
                <div style="margin-bottom: 20px;">
                    <label for="kode_kategori"
                           style="display: block; font-size: 16px; font-weight: 600;
                                  color: var(--warna-teks-utama); margin-bottom: 8px;">
                        Kategori
                    </label>
                    <select id="kode_kategori"
                            name="kode_kategori"
                            style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                   font-family: 'Inter', 'Segoe UI', sans-serif;
                                   color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                   border: 2px solid #D1D5DB; border-radius: 10px; outline: none; cursor: pointer;
                                   transition: border-color 0.2s ease;"
                            onfocus="this.style.borderColor='var(--warna-utama)'"
                            onblur="this.style.borderColor='#D1D5DB'">
                        <option value="">-- Pilih Kategori (Opsional) --</option>
                        <?php foreach (($daftar_kategori ?? []) as $kategori): ?>
                            <option value="<?php echo e((string) $kategori['kode_kategori']); ?>"
                                <?php echo (string) ($barang['kode_kategori'] ?? '') === (string) $kategori['kode_kategori'] ? 'selected' : ''; ?>>
                                <?php echo e($kategori['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Harga Modal & Harga Jual -->
                <div style="display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
                    <div style="flex: 1 1 220px;">
                        <label for="harga_modal"
                               style="display: block; font-size: 16px; font-weight: 600;
                                      color: var(--warna-teks-utama); margin-bottom: 8px;">
                            Harga Modal (Rp)
                        </label>
                        <input type="number"
                               id="harga_modal"
                               name="harga_modal"
                               value="<?php echo (int) ($barang['harga_modal'] ?? 0); ?>"
                               min="0"
                               placeholder="0"
                               style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                      font-family: 'Inter', 'Segoe UI', sans-serif;
                                      color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                      border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                      transition: border-color 0.2s ease;"
                               onfocus="this.style.borderColor='var(--warna-utama)'"
                               onblur="this.style.borderColor='#D1D5DB'">
                    </div>

                    <div style="flex: 1 1 220px;">
                        <label for="harga_jual"
                               style="display: block; font-size: 16px; font-weight: 600;
                                      color: var(--warna-teks-utama); margin-bottom: 8px;">
                            Harga Jual (Rp) <span style="color: var(--warna-bahaya);">*</span>
                        </label>
                        <input type="number"
                               id="harga_jual"
                               name="harga_jual"
                               value="<?php echo (int) ($barang['harga_jual'] ?? 0); ?>"
                               min="1"
                               placeholder="Contoh: 34000"
                               required
                               style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                      font-family: 'Inter', 'Segoe UI', sans-serif;
                                      color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                      border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                      transition: border-color 0.2s ease;"
                               onfocus="this.style.borderColor='var(--warna-utama)'"
                               onblur="this.style.borderColor='#D1D5DB'">
                    </div>
                </div>

                <!-- Jumlah Stok & Batas Stok Minimum -->
                <div style="display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 28px;">
                    <div style="flex: 1 1 220px;">
                        <label for="jumlah_stok"
                               style="display: block; font-size: 16px; font-weight: 600;
                                      color: var(--warna-teks-utama); margin-bottom: 8px;">
                            Jumlah Stok
                        </label>
                        <input type="number"
                               id="jumlah_stok"
                               name="jumlah_stok"
                               value="<?php echo (int) ($barang['jumlah_stok'] ?? 0); ?>"
                               min="0"
                               placeholder="0"
                               style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                      font-family: 'Inter', 'Segoe UI', sans-serif;
                                      color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                      border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                      transition: border-color 0.2s ease;"
                               onfocus="this.style.borderColor='var(--warna-utama)'"
                               onblur="this.style.borderColor='#D1D5DB'">
                    </div>

                    <div style="flex: 1 1 220px;">
                        <label for="batas_stok_min"
                               style="display: block; font-size: 16px; font-weight: 600;
                                      color: var(--warna-teks-utama); margin-bottom: 8px;">
                            Batas Stok Minimum
                        </label>
                        <input type="number"
                               id="batas_stok_min"
                               name="batas_stok_min"
                               value="<?php echo (int) ($barang['batas_stok_min'] ?? 5); ?>"
                               min="0"
                               placeholder="5"
                               style="width: 100%; height: 52px; padding: 0 16px; font-size: 16px;
                                      font-family: 'Inter', 'Segoe UI', sans-serif;
                                      color: var(--warna-teks-utama); background-color: var(--warna-kartu);
                                      border: 2px solid #D1D5DB; border-radius: 10px; outline: none;
                                      transition: border-color 0.2s ease;"
                               onfocus="this.style.borderColor='var(--warna-utama)'"
                               onblur="this.style.borderColor='#D1D5DB'">
                        <p style="font-size: 14px; color: var(--warna-teks-sekunder); margin-top: 6px;">
                            Peringatan stok menipis muncul jika stok &le; batas ini.
                        </p>
                    </div>
                </div>

                <!-- Tombol Simpan & Batal -->
                <div style="display: flex; gap: 12px;">
                    <button type="submit"
                            style="flex: 1; height: 56px; font-size: 18px; font-weight: 600;
                                   font-family: 'Inter', 'Segoe UI', sans-serif;
                                   color: #FFFFFF; background-color: var(--warna-utama);
                                   border: none; border-radius: 10px; cursor: pointer;
                                   transition: background-color 0.2s ease;"
                            onmouseover="this.style.backgroundColor='var(--warna-hover)'"
                            onmouseout="this.style.backgroundColor='var(--warna-utama)'">
                        Simpan Perubahan
                    </button>
                    <a href="index.php?halaman=barang"
                       style="flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center;
                              height: 56px; padding: 0 28px; font-size: 18px; font-weight: 600;
                              color: var(--warna-teks-sekunder); background-color: transparent;
                              border: 2px solid #D1D5DB; border-radius: 10px; text-decoration: none;
                              transition: border-color 0.2s ease;"
                       onmouseover="this.style.borderColor='var(--warna-utama)'; this.style.color='var(--warna-utama)'"
                       onmouseout="this.style.borderColor='#D1D5DB'; this.style.color='var(--warna-teks-sekunder)'">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
