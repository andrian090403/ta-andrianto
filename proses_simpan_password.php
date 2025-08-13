<?php
session_start();
include 'koneksii.php';

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location.href='index.php';</script>";
    exit();
}

$id_user = $_SESSION['id_user'];
$username_baru = trim($_POST['username']);
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];

// Validasi konfirmasi password
if ($password !== $konfirmasi_password) {
    echo "<script>alert('Konfirmasi password tidak cocok!'); window.history.back();</script>";
    exit();
}

// Cek apakah username sudah dipakai user lain
$cek = mysqli_query($db, "SELECT * FROM user WHERE username='$username_baru' AND id_user != '$id_user'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Username sudah digunakan oleh user lain!'); window.history.back();</script>";
    exit();
}

// Simpan perubahan username dan password
$query = mysqli_query($db, "UPDATE user SET username='$username_baru', password='$password' WHERE id_user='$id_user'");

if ($query) {
    // Perbarui session username
    $_SESSION['username'] = $username_baru;

    // Ambil level user dari database
    $getLevel = mysqli_query($db, "SELECT level FROM user WHERE id_user='$id_user'");
    $dataLevel = mysqli_fetch_assoc($getLevel);
    $level = $dataLevel['level'];

    echo "<script>alert('Username dan Password berhasil diubah!');</script>";

    // Arahkan berdasarkan level
    if ($level == 1) {
        echo "<script>window.location.href='admin.php?page=profil';</script>";
    } elseif ($level == 2) {
        echo "<script>window.location.href='halaman_walisiswa.php?page=profil';</script>";
    } elseif ($level == 3) {
        echo "<script>window.location.href='halaman_kepsek.php?page=profil';</script>";
    } else {
        echo "<script>alert('Level pengguna tidak dikenali.'); window.location.href='index.php';</script>";
    }
} else {
    echo "<script>alert('Gagal mengubah password!'); window.history.back();</script>";
}
?>