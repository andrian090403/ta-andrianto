<?php
include 'koneksii.php';

// Ambil ID siswa dari URL
$id_siswa = isset($_GET['id']) ? $_GET['id'] : '';

if ($id_siswa == '') {
    echo "<script>alert('ID siswa tidak ditemukan!'); window.location.href='?page=data_siswa';</script>";
    exit;
}

// Ambil data siswa dari database
$query = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_siswa='$id_siswa'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data siswa tidak ditemukan!'); window.location.href='?page=data_siswa';</script>";
    exit;
}

// Proses Update
if (isset($_POST['update'])) {
    $nis          = mysqli_real_escape_string($db, $_POST['nis']);
    $id_user      = mysqli_real_escape_string($db, $_POST['id_user']);
    $nm_siswa     = mysqli_real_escape_string($db, $_POST['nm_siswa']);
    $kelas        = mysqli_real_escape_string($db, $_POST['kelas']);
    $angkatan     = mysqli_real_escape_string($db, $_POST['angkatan']);
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $nm_walisiswa = mysqli_real_escape_string($db, $_POST['nm_walisiswa']);
    $status       = mysqli_real_escape_string($db, $_POST['status']);

    $update = mysqli_query($db, "UPDATE tb_siswa SET 
                                    nis='$nis', 
                                    id_user='$id_user', 
                                    nm_siswa='$nm_siswa', 
                                    kelas='$kelas', 
                                    angkatan='$angkatan', 
                                    tahun_ajaran='$tahun_ajaran', 
                                    nm_walisiswa='$nm_walisiswa', 
                                    status='$status'
                                  WHERE id_siswa='$id_siswa'");

    if ($update) {
        echo "<script>alert('Data siswa berhasil diubah!'); window.location.href='?page=data_siswa';</script>";
    } else {
        echo "<script>alert('Gagal merubah data siswa!');</script>";
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ubah Data Siswa</title>

<style>
input.form-control,
textarea.form-control,
select.form-control {
    color: #212529;
}

input::placeholder,
textarea::placeholder {
    color: #212529;
}
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-user-edit mr-2"></i> Ubah Data Siswa
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">NIS</label>
                    <input type="text" name="nis" class="form-control" value="<?= $data['nis']; ?>" readonly>
                </div>

                    <input type="hidden" name="id_user" id="id_user" value="<?= $data['id_user']; ?>">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Siswa</label>
                    <input type="text" name="nm_siswa" class="form-control" value="<?= $data['nm_siswa']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="<?= $data['kelas']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Angkatan</label>
                    <input type="text" name="angkatan" class="form-control" value="<?= $data['angkatan']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" value="<?= $data['tahun_ajaran']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Wali Siswa</label>
                    <input type="text" name="nm_walisiswa" class="form-control" value="<?= $data['nm_walisiswa']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        <option value="pindah" <?= $data['status'] == 'pindah' ? 'selected' : ''; ?>>Pindah</option>
                        <option value="lulus" <?= $data['status'] == 'lulus' ? 'selected' : ''; ?>>Lulus</option>
                    </select>
                </div>

                <div class="text-right">
                    <button type="submit" name="update" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Perubahan</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    // Pastikan ID User selalu mengikuti NIS
    document.addEventListener("DOMContentLoaded", function() {
        const nisField = document.querySelector('input[name="nis"]');
        const idUserField = document.getElementById('id_user');
        if (nisField && idUserField) {
            idUserField.value = nisField.value;
        }
    });
</script>
