<?php
include "koneksii.php";

// Ambil nilai filter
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

// Hitung total dan saldo berjalan
$totalDebet = 0;
$totalKredit = 0;
$saldoBerjalan = 0;
$totalTransaksi = 0;

// Simpan data untuk ditampilkan
$dataTransaksi = [];
if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        // Akumulasi saldo berjalan berdasarkan debet
        $saldoBerjalan += $row['total_transaksi'];
        
        // Baris 1: Kas (Debet)
        $kasRow = [
            'tanggal_transaksi' => $row['tanggal_transaksi'],
            'keterangan' => 'Kas',
            'debet' => $row['total_transaksi'],
            'kredit' => 0,
            'is_kas' => true,
            'saldo_berjalan' => $saldoBerjalan
        ];
        $dataTransaksi[] = $kasRow;
        
        // Baris 2: Pendapatan (Kredit) - saldo tampilkan "-"
        $pendapatanRow = [
            'tanggal_transaksi' => $row['tanggal_transaksi'],
            'keterangan' => 'Pendapatan',
            'debet' => 0,
            'kredit' => $row['total_transaksi'],
            'is_kas' => false,
            'saldo_berjalan' => null // null untuk menampilkan "-"
        ];
        $dataTransaksi[] = $pendapatanRow;
        
        $totalDebet += $row['total_transaksi'];
        $totalKredit += $row['total_transaksi'];
        $totalTransaksi += 2; // 2 baris per tanggal
    }
}

// Hitung jumlah hari
$jumlahHari = 0;
if (count($dataTransaksi) > 0) {
    $jumlahHari = count($dataTransaksi) / 2; // Karena setiap tanggal ada 2 baris
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Besar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #dfdfdf;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding: 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header-custom {
            background-color: #28a745;
            color: white;
            padding: 20px;
        }
        .card-header-custom h4 {
            margin: 0;
            font-weight: bold;
        }
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        .filter-form input,
        .filter-form button {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .table {
            border-collapse: collapse !important;
            width: 100%;
        }
        .table thead {
            background-color: rgb(135, 206, 250);
            color: rgb(40, 40, 40);
            font-size: 15px;
        }
        .table thead th {
            border: 1px solid #dee2e6 !important;
            padding: 12px 8px;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
        }
        .table tbody tr {
            text-align: left;
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }
        .table tbody td {
            border: 1px solid #dee2e6 !important;
            padding: 8px;
            vertical-align: middle;
        }
        .table tfoot {
            font-weight: bold;
            color: rgb(40, 40, 40);
            font-size: 16px;
            background-color: #e3f2fd;
        }
        .table tfoot td {
            border: 1px solid #dee2e6 !important;
            padding: 12px 8px;
        }
        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            margin-left: 5px;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        .text-muted {
            color: #6c757d;
        }
        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,123,255,0.15);
        }
        .summary-cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .summary-card {
            flex: 1;
            background-color: #f0fdf4;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            color: #155724;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .summary-card i {
            font-size: 30px;
        }
        .summary-card .info {
            font-weight: bold;
            font-size: 18px;
        }
        .debet {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }
        .kredit {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }
        .saldo-positif {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }
        .saldo-negatif {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }
        .kas-row {
            background-color: #f8f9fa;
        }
        .pendapatan-row {
            background-color: #ffffff;
        }
        /* PERBAIKAN UNTUK MERGE TANGGAL */
        .tanggal-merged {
            vertical-align: middle !important;
            text-align: center !important;
            font-weight: 600 !important;
            color: #000000 !important;
            background-color: #e9ecef !important;
            border-right: 3px solid #17a2b8 !important;
            border-top: 1px solid #dee2e6 !important;
            border-bottom: 1px solid #dee2e6 !important;
            border-left: 1px solid #dee2e6 !important;
            position: relative !important;
        }
        /* Hilangkan border top pada baris kedua yang di-merge */
        .pendapatan-row .tanggal-merged {
            border-top: none !important;
        }
        .keterangan-kas {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
        }
        .keterangan-pendapatan {
            color: #000000;
            font-weight: 600;
            font-size: 15px;
            padding-left: 40px !important;
        }
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card">
        <div class="card-header-custom">
            <h4><i class="fas fa-book mr-2"></i> Laporan Buku Besar</h4>
        </div>
        <div class="card-body">

            <div class="summary-cards">
                <div class="summary-card">
                    <i class="fas fa-plus-circle"></i>
                    <div>
                        <div>Total Debet (Kas)</div>
                        <div class="info">Rp. <?= number_format($totalDebet, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-minus-circle"></i>
                    <div>
                        <div>Total Kredit (Pendapatan)</div>
                        <div class="info">Rp. <?= number_format($totalKredit, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <div>Jumlah Hari Transaksi</div>
                        <div class="info"><?= number_format($jumlahHari, 0, ',', '.') ?> Hari</div>
                    </div>
                </div>
            </div>

            <form class="filter-form" method="GET" action="">
                <input type="hidden" name="page" value="laporan_bukbes">
                
                <div style="display: flex; align-items: center; gap: 5px;">
                    <label style="font-weight: bold;">Tanggal Awal:</label>
                    <input type="date" name="tanggal_awal" value="<?= $filter_tanggal_awal ?>">
                </div>
                
                <div style="display: flex; align-items: center; gap: 5px;">
                    <label style="font-weight: bold;">Tanggal Akhir:</label>
                    <input type="date" name="tanggal_akhir" value="<?= $filter_tanggal_akhir ?>">
                </div>
                
                <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                <a href="?page=laporan_bukbes" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
            </form>

            <div class="mb-3 text-right">
                <a href="cetak_laporan_bukbes.php?tanggal_awal=<?= $filter_tanggal_awal ?>&tanggal_akhir=<?= $filter_tanggal_akhir ?>" class="btn btn-success" target="_blank">
                    <i class="fas fa-print"></i><strong> Cetak Laporan</strong>
                </a>
            </div>

            <?php if ($filter_tanggal_awal || $filter_tanggal_akhir): ?>
            <div class="alert alert-info mb-3" style="background-color: #d1ecf1; border: 1px solid #bee5eb; padding: 10px; border-radius: 5px;">
                <strong>Periode Laporan:</strong> 
                <?= $filter_tanggal_awal ? date('d-m-Y', strtotime($filter_tanggal_awal)) : 'Semua' ?> 
                s/d 
                <?= $filter_tanggal_akhir ? date('d-m-Y', strtotime($filter_tanggal_akhir)) : 'Semua' ?>
            </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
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
                        <?php
                        $no = 1;
                        if (count($dataTransaksi) > 0):
                            $current_date = '';
                            for ($i = 0; $i < count($dataTransaksi); $i += 2):
                                $kasRow = $dataTransaksi[$i];
                                $pendapatanRow = $dataTransaksi[$i + 1];
                                
                                // Baris Kas (Baris pertama dengan rowspan)
                                echo "<tr class='kas-row'>";
                                echo "<td rowspan='2' class='tanggal-merged'>" . date('d-m-Y', strtotime($kasRow['tanggal_transaksi'])) . "</td>";
                                echo "<td class='keterangan-kas'>{$kasRow['keterangan']}</td>";
                                echo "<td class='debet'>Rp. " . number_format($kasRow['debet'], 0, ',', '.') . "</td>";
                                echo "<td class='text-center'>-</td>";
                                echo "<td class='" . ($kasRow['saldo_berjalan'] >= 0 ? 'saldo-positif' : 'saldo-negatif') . "'>";
                                if ($kasRow['saldo_berjalan'] == 0) {
                                    echo "-";
                                } else {
                                    echo "Rp. " . number_format($kasRow['saldo_berjalan'], 0, ',', '.');
                                }
                                echo "</td>";
                                echo "</tr>";
                                
                                // Baris Pendapatan (Baris kedua tanpa kolom tanggal karena di-merge)
                                echo "<tr class='pendapatan-row'>";
                                // TIDAK ADA kolom tanggal di sini karena sudah di-merge dengan rowspan
                                echo "<td class='keterangan-pendapatan'>{$pendapatanRow['keterangan']}</td>";
                                echo "<td class='text-center'>-</td>";
                                echo "<td class='kredit'>Rp. " . number_format($pendapatanRow['kredit'], 0, ',', '.') . "</td>";
                                echo "<td class='" . ($pendapatanRow['saldo_berjalan'] >= 0 ? 'saldo-positif' : 'saldo-negatif') . "'>";
                                if ($pendapatanRow['saldo_berjalan'] === null) {
                                    echo "-";
                                } elseif ($pendapatanRow['saldo_berjalan'] == 0) {
                                    echo "-";
                                } else {
                                    echo "Rp. " . number_format($pendapatanRow['saldo_berjalan'], 0, ',', '.');
                                }
                                echo "</td>";
                                echo "</tr>";
                            endfor;
                        else:
                            echo "<tr><td colspan='5' class='text-center'>Data tidak ditemukan.</td></tr>";
                        endif;
                        ?>
                    </tbody>
                    <?php if (count($dataTransaksi) > 0): ?>
                    <tfoot>
                        <tr>
                            <td colspan='2' style='text-align:center; font-weight:750;'>TOTAL</td>
                            
                            <td class="debet">
                                <span style="font-weight:750;">Rp. <?= number_format($totalDebet, 0, ',', '.') ?></span>
                            </td>
                            
                            <td class="kredit">
                                <span style="font-weight:750;">Rp. <?= number_format($totalKredit, 0, ',', '.') ?></span>
                            </td>
                            
                            <td class="<?= $saldoBerjalan >= 0 ? 'saldo-positif' : 'saldo-negatif' ?>">
                                <?php if ($saldoBerjalan == 0): ?>
                                    <span style="font-weight:750;">-</span>
                                <?php else: ?>
                                    <span style="font-weight:750;">Rp. <?= number_format($saldoBerjalan, 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>