<?php
include 'koneksii.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($db, $_GET['id']);

    $cek = mysqli_query($db, "SELECT * FROM tb_tarif WHERE id_tarif = '$id'");
    if (mysqli_num_rows($cek) > 0) {
        // Hapus data
        $hapus = mysqli_query($db, "DELETE FROM tb_tarif WHERE id_tarif = '$id'");

        if ($hapus) {
            echo "<script>alert('Data tarif berhasil dihapus!'); window.location.href='admin.php?page=tarif_pembayaran';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data tarif.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Data tarif tidak ditemukan.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan.'); window.history.back();</script>";
}
?>