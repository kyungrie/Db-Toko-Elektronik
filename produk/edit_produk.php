<?php
$page_title = "Edit Produk";
require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

$id = $_GET["id"] ?? "";
if (!$id) {
    header("Location: produk.php");
    exit();
}

// Ambil data lama
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM produk WHERE idProduk = '$id'"),
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $nama = $_POST["namaProduk"];
    $harga = $_POST["hargaProduk"];
    $stok = $_POST["stockProduk"];

    if (!isset($error)) {
    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE produk SET namaProduk=?, hargaProduk=?, stockProduk=? WHERE idProduk=?",
    );
    mysqli_stmt_bind_param($stmt, "ssds", $nama, $harga, $stok, $id);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "UBAH", "produk", $id, "Data produk $nama diperbarui");
        $_SESSION["success"] = "Data berhasil di edit!";
        header("Location: produk.php");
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
    <h3 class="card-title"><i class="fa-solid fa-dolly"></i> Edit Produk</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Produk</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars(
                $data["idProduk"],
            ) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="namaProduk" class="form-control" value="<?= htmlspecialchars(
                $data["namaProduk"],
            ) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Harga Produk</label>
            <input type="number" name="hargaProduk" class="form-control" step="0.01" value="<?= $data[
                "hargaProduk"
            ] ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Stok Produk</label>
            <input type="number" name="stockProduk" class="form-control" step="1" value="<?= $data[
                "stockProduk"
            ] ?>" required>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="produk.php" class="btn btn-warning" style="margin:10px 0 0 0;">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
