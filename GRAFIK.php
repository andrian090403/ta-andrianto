<?php
// Ambil semua tahun ajaran unik dari database
$tahunTersedia = [];
$qTahun = mysqli_query($db, "SELECT DISTINCT tahun_ajaran FROM tb_buktispp ORDER BY tahun_ajaran DESC");
while ($row = mysqli_fetch_assoc($qTahun)) {
    $tahunTersedia[] = $row['tahun_ajaran'];
}

// Ambil tahun ajaran dari GET atau default ke yang paling atas
$tahunDipilih = isset($_GET['tahun']) ? $_GET['tahun'] : ($tahunTersedia[0] ?? '');

// Query data total per bulan untuk tahun ajaran yang dipilih
$dataSPPPerBulan = [];
for ($bulan = 1; $bulan <= 12; $bulan++) {
    $qBulan = mysqli_query($db, "
        SELECT SUM(jumlah_bayarspp) as total 
        FROM tb_buktispp 
        WHERE statusspp = 'valid' 
        AND MONTH(tanggal_bayarspp) = '$bulan' 
        AND tahun_ajaran = '$tahunDipilih'
    ");
    $hasil = mysqli_fetch_assoc($qBulan);
    $dataSPPPerBulan[] = $hasil['total'] ?? 0;
}
?>

<div class="card mt-4 mb-5 card-animate">
    <div class="card-body">
        <h5 class="card-title text-center">Grafik Pembayaran SPP Tahun Ajaran <?= htmlspecialchars($tahunDipilih) ?></h5>

        <form method="get" class="text-center mb-3">
            <input type="hidden" name="page" value="dashboard">
            <label for="tahun">Filter Tahun Ajaran:</label>
            <select name="tahun" id="tahun" onchange="this.form.submit()">
                <?php foreach ($tahunTersedia as $tahun): ?>
                    <option value="<?= $tahun ?>" <?= ($tahun == $tahunDipilih) ? 'selected' : '' ?>><?= $tahun ?></option>
                <?php endforeach; ?>
            </select>
        </form>

        <canvas id="chartSPP" height="100"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartSPP').getContext('2d');
const chartSPP = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['JAN', 'FEB', 'MAR', 'APR', 'MEI', 'JUN', 'JUL', 'AGU', 'SEP', 'OKT', 'NOV', 'DES'],
        datasets: [{
            label: 'Jumlah Pembayaran (Rp)',
            data: <?= json_encode($dataSPPPerBulan) ?>,
            backgroundColor: 'rgba(33, 177, 255, 0.6)',
            borderColor: 'rgba(33, 177, 255, 1)',
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    },
                    beginAtZero: true
                },
                title: {
                    display: true,
                    text: 'Total (Rp)'
                }
            }
        }
    }
});
</script>