<?php
include "koneksii.php";

// Verifikasi menerima bukti
if (isset($_GET['id']) && $_GET['status'] == 'valid') {
    $id = $_GET['id'];
    $tanggal_verifikasi = date("Y-m-d H:i:s");

    // Ambil data bukti berdasarkan ID
    $getBukti = mysqli_query($db, "SELECT nis, jumlah_bayarpug, angkatan FROM tb_buktiug WHERE id_buktiug = '$id'");
    $bukti = mysqli_fetch_assoc($getBukti);
    $nis = $bukti['nis'];
    $jumlahBaru = $bukti['jumlah_bayarpug'];
    $angkatan = $bukti['angkatan'];

    // Hitung tahun ajaran awal
    $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);

    // Ambil tarif uang gedung
    $getTarif = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
    $tarifData = mysqli_fetch_assoc($getTarif);
    $tarifUG = $tarifData['uang_gedung'] ?? 0;

    // Hitung total pembayaran sebelumnya yang sudah valid atau cicilan
    $getTotal = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar 
                                   FROM tb_buktiug 
                                   WHERE nis = '$nis' AND statuspug IN ('Cicilan', 'valid')");
    $totalRow = mysqli_fetch_assoc($getTotal);
    $totalSebelumnya = $totalRow['total_bayar'] ?? 0;

    // Hitung total semua pembayaran termasuk yang sekarang
    $totalAkhir = $totalSebelumnya + $jumlahBaru;

    // Tentukan status baru
    $statusVerifikasi = ($totalAkhir >= $tarifUG) ? 'valid' : 'Cicilan';

    // Update status dan tanggal verifikasi
    $query = "UPDATE tb_buktiug 
              SET statuspug = '$statusVerifikasi', 
                  tanggal_verifikasi = '$tanggal_verifikasi'
              WHERE id_buktiug = '$id'";

    if (mysqli_query($db, $query)) {
        $statusLabel = ($statusVerifikasi == 'valid') ? 'Lunas' : 'Cicilan';
        echo "<script>alert('Bukti uang gedung diterima sebagai $statusLabel!'); window.location.href='admin.php?page=tb_buktiug';</script>";
    } else {
        echo "<script>alert('Gagal memverifikasi!');window.history.back();</script>";
    }
}
// Verifikasi menolak bukti
if (isset($_POST['tolak'])) {
    $id = $_POST['id_buktiug'];
    $alasan = mysqli_real_escape_string($db, $_POST['alasan']);

    $query = "UPDATE tb_buktiug 
              SET statuspug = 'ditolak', 
                  catatan = '$alasan',
                  tanggal_verifikasi = NULL
              WHERE id_buktiug = '$id'";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Penolakan uang gedung berhasil dikirim!'); window.location.href='admin.php?page=tb_buktiug';</script>";
    } else {
        echo "<script>alert('Gagal mengirim penolakan!');window.history.back();</script>";
    }
}
?>