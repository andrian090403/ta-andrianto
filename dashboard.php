<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>Dashboard</title>

<style>
body {
    background-color:#dfdfdf;
}
</style>


<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-body">
            <h4 class="text-center font-weight-bold mb-3">
                Visi, Misi, Tujuan Dan Petunjuk Pembayaran <br>
                SMP Al Bahjah Buyut<br>
                Tahun Pelajaran 2025/2026
            </h4>
            <hr>

            <p><strong>Berikut adalah Visi, Misi, Tujuan dan Pentunjuk Pembayaran :</strong></p>

            <h5><strong>Visi</strong></h5>
            <blockquote class="blockquote">
                <strong><p class="mb-0 text-center">
                    “Menjadi lembaga pendidikan professional yang bisa menghadirkan generasi berkarakter isalmi,
                    memiliki kecerdasan intelektual, emosi dan spiritual serta mampu mengamalkan Al-Qur’an untuk diri, keluarga dan bangsa.”
                </p></strong>
            </blockquote>

            <h5><strong>Misi</strong></h5>
            <ol>
                <li>Membentuk generasi berkarakter Islami yang ber-aqidahkan Ahlussunah Wal Jama’ah, Al-Asy’ariyah, Sufiyah,
                dan bermadzab sehingga mengantarkan peserta didik menjadi generasi kreatif, inovatif, responsive dan kritis serta dinamis yang bertanggung jawab.</li>
                <li>Membekasi siswa-siswi dengan akhlak yang mulia.</li>
                <li>Membiasakan siswa-siswi dekat dengan Al-Qur’an.</li>
            </ol>

            <h5><strong>Tujuan</strong></h5>
            <ol>
                <li>Membentuk generasi Qur'ani sehingga menghasilkan lulusan penghafal Al-Qur'an yang berdedikasi di lingkungan masyarakat.</li>
                <li>Menghasilkan lulusan yang mampu mengamalkan ilmu Agama Islam bagi pribadi, keluarga, dan lingkungan masyarakat.</li>
                <li>Membentuk lingkungan yang berakhlakul karimah melalui pendidikan karakter di pondok pesantren.</li>
                <li>Menghasilkan lulusan yang menguasai dasar-dasar ilmu pengetahuan sains dan teknologi serta memiliki kemampuan berfikir
                kritis, cakap berkomunikasi, bekerjasama dan kreatifitas tinggi untuk menghadapi persaingan global.</li>
                <li>Meningkatkan kopetensi profesionalisme guru melalui pengembangan profesi yang berlanjutkan.</li>
                <li>Menyiapkan peserta didik yang cakap berbahasa Arab dan Inggris sehingga mampu bersaing secara global.</li>
            </ol>

            <div class="alert alert-info mt-4">
                <strong>Petunjuk Pembayaran :</strong>
                <ul style="list-style: none; padding-left: 0;">
                    <li>
                        <strong>A. Pembayaran Langsung (Tunai)</strong><br>
                        <div style="padding-left: 20px;">
                            • Dilakukan di kantor bendahara SMP dari jam 08.00 s/d 15.00 WIB.<br>
                            • Bawa identitas diri (KTP).<br>
                            • Kwitansi resmi akan diberikan setelah pembayaran.
                        </div>
                    </li>
                    <br>
                    <li>
                        <strong>B. Transfer Bank</strong><br>
                        <div style="padding-left: 20px;">
                            • <strong>Bank:</strong> BSI (Bank Syariah Indonesia)<br>
                            • <strong>No. Rekening:</strong> 1234567890<br>
                            • <strong>Atas Nama:</strong> SMP Al Bahjah Buyut<br>
                            • Gunakan format catatan transfer : <em>Bayar SPP Mei - Ahmad Maulana</em>
                        </div>
                    </li>
                </ul>

                <strong class="mt-3 d-block">Petunjuk Unggah Bukti Pembayaran :</strong>
                <ol style="padding-left: 20px; margin-top: 10px;">
                    <li>Login ke akun wali siswa.</li>
                    <li>Lengkapi profil pengguna.</li>
                    <li>Buka menu <strong>Unggah Bukti Bayar &gt; Pilih Jenis Unggah Bukti</strong>.</li>
                    <li>Pilih jenis pembayaran : <strong>Uang Gedung</strong> atau <strong>SPP Bulanan</strong>.</li>
                    <li>Isi semua data pembayaran.</li>
                    <li>Unggah bukti transfer (JPG, PNG, atau PDF, maksimal 2 MB).</li>
                    <li>Klik tombol <strong>Kirim Pembayaran</strong>.</li>
                    <li>Jika terdapat kode <strong>"~B."</strong> pada catatan, menandakan Bendahara yang mengunggah bukti.</li>
                </ol>
                <p><em>⏳ Bukti akan diverifikasi oleh Bendahara.</em></p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_GET['lengkapi']) && $_GET['lengkapi'] == '1'): ?>
<!-- Modal Lengkapi Data -->
<div class="modal fade" id="lengkapiModal" tabindex="-1" aria-labelledby="lengkapiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- modal-lg membuatnya lebih lebar -->
    <div class="modal-content shadow-lg border-0 rounded-4">
      <div class="modal-header bg-success text-white rounded-top-4">
        <h4 class="modal-title fw-bold" id="lengkapiModalLabel">⚠️ Lengkapi Data Anda</h4>
      </div>
      <div class="modal-body px-4 py-3">
        <p class="fs-5 text-dark mb-3">
        Mohon untuk melengkapi data profil pengguna terlebih dahulu, agar dapat melanjutkan proses <strong>unggah bukti pembayaran</strong> dengan lancar.
        </p>
        <ul class="fs-5 text-dark">
          <li>Lengkapi data diri wali siswa di menu <strong>Pengaturan Profil</strong>.</li>
        </ul>
        <p class="mt-3 text-muted"><em>Sistem tidak akan memproses unggah bukti pembayaran sampai data Anda lengkap.</em></p>
      </div>
      <div class="modal-footer bg-light rounded-bottom-4">
        <a href="settingprofil.php" class="btn btn-success btn-lg px-4">
          Lengkapi Sekarang
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Script untuk auto-show modal -->
<script>
  window.addEventListener('load', function () {
    var modal = new bootstrap.Modal(document.getElementById('lengkapiModal'));
    modal.show();
  });
</script>
<?php endif; ?>