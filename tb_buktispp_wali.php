<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Bukti Pembayaran SPP</title>
<?php include "koneksii.php"; ?>

<style>
body {
    background-color: #f0f0f0; /* Abu-abu lembut */
}
    label, th, td {
        color: #000000;
        font-weight: 600;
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

    .table thead {
        background-color: rgba(40, 167, 69, 0.2);
        color: black;
        font-weight: bold;
    }
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
   <div class="card shadow mb-4">
        <div class="card-header-custom">
            <h4><i class="fas fa-tasks mr-2"></i>Data Bukti Pembayaran SPP Bulanan</h4>
        </div>

        <!-- Tombol tambah bukti -->
        <div class="text-right mt-3 mr-3">
            <a href="?page=unggah_buktispp" class="btn btn-success font-weight-bold">
            <i class="fas fa-plus-circle"></i> Unggah Bukti SPP
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="display:none;">ID Bukti</th>
                            <th>Nama Wali Siswa</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Metode Bayar</th>
                            <th>Bukti Bayar</th>
                            <th>Status Verifikasi</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (isset($_SESSION['id_user'])) {
                            $id_user = $_SESSION['id_user'];
                            $sql = "SELECT * FROM tb_buktispp WHERE id_user = '$id_user'";
                            $query = mysqli_query($db, $sql);
                            if (mysqli_num_rows($query) > 0) {
                                while ($data = mysqli_fetch_array($query)) {
                                    $status = $data['statusspp'];
                                    if ($status == 'pending') {
                                        $label = 'Dalam Proses';
                                        $badge = 'warning';
                                    } elseif ($status == 'valid') {
                                        $label = 'Diterima';
                                        $badge = 'success';
                                    } else {
                                        $label = 'Ditolak';
                                        $badge = 'danger';
                                    }
                        ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td style="display:none;"><?= $data['id_buktispp'] ?></td>
                                        <td><?= $data['nm_walisiswa'] ?></td>
                                        <td><?= $data['nis'] ?></td>
                                        <td><?= $data['nm_siswa'] ?></td>
                                        <td><?= $data['kelas'] ?></td>
                                        <td><?= $data['tanggal_bayarspp'] ?></td>
                                        <td>Rp. <?= number_format($data['jumlah_bayarspp'], 0, ',', '.') ?></td>
                                        <td><?= $data['metode_bayarspp'] ?></td>
                                        <td><a href="upload/buktispp/<?= $data['bukti_bayarspp'] ?>" target="_blank">[Lihat Gambar]</a></td>
                                        <td>
                                        <?php
                                        if ($status == 'pending') {
                                            echo '<span class="badge badge-warning">Dalam Proses</span>';
                                        } elseif ($status == 'valid') {
                                            echo '<span class="badge badge-success">Diterima</span>';
                                        } elseif (strpos($status, 'Ditolak:') === 0) {
                                            $alasan = trim(substr($status, 8));
                                            echo '<span class="badge badge-danger">Ditolak</span> ';
                                            echo '<span style="color:#000;">(' . htmlspecialchars($alasan) . ')</span>';
                                        }
                                        ?>
                                        </td>
                                        <td>
                                            <?php if ($status == 'pending') { ?>
                                                <a href="?page=edit_buktispp&id=<?= $data['id_buktispp'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                                                <a href="hapus_buktispp.php?id=<?= $data['id_buktispp'] ?>" onclick="return confirm('Yakin ingin menghapus bukti ini?')" class="btn btn-sm btn-danger">Hapus</a>
                                            <?php } elseif ($status == 'valid') { ?>
                                                <a href="cetak_kwitansispp.php?id=<?= $data['id_buktispp'] ?>" class="btn btn-sm btn-info" target="_blank">Cetak Kwitansi</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                        <?php
                                }
                            } else {
                                echo '<tr><td colspan="11" class="text-center">Belum ada bukti pembayaran yang diunggah.</td></tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>