<?php
include 'koneksii.php';

// Ambil data tarif berdasarkan ID
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Tarif tidak ditemukan.'); window.history.back();</script>";
    exit;
}

$id_tarif = mysqli_real_escape_string($db, $_GET['id']);
$data = mysqli_query($db, "SELECT * FROM tb_tarif WHERE id_tarif = '$id_tarif'");
$tarif = mysqli_fetch_assoc($data);

if (!$tarif) {
    echo "<script>alert('Data tarif tidak ditemukan.'); window.history.back();</script>";
    exit;
}

// Proses update
if (isset($_POST['update'])) {
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $spp_bulanan  = mysqli_real_escape_string($db, $_POST['spp_bulanan']);
    $uang_gedung  = mysqli_real_escape_string($db, $_POST['uang_gedung']);

    $query = mysqli_query($db, "UPDATE tb_tarif SET 
        tahun_ajaran = '$tahun_ajaran',
        spp_bulanan = '$spp_bulanan',
        uang_gedung = '$uang_gedung'
        WHERE id_tarif = '$id_tarif'");

    if ($query) {
        echo "<script>alert('Data tarif berhasil diubah!'); window.location.href='?page=tarif_pembayaran';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data tarif.'); window.history.back();</script>";
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ubah Tarif</title>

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
                <i class="fas fa-edit mr-2"></i> Ubah Tarif Pembayaran
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" required value="<?= htmlspecialchars($tarif['tahun_ajaran']) ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">SPP Bulanan</label>
                    <input type="number" name="spp_bulanan" class="form-control" required value="<?= htmlspecialchars($tarif['spp_bulanan']) ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Uang Gedung</label>
                    <input type="number" name="uang_gedung" class="form-control" required value="<?= htmlspecialchars($tarif['uang_gedung']) ?>">
                </div>

                <div class="text-right">
                    <button type="submit" name="update" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Perubahan</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
