<?php
include "koneksii.php";
session_start();

// Ambil data dari form
$id_buktiug     = isset($_POST['id_buktiug']) ? $_POST['id_buktiug'] : '';
$id_user        = isset($_POST['id_user']) ? $_POST['id_user'] : '';
$nis            = isset($_POST['nis']) ? $_POST['nis'] : '';
$nm_walisiswa   = isset($_POST['nm_walisiswa']) ? $_POST['nm_walisiswa'] : '';
$nm_siswa       = isset($_POST['nm_siswa']) ? $_POST['nm_siswa'] : '';
$kelas          = isset($_POST['kelas']) ? $_POST['kelas'] : '';
$angkatan       = isset($_POST['angkatan']) ? $_POST['angkatan'] : '';
$tahun_ajaran   = isset($_POST['tahun_ajaran']) ? $_POST['tahun_ajaran'] : '';
$tanggal        = isset($_POST['tanggal_bayarpug']) ? $_POST['tanggal_bayarpug'] : '';
$jenis_bayar    = isset($_POST['jenis_bayarpug']) ? $_POST['jenis_bayarpug'] : '';
$metode         = isset($_POST['metode_bayarpug']) ? $_POST['metode_bayarpug'] : '';
$catatan         = isset($_POST['catatan']) ? $_POST['catatan'] : '';

// Ambil jumlah bayar berdasarkan jenis
if ($jenis_bayar == 'Lunas') {
    $jumlah = isset($_POST['jumlah_bayarpug']) ? $_POST['jumlah_bayarpug'] : '';
} else {
    $jumlah = isset($_POST['jumlah_cicilan']) ? $_POST['jumlah_cicilan'] : '';
}
$jumlah = preg_replace('/[^\d]/', '', $jumlah);

// Validasi input wajib
if (
    $id_buktiug == '' || $nis == '' || $nm_walisiswa == '' || $nm_siswa == '' || 
    $kelas == '' || $angkatan == '' || $tahun_ajaran == '' || $tanggal == '' || 
    $jenis_bayar == '' || $jumlah == '' || $metode == ''
) {
    echo "<script>alert('Semua data wajib diisi! 
          ID: $id_buktiug, 
          NIS: $nis, 
          Wali: $nm_walisiswa, 
          Siswa: $nm_siswa, 
          Kelas: $kelas, 
          Angkatan: $angkatan, 
          TA: $tahun_ajaran, 
          Tanggal: $tanggal, 
          Jenis: $jenis_bayar, 
          Jumlah: $jumlah, 
          Metode: $metode'); history.back();</script>";
    exit;
}

// Folder penyimpanan bukti
$folder_upload = "upload/buktiug/";
$nama_baru = '';

// Cek apakah ada file baru diupload
if (isset($_FILES['bukti_bayarpug']) && $_FILES['bukti_bayarpug']['name'] != '') {
    $allowed_ext = ['jpg', 'jpeg', 'png'];
    $nama_file = $_FILES['bukti_bayarpug']['name'];
    $tmp_file = $_FILES['bukti_bayarpug']['tmp_name'];
    $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    
    if (in_array($ekstensi, $allowed_ext)) {
        $nama_baru = 'bukti_uanggedung_' . date('YmdHis') . '.' . $ekstensi;
        $path_simpan = $folder_upload . $nama_baru;
        
        if (!move_uploaded_file($tmp_file, $path_simpan)) {
            echo "<script>alert('Gagal mengupload file gambar!'); history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Hanya file JPG, JPEG, dan PNG yang diperbolehkan!'); history.back();</script>";
        exit;
    }
    
    // Update dengan gambar baru
    $query = "UPDATE tb_buktiug SET 
        id_user='$id_user',
        nis='$nis', 
        nm_walisiswa='$nm_walisiswa', 
        nm_siswa='$nm_siswa', 
        kelas='$kelas',
        angkatan='$angkatan',
        tahun_ajaran='$tahun_ajaran',
        tanggal_bayarpug='$tanggal', 
        jenis_bayarpug='$jenis_bayar',
        jumlah_bayarpug='$jumlah', 
        metode_bayarpug='$metode',
        bukti_bayarpug='$nama_baru',
        catatan='$catatan',
        statuspug='pending' 
        WHERE id_buktiug='$id_buktiug'";
} else {
    // Update tanpa ubah gambar
    $query = "UPDATE tb_buktiug SET 
        id_user='$id_user',
        nis='$nis', 
        nm_walisiswa='$nm_walisiswa', 
        nm_siswa='$nm_siswa', 
        kelas='$kelas',
        angkatan='$angkatan',
        tahun_ajaran='$tahun_ajaran',
        tanggal_bayarpug='$tanggal', 
        jenis_bayarpug='$jenis_bayar',
        jumlah_bayarpug='$jumlah', 
        metode_bayarpug='$metode',
        catatan='$catatan',
        statuspug='pending'
        WHERE id_buktiug='$id_buktiug'";
}

// Eksekusi query
if (mysqli_query($db, $query)) {
    echo "<script>alert('Bukti uang gedung berhasil diperbarui!'); window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#uang-gedung';</script>";
} else {
    echo "<script>alert('Gagal memperbarui data! Error: " . mysqli_error($db) . "'); history.back();</script>";
}
?>