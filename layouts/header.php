<?php
/**
 * HEADER TEMPLATE & SECURITY CHECK
 * File ini memulai session dan memastikan bahwa pengguna telah login sebelum
 * dapat mengakses halaman dashboard. Jika belum login, otomatis dialihkan ke login.
 */

// 1. Memulai PHP Session untuk mendeteksi status login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Proteksi Halaman: Cek apakah session user_id sudah ada
if (!isset($_SESSION["user_id"])) {
    // Jika tidak ada session, arahkan paksa ke halaman login (login.php)
    header("Location: login.php");
    exit();
}

// 3. Konfigurasi Judul Halaman Dinamis (jika variabel $page_title belum diatur)
if (!isset($page_title)) {
    $page_title = "DB Toko Elektronik";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<script>if(localStorage.getItem('darkMode')==='1')document.documentElement.classList.add('dark-mode')</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - DB Toko Elektronik</title>
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">
    <!-- Link CSS Custom Proyek -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= time() ?>">

    <!-- Link FontAwesome untuk Icon (Menggunakan CDN gratis cdnjs) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>
<body>

    <!-- Wrapper Utama: Menggabungkan Sidebar dan Main Content -->
    <div class="wrapper">
