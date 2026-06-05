<?php
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$id = $_GET["id"] ?? "";
if (!$id) { header("Location: transaksi.php"); exit(); }

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE idTransaksi = '$id'"));

if ($data) {
    if (($data["statusTransaksi"] ?? "") == "selesai") {
        kembalikan_stok($koneksi, $data["idKeranjang"]);
    }

    $stmt = mysqli_prepare($koneksi, "DELETE FROM transaksi WHERE idTransaksi = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "HAPUS", "transaksi", $id, "Transaksi $id dihapus");
        $_SESSION["success"] = "Data berhasil dihapus!";
    } catch (mysqli_sql_exception $e) {
        $_SESSION["error"] = "Gagal hapus: masih memiliki relasi di tabel lain";
        header("Location: transaksi.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}

header("Location: transaksi.php");
exit();
