<?php
session_start();
include 'koneksii.php';

// Ambil data dari form dan amankan
$username = mysqli_real_escape_string($db, $_POST['username']);
$password = mysqli_real_escape_string($db, $_POST['password']);

// Query untuk memeriksa login
$query = "SELECT * FROM user WHERE username='$username' AND password='$password' LIMIT 1";
$login = mysqli_query($db, $query);
$data = mysqli_fetch_assoc($login);

// Periksa apakah ada data yang cocok
if ($data) {
    // Simpan data login ke session
    $_SESSION['id_user']  = $data['id_user'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    $id_user = $data['id_user'];

    // Redirect berdasarkan level
    if ($data['level'] == 1) {
        header("Location: admin.php?page=dashboard_admin");
        exit;
    } elseif ($data['level'] == 3) {
        header("Location: halaman_kepsek.php?page=dashboard_kepsek");
        exit;
    } elseif ($data['level'] == 2) {
        // Cek apakah data profil dan data siswa sudah diisi oleh wali siswa
        $cek_profil = mysqli_query($db, "SELECT * FROM profil WHERE id_user='$id_user'");
        $cek_siswa = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_user='$id_user'");

        $profil_lengkap = mysqli_num_rows($cek_profil) > 0;
        $siswa_lengkap = mysqli_num_rows($cek_siswa) > 0;

        if (!$profil_lengkap || !$siswa_lengkap) {
            // Jika belum lengkap, arahkan ke dashboard dengan parameter untuk tampilkan modal
            header("Location: halaman_walisiswa.php?page=dashboard&lengkapi=1");
        } else {
            // Jika sudah lengkap, masuk seperti biasa
            header("Location: halaman_walisiswa.php?page=dashboard");
        }
        exit;
    } else {
        // Jika level tidak diketahui
        echo "<script>alert('Level pengguna tidak dikenali!'); window.location.href='index.php';</script>";
        exit;
    }
} else {
    // Jika login gagal
    header("Location: index.php?pesan=gagal");
    exit;
}
?>