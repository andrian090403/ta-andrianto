<?php
include "koneksii.php";
?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>Bukti Pembayaran SPP Bulanan</title>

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
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <!-- Verifikasi Bukti -->
   <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-check-circle mr-2"></i>Verifikasi Bukti Pembayaran SPP Bulanan</h4>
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
                        <th>Bulan Bayar</th>
                        <th>Tanggal Bayar</th>
                        <th>Jumlah Bayar</th>
                        <th>Metode Bayar</th>
                        <th>Bukti Bayar</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM tb_buktispp WHERE statusspp = 'pending' ORDER BY id_buktispp DESC";
                    $query = mysqli_query($db, $sql);
                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_array($query)) {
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
                                <a href="upload/buktispp/<?= $data['bukti_bayarspp'] ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </a>
                            </td>
                            <td>
                                <a href="verifikasi_buktispp.php?id=<?= $data['id_buktispp'] ?>&status=valid" onclick="return confirm('Yakin ingin menerima bukti ini?')" class="btn btn-sm btn-success">Terima</a>
                                <button class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modalTolakSPP<?= $data['id_buktispp'] ?>">Tolak</button>
                            </td>
                        </tr>

                        <!-- Modal Tolak -->
                        <div class="modal fade" id="modalTolakSPP<?= $data['id_buktispp'] ?>" tabindex="-1" role="dialog">
                          <div class="modal-dialog" role="document">
                            <form action="verifikasi_buktispp.php" method="POST">
                              <div class="modal-content">
                                <div class="modal-header bg-danger text-white">
                                  <h5 class="modal-title">Alasan Penolakan</h5>
                                  <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                  <input type="hidden" name="id_buktispp" value="<?= $data['id_buktispp'] ?>">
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
                        echo '<tr><td colspan="14" class="text-center">Belum ada bukti pembayaran yang diunggah.</td></tr>';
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
        <form method="GET" action="admin.php"><input type="hidden" name="page" value="tb_buktispp">
            <div class="form-row align-items-center">
                <div class="col-sm-4 my-1">
                    <input type="text" class="form-control" name="cari_nis" placeholder="Masukkan NIS atau Nama Siswa" required>
                </div>
                <div class="col-auto my-1">
                    <button type="submit" class="btn btn-success font-weight-bold"><i class="fas fa-search"></i> Cari</button>
                    <a href="?page=tb_buktispp" class="btn btn-secondary"><i class="fas fa-sync-alt"></i> Reset</a>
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

<!-- Cek Pembayaran Bulanan -->
<div class="card shadow mb-4">
    <div class="card-header-custom">
        <h4><i class="fas fa-calendar-check mr-2"></i> Status Pembayaran SPP Bulanan - Tahun Ajaran <?= $dataSiswa['tahun_ajaran'] ?></h4>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <?php
            $bulan = [
                "Juli", "Agustus", "September", "Oktober", "November", "Desember",
                "Januari", "Februari", "Maret", "April", "Mei", "Juni"
            ];
            foreach ($bulan as $b) {
                $nis = $dataSiswa['nis'];
                $tahun = $dataSiswa['tahun_ajaran'];

                // Ambil status terakhir
                $cek = mysqli_query($db, "SELECT statusspp FROM tb_buktispp WHERE nis='$nis' AND tahun_ajaran='$tahun' AND bulan_bayarspp='$b' ORDER BY id_buktispp DESC LIMIT 1");
                $dataBayar = mysqli_fetch_assoc($cek);
                $statusspp = $dataBayar['statusspp'] ?? 'belum';

                // Atur warna & label status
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
                    <strong><?= $b ?></strong><br>
                    <?= $label ?>
                    <?php if (in_array($statusspp, ['belum', 'ditolak']) && strtolower($dataSiswa['status']) == 'aktif') { ?>
                        <form action="bayar_spp.php" method="POST">
                            <input type="hidden" name="nis" value="<?= $dataSiswa['nis'] ?>">
                            <input type="hidden" name="bulan" value="<?= $b ?>">
                            <input type="hidden" name="tahun_ajaran" value="<?= $tahun ?>">
                            <a href="?page=bayar_spp&nis=<?= $dataSiswa['nis'] ?>&bulan=<?= $b ?>&tahun_ajaran=<?= $tahun ?>"
                               class="btn btn-sm mt-1 py-0 px-2" style="font-size: 0.7rem; background-color: #28a745; color: white; border: none;">
                               Bayar
                            </a>
                        </form>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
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
            <h4><i class="fas fa-tasks mr-2"></i>Data Pembayaran SPP Bulanan</h4>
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
                    $tahunQuery = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp WHERE statusspp = 'valid' ORDER BY tahun_ajaran DESC");
                    while ($tahun = mysqli_fetch_assoc($tahunQuery)) {
                        echo "<option value='" . $tahun['tahun_ajaran'] . "'>" . $tahun['tahun_ajaran'] . "</option>";
                    }
                    ?>
                </select>
                </div>

                <!-- Fitur pencarian -->
                <div class="d-flex align-items-center mb-2">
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
                    $no2 = 1;
                    $sql2 = "SELECT * FROM tb_buktispp WHERE statusspp = 'valid' ORDER BY id_buktispp DESC";
                    $query2 = mysqli_query($db, $sql2);
                    if (mysqli_num_rows($query2) > 0) {
                        while ($data2 = mysqli_fetch_array($query2)) {
                    ?>
                        <tr>
                            <td><?= $no2++ ?></td>
                            <td style="display:none;"><?= $data2['id_buktispp'] ?></td>
                            <td><?= $data2['nm_walisiswa'] ?></td>
                            <td><?= $data2['nis'] ?></td>
                            <td><?= $data2['nm_siswa'] ?></td>
                            <td><?= $data2['kelas'] ?></td>
                            <td><?= $data2['angkatan'] ?></td>
                            <td><?= $data2['tahun_ajaran'] ?></td>
                            <td><?= $data2['bulan_bayarspp'] ?></td>
                            <td><?= $data2['tanggal_bayarspp'] ?></td>
                            <td>Rp. <?= number_format($data2['jumlah_bayarspp'], 0, ',', '.') ?></td>
                            <td><?= $data2['metode_bayarspp'] ?></td>
                            <td>
                                <?php
                                $file = 'upload/buktispp/' . $data2['bukti_bayarspp'];
                                if (!empty($data2['bukti_bayarspp']) && file_exists($file)) {
                                ?>
                                    <a href="<?= $file ?>" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-image"></i> Lihat Gambar
                                    </a>
                                <?php } else { ?>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="alert('Tidak ada gambar yang diunggah.');">
                                        <i class="fas fa-image"></i> Lihat Gambar
                                    </button>
                                <?php } ?>
                            </td>
                            <td><span class="badge badge-success">Lunas</span></td>
                            <td><?= $data2['catatan'] ?></td>
                            <td>
                                <a href="cetak_kwitansispp.php?id=<?= $data2['id_buktispp'] ?>" class="btn btn-sm btn-info" target="_blank">Cetak Kwitansi</a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="15" class="text-center">Belum ada pembayaran yang diverifikasi.</td></tr>';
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