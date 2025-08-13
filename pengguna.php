<?php
include 'koneksii.php';

// Ambil data dari tabel user saja
$query = mysqli_query($db, "SELECT * FROM user ORDER BY waktu_dibuat DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pengguna</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #dfdfdf; 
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

<div class="container-fluid main" style="padding-left:5px; padding-right:3px; padding-top:15px;">
    <div class="card shadow mb-5">
        <div class="card-header-custom">
            <h4><i class="fas fa-user-cog mr-2"></i>Data Pengguna</h4>
        </div>

        <div class="card-body">
            <a href="?page=tambah_pengguna" class="btn btn-success font-weight-bold mb-3 mr-2">
                <i class="fas fa-plus-circle"></i> Tambah Pengguna
            </a>
            <a href="?page=import_pengguna" class="btn btn-primary font-weight-bold mb-3">
                <i class="fas fa-file-import"></i> Import Pengguna
            </a>

            <!-- Filter dan Pencarian -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div class="d-flex align-items-center mb-2">
                    <label for="showEntries" class="mr-2 font-weight-bold mb-0">Tampilkan :</label>
                    <select id="showEntries" class="form-control form-control-sm" style="width: auto;">
                        <option value="10">10 data</option>
                        <option value="25">25 data</option>
                        <option value="50">50 data</option>
                        <option value="100">100 data</option>
                        <option value="-1">Semua data</option>
                    </select>
                </div>

                <div class="d-flex align-items-center mb-2">
                    <label for="searchInput" class="mr-2 font-weight-bold mb-0">Pencarian :</label>
                    <input type="text" id="searchInput" class="form-control form-control-sm" style="width: 200px;" placeholder="Cari...">
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID User</th>
                            <th>Username</th>
                            <th>Nama Pengguna</th>
                            <th>Level</th>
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
                                <td><?= htmlspecialchars($data['id_user']) ?></td>
                                <td><?= htmlspecialchars($data['username']) ?></td>
                                <td><?= htmlspecialchars($data['nama']) ?></td>
                                <td>
                                    <?php
                                    if ($data['level'] == 1) echo "Bendahara";
                                    elseif ($data['level'] == 2) echo "Wali Siswa";
                                    else echo "Kepala Sekolah";
                                    ?>
                                </td>
                                <td>
                                    <a href="?page=edit_pengguna&id=<?= $data['id_user'] ?>" class="btn btn-warning btn-sm">Ubah</a>
                                    <a href="hapus_pengguna.php?id=<?= $data['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus pengguna ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (mysqli_num_rows($query) == 0) { ?>
                            <tr><td colspan="6" class="text-center text-muted">Belum ada pengguna.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Info dan Navigasi -->
            <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                <div id="entryInfo" class="font-weight text-dark mb-2"></div>
                <div class="d-flex justify-content-end align-items-center mb-2" id="paginationControls">
                    <button id="prevPage" class="btn btn-outline-dark btn-sm mr-2">Sebelumnya</button>
                    <span id="currentPage" class="font-weight-bold">1</span>
                    <button id="nextPage" class="btn btn-outline-dark btn-sm ml-2">Selanjutnya</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        var currentPage = 1;

        function applyFilters() {
            var searchValue = $('#searchInput').val().toLowerCase();
            var showCount = parseInt($('#showEntries').val());
            var rows = $('#dataTable tbody tr');
            var matchedRows = [];

            rows.each(function () {
                var row = $(this);
                var rowText = row.text().toLowerCase();

                if (rowText.includes(searchValue)) {
                    matchedRows.push(this);
                    row.hide();
                } else {
                    row.hide();
                }
            });

            var totalPages = Math.ceil(matchedRows.length / showCount);
            if (currentPage > totalPages) currentPage = totalPages || 1;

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
            $('#nextPage').prop('disabled', currentPage >= totalPages || totalPages === 0);
        }

        $('#searchInput, #showEntries').on('keyup change', function () {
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
            currentPage++;
            applyFilters();
        });

        applyFilters(); // Jalankan pertama kali
    });
</script>

</body>
</html>