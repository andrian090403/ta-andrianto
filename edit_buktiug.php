<?php
include "koneksii.php";
$id_user = $_SESSION['id_user'] ?? null;

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak valid.'); window.location='index.php?page=buktiug';</script>";
    exit;
}

$id_buktiug = $_GET['id'];

// Ambil data bukti
$query = mysqli_query($db, "SELECT * FROM tb_buktiug WHERE id_buktiug = '$id_buktiug'");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    echo "<script>alert('Data tidak ditemukan.'); window.location='index.php?page=buktiug';</script>";
    exit;
}

// Ambil nama wali
$query_profil = mysqli_query($db, "SELECT nama FROM profil WHERE id_user = '$id_user' LIMIT 1");
$profil = mysqli_fetch_assoc($query_profil);
$nm_walisiswa = $profil['nama'] ?? '';

// Ambil data siswa
$nis = $data['nis'];
$qSiswa = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis = '$nis' LIMIT 1");
$siswa = mysqli_fetch_assoc($qSiswa);

// Ambil tarif UG dari tahun ajaran siswa
$angkatan = $siswa['angkatan'];
$tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
$tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
$tarifUG = mysqli_fetch_assoc($tarifQuery)['uang_gedung'] ?? 0;

// Hitung total bayar valid + pending
$qBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar 
                             FROM tb_buktiug 
                             WHERE nis = '$nis' 
                             AND (statuspug = 'valid' OR statuspug = 'pending')");
$rowBayar = mysqli_fetch_assoc($qBayar);
$totalBayarAll = $rowBayar['total_bayar'] ?? 0;

// Kurangi dengan pembayaran yang sedang diedit
$jumlahLama = $data['jumlah_bayarpug'] ?? 0;
$totalBayar = $totalBayarAll - $jumlahLama;

$sisaUG = $tarifUG - $totalBayar;

?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ubah Bukti Uang Gedung</title>

<style>
    table.table th, table.table td {
        color: #212529;
        font-weight: 500;
        font-size: 15px;
    }
</style>

<div class="container-fluid" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <!-- DATA SISWA -->
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-user mr-2"></i> Data Siswa</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>NIS</th><td><?= $siswa['nis'] ?></td></tr>
                <tr><th>Nama Siswa</th><td><?= $siswa['nm_siswa'] ?></td></tr>
                <tr><th>Kelas</th><td><?= $siswa['kelas'] ?></td></tr>
                <tr><th>Angkatan</th><td><?= $siswa['angkatan'] ?></td></tr>
                <tr><th>Tahun Ajaran</th><td><?= $siswa['tahun_ajaran'] ?></td></tr>
                <tr><th>Nama Wali</th><td><?= $nm_walisiswa ?></td></tr>
                <tr><th>Status</th><td>
                     <?php
                    $status = strtolower($siswa['status']);
                    $badge = ($status == 'aktif') ? 'success' :
                             (($status == 'nonaktif') ? 'danger' :
                             (($status == 'pindah') ? 'warning' : 'secondary'));
                    $label = ucfirst($status);
                    echo '<span class="badge badge-' . $badge . '">' . $label . '</span>';
                    ?>
                </td></tr>
            </table>
        </div>
    </div>

    <!-- FORM UPLOAD -->
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-building mr-2"></i> Ubah Bukti Pembayaran Uang Gedung</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="proses_edit_buktiug.php" enctype="multipart/form-data">
                <input type="hidden" name="id_buktiug" value="<?= $id_buktiug ?>">
                <input type="hidden" name="id_user" value="<?= $siswa['id_user'] ?>">
                <input type="hidden" name="nis" value="<?= $siswa['nis'] ?>">
                <input type="hidden" name="nm_walisiswa" value="<?= $nm_walisiswa ?>">
                <input type="hidden" name="nm_siswa" value="<?= $siswa['nm_siswa'] ?>">
                <input type="hidden" name="kelas" value="<?= $siswa['kelas'] ?>">
                <input type="hidden" name="angkatan" value="<?= $siswa['angkatan'] ?>">
                <input type="hidden" name="tahun_ajaran" value="<?= $siswa['tahun_ajaran'] ?>">
                <input type="hidden" name="tanggal_bayarpug" value="<?= date('Y-m-d') ?>">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tanggal Bayar</label>
                    <input type="text" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="jenis_bayarpug"><strong>Jenis Pembayaran</strong></label>
                    <select class="form-control" name="jenis_bayarpug" id="jenis_bayarpug" onchange="updateForm()" required>
                        <option value="">-- Pilih Jenis Pembayaran --</option>
                        <option value="Lunas" id="optionLunas" <?= $data['jenis_bayarpug'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                        <option value="Cicilan" id="optionCicilan" <?= $data['jenis_bayarpug'] == 'Cicilan' ? 'selected' : '' ?>>Cicilan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="metode_bayarpug"><strong>Metode Pembayaran</strong></label>
                    <select class="form-control" name="metode_bayarpug" id="metode_bayarpug" required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="Transfer Bank" <?= $data['metode_bayarpug'] == 'Transfer Bank' ? 'selected' : '' ?>>Transfer Bank</option>
                        <option value="Tunai" <?= $data['metode_bayarpug'] == 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                    </select>
                </div>

                <div class="form-group" id="jumlah_lunas_section" style="display: none;">
                    <label><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" readonly id="display_lunas" value="<?= number_format($sisaUG, 0, ',', '.') ?>">
                    <input type="hidden" name="jumlah_bayarpug" id="hidden_lunas" value="<?= $sisaUG ?>">
                </div>

                <div class="form-group" id="jumlah_cicilan_section" style="display: none;">
                    <label for="jumlah_cicilan"><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" name="jumlah_cicilan" id="jumlah_cicilan" 
                        oninput="formatDanHitung()" value="<?= 'Rp. ' . number_format($data['jumlah_bayarpug'], 0, ',', '.') ?>">
                    <input type="hidden" name="jumlah_bayarpug" id="jumlah_bayarpug_hidden" value="<?= $data['jumlah_bayarpug'] ?>">
                </div>

                <div class="form-group" id="sisa_pembayaran_section" style="display: none;">
                    <label><strong>Sisa Yang Harus Dibayarkan</strong></label>
                    <input type="text" class="form-control" id="sisa_display" readonly value="<?= number_format($sisaUG - $data['jumlah_bayarpug'], 0, ',', '.') ?>">
                </div>

                <div class="form-group">
                    <label>Upload Bukti Bayar <small>(Kosongkan jika tidak ingin diubah)</small></label>
                    <input type="file" name="bukti_bayarpug" class="form-control" accept=".jpg,.jpeg,.png">
                    <?php if (!empty($data['bukti_bayarpug'])): ?>
                        <small class="text-muted">File saat ini: <?= $data['bukti_bayarpug'] ?></small>
                    <?php endif; ?>
                </div>
                
                <div class="form-group" id="catatan_section" style="display: none;">
                    <label class="font-weight-bold text-dark">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan keterangan"><?= htmlspecialchars($data['catatan'] ?? '') ?></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-success font-weight-bold">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary font-weight-bold" onclick="window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const tarifUG = <?= $tarifUG ?>;
    const totalBayar = <?= $totalBayar ?>;
    const sisaUG = <?= $sisaUG ?>;
    const jenisLama = '<?= $data['jenis_bayarpug'] ?>';
    const jumlahLama = <?= $data['jumlah_bayarpug'] ?>;

    function updateForm() {
        const jenis = document.getElementById("jenis_bayarpug").value;

        // Reset tampilan semua section
        document.getElementById("jumlah_lunas_section").style.display = "none";
        document.getElementById("jumlah_cicilan_section").style.display = "none";
        document.getElementById("sisa_pembayaran_section").style.display = "none";
        document.getElementById("catatan_section").style.display = "none"; // <- Tambahkan ini agar selalu reset

        // Lunas
        if (jenis === "Lunas") {
            document.getElementById("jumlah_lunas_section").style.display = "block";
            document.getElementById("display_lunas").value = formatRupiah(sisaUG);
            document.getElementById("hidden_lunas").value = sisaUG;
        }

        // Cicilan
        if (jenis === "Cicilan") {
            document.getElementById("jumlah_cicilan_section").style.display = "block";
            document.getElementById("sisa_pembayaran_section").style.display = "block";
            document.getElementById("catatan_section").style.display = "block"; // <- Tampilkan jika cicilan
            hitungSisa();
        }
    }

    function formatDanHitung() {
        const input = document.getElementById("jumlah_cicilan");
        const raw = input.value.replace(/[^0-9]/g, '');
        const angka = parseInt(raw) || 0;

        input.value = formatRupiah(angka);
        document.getElementById("jumlah_bayarpug_hidden").value = angka;

        const sisa = Math.max(0, sisaUG - angka);
        document.getElementById("sisa_display").value = formatRupiah(sisa);
    }

    function formatRupiah(angka) {
        if (!angka && angka !== 0) return "Rp. 0";

        const number_string = angka.toString().replace(/[^,\d]/g, '');
        const split = number_string.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp. ' + rupiah;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const jenisSelect = document.getElementById("jenis_bayarpug");
        const optionLunas = document.getElementById("optionLunas");

        // Set default value
        jenisSelect.value = jenisLama;

        // Hide opsi lunas kalau sudah pernah bayar sebagian
        if (totalBayar > 0 && jenisLama !== 'Lunas') {
            if (optionLunas) optionLunas.style.display = "none";
        }

        // Panggil updateForm pertama kali
        updateForm();

        // Pasang event listener ke dropdown
        jenisSelect.addEventListener("change", updateForm);
    });
</script>