<?php
include "koneksii.php";

// Ambil nilai filter
$filter_tanggal_awal = $_GET['tanggal_awal'] ?? '';
$filter_tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

// WHERE dasar untuk tanggal
$where = "WHERE 1=1";
if ($filter_tanggal_awal) $where .= " AND tanggal_transaksi >= '$filter_tanggal_awal'";
if ($filter_tanggal_akhir) $where .= " AND tanggal_transaksi <= '$filter_tanggal_akhir'";

// Query untuk gabungan data SPP dan Uang Gedung yang sudah LUNAS
$sql = "
    SELECT 
        tanggal_transaksi,
        SUM(jumlah) as total_transaksi,
        'kas_pendapatan' as tipe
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

// Fungsi untuk menghitung piutang yang masih tersisa sampai tanggal tertentu
function hitungPiutangSampaiTanggal($db, $tanggal) {
    // Piutang UG (selisih tarif dengan yang sudah dibayar)
    $piutangUG = 0;
    $queryUG = mysqli_query($db, "
        SELECT 
            ug.angkatan, 
            ug.nis,
            SUM(ug.jumlah_bayarpug) as total_bayar,
            t.uang_gedung as tarif
        FROM tb_buktiug ug
        LEFT JOIN tb_tarif t ON CONCAT(ug.angkatan, '/', ug.angkatan + 1) COLLATE utf8mb4_general_ci = t.tahun_ajaran COLLATE utf8mb4_general_ci
        WHERE ug.tanggal_bayarpug <= '$tanggal' 
        AND (ug.statuspug = 'valid' OR ug.statuspug = 'Cicilan')
        GROUP BY ug.angkatan, ug.nis, t.uang_gedung
        HAVING SUM(ug.jumlah_bayarpug) < t.uang_gedung
    ");
    
    if ($queryUG) {
        while ($row = mysqli_fetch_assoc($queryUG)) {
            $sisa = ($row['tarif'] ?? 0) - $row['total_bayar'];
            if ($sisa > 0) {
                $piutangUG += $sisa;
            }
        }
    }
    
    // Piutang SPP (tunggakan)
    $piutangSPP = 0;
    $bulanList = ['Juli','Agustus','September','Oktober','November','Desember',
                  'Januari','Februari','Maret','April','Mei','Juni'];
    
    // Ambil semua siswa yang pernah bayar SPP sampai tanggal tersebut
    $querySiswa = mysqli_query($db, "
        SELECT DISTINCT s.nis, s.nm_siswa, s.angkatan, s.tahun_ajaran
        FROM tb_buktispp s
        WHERE s.tanggal_bayarspp <= '$tanggal' AND s.statusspp = 'valid'
    ");
    
    if ($querySiswa) {
        while ($siswa = mysqli_fetch_assoc($querySiswa)) {
            $nis = $siswa['nis'];
            $tahun_ajaran = $siswa['tahun_ajaran'];
            
            // Ambil tarif SPP
            $tarifQuery = mysqli_query($db, "SELECT spp_bulanan FROM tb_tarif WHERE tahun_ajaran COLLATE utf8mb4_general_ci = '$tahun_ajaran' COLLATE utf8mb4_general_ci");
            if ($tarifQuery) {
                $tarif = mysqli_fetch_assoc($tarifQuery);
                $sppPerBulan = $tarif['spp_bulanan'] ?? 0;
                
                // Hitung bulan yang belum dibayar sampai tanggal tersebut
                $riwayatQuery = mysqli_query($db, "
                    SELECT bulan_bayarspp 
                    FROM tb_buktispp 
                    WHERE nis = '$nis' AND tahun_ajaran COLLATE utf8mb4_general_ci = '$tahun_ajaran' COLLATE utf8mb4_general_ci
                    AND tanggal_bayarspp <= '$tanggal' AND statusspp = 'valid'
                ");
                
                $sudahBayar = [];
                if ($riwayatQuery) {
                    while ($r = mysqli_fetch_assoc($riwayatQuery)) {
                        $sudahBayar[$r['bulan_bayarspp']] = true;
                    }
                }
                
                $tunggakanBulan = 0;
                foreach ($bulanList as $bulan) {
                    if (!isset($sudahBayar[$bulan])) {
                        $tunggakanBulan++;
                    }
                }
                
                $piutangSPP += ($tunggakanBulan * $sppPerBulan);
            }
        }
    }
    
    return $piutangUG + $piutangSPP;
}

$query = mysqli_query($db, $sql);

// Hitung total dan saldo berjalan
$totalDebet = 0;
$totalKredit = 0;
$saldoKas = 0; // Saldo kas yang sebenarnya
$totalKasMasuk = 0;
$piutangAwal = 0; // Piutang di awal periode
$piutangAkhir = 0; // Piutang di akhir periode

// Simpan data untuk ditampilkan
$dataTransaksi = [];
$tanggalPertama = '';
$tanggalTerakhir = '';

// Ambil semua data transaksi terlebih dahulu
$allTransactions = [];
if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        $allTransactions[] = $row;
    }
}

if (count($allTransactions) > 0) {
    $tanggalPertama = $allTransactions[0]['tanggal_transaksi'];
    $tanggalTerakhir = $allTransactions[count($allTransactions) - 1]['tanggal_transaksi'];
    
    // Hitung piutang awal (sehari sebelum transaksi pertama)
    $tanggalSebelumnya = date('Y-m-d', strtotime($tanggalPertama . ' -1 day'));
    $piutangAwal = hitungPiutangSampaiTanggal($db, $tanggalSebelumnya);
    
    // Tambahkan entry piutang awal jika ada
    if ($piutangAwal > 0) {
        $dataTransaksi[] = [
            'tanggal_transaksi' => $tanggalPertama,
            'keterangan' => 'Saldo Piutang Awal',
            'debet' => $piutangAwal,
            'kredit' => 0,
            'is_kas' => false,
            'saldo_kas' => 0,
            'is_opening' => true
        ];
        $totalDebet += $piutangAwal;
    }
    
    // Proses setiap transaksi
    foreach ($allTransactions as $row) {
        $tanggal = $row['tanggal_transaksi'];
        $jumlahKas = $row['total_transaksi'];
        
        // Update saldo kas
        $saldoKas += $jumlahKas;
        $totalKasMasuk += $jumlahKas;
        
        // Hitung piutang pada hari ini
        $piutangHariIni = hitungPiutangSampaiTanggal($db, $tanggal);
        
        // Baris 1: Kas (Debet) - Penerimaan tunai
        $dataTransaksi[] = [
            'tanggal_transaksi' => $tanggal,
            'keterangan' => 'Kas',
            'debet' => $jumlahKas,
            'kredit' => 0,
            'is_kas' => true,
            'saldo_kas' => $saldoKas,
            'is_opening' => false
        ];
        $totalDebet += $jumlahKas;
        
        // Baris 2: Pendapatan (Kredit) - Pendapatan dari kas yang diterima
        $dataTransaksi[] = [
            'tanggal_transaksi' => $tanggal,
            'keterangan' => 'Pendapatan',
            'debet' => 0,
            'kredit' => $jumlahKas,
            'is_kas' => false,
            'saldo_kas' => null,
            'is_opening' => false
        ];
        $totalKredit += $jumlahKas;
    }
    
    // Hitung piutang akhir
    $piutangAkhir = hitungPiutangSampaiTanggal($db, $tanggalTerakhir);
    
    // Jika ada perubahan piutang, tambahkan adjustment
    $perubahanPiutang = $piutangAkhir - $piutangAwal;
    if ($perubahanPiutang != 0) {
        if ($perubahanPiutang > 0) {
            // Piutang bertambah
            $dataTransaksi[] = [
                'tanggal_transaksi' => $tanggalTerakhir,
                'keterangan' => 'Piutang Usaha',
                'debet' => $perubahanPiutang,
                'kredit' => 0,
                'is_kas' => false,
                'saldo_kas' => null,
                'is_opening' => false
            ];
            $dataTransaksi[] = [
                'tanggal_transaksi' => $tanggalTerakhir,
                'keterangan' => 'Pendapatan',
                'debet' => 0,
                'kredit' => $perubahanPiutang,
                'is_kas' => false,
                'saldo_kas' => null,
                'is_opening' => false
            ];
            $totalDebet += $perubahanPiutang;
            $totalKredit += $perubahanPiutang;
        } else {
            // Piutang berkurang (ada pelunasan)
            $pelunasan = abs($perubahanPiutang);
            $dataTransaksi[] = [
                'tanggal_transaksi' => $tanggalTerakhir,
                'keterangan' => 'Kas',
                'debet' => $pelunashan,
                'kredit' => 0,
                'is_kas' => true,
                'saldo_kas' => $saldoKas + $pelunashan,
                'is_opening' => false
            ];
            $dataTransaksi[] = [
                'tanggal_transaksi' => $tanggalTerakhir,
                'keterangan' => 'Piutang Usaha',
                'debet' => 0,
                'kredit' => $pelunashan,
                'is_kas' => false,
                'saldo_kas' => null,
                'is_opening' => false
            ];
            $totalDebet += $pelunashan;
            $totalKredit += $pelunashan;
            $saldoKas += $pelunashan;
        }
    }
}

// Hitung jumlah hari dan total harian
$jumlahHari = 0;
$totalHarian = 0;
if (count($allTransactions) > 0) {
    $tanggalUnik = [];
    foreach ($allTransactions as $data) {
        if (!in_array($data['tanggal_transaksi'], $tanggalUnik)) {
            $tanggalUnik[] = $data['tanggal_transaksi'];
        }
    }
    $jumlahHari = count($tanggalUnik);
    $totalHarian = $jumlahHari > 0 ? ($totalKasMasuk / $jumlahHari) : 0;
}

// Total pendapatan kotor (kas + piutang yang masih ada)
$totalPendapatanKotor = $totalKasMasuk + $piutangAkhir;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Besar dengan Piutang</title>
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
        .filter-form select,
        .filter-form button {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .table thead {
            background-color: rgb(135, 206, 250);
            color:rgb(40, 40, 40);
            font-size: 15px;
        }
        .table tbody tr {
            text-align: left;
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }
        .table tfoot {
            font-weight: bold;
            color: rgb(40, 40, 40);
            font-size: 16px;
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
        .debet, .kredit, .saldo-positif, .saldo-negatif {
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }
        .kas-row {
            background-color: #f8f9fa;
        }
        .piutang-row {
            background-color: #fff3cd;
        }
        .pendapatan-row {
            background-color: #ffffff;
        }
        .opening-row {
            background-color: #e7f3ff;
        }
        .tanggal-merged {
            vertical-align: middle;
            text-align: center;
            font-weight: 600;
            color: #000000;
            background-color: #f8f9fa;
            border-right: 2px solid #17a2b8;
        }
        .keterangan-kas {
            font-size: 15px;
            color: #000000;
            font-weight: 600;
            padding-left: 10px;
        }
        .keterangan-piutang {
            font-size: 15px;
            color: #000000;
            font-weight: 600;
            padding-left: 20px;
        }
        .keterangan-pendapatan {
            padding-left: 30px;
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }
        .keterangan-opening {
            padding-left: 5px;
            font-size: 15px;
            color: #0066cc;
            font-weight: 600;
        }
        .table th {
            text-align: center;
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }
        .table td {
            vertical-align: middle;
            border: 1px solid #dee2e6;
        }
        .balance-info {
            background-color: #e7f3ff;
            border: 1px solid #0066cc;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card">
        <div class="card-header-custom">
            <h4><i class="fas fa-book mr-2"></i> Laporan Buku Besar dengan Piutang</h4>
        </div>
        <div class="card-body">

            <div class="summary-cards">
                <div class="summary-card">
                    <i class="fas fa-wallet"></i>
                    <div>
                        <div>Saldo Kas</div>
                        <div class="info">Rp. <?= number_format($saldoKas, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-handshake"></i>
                    <div>
                        <div>Sisa Piutang</div>
                        <div class="info">Rp. <?= number_format($piutangAkhir, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-chart-line"></i>
                    <div>
                        <div>Total Pendapatan</div>
                        <div class="info">Rp. <?= number_format($totalPendapatanKotor, 0, ',', '.') ?></div>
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
                <strong>Periode Laporan :</strong> 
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
                            <th width="15%">Saldo Kas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (count($dataTransaksi) > 0):
                            $i = 0;
                            while ($i < count($dataTransaksi)):
                                $tanggal_current = $dataTransaksi[$i]['tanggal_transaksi'];
                                $baris_per_tanggal = 0;
                                
                                // Hitung jumlah baris untuk tanggal ini
                                for ($j = $i; $j < count($dataTransaksi) && $dataTransaksi[$j]['tanggal_transaksi'] == $tanggal_current; $j++) {
                                    $baris_per_tanggal++;
                                }
                                
                                // Tampilkan baris-baris untuk tanggal ini
                                for ($k = 0; $k < $baris_per_tanggal; $k++) {
                                    $row = $dataTransaksi[$i + $k];
                                    
                                    $row_class = 'kas-row';
                                    if (isset($row['is_opening']) && $row['is_opening']) {
                                        $row_class = 'opening-row';
                                    } elseif (strpos($row['keterangan'], 'Piutang') !== false) {
                                        $row_class = 'piutang-row';
                                    } elseif ($row['keterangan'] == 'Pendapatan') {
                                        $row_class = 'pendapatan-row';
                                    }
                                    
                                    echo "<tr class='{$row_class}'>";
                                    
                                    // Kolom tanggal (rowspan untuk semua baris dengan tanggal sama)
                                    if ($k == 0) {
                                        echo "<td rowspan='{$baris_per_tanggal}' class='tanggal-merged'>" . date('d-m-Y', strtotime($row['tanggal_transaksi'])) . "</td>";
                                    }
                                    
                                    // Keterangan dengan style berbeda
                                    $keterangan_class = 'keterangan-kas';
                                    if (isset($row['is_opening']) && $row['is_opening']) {
                                        $keterangan_class = 'keterangan-opening';
                                    } elseif (strpos($row['keterangan'], 'Piutang') !== false) {
                                        $keterangan_class = 'keterangan-piutang';
                                    } elseif ($row['keterangan'] == 'Pendapatan') {
                                        $keterangan_class = 'keterangan-pendapatan';
                                    }
                                    echo "<td class='{$keterangan_class}'>{$row['keterangan']}</td>";
                                    
                                    // Debet
                                    echo "<td class='" . ($row['debet'] > 0 ? 'debet' : 'text-center') . "'>";
                                    echo $row['debet'] > 0 ? "Rp. " . number_format($row['debet'], 0, ',', '.') : "-";
                                    echo "</td>";
                                    
                                    // Kredit
                                    echo "<td class='" . ($row['kredit'] > 0 ? 'kredit' : 'text-center') . "'>";
                                    echo $row['kredit'] > 0 ? "Rp. " . number_format($row['kredit'], 0, ',', '.') : "-";
                                    echo "</td>";
                                    
                                    // Saldo Kas
                                    echo "<td class='" . ($row['saldo_kas'] >= 0 ? 'saldo-positif' : 'saldo-negatif') . "'>";
                                    if ($row['saldo_kas'] === null) {
                                        echo "-";
                                    } else {
                                        echo "Rp. " . number_format($row['saldo_kas'], 0, ',', '.');
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                }
                                
                                $i += $baris_per_tanggal;
                            endwhile;
                        else:
                            echo "<tr><td colspan='5' class='text-center'>Data tidak ditemukan.</td></tr>";
                        endif;
                        ?>
                    </tbody>
                    <?php if (count($dataTransaksi) > 0): ?>
                    <tfoot style="background-color: #d4edda;">
                        <tr>
                            <td colspan='2' style='text-align:center; font-weight: bold;'>TOTAL</td>
                            <td class="debet" style="font-weight: bold;">Rp. <?= number_format($totalDebet, 0, ',', '.') ?></td>
                            <td class="kredit" style="font-weight: bold;">Rp. <?= number_format($totalKredit, 0, ',', '.') ?></td>
                            <td class="<?= $saldoKas >= 0 ? 'saldo-positif' : 'saldo-negatif' ?>" style="font-weight: bold;">
                                Rp. <?= number_format($saldoKas, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>

            <div class="text-muted small mt-3">
                <i>Dicetak pada : <?= date("d-m-Y H:i:s") ?></i>
            </div>

        </div>
    </div>
</div>

</body>
</html>