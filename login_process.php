<?php
/**
 * PROSES AUTENTIKASI LOGIN
 * File ini menangani data form login yang dikirim secara POST, mencocokkannya
 * dengan database, dan memulai session jika data valid.
 */

// 1. Mulai session untuk mencatat status login
session_start();

// 2. Hubungkan dengan koneksi database
require_once 'koneksi.php';

// 3. Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data input dan hilangkan spasi berlebih
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi input kosong (tambahan keamanan sisi server)
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan Password tidak boleh kosong!";
        header("Location: login.php");
        exit;
    }

    // 4. Gunakan Prepared Statements untuk keamanan ekstra (menghindari SQL Injection)
    // Ini adalah metode terbaik untuk diajarkan pada siswa semester 2
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        // Ikat parameter (s = string)
        mysqli_stmt_bind_param($stmt, "s", $username);
        
        // Jalankan query
        mysqli_stmt_execute($stmt);
        
        // Ambil hasil query
        $result = mysqli_stmt_get_result($stmt);
        
        // Cek apakah user ditemukan
        if ($user = mysqli_fetch_assoc($result)) {
            
            // 5. Verifikasi password hash menggunakan password_verify
            if (password_verify($password, $user['password'])) {
                
                // Jika password benar, simpan informasi user ke session
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['role']     = $user['role'];
                $_SESSION['email']    = $user['email'];

                // Alihkan ke halaman utama dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                // Jika password salah
                $_SESSION['error'] = "Password yang Anda masukkan salah!";
            }
        } else {
            // Jika username tidak terdaftar
            $_SESSION['error'] = "Username tidak terdaftar!";
        }

        // Tutup statement
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['error'] = "Terjadi kesalahan sistem, silakan coba lagi.";
    }

    // Jika terjadi kesalahan di atas, kembalikan ke halaman login
    header("Location: login.php");
    exit;

} else {
    // Jika diakses langsung tanpa POST, arahkan ke login
    header("Location: login.php");
    exit;
}
?>
