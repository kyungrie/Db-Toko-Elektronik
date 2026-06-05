<?php
/**
 * SIDEBAR TEMPLATE (DINAMIS & TERSTRUKTUR)
 * File ini merender navigasi sidebar kiri. Menu dibuat dinamis menggunakan Array PHP
 * sehingga memudahkan siswa untuk menambah menu baru tanpa harus mengulang kode HTML.
 */

// 1. Dapatkan nama file script saat ini untuk mendeteksi menu aktif
// Contoh: 'dashboard.php' dari '/LatihanBasisData/dashboard.php'
$current_page = basename($_SERVER["PHP_SELF"]);

// 2. Definisikan daftar menu dalam bentuk Array Asosiatif
// Untuk menambah menu baru, siswa hanya perlu menambahkan satu baris array di bawah ini.
$sidebar_menus = [
    [
        "label" => "Dashboard",
        "url" => "../dashboard.php",
        "icon" => "fa-solid fa-chart-line",
    ],
    [
        "label" => "Data Karyawan",
        "url" => "../karyawan/karyawan.php",
        "icon" => "fa-solid fa-users",
    ],
    [
        "label" => "Data Pelanggan",
        "url" => "../pelanggan/pelanggan.php",
        "icon" => "fa-solid fa-people-group",
    ],
    [
        "label" => "Data Produk",
        "url" => "../produk/produk.php",
        "icon" => "fa-solid fa-dolly",
    ],
    [
        "label" => "Keranjang",
        "url" => "../keranjang/keranjang.php",
        "icon" => "fa-solid fa-cart-shopping",
    ],
    [
        "label" => "Transaksi",
        "url" => "../transaksi/transaksi.php",
        "icon" => "fa-solid fa-receipt",
    ],
    [
        "label" => "Log Aktivitas",
        "url" => "../activity_log.php",
        "icon" => "fa-solid fa-clock-rotate-left",
    ],
    [
        "label" => "Backup Databases",
        "url" => "../backup.php",
        "icon" => "fa-solid fa-database",
        "role" => "Admin",
    ],
    // Contoh penambahan menu baru untuk latihan siswa:
    // , [
    //     'label' => 'Data Siswa',
    //     'url'   => 'siswa_tampil.php',
    //     'icon'  => 'fa-solid fa-users'
    // ]
];
?>

<!-- Bagian HTML Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Header Sidebar (Logo & Nama Proyek) -->
    <div class="sidebar-header">
        <div class="logo-icon">DB</div>
        <span class="logo-text">Toko Elektronik</span>
    </div>

    <!-- Daftar Navigasi -->
    <ul class="sidebar-menu">
        <li class="menu-label">Menu Utama</li>

        <?php foreach ($sidebar_menus as $menu): ?>
            <?php if (isset($menu["role"]) && $_SESSION["role"] != $menu["role"]) continue; ?>
            <?php $is_active = $current_page == $menu["url"] ? "active" : ""; ?>
            <li class="menu-item <?= $is_active ?>">
                <a href="<?= $menu["url"] ?>">
                    <i class="<?= $menu["icon"] ?>"></i>
                    <span><?= $menu["label"] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</aside>
