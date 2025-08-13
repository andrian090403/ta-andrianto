<?php
include 'koneksii.php';

$siswa = null;
$bulanTerpilih = '';
$tahunAjaran = '';
$spp_bulanan = 0;

if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($db, $_GET['nis']);
    $bulanTerpilih = isset($_GET['bulan']) ? $_GET['bulan'] : '';
    $tahunAjaran = isset($_GET['tahun_ajaran']) ? $_GET['tahun_ajaran'] : '';

    $q = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis' LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $siswa = mysqli_fetch_assoc($q); // Ambil data siswa dulu

        // Ambil tarif SPP berdasarkan tahun ajaran siswa
        $tarifQuery = mysqli_query($db, "SELECT spp_bulanan FROM tb_tarif WHERE tahun_ajaran = '{$siswa['tahun_ajaran']}' LIMIT 1");
        $tarif = mysqli_fetch_assoc($tarifQuery);
        $spp_bulanan = $tarif['spp_bulanan'] ?? 0; // 0 jika tidak ditemukan
    } else {
        echo "<script>alert('Data siswa tidak ditemukan!'); window.location='?page=tb_buktispp';</script>";
        exit;
    }
}

if (isset($_POST['bayar'])) {
    $id_user = $_POST['id_user'];
    $nis = $_POST['nis'];
    $nm_wali = $_POST['nm_wali'];
    $nm_siswa = $_POST['nm_siswa'];
    $kelas = $_POST['kelas'];
    $angkatan = $_POST['angkatan'];
    $tahun_ajaran = $_POST['tahun_ajaran'];
    $bulan = $_POST['bulan'];
    $tanggal = date('Y-m-d');
    $jumlah = $_POST['jumlah'];
    $metode = $_POST['metode'];
    $catatanInput = trim($_POST['catatan']);
    $catatan = '~B. ' . $catatanInput;
    $status = 'valid';

    $bukti = $_FILES['bukti']['name'];
    $tmp = $_FILES['bukti']['tmp_name'];
    $folder = 'upload/buktispp/';

    if (!empty($bukti)) {
        move_uploaded_file($tmp, $folder . $bukti);
    } else {
        $bukti = '';
    }

    mysqli_query($db, "INSERT INTO tb_buktispp (
        id_user, nis, nm_walisiswa, nm_siswa, kelas, angkatan,
        tahun_ajaran, bulan_bayarspp, tanggal_bayarspp, jumlah_bayarspp,
        metode_bayarspp, bukti_bayarspp, catatan, statusspp
    ) VALUES (
        '$id_user', '$nis', '$nm_wali', '$nm_siswa', '$kelas', '$angkatan',
        '$tahun_ajaran', '$bulan', '$tanggal', '$jumlah',
        '$metode', '$bukti', '$catatan', '$status'
    )");

    echo "<script>alert('Pembayaran berhasil disimpan!'); window.location='?page=tb_buktispp';</script>";
}
?>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Bayar SPP Bulanan</title>
<style> 
    table.table th,
    table.table td {
    color: #212529;
    font-weight: 500;
    font-size: 15px;
    }
</style>
<!-- TAMPILAN -->
<div class="container-fluid" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    
    <?php if ($siswa): ?>
        <!-- Detail Siswa -->
        <div class="card shadow mb-4">
            <div class="card-header text-white" style="background-color: #28a745;">
                <h4 class="m-0 font-weight-bold">
                    <i class="fas fa-money-bill-wave mr-2"></i> Data Siswa
                </h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>NIS</th><td><?= $siswa['nis'] ?></td></tr>
                    <tr><th>Nama Siswa</th><td><?= $siswa['nm_siswa'] ?></td></tr>
                    <tr><th>Kelas</th><td><?= $siswa['kelas'] ?></td></tr>
                    <tr><th>Angkatan</th><td><?= $siswa['angkatan'] ?></td></tr>
                    <tr><th>Tahun Ajaran</th><td><?= $siswa['tahun_ajaran'] ?></td></tr>
                    <tr><th>Nama Wali</th><td><?= $siswa['nm_walisiswa'] ?></td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <?php
                            $status = strtolower($siswa['status']);
                            $badge = $status == 'aktif' ? 'success' : ($status == 'nonaktif' ? 'danger' : 'secondary');
                            $label = ucfirst($status);
                            echo '<span class="badge badge-' . $badge . '">' . $label . '</span>';
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="card shadow mb-4">
            <div class="card-header text-white" style="background-color: #28a745;">
                <h4 class="m-0 font-weight-bold">
                    <i class="fas fa-money-bill-wave mr-2"></i> Form Pembayaran SPP
                </h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_user" value="<?= $siswa['id_user'] ?>">
                    <input type="hidden" name="nis" value="<?= $siswa['nis'] ?>">
                    <input type="hidden" name="nm_wali" value="<?= $siswa['nm_walisiswa'] ?>">
                    <input type="hidden" name="nm_siswa" value="<?= $siswa['nm_siswa'] ?>">
                    <input type="hidden" name="kelas" value="<?= $siswa['kelas'] ?>">
                    <input type="hidden" name="angkatan" value="<?= $siswa['angkatan'] ?>">
                    <input type="hidden" name="tahun_ajaran" value="<?= $siswa['tahun_ajaran'] ?>">
                    <input type="hidden" name="bulan" value="<?= htmlspecialchars($bulanTerpilih) ?>">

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
                        <input type="hidden" name="jumlah" value="<?= $spp_bulanan ?>">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Metode Pembayaran</label>
                        <select name="metode" class="form-control" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai">Tunai</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Unggah Bukti Pembayaran (opsional)</label>
                        <input type="file" name="bukti" accept="image/*" class="form-control">
                    </div>

                    <!-- Catatan -->
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="text-right">
                        <button type="submit" name="bayar" class="btn font-weight-bold text-white" style="background-color: #28a745;"></i> Bayar Sekarang
                        </button>
                        <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>