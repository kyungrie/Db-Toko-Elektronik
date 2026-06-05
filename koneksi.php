<?php
/**
 * KONEKSI DATABASE
 * File ini digunakan untuk menghubungkan aplikasi PHP dengan database MySQL.
 * Sangat cocok sebagai contoh pembelajaran terstruktur untuk siswa semester 2.
 */

// 1. Definisikan Konfigurasi Database
$host = "localhost"; // Nama host server database (biasanya localhost)
$user = "root"; // Username default MySQL XAMPP adalah root
$pass = "root"; // Password default MySQL XAMPP adalah kosong (empty string)
$db = "TokoElektronik"; // Nama database yang akan dihubungkan

// 2. Lakukan Koneksi menggunakan fungsi mysqli_connect dengan penanganan exception (PHP 8.1+)
try {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Tangkap error jika database belum dibuat (Error Code 1049 di MySQL)
    if ($e->getCode() == 1049) { ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Database Belum Siap - Toko Elektronik</title>
            <style>
                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background-color: #f1f5f9;
                    color: #0f172a;
                    padding: 40px 20px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    min-height: 100vh;
                    margin: 0;
                }
                .error-card {
                    background: #ffffff;
                    border-radius: 16px;
                    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
                    padding: 40px;
                    max-width: 650px;
                    width: 100%;
                    border-top: 6px solid #ef4444;
                }
                h2 {
                    color: #ef4444;
                    font-size: 22px;
                    margin-top: 0;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }
                p {
                    font-size: 15px;
                    color: #475569;
                    line-height: 1.6;
                }
                ol {
                    font-size: 14px;
                    color: #334155;
                    padding-left: 20px;
                    margin-bottom: 20px;
                }
                ol li {
                    margin-bottom: 8px;
                }
                .sql-block {
                    background: #0f172a;
                    color: #38bdf8;
                    font-family: 'Courier New', Courier, monospace;
                    font-size: 13px;
                    padding: 15px;
                    border-radius: 8px;
                    overflow-x: auto;
                    white-space: pre;
                    margin: 15px 0;
                    border: 1px solid #1e293b;
                    box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.06);
                }
                .sql-comment {
                    color: #64748b;
                }
                .btn-refresh {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    background-color: #3b82f6;
                    color: #ffffff;
                    text-decoration: none;
                    font-weight: 600;
                    font-size: 14px;
                    padding: 12px 24px;
                    border-radius: 8px;
                    transition: background-color 0.2s ease;
                    border: none;
                    cursor: pointer;
                    margin-top: 10px;
                }
                .btn-refresh:hover {
                    background-color: #2563eb;
                }
            </style>
        </head>
        <body>
            <div class="error-card">
                <h2>⚠️ Database Tidak Ditemukan!</h2>
                <p>Aplikasi tidak dapat terhubung karena database <strong>Toko Elektronik</strong> belum dibuat di server MySQL Anda.</p>

                <p><strong>Langkah penyelesaian (Import Database):</strong></p>
                <ol>
                    <li>Buka <strong>phpMyAdmin</strong> di browser Anda: <a href="http://localhost/phpmyadmin/" target="_blank">http://localhost/phpmyadmin/</a></li>
                    <li>Pilih tab <strong>SQL</strong> di bagian atas phpMyAdmin.</li>
                    <li>Salin dan tempelkan (paste) seluruh script SQL di bawah ini, kemudian klik tombol <strong>Go / Kirim</strong>:</li>
                </ol>

                <div class="sql-block"><span class="sql-comment">-- 1. Buat Database</span>
CREATE DATABASE TokoElektronik;
USE TokoElektronik;

<span class="sql-comment">-- 2. Buat Tabel Users</span>
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('Admin', 'Siswa') NOT NULL DEFAULT 'Siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

<span class="sql-comment">-- 3. Masukkan Data Akun Default</span>
INSERT INTO users (username, password, nama, email, role) VALUES
('admin', '$2y$10$BB9QgcR993sYbI5J9QK7MuOV96mwZPVn7JRRrxp3fm4l317s8TF5.', 'Administrator', 'admin@latihan.com', 'Admin'),
('siswa', '$2y$10$OBNjttcacu.EZ9mhEXOH8eFV0IY4v9MGRXz3H0tvx.bYfGTyF2e2y', 'Siswa Latihan', 'siswa@latihan.com', 'Siswa');

<span class="sql-comment">-- 4. Tambahkan kolom pada tabel transaksi</span>
ALTER TABLE transaksi
ADD COLUMN IF NOT EXISTS tanggalTransaksi DATETIME DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN IF NOT EXISTS statusTransaksi ENUM('pending','selesai','batal') NOT NULL DEFAULT 'pending',
ADD COLUMN IF NOT EXISTS metodePembayaran ENUM('transferBank','e-wallet','kartu kredit','cash') DEFAULT NULL,
ADD COLUMN IF NOT EXISTS totalPembayaran DECIMAL(19,2) DEFAULT NULL;

<span class="sql-comment">-- 5. Hapus tabel pembayaran (sudah di-merge ke transaksi)</span>
DROP TABLE IF EXISTS pembayaran;</div>

                <p>Setelah berhasil menjalankan SQL di atas, silakan klik tombol di bawah ini:</p>
                <button onclick="window.location.reload();" class="btn-refresh">🔄 Refresh Halaman</button>
            </div>
        </body>
        </html>
        <?php exit();} else {// Jika error koneksi lain (misal user/password XAMPP salah)
        die("Koneksi ke database gagal: " . $e->getMessage());}
}

// 4. Set Charset ke UTF-8 (opsional, disarankan agar karakter khusus tampil dengan benar)
mysqli_set_charset($koneksi, "utf8mb4");

// Variabel $koneksi sekarang siap digunakan di file-file lain dengan cara include/require

function cek_akses($role_diizinkan = ["Admin"])
{
    if (!isset($_SESSION["role"]) || !in_array($_SESSION["role"], $role_diizinkan)) {
        $_SESSION["error"] = "Anda tidak memiliki akses ke halaman ini!";
        $prefix = strpos($_SERVER["PHP_SELF"], "/karyawan/") !== false
               || strpos($_SERVER["PHP_SELF"], "/pelanggan/") !== false
               || strpos($_SERVER["PHP_SELF"], "/produk/") !== false
               || strpos($_SERVER["PHP_SELF"], "/keranjang/") !== false
               || strpos($_SERVER["PHP_SELF"], "/transaksi/") !== false
               || strpos($_SERVER["PHP_SELF"], "/pembayaran/") !== false ? "../" : "";
        header("Location: " . $prefix . "dashboard.php");
        exit();
    }
}

function get_page_params($default_limit = 10)
{
    $page   = max(1, (int) ($_GET["page"] ?? 1));
    $search = trim($_GET["search"] ?? "");
    $limit  = $default_limit;
    $offset = ($page - 1) * $limit;
    return [$page, $search, $limit, $offset];
}

function render_pagination($total, $page, $limit, $search = "", $base_url = "")
{
    $total_pages = ceil($total / $limit);
    if ($total_pages <= 1) return;

    $qs_search = $search ? "&search=" . urlencode($search) : "";
    echo '<div class="pagination" style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;flex-wrap:wrap;gap:8px;">';
    echo "<span style='color:var(--text-muted);font-size:13px;'>Menampilkan " . (($page - 1) * $limit + 1) . "-" . min($page * $limit, $total) . " dari $total</span>";
    echo '<div style="display:flex;gap:4px;">';
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = $i == $page ? "background:var(--primary);color:#fff;" : "background:var(--card-bg);color:var(--text-main);";
        echo "<a href='?page=$i$qs_search' style='padding:6px 12px;border-radius:6px;text-decoration:none;font-size:13px;border:1px solid var(--border-color);$active'>$i</a>";
    }
    echo "</div></div>";
}

function kurangi_stok($koneksi, $idKeranjang)
{
    $cart = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT idProduk, jumlahProduk FROM keranjang WHERE idKeranjang = '$idKeranjang'"));
    if (!$cart) return false;

    $idProduk = $cart["idProduk"];
    $jumlah   = (int) $cart["jumlahProduk"];

    $produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stockProduk FROM produk WHERE idProduk = '$idProduk'"));
    if (!$produk) return false;

    if ((int) $produk["stockProduk"] < $jumlah) return false;

    mysqli_query($koneksi, "UPDATE produk SET stockProduk = stockProduk - $jumlah WHERE idProduk = '$idProduk'");
    return true;
}

function kembalikan_stok($koneksi, $idKeranjang)
{
    $cart = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT idProduk, jumlahProduk FROM keranjang WHERE idKeranjang = '$idKeranjang'"));
    if (!$cart) return;

    $idProduk = $cart["idProduk"];
    $jumlah   = (int) $cart["jumlahProduk"];

    mysqli_query($koneksi, "UPDATE produk SET stockProduk = stockProduk + $jumlah WHERE idProduk = '$idProduk'");
}

function log_aktivitas($koneksi, $aksi, $tabel, $idData, $detail = "")
{
    $idUser = $_SESSION["user_id"] ?? 0;
    $username = $_SESSION["username"] ?? "Sistem";
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO log_aktivitas (idUser, username, aksi, tabel, idData, detail)
         VALUES (?, ?, ?, ?, ?, ?)",
    );
    mysqli_stmt_bind_param(
        $stmt,
        "isssss",
        $idUser,
        $username,
        $aksi,
        $tabel,
        $idData,
        $detail,
    );
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>
