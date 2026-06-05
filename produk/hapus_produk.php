<?php
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$id = $_GET["id"] ?? "";
if (!$id) {
    header("Location: produk.php");
    exit();
}

// Ambil nama untuk log
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM produk WHERE idProduk = '$id'"),
);

if ($data) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM produk WHERE idProduk = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "HAPUS", "produk", $id, "Produk {$data["namaProduk"]} dihapus");
        $_SESSION["success"] = "Data berhasil dihapus!";
    } catch (mysqli_sql_exception $e) {
        $_SESSION["error"] = "Gagal hapus: {$data["namaProduk"]} masih memiliki relasi di tabel lain";
        header("Location: produk.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}
header("Location: produk.php");
exit();
