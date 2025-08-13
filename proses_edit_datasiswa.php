<?php
session_start();
include "koneksii.php";

if (isset($_POST['simpan'])) {
    $id_user = $_POST['id_user'];
    $nm_siswa = mysqli_real_escape_string($db, $_POST['nm_siswa']);
    $nis = mysqli_real_escape_string($db, $_POST['nis']);
    $kelas = mysqli_real_escape_string($db, $_POST['kelas']);
    $angkatan = mysqli_real_escape_string($db, $_POST['angkatan']);
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $nm_walisiswa = mysqli_real_escape_string($db, $_POST['nm_walisiswa']);

    $cek = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_user = '$id_user' LIMIT 1");

    if (mysqli_num_rows($cek) > 0) {
        // Ubah Data
        $query = "UPDATE tb_siswa SET 
                    nm_siswa = '$nm_siswa',
                    nis = '$nis',
                    kelas = '$kelas',
                    angkatan = '$angkatan',
                    tahun_ajaran = '$tahun_ajaran',
                    nm_walisiswa = '$nm_walisiswa'
                  WHERE id_user = '$id_user'";
    } else {
        // Data Baru
        $query = "INSERT INTO tb_siswa (id_user, nm_siswa, nis, kelas, angkatan, tahun_ajaran, nm_walisiswa)
                  VALUES ('$id_user', '$nm_siswa', '$nis', '$kelas', '$angkatan', '$tahun_ajaran', '$nm_walisiswa')";
    }

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Data berhasil disimpan!'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Akses tidak valid!'); window.location.href='data_siswa.php';</script>";
}