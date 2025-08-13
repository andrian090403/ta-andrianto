<?php
include "koneksii.php";

// Ambil nilai filter
$filter_angkatan = $_GET['angkatan'] ?? '';
$filter_tahun = $_GET['tahun_ajaran'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';
$filter_kelas = $_GET['kelas'] ?? '';

$where = "WHERE statusspp = 'valid'";
if ($filter_angkatan) $where .= " AND angkatan = '$filter_angkatan'";
if ($filter_tahun) $where .= " AND tahun_ajaran = '$filter_tahun'";
if ($filter_bulan) $where .= " AND bulan_bayarspp = '$filter_bulan'";
if ($filter_kelas) $where .= " AND kelas = '$filter_kelas'";

// Ambil data dropdown unik
$angkatanList = mysqli_query($db, "SELECT DISTINCT angkatan FROM tb_buktispp ORDER BY angkatan ASC");
$tahunList = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp ORDER BY tahun_ajaran DESC");
$kelasList = mysqli_query($db, "SELECT DISTINCT kelas FROM tb_buktispp ORDER BY kelas ASC");
$bulanList = ['Juli','Agustus','September','Oktober','November','Desember','Januari','Februari','Maret','April','Mei','Juni'];

// Query total pemasukan & transaksi setelah where sudah didefinisikan
$totalQuery = mysqli_query($db, "SELECT SUM(jumlah_bayarspp) AS total, COUNT(*) AS transaksi FROM tb_buktispp $where");
$summary = mysqli_fetch_assoc($totalQuery);
$totalPemasukan = $summary['total'] ?? 0;
$totalTransaksi = $summary['transaksi'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan SPP</title>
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
            background-color: rgb(255, 252, 98);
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
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card">
        <div class="card-header-custom">
            <h4><i class="fas fa-chart-line mr-2"></i> Laporan SPP Bulanan</h4>
        </div>
        <div class="card-body">

            <div class="summary-cards">
                <div class="summary-card">
                    <i class="fas fa-calendar-check"></i>
                    <div>
                        <div>Total Nilai Pemasukan</div>
                        <div class="info">Rp. <?= number_format($totalPemasukan, 0, ',', '.') ?></div>
                    </div>
                </div>
                <div class="summary-card">
                    <i class="fas fa-tasks"></i>
                    <div>
                        <div>Total Data Pembayaran</div>
                        <div class="info"><?= number_format($totalTransaksi, 0, ',', '.') ?> Data Pembayaran</div>
                    </div>
                </div>
            </div>

            <form class="filter-form" method="GET" action="">
                <input type="hidden" name="page" value="laporan_spp">
                <select name="angkatan">
                    <option value="">-- Pilih Angkatan --</option>
                    <?php while($a = mysqli_fetch_assoc($angkatanList)): ?>
                        <option value="<?= $a['angkatan'] ?>" <?= $filter_angkatan === $a['angkatan'] ? 'selected' : '' ?>>
                            <?= $a['angkatan'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <select name="tahun_ajaran">
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    <?php while($t = mysqli_fetch_assoc($tahunList)): ?>
                        <option value="<?= $t['tahun_ajaran'] ?>" <?= $filter_tahun === $t['tahun_ajaran'] ? 'selected' : '' ?>>
                            <?= $t['tahun_ajaran'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <select name="bulan">
                    <option value="">-- Pilih Bulan --</option>
                    <?php foreach($bulanList as $b): ?>
                        <option value="<?= $b ?>" <?= $filter_bulan === $b ? 'selected' : '' ?>><?= $b ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="kelas">
                    <option value="">-- Pilih Kelas --</option>
                    <?php while($k = mysqli_fetch_assoc($kelasList)): ?>
                        <option value="<?= $k['kelas'] ?>" <?= $filter_kelas === $k['kelas'] ? 'selected' : '' ?>>
                            <?= $k['kelas'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                <a href="?page=laporan_spp" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
            </form>

            <div class="mb-3 text-right">
                <a href="cetak_laporan_spp.php?angkatan=<?= $filter_angkatan ?>&tahun=<?= $filter_tahun ?>&bulan=<?= $filter_bulan ?>&kelas=<?= $filter_kelas ?>" class="btn btn-success" target="_blank">
                    <i class="fas fa-print"></i><strong> Cetak Laporan</strong>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Angkatan</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal Bayar</th>
                            <th>Bulan</th>
                            <th>Jumlah Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = "SELECT * FROM tb_buktispp $where ORDER BY tahun_ajaran DESC, angkatan ASC, FIELD(bulan_bayarspp, 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember')";
                        $query = mysqli_query($db, $sql);
                        $total_semua = 0;
                        if (mysqli_num_rows($query) > 0):
                            while ($row = mysqli_fetch_assoc($query)) {
                                $total_semua += $row['jumlah_bayarspp'];
                                echo "<tr>
                                    <td>" . $no++ . "</td>
                                    <td>{$row['nis']}</td>
                                    <td>{$row['nm_siswa']}</td>
                                    <td>{$row['kelas']}</td>
                                    <td>{$row['angkatan']}</td>
                                    <td>{$row['tahun_ajaran']}</td>
                                    <td>{$row['tanggal_bayarspp']}</td>
                                    <td>{$row['bulan_bayarspp']}</td>
                                    <td>Rp. " . number_format($row['jumlah_bayarspp'], 0, ',', '.') . "</td>
                                </tr>";
                            }
                        else:
                            echo "<tr><td colspan='10' class='text-center'>Data tidak ditemukan.</td></tr>";
                        endif;
                        ?>
                    </tbody>
                    <?php if ($total_semua > 0): ?>
                    <tfoot style="background-color: #d4edda; font-weight: bold;">
                        <tr>
                            <td colspan='8' style='text-align:center;'>Total Pemasukan</td>
                            <td>Rp. <?= number_format($total_semua, 0, ',', '.') ?></td>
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