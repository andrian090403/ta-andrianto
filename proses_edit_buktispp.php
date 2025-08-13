<?php
include "koneksii.php";
session_start();

// Ambil data dari form
$id_buktispp     = $_POST['id_buktispp'] ?? '';
$nis             = $_POST['nis'] ?? '';
$nm_walisiswa    = $_POST['nm_walisiswa'] ?? '';
$nm_siswa        = $_POST['nm_siswa'] ?? '';
$kelas           = $_POST['kelas'] ?? '';
$angkatan        = $_POST['angkatan'] ?? '';
$tahun_ajaran    = $_POST['tahun_ajaran'] ?? '';
$tanggal         = $_POST['tanggal_bayarspp'] ?? '';
$jumlah          = $_POST['jumlah_bayarspp'] ?? '';
$metode          = $_POST['metode_bayarspp'] ?? '';

// Validasi input wajib
if (
    empty($id_buktispp) || empty($nis) || empty($nm_walisiswa) || empty($nm_siswa) || 
    empty($kelas) || empty($angkatan) || empty($tahun_ajaran) || 
    empty($tanggal) || empty($jumlah) || empty($metode)
) {
    echo "<script>alert('Semua data wajib diisi!'); history.back();</script>";
    exit;
}

// Lokasi folder penyimpanan
$folder_upload = "upload/buktispp/";
$nama_baru = '';

// Cek jika ada file baru diupload
if (!empty($_FILES['bukti_bayarspp']['name'])) {
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $nama_file = $_FILES['bukti_bayarspp']['name'];
    $tmp_file = $_FILES['bukti_bayarspp']['tmp_name'];
    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

    if (!in_array($ekstensi, $allowed_ext)) {
        echo "<script>alert('Hanya file JPG, JPEG, dan PNG yang diperbolehkan!'); history.back();</script>";
        exit;
    }

    $nama_baru = 'bukti_spp_' . date('YmdHis') . '.' . $ekstensi;
    $path_simpan = $folder_upload . $nama_baru;

    if (!move_uploaded_file($tmp_file, $path_simpan)) {
        echo "<script>alert('Gagal mengunggah file!'); history.back();</script>";
        exit;
    }

    // Update dengan gambar
    $query = "UPDATE tb_buktispp SET 
        nis='$nis',
        nm_walisiswa='$nm_walisiswa',
        nm_siswa='$nm_siswa',
        kelas='$kelas',
        angkatan='$angkatan',
        tahun_ajaran='$tahun_ajaran',
        tanggal_bayarspp='$tanggal',
        jumlah_bayarspp='$jumlah',
        metode_bayarspp='$metode',
        bukti_bayarspp='$nama_baru',
        statusspp='pending'
        WHERE id_buktispp='$id_buktispp'";
} else {
    // Update tanpa gambar
    $query = "UPDATE tb_buktispp SET 
        nis='$nis',
        nm_walisiswa='$nm_walisiswa',
        nm_siswa='$nm_siswa',
        kelas='$kelas',
        angkatan='$angkatan',
        tahun_ajaran='$tahun_ajaran',
        tanggal_bayarspp='$tanggal',
        jumlah_bayarspp='$jumlah',
        metode_bayarspp='$metode',
        statusspp='pending'
        WHERE id_buktispp='$id_buktispp'";
}

// Eksekusi query
if (mysqli_query($db, $query)) {
    echo "<script>alert('Bukti SPP Bulanan berhasil diperbarui!'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data.'); history.back();</script>";
}
?>