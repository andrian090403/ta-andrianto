<?php 
include "koneksii.php";
include "fungsi_terbilang.php";

$id_buktiug = $_GET['id'];

$sql = "SELECT * FROM tb_buktiug WHERE id_buktiug = '$id_buktiug'";
$query = mysqli_query($db, $sql);
$data = mysqli_fetch_array($query);

if ($data) {
    $id_kwitansi = "KW-UG-" . date("Y") . sprintf("%06d", (int)$data['id_buktiug']);
    $nis = $data['nis'];
    $nm_wali = $data['nm_walisiswa'];
    $nm_siswa = $data['nm_siswa'];
    $kelas = $data['kelas'];
    $angkatan = $data['angkatan'];
    $tahun_ajaran = $data['tahun_ajaran'];
    $tanggal = date("d/m/Y", strtotime($data['tanggal_bayarpug']));
    $jumlah = number_format($data['jumlah_bayarpug'], 0, ',', '.');
    $jumlah_terbilang = ucwords(trim(terbilang((int)$data['jumlah_bayarpug'])) . " Rupiah");
    $metode = $data['metode_bayarpug'];
    $catatan = !empty(trim($data['catatan'])) ? $data['catatan'] : '-';
    $status_raw = strtolower($data['statuspug']);
    $status = ($status_raw == 'valid') ? 'Lunas' : ucfirst($status_raw);
    $current_date = "Cirebon, " . date("d") . " " . bulanIndo(date("m")) . " " . date("Y");
    ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi Uang Gedung</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; }
        .receipt { 
            border: 1px solid #000; 
            padding: 20px; 
            max-width: 900px; 
            margin: 50px auto; 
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
            width: 100px;
            height: auto;
        }
        .kop h2 {
            margin: 0;
            font-size: 22px;
        }
        .kop h3 {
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
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 20px;
        }
        .info-kiri, .info-kanan {
            width: 48%;
        }
        .info p {
            margin: 5px 0;
            display: flex;
            align-items: baseline;
        }
        .label {
            width: 130px;
            font-weight: bold;
        }
        .separator {
            width: 10px;
            text-align: center;
        }
        .value {
            flex: 1;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table.data, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-style: italic;
        }
        .terbilang {
            margin-top: 20px;
            font-style: italic;
            font-size: 14px;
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
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</head>
<body>

<div class="receipt">
    <div class="watermark">KWITANSI PEMBAYARAN</div>

    <div class="kop">
        <img src="img/LOGOAB1.png" alt="Logo">
        <h2>Kwitansi Pembayaran Uang Gedung</h2>
        <h3>Lembaga Pendidikan SMP Al Bahjah Buyut</h3>
        <div class="line"></div>
    </div>

    <div class="info">
        <div class="info-kiri">
            <p><span class="label">ID Kwitansi</span><span class="separator">:</span><span class="value"><?= $id_kwitansi; ?></span></p>
            <p><span class="label">NIS</span><span class="separator">:</span><span class="value"><?= $nis; ?></span></p>
            <p><span class="label">Nama Wali</span><span class="separator">:</span><span class="value"><?= $nm_wali; ?></span></p>
            <p><span class="label">Nama Siswa</span><span class="separator">:</span><span class="value"><?= $nm_siswa; ?></span></p>
        </div>
        <div class="info-kanan">
            <p><span class="label">Kelas</span><span class="separator">:</span><span class="value"><?= $kelas; ?></span></p>
            <p><span class="label">Angkatan</span><span class="separator">:</span><span class="value"><?= $angkatan; ?></span></p>
            <p><span class="label">Tahun Ajaran</span><span class="separator">:</span><span class="value"><?= $tahun_ajaran; ?></span></p>
            <p><span class="label">Tanggal Bayar</span><span class="separator">:</span><span class="value"><?= $tanggal; ?></span></p>
        </div>
    </div>

    <table class="data">
        <tr>
            <th>Keterangan</th>
            <th>Metode Bayar</th>
            <th>Jumlah</th>
            <th>Catatan</th>
            <th>Status</th>
        </tr>
        <tr>
            <td>Pembayaran Uang Gedung</td>
            <td><?= $metode; ?></td>
            <td>Rp. <?= $jumlah; ?></td>
            <td><?= $catatan; ?></td>
            <td><?= $status; ?></td>
        </tr>
        <tr>
            <td colspan="4"><strong><em>Terbilang: </em></strong><em><?= $jumlah_terbilang; ?></em></td>
        </tr>
    </table>

    <div class="footer">
        <p><?= $current_date; ?></p>
        <br>
        <p>___________________</p>
        <p><strong>Bendahara</strong></p>
    </div>
</div>

</body>
</html>

<?php
}

function bulanIndo($bln) {
    $bulan = [
        "01" => "Januari", "02" => "Februari", "03" => "Maret",
        "04" => "April", "05" => "Mei", "06" => "Juni",
        "07" => "Juli", "08" => "Agustus", "09" => "September",
        "10" => "Oktober", "11" => "November", "12" => "Desember"
    ];
    return $bulan[$bln];
}
?>