<?php
include 'koneksii.php';

$siswa = null;
$tarifUG = 0;
$totalBayar = 0;
$sisaUG = 0;

// --- BAGIAN 1: PEMROSESAN FORM PEMBAYARAN (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['bayar'])) {
    // Ambil data dari form
    $id_user = mysqli_real_escape_string($db, $_POST['id_user']);
    $nis = mysqli_real_escape_string($db, $_POST['nis']);
    $nm_walisiswa = mysqli_real_escape_string($db, $_POST['nm_walisiswa']);
    $nm_siswa = mysqli_real_escape_string($db, $_POST['nm_siswa']);
    $kelas = mysqli_real_escape_string($db, $_POST['kelas']);
    $angkatan = mysqli_real_escape_string($db, $_POST['angkatan']);
    $tahun_ajaran = mysqli_real_escape_string($db, $_POST['tahun_ajaran']);
    $jenis_bayarpug = mysqli_real_escape_string($db, $_POST['jenis_bayarpug']);
    $jumlah_bayarpug = floatval(str_replace(['.', ','], '', $_POST['jumlah_bayarpug']));
    $metode_bayarpug = mysqli_real_escape_string($db, $_POST['metode_bayarpug']);
    $catatan = mysqli_real_escape_string($db, $_POST['catatan']);
    $tanggal_bayarpug = date('Y-m-d');
    
    // Hitung total bayar terbaru
    $qTotalBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar FROM tb_buktiug WHERE nis = '$nis' AND statuspug IN ('valid', 'Cicilan')");
    $totalBayarSekarang = mysqli_fetch_assoc($qTotalBayar)['total_bayar'] ?? 0;
    
    // Ambil tarif UG berdasarkan angkatan
    $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
    $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
    $tarifUGSekarang = mysqli_fetch_assoc($tarifQuery)['uang_gedung'] ?? 0;
    
    // Tentukan status pembayaran otomatis
    $sisaSetelahBayar = floatval($tarifUGSekarang) - (floatval($totalBayarSekarang) + floatval($jumlah_bayarpug));
    $status_bayarpug = ($sisaSetelahBayar <= 0) ? 'valid' : 'Cicilan';

    // Tangani unggah file bukti (sekarang opsional)
    $folder = 'upload/buktiug/';
    $bukti = $_FILES['bukti_bayarpug']['name'];
    $tmp = $_FILES['bukti_bayarpug']['tmp_name'];

    // Cek jika file diunggah
    if (!empty($bukti)) {
        // Ambil ekstensi file
        $ekstensi = pathinfo($bukti, PATHINFO_EXTENSION);

        // Buat nama file baru yang rapi
        $nama_baru = 'bukti_uanggedung_' . date('YmdHis') . '.' . $ekstensi;
        $tujuan = $folder . $nama_baru;

        // Proses upload
        if (move_uploaded_file($tmp, $tujuan)) {
            $bukti_bayarpug = $nama_baru; // Simpan nama file saja
        } else {
            $bukti_bayarpug = ''; // Jika gagal upload
        }
    } else {
        $bukti_bayarpug = ''; // Jika tidak ada file yang dipilih
    }
        
    // Siapkan query dengan prepared statement
    $sql = "INSERT INTO tb_buktiug (
            id_user, nis, nm_walisiswa, nm_siswa, kelas, angkatan, tahun_ajaran, 
            tanggal_bayarpug, jenis_bayarpug, jumlah_bayarpug, metode_bayarpug, 
            bukti_bayarpug, catatan, statuspug
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                 
    $stmt = $db->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("issssssssdssss", 
            $id_user, $nis, $nm_walisiswa, $nm_siswa, $kelas, $angkatan, $tahun_ajaran, 
            $tanggal_bayarpug, $jenis_bayarpug, $jumlah_bayarpug, $metode_bayarpug, 
            $bukti_bayarpug, $catatan, $status_bayarpug
        );
        
        if ($stmt->execute()) {
            echo "<script>alert('Pembayaran berhasil disimpan!'); window.location='?page=tb_buktiug';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat menyimpan data: " . $stmt->error . "'); window.location='?page=tb_buktiug';</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Terjadi kesalahan pada prepared statement.'); window.location='?page=tb_buktiug';</script>";
    }
    exit();
}

// --- BAGIAN 2: PENGAMBILAN DATA SISWA (GET) ---
if (isset($_GET['nis'])) {
    $nis = mysqli_real_escape_string($db, $_GET['nis']);
    
    // Ambil data siswa
    $q = mysqli_query($db, "SELECT * FROM tb_siswa WHERE nis='$nis' LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        $siswa = mysqli_fetch_assoc($q); // Ambil data siswa dulu

        // Ambil tarif UG berdasarkan ANGKATAN
        $angkatan = $siswa['angkatan'];
        $tahunAjaranAwal = $angkatan . '/' . ($angkatan + 1);
        $tarifQuery = mysqli_query($db, "SELECT uang_gedung FROM tb_tarif WHERE tahun_ajaran = '$tahunAjaranAwal' LIMIT 1");
        $tarif = mysqli_fetch_assoc($tarifQuery);
        $tarifUG = $tarif['uang_gedung'] ?? 0;
        
        // Hitung total yang sudah dibayar
        $qTotalBayar = mysqli_query($db, "SELECT SUM(jumlah_bayarpug) AS total_bayar FROM tb_buktiug WHERE nis = '$nis' AND statuspug IN ('valid', 'Cicilan')");
        $totalBayar = mysqli_fetch_assoc($qTotalBayar)['total_bayar'] ?? 0;
        
        // Hitung sisa
        $sisaUG = $tarifUG - $totalBayar;
        if ($sisaUG < 0) $sisaUG = 0;
        
        // Cek apakah sudah lunas
        if ($sisaUG <= 0) {
            echo "<script>alert('Uang Gedung siswa ini sudah lunas.'); window.location='?page=tb_buktiug';</script>";
            exit;
        }

    } else {
        echo "<script>alert('Data siswa tidak ditemukan!'); window.location='?page=tb_buktiug';</script>";
        exit;
    }
} else {
    echo "<script>alert('NIS tidak ditemukan!'); window.location='?page=tb_buktiug';</script>";
    exit;
}

?>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bayar Uang Gedung</title>

<style>
    table.table th, table.table td {
        color: #212529;
        font-weight: 500;
        font-size: 15px;
    }
</style>

<div class="container-fluid" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <?php if ($siswa): ?>
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-user-graduate mr-2"></i> Data Siswa</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>NIS</th><td><?= htmlspecialchars($siswa['nis']) ?></td></tr>
                <tr><th>Nama Siswa</th><td><?= htmlspecialchars($siswa['nm_siswa']) ?></td></tr>
                <tr><th>Kelas</th><td><?= htmlspecialchars($siswa['kelas']) ?></td></tr>
                <tr><th>Angkatan</th><td><?= htmlspecialchars($siswa['angkatan']) ?></td></tr>
                <tr><th>Tahun Ajaran</th><td><?= htmlspecialchars($siswa['tahun_ajaran']) ?></td></tr>
                <tr><th>Nama Wali</th><td><?= htmlspecialchars($siswa['nm_walisiswa']) ?></td></tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <?php
                        $status = strtolower($siswa['status']);
                        $badge = ($status == 'aktif') ? 'success' : (($status == 'nonaktif') ? 'danger' : (($status == 'pindah') ? 'warning' : 'secondary'));
                        $label = ucfirst($status);
                        echo '<span class="badge badge-' . $badge . '">' . htmlspecialchars($label) . '</span>';
                        ?>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold"><i class="fas fa-money-bill-wave mr-2"></i> Form Pembayaran Uang Gedung</h4>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
                <input type="hidden" name="id_user" value="<?= htmlspecialchars($siswa['id_user']) ?>">
                <input type="hidden" name="nis" value="<?= htmlspecialchars($siswa['nis']) ?>">
                <input type="hidden" name="nm_walisiswa" value="<?= htmlspecialchars($siswa['nm_walisiswa']) ?>">
                <input type="hidden" name="nm_siswa" value="<?= htmlspecialchars($siswa['nm_siswa']) ?>">
                <input type="hidden" name="kelas" value="<?= htmlspecialchars($siswa['kelas']) ?>">
                <input type="hidden" name="angkatan" value="<?= htmlspecialchars($siswa['angkatan']) ?>">
                <input type="hidden" name="tahun_ajaran" value="<?= htmlspecialchars($siswa['tahun_ajaran']) ?>">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tanggal Bayar</label>
                    <input type="text" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="jenis_bayarpug"><strong>Jenis Pembayaran</strong></label>
                    <select class="form-control" name="jenis_bayarpug" id="jenis_bayarpug" onchange="updateForm()" required>
                        <option value="">-- Pilih Jenis Pembayaran --</option>
                        <option value="Lunas" id="optionLunas">Lunas</option>
                        <option value="Cicilan" id="optionCicilan">Cicilan</option>
                    </select>
                </div>

                <div class="form-group" id="jumlah_lunas_section" style="display: none;">
                    <label><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" readonly id="display_lunas" value="">
                    <input type="hidden" name="jumlah_bayarpug" id="hidden_lunas" value="">
                </div>

                <div class="form-group" id="jumlah_cicilan_section" style="display: none;">
                    <label for="jumlah_cicilan"><strong>Jumlah Bayar</strong></label>
                    <input type="text" class="form-control" id="jumlah_cicilan" oninput="formatDanHitung()">
                    <input type="hidden" name="jumlah_bayarpug" id="jumlah_bayarpug_hidden" value="">
                </div>
                
                <div class="form-group" id="sisa_pembayaran_section" style="display: none;">
                    <label><strong>Sisa Yang Harus Dibayarkan</strong></label>
                    <input type="text" class="form-control" id="sisa_display" readonly>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Metode Pembayaran</label>
                    <select name="metode_bayarpug" class="form-control" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Unggah Bukti Pembayaran (opsional)</label>
                    <input type="file" name="bukti_bayarpug" accept="image/*" class="form-control">
                </div>

                <div class="form-group" id="catatan_section" style="display: none;">
                    <label class="font-weight-bold text-dark">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3" placeholder="Masukkan keterangan (contoh: Cicilan ke 1, dst)"></textarea>
                </div>
                
                <div class="text-right">
                    <button type="submit" name="bayar" class="btn font-weight-bold text-white" style="background-color: #28a745;">Bayar Sekarang</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
    const tarifUG = <?= json_encode($tarifUG) ?>;
    const totalBayar = <?= json_encode($totalBayar) ?>;
    const sisaUG = <?= json_encode($sisaUG) ?>;

    function formatRupiah(angka) {
        if (!angka && angka !== 0) return "Rp. 0";
        const number_string = angka.toString().replace(/[^,\d]/g, '');
        const split = number_string.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp. ' + rupiah;
    }

    function updateForm() {
        const jenis = document.getElementById("jenis_bayarpug").value;
        const catatanInput = document.getElementsByName("catatan")[0];

        // Atur atribut name="" pada kedua input teks agar hanya satu yang terkirim
        document.getElementById("hidden_lunas").disabled = true;
        document.getElementById("jumlah_bayarpug_hidden").disabled = true;

        // Sembunyikan semua bagian yang tidak diperlukan
        document.getElementById("jumlah_lunas_section").style.display = "none";
        document.getElementById("jumlah_cicilan_section").style.display = "none";
        document.getElementById("sisa_pembayaran_section").style.display = "none";
        document.getElementById("catatan_section").style.display = "none";

        // Reset nilai
        document.getElementById("hidden_lunas").value = "";
        document.getElementById("jumlah_bayarpug_hidden").value = "";
        document.getElementById("jumlah_cicilan").value = "";
        catatanInput.value = ""; // Pastikan catatan kosong saat opsi berganti

        if (jenis === "Lunas") {
            document.getElementById("jumlah_lunas_section").style.display = "block";
            document.getElementById("catatan_section").style.display = "block";
            // Set value dan name untuk input lunas
            document.getElementById("display_lunas").value = formatRupiah(sisaUG);
            document.getElementById("hidden_lunas").value = sisaUG;
            document.getElementById("hidden_lunas").disabled = false;
        } else if (jenis === "Cicilan") {
            document.getElementById("jumlah_cicilan_section").style.display = "block";
            document.getElementById("sisa_pembayaran_section").style.display = "block";
            document.getElementById("catatan_section").style.display = "block";
            // Set name untuk input cicilan
            document.getElementById("sisa_display").value = formatRupiah(sisaUG);
            document.getElementById("jumlah_bayarpug_hidden").disabled = false;
        }
    }

    function formatDanHitung() {
        const input = document.getElementById("jumlah_cicilan");
        const raw = input.value.replace(/[^0-9]/g, '');
        const angka = parseInt(raw) || 0;
        const jumlahValid = Math.min(angka, sisaUG);

        input.value = formatRupiah(jumlahValid);
        document.getElementById("jumlah_bayarpug_hidden").value = jumlahValid;

        const sisa = Math.max(0, sisaUG - jumlahValid);
        document.getElementById("sisa_display").value = formatRupiah(sisa);
    }
    
    // Fungsi validasi form sebelum dikirim dan menambahkan awalan "~B. "
    function validateForm() {
        const jenis = document.getElementById("jenis_bayarpug").value;
        const catatanInput = document.getElementsByName("catatan")[0];

        if (jenis === "Cicilan") {
            const jumlahCicilan = document.getElementById("jumlah_cicilan").value;
            if (jumlahCicilan === "" || jumlahCicilan === "Rp. 0") {
                alert("Mohon masukkan jumlah pembayaran cicilan.");
                return false;
            }
        }
        
        // --- KODE PERBAIKAN DI SINI ---
        // Tambahkan awalan "~B. " sebelum form disubmit
        let catatanValue = catatanInput.value.trim();
        if (!catatanValue.startsWith("~B.")) {
            catatanInput.value = "~B. " + catatanValue;
        }
        // --- AKHIR KODE PERBAIKAN ---

        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const jenisBayarSelect = document.getElementById("jenis_bayarpug");
        const optionLunas = document.getElementById("optionLunas");
        
        if (totalBayar > 0) {
            jenisBayarSelect.value = "Cicilan";
            if (optionLunas) optionLunas.style.display = "none";
        } else {
            jenisBayarSelect.value = "";
        }
        updateForm();
    });
</script>