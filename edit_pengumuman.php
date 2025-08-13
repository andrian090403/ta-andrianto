<?php
include 'koneksii.php';

// Proses Update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengumuman = $_POST['id_pengumuman'];
    $judul = $_POST['judul_pengumuman'];
    $tanggal = $_POST['tanggal_buat'];
    $pembuat = $_POST['nm_pembuat'];
    $isi = $_POST['isi_pengumuman'];

    $query = "UPDATE tb_pengumuman SET 
                judul_pengumuman = '$judul', 
                tanggal_buat = '$tanggal', 
                nm_pembuat = '$pembuat', 
                isi_pengumuman = '$isi' 
              WHERE id_pengumuman = '$id_pengumuman'";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Pengumuman berhasil diubah!'); window.location.href='?page=pengumuman';</script>";
    } else {
        echo "<script>alert('Gagal mengubah pengumuman');</script>";
    }
    exit;
}

// Ambil data berdasarkan ID
$id = $_GET['id'];
$query = mysqli_query($db, "SELECT * FROM tb_pengumuman WHERE id_pengumuman = '$id'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='?page=pengumuman';</script>";
    exit;
}
?>

<!-- Tampilan Form Ubah -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Ubah Pengumuman</title>

<style>
    input.form-control,
    textarea.form-control {
        color: #212529; 
    }

    input::placeholder,
    textarea::placeholder {
        color: #212529; 
    }
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #28a745;">
            <h4 class="m-0 font-weight-bold">
                <i class="fas fa-edit mr-2"></i> Ubah Pengumuman
            </h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <input type="hidden" name="id_pengumuman" value="<?= $data['id_pengumuman'] ?>">

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Judul Pengumuman</label>
                    <input type="text" class="form-control" name="judul_pengumuman" value="<?= htmlspecialchars($data['judul_pengumuman']) ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Tanggal Buat</label>
                    <input type="date" class="form-control" name="tanggal_buat" value="<?= $data['tanggal_buat'] ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Nama Pembuat</label>
                    <input type="text" class="form-control" name="nm_pembuat" value="<?= htmlspecialchars($data['nm_pembuat']) ?>" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold text-dark">Isi Pengumuman</label>
                    <textarea class="form-control" name="isi_pengumuman" rows="9" required><?= htmlspecialchars($data['isi_pengumuman']) ?></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="btn font-weight-bold text-white" style="background-color: #28a745;">Simpan Perubahan</button>
                    <button type="button" class="btn font-weight-bold text-white" style="background-color: #9e9e9e;" onclick="history.back();">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>