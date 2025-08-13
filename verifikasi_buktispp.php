<?php
include "koneksii.php";

// Verifikasi menerima bukti
if (isset($_GET['id']) && $_GET['status'] == 'valid') {
    $id = $_GET['id'];
    $tanggal_verifikasi = date("Y-m-d H:i:s");

    $query = "UPDATE tb_buktispp 
              SET statusspp = 'valid', 
                  catatan = NULL,
                  tanggal_verifikasi = '$tanggal_verifikasi'
              WHERE id_buktispp = '$id'";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Bukti SPP diterima!'); window.location.href='admin.php?page=tb_buktispp';</script>";
    } else {
        echo "<script>alert('Gagal memvalidasi SPP!');window.history.back();</script>";
    }
}

// Verifikasi menolak bukti
if (isset($_POST['tolak'])) {
    $id = $_POST['id_buktispp'];
    $alasan = mysqli_real_escape_string($db, $_POST['alasan']);

    $query = "UPDATE tb_buktispp 
              SET statusspp = 'ditolak', 
                  catatan = '$alasan',
                  tanggal_verifikasi = NULL
              WHERE id_buktispp = '$id'";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Penolakan SPP berhasil dikirim!'); window.location.href='admin.php?page=tb_buktispp';</script>";
    } else {
        echo "<script>alert('Gagal mengirim penolakan SPP!');window.history.back();</script>";
    }
}
?>
