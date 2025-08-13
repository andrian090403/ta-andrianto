<?php
include 'koneksii.php';

if (isset($_POST['simpan'])) {
    $id_user  = mysqli_real_escape_string($db, $_POST['id_user']);
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
    $nama     = mysqli_real_escape_string($db, $_POST['nama']);
    $level    = mysqli_real_escape_string($db, $_POST['level']);

    // Cek apakah ID atau Username sudah ada
    $cek = mysqli_query($db, "SELECT * FROM user WHERE id_user = '$id_user' OR username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('ID atau Username sudah terdaftar, silakan gunakan yang lain!'); window.history.back();</script>";
    } else {
        $query = mysqli_query($db, "INSERT INTO user (id_user, username, password, nama, level, waktu_dibuat)
                                    VALUES ('$id_user', '$username', '$password', '$nama', '$level', NOW())");

        if ($query) {
            echo "<script>alert('Pengguna berhasil ditambahkan!'); window.location.href='?page=pengguna';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan pengguna!'); window.location.href='?page=pengguna';</script>";
        }
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Pengguna</title>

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
                <i class="fas fa-user-plus mr-2"></i> Tambah Pengguna
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">ID User (Samakan dengan NIS)</label>
                    <input type="number" name="id_user" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Pengguna</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Level Pengguna</label>
                    <select name="level" class="form-control" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="1">Bendahara</option>
                        <option value="2">Wali Siswa</option>
                        <option value="3">Kepala Sekolah</option>
                    </select>
                </div>

                <div class="text-right">
                    <button type="submit" name="simpan" class="btn font-weight-bold text-white" style="background-color: #28a745;"></i> Simpan Pengguna
                    </button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>