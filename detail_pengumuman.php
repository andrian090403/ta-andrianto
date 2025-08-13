<?php
include 'koneksii.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($db, "SELECT * FROM tb_pengumuman WHERE id_pengumuman = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Detail Pengumuman</title>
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

    .card-body {
        padding: 25px;
        background-color: #fff;
        border-radius: 0 0 10px 10px;
    }

    .pengumuman-box h4 {
        font-weight: bold;
        color: #1a202c;
    }

    .pengumuman-box p {
        font-size: 16px;
        color: #333;
        line-height: 1.7;
    }

    .pengumuman-meta {
        font-size: 14px;
        color: #6c757d;
        margin-top: 20px;
        border-top: 1px dashed #ccc;
        padding-top: 15px;
    }

    .btn-back {
        margin-top: 20px;
    }
</style>
</head>
<body>
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <!-- Kembali -->
    <nav aria-label="breadcrumb" class="mb-3">
      <ol class="breadcrumb" style="background-color: rgba(0, 0, 0, 0.05); border-radius: 5px; padding: 10px 15px; margin-bottom: 0;">
        <li class="breadcrumb-item">
          <a href="admin.php?page=pengumuman" class="text-success" style="font-weight: bold;"></i> Pengumuman
          </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page" style="font-weight: bold;">
          Detail Pengumuman
        </li>
      </ol>
    </nav>

    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-fw fa-bullhorn mr-2"></i>Detail Pengumuman</h4>
        </div>

        <div class="card-body">
            <?php if ($data) { ?>
                <div class="pengumuman-box">
                    <h4><?= htmlspecialchars($data['judul_pengumuman']) ?></h4>
                    <p class="mt-3"><?= nl2br(htmlspecialchars($data['isi_pengumuman'])) ?></p>

                    <div class="pengumuman-meta">
                        <?php
                        function formatTanggalIndo($tanggal) {
                            $bulanIndo = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];

                            $tgl = date('d', strtotime($tanggal));
                            $bln = date('m', strtotime($tanggal));
                            $thn = date('Y', strtotime($tanggal));

                            return $tgl . ' ' . $bulanIndo[$bln] . ' ' . $thn;
                        }
                        ?>
                        Tanggal Dibuat : <?= formatTanggalIndo($data['tanggal_buat']) ?><br>
                        Dibuat Oleh : <?= htmlspecialchars($data['nm_pembuat']) ?>
                    </div>
                </div>
            <?php } else { ?>
                <div class="alert alert-danger">Pengumuman tidak ditemukan.</div>
                <a href="?page=pengumuman" class="btn btn-secondary btn-sm btn-back">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>