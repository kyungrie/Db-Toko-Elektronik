<?php
/**
 * ROUTER UTAMA (index.php)
 * File ini berfungsi sebagai pengarah lalu lintas halaman.
 * Jika pengguna sudah login, otomatis diarahkan ke dashboard.php.
 * Jika belum login, otomatis diarahkan ke login.php.
 */

// 1. Mulai session
session_start();

// 2. Cek status login
if (isset($_SESSION['user_id'])) {
    // Pengguna sudah login, arahkan ke dashboard
    header("Location: dashboard.php");
} else {
    // Pengguna belum login, arahkan ke halaman login
    header("Location: login.php");
}
exit;
?>
