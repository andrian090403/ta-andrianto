<?php
session_start();
include 'koneksii.php';

// Cek apakah user sudah login
if (!isset($_SESSION['username']) || !isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='index.php';</script>";
    exit();
}

// Ambil data user yang sedang login
$id_user = $_SESSION['id_user'];
$query = mysqli_query($db, "SELECT * FROM user WHERE id_user='$id_user' LIMIT 1");
$user = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$user) {
    echo "<script>alert('User tidak ditemukan.'); history.back();</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Username & Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2e7d32;
            margin-bottom: 20px;
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 10px;
            font-size: 1.8em;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            font-size: 1.1em;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1.1em;
            box-sizing: border-box;
        }
        .btn-group {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }
        .btn {
            background: #2e7d32;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1em;
        }
        .btn:hover {
            background: #256428;
        }
        .btn-cancel {
            background: #9e9e9e;
        }
        .btn-cancel:hover {
            background: #7e7e7e;
        }
        .password-container {
            position: relative;
        }
        .password-container input {
            padding-right: 43px;
        }
        .eye-icon {
            position: absolute;
            right: 12px;
            top: 55%;
            transform: translateY(-50%);
            font-size: 1.2em;
            cursor: pointer5
            color: #666;
            padding: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-key"></i> Ubah Username & Password</h2>
        <form method="POST" action="proses_simpan_password.php">
            <label>Username Baru</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>

            <label>Password Baru</label>
            <div class="password-container">
                <input type="password" id="password" name="password" required>
                <i class="fa fa-eye eye-icon" id="togglePassword" onclick="togglePassword()"></i>
            </div>

            <label>Konfirmasi Password</label>
            <div class="password-container">
                <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
                <i class="fa fa-eye eye-icon" id="toggleKonfirmasiPassword" onclick="toggleKonfirmasiPassword()"></i>
            </div>

            <div class="btn-group">
                <button class="btn" type="submit">Simpan</button>
                <button class="btn btn-cancel" type="button" onclick="history.back();">Batal</button>
            </div>
        </form>
    </div>

    <script>
        function togglePassword() {
            const field = document.getElementById("password");
            const icon = document.getElementById("togglePassword");
            field.type = field.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        }

        function toggleKonfirmasiPassword() {
            const field = document.getElementById("konfirmasi_password");
            const icon = document.getElementById("toggleKonfirmasiPassword");
            field.type = field.type === "password" ? "text" : "password";
            icon.classList.toggle("fa-eye");
            icon.classList.toggle("fa-eye-slash");
        }
    </script>
</body>
</html>