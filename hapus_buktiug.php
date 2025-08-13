<?php
include "koneksii.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file bukti untuk dihapus dari folder
    $get = mysqli_query($db, "SELECT bukti_bayarpug FROM tb_buktiug WHERE id_buktiug = '$id'");
    $data = mysqli_fetch_assoc($get);
    $file = $data['bukti_bayarpug'];

    // Hapus file bukti jika ada
    if (file_exists("upload/buktiug/$file")) {
        unlink("upload/buktiug/$file");
    }

    // Hapus data dari tabel
    $delete = mysqli_query($db, "DELETE FROM tb_buktiug WHERE id_buktiug = '$id'");
    if ($delete) {
        echo "<script>alert('Data uang gedung berhasil dihapus!'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.history.back();</script>";
    }
}
?>