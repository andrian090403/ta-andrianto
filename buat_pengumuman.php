<?php
include 'koneksii.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul_pengumuman'];
    $tanggal = $_POST['tanggal_buat'];
    $pembuat = $_POST['nm_pembuat'];
    $isi = $_POST['isi_pengumuman'];

    $query = "INSERT INTO tb_pengumuman (judul_pengumuman, tanggal_buat, nm_pembuat, isi_pengumuman)
              VALUES ('$judul', '$tanggal', '$pembuat', '$isi')";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Pengumuman berhasil dibuat!'); window.location.href='?page=pengumuman';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan pengumuman');</script>";
    }
}
?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Buat Pengumuman</title>

<style>
    input.form-control,
    textarea.form-control {
        color: #212529;
    }

    input::placeholder,
    textarea::placeholder {
        color: #212529;
    }
</style>

<!-- Tampilan Form -->
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i> Buat Pengumuman
            </h4>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">Judul Pengumuman</label>
                    <input type="text" class="form-control" name="judul_pengumuman" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tanggal Buat</label>
                    <input type="date" class="form-control" name="tanggal_buat" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Pembuat</label>
                    <input type="text" class="form-control" name="nm_pembuat" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Isi Pengumuman</label>
                    <textarea class="form-control" name="isi_pengumuman" rows="9" required></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Pengumuman</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>