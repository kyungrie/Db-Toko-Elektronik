<?php
/**
 * PROSES LOGOUT (KELUAR APLIKASI)
 * File ini digunakan untuk menghapus semua data session aktif dan
 * mengembalikan pengguna ke halaman login dengan pesan sukses.
 */

// 1. Mulai session
session_start();

// 2. Kosongkan semua data session
$_SESSION = array();

// 3. Hancurkan session cookie di browser jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan session yang ada di server
session_destroy();

// 5. Mulai session baru yang singkat untuk membawa pesan sukses
session_start();
$_SESSION['success'] = "Anda telah berhasil keluar dari sistem.";

// 6. Alihkan ke halaman login
header("Location: login.php");
exit;
?>
