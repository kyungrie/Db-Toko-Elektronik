<?php
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$id = $_GET["id"] ?? "";
if (!$id) {
    header("Location: karyawan.php");
    exit();
}

// Ambil nama untuk log
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM karyawan WHERE idKaryawan = '$id'"),
);

if ($data) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM karyawan WHERE idKaryawan = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "HAPUS", "karyawan", $id, "Karyawan {$data["namaKaryawan"]} dihapus");
        $_SESSION["success"] = "Data berhasil dihapus!";
    } catch (mysqli_sql_exception $e) {
        $_SESSION["error"] = "Gagal hapus: {$data["namaKaryawan"]} masih memiliki relasi di tabel lain";
        header("Location: karyawan.php");
        exit();
    }
    mysqli_stmt_close($stmt);
}

header("Location: karyawan.php");
exit();
