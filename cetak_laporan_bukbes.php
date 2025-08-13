<?php
include "koneksii.php";
include "fungsi_terbilang.php";

// Ambil nilai filter dari URL
$filter_tanggal_awal = $_GET['tanggal_awal'] ?? '';
$filter_tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

// WHERE dasar untuk tanggal
$where = "WHERE 1=1";
if ($filter_tanggal_awal) $where .= " AND tanggal_transaksi >= '$filter_tanggal_awal'";
if ($filter_tanggal_akhir) $where .= " AND tanggal_transaksi <= '$filter_tanggal_akhir'";

// Query untuk gabungan data SPP dan Uang Gedung, dikelompokkan per tanggal
$sql = "
    SELECT 
        tanggal_transaksi,
        SUM(jumlah) as total_transaksi
    FROM (
        (SELECT 
            tanggal_bayarspp as tanggal_transaksi,
            jumlah_bayarspp as jumlah
        FROM tb_buktispp 
        WHERE statusspp = 'valid')
        
        UNION ALL
        
        (SELECT 
            tanggal_bayarpug as tanggal_transaksi,
            jumlah_bayarpug as jumlah
        FROM tb_buktiug 
        WHERE (statuspug = 'valid' OR statuspug = 'Cicilan'))
    ) as semua_transaksi
    $where
    GROUP BY tanggal_transaksi
    ORDER BY tanggal_transaksi ASC
";

$query = mysqli_query($db, $sql);

// Simpan data untuk ditampilkan
$dataTransaksi = [];
$totalDebet = 0;
$saldoBerjalan = 0;
while ($row = mysqli_fetch_assoc($query)) {
    $saldoBerjalan += $row['total_transaksi'];
    $totalDebet += $row['total_transaksi'];
    $dataTransaksi[] = [
        'tanggal' => $row['tanggal_transaksi'],
        'jumlah' => $row['total_transaksi'],
        'saldo_berjalan' => $saldoBerjalan
    ];
}
$totalKredit = $totalDebet; // Karena setiap debet ada pasangannya di kredit

$tanggalCetak = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");
$terbilang = ucwords(terbilang($totalDebet)) . " Rupiah";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Buku Besar</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; margin: 0; padding: 0; }
        .receipt {
            border: 1px solid #000;
            padding: 30px;
            max-width: 1000px;
            margin: 30px auto;
            position: relative;
        }
        .kop {
            position: relative;
            text-align: center;
            margin-bottom: 10px;
        }
        .kop img {
            position: absolute;
            left: 0;
            top: 0;
            width: 130px;
            height: auto;
        }
        .kop h2 { 
            margin: 0; 
            font-size: 22px; 
        }
        .kop h3 { 
            margin: 5px 0 10px 0; 
            font-size: 22px; 
        }
        .kop h5 { 
            margin: 5px 0 10px 0; 
            font-size: 18px; 
            font-weight: normal; 
        }
        .line { 
            border-top: 2px solid #000; 
            margin-top: 5px; 
            margin-bottom: 20px; 
        }
        .info { 
            margin-bottom: 20px; 
        }
        .info p { 
            margin: 5px 0; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: right; font-style: italic; }
        .terbilang { margin-top: 20px; font-style: italic; font-weight: bold; }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-25deg);
            font-size: 80px;
            color: rgba(0, 0, 0, 0.1);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }
        .tanggal-merged { vertical-align: middle; text-align: center; }
        .keterangan-kas { padding-left: 10px; }
        .keterangan-pendapatan { padding-left: 40px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        @media print {
            body { margin: 0; padding: 0; }
            .receipt { box-shadow: none; border: none; }
            .watermark { display: none; }
        }
    </style>
    <script>window.onload = function() { window.print(); };</script>
</head>
<body>

<div class="receipt">
    <div class="watermark">LAPORAN BUKU BESAR</div>

    <div class="kop">
        <img src="img/LOGOAB1.png" alt="Logo">
        <h2>Laporan Buku Besar</h2>
        <h3>Lembaga Pendidikan SMP Al Bahjah Buyut</h3>
        <h5>Jl. Revolusi No. 45 Ds. Buyut Blok Sitempel Kec. Gunung Jati Kab. Cirebon 45151</h5>                
        <div class="line"></div>
    </div>

    <div class="info">
        <p>
            <span style="display:inline-block; width:150px; font-weight:bold;">Periode Laporan</span>: 
            <?= $filter_tanggal_awal ? date('d-m-Y', strtotime($filter_tanggal_awal)) : 'Semua' ?> 
            s/d 
            <?= $filter_tanggal_akhir ? date('d-m-Y', strtotime($filter_tanggal_akhir)) : 'Semua' ?>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="40%">Keterangan</th>
                <th width="15%">Debet</th>
                <th width="15%">Kredit</th>
                <th width="15%">Saldo</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($dataTransaksi) > 0): ?>
                <?php $saldoBerjalanCetak = 0; ?>
                <?php foreach ($dataTransaksi as $data): ?>
                    <?php 
                    $saldoBerjalanCetak += $data['jumlah'];
                    ?>
                    <tr>
                        <td rowspan="2" class="tanggal-merged"><?= date('d-m-Y', strtotime($data['tanggal'])) ?></td>
                        <td class="keterangan-kas">Kas</td>
                        <td class="text-right">Rp. <?= number_format($data['jumlah'], 0, ',', '.') ?></td>
                        <td class="text-center">-</td>
                        <td class="text-right">Rp. <?= number_format($saldoBerjalanCetak, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td class="keterangan-pendapatan">Pendapatan</td>
                        <td class="text-center">-</td>
                        <td class="text-right">Rp. <?= number_format($data['jumlah'], 0, ',', '.') ?></td>
                        <td class="text-center">-</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <?php if (count($dataTransaksi) > 0): ?>
        <tfoot>
            <tr>
                <td colspan="2" style="text-align:center;"><strong>TOTAL</strong></td>
                <td class="text-right"><strong>Rp. <?= number_format($totalDebet, 0, ',', '.') ?></strong></td>
                <td class="text-right"><strong>Rp. <?= number_format($totalKredit, 0, ',', '.') ?></strong></td>
                <td class="text-right"><strong>Rp. <?= number_format($saldoBerjalan, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

    <div class="terbilang">Terbilang: <?= $terbilang; ?></div>

    <div class="footer">
        <p><?= $tanggalCetak; ?></p>
        <br>
        <p>___________________</p>
        <p><strong>Bendahara</strong></p>
    </div>
</div>

</body>
</html>

<?php
function bulanIndo($bln) {
    $bulan = [
        "01" => "Januari", "02" => "Februari", "03" => "Maret",
        "04" => "April", "05" => "Mei", "06" => "Juni",
        "07" => "Juli", "08" => "Agustus", "09" => "September",
        "10" => "Oktober", "11" => "November", "12" => "Desember"
    ];
    return $bulan[$bln] ?? '';
}

?>