<?php
include 'koneksii.php';

$siswa = null;
$bulanTerpilih = '';
$tahunAjaran = '';
$uang_gedung = 0;

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($db, $_GET['nis']);
    $bulanTerpilih = $_GET['bulan'] ?? '';
    $tahunAjaran = $_GET['tahun_ajaran'] ?? '';

    // Ambil data siswa
    $q = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis' LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $siswa = mysqli_fetch_assoc($q);

        // PERBAIKAN: Ambil tarif UG berdasarkan ANGKATAN (tahun ajaran pertama masuk)
        $angkatan = $siswa['angkatan'];
        $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1); // Misal: 2024 -> 2024/2025
        
        $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
        $tarif = mysqli_fetch_assoc($tarifQuery);
        $uang_gedung = $tarif['uang_gedung'] ?? 0;
    } else {
        echo "<script>alert('Data siswa tidak ditemukan!'); window.location='?page=tb_buktispp';</script>";
        exit;
    }
    if ($id_user) {
        $sqlProfil = "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1";
        $queryProfil = mysqli_query($db, $sqlProfil);
        $profil = mysqli_fetch_assoc($queryProfil);

        if ($profil) {
            $nm_walisiswa = $profil['nama'];
        } else {
            echo "<script>alert('Profil Pengguna belum lengkap. Silakan lengkapi terlebih dahulu.'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Akses tidak valid. Silakan login ulang.'); window.location='login.php';</script>";
        exit;
    }
    
    // PERBAIKAN: Cek apakah sudah lunas - gunakan tarif berdasarkan angkatan
    $qTotalBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar 
                                      FROM tb_buktiug 
                                      WHERE nis = '$nis' AND (statuspug = 'valid' OR statuspug = 'pending' OR statuspug = 'Cicilan')");
    $totalBayar = mysqli_fetch_assoc($qTotalBayar)['total_bayar'] ?? 0;

    // Gunakan tarif berdasarkan angkatan, bukan tahun_ajaran current
    $angkatan = $siswa['angkatan'];
    $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
    $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
    $tarifUGCheck = mysqli_fetch_assoc($tarifQuery)['uang_gedung'] ?? 0;

    if ($totalBayar >= $tarifUGCheck) {
        echo "<script>
            alert('Uang Gedung sudah lunas.');
            window.location.href = 'halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';
        </script>";
        exit;
    }
}

// PERBAIKAN: Ambil total tarif UG dari tb_tarif berdasarkan ANGKATAN siswa (tahun ajaran awal)
$angkatan = $siswa['angkatan'];
$tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1); // Misal: 2024 -> 2024/2025

$tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
$rowTarif = mysqli_fetch_assoc($tarifQuery);
$tarifUG = $rowTarif['uang_gedung'] ?? 0;

// Hitung total yang sudah dibayar DAN diterima atau pending
$nis = $siswa['nis'];
$qBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar 
                             FROM tb_buktiug 
                             WHERE nis = '$nis' AND (statuspug = 'valid' OR statuspug = 'pending' OR statuspug = 'Cicilan')");
$rowBayar = mysqli_fetch_assoc($qBayar);
$totalBayar = $rowBayar['total_bayar'] ?? 0;

// Hitung sisa
$sisaUG = $tarifUG - $totalBayar;

?>


<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Unggah Bukti Uang Gedung</title>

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
        <div class="card-header" style="background-color: #fff; color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-user-graduate mr-2"></i> Data Siswa</h4>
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
        <div class="card-header" style="background-color: #fff; color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-building mr-2"></i> Unggah Bukti Pembayaran Uang Gedung</h4>
        </div>
        <div class="card-body">
            <form method="POST" action="proses_unggah_buktiug.php" enctype="multipart/form-data">
                <input type="hidden" name="id_user" value="<?= $siswa['id_user'] ?>">
                <input type="hidden" name="nis" value="<?= $siswa['nis'] ?>">
                <input type="hidden" name="nm_walisiswa" value="<?= $nm_walisiswa ?>">
                <input type="hidden" name="nm_siswa" value="<?= $siswa['nm_siswa'] ?>">
                <input type="hidden" name="kelas" value="<?= $siswa['kelas'] ?>">
                <input type="hidden" name="angkatan" value="<?= $siswa['angkatan'] ?>">
                <input type="hidden" name="tahun_ajaran" value="<?= $siswa['tahun_ajaran'] ?>">
                <input type="hidden" name="bulan_bayarpug" value="<?= htmlspecialchars($bulanTerpilih) ?>">
                <input type="hidden" name="tanggal_bayarpug" value="<?= date('Y-m-d') ?>">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tanggal Bayar</label>
                    <input type="text" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="jenis_bayarpug"><strong>Jenis Pembayaran</strong></label>
                    <select class="form-control" name="jenis_bayarpug" id="jenis_bayarpug" onchange="updateForm()" required>
                        <option value="">-- Pilih Jenis Pembayaran --</option>
                        <option value="Lunas" id="optionLunas">Lunas</option>
                        <option value="Cicilan" id="optionCicilan">Cicilan</option>
                    </select>
                </div>

                <div class="form-group" id="jumlah_lunas_section" style="display: none;">
                    <label><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" readonly id="display_lunas" value="">
                    <input type="hidden" name="jumlah_bayarpug" id="hidden_lunas" value="" disabled>
                </div>

                <div class="form-group" id="jumlah_cicilan_section" style="display: none;">
                    <label for="jumlah_cicilan"><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" id="jumlah_cicilan" oninput="formatDanHitung()">
                    <input type="hidden" name="jumlah_bayarpug" id="jumlah_bayarpug_hidden" value="" disabled>
                </div>

                <div class="form-group" id="sisa_pembayaran_section" style="display: none;">
                    <label><strong>Sisa Yang Harus Dibayarkan</strong></label>
                    <input type="text" class="form-control" id="sisa_display" readonly>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Metode Pembayaran</label>
                    <select name="metode_bayarpug" class="form-control" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Unggah Bukti Pembayaran <small>(File harus format JPG, JPEG, PNG)</small></label>
                    <input type="file" name="bukti_bayarpug" accept="image/*" class="form-control" required>
                </div>

                <div class="form-group" id="catatan_section" style="display: none;">
                    <label class="font-weight-bold text-dark">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan keterangan (contoh : Cicilan ke 1, dst)"></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-success font-weight-bold">Kirim Pembayaran</button>
                    <button type="button" class="btn btn-secondary font-weight-bold" onclick="window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const tarifUG = <?= json_encode($tarifUG) ?>;
    const totalBayar = <?= json_encode($totalBayar) ?>;
    const sisaUG = <?= json_encode($sisaUG) ?>;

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

    function updateForm() {
        const jenis = document.getElementById("jenis_bayarpug").value;
        document.getElementById("jumlah_lunas_section").style.display = "none";
        document.getElementById("jumlah_cicilan_section").style.display = "none";
        document.getElementById("sisa_pembayaran_section").style.display = "none";
        
        document.getElementById("hidden_lunas").disabled = true;
        document.getElementById("jumlah_bayarpug_hidden").disabled = true;
        
        document.getElementById("hidden_lunas").value = "";
        document.getElementById("jumlah_bayarpug_hidden").value = "";
        document.getElementById("jumlah_cicilan").value = "";
        
        if (jenis === "Lunas") {
            document.getElementById("jumlah_lunas_section").style.display = "block";
            document.getElementById("display_lunas").value = formatRupiah(sisaUG);
            document.getElementById("hidden_lunas").value = sisaUG;
            document.getElementById("hidden_lunas").disabled = false;
        } else if (jenis === "Cicilan") {
            document.getElementById("jumlah_cicilan_section").style.display = "block";
            document.getElementById("sisa_pembayaran_section").style.display = "block";
            document.getElementById("sisa_display").value = formatRupiah(sisaUG);
            document.getElementById("jumlah_bayarpug_hidden").disabled = false;
        }

        if (jenis === "Cicilan") {
            document.getElementById("catatan_section").style.display = "block";
        } else {
            document.getElementById("catatan_section").style.display = "none";
        }
    }

    function formatDanHitung() {
        const input = document.getElementById("jumlah_cicilan");
        const raw = input.value.replace(/[^0-9]/g, '');
        const angka = parseInt(raw) || 0;
        const jumlahValid = Math.min(angka, sisaUG);

        input.value = formatRupiah(jumlahValid);
        document.getElementById("jumlah_bayarpug_hidden").value = jumlahValid;

        const sisa = Math.max(0, sisaUG - jumlahValid);
        document.getElementById("sisa_display").value = formatRupiah(sisa);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const jenisBayarSelect = document.getElementById("jenis_bayarpug");
        const optionLunas = document.getElementById("optionLunas");
        
        if (totalBayar > 0) {
            jenisBayarSelect.value = "Cicilan";
            if (optionLunas) optionLunas.style.display = "none";
        } else {
            jenisBayarSelect.value = "";
        }
        updateForm();
    });
</script>