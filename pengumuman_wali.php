<?php
include 'koneksii.php';

// PAGINATION SETTINGS
$limit = 3;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$mulai = ($halaman - 1) * $limit;

// Ambil data sesuai halaman
$query = "SELECT * FROM tb_pengumuman ORDER BY id_pengumuman DESC LIMIT $mulai, $limit";
$result = mysqli_query($db, $query);

// Hitung total data
$totalQuery = mysqli_query($db, "SELECT COUNT(*) as total FROM tb_pengumuman");
$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalHalaman = ceil($totalData / $limit);

// Fungsi untuk format tanggal Indonesia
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

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Pengumuman</title>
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

    .announcement-card {
        background-color: #ffffff;
        color: #212529;
        padding: 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        border-left: 5px solid #28a745;
        animation: fadeInUp 0.4s ease;
        transition: transform 0.2s ease-in-out;
    }

    .announcement-card h4 {
        color: #212529;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .announcement-card p {
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .announcement-meta {
        font-size: 14px;
        color: #495057;
    }

    hr {
        border-top: 1px solid #ccc;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .pagination {
        text-align: center;
        margin-top: 20px;
    }

    .pagination a {
        display: inline-block;
        padding: 8px 14px;
        margin: 0 3px;
        background: #28a745;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-weight: bold;
    }

    .pagination a.active {
        background: #1e7e34;
    }
</style>
</head>
<body>
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-fw fa-bullhorn mr-2"></i>Pengumuman</h4>
        </div>
        <div class="card-body">
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <div class="announcement-card">
                    <h4><i class="fas fa-bullhorn" style="color: #28a745;"></i> <?= htmlspecialchars($row['judul_pengumuman']) ?></h4>
                    <p><?= nl2br(htmlspecialchars($row['isi_pengumuman'])) ?></p>
                    <hr>
                    <p class="announcement-meta" style="margin-bottom: 1px;"><i class="far fa-calendar-alt"></i> Tanggal Dibuat: <?= formatTanggalIndo($row['tanggal_buat']) ?></p>
                    <p class="announcement-meta"><i class="fas fa-user"></i> Dibuat Oleh: <?= htmlspecialchars($row['nm_pembuat']) ?></p>
                </div>
            <?php endwhile; ?>

            <!-- Pagination -->
            <?php if ($totalHalaman > 1): ?>
                <div class="pagination">
                    <?php if ($halaman > 1): ?>
                        <a href="halaman_walisiswa.php?page=pengumuman_wali&halaman=<?= $halaman - 1 ?>">&laquo; Sebelumnya</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalHalaman; $i++): ?>
                        <a href="halaman_walisiswa.php?page=pengumuman_wali&halaman=<?= $i ?>" class="<?= $halaman == $i ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($halaman < $totalHalaman): ?>
                        <a href="halaman_walisiswa.php?page=pengumuman_wali&halaman=<?= $halaman + 1 ?>">Selanjutnya &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>