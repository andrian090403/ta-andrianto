<?php
include 'koneksii.php';
session_start();

if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Silakan login terlebih dahulu.'); window.location.href='index.php';</script>";
    exit;
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($db, "SELECT * FROM profil WHERE id_user = '$id_user' LIMIT 1");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        /* Menambahkan efek bubble saat hover pada link */
        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link:hover::before {
            content: '';
            position: absolute;
            top: 30%;
            left: 30%;
            width: 350px;
            height: 350px;
            background-color: rgba(0, 255, 0, 0.3); /* Warna hijau dengan transparansi */
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: bubble-animation 0.6s ease-out;
        }

        /* Sidebar tetap di kiri, tidak ikut scroll */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background-color: #ffffff;
            color: #000000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); /* shadow sisi kanan */
            z-index: 1001;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* Teks sidebar */
        .sidebar .nav-link,
        .sidebar .nav-link span {
            color: #000000 !important;
        }

        /* Menu aktif: bubble hijau */
        .nav-item.active {
            position: relative;
            background-color: rgba(40, 167, 69, 0.1);
            border-left: 4px solid #28a745;
        }

        .nav-item.active .nav-link,
        .nav-item.active .nav-link span {
            color: #28a745 !important;
            font-weight: bold;
        }

        /* Bubble hijau bundar di samping */
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -50px;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            background-color: #28a745;
            border-radius: 50%;
        }

        /*LOGO*/
        .logo-collapsed {
            width: px !important;
        }

        #userDropdown.nav-link:hover::before {
            content: none !important;
            display: none !important;
        }

        .topbar-green {
            background-color: #28a745 !important;
        }

        /* Konten Wrapper */
        #content {
            transition: margin-left 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            margin-left: 224px; /* Margin default untuk konten */
        }

        /* Ketika sidebar di-toggle */
        .sidebar-collapsed #content {
            margin-left: 104px; /* Margin untuk konten saat sidebar kecil */
        }

        /* Navbar */
        .navbar {
            transition: left 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: fixed;
            top: 0;
            left: 224px;
            right: 0;
            z-index: 1030;
            background-color: #28a745 !important;
            height: 56px;
            align-items: center;
            padding: 0 1rem;
            display: flex;
        }

        .sidebar-collapsed .navbar {
            left: 80px; /* Posisi navbar saat sidebar kecil */
        }

        #content > .container-fluid {
            padding-top: 70px;
            min-height: calc(100vh - 56px - 60px);
        }

        /* Footer style */
        footer.sticky-footer {
            position: relative;
            bottom: 0;
            width: 100%;
            height: 60px;
            background-color: #28a745;
            margin-top: auto;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

        #content-wrapper {
            display: flex;
            flex-direction: column;
            flex: 1 0 auto;
            min-height: 100vh;
        }

        /* Main content area */
        #content {
            flex: 1 0 auto;
        }

        /* ===== RESPONSIVE MOBILE STYLES ===== */
        @media (max-width: 768px) {
            /* Sidebar di mobile: hidden by default */
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                z-index: 1050;
            }
            
            /* Ketika sidebar ditampilkan di mobile */
            .sidebar.show {
                transform: translateX(0);
            }
            
            /* Content di mobile: full width */
            #content {
                margin-left: 0 !important;
                width: 100%;
            }
            
            /* Navbar di mobile: full width */
            .navbar {
                left: 0 !important;
                right: 0 !important;
                width: 100%;
                position: fixed;
            }
            
            /* Tampilkan tombol toggle di mobile */
            #sidebarToggleTop {
                display: block !important;
            }
            
            /* Sembunyikan tombol toggle desktop di mobile */
            #sidebarToggle {
                display: none;
            }
            
            /* User dropdown di mobile */
            .navbar .nav-item .nav-link {
                padding: 0.5rem;
            }
            
            /* Text di navbar lebih kecil di mobile */
            .navbar .nav-link .text-right {
                display: none;
            }
            
            /* Marquee text lebih kecil di mobile */
            .navbar marquee span {
                font-size: 16px !important;
            }
            
            /* Footer responsive */
            footer.sticky-footer {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            /* Logo di sidebar mobile */
            .sidebar-brand img {
                width: 100px !important;
            }
            
            /* Collapse menu styling di mobile */
            .collapse-inner {
                background-color: #28a745 !important;
            }
            
            /* Overlay untuk sidebar mobile */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 1040;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
        }
        
        /* Tablet styles */
        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar {
                width: 220px;
            }
            
            #content {
                margin-left: 220px;
            }
            
            .navbar {
                left: 220px;
            }
            
            .sidebar-collapsed #content {
                margin-left: 90px;
            }
            
            .sidebar-collapsed .navbar {
                left: 90px;
            }
        }
        
        /* Small mobile devices */
        @media (max-width: 480px) {
            .navbar marquee span {
                font-size: 14px !important;
            }
            
            .sidebar {
                width: 260px;
            }
            
            .navbar .img-profile {
                width: 35px !important;
                height: 35px !important;
            }
        }
    </style>
</head>
<script>
    // Skrip Ganti Logo Ketika Diperkecil
    document.addEventListener("DOMContentLoaded", function () {
        const logo = document.getElementById("logo-img");
        const sidebarToggleTop = document.getElementById("sidebarToggleTop");
        const sidebarToggle = document.getElementById("sidebarToggle");

        let isCollapsed = false;

        function toggleLogo() {
            isCollapsed = !isCollapsed;

            if (isCollapsed) {
                logo.style.transition = "all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1)";
                logo.src = "img/LOGOAB2.png"; // logo kecil
                logo.style.width = "85px";
            } else {
                logo.style.transition = "all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1)";
                logo.src = "img/LOGOAB1.png"; // logo besar
                logo.style.width = "120px";
            }
        }

        if (sidebarToggleTop) {
            sidebarToggleTop.addEventListener("click", toggleLogo);
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener("click", toggleLogo);
        }
    });
</script>
<script>
    // Skrip Waktu Real-Time
    function updateTanggalWaktu() {
        const hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

        const now = new Date();
        const namaHari = hari[now.getDay()];
        const tanggal = now.getDate();
        const namaBulan = bulan[now.getMonth()];
        const tahun = now.getFullYear();

        const tanggalLengkap = `${namaHari}, ${tanggal} ${namaBulan} ${tahun}`;
        
        const target = document.getElementById("tanggal-waktu");
        if (target) {
            target.innerText = tanggalLengkap;
        }
    }

    document.addEventListener("DOMContentLoaded", updateTanggalWaktu);

    // Fungsi untuk menyesuaikan footer sesuai dengan konten
    function adjustFooter() {
        const contentContainer = document.querySelector("#content > .container-fluid");
        const contentHeight = contentContainer.scrollHeight;
        const windowHeight = window.innerHeight;
        const navbarHeight = document.querySelector(".navbar").offsetHeight;
        const footerHeight = document.querySelector("footer").offsetHeight;
        
        if (contentHeight < (windowHeight - navbarHeight - footerHeight)) {
            document.querySelector("footer").style.position = "fixed";
            document.querySelector("footer").style.bottom = "0";
            document.querySelector("footer").style.width = "100%";
        } else {
            document.querySelector("footer").style.position = "relative";
        }
    }

    // Jalankan saat halaman dimuat dan saat ukuran window berubah
    window.addEventListener("load", adjustFooter);
    window.addEventListener("resize", adjustFooter);
    
    // Juga jalankan saat konten mungkin berubah
    const mutationObserver = new MutationObserver(adjustFooter);
    document.addEventListener("DOMContentLoaded", function() {
        const contentContainer = document.querySelector("#content > .container-fluid");
        if (contentContainer) {
            mutationObserver.observe(contentContainer, { childList: true, subtree: true });
        }
    });

    // Mobile sidebar toggle functionality
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarToggleTop = document.getElementById("sidebarToggleTop");
        const sidebar = document.querySelector(".sidebar");
        const body = document.body;
        
        // Create overlay element
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        body.appendChild(overlay);
        
        // Toggle sidebar on mobile
        function toggleMobileSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : 'auto';
            }
        }
        
        // Close sidebar when clicking overlay
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            body.style.overflow = 'auto';
        });
        
        // Handle sidebar toggle
        if (sidebarToggleTop) {
            sidebarToggleTop.addEventListener("click", toggleMobileSidebar);
        }
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                body.style.overflow = 'auto';
            }
        });
    });
</script>
<body id="page-top" class="">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="?page=dashboard_admin">
                <div class="sidebar-brand-icon">
                    <img src="img/LOGOAB1.png" id="logo-img" alt="Logo" style="width: 120px; transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);">
                </div>
            </a>
            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <center>
                <div class="text-dark font-weight-bold p-3" id="tanggal-waktu" style="font-size: 17px; color: #000000;"></div>
            </center>

            <!-- Nav Items -->
            <hr class="sidebar-divider">

            <!-- Dashboard -->
            <li class="nav-item <?php if(isset($_GET['page']) && $_GET['page'] == 'dashboard_admin') echo 'active'; ?>">
                <a class="nav-link" href="?page=dashboard_admin">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Profil Pengguna -->
            <li class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'profil') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=profil">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profil Pengguna</span></a>
            </li>

            <!-- Pengumuman -->
            <li class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'pengumuman') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=pengumuman">
                    <i class="fas fa-fw fa-bullhorn"></i>
                    <span>Pengumuman</span></a>
            </li>

            <!-- Master Data -->
            <li class="nav-item <?= (isset($_GET['page']) && in_array($_GET['page'], ['data_siswa', 'tarif_pembayaran'])) ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMasterData"
                   aria-expanded="false" aria-controls="collapseMasterData">
                    <i class="fas fa-fw fa-database"></i>
                    <span>Master Data</span>
                </a>
                <div id="collapseMasterData" class="collapse" aria-labelledby="headingMasterData" data-parent="#accordionSidebar">
                    <div class="topbar-green py-2 collapse-inner rounded">
                        <h6 class="collapse-header text-light">Master Data</h6>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'data_siswa') ? 'active' : '' ?>" href="?page=data_siswa">Data Siswa</a>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'tarif_pembayaran') ? 'active' : '' ?>" href="?page=tarif_pembayaran">Tarif Pembayaran</a>
                    </div>
                </div>
            </li>
            
            <!-- Verifikasi Bukti Bayar -->
            <li class="nav-item <?= (isset($_GET['page']) && in_array($_GET['page'], ['tb_buktiug', 'tb_buktispp'])) ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseVerifikasiBuktiBayar"
                   aria-expanded="false" aria-controls="collapseVerifikasiBuktiBayar">
                    <i class="fas fa-clipboard-check fa-fw"></i>
                    <span>Verifikasi Bukti Bayar</span>
                </a>
                <div id="collapseVerifikasiBuktiBayar" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div class="topbar-green py-2 collapse-inner rounded">
                        <h6 class="collapse-header text-light">Verifikasi Bukti Bayar</h6>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'tb_buktiug') ? 'active' : '' ?>" href="?page=tb_buktiug">Bukti Uang Gedung</a>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'tb_buktispp') ? 'active' : '' ?>" href="?page=tb_buktispp">Bukti SPP Bulanan</a>
                    </div>
                </div>
            </li>

            <!-- Laporan -->
            <li class="nav-item <?= (isset($_GET['page']) && in_array($_GET['page'], ['laporan_tunggakan_spp', 'laporan_ug', 'laporan_spp', 'laporan_bukbes'])) ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse"
                   aria-expanded="true" aria-controls="collapse">
                    <i class="fas fa-fw fa-desktop"></i>
                    <span>Laporan</span>
                </a>
                <div id="collapse" class="collapse" aria-labelledby="heading" data-parent="#accordionSidebar">
                    <div class="topbar-green py-2 collapse-inner rounded">
                        <h6 class="collapse-header text-light">Laporan</h6>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'laporan_ug') ? 'active' : '' ?>" href="?page=laporan_ug">Laporan Uang Gedung</a>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'laporan_tunggakan_spp') ? 'active' : '' ?>" href="?page=laporan_tunggakan_spp">Laporan Tunggakan SPP</a>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'laporan_spp') ? 'active' : '' ?>" href="?page=laporan_spp">Laporan SPP Bulanan</a>
                        <a class="collapse-item text-light font-weight <?= (isset($_GET['page']) && $_GET['page'] == 'laporan_bukbes') ? 'active' : '' ?>" href="?page=laporan_bukbes">Laporan Buku Besar</a>
                    </div>
                </div>
            </li>

            <!-- Pengguna -->
            <li class="nav-item <?= (isset($_GET['page']) && $_GET['page'] == 'pengguna') ? 'active' : '' ?>">
                <a class="nav-link" href="?page=pengguna">
                    <i class="fas fa-fw fa-user-cog"></i>
                    <span>Pengguna Sistem</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle" style="border: 2px solid #90ee90;"></button>
            </div>
        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-dark topbar-green topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars text-white"></i>
                </button>

                    <div class="text-center w-100" style="padding-top: 12px;">
                        <marquee behavior="scroll" direction="left" scrollamount="5">
                            <span style="font-size: 24px; font-weight: bold; color: white; line-height: 1;">
                                Selamat Datang Di Portal Administrasi Pembayaran Uang Gedung Dan SPP Bulanan SMP Al Bahjah Buyut
                            </span>
                        </marquee>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                 aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                               placeholder="Search for..." aria-label="Search"
                                               aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-success" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

<div class="topbar-divider d-none d-sm-block"></div>
    <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button"
           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
           
            <div class="text-right mr-2 d-none d-lg-block" style="max-width: 180px; overflow: hidden;">
                <div class="text-white font-weight-bold text-truncate" style="font-size: 20px; line-height: 1;;" title="<?= htmlspecialchars($data['nama'] ?? 'Nama Pengguna') ?>">
                    <?= htmlspecialchars($data['nama'] ?? 'Nama Pengguna') ?>
                </div>
                <small class="text-white-80 text-truncate" style="font-size: 17px;" title="Bendahara">
                    Bendahara
                </small>
            </div>

            <img class="img-profile rounded-circle"
                 src="upload/<?= (!empty($data['foto']) && file_exists("upload/" . $data['foto'])) ? $data['foto'] : 'default.png' ?>"
                 style="width: 44px; height: 45px;">
        </a>

        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
            <a class="dropdown-item" href="settingprofil.php">
                <i class="fas fa-user-cog fa-sm fa-fw mr-2 text-gray-400"></i>
                Pengaturan Profil
            </a>
            <a class="dropdown-item" href="settingpassword.php">
                <i class="fas fa-key fa-sm fa-fw mr-2 text-gray-400"></i>
                Ganti Password
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#logoutModal">
                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                Keluar
            </a>
        </div>
    </li>
 </ul>
</nav>
                <!-- End of Topbar -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <!-- ISI Konten -->

                    <?php 
                    if (isset($_GET['page'])){
                        $page = $_GET['page'];
                        switch ($page) {
                            case 'tb_buktiug':
                                include 'tb_buktiug.php';
                                break;
                            case 'tb_buktispp':
                                include 'tb_buktispp.php';
                                break;
                            case 'bayar_spp':
                                include 'bayar_spp.php';
                                break;
                            case 'bayar_ug':
                                include 'bayar_ug.php';
                                break;
                            case 'profil':
                                include 'profil.php';
                                break;
                            case 'dashboard_admin':
                                include 'dashboard_admin.php';
                                break;
                            case 'pengumuman':
                                include 'pengumuman.php';
                                break;
                            case 'buat_pengumuman':
                                include 'buat_pengumuman.php';
                                break;
                            case 'verifikasi_buktiug':
                                include 'verifikasi_buktiug.php';
                                break;
                            case 'edit_pengumuman':
                                include 'edit_pengumuman.php';
                                break;
                            case 'detail_pengumuman':
                                include 'detail_pengumuman.php';
                                break;
                            case 'data_siswa':
                                include 'data_siswa.php';
                                break;
                            case 'import_siswa':
                                include 'import_siswa.php';
                                break;
                            case 'laporan_ug':
                                include 'laporan_ug.php';
                                break;
                            case 'laporan_spp':
                                include 'laporan_spp.php';
                                break;
                            case 'laporan_bukbes':
                                include 'laporan_bukbes.php';
                                break;
                            case 'pengguna':
                                include 'pengguna.php';
                                break;
                            case 'tambah_pengguna':
                                include 'tambah_pengguna.php';
                                break;
                            case 'edit_pengguna':
                                include 'edit_pengguna.php';
                                break;
                            case 'import_pengguna':
                                include 'import_pengguna.php';
                                break;
                            case 'import_siswa':
                                include 'import_siswa.php';
                                break;
                            case 'tambah_siswa':
                                include 'tambah_siswa.php';
                                break;
                            case 'edit_siswa':
                                include 'edit_siswa.php';
                                break;
                            case 'detail_siswa':
                                include 'detail_siswa.php';
                                break;
                            case 'tarif_pembayaran':
                                include 'tarif_pembayaran.php';
                                break;
                            case 'tambah_tarif':
                                include 'tambah_tarif.php';
                                break;
                            case 'edit_tarif':
                                include 'edit_tarif.php';
                                break;
                            case 'laporan_tunggakan_spp':
                                include 'laporan_tunggakan_spp.php';
                                break;


                        } 
                    } else {
                        // Default content or message
                        include 'dashboard_admin.php'; // Default ke dashboard jika page tidak diset
                    }
                    ?>
                </div>
            </div>
<footer class="sticky-footer topbar mb-4 static-top" style="background-color:rgb(240, 240, 240);">
    <div class="container-fluid my-auto" style="padding-right: 0;">
        <div class="copyright text-right" style="font-size: 14px; color:rgb(135, 135, 135); padding-right: 15px;">
            <span>
                Copyright &copy; Pembayaran Uang Gedung dan SPP Bulanan SMP Al Bahjah Buyut || Andrianto 2025<br>
            </span>
        </div>
    </div>
</footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Anda yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" di bawah ini jika Anda yakin ingin mengakhiri sesi saat ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-success" type="button" data-dismiss="modal">Batal</button>
                    <a class="btn btn-danger" href="logout.php">Keluar</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const sidebarToggle = document.getElementById("sidebarToggle");
            const wrapper = document.getElementById("wrapper");
            const navbar = document.querySelector('.navbar');
            
            // Fungsi transisi yang lebih halus
            function performToggle() {
                wrapper.classList.toggle("sidebar-collapsed");
                
                // Gunakan requestAnimationFrame untuk perubahan yang lebih halus
                requestAnimationFrame(function() {
                    if (wrapper.classList.contains("sidebar-collapsed")) {
                        navbar.style.left = "104px"; // Posisi navbar saat sidebar kecil
                    } else {
                        navbar.style.left = "224px"; // Posisi navbar saat sidebar besar
                    }
                    
                    // Jalankan adjustFooter setelah perubahan layout
                    setTimeout(adjustFooter, 300);
                });
            }

            sidebarToggle.addEventListener("click", performToggle);
            
            // Juga menangani toggle dari tombol top untuk perangkat kecil
            const sidebarToggleTop = document.getElementById("sidebarToggleTop");
            if (sidebarToggleTop) {
                sidebarToggleTop.addEventListener("click", performToggle);
            }
        });
    </script>
</body>
</html>