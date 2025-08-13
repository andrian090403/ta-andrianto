<?php
include "koneksii.php";

if (isset($_GET['id'])) {
    $id_buktispp = $_GET['id'];

    $query = mysqli_query($db, "SELECT * FROM tb_buktispp WHERE id_buktispp = '$id_buktispp'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan.'); window.location='index.php?page=buktispp';</script>";
        exit;
    }

    // Ambil data status siswa dari tb_siswa berdasarkan NIS
    $nis = $data['nis'];
    $q_siswa = mysqli_query($db, "SELECT status FROM tb_siswa WHERE nis = '$nis' LIMIT 1");
    $d_siswa = mysqli_fetch_assoc($q_siswa);
    $status_siswa = $d_siswa['status'] ?? '-';

    $id_user = $_SESSION['id_user'];
    $query_profil = mysqli_query($db, "SELECT nama FROM profil WHERE id_user = '$id_user' LIMIT 1");
    $profil = mysqli_fetch_assoc($query_profil);
    $nm_wali = $profil ? $profil['nama'] : '';
} else {
    echo "<script>alert('ID tidak valid.'); window.location='index.php?page=buktispp';</script>";
    exit;
}
?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Ubah Bukti SPP Bulanan</title>
<style>
    label {
        font-weight: 600;
        color: #343a40;
    }

    table.table th,
    table.table td {
        color: #212529;
        font-weight: 500;
        font-size: 15px;
    }

    .form-control {
        font-weight: 500;
        font-size: 15px;
        color: #212529;
    }

    .btn {
        font-weight: 600;
    }
</style>

<div class="container-fluid" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <!-- DATA SISWA -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h4 class="m-0 font-weight-bold" style="color: #28a745;">
            <i class="fas fa-user-graduate mr-2" style="color: #28a745;"></i> Data Siswa</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>NIS</th><td><?= $data['nis'] ?></td></tr>
                <tr><th>Nama Siswa</th><td><?= $data['nm_siswa'] ?></td></tr>
                <tr><th>Kelas</th><td><?= $data['kelas'] ?></td></tr>
                <tr><th>Angkatan</th><td><?= $data['angkatan'] ?></td></tr>
                <tr><th>Tahun Ajaran</th><td><?= $data['tahun_ajaran'] ?></td></tr>
                <tr><th>Nama Wali</th><td><?= $data['nm_walisiswa'] ?></td></tr>
                <tr><th>Status</th><td>
                    <?php
                    $status = strtolower($status_siswa);
                    $badge = ($status == 'aktif') ? 'success' :
                             (($status == 'nonaktif') ? 'danger' :
                             (($status == 'pindah') ? 'warning' : 'secondary'));
                    $label = ucfirst($status);
                    echo '<span class="badge badge-' . $badge . '">' . $label . '</span>';
                    ?>
                </td></tr>
            </table>
        </div>
    </div>

    <!-- FORM EDIT -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h4 class="m-0 font-weight-bold" style="color: #28a745;">
            <i class="fas fa-edit mr-2" style="color: #28a745;"></i> Ubah Bukti Pembayaran SPP Bulanan</h4>
        </div>
        <div class="card-body">
            <form action="proses_edit_buktispp.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id_buktispp" value="<?= $data['id_buktispp'] ?>">

                <div class="form-group">
                    <label>Bulan Bayar</label>
                    <input type="text" name="bulan_bayarspp" class="form-control" value="<?= $data['bulan_bayarspp'] ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Tanggal Bayar</label>
                    <input type="date" name="tanggal_bayarspp" class="form-control" value="<?= $data['tanggal_bayarspp'] ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Jumlah Bayar (Rp)</label>
                    <input type="text" class="form-control" value="<?= 'Rp. ' . number_format($data['jumlah_bayarspp'], 0, ',', '.') ?>" readonly>
                    <input type="hidden" name="jumlah_bayarspp" value="<?= $data['jumlah_bayarspp'] ?>">
                </div>

                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select name="metode_bayarspp" class="form-control" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank" <?= $data['metode_bayarspp'] == 'Transfer Bank' ? 'selected' : '' ?>>Transfer Bank</option>
                        <option value="Tunai" <?= $data['metode_bayarspp'] == 'Tunai' ? 'selected' : '' ?>>Tunai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Upload Bukti Bayar <small>(Kosongkan jika tidak ingin diubah)</small></label>
                    <input type="file" name="bukti_bayarspp" class="form-control" accept=".jpg,.jpeg,.png">
                    <?php if (!empty($data['bukti_bayarspp'])): ?>
                        <small class="text-muted">File saat ini: <?= $data['bukti_bayarspp'] ?></small>
                    <?php endif; ?>
                </div>
                    <input type="hidden" name="nis" value="<?= $data['nis'] ?>">
                    <input type="hidden" name="nm_siswa" value="<?= $data['nm_siswa'] ?>">
                    <input type="hidden" name="kelas" value="<?= $data['kelas'] ?>">
                    <input type="hidden" name="angkatan" value="<?= $data['angkatan'] ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= $data['tahun_ajaran'] ?>">
                    <input type="hidden" name="nm_walisiswa" value="<?= $data['nm_walisiswa'] ?>">
                <div class="text-right mt-3">
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    <button type="button" class="btn btn-secondary font-weight-bold" onclick="window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#spp-bulanan';">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>