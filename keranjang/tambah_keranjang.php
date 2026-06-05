<?php
$page_title = "Tambah Keranjang";
session_start();
require_once "../koneksi.php";
cek_akses(["Admin"]);

$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY idPelanggan");
$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY idProduk");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST["idKeranjang"];
    $idPlg  = $_POST["idPelanggan"];
    $idPrd  = $_POST["idProduk"];
    $jml    = $_POST["jumlahProduk"];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO keranjang (idKeranjang, idPelanggan, idProduk, jumlahProduk) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $id, $idPlg, $idPrd, $jml);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "TAMBAH", "keranjang", $id, "Keranjang $id ditambahkan");
        $_SESSION["success"] = "Data berhasil ditambahkan!";
        header("Location: keranjang.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        $error = $e->getCode() == 1062 ? "ID '$id' sudah digunakan!" : "Gagal: " . $e->getMessage();
    }
    mysqli_stmt_close($stmt);
}

require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";
?>

<div class="card" style="max-width:600px;">
    <h3 class="card-title"><i class="fa-solid fa-cart-plus"></i> Tambah Keranjang</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label class="form-label">ID Keranjang</label>
            <input type="text" name="idKeranjang" class="form-control" maxlength="5" placeholder="Contoh: KR002" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()" required>
        </div>
        <div class="form-group">
            <label class="form-label">Pelanggan</label>
            <select name="idPelanggan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($p = mysqli_fetch_assoc($pelanggan)): ?>
                    <option value="<?= $p["idPelanggan"] ?>"><?= htmlspecialchars($p["idPelanggan"] . " - " . $p["namaPelanggan"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Produk</label>
            <select name="idProduk" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($pr = mysqli_fetch_assoc($produk)): ?>
                    <option value="<?= $pr["idProduk"] ?>"><?= htmlspecialchars($pr["idProduk"] . " - " . $pr["namaProduk"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlahProduk" class="form-control" min="1" value="1" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="keranjang.php" class="btn btn-warning" style="margin:10px 0 0 0;">Batal</a>
        </div>
    </form>
</div>

<?php require_once "../layouts/footer.php"; ?>
