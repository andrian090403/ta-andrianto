<?php
include 'koneksii.php';

$siswa = null;
$bulanTerpilih = '';
$tahunAjaran = '';
$spp_bulanan = 0;

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($db, $_GET['nis']);
    $bulanTerpilih = $_GET['bulan'] ?? '';
    $tahunAjaran = $_GET['tahun_ajaran'] ?? '';

    // Ambil data siswa
    $q = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis' LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $siswa = mysqli_fetch_assoc($q);

        // Ambil tarif SPP berdasarkan tahun ajaran siswa
        $tarifQuery = mysqli_query($db, "SELECT spp_bulanan FROM tb_tarif WHERE tahun_ajaran = '{$siswa['tahun_ajaran']}' LIMIT 1");
        $tarif = mysqli_fetch_assoc($tarifQuery);
        $spp_bulanan = $tarif['spp_bulanan'] ?? 0;
    } else {
        echo "<script>alert('Data siswa tidak ditemukan!'); window.location='?page=tb_buktispp';</script>";
        exit;
    }
    if ($id_user) {
        $sqlProfil = "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1";
        $queryProfil = mysqli_query($db, $sqlProfil);
        $profil = mysqli_fetch_assoc($queryProfil);

        if ($profil) {
            $nm_walisiswa = $profil['nama'];
        } else {
            echo "<script>alert('Profil Pengguna belum lengkap. Silakan lengkapi terlebih dahulu.'); history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Akses tidak valid. Silakan login ulang.'); window.location='login.php';</script>";
        exit;
    }
}
?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Unggah Bukti SPP Bulanan</title>
<style> 
    table.table th,
    table.table td {
        color: #212529;
        font-weight: 500;
        font-size: 15px;
    }
</style>

<div class="container-fluid" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <?php if ($siswa): ?>
        <!-- DATA SISWA -->
        <div class="card shadow mb-4">
            <div class="card-header" style="background-color: #fff; color: #28a745;">
                <h4 class="m-0 font-weight-bold"><i class="fas fa-user-graduate mr-2"></i> Data Siswa</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>NIS</th><td><?= $siswa['nis'] ?></td></tr>
                    <tr><th>Nama Siswa</th><td><?= $siswa['nm_siswa'] ?></td></tr>
                    <tr><th>Kelas</th><td><?= $siswa['kelas'] ?></td></tr>
                    <tr><th>Angkatan</th><td><?= $siswa['angkatan'] ?></td></tr>
                    <tr><th>Tahun Ajaran</th><td><?= $siswa['tahun_ajaran'] ?></td></tr>
                    <tr><th>Nama Wali</th><td><?= $nm_walisiswa ?></td></tr>
                    <tr><th>Status</th><td>
                        <?php
                        $status = strtolower($siswa['status']);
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

        <!-- FORM PEMBAYARAN -->
        <div class="card shadow mb-4">
        <div class="card-header" style="background-color: #fff; color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-building mr-2"></i> Unggah Bukti Pembayaran SPP Bulanan</h4>
        </div>
            <div class="card-body">
                <form method="POST" action="proses_unggah_buktispp.php" enctype="multipart/form-data">
                    <input type="hidden" name="id_user" value="<?= $siswa['id_user'] ?>">
                    <input type="hidden" name="nis" value="<?= $siswa['nis'] ?>">
                    <input type="hidden" name="nm_walisiswa" value="<?= $siswa['nm_walisiswa'] ?>">
                    <input type="hidden" name="nm_siswa" value="<?= $siswa['nm_siswa'] ?>">
                    <input type="hidden" name="kelas" value="<?= $siswa['kelas'] ?>">
                    <input type="hidden" name="angkatan" value="<?= $siswa['angkatan'] ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= $siswa['tahun_ajaran'] ?>">
                    <input type="hidden" name="bulan_bayarspp" value="<?= htmlspecialchars($bulanTerpilih) ?>">
                    <input type="hidden" name="tanggal_bayarspp" value="<?= date('Y-m-d') ?>">

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Bulan Dibayar</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($bulanTerpilih) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Tanggal Bayar</label>
                        <input type="text" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Jumlah Bayar (Rp)</label>
                        <input type="text" class="form-control" value="<?= 'Rp. ' . number_format($spp_bulanan, 0, ',', '.') ?>" readonly>
                        <input type="hidden" name="jumlah_bayarspp" value="<?= $spp_bulanan ?>">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Metode Pembayaran</label>
                        <select name="metode_bayarspp" class="form-control" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Unggah Bukti Pembayaran <small>(File harus format JPG, JPEG, PNG)</small></label>
                        <input type="file" name="bukti_bayarspp" accept="image/*" class="form-control" required>
                    </div>

                    <div class="text-right">
                        <button type="submit" class="btn btn-success font-weight-bold">Kirim Pembayaran</button>
                        <button type="button" class="btn btn-secondary font-weight-bold" onclick="window.location.href='halaman_walisiswa.php?page=tb_buktiug_wali#spp-bulanan';">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>