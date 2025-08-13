<?php
session_start();
include "koneksii.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id_user = $_POST['id_user'];
    $nis = $_POST['nis'];
    $nm_walisiswa = $_POST['nm_walisiswa'];
    $nm_siswa = $_POST['nm_siswa'];
    $kelas = $_POST['kelas'];
    $angkatan = $_POST['angkatan'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $bulan_bayarspp = $_POST['bulan_bayarspp'];
    $tanggal_bayarspp = $_POST['tanggal_bayarspp'];
    $jumlah_bayarspp = $_POST['jumlah_bayarspp'];
    $metode_bayarspp = $_POST['metode_bayarspp'];

    // Upload file bukti
    $bukti_bayarspp = $_FILES['bukti_bayarspp']['name'];
    $tmp_file = $_FILES['bukti_bayarspp']['tmp_name'];
    $upload_dir = 'upload/buktispp/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $nama_file_baru = time() . '_' . basename($bukti_bayarspp);
    $path_file = $upload_dir . $nama_file_baru;

    if (move_uploaded_file($tmp_file, $path_file)) {
        $statusspp = 'pending'; // Karena ini dari Wali, harus diverifikasi dulu

        $query = "INSERT INTO tb_buktispp (
            id_user, nis, nm_walisiswa, nm_siswa, kelas, angkatan,
            tahun_ajaran, bulan_bayarspp, tanggal_bayarspp, jumlah_bayarspp,
            metode_bayarspp, bukti_bayarspp, statusspp
        ) VALUES (
            '$id_user', '$nis', '$nm_walisiswa', '$nm_siswa', '$kelas', '$angkatan',
            '$tahun_ajaran', '$bulan_bayarspp', '$tanggal_bayarspp', '$jumlah_bayarspp',
            '$metode_bayarspp', '$nama_file_baru', '$statusspp'
        )";

        $result = mysqli_query($db, $query);

        if ($result) {
            echo "<script>alert('Bukti pembayaran berhasil dikirim! Menunggu verifikasi bendahara.'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data ke database.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Upload bukti gagal! Pastikan file tidak rusak.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Akses tidak sah!'); window.location='index.php';</script>";
}
?>