<?php
$page_title = "Edit Transaksi";
$id = $_GET["id"] ?? "";
if (!$id) { header("Location: transaksi.php"); exit(); }

require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE idTransaksi = '$id'"));
$karyawan  = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY idKaryawan");
$pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY idPelanggan");
$keranjang = mysqli_query($koneksi, "SELECT * FROM keranjang ORDER BY idKeranjang");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $idKy   = $_POST["idKaryawan"];
    $idPl   = $_POST["idPelanggan"];
    $idKr   = $_POST["idKeranjang"];
    $tgl    = $_POST["tanggalTransaksi"];
    $status = $_POST["statusTransaksi"];
    $metode = $_POST["metodePembayaran"] ?? 'cash';

    $oldStatus = $data["statusTransaksi"] ?? "pending";
    $oldCart   = $data["idKeranjang"] ?? "";

    $cart = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT k.idProduk, k.jumlahProduk, p.hargaProduk, p.stockProduk
         FROM keranjang k JOIN produk p ON k.idProduk = p.idProduk
         WHERE k.idKeranjang = '$idKr'"));

    if ($cart) {
        $total = (int) $cart["jumlahProduk"] * (float) $cart["hargaProduk"];
        $needed = ($oldStatus == "selesai" && $oldCart == $idKr) ? 0 : (int) $cart["jumlahProduk"];
        if ($status == "selesai" && (int) $cart["stockProduk"] < $needed) {
            $error = "Stok produk tidak mencukupi! (Stok: {$cart['stockProduk']}, dibutuhkan: $needed)";
        }
    } else {
        $total = 0;
    }

    if (!isset($error)) {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE transaksi SET idKaryawan=?, idPelanggan=?, idKeranjang=?, tanggalTransaksi=?, statusTransaksi=?, metodePembayaran=?, totalPembayaran=? WHERE idTransaksi=?");
        mysqli_stmt_bind_param($stmt, "ssssssds", $idKy, $idPl, $idKr, $tgl, $status, $metode, $total, $id);

        try {
            mysqli_stmt_execute($stmt);

            if ($oldStatus == "selesai" && $status != "selesai") {
                kembalikan_stok($koneksi, $oldCart);
            } elseif ($oldStatus != "selesai" && $status == "selesai") {
                kurangi_stok($koneksi, $idKr);
            } elseif ($oldStatus == "selesai" && $status == "selesai" && $oldCart != $idKr) {
                kembalikan_stok($koneksi, $oldCart);
                kurangi_stok($koneksi, $idKr);
            }

            log_aktivitas($koneksi, "UBAH", "transaksi", $id, "Transaksi $id diperbarui");
            $_SESSION["success"] = "Data berhasil di edit!";
            header("Location: transaksi.php");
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
    <h3 class="card-title"><i class="fa-solid fa-receipt"></i> Edit Transaksi</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Transaksi</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data["idTransaksi"]) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Karyawan</label>
            <select name="idKaryawan" class="form-control" required>
                <?php mysqli_data_seek($karyawan, 0); while ($k = mysqli_fetch_assoc($karyawan)): ?>
                    <option value="<?= $k["idKaryawan"] ?>" <?= $data["idKaryawan"] == $k["idKaryawan"] ? "selected" : "" ?>><?= htmlspecialchars($k["idKaryawan"] . " - " . $k["namaKaryawan"]) ?></option>
                <?php endwhile; ?>
            </select>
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
            <label class="form-label">Tanggal Transaksi</label>
            <input type="datetime-local" name="tanggalTransaksi" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($data['tanggalTransaksi'] ?? 'now')) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="statusTransaksi" class="form-control" required>
                <option value="pending" <?= ($data['statusTransaksi'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="selesai" <?= ($data['statusTransaksi'] ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="batal" <?= ($data['statusTransaksi'] ?? '') == 'batal' ? 'selected' : '' ?>>Batal</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Metode Pembayaran</label>
            <select name="metodePembayaran" class="form-control" required>
                <option value="cash" <?= ($data['metodePembayaran'] ?? '') == 'cash' ? 'selected' : '' ?>>Cash</option>
                <option value="transferBank" <?= ($data['metodePembayaran'] ?? '') == 'transferBank' ? 'selected' : '' ?>>Transfer Bank</option>
                <option value="e-wallet" <?= ($data['metodePembayaran'] ?? '') == 'e-wallet' ? 'selected' : '' ?>>E-Wallet</option>
                <option value="kartu kredit" <?= ($data['metodePembayaran'] ?? '') == 'kartu kredit' ? 'selected' : '' ?>>Kartu Kredit</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Keranjang</label>
            <select name="idKeranjang" class="form-control" required>
                <?php mysqli_data_seek($keranjang, 0); while ($kr = mysqli_fetch_assoc($keranjang)): ?>
                    <option value="<?= $kr["idKeranjang"] ?>" <?= $data["idKeranjang"] == $kr["idKeranjang"] ? "selected" : "" ?>><?= htmlspecialchars($kr["idKeranjang"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="transaksi.php" class="btn btn-warning">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
