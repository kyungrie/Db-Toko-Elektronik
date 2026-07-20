<?php
/**
 * TOPBAR TEMPLATE (HEADER ATAS)
 * File ini merender area topbar kanan yang berisi tombol toggle sidebar,
 * judul halaman dinamis, serta menu profil pengguna beserta dropdown reset password.
 */
$tp = dirname($_SERVER['SCRIPT_NAME']) !== '/' ? '../' : '';
?>

<!-- Mulai Area Main Content (Isi Utama Halaman) -->
<div class="main-content">

    <!-- Topbar (Header Atas) -->
    <header class="topbar">
        <!-- Sisi Kiri Topbar: Tombol Toggle & Judul Halaman -->
        <div class="topbar-left">
            <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title"><?= isset($page_title)
                ? $page_title
                : "Dashboard" ?></h1>
        </div>

        <!-- Sisi Kanan Topbar: Dark Mode Toggle & Profil -->
        <div class="topbar-right">
            <button id="darkModeToggle" title="Gelap/Terang" style="background:none;border:none;color:var(--text-muted);font-size:18px;cursor:pointer;padding:6px 10px;border-radius:var(--radius-sm);" onclick="toggleDarkMode()">
                <i class="fa-solid fa-moon"></i>
            </button>


            <div class="profile-dropdown-wrapper">

                <!-- Tombol Pemicu Dropdown Profil -->
                <button class="profile-trigger" id="profileTrigger">
                    <div class="profile-info">
                        <span class="profile-name"><?= htmlspecialchars(
                            $_SESSION["nama"],
                        ) ?></span>
                        <span class="profile-role"><?= htmlspecialchars(
                            $_SESSION["role"],
                        ) ?></span>
                    </div>
                    <!-- Mengambil inisial huruf pertama nama user sebagai avatar -->
                    <div class="avatar">
                        <?= strtoupper(substr($_SESSION["nama"], 0, 1)) ?>
                    </div>
                </button>

                <!-- Isi Dropdown Menu (Muncul saat Profile Trigger diklik) -->
                <ul class="profile-dropdown" id="profileDropdown">
                    <li class="dropdown-header">
                        <p>Masuk sebagai:</p>
                        <strong>@<?= htmlspecialchars(
                            $_SESSION["username"],
                        ) ?></strong>
                    </li>
                    <li class="dropdown-item">
                        <a href="<?= $tp ?>profile.php">
                            <i class="fa-solid fa-user-gear"></i>
                            <span>Profil & Reset Password</span>
                        </a>
                    </li>
                    <li class="dropdown-item logout">
                        <a href="<?= $tp ?>logout.php">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Keluar</span>
                        </a>
                    </li>
                </ul>

            </div>
        </div>
    </header>

    <!-- Content Body: Area tempat isi halaman spesifik dirender -->
    <main class="content-body">
