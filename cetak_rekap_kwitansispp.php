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
$status_siswa = $siswa['status'] ?? 'Aktif';

// UBAH LOGIKA: Hanya ambil tahun ajaran yang benar-benar ada transaksinya di tb_buktispp
$tahunAjaranValid = [];
$qTahunSPP = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp WHERE nm_siswa = '$nm_siswa' ORDER BY tahun_ajaran");
while ($row = mysqli_fetch_assoc($qTahunSPP)) {
    // Pastikan tahun ajaran ini juga ada tarifnya di tb_tarif
    $cekTarif = mysqli_query($db, "SELECT COUNT(*) as ada FROM tb_tarif WHERE tahun_ajaran = '".$row['tahun_ajaran']."'");
    $tarif = mysqli_fetch_assoc($cekTarif);
    
    if ($tarif['ada'] > 0) {
        $tahunAjaranValid[] = $row['tahun_ajaran'];
    }
}

// Daftar bulan dalam tahun ajaran
$bulanList = [
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'
];

// Variabel untuk grand total semua tahun
$grandTotalSemua = 0;
$grandTunggakanSemua = 0;
$grandDibayarSemua = 0;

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

// Fungsi untuk mengambil kelas dari tb_buktispp berdasarkan tahun ajaran
function getKelasFromBuktiSPP($nm_siswa, $tahunAjaran, $db) {
    // Query untuk mengambil kelas dari tb_buktispp berdasarkan nama siswa dan tahun ajaran
    $query = "SELECT kelas FROM tb_buktispp 
              WHERE nm_siswa = '$nm_siswa' 
              AND tahun_ajaran = '$tahunAjaran' 
              AND kelas IS NOT NULL 
              AND kelas != '' 
              AND kelas != '-'
              LIMIT 1";
    
    $result = mysqli_query($db, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['kelas'];
    }
    
    // Jika tidak ada data kelas, return default
    return "-";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pembayaran SPP</title>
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
        .tahun-separator {
            border-top: 2px dashed #000;
            margin: 30px 0;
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
            <h1>Rekap Pembayaran SPP Bulanan</h1>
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
                    <strong>Angkatan</strong>
                    <span>: <?= $angkatan ?></span>
                </div>
                <div class="info-item">
                    <strong>Nama Wali</strong>
                    <span>: <?= $nm_wali ?></span>
                </div>
            </div>
            
            <div class="info-box">
                <h4>Status Akademik</h4>
                <div class="info-item">
                    <strong>Angkatan</strong>
                    <span>: <?= $angkatan ?></span>
                </div>
                <div class="info-item">
                    <strong>Tahun Ajaran</strong>
                    <span>: <?= count($tahunAjaranValid) ?> Periode</span>
                </div>
                <div class="info-item">
                    <strong>Status</strong>
                    <span>: <?= ucfirst($status_siswa) ?></span>
                </div>
                <div class="info-item">
                    <strong>Periode Aktif</strong>
                    <span>: <?= count($tahunAjaranValid) ?> Tahun Ajaran</span>
                </div>
            </div>
        </div>
        
        <?php 
        // Cek apakah ada data transaksi SPP
        if (count($tahunAjaranValid) > 0):
            // Loop untuk setiap tahun ajaran yang valid (ada transaksinya)
            foreach ($tahunAjaranValid as $index => $tahunFilter):
                // Ambil tarif SPP berdasarkan tahun ajaran
                $queryTarif = mysqli_query($db, "SELECT * FROM tb_tarif WHERE tahun_ajaran = '$tahunFilter' LIMIT 1");
                $tarif = mysqli_fetch_assoc($queryTarif);
                $sppPerBulan = $tarif['spp_bulanan'] ?? 0;
                
                // Ambil data pembayaran SPP yang valid/lunas untuk tahun ajaran ini
                $sql_spp = "SELECT * FROM tb_buktispp 
                            WHERE nm_siswa = '$nm_siswa' 
                            AND tahun_ajaran = '$tahunFilter' 
                            AND statusspp IN ('valid', 'lunas') 
                            ORDER BY 
                            CASE bulan_bayarspp 
                                WHEN 'Juli' THEN 1
                                WHEN 'Agustus' THEN 2
                                WHEN 'September' THEN 3
                                WHEN 'Oktober' THEN 4
                                WHEN 'November' THEN 5
                                WHEN 'Desember' THEN 6
                                WHEN 'Januari' THEN 7
                                WHEN 'Februari' THEN 8
                                WHEN 'Maret' THEN 9
                                WHEN 'April' THEN 10
                                WHEN 'Mei' THEN 11
                                WHEN 'Juni' THEN 12
                            END";
                $query_spp = mysqli_query($db, $sql_spp);
                
                // Buat array riwayat pembayaran berdasarkan bulan
                $riwayatSPP = [];
                while ($row = mysqli_fetch_assoc($query_spp)) {
                    $riwayatSPP[$row['bulan_bayarspp']] = $row;
                }
                
                // Hitung total dan tunggakan untuk tahun ini (semua 12 bulan)
                $totalDibayarTahun = 0;
                $totalTunggakanTahun = 0;
                $jumlahBulanBelumBayar = 0;
                
                foreach ($bulanList as $bulan) {
                    if (isset($riwayatSPP[$bulan])) {
                        $totalDibayarTahun += $riwayatSPP[$bulan]['jumlah_bayarspp'];
                    } else {
                        $totalTunggakanTahun += $sppPerBulan;
                        $jumlahBulanBelumBayar++;
                    }
                }
                
                // Tambahkan ke grand total
                $grandDibayarSemua += $totalDibayarTahun;
                $grandTunggakanSemua += $totalTunggakanTahun;
                
                // Ambil kelas dari tb_buktispp sesuai tahun ajaran yang sedang diproses
                $kelas = getKelasFromBuktiSPP($nm_siswa, $tahunFilter, $db);
        ?>
        
        <div class="tahun-ajaran-info">
            <h4 style="text-align: center; margin: 20px 0;">TAHUN AJARAN <?= strtoupper($tahunFilter) ?> (KELAS <?= $kelas ?>)</h4>
            <div style="text-align: center; margin-bottom: 15px;">SPP Bulanan: <strong><?= formatRupiah($sppPerBulan) ?></strong></div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th width="5%">NO</th>
                    <th width="20%">BULAN</th>
                    <th width="20%">TANGGAL BAYAR</th>
                    <th width="20%">METODE BAYAR</th>
                    <th width="20%">JUMLAH BAYAR</th>
                    <th width="15%">STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                foreach ($bulanList as $bulan):
                    if (isset($riwayatSPP[$bulan])):
                        $spp = $riwayatSPP[$bulan];
                        $tanggal = date("d/m/Y", strtotime($spp['tanggal_bayarspp']));
                        $jumlah = $spp['jumlah_bayarspp'];
                        $metode = $spp['metode_bayarspp'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no ?></td>
                        <td class="text-left"><strong><?= $bulan ?></strong></td>
                        <td class="text-left"><?= $tanggal ?></td>
                        <td class="text-left"><?= $metode ?></td>
                        <td class="text-right"><strong><?= formatRupiah($jumlah) ?></strong></td>
                        <td class="text-center">
                            <span class="status-lunas">LUNAS</span>
                        </td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td class="text-center"><?= $no ?></td>
                        <td class="text-left"><strong><?= $bulan ?></strong></td>
                        <td class="text-left">-</td>
                        <td class="text-left">-</td>
                        <td class="text-right"><strong><?= formatRupiah($sppPerBulan) ?></strong></td>
                        <td class="text-center">
                            <span class="status-belum-bayar">BELUM BAYAR</span>
                        </td>
                    </tr>
                <?php 
                    endif;
                    $no++;
                endforeach; 
                ?>
                <tr>
                    <td colspan="4" class="text-right"><strong>TOTAL DIBAYAR TAHUN <?= $tahunFilter ?></strong></td>
                    <td class="text-right"><strong><?= formatRupiah($totalDibayarTahun) ?></strong></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-right"><strong>TOTAL TUNGGAKAN TAHUN <?= $tahunFilter ?></strong></td>
                    <td class="text-right"><strong><?= formatRupiah($totalTunggakanTahun) ?></strong></td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
        
        <?php if ($index < count($tahunAjaranValid) - 1): ?>
            <div class="tahun-separator"></div>
        <?php endif; ?>
        
        <?php 
            endforeach; 
            
            $grandTotalSemua = $grandDibayarSemua + $grandTunggakanSemua;
        ?>
        
        <div class="total-box" style="margin-top: 30px;">
            <div class="label"><strong>TOTAL SELURUH PEMBAYARAN (<?= count($tahunAjaranValid) ?> TAHUN)</strong></div>
            <div class="amount"><strong><?= formatRupiah($grandDibayarSemua) ?></strong></div>
        </div>
        
        <div class="total-box" style="margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px;">
            <div class="label"><strong>TOTAL SELURUH TUNGGAKAN (<?= count($tahunAjaranValid) ?> TAHUN)</strong></div>
            <div class="amount"><strong><?= formatRupiah($grandTunggakanSemua) ?></strong></div>
        </div>
        
        <?php else: ?>
        <div style="text-align: center; padding: 50px; border: 2px dashed #ccc; margin: 20px 0;">
            <h3 style="color: #666; margin: 0;">Tidak Ada Data Transaksi SPP</h3>
            <p style="color: #666; margin: 10px 0 0 0;">Siswa ini belum memiliki riwayat pembayaran SPP</p>
        </div>
        <?php endif; ?>
        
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