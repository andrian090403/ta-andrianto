<?php
require 'vendor/autoload.php';
include 'koneksii.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $file = $_FILES['fileexcel']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $data = $spreadsheet->getActiveSheet()->toArray();

    $berhasil = 0;
    $gagal = 0;
    $log_error = [];

    foreach ($data as $i => $row) {
        if ($i == 0) continue; // Skip baris header
        if (array_filter($row) == []) continue; // Skip baris kosong

        $baris_ke = $i + 1;

        $nis          = mysqli_real_escape_string($db, trim($row[0] ?? ''));
        $nm_siswa     = mysqli_real_escape_string($db, trim($row[1] ?? ''));
        $kelas        = mysqli_real_escape_string($db, trim($row[2] ?? ''));
        $angkatan     = mysqli_real_escape_string($db, trim($row[3] ?? ''));
        $tahun_ajaran = mysqli_real_escape_string($db, trim($row[4] ?? ''));
        $nm_walisiswa = mysqli_real_escape_string($db, trim($row[5] ?? ''));
        $status       = mysqli_real_escape_string($db, trim($row[6] ?? ''));

        $id_user = $nis; // otomatis: id_user = nis

        // Validasi kolom wajib
        if (empty($nis) || empty($nm_siswa) || empty($kelas)) {
            $gagal++;
            $log_error[] = "Baris $baris_ke: Data tidak lengkap.";
            continue;
        }

        // Cek apakah NIS sudah ada
        $cek = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis'");
        if (mysqli_num_rows($cek) == 0) {
            $insert = mysqli_query($db, "INSERT INTO tb_siswa 
                (nis, id_user, nm_siswa, kelas, angkatan, tahun_ajaran, nm_walisiswa, status)
                VALUES 
                ('$nis', '$id_user', '$nm_siswa', '$kelas', '$angkatan', '$tahun_ajaran', '$nm_walisiswa', '$status')");

            if ($insert) {
                $berhasil++;
            } else {
                $gagal++;
                $log_error[] = "Baris $baris_ke: Gagal menyimpan ke database.";
            }
        } else {
            $gagal++;
            $log_error[] = "Baris $baris_ke: NIS '$nis' sudah ada.";
        }
    }

// Hasil Import
if ($gagal > 0) {
    echo '<div class="container-fluid main" style="padding-left:10px; padding-right:6px; padding-top:30px;">';
    echo '  <div class="alert alert-warning shadow-sm" role="alert">';
    echo '    <h4 class="alert-heading">Import Selesai dengan Catatan!</h4>';
    echo "    <p><strong>$berhasil</strong> data berhasil ditambahkan.</p>";
    echo "    <p><strong>$gagal</strong> data gagal ditambahkan karena kesalahan berikut :</p>";
    echo '    <ul class="mb-0">';
    foreach ($log_error as $err) {
        echo "<li>$err</li>";
    }
    echo '    </ul>';
    echo '  </div>';
    echo '  <a href="?page=data_siswa" class="btn btn-info mt-3"><i class="fas fa-arrow-left"></i> Kembali ke Data Siswa</a>';
    echo '</div>';
    exit;
} else {
    echo "<script>
        alert('Import selesai! $berhasil data berhasil ditambahkan.');
        window.location='?page=data_siswa';
    </script>";
}
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Import Data Siswa</title>
<style>
body { 
    background-color: #dfdfdf; 
}
.card-header-custom { 
    background-color: #ffffff; 
    border-bottom: 3px solid #28a745; 
    padding: 15px 20px; 
}
.card-header-custom h4 { 
    margin: 0; font-weight: 700; 
    color: #28a745; 
}
</style>
<!-- FORM UPLOAD FILE -->
<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-file-import mr-2"></i> Import Data Siswa</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Pilih File Excel (.xlsx):</label>
                    <input type="file" name="fileexcel" class="form-control" accept=".xlsx" required>
                </div>
                <button type="submit" name="import" class="btn btn-success font-weight-bold">Import Sekarang</button>
                <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
            </form>
        </div>
    </div>
</div>
