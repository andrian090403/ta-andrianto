<?php
include 'koneksii.php';

if (isset($_POST['simpan'])) {
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $spp_bulanan  = mysqli_real_escape_string($db, $_POST['spp_bulanan']);
    $uang_gedung  = mysqli_real_escape_string($db, $_POST['uang_gedung']);

    // Cek apakah tahun ajaran sudah ada
    $cek = mysqli_query($db, "SELECT * FROM tb_tarif WHERE tahun_ajaran = '$tahun_ajaran'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Tahun ajaran sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    $query = mysqli_query($db, "INSERT INTO tb_tarif (tahun_ajaran, spp_bulanan, uang_gedung)
                                VALUES ('$tahun_ajaran', '$spp_bulanan', '$uang_gedung')");

    if ($query) {
        echo "<script>alert('Tarif berhasil ditambahkan!'); window.location.href='?page=tarif_pembayaran';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan tarif!'); window.history.back();</script>";
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Tarif</title>

<style>
input.form-control {
    color: #212529;
}
</style>

<!-- Tampilan Form -->
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Tarif Pembayaran
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tarif SPP Bulanan</label>
                    <input type="number" name="spp_bulanan" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tarif Uang Gedung</label>
                    <input type="number" name="uang_gedung" class="form-control" required>
                </div>

                <div class="text-right">
                    <button type="submit" name="simpan" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Data</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>