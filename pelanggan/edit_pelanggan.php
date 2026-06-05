<?php
$page_title = "Edit Pelanggan";
session_start();

$id = $_GET["id"] ?? "";
cek_akses(["Admin"]);
if (!$id) {
    header("Location: pelanggan.php");
    exit();
}

require_once "../koneksi.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE idPelanggan = '$id'"),
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["namaPelanggan"];
    $alamat = $_POST["alamatPelanggan"];
    $notlp = $_POST["noTlpPelanggan"];

    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE pelanggan SET namaPelanggan=?, alamatPelanggan=?, noTlpPelanggan=? WHERE idPelanggan=?",
    );
    mysqli_stmt_bind_param($stmt, "ssss", $nama, $alamat, $notlp, $id);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas(
            $koneksi,
            "UBAH",
            "pelanggan",
            $id,
            "Data pelanggan $nama diperbarui",
        );
        $_SESSION["success"] = "Data berhasil di edit!";
        header("Location: pelanggan.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal: " . $e->getMessage();
    }
    mysqli_stmt_close($stmt);
}

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";
?>

<div class="card" style="max-width:600px;">
    <h3 class="card-title"><i class="fa-solid fa-people-group"></i> Edit Pelanggan</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">ID Pelanggan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars(
                $data["idPelanggan"],
            ) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="namaPelanggan" class="form-control" value="<?= htmlspecialchars(
                $data["namaPelanggan"],
            ) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamatPelanggan" class="form-control" value="<?= htmlspecialchars(
                $data["alamatPelanggan"],
            ) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">No Telepon</label>
            <input type="text" name="noTlpPelanggan" class="form-control" maxlength="13" value="<?= htmlspecialchars(
                $data["noTlpPelanggan"],
            ) ?>" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="pelanggan.php" class="btn btn-warning" style="margin:10px 0 0 0">Batal</a>
        </div>
    </form>
</div>

<?php require_once "../layouts/footer.php"; ?>
