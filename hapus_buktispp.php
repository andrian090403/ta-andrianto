<?php
include "koneksii.php";
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil nama file bukti untuk dihapus dari folder
    $get = mysqli_query($db, "SELECT bukti_bayarspp FROM tb_buktispp WHERE id_buktispp = '$id'");
    $data = mysqli_fetch_assoc($get);
    $file = $data['bukti_bayarspp'];

    // Hapus file bukti jika ada
    if (file_exists("upload/buktispp/$file")) {
        unlink("upload/buktispp/$file");
    }

    // Hapus data dari tabel
    $delete = mysqli_query($db, "DELETE FROM tb_buktispp WHERE id_buktispp = '$id'");
    if ($delete) {
        echo "<script>alert('Data SPP berhasil dihapus!'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data!'); window.history.back();</script>";
    }
}
?>