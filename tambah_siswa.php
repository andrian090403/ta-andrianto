<?php
include 'koneksii.php';

if (isset($_POST['simpan'])) {
    $nis          = mysqli_real_escape_string($db, $_POST['nis']);
    $id_user      = mysqli_real_escape_string($db, $_POST['id_user']);
    $nm_siswa     = mysqli_real_escape_string($db, $_POST['nm_siswa']);
    $kelas        = mysqli_real_escape_string($db, $_POST['kelas']);
    $angkatan     = mysqli_real_escape_string($db, $_POST['angkatan']);
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $nm_walisiswa = mysqli_real_escape_string($db, $_POST['nm_walisiswa']);
    $status       = mysqli_real_escape_string($db, $_POST['status']);

    // Validasi: Cek apakah NIS dan ID User sama
    if ($nis !== $id_user) {
        echo "<script>alert('NIS dan ID User harus sama!'); window.history.back();</script>";
        exit;
    }

    // Cek apakah NIS sudah ada
    $cek_nis = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cek_nis) > 0) {
        echo "<script>alert('NIS sudah terdaftar! Data siswa tidak bisa disimpan.'); window.history.back();</script>";
        exit;
    }

    // Simpan data
    $query = mysqli_query($db, "INSERT INTO tb_siswa (nis, id_user, nm_siswa, kelas, angkatan, tahun_ajaran, nm_walisiswa, status)
                                VALUES ('$nis', '$id_user', '$nm_siswa', '$kelas', '$angkatan', '$tahun_ajaran', '$nm_walisiswa', '$status')");

    if ($query) {
        echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location.href='?page=data_siswa';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data siswa!'); window.history.back();</script>";
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Data Siswa</title>

<style>
input.form-control,
textarea.form-control {
    color: #212529;
}
</style>

<!-- Tampilan Form -->
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-user-plus mr-2"></i> Tambah Data Siswa
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">NIS</label>
                    <input type="text" name="nis" id="nis" class="form-control" required>
                </div>

                <input type="hidden" name="id_user" id="id_user">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Siswa</label>
                    <input type="text" name="nm_siswa" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Kelas</label>
                    <input type="text" name="kelas" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Angkatan</label>
                    <input type="text" name="angkatan" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Wali Siswa</label>
                    <input type="text" name="nm_walisiswa" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                        <option value="pindah">Pindah</option>
                        <option value="lulus">Lulus</option>
                    </select>
                </div>

                <div class="text-right">
                    <button type="submit" name="simpan" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Data</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script: isi id_user otomatis mengikuti NIS -->
<script>
    document.getElementById('nis').addEventListener('input', function () {
        document.getElementById('id_user').value = this.value;
    });
</script>