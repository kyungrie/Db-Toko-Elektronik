<?php
/**
 * HALAMAN LOGIN (VIEW)
 * Berfungsi sebagai gerbang masuk aplikasi. Jika user sudah login, otomatis
 * dialihkan ke dashboard.php. Dilengkapi notifikasi berbasis PHP session.
 */

// 1. Mulai session untuk mengecek status login dan notifikasi
session_start();

// 2. Jika user sudah dalam keadaan login, alihkan langsung ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

// 3. Ambil pesan error atau sukses dari session (jika ada) lalu hapus agar tidak muncul berulang
$error = isset($_SESSION["error"]) ? $_SESSION["error"] : "";
$success = isset($_SESSION["success"]) ? $_SESSION["success"] : "";

unset($_SESSION["error"]);
unset($_SESSION["success"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - DB Toko Elektronik</title>

    <!-- Link CSS Custom Proyek -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Link FontAwesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">

    <div class="login-container">
        <div class="login-card">

            <!-- Header Kartu Login -->
            <div class="login-header">
                <h2>DB Toko Elektronik</h2>
                <p>Silakan masuk ke akun Anda</p>
            </div>

            <!-- Menampilkan Alert Error jika ada -->
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <!-- Menampilkan Alert Sukses jika ada -->
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <!-- Form Input Login -->
            <form action="login_process.php" method="POST">

                <!-- Input Username -->
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username..." required autofocus autocomplete="off">
                </div>

                <!-- Input Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password..." required>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </button>
            </form>

        </div>
    </div>

    <!-- Pemanggilan File JavaScript Interaktivitas (untuk handle Alert Auto-hide) -->
    <script src="assets/js/main.js"></script>
</body>
</html>
