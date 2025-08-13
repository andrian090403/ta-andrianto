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
        if ($i == 0) continue;

        if (array_filter($row) == []) continue;

        $baris_ke = $i + 1;

        $id_user  = trim($row[0] ?? '');
        $username = trim($row[1] ?? '');
        $password = trim($row[2] ?? '');
        $nama     = trim($row[3] ?? '');
        $levelRaw = trim($row[4] ?? '');

        // Validasi kolom wajib
        if (empty($id_user) || empty($username) || empty($password) || empty($nama)) {
            $gagal++;
            $log_error[] = "Baris $baris_ke: Data tidak lengkap.";
            continue;
        }

        // Validasi level
        if (!in_array($levelRaw, ['1', '2', '3'])) {
            $gagal++;
            $log_error[] = "Baris $baris_ke: Level tidak valid (harus 1, 2, atau 3).";
            continue;
        }

        $level = (int)$levelRaw;

        // Cek apakah user sudah ada
        $cek = mysqli_query($db, "SELECT * FROM user WHERE id_user='$id_user'");
        if (mysqli_num_rows($cek) == 0) {
            $insert = mysqli_query($db, "INSERT INTO user 
                (id_user, username, password, nama, level, waktu_dibuat)
                VALUES 
                ('$id_user', '$username', '$password', '$nama', '$level', NOW())");

            if ($insert) {
                $berhasil++;
            } else {
                $gagal++;
                $log_error[] = "Baris $baris_ke: Gagal menyimpan ke database.";
            }
        } else {
            $gagal++;
            $log_error[] = "Baris $baris_ke: ID user '$id_user' sudah ada.";
        }
    }

    // Tampilkan hasil
    if ($gagal > 0) {
        echo "<h4>Import Selesai!</h4>";
        echo "<p><strong>$berhasil</strong> data berhasil ditambahkan.</p>";
        echo "<p><strong>$gagal</strong> data gagal ditambahkan:</p><ul>";
        foreach ($log_error as $err) {
            echo "<li>$err</li>";
        }
        echo "</ul><br><a href='?page=pengguna' class='btn btn-primary'>Kembali</a>";
        exit;
    } else {
        echo "<script>alert('Import selesai! $berhasil data berhasil ditambahkan.'); window.location='?page=pengguna';</script>";
    }
}
?>

<!-- Tampilan Form Upload -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Import Data Pengguna</title>
<style>
body { background-color: #dfdfdf; }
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

<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-file-import mr-2"></i> Import Data Pengguna</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Pilih File Excel (.xlsx):</label>
                    <input type="file" name="fileexcel" class="form-control" accept=".xlsx" required>
                </div>
                <button type="submit" name="import" class="btn btn-success font-weight-bold">Import Sekarang</button>
                <a href="?page=pengguna" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;">Batal</a>
            </form>
        </div>
    </div>
</div>