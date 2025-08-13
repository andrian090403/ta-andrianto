<?php
session_start();
include "koneksii.php";
include "fungsi_terbilang.php";

// Ambil id_user dari session login
$id_user = $_SESSION['id_user'] ?? 0;

// Ambil data siswa dari tb_siswa berdasarkan id_user
$sql_siswa = "SELECT * FROM tb_siswa WHERE id_user = '$id_user' LIMIT 1";
$query_siswa = mysqli_query($db, $sql_siswa);
$siswa = mysqli_fetch_assoc($query_siswa);

// Data identitas
$nis = $siswa['nis'] ?? '-';
$nm_siswa = $siswa['nm_siswa'] ?? '-';
$angkatan = $siswa['angkatan'] ?? '-';
$nm_wali = $siswa['nm_walisiswa'] ?? '-';
$kelas = $siswa['kelas'] ?? '-';
$status_siswa = $siswa['status'] ?? 'Aktif';

// Ambil tarif Uang Gedung dari tahun ajaran saat siswa masuk (angkatan)
$tahunMasuk = $angkatan . '/' . ($angkatan + 1);
$tarifUGawal = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM tb_tarif WHERE tahun_ajaran = '$tahunMasuk'"));
$uangGedung = $tarifUGawal['uang_gedung'] ?? 0;

// Ambil data pembayaran Uang Gedung
$sql_ug = "SELECT * FROM tb_buktiug 
           WHERE nm_siswa = '$nm_siswa' 
           AND (statuspug = 'valid' OR statuspug = 'Cicilan') 
           ORDER BY tanggal_bayarpug ASC";
$query_ug = mysqli_query($db, $sql_ug);

// Buat array riwayat pembayaran UG
$riwayatUG = [];
while ($row = mysqli_fetch_assoc($query_ug)) {
    $riwayatUG[] = $row;
}

// Hitung total pembayaran dan sisa
$totalUG = 0;
foreach ($riwayatUG as $ug) {
    $totalUG += $ug['jumlah_bayarpug'];
}
$sisaUG = $uangGedung - $totalUG;

// Format tanggal
$current_date = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");

function bulanIndo($bln) {
    $bulan = [
        "01" => "Januari", "02" => "Februari", "03" => "Maret",
        "04" => "April", "05" => "Mei", "06" => "Juni",
        "07" => "Juli", "08" => "Agustus", "09" => "September",
        "10" => "Oktober", "11" => "November", "12" => "Desember"
    ];
    return $bulan[$bln] ?? $bln;
}

function formatRupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Lengkap Pembayaran Uang Gedung - <?= $nm_siswa ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background: #fff; 
            margin: 0; 
            padding: 20px; 
            color: #000; 
        }
        .container { 
            max-width: 900px; 
            margin: 0 auto; 
        }
        .receipt { 
            border: 2px solid #000; 
            padding: 25px; 
            background: #fff; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
        }
        .kop { 
            text-align: center; 
            margin-bottom: 25px; 
            position: relative; 
        }
        .kop img { 
            width: 130px; 
            height: 80px; 
            position: absolute; 
            top: 0; 
            left: 0; 
        }
        .kop h1 { 
            margin: 0 0 5px 0; 
            font-size: 20px; 
            font-weight: bold; 
        }
        .kop h2 { 
            margin: 0 0 5px 0; 
            font-size: 18px; 
        }
        .kop h3 { 
            margin: 0; 
            font-size: 14px; 
            font-weight: normal;
        }
        .line { 
            border-top: 3px double #000; 
            margin: 20px 0; 
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 20px;
        }
        .info-box {
            width: 48%;
            border: 1px solid #000;
            padding: 15px;
        }
        .info-box h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            text-transform: uppercase;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
        }
        .info-item {
            display: flex;
            margin-bottom: 5px;
        }
        .info-item strong {
            width: 120px;
            flex-shrink: 0;
        }
        .info-item span {
            flex: 1;
        }
        .tarif-section {
            margin: 20px 0;
            text-align: center;
            border: 2px solid #000;
            padding: 15px;
            background-color: #f8f9fa;
        }
        .tarif-section h4 {
            margin: 0 0 10px 0;
            color: #000;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th {
            background-color: #e0e0e0;
            padding: 12px 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 8px;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        .signature-box {
            width: 48%;
            text-align: center;
            padding: 15px;
        }
        .signature-box p {
            margin: 5px 0;
        }
        .signature-space {
            height: 60px;
            margin: 20px 30px;
        }
        .print-button {
            margin: 20px auto;
            display: block;
            padding: 12px 30px;
            background: #000;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }
        .print-button:hover {
            background: #333;
        }
        .total-box {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-weight: bold;
            font-size: 15px;
        }
        .total-box .label {
            flex: 1;
            padding-left: 10px;
        }
        .total-box .amount {
            width: 200px;
            text-align: right;
            padding-right: 10px;
        }
        .status-lunas {
            color: green;
            font-weight: bold;
        }
        .status-cicilan {
            color: blue;
            font-weight: bold;
        }
        .status-belum-bayar {
            color: red;
            font-weight: bold;
        }

        @media print {
            .print-button { display: none; }
            body { padding: 0; }
            .container { max-width: none; }
            .receipt { border: none; box-shadow: none; }
            .signature-box .signature-space {
                border-bottom: 1px solid #000;
            }
        }
    </style>

</head>
<body onload="window.print()">
<div class="container">
    
    <div class="receipt">
        <div class="kop">
            <img src="img/LOGOAB1.png" alt="Logo">
            <h1>Rekap Pembayaran Uang Gedung</h1>
            <h2>SMP Al Bahjah Buyut</h2>
            <h3>Jl. Revolusi No. 45 Ds. Buyut Blok Sitempel Kec. Gunung Jati Kab. Cirebon 45151</h3>
        </div>
        
        <div class="line"></div>
        
        <div class="info-section">
            <div class="info-box">
                <h4>Data Siswa</h4>
                <div class="info-item">
                    <strong>NIS</strong>
                    <span>: <?= $nis ?></span>
                </div>
                <div class="info-item">
                    <strong>Nama Siswa</strong>
                    <span>: <?= $nm_siswa ?></span>
                </div>
                <div class="info-item">
                    <strong>Kelas</strong>
                    <span>: <?= $kelas ?></span>
                </div>
                <div class="info-item">
                    <strong>Angkatan</strong>
                    <span>: <?= $angkatan ?></span>
                </div>
                <div class="info-item">
                    <strong>Nama Wali</strong>
                    <span>: <?= $nm_wali ?></span>
                </div>
            </div>
            
            <div class="info-box">
                <h4>Informasi Pembayaran</h4>
                <div class="info-item">
                    <strong>Tahun Masuk</strong>
                    <span>: <?= $tahunMasuk ?></span>
                </div>
                <div class="info-item">
                    <strong>Pembayaran</strong>
                    <span>: <?= formatRupiah($totalUG) ?></span>
                </div>
                <div class="info-item">
                    <strong>Sisa Tagihan</strong>
                    <span>: <?= $sisaUG > 0 ? formatRupiah($sisaUG) : 'Lunas' ?></span>
                </div>
                <div class="info-item">
                    <strong>Status</strong>
                    <span>: <?= ucfirst($status_siswa) ?></span>
                </div>
                <div class="info-item">
                    <strong>Transaksi</strong>
                    <span>: <?= count($riwayatUG) ?> Kali</span>
                </div>
            </div>
        </div>
        
        <div class="tarif-section">
            <h4>TARIF UANG GEDUNG ANGKATAN <?= $angkatan ?></h4>
            <div style="font-size: 18px; font-weight: bold;"><?= formatRupiah($uangGedung) ?></div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th width="5%">NO</th>
                    <th width="20%">TANGGAL BAYAR</th>
                    <th width="20%">METODE BAYAR</th>
                    <th width="25%">JUMLAH BAYAR</th>
                    <th width="15%">STATUS</th>
                    <th width="15%">KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (count($riwayatUG) > 0):
                    $no = 1;
                    foreach ($riwayatUG as $ug):
                        $tanggal = date("d/m/Y", strtotime($ug['tanggal_bayarpug']));
                        $jumlah = $ug['jumlah_bayarpug'];
                        $metode = $ug['metode_bayarpug'];
                        $status = strtolower($ug['statuspug']);
                ?>
                    <tr>
                        <td class="text-center"><?= $no ?></td>
                        <td class="text-left"><?= $tanggal ?></td>
                        <td class="text-left"><?= $metode ?></td>
                        <td class="text-right"><strong><?= formatRupiah($jumlah) ?></strong></td>
                        <td class="text-center">
                            <?php if ($status == 'valid'): ?>
                                <span class="status-lunas">LUNAS</span>
                            <?php elseif ($status == 'cicilan'): ?>
                                <span class="status-cicilan">CICILAN</span>
                            <?php else: ?>
                                <span><?= strtoupper($status) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?= $status == 'cicilan' ? 'Pembayaran Bertahap' : 'Pembayaran Penuh' ?>
                        </td>
                    </tr>
                <?php 
                    $no++;
                    endforeach; 
                else:
                ?>
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 20px; font-style: italic; color: #666;">
                            Belum ada pembayaran uang gedung yang tercatat
                        </td>
                    </tr>
                <?php endif; ?>
                
                <tr style="border-top: 3px solid #000;">
                    <td colspan="3" class="text-right"><strong>TOTAL PEMBAYARAN</strong></td>
                    <td class="text-right"><strong><?= formatRupiah($totalUG) ?></strong></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-right"><strong>TARIF UANG GEDUNG</strong></td>
                    <td class="text-right"><strong><?= formatRupiah($uangGedung) ?></strong></td>
                    <td colspan="2"></td>
                </tr>
                <tr style="background-color: <?= $sisaUG > 0 ? '#ffebee' : '#e8f5e8' ?>;">
                    <td colspan="3" class="text-right"><strong>SISA TAGIHAN</strong></td>
                    <td class="text-right"><strong>
                        <?= $sisaUG > 0 ? formatRupiah($sisaUG) : 'LUNAS' ?>
                    </strong></td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
        
        <div class="footer-section">
            <div class="signature-box">
                <p>Mengetahui,</p>
                <p><strong>Wali Siswa</strong></p>
                <div class="signature-space"></div>
                <p><strong>(<?= $nm_wali ?>)</strong></p>
            </div>
            
            <div class="signature-box">
                <p><?= $current_date ?></p>
                <p><strong>Bendahara</strong></p>
                <div class="signature-space"></div>
                <p><strong>(___________________)</strong></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>