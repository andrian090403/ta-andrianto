<?php
include "koneksii.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $cek = mysqli_query($db, "SELECT * FROM tb_pengumuman WHERE id_pengumuman = '$id'");
    
    if (mysqli_num_rows($cek) > 0) {
        // Hapus data
        $delete = mysqli_query($db, "DELETE FROM tb_pengumuman WHERE id_pengumuman = '$id'");

        if ($delete) {
            echo "<script>alert('Pengumuman berhasil dihapus!'); window.location.href='admin.php?page=pengumuman';</script>";
        } else {
            echo "<script>alert('Gagal menghapus pengumuman!'); window.location.href='admin.php?page=pengumuman';</script>";
        }
    } else {
        echo "<script>alert('Pengumuman tidak ditemukan!'); window.location.href='admin.php?page=pengumuman';</script>";
    }
} else {
    echo "<script>alert('ID tidak valid!'); window.location.href='admin.php?page=pengumuman';</script>";
}
?>