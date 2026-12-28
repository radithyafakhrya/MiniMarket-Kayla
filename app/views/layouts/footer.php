<?php
// ============================================================
// TATA LETAK BILAH BAWAH (FOOTER)
// Berkas: app/views/layouts/footer.php
// Penanggung Jawab: Delia
// ============================================================
?>
<!-- Penutup Konten Utama & Wadah Tengah (dibuka di header.php & sidebar.php) -->
</main>
</div>

    <!-- Bilah Bawah -->
    <footer class="bilah-bawah">
        Sistem Kasir Web v<?php echo e(VERSI_SISTEM); ?> &bull; Desain Aksesibel Ramah Lansia &bull;
        <?php echo e(NAMA_TOKO); ?> &copy; <?php echo date('Y'); ?>
    </footer>
</div>

<!-- Skrip Jam Real-Time pada Bilah Atas (update setiap 1 detik tanpa refresh) -->
<script>
(function () {
    // Ambil elemen tampilan jam di header.php
    var elemenJam = document.getElementById('jam-sekarang');
    if (!elemenJam) return;

    // Hitung selisih waktu antara jam server (PHP) dan jam perangkat pengguna
    var waktuServerAwal = Number(elemenJam.getAttribute('data-server-ms')) || Date.now();
    var selisihWaktu = waktuServerAwal - Date.now();

    var namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var namaBulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    // Fungsi untuk memformat ulang tanggal & jam WIB lalu menampilkannya ke header
    function perbaruiJam() {
        // Hitung waktu WIB (UTC+7) secara konsisten di semua peramban
        var wib = new Date(Date.now() + selisihWaktu + (7 * 3600 * 1000));
        var hari = namaHari[wib.getUTCDay()];
        var tanggal = wib.getUTCDate();
        var bulan = namaBulan[wib.getUTCMonth()];
        var tahun = wib.getUTCFullYear();
        var jam = String(wib.getUTCHours()).padStart(2, '0');
        var menit = String(wib.getUTCMinutes()).padStart(2, '0');

        elemenJam.textContent = hari + ', ' + tanggal + ' ' + bulan + ' ' + tahun + ' | ' + jam + '.' + menit + ' WIB';
    }

    // Jalankan sekali saat halaman siap, lalu ulangi setiap 1000 ms (1 detik)
    perbaruiJam();
    setInterval(perbaruiJam, 1000);
})();
</script>

<!-- Skrip Buka/Tutup Menu Samping (kembali ke mode ikon saat tidak dipakai) -->
<script>
(function () {
    var menuSamping = document.getElementById('menu-samping');
    var tombolSidebar = document.getElementById('tombol-sidebar');
    if (!menuSamping || !tombolSidebar) return;

    // Ubah status buka/tutup saat tombol menu diklik
    tombolSidebar.addEventListener('click', function () {
        var sedangTerbuka = menuSamping.classList.toggle('terbuka');
        tombolSidebar.setAttribute('aria-expanded', sedangTerbuka ? 'true' : 'false');
    });

    // Tutup kembali ke mode ikon jika pengguna mengklik area di luar sidebar
    document.addEventListener('click', function (acara) {
        if (!menuSamping.contains(acara.target) && menuSamping.classList.contains('terbuka')) {
            menuSamping.classList.remove('terbuka');
            tombolSidebar.setAttribute('aria-expanded', 'false');
        }
    });
})();
</script>

<!-- Skrip Pencarian Langsung Tanpa Tekan Enter (Kasir, Barang, Kategori) -->
<script>
(function () {
    var daftarCari = document.querySelectorAll('input.input-cari[name="cari"]');
    if (!daftarCari.length) return;

    // Kembalikan fokus & posisi kursor ke akhir teks setelah halaman selesai memuat hasil pencarian
    if (sessionStorage.getItem('fokus_cari_aktif') === '1') {
        sessionStorage.removeItem('fokus_cari_aktif');
        var inputPertama = daftarCari[0];
        inputPertama.focus();
        var panjang = inputPertama.value.length;
        if (typeof inputPertama.setSelectionRange === 'function') {
            inputPertama.setSelectionRange(panjang, panjang);
        }
    }

    daftarCari.forEach(function (inputCari) {
        var timerCari = null;
        inputCari.addEventListener('input', function () {
            clearTimeout(timerCari);
            timerCari = setTimeout(function () {
                if (inputCari.form) {
                    sessionStorage.setItem('fokus_cari_aktif', '1');
                    inputCari.form.submit();
                }
            }, 350);
        });
    });
})();
</script>
</body>

</html>