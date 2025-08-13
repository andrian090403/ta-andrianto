<?php
session_start();
include 'koneksii.php';

// Cek apakah user sudah login
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];

// Ambil data profil user
$query = mysqli_query($db, "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1");
$profil = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 10px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 50px;
        }
        .col {
            flex: 1;
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 16px;
        }
        .photo-preview {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ccc;
            margin-top: 10px;
            border-radius: 5px;
        }
        .btn-group {
            margin-top: 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .submit-btn, .cancel-btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        .submit-btn {
            background: #2e7d32;
            color: white;
        }
        .submit-btn:hover {
            background: #256428;
        }
        .cancel-btn {
            background: #9e9e9e;
            color: white;
        }
        .cancel-btn:hover {
            background: #7e7e7e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-cog"></i> Pengaturan Profil</h2>
        <form action="proses_simpan_profil.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_user" value="<?= $id_user ?>">
            <div class="row">
                <!-- Kolom Kiri -->
                <div class="col">
                    <label>Foto</label>
                    <input type="file" name="foto">
                    <?php
                    $foto = !empty($profil['foto']) && file_exists('upload/' . $profil['foto']) ? $profil['foto'] : 'default.png';
                    ?>
                    <img src="upload/<?= $foto ?>" class="photo-preview" alt="Foto Profil">

                    <label>NIP</label>
                    <input type="text" name="nip" value="<?= $profil['nip'] ?? '' ?>">

                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $profil['nama'] ?? '' ?>" required>

                    <label>Tempat Lahir</label>
                    <input type="text" name="tempatlahir" value="<?= $profil['tempatlahir'] ?? '' ?>" required>

                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggallahir" value="<?= $profil['tanggallahir'] ?? '' ?>" required>

                    <label>Jenis Kelamin</label>
                    <select name="jeniskelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-Laki" <?= ($profil['jeniskelamin'] ?? '') == 'Laki-Laki' ? 'selected' : '' ?>>Laki-Laki</option>
                        <option value="Perempuan" <?= ($profil['jeniskelamin'] ?? '') == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>

                <!-- Kolom Kanan -->
                <div class="col">
                    <label>Alamat Rumah</label>
                    <textarea name="alamatrumah" required><?= $profil['alamatrumah'] ?? '' ?></textarea>

                    <label>Kota</label>
                    <input type="text" name="kota" value="<?= $profil['kota'] ?? '' ?>" required>

                    <label>Provinsi</label>
                    <input type="text" name="provinsi" value="<?= $profil['provinsi'] ?? '' ?>" required>

                    <label>No HP</label>
                    <input type="text" name="nohp" value="<?= $profil['nohp'] ?? '' ?>" required>

                    <label>Alamat Email</label>
                    <input type="email" name="email" value="<?= $profil['email'] ?? '' ?>" required>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="submit-btn">Simpan</button>
                <button type="button" class="cancel-btn" onclick="history.back();">Batal</button>
            </div>
        </form>
    </div>
</body>
</html>
