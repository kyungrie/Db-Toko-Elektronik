<?php
/**
 * KONEKSI DATABASE
 * File ini digunakan untuk menghubungkan aplikasi PHP dengan database MySQL.
 * Sangat cocok sebagai contoh pembelajaran terstruktur untuk siswa semester 2.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost"; // Nama host server database (biasanya localhost)
$user = "root"; // Username default MySQL XAMPP adalah root
$pass = "root"; // Password default MySQL XAMPP adalah kosong (empty string)
$db = "TokoElektronik"; // Nama database yang akan dihubungkan

// 2. Lakukan Koneksi menggunakan fungsi mysqli_connect dengan penanganan exception (PHP 8.1+)
try {
    $koneksi = mysqli_connect($host, $user, $pass, $db);
    mysqli_set_charset($koneksi, "utf8mb4");
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1049) {
        die("Database 'TokoElektronik' belum dibuat. Jalankan SQL di db.mysql.");
    }
    die("Koneksi ke database gagal: " . $e->getMessage());
}

// Variabel $koneksi sekarang siap digunakan di file-file lain dengan cara include/require

function csrf_token()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function verify_csrf()
{
    $token = $_POST["csrf_token"] ?? "";
    return hash_equals($_SESSION["csrf_token"] ?? "", $token);
}

function validasi_id($id, $prefix)
{
    return preg_match("/^$prefix\d{3}$/", $id) === 1;
}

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
    $stmt = mysqli_prepare($koneksi, "SELECT idProduk, jumlahProduk FROM keranjang WHERE idKeranjang = ?");
    mysqli_stmt_bind_param($stmt, "s", $idKeranjang);
    mysqli_stmt_execute($stmt);
    $cart = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$cart) return false;

    $idProduk = $cart["idProduk"];
    $jumlah   = (int) $cart["jumlahProduk"];

    $stmt = mysqli_prepare($koneksi, "SELECT stockProduk FROM produk WHERE idProduk = ?");
    mysqli_stmt_bind_param($stmt, "s", $idProduk);
    mysqli_stmt_execute($stmt);
    $produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$produk) return false;

    if ((int) $produk["stockProduk"] < $jumlah) return false;

    $stmt = mysqli_prepare($koneksi, "UPDATE produk SET stockProduk = stockProduk - ? WHERE idProduk = ?");
    mysqli_stmt_bind_param($stmt, "is", $jumlah, $idProduk);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return true;
}

function kembalikan_stok($koneksi, $idKeranjang)
{
    $stmt = mysqli_prepare($koneksi, "SELECT idProduk, jumlahProduk FROM keranjang WHERE idKeranjang = ?");
    mysqli_stmt_bind_param($stmt, "s", $idKeranjang);
    mysqli_stmt_execute($stmt);
    $cart = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$cart) return;

    $idProduk = $cart["idProduk"];
    $jumlah   = (int) $cart["jumlahProduk"];

    $stmt = mysqli_prepare($koneksi, "UPDATE produk SET stockProduk = stockProduk + ? WHERE idProduk = ?");
    mysqli_stmt_bind_param($stmt, "is", $jumlah, $idProduk);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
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
