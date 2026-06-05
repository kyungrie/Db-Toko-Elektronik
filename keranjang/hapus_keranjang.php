<?php
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$id = $_GET["id"] ?? "";
if (!$id) { header("Location: keranjang.php"); exit(); }

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM keranjang WHERE idKeranjang = '$id'"));

if ($data) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM keranjang WHERE idKeranjang = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "HAPUS", "keranjang", $id, "Keranjang $id dihapus");
        $_SESSION["success"] = "Data berhasil dihapus!";
    } catch (mysqli_sql_exception $e) {
        $_SESSION["error"] = "Gagal hapus: masih memiliki relasi di tabel lain";
        header("Location: keranjang.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}

header("Location: keranjang.php");
exit();
