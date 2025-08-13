<?php
include "koneksii.php";
include "fungsi_terbilang.php";

// Ambil filter dari URL
$filter_angkatan = $_GET['angkatan'] ?? '';
$filter_status = $_GET['status'] ?? '';

// WHERE clause yang sama dengan laporan utama
$where = "WHERE (statuspug = 'valid' OR statuspug = 'Cicilan')";
if ($filter_angkatan) $where .= " AND angkatan = '$filter_angkatan'";

// Query yang sama dengan laporan utama - GROUP BY untuk menghitung total per siswa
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
        
        // Hitung tarif berdasarkan angkatan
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
        
        // Ambil data kelas dari salah satu record siswa tersebut
        $kelasQuery = mysqli_query($db, "SELECT kelas FROM tb_buktiug WHERE nis = '$nis' LIMIT 1");
        $kelasRow = mysqli_fetch_assoc($kelasQuery);
        
        $row['kelas'] = $kelasRow['kelas'] ?? '-';
        $row['tarifUG'] = $tarifUG;
        $row['sisaUG'] = $sisaUG;
        $row['status'] = $status;
        
        $dataSiswa[] = $row;
        $totalBayar += $total_bayar;
        $totalSiswa++;
        $totalKekurangan += $sisaUG;
    }
}

$tanggalCetak = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");
$terbilang = ucwords(terbilang($totalBayar)) . " Rupiah";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Uang Gedung</title>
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
        .summary-info {
            background-color: #f8f9fa;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .summary-info p {
            margin: 5px 0;
            font-weight: bold;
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
        .text-center { text-align: center; }
        .text-success { color: #28a745; font-weight: bold; }
        .text-danger { color: #dc3545; font-weight: bold; }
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
        <h2>Laporan Pembayaran Uang Gedung</h2>
        <h3>Lembaga Pendidikan SMP Al Bahjah Buyut</h3>
        <h5>Jl. Revolusi No. 45 Ds. Buyut Blok Sitempel Kec. Gunung Jati Kab. Cirebon 45151</h5>
        <div class="line"></div>
    </div>
    
    <div class="info">
        <p><span style="display:inline-block; width:120px; font-weight:bold;">Angkatan</span>: <?= $filter_angkatan ?: 'Semua Angkatan' ?></p>
    <?php
    $label_status = 'Semua Status';
    if ($filter_status === 'Lunas') {
        $label_status = 'Lunas';
    } elseif ($filter_status) {
        $label_status = 'Belum Lunas';
    }
    ?>
    <p><span style="display:inline-block; width:120px; font-weight:bold;">Status</span>: <?= $label_status ?></p>
    </div>
    
    <table>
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
            <?php if (count($dataSiswa) > 0): ?>
                <?php $no = 1; foreach ($dataSiswa as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= $row['nis'] ?></td>
                        <td><?= $row['nm_siswa'] ?></td>
                        <td class="text-center"><?= $row['angkatan'] ?></td>
                        <td>Rp. <?= number_format($row['tarifUG'], 0, ',', '.') ?></td>
                        <td>Rp. <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($row['sisaUG'] == 0): ?>
                                <span class="text-success">Lunas</span>
                            <?php else: ?>
                                <span class="text-danger">Rp. <?= number_format($row['sisaUG'], 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center">Tidak ada data ditemukan</td></tr>
            <?php endif; ?>
        </tbody>
        
        <?php if ($totalBayar > 0): ?>
        <tfoot>
            <tr style="font-weight: bold;">
                <td colspan="5" class="text-center">TOTAL</td>
                <td>Rp. <?= number_format($totalBayar, 0, ',', '.') ?></td>
                <td>Rp. <?= number_format($totalKekurangan, 0, ',', '.') ?></td>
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