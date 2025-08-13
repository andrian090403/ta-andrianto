<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
.dashboard-header {
    background: linear-gradient(135deg, #28a745 0%, #218838 100%);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.dashboard-header h1 {
    margin: 0;
    font-weight: 600;
    font-size: 28px;
}

.dashboard-header .date-time {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    text-align: right;
    font-size: 14px;
}
.summary-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,123,255,0.15);
}

.summary-cards {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.summary-card {
    flex: 1;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    border: 2px solid;
    color: inherit;
}

.summary-card:hover {
    text-decoration: none;
    color: inherit;
}

.summary-card i {
    font-size: 30px;
}

.summary-card .info {
    font-weight: bold;
    font-size: 18px;
}

.card-ug {
    background-color: #fef2f2;
    border-color: #dc2626;
    color: #991b1b;
}

.card-spp-month {
    background-color: #eff6ff;
    border-color: #2563eb;
    color: #1d4ed8;
}

.card-spp-total {
    background-color: #f0fdf4;
    border-color: #16a34a;
    color: #15803d;
}

.card-total {
    background-color: #f9fafb;
    border-color: #6b7280;
    color: #374151;
}

.card-data {
    background-color: #fffbeb;
    border-color: #d97706;
    color: #92400e;
}

.card-animate {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    border-radius: 1rem;
}

.card-animate:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

.stats-card {
    border-radius: 1rem;
    font-weight: bold;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.stats-icon {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.card-footer {
    background-color: rgba(0, 0, 0, 0.15);
    font-weight: bold;
    border-top: none;
    border-bottom-left-radius: 1rem;
    border-bottom-right-radius: 1rem;
}
</style>

<div class="container-fluid main" style="padding-left: 5px; padding-right: 3px; padding-top: 15px;">
    <div class="dashboard-header">
        <h1>Dashboard Portal Administrasi</h1>
        <div class="date-time">
            <div id="current-time"></div>
            <div id="current-date"></div>
        </div>
    </div>

    <?php
    $qUG = mysqli_query($db, "
        SELECT SUM(t.total) as total
        FROM (
            SELECT SUM(jumlah_bayarpug) as total
            FROM tb_buktiug
            WHERE statuspug IN ('valid', 'Cicilan')
            GROUP BY nis
        ) AS t
    ");
    $totalUG = mysqli_fetch_assoc($qUG)['total'] ?? 0;

    // Total SPP Bulanan
    $bulanIni = date('m');
    $tahunIni = date('Y');
    $qSPPBulanIni = mysqli_query($db, "SELECT SUM(jumlah_bayarspp) AS total FROM tb_buktispp 
        WHERE statusspp = 'valid' 
        AND MONTH(tanggal_bayarspp) = '$bulanIni' 
        AND YEAR(tanggal_bayarspp) = '$tahunIni'");
    $totalSPPBln = mysqli_fetch_assoc($qSPPBulanIni)['total'] ?? 0;

    // Total SPP Semua Bulan
    $qTotalSPP = mysqli_query($db, "SELECT SUM(jumlah_bayarspp) AS total FROM tb_buktispp WHERE statusspp = 'valid'");
    $totalSPP = mysqli_fetch_assoc($qTotalSPP)['total'] ?? 0;

    // Total Semua Pembayaran (UG + SPP)
    $qTotal = mysqli_query($db, "
        SELECT 
            (SELECT SUM(t.total) FROM (SELECT SUM(jumlah_bayarpug) AS total FROM tb_buktiug WHERE statuspug IN ('valid', 'Cicilan') GROUP BY nis) AS t) +
            (SELECT SUM(jumlah_bayarspp) FROM tb_buktispp WHERE statusspp = 'valid') AS total");
    $totalNominal = mysqli_fetch_assoc($qTotal)['total'] ?? 0;

    // Total Data UG
    $qUGCount = mysqli_query($db, "SELECT COUNT(*) as total FROM tb_buktiug WHERE statuspug IN ('valid', 'Cicilan')");
    $totalUGCount = mysqli_fetch_assoc($qUGCount)['total'] ?? 0;

    // Total Data SPP
    $qSPPCount = mysqli_query($db, "SELECT COUNT(*) as total FROM tb_buktispp WHERE statusspp = 'valid'");
    $totalSPPCount = mysqli_fetch_assoc($qSPPCount)['total'] ?? 0;
    ?>

    <?php
    $bulanIndo = [
        1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
        5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
        9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER'
    ];
    $namaBulan = $bulanIndo[date('n')];
    ?>

    <div class="row">
        <!-- UG Valid -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="summary-card card-ug">
                <i class="fas fa-money-check-alt"></i>
                <div>
                    <div>TOTAL PEMASUKAN UG</div>
                    <div class="info">Rp. <?= number_format($totalUG, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- SPP Valid -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="summary-card card-spp-month">
                <i class="fas fa-calendar-check"></i>
                <div>
                    <div>SPP BULAN INI (<?= $namaBulan ?>)</div>
                    <div class="info">Rp. <?= number_format($totalSPPBln, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- SPP Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="summary-card card-spp-total">
                <i class="fas fa-coins"></i>
                <div>
                    <div>TOTAL PEMASUKAN SPP</div>
                    <div class="info">Rp. <?= number_format($totalSPP, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>

        <!-- Total Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="summary-card card-total">
                <i class="fas fa-calculator"></i>
                <div>
                    <div>TOTAL PEMASUKAN</div>
                    <div class="info">Rp. <?= number_format($totalNominal ?? 0, 0, ',', '.') ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dalam Proses -->
    <div class="row">
        <!-- Uang Gedung -->
        <div class="col-md-6 mb-4">
            <a href="admin.php?page=tb_buktiug" style="text-decoration: none;">
                <div class="summary-card card-data">
                    <i class="fas fa-tasks"></i>
                    <div>
                        <div>DATA UANG GEDUNG TERVERIFIKASI</div>
                        <div class="info"><?= $totalUGCount ?> Data</div>
                    </div>
                </div>
            </a>
        </div>

        <!-- SPP Bulanan -->
        <div class="col-md-6 mb-4">
            <a href="admin.php?page=tb_buktispp" style="text-decoration: none;">
                <div class="summary-card card-data">
                    <i class="fas fa-tasks"></i>
                    <div>
                        <div>DATA SPP BULANAN TERVERIFIKASI</div>
                        <div class="info"><?= $totalSPPCount ?> Data</div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
<script>
// Update waktu real-time
function updateDateTime() {
    const now = new Date();
    const timeOptions = { 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit',
        hour12: false 
    };
    const dateOptions = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    
    document.getElementById('current-time').textContent = now.toLocaleTimeString('id-ID', timeOptions);
    document.getElementById('current-date').textContent = now.toLocaleDateString('id-ID', dateOptions);
}

// Update setiap detik
setInterval(updateDateTime, 1000);
updateDateTime(); // Panggil sekali saat load
</script>