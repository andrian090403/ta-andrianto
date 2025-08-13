<?php
include "koneksii.php";

// Ambil nilai filter
$filter_angkatan = $_GET['angkatan'] ?? '';
$filter_tahun = $_GET['tahun'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Ambil data dropdown unik
$angkatanList = mysqli_query($db, "SELECT DISTINCT angkatan FROM tb_buktiug ORDER BY angkatan ASC");
$tahunList = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktiug ORDER BY tahun_ajaran DESC");

// WHERE dasar
$where = "WHERE (statuspug = 'valid' OR statuspug = 'Cicilan')";
if ($filter_angkatan) $where .= " AND angkatan = '$filter_angkatan'";
if ($filter_tahun) $where .= " AND tahun_ajaran = '$filter_tahun'";

// Query dasar
$sql = "SELECT angkatan, nis, nm_siswa, 
               SUM(jumlah_bayarpug) AS total_bayar 
        FROM tb_buktiug 
        $where 
        AND jumlah_bayarpug IS NOT NULL 
        GROUP BY angkatan, nis, nm_siswa 
        ORDER BY angkatan ASC";

$query = mysqli_query($db, $sql);
$dataSiswa = [];

// Inisialisasi
$totalBayar = 0;
$totalSiswa = 0;
$totalKekurangan = 0;
$jumlahLunas = 0;
$jumlahCicilan = 0;

if (mysqli_num_rows($query) > 0) {
    while ($row = mysqli_fetch_assoc($query)) {
        $angkatan = $row['angkatan'];
        $total_bayar = $row['total_bayar'];
        $nis = $row['nis'];

        $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
        $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
        $rowTarif = mysqli_fetch_assoc($tarifQuery);
        $tarifUG = $rowTarif['uang_gedung'] ?? 0;

        $sisaUG = $tarifUG - $total_bayar;
        if ($sisaUG < 0) $sisaUG = 0;

        // Status
        if ($sisaUG == 0) {
            $status = 'Lunas';
            $jumlahLunas++;
        } else {
            $status = 'Cicilan';
            $jumlahCicilan++;
        }

        // Filter status jika dipilih
        if ($filter_status && $filter_status !== $status) {
            continue;
        }

        // Ambil tanggal terakhir bayar
        $tglQ = mysqli_query($db, "SELECT MAX(tanggal_bayarpug) as last_date FROM tb_buktiug WHERE nis = '$nis'");
        $tglLast = mysqli_fetch_assoc($tglQ)['last_date'] ?? '-';

        $row['tarifUG'] = $tarifUG;
        $row['sisaUG'] = $sisaUG;
        $row['status'] = $status;
        $row['last_date'] = $tglLast;

        $dataSiswa[] = $row;
        $totalBayar += $total_bayar;
        $totalSiswa++;
        $totalKekurangan += $sisaUG;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Uang Gedung</title>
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
            margin-bottom: 20px;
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

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            color: #000000;
            font-weight: 600;
        }

        .table thead {
            background-color: rgb(255, 220, 150);
            color: black;
            font-weight: bold;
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
        .text-success, .text-danger {
            font-weight: bold !important;
        }
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card">
        <div class="card-header-custom">
            <h4><i class="fas fa-chart-bar mr-2"></i> Laporan Pembayaran Uang Gedung</h4>
        </div>
        <div class="card-body">
            <!-- Summary Cards -->
            <div class="summary-cards">
                <div class="summary-card">
                    <i class="fas fa-money-check-alt"></i>
                    <div>
                        <div>Total Nilai Pemasukan</div>
                        <div class="info">Rp. <?= number_format($totalBayar, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-wallet"></i>
                    <div>
                        <div>Total Sisa Tagihan</div>
                        <div class="info">Rp. <?= number_format($totalKekurangan, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-tasks"></i>
                    <div>
                        <div>Total Data Pembayaran</div>
                        <div class="info"><?= number_format($totalSiswa, 0, ',', '.') ?> Data Siswa</div>
                    </div>
                </div>
            </div>
            <!-- Filter Form -->
            <form class="filter-form" method="GET" action="">
                <input type="hidden" name="page" value="laporan_ug">
                <select name="angkatan">
                    <option value="">-- Pilih Angkatan --</option>
                    <?php while($a = mysqli_fetch_assoc($angkatanList)): ?>
                        <option value="<?= $a['angkatan'] ?>" <?= $filter_angkatan === $a['angkatan'] ? 'selected' : '' ?>>
                            <?= $a['angkatan'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <select name="status">
                    <option value="">-- Semua Status --</option>
                    <option value="Lunas" <?= $filter_status === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="Cicilan" <?= $filter_status === 'Cicilan' ? 'selected' : '' ?>>Belum Lunas</option>
                </select>

                <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                <a href="?page=laporan_ug" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
            </form>

            <!-- Tombol Cetak -->

            <div class="mb-3 text-right">
                <a href="cetak_laporan_pug.php?angkatan=<?= $filter_angkatan ?>&tahun=<?= $filter_tahun ?>&status=<?= $filter_status ?>" class="btn btn-success" target="_blank">
                    <i class="fas fa-print"></i><strong> Cetak Laporan</strong>
                </a>
            </div>

            <!-- Tabel -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Angkatan</th>
                            <th>Tarif Pembayaran</th>
                            <th>Total Pembayaran</th>
                            <th>Sisa Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if (count($dataSiswa) > 0):
                        foreach ($dataSiswa as $row):
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>{$row['nis']}</td>";
                            echo "<td>{$row['nm_siswa']}</td>";
                            echo "<td>{$row['angkatan']}</td>";
                            echo "<td>Rp. " . number_format($row['tarifUG'], 0, ',', '.') . "</td>";
                            echo "<td>Rp. " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";

                            echo "<td>";
                            if ($row['sisaUG'] == 0) {
                                echo "<span class='text-success' style='font-weight:bold;'>Lunas</span>";
                            } else {
                                echo "<span class='text-danger' style='font-weight:bold;'>Rp. " . number_format($row['sisaUG'], 0, ',', '.') . "</span>";
                            }
                            echo "</td>";

                            echo "</tr>";
                        endforeach;

                        echo "<tr style='font-weight: bold; background-color: #d4edda; font-size: 15px;'>
                            <td colspan='5' style='text-align:center;'>TOTAL</td>
                            <td>Rp. " . number_format($totalBayar, 0, ',', '.') . "</td>
                            <td>Rp. " . number_format($totalKekurangan, 0, ',', '.') . "</td>
                        </tr>";
                    else:
                        echo "<tr><td colspan='8' class='text-center'>Data tidak ditemukan.</td></tr>";
                    endif;
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>