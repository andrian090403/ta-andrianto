<?php
include "koneksii.php";
include "fungsi_terbilang.php";

// Ambil filter dari URL
$angkatan = $_GET['angkatan'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$kelas = $_GET['kelas'] ?? '';

$where = "WHERE statusspp = 'valid'";
if ($angkatan) $where .= " AND angkatan = '$angkatan'";
if ($tahun) $where .= " AND tahun_ajaran = '$tahun'";
if ($bulan) $where .= " AND bulan_bayarspp = '$bulan'";
if ($kelas) $where .= " AND kelas = '$kelas'";

// Ambil data
$query = mysqli_query($db, "SELECT * FROM tb_buktispp $where ORDER BY tanggal_bayarspp ASC");
$dataList = [];
$total = 0;
while ($data = mysqli_fetch_assoc($query)) {
    $dataList[] = $data;
    $total += $data['jumlah_bayarspp'];
}

$tanggalCetak = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");
$terbilang = ucwords(terbilang($total)) . " Rupiah";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan SPP Bulanan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; }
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
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-style: italic;
        }
        .terbilang {
            margin-top: 20px;
            font-style: italic;
            font-weight: bold;
        }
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
        @media print {
            body { margin: 0; padding: 0; }
        }
    </style>
    <script>window.onload = function() { window.print(); };</script>
</head>
<body>

<div class="receipt">
    <div class="watermark">LAPORAN PEMBAYARAN</div>

    <div class="kop">
        <img src="img/LOGOAB1.png" alt="Logo">
        <h2>Laporan Pembayaran SPP Bulanan</h2>
        <h3>Lembaga Pendidikan SMP Al Bahjah Buyut</h3>
        <h5>Jl. Revolusi No. 45 Ds. Buyut Blok Sitempel Kec. Gunung Jati Kab. Cirebon 45151</h5>                          
        <div class="line"></div>
    </div>

<div class="info">
    <p>
        <span style="display:inline-block; width:120px; font-weight:bold;">Periode</span>: 
        <?= $bulan ? $bulan . ', ' : '' ?>
        <?= $tahun ? $tahun : 'Semua Tahun' ?>
    </p>
    <p>
        <span style="display:inline-block; width:120px; font-weight:bold;">Angkatan</span>: 
        <?= $angkatan ?: 'Semua Angkatan' ?>
    </p>
    <p>
        <span style="display:inline-block; width:120px; font-weight:bold;">Kelas</span>: 
        <?= $kelas ?: 'Semua Kelas' ?>
    </p>
</div>

    <table>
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
            <?php if (count($dataList) > 0): ?>
                <?php $no = 1; foreach ($dataList as $d): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['nis'] ?></td>
                        <td><?= $d['nm_siswa'] ?></td>
                        <td><?= $d['kelas'] ?></td>
                        <td><?= $d['angkatan'] ?></td>
                        <td><?= $d['tahun_ajaran'] ?></td>
                        <td><?= $d['tanggal_bayarspp'] ?></td>
                        <td><?= $d['bulan_bayarspp'] ?></td>
                        <td>Rp. <?= number_format($d['jumlah_bayarspp'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="9" style="text-align:center;">Tidak ada data ditemukan</td></tr>
            <?php endif; ?>
        </tbody>
        <?php if ($total > 0): ?>
        <tfoot>
            <tr>
                <td colspan="8" style="text-align:center;"><strong>Total Pemasukan</strong></td>
                <td><strong>Rp. <?= number_format($total, 0, ',', '.') ?></strong></td>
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