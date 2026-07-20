<?php
/**
 * HALAMAN UTAMA DASHBOARD
 * Halaman ini memadukan layout header, sidebar, topbar, dan footer secara modular.
 * Menampilkan statistik sederhana dari database sebagai contoh latihan siswa.
 */

// 1. Definisikan Judul Halaman sebelum include header
$page_title = "Dashboard Utama";

// 2. Hubungkan ke database & include layout header
require_once 'koneksi.php';
require_once 'layouts/header.php';
require_once 'layouts/sidebar.php';
require_once 'layouts/topbar.php';

$total_users = 0;
$query_users = "SELECT COUNT(*) AS total FROM users";
$result_users = mysqli_query($koneksi, $query_users);
if ($result_users) {
    $data_users = mysqli_fetch_assoc($result_users);
    $total_users = $data_users['total'];
}

$total_transaksi = 0;
$result_tr = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE statusTransaksi='selesai'");
if ($result_tr) $total_transaksi = mysqli_fetch_assoc($result_tr)["total"];

$total_produk = 0;
$result_pr = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM produk");
if ($result_pr) $total_produk = mysqli_fetch_assoc($result_pr)["total"];

$sales_data = mysqli_query($koneksi, "
    SELECT DATE(tanggalTransaksi) as day, SUM(totalPembayaran) as total
    FROM transaksi
    WHERE statusTransaksi='selesai' AND tanggalTransaksi >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(tanggalTransaksi) ORDER BY day
");
$chart_days = []; $chart_totals = [];
while ($row = mysqli_fetch_assoc($sales_data)) {
    $chart_days[] = date("d/m", strtotime($row["day"]));
    $chart_totals[] = (int) $row["total"];
}
?>

<!-- Hiasan Kartu Selamat Datang Premium -->
<div class="card welcome-card">
    <h2 class="card-title">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?>!</h2>
    <p>
        Anda masuk sebagai role <strong><?= htmlspecialchars($_SESSION['role']); ?></strong>. 
        Template latihan basis data ini siap dikembangkan. Struktur file dinamis memudahkan Anda untuk menambahkan menu baru dan memperluas fungsionalitas database.
    </p>
</div>

<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Pengguna</span>
            <span class="stat-value"><?= $total_users ?></span>
        </div>
        <div class="stat-icon primary">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Transaksi Selesai</span>
            <span class="stat-value"><?= $total_transaksi ?></span>
        </div>
        <div class="stat-icon primary">
            <i class="fa-solid fa-receipt"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Produk</span>
            <span class="stat-value"><?= $total_produk ?></span>
        </div>
        <div class="stat-icon accent">
            <i class="fa-solid fa-dolly"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Username</span>
            <span class="stat-value" style="font-size:20px;margin-top:5px;">@<?= htmlspecialchars($_SESSION['username']) ?></span>
        </div>
        <div class="stat-icon accent">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>
</div>

<div class="card" style="margin-top:24px;">
    <h3 class="card-title"><i class="fa-solid fa-chart-bar"></i> Penjualan 7 Hari Terakhir</h3>
    <canvas id="salesChart" style="max-height:300px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chart_days) ?>,
        datasets: [{
            label: 'Penjualan (Rp)',
            data: <?= json_encode($chart_totals) ?>,
            backgroundColor: 'rgba(59,130,246,0.5)',
            borderColor: '#3b82f6',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
        }
    }
});
</script>

<?php require_once 'layouts/footer.php'; ?>
