<?php
include 'koneksii.php';
session_start();

// Cek user login
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='index.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];

// Cek level user
$result = mysqli_query($db, "SELECT level FROM user WHERE id_user = '$id_user'");
$userData = mysqli_fetch_assoc($result);
$level = $userData['level'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data form
    $nip = mysqli_real_escape_string($db, $_POST['nip']);
    $nama = mysqli_real_escape_string($db, $_POST['nama']);
    $tempatlahir = mysqli_real_escape_string($db, $_POST['tempatlahir']);
    $tanggallahir = mysqli_real_escape_string($db, $_POST['tanggallahir']);
    $jeniskelamin = mysqli_real_escape_string($db, $_POST['jeniskelamin']);
    $alamatrumah = mysqli_real_escape_string($db, $_POST['alamatrumah']);
    $kota = mysqli_real_escape_string($db, $_POST['kota']);
    $provinsi = mysqli_real_escape_string($db, $_POST['provinsi']);
    $nohp = mysqli_real_escape_string($db, $_POST['nohp']);
    $email = mysqli_real_escape_string($db, $_POST['email']);

    // Jika NIP kosong, set jadi '-'
    if (empty($nip)) {
        $nip = '-';
    } else {
        // Validasi NIP jika diisi (bukan '-')
        if ($nip !== '-' && !ctype_digit($nip)) {
            echo "<script>alert('NIP hanya boleh angka tanpa spasi atau karakter lain!'); window.history.back();</script>";
            exit;
        }
    }

    // Validasi tanggal lahir
    if (empty($tanggallahir)) {
        echo "<script>alert('Tanggal lahir harus diisi!'); window.history.back();</script>";
        exit;
    }

    // Cek apakah user sudah punya data profil
    $cek = mysqli_query($db, "SELECT * FROM profil WHERE id_user = '$id_user'");
    $data_lama = mysqli_fetch_assoc($cek);
    $ada_data = mysqli_num_rows($cek);

    // Proses upload foto
    $foto = '';
    if (!empty($_FILES['foto']['name'])) {
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $file_size = $_FILES['foto']['size'];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($ext, $allowed_ext)) {
            echo "<script>alert('Hanya format jpg, jpeg, png yang diperbolehkan!'); window.history.back();</script>";
            exit;
        }

        if ($file_size > $max_size) {
            echo "<script>alert('Ukuran file terlalu besar. Maksimal 2MB!'); window.history.back();</script>";
            exit;
        }

        // Hapus foto lama jika ada
        if (!empty($data_lama['foto']) && file_exists("upload/" . $data_lama['foto'])) {
            unlink("upload/" . $data_lama['foto']);
        }

        $foto = uniqid() . '.' . $ext;
        $upload_path = 'upload/' . $foto;

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
            echo "<script>alert('Gagal upload foto!'); window.history.back();</script>";
            exit;
        }
    } else {
        // Kalau tidak upload baru
        $foto = !empty($data_lama['foto']) ? $data_lama['foto'] : 'default.png';
    }

    // Simpan ke database
    if ($ada_data > 0) {
        // Update profil lama
        $sql = "UPDATE profil SET nip='$nip', nama='$nama', tempatlahir='$tempatlahir', tanggallahir='$tanggallahir',
                jeniskelamin='$jeniskelamin', alamatrumah='$alamatrumah', kota='$kota',
                provinsi='$provinsi', nohp='$nohp', email='$email', foto='$foto'
                WHERE id_user='$id_user'";
    } else {
        // Insert baru
        $sql = "INSERT INTO profil (id_user, nip, nama, tempatlahir, tanggallahir, jeniskelamin,
                alamatrumah, kota, provinsi, nohp, email, foto)
                VALUES ('$id_user', '$nip', '$nama', '$tempatlahir', '$tanggallahir', '$jeniskelamin',
                '$alamatrumah', '$kota', '$provinsi', '$nohp', '$email', '$foto')";
    }

    $proses = mysqli_query($db, $sql);

    // Setelah profil disimpan, update nama juga di tabel user
    mysqli_query($db, "UPDATE user SET nama='$nama' WHERE id_user='$id_user'");

    if ($proses) {
        echo "<script>alert('Profil berhasil disimpan!');</script>";
        if ($level == 1) {
            echo "<script>window.location.href='admin.php?page=profil';</script>";
        } elseif ($level == 2) {
            echo "<script>window.location.href='halaman_walisiswa.php?page=profil';</script>";
        } elseif ($level == 3) {
            echo "<script>window.location.href='halaman_kepsek.php?page=profil';</script>";
        } else {
            echo "<script>window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal menyimpan data profil!'); window.history.back();</script>";
    }
    exit();
}
?>