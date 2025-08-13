
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>Bukti Uang Gedung</title>

<?php
include "koneksii.php";
?>

<style>
body {
    background-color: #dfdfdf;
}

label, td {
    color: #000000;
    font-size: 15px;
    font-weight: 600;
}

label, th {
    color: #000000;
    font-size: 15px;
    font-weight: 700;
}

#searchInput, #showEntries, #filterTahun {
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

/* Style untuk info tarif UG */
.nominal {
    font-weight: 700; /* atau 400 (normal) kalau mau lebih ringan */
    color: #000; /* bisa disesuaikan juga */
}

.info-table th {
    background-color: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-right: 1px solid #dee2e6;
}

.lunas-badge {
    color: #28a745;
    font-weight: 700;
    font-size: 1.1em;
}

.sisa-pembayaran {
    color: #dc3545;
    font-weight: bold;
    font-size: 16px;
}

.progress {
    background-color: #e9ecef;
    border-radius: 15px;
    box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
}

.progress-bar {
    border-radius: 15px;
    font-weight: bold;
    font-size: 12px;
}
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <!-- Verifikasi Bukti -->
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-check-circle mr-2"></i>Verifikasi Bukti Pembayaran Uang Gedung</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color: rgba(40, 167, 69, 0.2); color: black; font-weight: bold;">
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
                        <th>Catatan</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM tb_buktiug WHERE statuspug = 'pending' ORDER BY id_buktiug DESC";
                    $query = mysqli_query($db, $sql);
                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_array($query)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="display:none;"><?= $data['id_buktiug'] ?></td>
                            <td><?= $data['nm_walisiswa'] ?></td>
                            <td><?= $data['nis'] ?></td>
                            <td><?= $data['nm_siswa'] ?></td>
                            <td><?= $data['kelas'] ?></td>
                            <td><?= $data['angkatan'] ?></td>
                            <td><?= $data['tahun_ajaran'] ?></td>
                            <td><?= $data['tanggal_bayarpug'] ?></td>
                            <td><?= $data['jenis_bayarpug'] ?></td>
                            <td>Rp. <?= number_format($data['jumlah_bayarpug'], 0, ',', '.') ?></td>
                            <td><?= $data['metode_bayarpug'] ?></td>
                            <td>
                                <a href="upload/buktiug/<?= $data['bukti_bayarpug'] ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </a>
                            </td>
                            <td><?= $data['catatan'] ?></td>
                            <td>
                                <a href="verifikasi_buktiug.php?id=<?= $data['id_buktiug'] ?>&status=valid" onclick="return confirm('Yakin ingin menerima bukti ini?')" class="btn btn-sm btn-success">Terima</a>
                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalTolak<?= $data['id_buktiug'] ?>">Tolak</button>
                            </td>
                        </tr>

                        <!-- Modal Tolak -->
                        <div class="modal fade" id="modalTolak<?= $data['id_buktiug'] ?>" tabindex="-1" role="dialog">
                          <div class="modal-dialog" role="document">
                            <form action="verifikasi_buktiug.php" method="POST">
                              <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                  <h5 class="modal-title">Alasan Penolakan</h5>
                                  <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                  <input type="hidden" name="id_buktiug" value="<?= $data['id_buktiug'] ?>">
                                  <div class="form-group">
                                    <label for="alasan">Tuliskan alasan penolakan :</label>
                                    <textarea name="alasan" class="form-control" required></textarea>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                  <button type="submit" name="tolak" class="btn btn-danger">Kirim Penolakan</button>
                                </div>
                              </div>
                            </form>
                          </div>
                        </div>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="15" class="text-center">Belum ada bukti pembayaran yang diunggah.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pencarian Siswa -->
<div class="card shadow mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-search mr-2"></i> Cari Data Siswa</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="admin.php"><input type="hidden" name="page" value="tb_buktiug">
            <div class="form-row align-items-center">
                <div class="col-sm-4 my-1">
                    <input type="text" class="form-control" name="cari_nis" placeholder="Masukkan NIS atau Nama Siswa" required>
                </div>
                <div class="col-auto my-1">
                    <button type="submit" class="btn btn-success font-weight-bold"><i class="fas fa-search"></i> Cari</button>
                    <a href="?page=tb_buktiug" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php
if (isset($_GET['cari_nis'])) {
    $keyword = mysqli_real_escape_string($db, $_GET['cari_nis']);
    $siswa = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis LIKE '%$keyword%' OR nm_siswa LIKE '%$keyword%' LIMIT 1");

    if (mysqli_num_rows($siswa) > 0) {
        $dataSiswa = mysqli_fetch_assoc($siswa);
        $angkatan = $dataSiswa['angkatan'];
        $nis = $dataSiswa['nis'];
        
        // Hitung tarif UG berdasarkan angkatan
        $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
        $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
        $rowTarif = mysqli_fetch_assoc($tarifQuery);
        $tarifUG = $rowTarif['uang_gedung'] ?? 0;
        
        // Hitung total yang sudah dibayar
        $bayarQuery = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) as total_bayar FROM tb_buktiug WHERE nis = '$nis' AND (statuspug = 'valid' OR statuspug = 'Cicilan')");
        $rowBayar = mysqli_fetch_assoc($bayarQuery);
        $totalBayar = $rowBayar['total_bayar'] ?? 0;
        
        // Hitung sisa pembayaran
        $sisaUG = $tarifUG - $totalBayar;
        if ($sisaUG < 0) $sisaUG = 0;
?>

<!-- Detail Siswa -->
<div class="card shadow mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-user-graduate mr-2"></i> Detail Siswa</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>NIS</th><td><?= $dataSiswa['nis'] ?></td></tr>
            <tr><th>Nama Siswa</th><td><?= $dataSiswa['nm_siswa'] ?></td></tr>
            <tr><th>Kelas</th><td><?= $dataSiswa['kelas'] ?></td></tr>
            <tr><th>Angkatan</th><td><?= $dataSiswa['angkatan'] ?></td></tr>
            <tr><th>Tahun Ajaran</th><td><?= $dataSiswa['tahun_ajaran'] ?></td></tr>
            <tr><th>Nama Wali</th><td><?= $dataSiswa['nm_walisiswa'] ?></td></tr>
            <tr>
            <th>Status</th>
            <td>
                <?php
                $status = strtolower($dataSiswa['status']);
                $badge = ($status == 'aktif') ? 'success' :
                         (($status == 'nonaktif') ? 'danger' :
                         (($status == 'pindah') ? 'warning' : 'secondary'));
                $label = ucfirst($status);
                echo '<span class="badge badge-' . $badge . '">' . $label . '</span>';
                ?>
            </td>
        </tr>
        </table>
    </div>
</div>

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
                        <td class="nominal">Rp. <?= number_format($tarifUG, 0, ',', '.') ?></td>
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
                        <!-- TOMBOL BAYAR -->
                        <div class="mb-3">
                            <?php if (strtolower($dataSiswa['status']) == 'aktif'): ?>
                                <a href="?page=bayar_ug&nis=<?= $dataSiswa['nis'] ?>&angkatan=<?= $angkatan ?>&tahun_ajaran=<?= $tahunAjaranAwal ?>&sisa=<?= $sisaUG ?>" 
                                   class="btn btn-success btn-lg font-weight-bold">
                                   <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg font-weight-bold" disabled>
                                   <i class="fas fa-ban mr-2"></i>Status Siswa Tidak Aktif
                                </button>
                            <?php endif; ?>
                        </div>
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

<!-- Riwayat Pembayaran Uang Gedung Siswa -->
<div class="card shadow mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-history mr-2"></i> Riwayat Pembayaran Uang Gedung</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead style="background-color: rgba(40, 167, 69, 0.2); color: black; font-weight: bold;">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Bayar</th>
                        <th>Jenis Bayar</th>
                        <th>Jumlah Bayar</th>
                        <th>Metode Bayar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $noRiwayat = 1;
                    $riwayatQuery = mysqli_query($db, "SELECT * FROM tb_buktiug WHERE nis = '{$dataSiswa['nis']}' AND (statuspug = 'valid' OR statuspug = 'Cicilan') ORDER BY tanggal_bayarpug DESC");
                    if (mysqli_num_rows($riwayatQuery) > 0) {
                        while ($riwayat = mysqli_fetch_assoc($riwayatQuery)) {
                    ?>
                        <tr>
                            <td><?= $noRiwayat++ ?></td>
                            <td><?= $riwayat['tanggal_bayarpug'] ?></td>
                            <td><?= $riwayat['jenis_bayarpug'] ?></td>
                            <td>Rp. <?= number_format($riwayat['jumlah_bayarpug'], 0, ',', '.') ?></td>
                            <td><?= $riwayat['metode_bayarpug'] ?></td>
                            <td>
                                <?php
                                $statusRiwayat = strtolower($riwayat['statuspug']);
                                if ($statusRiwayat == 'valid') {
                                    echo '<span class="badge badge-success">Lunas</span>';
                                } elseif ($statusRiwayat == 'cicilan') {
                                    echo '<span class="badge badge-info">Cicilan</span>';
                                } else {
                                    echo '<span class="badge badge-secondary">' . ucfirst($statusRiwayat) . '</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="cetak_kwitansiug.php?id=<?= $riwayat['id_buktiug'] ?>" target="_blank" class="btn btn-sm btn-info">Cetak Kwitansi
                                </a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center">Belum ada riwayat pembayaran uang gedung.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
    } else {
        echo "<div class='alert alert-danger'>Siswa tidak ditemukan.</div>";
    }
}
?>

<!-- Data Lunas -->
<div class="card shadow mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-tasks mr-2"></i>Data Pembayaran Uang Gedung</h4>
    </div>
    <div class="card-body">
        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
            <div class="d-flex align-items-center mb-2">
            
                <!-- Fitur tampil data -->
                <label for="showEntries" class="mr-2 font-weight-bold mb-0">Tampilkan :</label>
                <select id="showEntries" class="form-control" style="width: auto; margin-right: 20px;">
                    <option value="10">10 data</option>
                    <option value="25">25 data</option>
                    <option value="50">50 data</option>
                    <option value="100">100 data</option>
                    <option value="-1">Semua data</option>
                </select>

                <!-- Filter tahun ajaran -->
                <label for="filterTahun" class="mr-2 font-weight-bold mb-0 ml-3">Tahun Ajaran :</label>
                <select id="filterTahun" class="form-control" style="width: auto;">
                    <option value="">Semua</option>
                    <?php
                    $tahunQuery = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktiug WHERE statuspug = 'valid' OR statuspug = 'Cicilan' ORDER BY tahun_ajaran DESC");
                    while ($tahun = mysqli_fetch_assoc($tahunQuery)) {
                        echo "<option value='" . $tahun['tahun_ajaran'] . "'>" . $tahun['tahun_ajaran'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="d-flex align-items-center mb-2">
                <!-- Fitur pencarian -->
                <label for="searchInput" class="mr-2 font-weight-bold mb-0">Pencarian :</label>
                <input type="text" id="searchInput" class="form-control" style="width: 200px;" placeholder="Pencarian...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable">
                <thead style="background-color: rgba(40, 167, 69, 0.2); color: black; font-weight: bold;">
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
                        <th>Catatan</th>
                        <th>Status Verifikasi</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no2 = 1;
                    $sql2 = "SELECT * FROM tb_buktiug WHERE statuspug = 'valid' OR statuspug = 'Cicilan' ORDER BY id_buktiug DESC";
                    $query2 = mysqli_query($db, $sql2);
                    if (mysqli_num_rows($query2) > 0) {
                        while ($data2 = mysqli_fetch_array($query2)) {
                    ?>
                    <tr>
                        <td><?= $no2++ ?></td>
                        <td style="display:none;"><?= $data2['id_buktiug'] ?></td>
                        <td><?= $data2['nm_walisiswa'] ?></td>
                        <td><?= $data2['nis'] ?></td>
                        <td><?= $data2['nm_siswa'] ?></td>
                        <td><?= $data2['kelas'] ?></td>
                        <td><?= $data2['angkatan'] ?></td>
                        <td><?= $data2['tahun_ajaran'] ?></td>
                        <td><?= $data2['tanggal_bayarpug'] ?></td>
                        <td><?= $data2['jenis_bayarpug'] ?></td>
                        <td>Rp. <?= number_format($data2['jumlah_bayarpug'], 0, ',', '.') ?></td>
                        <td><?= $data2['metode_bayarpug'] ?></td>
                        <td>
                            <?php
                            $file = 'upload/buktiug/' . $data2['bukti_bayarpug'];
                            if (!empty($data2['bukti_bayarpug']) && file_exists($file)) {
                            ?>
                                <a href="<?= $file ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </a>
                            <?php } else { ?>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="alert('Tidak ada gambar yang diunggah.');">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </button>
                            <?php } ?>
                        </td>
                        <td><?= $data2['catatan'] ?></td>
                        <td>
                            <?php
                                $status = strtolower($data2['statuspug']);
                                if ($status == 'valid') {
                                    echo '<span class="badge badge-success">Lunas</span>';
                                } elseif ($status == 'cicilan') {
                                    echo '<span class="badge badge-info">Cicilan</span>';
                                } else {
                                    echo '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
                                }
                            ?>
                        </td>
                        <td>
                            <a href="cetak_kwitansiug.php?id=<?= $data2['id_buktiug'] ?>" class="btn btn-sm btn-info" target="_blank">Cetak Kwitansi</a>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="16" class="text-center">Belum ada pembayaran yang diverifikasi.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <!-- Fitur menampilkan berapa data -->
    <div class="d-flex justify-content-between align-items-center mt-3">
    <div id="entryInfo" class="font-weight-bold text-dark"></div>
        <!-- Fitur sebelum dan selanjutnya -->
        <div class="d-flex justify-content-end align-items-center mt-3" id="paginationControls">
            <button id="prevPage" class="btn btn-outline-dark font-weight-bold btn-sm mr-2">Sebeleumnya</button>
                <span id="currentPage" class="font-weight-bold">1</span>
            <button id="nextPage" class="btn btn-outline-dark font-weight-bold btn-sm ml-2">Selanjutnya</button>
        </div>
    </div>
</div>

<!-- SCRIPT JQUERY -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- SCRIPT TAMPILKAN, FILTER, PENCARIAN -->
<script>
    $(document).ready(function () {
        var currentPage = 1;

        function applyFilters() {
            var searchValue = $('#searchInput').val().toLowerCase();
            var selectedYear = $('#filterTahun').val().toLowerCase();
            var showCount = parseInt($('#showEntries').val());
            var rows = $('#dataTable tbody tr');
            var matchedRows = [];

            rows.each(function () {
                var row = $(this);
                var rowText = row.text().toLowerCase();
                var tahunAjaran = row.children().eq(7).text().toLowerCase(); // kolom ke-8

                // Filter berdasarkan pencarian dan tahun ajaran
                var matchSearch = rowText.indexOf(searchValue) > -1;
                var matchYear = (selectedYear === '' || tahunAjaran === selectedYear);

                if (matchSearch && matchYear) {
                    matchedRows.push(this);
                }
                row.hide(); // Sembunyikan semua dulu
            });

            var totalPages = Math.ceil(matchedRows.length / showCount);
            if (currentPage > totalPages) {
                currentPage = totalPages || 1;
            }

            var start = (currentPage - 1) * showCount;
            var end = showCount === -1 ? matchedRows.length : start + showCount;

            if (showCount === -1) {
                $(matchedRows).show();
                $('#paginationControls').hide();
                $('#entryInfo').text(`Menampilkan 1 sampai ${matchedRows.length} dari ${matchedRows.length} data`);
            } else {
                $('#paginationControls').show();
                $(matchedRows).slice(start, end).show();

                var startEntry = matchedRows.length === 0 ? 0 : start + 1;
                var endEntry = end > matchedRows.length ? matchedRows.length : end;
                $('#entryInfo').text(`Menampilkan ${startEntry} sampai ${endEntry} dari ${matchedRows.length} data`);
            }

            $('#currentPage').text(currentPage);
            $('#prevPage').prop('disabled', currentPage === 1);
            $('#nextPage').prop('disabled', currentPage === totalPages || totalPages === 0);
        }

        // Event-event
        $('#searchInput').on('keyup', function () {
            currentPage = 1;
            applyFilters();
        });

        $('#showEntries').on('change', function () {
            currentPage = 1;
            applyFilters();
        });

        $('#filterTahun').on('change', function () {
            currentPage = 1;
            applyFilters();
        });

        $('#prevPage').on('click', function () {
            if (currentPage > 1) {
                currentPage--;
                applyFilters();
            }
        });

        $('#nextPage').on('click', function () {
            var showCount = parseInt($('#showEntries').val());
            var visibleRows = $('#dataTable tbody tr').filter(function () {
                var rowText = $(this).text().toLowerCase();
                var tahunAjaran = $(this).children().eq(7).text().toLowerCase();
                var selectedYear = $('#filterTahun').val().toLowerCase();
                var matchSearch = rowText.indexOf($('#searchInput').val().toLowerCase()) > -1;
                var matchYear = (selectedYear === '' || tahunAjaran === selectedYear);
                return matchSearch && matchYear;
            });
            var totalPages = Math.ceil(visibleRows.length / showCount);
            if (currentPage < totalPages) {
                currentPage++;
                applyFilters();
            }
        });

        // Jalankan saat halaman dimuat
        applyFilters();
    });
</script>