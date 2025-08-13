<?php
include 'koneksii.php';

if (isset($_GET['id'])) {
    $id_user = $_GET['id'];

    // Hapus data dari tabel user
    $query = mysqli_query($db, "DELETE FROM user WHERE id_user = '$id_user'");

    if ($query) {
        echo "<script>alert('Pengguna berhasil dihapus!'); window.location.href='admin.php?page=pengguna';</script>";
    } else {
        echo "<script>alert('Gagal menghapus pengguna!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('ID pengguna tidak ditemukan!'); window.history.back();</script>";
}
?>