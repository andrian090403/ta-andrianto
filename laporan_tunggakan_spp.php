<?php
include 'koneksii.php';

// Ambil filter dari GET
$filter_angkatan = $_GET['angkatan'] ?? '';
$filter_tahun = $_GET['tahun_ajaran'] ?? '';
$filter_kelas = $_GET['kelas'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Ambil semua tarif dan simpan dalam array berdasarkan tahun ajaran
$tarifSPP = [];
$tarifQuery = mysqli_query($db, "SELECT * FROM tb_tarif");
while ($row = mysqli_fetch_assoc($tarifQuery)) {
    $tarifSPP[$row['tahun_ajaran']] = $row['spp_bulanan'];
}

// ✅ PERBAIKAN: Ambil kombinasi unik siswa + tahun ajaran untuk menghindari duplikasi
$where = "WHERE statusspp = 'valid'";
if ($filter_angkatan) $where .= " AND angkatan = '$filter_angkatan'";
if ($filter_kelas) $where .= " AND kelas = '$filter_kelas'";
if ($filter_tahun) $where .= " AND tahun_ajaran = '$filter_tahun'";

$querySiswa = mysqli_query($db, "
    SELECT DISTINCT nis, nm_siswa, kelas, angkatan, tahun_ajaran
    FROM tb_buktispp 
    $where
    ORDER BY angkatan DESC, tahun_ajaran ASC, kelas ASC
");

// Daftar bulan
$bulanList = ['Juli','Agustus','September','Oktober','November','Desember',
              'Januari','Februari','Maret','April','Mei','Juni'];

// ✅ PERBAIKAN: Hitung total tunggakan dan bulan menunggak SEBELUM tampilan
$totalTunggakanSemua = 0;
$totalBulanTunggak = 0;

// Array untuk menyimpan data siswa setelah filter
$dataSiswa = [];

// Proses data siswa dan filter
while ($siswa = mysqli_fetch_assoc($querySiswa)) {
    $nis = $siswa['nis'];
    $nama = $siswa['nm_siswa'];
    $kelas = $siswa['kelas'];
    $angkatan = $siswa['angkatan'];
    $tahun_ajaran = $siswa['tahun_ajaran'];

    if (!isset($tarifSPP[$tahun_ajaran])) continue;

    // Ambil bulan yang sudah dibayar untuk siswa + tahun ajaran ini
    $riwayatQuery = mysqli_query($db, "
        SELECT bulan_bayarspp 
        FROM tb_buktispp 
        WHERE nis = '$nis' AND tahun_ajaran = '$tahun_ajaran' AND statusspp = 'valid'
    ");
    $riwayatBayar = [];
    while ($r = mysqli_fetch_assoc($riwayatQuery)) {
        $riwayatBayar[$r['bulan_bayarspp']] = true;
    }

    $tunggakanBulan = 0;
    foreach ($bulanList as $bulan) {
        if (!isset($riwayatBayar[$bulan])) {
            $tunggakanBulan++;
        }
    }

    // ✅ Filter berdasarkan status lunas/belum lunas
    if ($filter_status === 'lunas' && $tunggakanBulan > 0) continue;
    if ($filter_status === 'belum lunas' && $tunggakanBulan == 0) continue;

    $sppPerBulan = $tarifSPP[$tahun_ajaran] ?? 0;
    $total = $tunggakanBulan * $sppPerBulan;
    
    // Simpan data siswa ke array
    $siswa['riwayatBayar'] = $riwayatBayar;
    $siswa['tunggakanBulan'] = $tunggakanBulan;
    $siswa['sppPerBulan'] = $sppPerBulan;
    $siswa['totalTunggakan'] = $total;
    $dataSiswa[] = $siswa;
    
    // Hitung total
    $totalBulanTunggak += $tunggakanBulan;
    $totalTunggakanSemua += $total;
}

// List data untuk dropdown filter
$angkatanList = mysqli_query($db, "SELECT DISTINCT angkatan FROM tb_buktispp ORDER BY angkatan DESC");
$tahunList    = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp ORDER BY tahun_ajaran DESC");
$kelasList    = mysqli_query($db, "SELECT DISTINCT kelas FROM tb_buktispp ORDER BY kelas ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rekap Tunggakan SPP</title>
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
            background-color: rgba(255, 205, 177, 1);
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
            font-size: 15px;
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

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
  <div class="card">
    <div class="card-header-custom">
      <h4><i class="fas fa-chart-line mr-2"></i> Laporan Rekap Tunggakan SPP</h4>
    </div>
    <div class="card-body">

      <!-- Summary Cards -->
      <div class="summary-cards">
        <div class="summary-card">
          <i class="fas fa-money-bill-wave"></i>
          <div>
            <div>Total Nilai Tunggakan</div>
            <div class="info">Rp. <?= number_format($totalTunggakanSemua, 0, ',', '.') ?></div>
          </div>
        </div>
        <div class="summary-card">
          <i class="fas fa-calendar-times"></i>
          <div>
            <div>Total Bulan Menunggak</div>
            <div class="info"><?= $totalBulanTunggak ?> Bulan</div>
          </div>
        </div>
      </div>

      <!-- Form Filter -->
      <form class="filter-form" method="GET" action=""><input type="hidden" name="page" value="laporan_tunggakan_spp">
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

        <select name="kelas">
          <option value="">-- Pilih Kelas --</option>
          <?php while($k = mysqli_fetch_assoc($kelasList)): ?>
            <option value="<?= $k['kelas'] ?>" <?= $filter_kelas === $k['kelas'] ? 'selected' : '' ?>>
              <?= $k['kelas'] ?>
            </option>
          <?php endwhile; ?>
        </select>

        <select name="status">
          <option value="">-- Pilih Status --</option>
          <option value="lunas" <?= $filter_status === 'lunas' ? 'selected' : '' ?>>Lunas</option>
          <option value="belum lunas" <?= $filter_status === 'belum lunas' ? 'selected' : '' ?>>Belum Lunas</option>
        </select>

        <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
        <a href="?page=laporan_tunggakan_spp" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
      </form>

      <!-- Tombol Cetak -->
      <div class="mb-3 text-right">
        <a href="cetak_laporan_tunggakan.php?angkatan=<?= $filter_angkatan ?>&tahun_ajaran=<?= $filter_tahun ?>&kelas=<?= $filter_kelas ?>&status=<?= $filter_status ?>" class="btn btn-success" target="_blank">
          <i class="fas fa-print"></i><strong> Cetak Laporan</strong>
        </a>
      </div>

      <!-- Tabel Tunggakan -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="text-center">
            <tr>
              <th>No</th>
              <th>NIS</th>
              <th style="width: 160px;">Nama Siswa</th>
              <th>Kelas</th>
              <th>Angkatan</th>
              <th style="width: 80px;">Tahun Ajaran</th>
              <?php foreach ($bulanList as $bln): ?>
                <th style="width: 20px;"><?= substr($bln, 0, 3) ?></th>
              <?php endforeach; ?>
              <th style="width: 80;">Total Bulan</th>
              <th>Per Bulan</th>
              <th style="width: 130px;">Sisa Tunggakan</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $no = 1;
          $totalTampilBulan = 0;
          $totalTampilTunggakan = 0;

          if (count($dataSiswa) > 0) {
              foreach ($dataSiswa as $siswa) {
                  $nis = $siswa['nis'];
                  $nama = $siswa['nm_siswa'];
                  $kelas = $siswa['kelas'];
                  $angkatan = $siswa['angkatan'];
                  $tahun_ajaran = $siswa['tahun_ajaran'];
                  $riwayatBayar = $siswa['riwayatBayar'];
                  $tunggakanBulan = $siswa['tunggakanBulan'];
                  $sppPerBulan = $siswa['sppPerBulan'];
                  $total = $siswa['totalTunggakan'];

                  $totalTampilBulan += $tunggakanBulan;
                  $totalTampilTunggakan += $total;

                  echo "<tr>";
                  echo "<td class='text-center'>{$no}</td>";
                  echo "<td>{$nis}</td>";
                  echo "<td>{$nama}</td>";
                  echo "<td>{$kelas}</td>";
                  echo "<td>{$angkatan}</td>";
                  echo "<td>{$tahun_ajaran}</td>";

                  foreach ($bulanList as $bulan) {
                      if (isset($riwayatBayar[$bulan])) {
                          echo "<td class='text-center text-success'>&#10004;</td>";
                      } else {
                          echo "<td class='text-center text-danger'>-</td>";
                      }
                  }

                  if ($tunggakanBulan == 0) {
                      echo "<td class='text-center text-success'>&#10004;</td>";
                  } else {
                      echo "<td class='text-center'>{$tunggakanBulan}</td>";
                  }

                  echo "<td class='text-left'>Rp. " . number_format($sppPerBulan, 0, ',', '.') . "</td>";

                  if ($total == 0) {
                      echo "<td class='text-success font-weight-bold text-left'>Lunas</td>";
                  } else {
                      echo "<td class='text-danger font-weight-bold'>Rp. " . number_format($total, 0, ',', '.') . "</td>";
                  }

                  echo "</tr>";
                  $no++;
              }
          } else {
              // Tampilkan pesan jika data tidak ditemukan
              $jumlahKolom = 8 + count($bulanList); // 8 kolom tetap + kolom bulan
              echo "<tr><td colspan='{$jumlahKolom}' class='text-center'>Data tidak ditemukan.</td></tr>";
          }
          ?>
          </tbody>
          <?php if (count($dataSiswa) > 0): ?>
          <tfoot>
            <tr style="font-weight: 790; background-color: #d4edda; font-size: 15px;">
              <td colspan="<?= 7 + count($bulanList) ?>" style="text-align:center;">Total Nilai Tunggakan</td>
              <td>Rp. <?= number_format($sppPerBulan ?? 0, 0, ',', '.') ?></td>
              <td>Rp. <?= number_format($totalTampilTunggakan, 0, ',', '.') ?></td>
            </tr>
          </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>

</body>
</html