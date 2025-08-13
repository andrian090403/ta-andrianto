<?php
include 'koneksii.php';

if (isset($_GET['id'])) {
    $id_user = mysqli_real_escape_string($db, $_GET['id']);
    $query = mysqli_query($db, "SELECT * FROM user WHERE id_user = '$id_user'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Data pengguna tidak ditemukan!'); window.location.href='?page=pengguna';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID pengguna tidak valid!'); window.location.href='?page=pengguna';</script>";
    exit;
}

if (isset($_POST['ubah'])) {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = mysqli_real_escape_string($db, $_POST['password']);
    $nama     = mysqli_real_escape_string($db, $_POST['nama']);
    $level    = mysqli_real_escape_string($db, $_POST['level']);

    $update = mysqli_query($db, "UPDATE user SET 
        username = '$username',
        password = '$password',
        nama     = '$nama',
        level    = '$level'
        WHERE id_user = '$id_user'
    ");

    if ($update) {
        echo "<script>alert('Data pengguna berhasil diubah!'); window.location.href='?page=pengguna';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data pengguna');</script>";
    }
}
?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Pengguna</title>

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
                <i class="fas fa-user-edit mr-2"></i> Edit Pengguna
            </h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label class="font-weight-bold text-dark">ID User</label>
                    <input type="text" name="id_user" class="form-control" value="<?= $data['id_user']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Username</label>
                    <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($data['username']) ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Password</label>
                    <input type="text" name="password" class="form-control" required value="<?= htmlspecialchars($data['password']) ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Pengguna</label>
                    <input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($data['nama']) ?>">
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Level Pengguna</label>
                    <select name="level" class="form-control" required>
                        <option value="1" <?= $data['level'] == 1 ? 'selected' : '' ?>>Bendahara</option>
                        <option value="2" <?= $data['level'] == 2 ? 'selected' : '' ?>>Wali Siswa</option>
                        <option value="3" <?= $data['level'] == 3 ? 'selected' : '' ?>>Kepala Sekolah</option>
                    </select>
                </div>

                <div class="text-right">
                    <button type="submit" name="ubah" class="btn font-weight-bold text-white" style="background-color: #28a745;"></i> Simpan Perubahan
                    </button>
                    <a href="?page=pengguna" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>