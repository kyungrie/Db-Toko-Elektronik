<?php
$page_title = "Edit Keranjang";
$id = $_GET["id"] ?? "";
if (!$id) { header("Location: keranjang.php"); exit(); }

require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM keranjang WHERE idKeranjang = '$id'"));
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY idPelanggan");
$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY idProduk");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $idPlg = $_POST["idPelanggan"];
    $idPrd = $_POST["idProduk"];
    $jml   = $_POST["jumlahProduk"];

    if (!isset($error)) {
    $stmt = mysqli_prepare($koneksi,
        "UPDATE keranjang SET idPelanggan=?, idProduk=?, jumlahProduk=? WHERE idKeranjang=?");
    mysqli_stmt_bind_param($stmt, "ssis", $idPlg, $idPrd, $jml, $id);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "UBAH", "keranjang", $id, "Keranjang $id diperbarui");
        $_SESSION["success"] = "Data berhasil di edit!";
        header("Location: keranjang.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = "Gagal: " . $e->getMessage();
    }
    mysqli_stmt_close($stmt);
    }
}

if (!$modal) {
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";
}
?>

<div class="card" style="max-width:600px;">
    <h3 class="card-title"><i class="fa-solid fa-cart-plus"></i> Edit Keranjang</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Keranjang</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data["idKeranjang"]) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Pelanggan</label>
            <select name="idPelanggan" class="form-control" required>
                <?php mysqli_data_seek($pelanggan, 0); while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= $p["idPelanggan"] ?>" <?= $data["idPelanggan"] == $p["idPelanggan"] ? "selected" : "" ?>><?= htmlspecialchars($p["idPelanggan"] . " - " . $p["namaPelanggan"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Produk</label>
            <select name="idProduk" class="form-control" required>
                <?php mysqli_data_seek($produk, 0); while ($pr = mysqli_fetch_assoc($produk)): ?>
                    <option value="<?= $pr["idProduk"] ?>" <?= $data["idProduk"] == $pr["idProduk"] ? "selected" : "" ?>><?= htmlspecialchars($pr["idProduk"] . " - " . $pr["namaProduk"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlahProduk" class="form-control" min="1" value="<?= $data["jumlahProduk"] ?>" required>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="keranjang.php" class="btn btn-warning">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
