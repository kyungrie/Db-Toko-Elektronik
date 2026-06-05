<?php
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$id = $_GET["id"] ?? "";
if (!$id) { header("Location: pelanggan.php"); exit(); }

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE idPelanggan = '$id'")
);

if ($data) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM pelanggan WHERE idPelanggan = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "HAPUS", "pelanggan", $id, "Pelanggan {$data["namaPelanggan"]} dihapus");
        $_SESSION["success"] = "Data berhasil dihapus!";
    } catch (mysqli_sql_exception $e) {
        $_SESSION["error"] = "Gagal hapus: {$data["namaPelanggan"]} masih memiliki relasi di tabel lain";
        header("Location: pelanggan.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}

header("Location: pelanggan.php");
exit();
