<?php
include "koneksii.php";
session_start();

// Pastikan id_user ada dalam session
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : null;

// Ambil data POST dan amankan dari SQL Injection
$nis = isset($_POST['nis']) ? mysqli_real_escape_string($db, $_POST['nis']) : '';
$nm_walisiswa = isset($_POST['nm_walisiswa']) ? mysqli_real_escape_string($db, $_POST['nm_walisiswa']) : '';
$nm_siswa = isset($_POST['nm_siswa']) ? mysqli_real_escape_string($db, $_POST['nm_siswa']) : '';
$kelas = isset($_POST['kelas']) ? mysqli_real_escape_string($db, $_POST['kelas']) : '';
$angkatan = isset($_POST['angkatan']) ? mysqli_real_escape_string($db, $_POST['angkatan']) : '';
$tahun_ajaran = isset($_POST['tahun_ajaran']) ? mysqli_real_escape_string($db, $_POST['tahun_ajaran']) : '';
$jenis = $_POST['jenis_bayarpug'] ?? '';
$tanggal = isset($_POST['tanggal_bayarpug']) ? mysqli_real_escape_string($db, $_POST['tanggal_bayarpug']) : '';
$jumlah_bayarpug = $_POST['jumlah_bayarpug'] ?? 0;
$metode = isset($_POST['metode_bayarpug']) ? mysqli_real_escape_string($db, $_POST['metode_bayarpug']) : '';
$catatan = isset($_POST['catatan']) ? mysqli_real_escape_string($db, $_POST['catatan']) : '';
$status = 'pending';

// Validasi minimal
if (empty($jenis)) {
    echo "<script>alert('Jenis pembayaran belum dipilih!'); history.back();</script>";
    exit;
}

// Validasi form wajib - PERBAIKAN: cek dengan empty() dan untuk jumlah cek <= 0
if (empty($nm_walisiswa) || empty($tahun_ajaran) || empty($tanggal) || empty($metode)) {
    echo "<script>alert('Semua data wajib diisi!'); history.back();</script>";
    exit;
}

// Validasi jumlah bayar khusus
if (empty($jumlah_bayarpug) || $jumlah_bayarpug <= 0) {
    echo "<script>alert('Jumlah pembayaran tidak valid!'); history.back();</script>";
    exit;
}

$folder_upload = "upload/buktiug/";
// Membuat folder jika belum ada
if (!is_dir($folder_upload)) {
    mkdir($folder_upload, 0777, true);
}

$nama_unik = '';
// Validasi file upload
if (!isset($_FILES['bukti_bayarpug']) || $_FILES['bukti_bayarpug']['name'] == '') {
    echo "<script>alert('File bukti pembayaran wajib diupload!'); history.back();</script>";
    exit;
}

$allowed_ext = ['jpg', 'jpeg', 'png'];
$nama_file_asli = $_FILES['bukti_bayarpug']['name'];
$tmp_file = $_FILES['bukti_bayarpug']['tmp_name'];
$ekstensi = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

if (in_array($ekstensi, $allowed_ext)) {
    $nama_unik = 'bukti_uanggedung_' . date('YmdHis') . '.' . $ekstensi;
    $path_simpan = $folder_upload . $nama_unik;
    
    if (!move_uploaded_file($tmp_file, $path_simpan)) {
        echo "<script>alert('Gagal menyimpan file gambar!'); history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('Hanya file gambar JPG, JPEG, dan PNG yang diperbolehkan!'); history.back();</script>";
    exit;
}

// Query insert dengan tambahan kolom kelas dan angkatan
$query = "INSERT INTO tb_buktiug 
    (id_user, nis, nm_walisiswa, nm_siswa, kelas, angkatan, tahun_ajaran, tanggal_bayarpug, jumlah_bayarpug, metode_bayarpug, jenis_bayarpug, bukti_bayarpug, catatan, statuspug) 
    VALUES 
    ('$id_user', '$nis', '$nm_walisiswa', '$nm_siswa', '$kelas', '$angkatan', '$tahun_ajaran', '$tanggal', '$jumlah_bayarpug', '$metode', '$jenis', '$nama_unik', '$catatan', '$status')";

if (mysqli_query($db, $query)) {
    echo "<script>alert('Bukti pembayaran berhasil dikirim! Menunggu verifikasi bendahara.'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';</script>";
} else {
    echo "<script>alert('Gagal menyimpan data! Error: " . mysqli_error($db) . "'); history.back();</script>";
}
?>