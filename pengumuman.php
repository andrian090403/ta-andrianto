<?php
include "koneksii.php";

$query = mysqli_query($db, "SELECT * FROM tb_pengumuman ORDER BY id_pengumuman DESC");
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
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-fw fa-bullhorn mr-2"></i>Pengumuman</h4>
        </div>

        <div class="card-body">
        <div class="d-flex justify-content-start mb-3">
            <a href="?page=buat_pengumuman" class="btn btn-success font-weight-bold">
                <i class="fas fa-plus-circle"></i> Buat Pengumuman
            </a>
        </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="text-white" style="background-color: #28a745;">
                        <tr>
                            <th>Judul Pengumuman</th>
                            <th>Tanggal Buat</th>
                            <th>Pembuat</th>
                            <th style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($data['judul_pengumuman']) ?></td>
                                <td><?= htmlspecialchars($data['tanggal_buat']) ?></td>
                                <td><?= htmlspecialchars($data['nm_pembuat']) ?></td>
                                <td>
                                    <a href="?page=detail_pengumuman&id=<?= $data['id_pengumuman'] ?>" class="btn btn-sm btn-info">Detail</a>
                                    <a href="?page=edit_pengumuman&id=<?= $data['id_pengumuman'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                                    <a href="hapus_pengumuman.php?id=<?= $data['id_pengumuman'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengumuman ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (mysqli_num_rows($query) == 0) { ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada pengumuman.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>