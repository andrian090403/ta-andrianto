<?php
include 'koneksii.php';
include "fungsi_terbilang.php";

// Ambil semua filter
$filter_angkatan = $_GET['angkatan'] ?? '';
$filter_tahun    = $_GET['tahun_ajaran'] ?? '';
$filter_kelas    = $_GET['kelas'] ?? '';
$filter_status   = $_GET['status'] ?? ''; // Tambahan: filter status lunas/belum

// Ambil tarif SPP berdasarkan tahun ajaran
$tarifSPP = [];
$tarifQuery = mysqli_query($db, "SELECT * FROM tb_tarif");
while ($row = mysqli_fetch_assoc($tarifQuery)) {
    $tarifSPP[$row['tahun_ajaran']] = $row['spp_bulanan'];
}

// Query siswa
$where = "WHERE statusspp = 'valid'";
if ($filter_angkatan) $where .= " AND angkatan = '$filter_angkatan'";
if ($filter_kelas)    $where .= " AND kelas = '$filter_kelas'";
if ($filter_tahun)    $where .= " AND tahun_ajaran = '$filter_tahun'";

$querySiswa = mysqli_query($db, "
    SELECT DISTINCT nis, nm_siswa, kelas, angkatan, tahun_ajaran
    FROM tb_buktispp 
    $where
    ORDER BY angkatan DESC, tahun_ajaran ASC, kelas ASC
");

$bulanList = ['Juli','Agustus','September','Oktober','November','Desember',
              'Januari','Februari','Maret','April','Mei','Juni'];

$totalTunggakanSemua = 0;
$tanggalCetak = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Tunggakan SPP</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; }
        .receipt {
            border: 1px solid #000;
            padding: 30px;
            max-width: 1500px;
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
        .kop h2, .kop h3, .kop h5 {
            margin: 5px 0;
        }
        .line {
            border-top: 2px solid #000;
            margin-top: 5px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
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
    <div class="watermark">LAPORAN TUNGGAKAN</div>

    <div class="kop">
        <img src="img/LOGOAB1.png" alt="Logo">
        <h2>Laporan Tunggakan SPP</h2>
        <h3>Lembaga Pendidikan SMP Al Bahjah Buyut</h3>
        <h5>Jl. Revolusi No. 45 Ds. Buyut Blok Sitempel Kec. Gunung Jati Kab. Cirebon 45151</h5>                          
        <div class="line"></div>
    </div>

    <div class="info">
        <p><span style="display:inline-block; width:120px; font-weight:bold;">Tahun Ajaran</span>: <?= $filter_tahun ?: 'Semua Tahun' ?></p>
        <p><span style="display:inline-block; width:120px; font-weight:bold;">Angkatan</span>: <?= $filter_angkatan ?: 'Semua Angkatan' ?></p>
        <p><span style="display:inline-block; width:120px; font-weight:bold;">Kelas</span>: <?= $filter_kelas ?: 'Semua Kelas' ?></p>
        <p><span style="display:inline-block; width:120px; font-weight:bold;">Status</span>: <?= $filter_status ? ucfirst($filter_status) : 'Semua Status' ?></p>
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
                <?php foreach ($bulanList as $bln): ?>
                    <th><?= substr($bln, 0, 3) ?></th>
                <?php endforeach; ?>
                <th>Total Bulan</th>
                <th>Per Bulan</th>
                <th>Total Tunggakan</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no = 1;
        while ($siswa = mysqli_fetch_assoc($querySiswa)) {
            $nis = $siswa['nis'];
            $nama = $siswa['nm_siswa'];
            $kelas = $siswa['kelas'];
            $angkatan = $siswa['angkatan'];
            $tahun_ajaran = $siswa['tahun_ajaran'];

            if (!isset($tarifSPP[$tahun_ajaran])) continue;

            $sppPerBulan = $tarifSPP[$tahun_ajaran];

            // Ambil riwayat bayar
            $riwayatQuery = mysqli_query($db, "
                SELECT bulan_bayarspp FROM tb_buktispp 
                WHERE nis = '$nis' AND tahun_ajaran = '$tahun_ajaran' AND statusspp = 'valid'
            ");
            $riwayatBayar = [];
            while ($r = mysqli_fetch_assoc($riwayatQuery)) {
                $riwayatBayar[$r['bulan_bayarspp']] = true;
            }

            // Hitung tunggakan
            $tunggakanBulan = 0;
            foreach ($bulanList as $bulan) {
                if (!isset($riwayatBayar[$bulan])) {
                    $tunggakanBulan++;
                }
            }

            // Filter berdasarkan status
            if ($filter_status === 'lunas' && $tunggakanBulan > 0) continue;
            if ($filter_status === 'belum lunas' && $tunggakanBulan == 0) continue;

            $total = $tunggakanBulan * $sppPerBulan;
            $totalTunggakanSemua += $total;

            echo "<tr>";
            echo "<td>{$no}</td>";
            echo "<td style='text-align:left;'>{$nis}</td>";
            echo "<td style='text-align:left;'>{$nama}</td>";
            echo "<td>{$kelas}</td>";
            echo "<td>{$angkatan}</td>";
            echo "<td>{$tahun_ajaran}</td>";

            foreach ($bulanList as $bulan) {
                echo isset($riwayatBayar[$bulan]) ? "<td>&#10004;</td>" : "<td>-</td>";
            }

            if ($tunggakanBulan == 0) {
                echo "<td class='text-center text-success'>&#10004;</td>";
            } else {
                echo "<td class='text-center'>{$tunggakanBulan}</td>";
            }
            echo "<td style='text-align: left;'>Rp. " . number_format($sppPerBulan, 0, ',', '.') . "</td>";
            if ($total == 0) {
                echo "<td <td style='text-align: left;' class= font-weight-bold>Lunas</td>";
            } else {
                echo "<td style='text-align: left;' class='text-danger font-weight-bold'>Rp. " . number_format($total, 0, ',', '.') . "</td>";
            }
            echo "</tr>";

            $no++;
        }
        ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="<?= 8 + count($bulanList) ?>" style="text-align:center;"><strong>Total Keseluruhan Tunggakan</strong></td>
                <td><strong>Rp. <?= number_format($totalTunggakanSemua, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="terbilang">
        Terbilang: <?= ucwords(terbilang($totalTunggakanSemua)) ?> Rupiah
    </div>

    <div class="footer">
        <p><?= $tanggalCetak ?></p><br>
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