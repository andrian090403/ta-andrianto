<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Bukti Pembayaran</title>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<?php
include "koneksii.php";

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location='index.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];

$sqlSiswa = "SELECT * FROM tb_siswa WHERE id_user = '$id_user' LIMIT 1";
$querySiswa = mysqli_query($db, $sqlSiswa);
$siswa = mysqli_fetch_assoc($querySiswa) ?? [];

$sqlProfil = "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1";
$queryProfil = mysqli_query($db, $sqlProfil);
$profil = mysqli_fetch_assoc($queryProfil) ?? [];

$nm_siswa = $siswa['nm_siswa'] ?? '';
$nis = $siswa['nis'] ?? '';
$kelas = $siswa['kelas'] ?? '';
$angkatan = $siswa['angkatan'] ?? '';
$tahun_ajaran = $siswa['tahun_ajaran'] ?? '';
$nm_walisiswa = $profil['nama'] ?? '';
$status = $siswa['status'] ?? '';

// Hitung informasi Uang Gedung berdasarkan angkatan
$tarifUG = 0;
$totalBayar = 0;
$sisaUG = 0;
$tahunAjaranAwal = '';

if (!empty($angkatan) && !empty($nis)) {
    // Ambil tarif UG berdasarkan ANGKATAN (tahun ajaran pertama masuk)
    $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
    
    $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
    $rowTarif = mysqli_fetch_assoc($tarifQuery);
    $tarifUG = $rowTarif['uang_gedung'] ?? 0;
    
    // Hitung total yang sudah dibayar (valid + pending)
    $qBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar 
                                 FROM tb_buktiug 
                                 WHERE nis = '$nis' AND (statuspug = 'valid' OR statuspug = 'pending' OR statuspug = 'Cicilan')");
    $rowBayar = mysqli_fetch_assoc($qBayar);
    $totalBayar = $rowBayar['total_bayar'] ?? 0;
    
    // Hitung sisa
    $sisaUG = $tarifUG - $totalBayar;
}
?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dataSiswa = null;

if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $qSiswa = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_user = '$id_user' LIMIT 1");
    if ($qSiswa && mysqli_num_rows($qSiswa) > 0) {
        $dataSiswa = mysqli_fetch_assoc($qSiswa);
    }
}
?>

<style>
body {
    background-color: #f0f0f0;
}
label, th, td {
    color: #000000;
    font-weight: 600;
}

.table th {
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    max-width: 150px;
}

.table td {
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
    max-width: 200px;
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

/* Desain bagian tabel siswa */
.table-siswa td {
     padding: 2.5px 8px;  
}

.table-siswa td:first-child {
    white-space: nowrap;
    width: 150px;
}

.table-siswa td:last-child {
    padding-left: 4px;
}

/* Style untuk tab buttons */
.tab-buttons {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    justify-content: center;
}

.tab-btn {
    padding: 12px 24px;
    border: 2px solid #28a745;
    background-color: #ffffff;
    color: #28a745;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
}

.tab-btn:hover {
    background-color: #28a745;
    color: white;
    text-decoration: none;
}

.tab-btn.active {
    background-color: #28a745;
    color: white;
}

/* Style untuk konten tab */
.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.info-table th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-right: 1px solid #dee2e6;
}

.info-table td {
    font-weight: 500;
}

.sisa-pembayaran {
    color: #dc3545;
    font-weight: 700;
    font-size: 1.1em;
}

.lunas-badge {
    color: #28a745;
    font-weight: 700;
    font-size: 1.1em;
}

</style>

<!-- Data Siswa -->
<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header-custom">
                    <h4><i class="fas fa-user-graduate mr-2"></i>Data Siswa</h4>
                </div>
            <div class="card-body">
            <div>
                <table class="table table-hover table-striped table-sm table-siswa">
                    <tr><td>Nama Siswa</td><td>: <?= htmlspecialchars($nm_siswa) ?></td></tr>
                    <tr><td>NIS</td><td>: <?= htmlspecialchars($nis) ?></td></tr>
                    <tr><td>Kelas</td><td>: <?= htmlspecialchars($kelas) ?></td></tr>
                    <tr><td>Angkatan</td><td>: <?= htmlspecialchars($angkatan) ?></td></tr>
                    <tr><td>Tahun Ajaran</td><td>: <?= htmlspecialchars($tahun_ajaran) ?></td></tr>
                    <tr><td>Nama Wali</td><td>: <?= htmlspecialchars($nm_walisiswa) ?></td></tr>
                    <tr><td>Status</td><td>: <?= htmlspecialchars(ucfirst($status)) ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

        <!-- Riwayat Pembayaran Placeholder -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header-custom">
                    <h4><i class="fas fa-history mr-2"></i>Riwayat Pembayaran</h4>
                </div>
                <div class="card-body">
                 <?php
                if (isset($_SESSION['id_user'])) {
                    $id_user = $_SESSION['id_user'];

                    // Ambil 3 pembayaran terakhir Uang Gedung
                    $riwayatUG = mysqli_query($db, "SELECT 'Uang Gedung' AS jenis, tanggal_bayarpug AS tanggal, jumlah_bayarpug AS jumlah, statuspug AS status, tahun_ajaran FROM tb_buktiug WHERE id_user = '$id_user' ORDER BY tanggal_bayarpug DESC LIMIT 3");

                    // Ambil 3 pembayaran terakhir SPP
                    $riwayatSPP = mysqli_query($db, "SELECT CONCAT('SPP Bulan ', bulan_bayarspp) AS jenis, tanggal_bayarspp AS tanggal, jumlah_bayarspp AS jumlah, statusspp AS status, tahun_ajaran FROM tb_buktispp WHERE id_user = '$id_user' ORDER BY tanggal_bayarspp DESC LIMIT 3");

                    // Gabungkan hasil
                    $riwayat = [];
                    while ($r = mysqli_fetch_assoc($riwayatUG)) $riwayat[] = $r;
                    while ($r = mysqli_fetch_assoc($riwayatSPP)) $riwayat[] = $r;

                    // Urutkan berdasarkan tanggal terbaru
                    usort($riwayat, function ($a, $b) {
                        return strtotime($b['tanggal']) - strtotime($a['tanggal']);
                    });

                    // Ambil 3 data paling baru dari gabungan
                    $riwayat = array_slice($riwayat, 0, 3);

                   if (count($riwayat) > 0) {
                    echo '<ul class="list-group list-group-flush">';
                    foreach ($riwayat as $item) {
                        // Format badge status
                        $status = strtolower($item['status']);

                        if ($status == 'valid') {
                            $badge = 'success';
                            $label = 'Lunas';
                        } elseif ($status == 'pending') {
                            $badge = 'warning';
                            $label = 'Dalam Proses';
                        } elseif ($status == 'ditolak') {
                            $badge = 'danger';
                            $label = 'Ditolak';
                        } elseif ($status == 'cicilan') {
                            $badge = 'info';
                            $label = 'Cicilan';
                        } else {
                            $badge = 'secondary';
                            $label = ucfirst($status);
                        }

                        // Gabungkan jenis dan tahun ajaran
                        $judul = htmlspecialchars($item['jenis']) . ' - ' . htmlspecialchars($item['tahun_ajaran']);

                        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                        echo '<div>';
                        echo '<strong>' . $judul . '</strong><br>';
                        echo '<small class="text-muted">' . date('d M Y', strtotime($item['tanggal'])) . '</small>';
                        echo '</div>';
                        echo '<div class="text-right">';
                        echo '<span class="badge badge-' . $badge . ' mb-1">' . $label . '</span><br>';
                        echo '<span class="text-success font-weight-bold">Rp. ' . number_format($item['jumlah'], 0, ',', '.') . '</span>';
                        echo '</div>';
                        echo '</li>';
                    }
                        echo '</ul>';
                    } else {
                        echo '<p class="text-muted">Belum ada data riwayat pembayaran.</p>';
                    }
                }
                ?>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-buttons">
        <button class="tab-btn" onclick="showTab('spp-bulanan')">
            <i class="fas fa-calendar-alt"></i> Unggah Bukti Pembayaran SPP Bulanan
        </button>
        <button class="tab-btn" onclick="showTab('uang-gedung')">
            <i class="fas fa-building"></i> Unggah Bukti Pembayaran Uang Gedung
        </button>
    </div>

    <div id="uang-gedung" class="tab-content">
        <!-- TAMBAHAN: INFO TARIF UG BERDASARKAN ANGKATAN -->
        <?php if (!empty($angkatan) && $tarifUG > 0): ?>
        <div class="card shadow mb-4">
            <div class="card-header-custom">
                <h4 class="m-0 font-weight-bold"><i class="fas fa-info-circle mr-2"></i> Informasi Uang Gedung</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <table class="table table-bordered info-table">
                            <tr>
                                <th style="width: 45%;">Tahun Ajaran Masuk</th>
                                <td><?= htmlspecialchars($tahunAjaranAwal) ?></td>
                            </tr>
                            <tr>
                                <th>Total Uang Gedung</th>
                                <td><strong>Rp. <?= number_format($tarifUG, 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr>
                                <th>Sudah Dibayar</th>
                                <td>Rp. <?= number_format($totalBayar, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <th>Sisa Pembayaran</th>
                                <td>
                                    <?php if ($sisaUG <= 0): ?>
                                        <span class="lunas-badge">
                                            <i class="fas fa-check-circle"></i> LUNAS
                                        </span>
                                    <?php else: ?>
                                        <span class="sisa-pembayaran">
                                            Rp. <?= number_format($sisaUG, 0, ',', '.') ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <?php 
                            $persentaseBayar = $tarifUG > 0 ? ($totalBayar / $tarifUG) * 100 : 0;
                            $persentaseBayar = min(100, $persentaseBayar); // Maksimal 100%
                            ?>
                            <div class="mb-3">
                                <h5 class="text-muted">Presentase Pembayaran</h5>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: <?= $persentaseBayar ?>%" 
                                         aria-valuenow="<?= $persentaseBayar ?>" 
                                         aria-valuemin="0" aria-valuemax="100">
                                        <?= number_format($persentaseBayar, 1) ?>%
                                    </div>
                                </div>
                            </div>
                            <?php if ($sisaUG <= 0): ?>
                                <span class="badge badge-success p-2">
                                    <i class="fas fa-trophy"></i> Pembayaran Telah Lunas
                                </span>
                            <?php else: ?>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Dapat dibayar secara bertahap (Cicilan)
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card shadow mb-4">
            <div class="card-header-custom">
                <h4><i class="fas fa-building mr-2"></i>Data Bukti Pembayaran Uang Gedung</h4>
            </div>

        <div class="text-left mt-3 ml-4">
            <?php if (!empty($dataSiswa)): ?>
                <?php if (strtolower($dataSiswa['status']) == 'aktif'): ?>
                    <?php if (isset($sisaUG) && $sisaUG <= 0): ?>
                        <button class="btn btn-success font-weight-bold" disabled>
                            <i class="fas fa-check-circle"></i> Sudah Lunas
                        </button>
                    <?php else: ?>
                        <a href="?page=unggah_buktiug&nis=<?= $dataSiswa['nis'] ?>&nm_siswa=<?= urlencode($dataSiswa['nm_siswa']) ?>&kelas=<?= urlencode($dataSiswa['kelas']) ?>&angkatan=<?= urlencode($dataSiswa['angkatan']) ?>&tahun_ajaran=<?= urlencode($dataSiswa['tahun_ajaran']) ?>" 
                           class="btn btn-success font-weight-bold">
                            <i class="fas fa-plus-circle"></i> Unggah Bukti Uang Gedung
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn btn-secondary font-weight-bold" disabled>
                        <i class="fas fa-ban"></i> Status Siswa Tidak Aktif
                    </button>
                <?php endif; ?>
            <?php endif; ?>

            <a href="cetak_rekap_kwitansiug.php" class="btn btn-info font-weight-bold" target="_blank">
                <i class="fas fa-print"></i> Rekap Pembayaran Uang Gedung
            </a>
        </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th style="display:none;">ID Bukti</th>
                                <th>Nama Wali</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Angkatan</th>
                                <th>Tahun Ajaran</th>
                                <th>Tanggal Bayar</th>
                                <th>Jenis Bayar</th>
                                <th>Jumlah Bayar</th>
                                <th>Metode Bayar</th>
                                <th>Bukti Bayar</th>
                                <th>Status Verifikasi</th>
                                <th>Catatan</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (!isset($db)) {
                            $db = new mysqli("localhost", "username", "password", "database_name");
                            if ($db->connect_error) {
                                die("Connection failed: " . $db->connect_error);
                            }
                        }

                        $no = 1;
                        if (session_status() == PHP_SESSION_NONE) {
                            session_start();
                        }

                        if (isset($_SESSION['id_user'])) {
                            $id_user = $_SESSION['id_user'];
                            $sql = "SELECT * FROM tb_buktiug WHERE id_user = ? ORDER BY id_buktiug DESC";
                            $stmt = mysqli_prepare($db, $sql);
                            mysqli_stmt_bind_param($stmt, "i", $id_user);
                            mysqli_stmt_execute($stmt);
                            $query = mysqli_stmt_get_result($stmt);

                            if (mysqli_num_rows($query) > 0) {
                                while ($data = mysqli_fetch_array($query)) {
                                    $status = $data['statuspug'];
                                    $catatan = $data['catatan'];
                                    $label = '';
                                    $badge = '';

                            if ($status == 'pending') {
                                $label = 'Dalam Proses';
                                $badge = 'warning';
                            } elseif ($status == 'valid') {
                                $label = 'Lunas';
                                $badge = 'success';
                            } elseif ($status == 'Cicilan') {
                                $label = 'Cicilan';
                                $badge = 'info';
                            } elseif ($status == 'ditolak') {
                                $label = 'Ditolak';
                                $badge = 'danger';
                            } else {
                                $label = ucfirst($status);
                                $badge = 'secondary';
                            }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="display:none;"><?= htmlspecialchars($data['id_buktiug']) ?></td>
                            <td><?= htmlspecialchars($data['nm_walisiswa']) ?></td>
                            <td><?= htmlspecialchars($data['nis']) ?></td>
                            <td><?= htmlspecialchars($data['nm_siswa']) ?></td>
                            <td><?= htmlspecialchars($data['kelas']) ?></td>
                            <td><?= htmlspecialchars($data['angkatan']) ?></td>
                            <td><?= htmlspecialchars($data['tahun_ajaran']) ?></td>
                            <td><?= htmlspecialchars($data['tanggal_bayarpug']) ?></td>
                            <td><?= htmlspecialchars($data['jenis_bayarpug']) ?></td>
                            <td>Rp. <?= number_format($data['jumlah_bayarpug'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($data['metode_bayarpug']) ?></td>
                            <td>
                                <?php
                                $file = 'upload/buktiug/' . $data['bukti_bayarpug']; // Gunakan $data jika itu variabel utama
                                if (!empty($data['bukti_bayarpug']) && file_exists($file)) {
                                ?>
                                    <a href="<?= htmlspecialchars($file) ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-image"></i> Lihat Bukti
                                    </a>
                                <?php } else { ?>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="alert('Tidak ada gambar yang diunggah.')">
                                        <i class="fas fa-image"></i> Lihat Bukti
                                    </button>
                                <?php } ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= $badge ?>"><?= $label ?></span>
                            </td>
                            <td><?= $data['catatan'] ?></td>
                            <td>
                                <?php if ($status == 'pending') { ?>
                                    <a href="?page=edit_buktiug&id=<?= htmlspecialchars($data['id_buktiug']) ?>" class="btn btn-sm btn-warning">Ubah</a>
                                    <a href="hapus_buktiug.php?id=<?= htmlspecialchars($data['id_buktiug']) ?>" onclick="return confirm('Yakin ingin menghapus bukti ini?')" class="btn btn-sm btn-danger">Hapus</a>
                                <?php } elseif ($status == 'ditolak') { ?>
                                    <a href="hapus_buktiug.php?id=<?= htmlspecialchars($data['id_buktiug']) ?>" onclick="return confirm('Yakin ingin menghapus bukti ini?')" class="btn btn-sm btn-danger">Hapus</a>
                                <?php } elseif ($status == 'valid' || $status == 'Cicilan') { ?>
                                    <a href="cetak_kwitansiug.php?id=<?= htmlspecialchars($data['id_buktiug']) ?>" class="btn btn-sm btn-info" target="_blank">Cetak Kwitansi</a>
                                <?php } ?>

                            </td>
                        </tr>
                        <?php
                                }
                            } else {
                                echo '<tr><td colspan="16" class="text-center">Belum ada bukti pembayaran yang diunggah.</td></tr>';
                            }
                            mysqli_stmt_close($stmt);
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- TAB: SPP Bulanan -->
<div id="spp-bulanan" class="tab-content">
    <div class="card shadow mb-4">
        <div class="card-header-custom">
            <h4><i class="fas fa-calendar-check mr-2"></i> Status Pembayaran SPP Bulanan - Tahun Ajaran <?= htmlspecialchars($tahun_ajaran ?? 'Belum Ditetapkan') ?></h4>
        </div>

        <div class="card-body">
            <div class="row text-center">
                <?php
                $bulanList = [
                    "Juli", "Agustus", "September", "Oktober", "November", "Desember",
                    "Januari", "Februari", "Maret", "April", "Mei", "Juni"
                ];

                if (isset($_SESSION['id_user'])) {
                    $id_user = $_SESSION['id_user'];

                    // Ambil data siswa
                    $siswaQuery = mysqli_query($db, "SELECT * FROM tb_siswa WHERE id_user = '$id_user' LIMIT 1");
                    $dataSiswa = mysqli_fetch_assoc($siswaQuery);

                    if ($dataSiswa) {
                        $nis = $dataSiswa['nis'];
                        $tahun = $dataSiswa['tahun_ajaran'];

                        foreach ($bulanList as $bulan) {
                            // Cek status spp
                            $queryCek = mysqli_query($db, "SELECT statusspp FROM tb_buktispp WHERE nis='$nis' AND tahun_ajaran='$tahun' AND bulan_bayarspp='$bulan' ORDER BY id_buktispp DESC LIMIT 1");
                            $dataBayar = mysqli_fetch_assoc($queryCek);

                            $statusspp = $dataBayar['statusspp'] ?? 'belum';

                            // Default
                            $bgColor = 'bg-danger';
                            $label = 'Belum';

                            if ($statusspp === 'valid') {
                                $bgColor = 'bg-success';
                                $label = 'Lunas';
                            } elseif ($statusspp === 'pending') {
                                $bgColor = 'bg-warning';
                                $label = 'Dalam Proses';
                            } elseif ($statusspp === 'ditolak') {
                                $bgColor = 'bg-danger';
                                $label = 'Ditolak';
                            }

                            ?>
                            <div class="col-6 col-sm-4 col-md-2 col-lg-1 mb-2">
                                <div class="p-2 rounded text-white <?= $bgColor ?>" style="font-size: 0.75rem;">
                                    <strong><?= $bulan ?></strong><br>
                                    <?= $label ?>
                                    <?php
                                    // Tombol Bayar hanya muncul jika status belum bayar atau ditolak
                                    if (in_array($statusspp, ['belum', 'ditolak']) && strtolower($dataSiswa['status']) == 'aktif') {
                                        ?>
                                        <br>
                                        <a href="?page=unggah_buktispp&nis=<?= $dataSiswa['nis'] ?>&bulan=<?= urlencode($bulan) ?>&tahun_ajaran=<?= $tahun ?>"
                                           class="btn btn-sm mt-1 py-0 px-2"
                                           style="font-size: 0.7rem; background-color: #28a745; color: white; border: none;">
                                           Bayar
                                        </a>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo "<div class='col-12 text-center text-danger'>Data siswa tidak ditemukan.</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Bagian SPP Bulanan -->
    <div class="card shadow mb-4">
        <div class="card-header-custom">
            <h4><i class="fas fa-calendar-alt mr-2"></i> Data Bukti Pembayaran SPP Bulanan</h4>
        </div>

        <div class="text-left mt-3 ml-4">
            <a href="cetak_rekap_kwitansispp.php" class="btn btn-info font-weight-bold" target="_blank">
                <i class="fas fa-print"></i> Rekap Pembayaran SPP
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th style="display:none;">ID Bukti</th>
                            <th>Nama Wali</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Angkatan</th>
                            <th>Tahun Ajaran</th>
                            <th>Bulan Bayar</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Metode Bayar</th>
                            <th>Bukti Bayar</th>
                            <th>Status Verifikasi</th>
                            <th>Catatan</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                        if (isset($_SESSION['id_user'])) {
                            $id_user = $_SESSION['id_user'];
                            $sql = "SELECT * FROM tb_buktispp WHERE id_user = '$id_user' ORDER BY tanggal_bayarspp DESC";
                            $query = mysqli_query($db, $sql);
                            if (mysqli_num_rows($query) > 0) {
                                while ($data = mysqli_fetch_array($query)) {
                                    $status = $data['statusspp'];
                                    $catatan = $data['catatan'];
                                    if ($status == 'pending') {
                                        $label = 'Dalam Proses';
                                        $badge = 'warning';
                                    } elseif ($status == 'valid') {
                                        $label = 'Lunas';
                                        $badge = 'success';
                                    } elseif ($status == 'ditolak') {
                                        $label = 'Ditolak';
                                        $badge = 'danger';
                                    } else {
                                        $label = ucfirst($status);
                                        $badge = 'secondary';
                                    }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="display:none;"><?= $data['id_buktispp'] ?></td>
                            <td><?= $data['nm_walisiswa'] ?></td>
                            <td><?= $data['nis'] ?></td>
                            <td><?= $data['nm_siswa'] ?></td>
                            <td><?= $data['kelas'] ?></td>
                            <td><?= $data['angkatan'] ?></td>
                            <td><?= $data['tahun_ajaran'] ?></td>
                            <td><?= $data['bulan_bayarspp'] ?></td>
                            <td><?= $data['tanggal_bayarspp'] ?></td>
                            <td>Rp. <?= number_format($data['jumlah_bayarspp'], 0, ',', '.') ?></td>
                            <td><?= $data['metode_bayarspp'] ?></td>
                            <td>
                                <?php
                                $file = 'upload/buktispp/' . $data['bukti_bayarspp'];
                                if (!empty($data['bukti_bayarspp']) && file_exists($file)) {
                                ?>
                                    <a href="<?= htmlspecialchars($file) ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-image"></i> Lihat Gambar
                                    </a>
                                <?php } else { ?>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="alert('Tidak ada gambar yang diunggah.')">
                                        <i class="fas fa-image"></i> Lihat Gambar
                                    </button>
                                <?php } ?>
                            </td>
                            <td>
                                <span class="badge badge-<?= $badge ?>"><?= $label ?></span>
                            </td>
                            <td><?= $data['catatan'] ?></td>
                            <td>
                                <?php if ($status == 'pending') { ?>
                                    <a href="?page=edit_buktispp&id=<?= $data['id_buktispp'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                                    <a href="hapus_buktispp.php?id=<?= $data['id_buktispp'] ?>" onclick="return confirm('Yakin ingin menghapus bukti ini?')" class="btn btn-sm btn-danger">Hapus</a>
                                <?php } elseif ($status == 'ditolak') { ?>
                                    <a href="hapus_buktispp.php?id=<?= $data['id_buktispp'] ?>" onclick="return confirm('Yakin ingin menghapus bukti ini?')" class="btn btn-sm btn-danger">Hapus</a>
                                <?php } elseif ($status == 'valid') { ?>
                                    <a href="cetak_kwitansispp.php?id=<?= $data['id_buktispp'] ?>" class="btn btn-sm btn-info" target="_blank">Cetak Kwitansi</a>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php
                                }
                            } else {
                                echo '<tr><td colspan="16" class="text-center">Belum ada bukti pembayaran yang diunggah.</td></tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Sembunyikan pesan default
    var defaultMessage = document.getElementById('default-message');
    if (defaultMessage) {
        defaultMessage.style.display = 'none';
    }
    
    // Sembunyikan semua tab content
    var tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(function(content) {
        content.classList.remove('active');
    });
    
    // Hapus class active dari semua tombol
    var tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(function(button) {
        button.classList.remove('active');
    });

    // Tampilkan tab yang dipilih
    document.getElementById(tabName).classList.add('active');

    // Tambahkan class active ke tombol yang sesuai
    var clickedButton = Array.from(tabButtons).find(btn => btn.textContent.toLowerCase().includes(tabName.replace('-', ' ')));
    if (clickedButton) clickedButton.classList.add('active');
}

// ✅ Aktifkan tab dari URL hash jika ada
window.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash.replace('#', '');

    if (hash && document.getElementById(hash)) {
        showTab(hash);
    } else {
        showTab('spp-bulanan'); // Default tab
    }
});
</script>

</html>