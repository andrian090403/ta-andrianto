<?php
include 'koneksii.php';

// Ambil data dari tabel tb_tarif
$query = mysqli_query($db, "SELECT * FROM tb_tarif ORDER BY tahun_ajaran DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tarif Pembayaran</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #dfdfdf; }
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
            color: #212529;
            font-size: 15px;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-money-bill-wave mr-2"></i>Tarif Pembayaran</h4>
        </div>

        <div class="card-body">
            <a href="?page=tambah_tarif" class="btn btn-success font-weight-bold mb-3 mr-2">
                <i class="fas fa-plus-circle"></i> Tambah Tarif
            </a>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tahun Ajaran</th>
                            <th>SPP Bulanan</th>
                            <th>Uang Gedung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($data['tahun_ajaran']) ?></td>
                                <td>Rp <?= number_format($data['spp_bulanan'], 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($data['uang_gedung'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="?page=edit_tarif&id=<?= $data['id_tarif'] ?>" class="btn btn-warning btn-sm">Ubah</a>
                                    <a href="hapus_tarif.php?id=<?= $data['id_tarif'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus tarif ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (mysqli_num_rows($query) == 0) { ?>
                            <tr><td colspan="5" class="text-center text-muted">Belum ada data tarif.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>