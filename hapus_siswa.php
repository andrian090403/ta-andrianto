<?php
include 'koneksii.php';

if (isset($_GET['id'])) {
    $id_siswa = mysqli_real_escape_string($db, $_GET['id']);

    $cek = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_siswa='$id_siswa'");
    if (mysqli_num_rows($cek) > 0) {

        $hapus = mysqli_query($db, "DELETE FROM tb_siswa WHERE id_siswa='$id_siswa'");

        if ($hapus) {
            echo "<script>alert('Data siswa berhasil dihapus!'); window.location.href='admin.php?page=data_siswa';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data siswa!'); window.location.href='admin.php?page=data_siswa';</script>";
        }

    } else {
        echo "<script>alert('Data siswa tidak ditemukan!'); window.location.href='admin.php?page=data_siswa';</script>";
    }

} else {
    echo "<script>alert('ID siswa tidak valid!'); window.location.href='admin.php?page=data_siswa';</script>";
}
?>