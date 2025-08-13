<?php
include 'koneksii.php';

$id = $_GET['id'] ?? 0;
$query = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_siswa = '$id'");
$siswa = mysqli_fetch_assoc($query);

if (!$siswa) {
    echo "<div class='alert alert-danger'>Data siswa tidak ditemukan.</div>";
    exit;
}

// Ambil tahun ajaran dari filter, jika tidak pakai tahun siswa
$tahunFilter = $_GET['tahun_ajaran'] ?? $siswa['tahun_ajaran'];

// Ambil tarif SPP berdasarkan tahun ajaran yang dipilih
$tarif = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM tb_tarif WHERE tahun_ajaran = '$tahunFilter'"));
$sppPerBulan = $tarif['spp_bulanan'] ?? 0;

// Ambil tarif Uang Gedung hanya dari tahun ajaran saat siswa masuk (angkatan)
$tahunMasuk = $siswa['angkatan'] . '/' . ($siswa['angkatan'] + 1);
$tarifUGawal = mysqli_fetch_assoc(mysqli_query($db, "SELECT * FROM tb_tarif WHERE tahun_ajaran = '$tahunMasuk'"));
$uangGedung = $tarifUGawal['uang_gedung'] ?? 0;


$bulanList = ['Juli','Agustus','September','Oktober','November','Desember','Januari','Februari','Maret','April','Mei','Juni'];
$tahunFilter = $_GET['tahun_ajaran'] ?? $siswa['tahun_ajaran'];

$riwayatSPP = [];
$qSPP = mysqli_query($db, "SELECT * FROM tb_buktispp WHERE nm_siswa = '{$siswa['nm_siswa']}' AND tahun_ajaran = '$tahunFilter' AND statusspp = 'valid'");
while ($spp = mysqli_fetch_assoc($qSPP)) {
    $riwayatSPP[$spp['bulan_bayarspp']] = $spp;
}

$riwayatUG = mysqli_query($db, "SELECT * FROM tb_buktiug WHERE nm_siswa = '{$siswa['nm_siswa']}' AND (statuspug = 'valid' OR statuspug = 'Cicilan')   ORDER BY tanggal_verifikasi DESC");

$totalUG = 0;
foreach ($riwayatUG as $ug) {
    $totalUG += $ug['jumlah_bayarpug'];
}
$sisaUG = $uangGedung - $totalUG;

function formatRupiah($angka) {
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta charset="utf-8">
    <title>Detail Data Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #dfdfdf;
        }
        .card-header-custom {
            background-color: #ffffff;
            border-bottom: 3px solid #28a745;
            padding: 15px 20px;
        }
        .card-header-custom h4 {
            margin: 0;
            font-weight: 700;
            color: #28a745;
        }
        table.table thead th {
            background-color: #28a745;
            color: #ffffff;
            font-weight: bold;
        }
        table.table tbody td {
            vertical-align: middle;
        }
        .nav-tabs .nav-link.active {
            background-color: #28a745;
            color: white;
            font-weight: bold;
        }
        .nav-tabs .nav-link {
            color: #28a745;
        }
        table.table th,
        table.table td {
            color: #212529;
            font-weight: 400;
            font-size: 15px;
        }
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
<!-- Kembali -->
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb" style="background-color: rgba(0, 0, 0, 0.05); border-radius: 5px; padding: 10px 15px; margin-bottom: 0;">
        <li class="breadcrumb-item">
          <a href="admin.php?page=data_siswa" class="text-success" style="font-weight: bold;"></i> Data Siswa
          </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page" style="font-weight: bold;">
          Detail Siswa
        </li>
      </ol>
    </nav>
    
    <!-- Data -->
    <div class="card shadow mb-4">
        <div class="card-header-custom">
            <h4><i class="fas fa-user-graduate mr-2"></i>Detail Siswa</h4>
        </div>
        <div class="card-body">

            <table class="table table-striped table-sm mb-0">
                <tr><td><strong>NIS</strong></td><td><?= $siswa['nis'] ?></td></tr>
                <tr><td><strong>Nama Siswa</strong></td><td><?= $siswa['nm_siswa'] ?></td></tr>
                <tr><td><strong>Kelas</strong></td><td><?= $siswa['kelas'] ?></td></tr>
                <tr><td><strong>Angkatan</strong></td><td><?= $siswa['angkatan'] ?></td></tr>
                <tr><td><strong>Tahun Ajaran</strong></td><td><?= $siswa['tahun_ajaran'] ?></td></tr>
                <tr><td><strong>Nama Wali Siswa</strong></td><td><?= $siswa['nm_walisiswa'] ?></td></tr>
                <tr><td><strong>Status</strong></td><td><?= ucfirst($siswa['status']) ?></td></tr>
            </table>
        </div>
    </div>

    <!-- TAB NAVIGASI -->
    <ul class="nav nav-tabs mb-3" id="tabPembayaran">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#riwayatSPP">SPP Bulanan</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#riwayatUG">Uang Gedung</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- TAB SPP -->
        <div class="tab-pane fade show active" id="riwayatSPP">
            <div class="card shadow mb-4">
                <div class="card-header-custom">
                    <h4><i class="fas fa-coins mr-2"></i>Riwayat Pembayaran SPP</h4>
                </div>
                <div class="d-flex align-items-center mt-3 px-4">
                    <label for="filterTahun" class="mr-2 font-weight-bold mb-0">Tahun Ajaran :</label>
                    <select id="filterTahun" class="form-control" style="width: auto;">
                        <option value="">--Pilih Tahun--</option>
                        <?php
                        $angkatan = (int)$siswa['angkatan'];
                        $tahunAjaranList = [];

                        // Tahun ajaran dari angkatan (3 tahun normal)
                        for ($i = 0; $i < 3; $i++) {
                            $thn1 = $angkatan + $i;
                            $thn2 = $thn1 + 1;
                            $tahunAjaranList[] = "$thn1/$thn2";
                        }

                        // Tahun ajaran dari data pembayaran SPP siswa (real case bisa 4-5 tahun)
                        $qTahunSPP = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp WHERE nm_siswa = '{$siswa['nm_siswa']}'");
                        while ($row = mysqli_fetch_assoc($qTahunSPP)) {
                            $tahunAjaranList[] = $row['tahun_ajaran'];
                        }

                        // Hapus duplikat & urutkan
                        $tahunAjaranList = array_unique($tahunAjaranList);
                        sort($tahunAjaranList);

                        $tahunTarif = [];
                        $qTarif = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_tarif");
                        while ($row = mysqli_fetch_assoc($qTarif)) {
                            $tahunTarif[] = $row['tahun_ajaran'];
                        }

                        foreach ($tahunAjaranList as $tahun) {
                            if (in_array($tahun, $tahunTarif)) {
                                $selected = ($tahun == ($_GET['tahun_ajaran'] ?? '')) ? 'selected' : '';
                                echo "<option value='$tahun' $selected>$tahun</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                    <div class="table-responsive p-4">
                      <table class="table table-bordered table-hover table-striped">
                        <thead class="text-center">
                          <tr>
                            <th>No</th>
                            <th>Bulan</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $totalSPP = $totalTunggakan = 0;
                            foreach ($bulanList as $bln):
                                if (isset($riwayatSPP[$bln])):
                                    $spp = $riwayatSPP[$bln];
                                    $totalSPP += $spp['jumlah_bayarspp'];
                            ?>
                            <tr>
                              <td class="text-center"><?= $no++ ?></td>
                              <td><?= $bln ?></td>
                              <td><?= $spp['tahun_ajaran'] ?></td>
                              <td><?= $spp['tanggal_bayarspp'] ?></td>
                              <td><?= $spp['metode_bayarspp'] ?></td>
                              <td><?= formatRupiah($spp['jumlah_bayarspp']) ?></td>
                              <td><span class="badge badge-success">Lunas</span></td>
                            </tr>
                            <?php else: $totalTunggakan += $sppPerBulan; ?>
                            <tr>
                              <td class="text-center"><?= $no++ ?></td>
                              <td><?= $bln ?></td>
                              <td class="text-center">-</td>
                              <td class="text-center">-</td>
                              <td class="text-center">-</td>
                              <td><?= formatRupiah($sppPerBulan) ?></td>
                              <td><span class="badge badge-danger">Belum Bayar</span></td>
                            </tr>
                            <?php endif; endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-success font-weight-bold">
                                <td colspan="5"><strong>Total Dibayar</strong></td>
                                <td colspan="5"><strong><?= formatRupiah($totalSPP) ?></strong></td>
                            </tr>
                            <tr class="table-danger font-weight-bold">
                                <td colspan="5"><strong>Total Tunggakan</strong></td>
                                <td colspan="5"><strong>
                                <?= $totalTunggakan > 0 ? formatRupiah($totalTunggakan) : 'Tidak Ada Tunggakan' ?>
                                    </strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB UANG GEDUNG -->
        <div class="tab-pane fade" id="riwayatUG">
            <div class="card shadow mb-4">
                <div class="card-header-custom">
                    <h4><i class="fas fa-university mr-2"></i>Riwayat Pembayaran Uang Gedung</h4>
                </div>
                    <div class="table-responsive p-4">
                      <table class="table table-bordered table-hover table-striped">
                        <thead class="text-center">
                          <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        mysqli_data_seek($riwayatUG, 0);
                        while ($ug = mysqli_fetch_assoc($riwayatUG)):
                        ?>
                        <tr>
                          <td class="text-center"><?= $no++ ?></td>
                          <td><?= $ug['tanggal_bayarpug'] ?></td>
                          <td><?= $ug['metode_bayarpug'] ?></td>
                          <td><?= formatRupiah($ug['jumlah_bayarpug']) ?></td>
                        <td>
                          <?php
                            $status = strtolower($ug['statuspug']);
                            if ($status == 'valid') {
                                echo '<span class="badge badge-success">Lunas</span>';
                            } elseif ($status == 'cicilan') {
                                echo '<span class="badge badge-info">Cicilan</span>';
                            } else {
                                echo '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
                            }
                          ?>
                        </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($no == 1): ?>
                        <tr><td colspan="6" class="text-center text-muted">Belum ada pembayaran uang gedung.</td></tr>
                        <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-success font-weight-bold">
                                <td colspan="3"><strong>Total Dibayar</strong></td>
                                <td colspan="3"><strong><?= formatRupiah($totalUG) ?></strong></td>
                            </tr>
                            <tr class="table-danger font-weight-bold">
                                <td colspan="3"><strong>Sisa Tagihan</strong></td>
                                <td colspan="3"><strong>
                                    <?= $sisaUG > 0 ? formatRupiah($sisaUG) : 'Lunas' ?>
                                </strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('filterTahun').addEventListener('change', function () {
        let tahun = this.value;
        const url = new URL(window.location.href);
        if (tahun !== '') {
            url.searchParams.set('tahun_ajaran', tahun);
        } else {
            url.searchParams.delete('tahun_ajaran');
        }
        window.location.replace(url.toString());
    });
</script>

</body>
</html>