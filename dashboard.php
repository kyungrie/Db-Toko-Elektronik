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

// 3. Ambil data dari database sebagai statistik sederhana
// Contoh: Hitung jumlah total pengguna terdaftar
$total_users = 0;
$query_users = "SELECT COUNT(*) AS total FROM users";
$result_users = mysqli_query($koneksi, $query_users);
if ($result_users) {
    $data_users = mysqli_fetch_assoc($result_users);
    $total_users = $data_users['total'];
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

<!-- Grid Statistik Sederhana dari Database -->
<div class="grid-stats">
    
    <!-- Kartu Statistik Jumlah Pengguna -->
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Total Pengguna Terdaftar</span>
            <span class="stat-value"><?= $total_users; ?></span>
        </div>
        <div class="stat-icon primary">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    <!-- Kartu Statistik Info Akun Login -->
    <div class="stat-card">
        <div class="stat-info">
            <span class="stat-label">Username Akun Aktif</span>
            <span class="stat-value" style="font-size: 20px; margin-top: 5px;">@<?= htmlspecialchars($_SESSION['username']); ?></span>
        </div>
        <div class="stat-icon accent">
            <i class="fa-solid fa-user-shield"></i>
        </div>
    </div>

</div>

<!-- Kartu Petunjuk Pengembangan untuk Siswa (Edukasi) -->
<div class="card">
    <h3 class="card-title"><i class="fa-solid fa-circle-info" style="color: var(--primary); margin-right: 8px;"></i>Petunjuk Pengembangan Proyek (Siswa Semester 2)</h3>
    <p style="margin-bottom: 15px; font-size: 14px; color: var(--text-muted);">
        Gunakan panduan berikut untuk melanjutkan pengembangan proyek basis data Anda:
    </p>

    <ul class="guide-list">
        
        <li class="guide-item">
            <div class="guide-num">1</div>
            <div class="guide-text">
                <h4>Menghubungkan Halaman Baru ke Database</h4>
                <p>Cukup gunakan perintah PHP di bawah ini di baris paling atas halaman baru Anda untuk menggunakan koneksi database:</p>
                <div class="code-block">
                    &lt;?php require_once 'koneksi.php'; ?&gt;
                </div>
            </div>
        </li>

        <li class="guide-item">
            <div class="guide-num">2</div>
            <div class="guide-text">
                <h4>Menambahkan Menu di Sidebar</h4>
                <p>Buka file <strong style="color: var(--primary);">layouts/sidebar.php</strong>, lalu tambahkan baris data ke dalam array <strong style="color: var(--primary);">$sidebar_menus</strong>. Sidebar akan otomatis merender menu tersebut beserta pendeteksian menu aktif.</p>
            </div>
        </li>

        <li class="guide-item">
            <div class="guide-num">3</div>
            <div class="guide-text">
                <h4>Mengubah Profil & Reset Password</h4>
                <p>Fitur ini telah diintegrasikan langsung pada menu dropdown profil di sudut kanan atas atau dapat langsung diakses melalui tombol reset.</p>
            </div>
        </li>

    </ul>
</div>

<?php
// 4. Sertakan layout footer untuk menutup tag HTML
require_once 'layouts/footer.php';
?>
