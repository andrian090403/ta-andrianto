<?php
include 'koneksii.php';

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='index.php';</script>";
    exit;
}

// Ambil ID user dari session
$id_user = $_SESSION['id_user'];

// Ambil data dari tabel profil berdasarkan id_user
$query = mysqli_query($db, "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Profil Pengguna</title>

<style>
body {
    background-color: #dfdfdf; /* Abu-abu lembut */
}

.table td,
.table-login td {
    vertical-align: middle;
}
.table td:first-child,
.table-login td:first-child {
    width: 35%;
}
.table td:nth-child(2),
.table-login td:nth-child(2) {
    width: 5%;
    text-align: center;
}
.table td:nth-child(3),
.table-login td:nth-child(3) {
    width: 60%;
    text-align: left;
    padding-left: 15px;
}
.card {
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
}
.card-header {
    background-color: #28a745;
}
.card-body {
    padding: 20px;
}
.card img {
    object-fit: cover;
    border-radius: 5px;
    border: 1px solid #ddd;
    width: 150px;
    height: 200px;
}
label, th, td {
    color: #000000;
    font-weight: 500;
}
#searchInput, #showEntries {
    color: #000000;
    font-weight: 600;
}
.card-header-custom {
    background-color: #ffffff;
    border-bottom: 3px solid #28a745;
    padding: 15px 20px;
}

.card-header-custom h4 {
    margin: 0;
    font-weight: 700;
    color: #28a745;
}
</style>
</head>
<body>
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-user mr-2"></i>Profil Pengguna</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- KIRI -->
                <div class="col-md-6">
                    <h4 class="title font-weight-bold" style="color: #28a745;">Data Profil Pengguna</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <tr>
                                <td colspan='3' class="text-center">
                                    <img src="upload/<?= (!empty($data['foto']) && file_exists("upload/" . $data['foto'])) ? $data['foto'] : 'default.png' ?>" 
                                         alt="Foto Profil">
                                </td>
                            </tr>
                            <tr><td>NIP</td><td>:</td><td><?= $data['nip'] ?? '' ?></td></tr>
                            <tr><td>Nama Lengkap</td><td>:</td><td><?= $data['nama'] ?? '' ?></td></tr>
                            <tr><td>Tempat Lahir</td><td>:</td><td><?= $data['tempatlahir'] ?? '' ?></td></tr>
                            <tr><td>Tanggal Lahir</td><td>:</td><td><?= $data['tanggallahir'] ?? '' ?></td></tr>
                            <tr><td>Jenis Kelamin</td><td>:</td><td><?= $data['jeniskelamin'] ?? '' ?></td></tr>
                        </table>
                    </div>
                </div>

                <!-- KANAN -->
                <div class="col-md-6">
                    <h4 class="title font-weight-bold" style="color: #28a745;">Data Kontak Pengguna</h4>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <tr><td>Alamat Rumah</td><td>:</td><td><?= $data['alamatrumah'] ?? '' ?></td></tr>
                            <tr><td>Kota</td><td>:</td><td><?= $data['kota'] ?? '' ?></td></tr>
                            <tr><td>Provinsi</td><td>:</td><td><?= $data['provinsi'] ?? '' ?></td></tr>
                            <tr><td>No HP</td><td>:</td><td><?= $data['nohp'] ?? '' ?></td></tr>
                            <tr><td>Alamat Email</td><td>:</td><td><?= $data['email'] ?? '' ?></td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>