<?php
include 'koneksii.php';

// Ambil tahun ajaran dari siswa yang aktif (otomatis)
$tahunAktifQuery = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_siswa WHERE status = 'aktif' ORDER BY tahun_ajaran DESC LIMIT 1");
$tahunAktifRow = mysqli_fetch_assoc($tahunAktifQuery);
$tahun_aktif_display = $tahunAktifRow ? $tahunAktifRow['tahun_ajaran'] : 'Belum Ada';

// Proses Ganti Tahun Ajaran
if (isset($_POST['ganti_tahun']) && !empty($_POST['tahun_baru'])) {
    $tahun_baru = mysqli_real_escape_string($db, $_POST['tahun_baru']);

    preg_match('/^(\d{4})/', $tahun_aktif_display, $matchAktif);
    preg_match('/^(\d{4})/', $tahun_baru, $matchBaru);

    if (isset($matchAktif[1]) && isset($matchBaru[1])) {
        $tahun_aktif_awal = (int)$matchAktif[1];
        $tahun_baru_awal  = (int)$matchBaru[1];

        if ($tahun_baru_awal !== $tahun_aktif_awal + 1) {
            echo "<script>alert('Tahun ajaran baru harus setelah ($tahun_aktif_display), yaitu " . ($tahun_aktif_awal + 1) . "/" . ($tahun_aktif_awal + 2) . "'); window.location.href='?page=data_siswa';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Klik \"Tambah\" terlebih dahulu jika tidak ada tahun ajaran selanjutnya'); window.location.href='?page=data_siswa';</script>";
        exit;
    }

    $query = mysqli_query($db, "SELECT id_siswa, kelas FROM tb_siswa WHERE status='aktif'");
    while ($siswa = mysqli_fetch_assoc($query)) {
        $id_siswa = $siswa['id_siswa'];
        $kelas_lama = $siswa['kelas'];
        $status_baru = 'aktif';

        preg_match('/^(\d+)/', $kelas_lama, $matches);

        if (isset($matches[1])) {
            $angka_kelas = (int)$matches[1];
            $sisa_kelas = substr($kelas_lama, strlen($matches[1]));

            if ($angka_kelas == 9) {
                $kelas_baru = 'Lulus SMP';
                $status_baru = 'lulus';
            } else {
                $kelas_baru = ($angka_kelas + 1) . $sisa_kelas;
            }
        } else {
            $kelas_baru = $kelas_lama;
        }

        mysqli_query($db, "UPDATE tb_siswa 
            SET tahun_ajaran='$tahun_baru', kelas='$kelas_baru', status='$status_baru' 
            WHERE id_siswa='$id_siswa'");
    }

    echo "<script>alert('Tahun ajaran berhasil diganti ke $tahun_baru dan kelas siswa aktif dinaikkan.'); window.location.href='?page=data_siswa';</script>";
}

// 🔥 Proses Hapus Semua Berdasarkan Angkatan
if (isset($_POST['hapus_angkatan']) && !empty($_POST['angkatan_hapus'])) {
    $angkatan = mysqli_real_escape_string($db, $_POST['angkatan_hapus']);
    $hapus = mysqli_query($db, "DELETE FROM tb_siswa WHERE angkatan = '$angkatan'");

    if ($hapus) {
        echo "<script>alert('Semua siswa angkatan $angkatan berhasil dihapus.'); window.location.href='?page=data_siswa';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data.');</script>";
    }
}

// Ambil data semua siswa
$query = mysqli_query($db, "SELECT * FROM tb_siswa ORDER BY id_siswa DESC");
?>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Data Siswa</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
    margin: 0; font-weight: 700; 
    color: #28a745; 
}
table.table thead th { 
    background-color: #28a745; 
    color: #ffffff; font-weight: bold; 
}
table.table tbody td { 
    color: #212529; font-size: 15px; 
    vertical-align: middle; 
}
</style>

<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-user-graduate mr-2"></i> Data Siswa</h4>
        </div>
        <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">

            <div>
                <a href="?page=tambah_siswa" class="btn btn-success font-weight-bold mr-2">
                    <i class="fas fa-plus-circle"></i> Tambah Data Siswa
                </a>
                <a href="?page=import_siswa" class="btn btn-primary font-weight-bold mr-2">
                    <i class="fas fa-file-import"></i> Import dari Excel
                </a>
                <button class="btn btn-warning font-weight-bold mr-2" data-toggle="modal" data-target="#gantiTahunModal">
                    <i class="fas fa-calendar-alt"></i> Ganti Tahun Ajaran
                </button>
            </div>
                <!-- Form Hapus Angkatan -->
                <form method="POST" class="d-flex" onsubmit="return confirm('Yakin ingin menghapus semua siswa angkatan ini?')">
                    <select name="angkatan_hapus" class="form-control form-control-sm mr-2" required>
                        <option value="">Pilih Angkatan</option>
                        <?php
                        $angkatanList = mysqli_query($db, "SELECT DISTINCT angkatan FROM tb_siswa ORDER BY angkatan DESC");
                        while ($a = mysqli_fetch_assoc($angkatanList)) {
                            echo '<option value="'.$a['angkatan'].'">'.$a['angkatan'].'</option>';
                        }
                        ?>
                    </select>
                    <button type="submit" name="hapus_angkatan" class="btn btn-danger" title="Hapus per Angkatan">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        <!-- Tahun Ajaran Aktif -->
        <div style="text-align: center; margin-top: 10px; font-size: 25px; font-weight: bold; color: #198754;">
          Tahun Ajaran Aktif <?= $tahun_aktif_display; ?>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
            <div class="d-flex align-items-center mb-2 flex-wrap">
                <!-- Filter Tampilkan Data -->
                <div class="d-flex align-items-center mr-3 mb-2">
                    <label for="showEntries" class="mr-2 font-weight-bold mb-0">Tampilkan :</label>
                    <select id="showEntries" class="form-control form-control-sm" style="width: auto;">
                        <option value="10">10 data</option>
                        <option value="25">25 data</option>
                        <option value="50">50 data</option>
                        <option value="100">100 data</option>
                        <option value="-1">Semua data</option>
                    </select>
                </div>

                <!-- Filter Kelas -->
                <div class="d-flex align-items-center mb-2">
                    <label for="filterKelas" class="mr-2 font-weight-bold mb-0">Kelas :</label>
                    <select id="filterKelas" class="form-control form-control-sm" style="width: auto;">
                        <option value="">Semua</option>
                        <?php
                        // Ambil daftar kelas unik dari database
                        $kelasQuery = mysqli_query($db, "SELECT DISTINCT kelas FROM tb_siswa ORDER BY kelas ASC");
                        while ($row = mysqli_fetch_assoc($kelasQuery)) {
                            echo "<option value=\"" . htmlspecialchars($row['kelas']) . "\">" . htmlspecialchars($row['kelas']) . "</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <!-- Fitur Pencarian -->
            <div class="d-flex align-items-center mb-2">
                <label for="searchInput" class="mr-2 font-weight-bold mb-0">Pencarian :</label>
                <input type="text" id="searchInput" class="form-control form-control-sm" style="width: 200px;" placeholder="Cari...">
            </div>
        </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Angkatan</th>
                            <th>Tahun Ajaran</th>
                            <th>Nama Wali Siswa</th>
                            <th>Status</th>
                            <th style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $data['nis']; ?></td>
                            <td><?= $data['nm_siswa']; ?></td>
                            <td><?= $data['kelas']; ?></td>
                            <td><?= $data['angkatan']; ?></td>
                            <td><?= $data['tahun_ajaran']; ?></td>
                            <td><?= $data['nm_walisiswa']; ?></td>
                            <td>
                                <?php
                                $status = strtolower($data['status']);

                                $badge = ($status == 'aktif') ? 'success' :
                                         (($status == 'nonaktif') ? 'danger' :
                                         (($status == 'pindah') ? 'warning' : 'secondary'));

                                $label = ($status == 'aktif') ? 'Aktif' :
                                         (($status == 'nonaktif') ? 'Nonaktif' :
                                         (($status == 'pindah') ? 'Pindah' : ucfirst($data['status'])));

                                echo '<span class="badge badge-' . $badge . '">' . $label . '</span>';
                                ?>
                            </td>
                            <td>
                                <a href="?page=detail_siswa&id=<?= $data['id_siswa']; ?>" class="btn btn-sm btn-info">Detail</a>
                                <a href="?page=edit_siswa&id=<?= $data['id_siswa']; ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="hapus_siswa.php?id=<?= $data['id_siswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data siswa ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                        <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data siswa.</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
                <!-- Fitur menampilkan berapa data -->
            <div class="d-flex justify-content-between align-items-center mt-3">
            <div id="entryInfo" class="font-weight text-dark"></div>
                <!-- Fitur sebelum dan selanjutnya -->
                <div class="d-flex justify-content-end align-items-center mt-3" id="paginationControls">
                    <button id="prevPage" class="btn btn-outline-dark font-weight-bold btn-sm mr-2">Sebeleumnya</button>
                        <span id="currentPage" class="font-weight-bold">1</span>
                    <button id="nextPage" class="btn btn-outline-dark font-weight-bold btn-sm ml-2">Selanjutnya</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Ganti Tahun Ajaran -->
<div class="modal fade" id="gantiTahunModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST">
      <div class="modal-content">
        <div class="modal-header bg-warning text-white">
          <h5 class="modal-title">Ganti Tahun Ajaran Aktif</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">

          <?php
          $tarifList = mysqli_query($db, "SELECT * FROM tb_tarif ORDER BY tahun_ajaran DESC");
          ?>

          <div class="form-group">
            <label>Pilih Tahun Ajaran Baru :</label>
            <select name="tahun_baru" class="form-control" required onchange="tampilkanTarifModal(this)">
              <option value="">-- Pilih Tahun Ajaran --</option>
              <?php while ($t = mysqli_fetch_assoc($tarifList)) : ?>
                <option value="<?= $t['tahun_ajaran'] ?>"
                  data-spp="<?= $t['spp_bulanan'] ?>"
                  data-gedung="<?= $t['uang_gedung'] ?>">
                  <?= $t['tahun_ajaran'] ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

        <!-- Info Tarif -->
        <div id="infoTarifModal" class="mt-3" style="display:none; border: 1px solid #ccc; border-radius: 6px; padding: 15px; background: #f9f9f9;">
          <h6 style="font-weight: 600; color: #28a745; margin-bottom: 12px;">Info Tarif Tahun Ajaran Terpilih</h6>
          <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span>Tarif Uang Gedung</span>
            <span id="modalGedung" style="font-weight: bold;">Rp -</span>
          </div>
          <hr style="margin: 8px 0;">
          <div style="display: flex; justify-content: space-between;">
            <span>Tarif SPP Bulanan</span>
            <span id="modalSPP" style="font-weight: bold;">Rp -</span>
          </div>
        </div>

        <!-- Button -->
        </div>
        <div class="modal-footer">
            <a href="?page=tarif_pembayaran" class="btn btn-success mr-auto">Tambah</a>
          <button type="submit" name="ganti_tahun" class="btn btn-warning">Proses</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- JS Modal Bootstrap -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function tampilkanTarifModal(select) {
  const spp = select.options[select.selectedIndex].getAttribute('data-spp');
  const gedung = select.options[select.selectedIndex].getAttribute('data-gedung');

  if (spp && gedung) {
    document.getElementById('infoTarifModal').style.display = 'block';
    document.getElementById('modalSPP').innerText = 'Rp ' + parseInt(spp).toLocaleString();
    document.getElementById('modalGedung').innerText = 'Rp ' + parseInt(gedung).toLocaleString();
  } else {
    document.getElementById('infoTarifModal').style.display = 'none';
  }
}
</script>

<script>
    $(document).ready(function () {
        var currentPage = 1;

        function applyFilters() {
            var searchValue = $('#searchInput').val().toLowerCase();
            var filterKelas = $('#filterKelas').val().toLowerCase();
            var showCount = parseInt($('#showEntries').val());
            var rows = $('#dataTable tbody tr');
            var matchedRows = [];

            rows.each(function () {
                var row = $(this);
                var rowText = row.text().toLowerCase();
                var rowKelas = row.children().eq(3).text().toLowerCase();

                var matchSearch = rowText.indexOf(searchValue) > -1;
                var matchKelas = (filterKelas === '' || rowKelas === filterKelas);

                if (matchSearch && matchKelas) {
                    matchedRows.push(this);
                }
                row.hide();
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

        // Event: Search
        $('#searchInput').on('keyup', function () {
            currentPage = 1;
            applyFilters();
        });

        // Event: Tampilkan Jumlah Data
        $('#showEntries').on('change', function () {
            currentPage = 1;
            applyFilters();
        });

        // Event: Filter Kelas
        $('#filterKelas').on('change', function () {
            currentPage = 1;
            applyFilters();
        });

        // Event: Tombol Sebelumnya
        $('#prevPage').on('click', function () {
            if (currentPage > 1) {
                currentPage--;
                applyFilters();
            }
        });

        // Event: Tombol Selanjutnya
        $('#nextPage').on('click', function () {
            var showCount = parseInt($('#showEntries').val());
            var totalRows = $('#dataTable tbody tr').filter(function () {
                var rowText = $(this).text().toLowerCase();
                var rowKelas = $(this).children().eq(4).text().toLowerCase();
                var filterKelas = $('#filterKelas').val().toLowerCase();
                var matchSearch = rowText.indexOf($('#searchInput').val().toLowerCase()) > -1;
                var matchKelas = (filterKelas === '' || rowKelas === filterKelas);
                return matchSearch && matchKelas;
            }).length;

            var totalPages = Math.ceil(totalRows / showCount);
            if (currentPage < totalPages) {
                currentPage++;
                applyFilters();
            }
        });

        // Load pertama kali
        applyFilters();
    });
</script>