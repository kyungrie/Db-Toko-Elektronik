<?php
$page_title = "Tambah Transaksi";
require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

$karyawan   = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY idKaryawan");
$pelanggan  = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY idPelanggan");
$keranjang  = mysqli_query($koneksi, "SELECT * FROM keranjang ORDER BY idKeranjang");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $id     = $_POST["idTransaksi"];
    $idKy   = $_POST["idKaryawan"];
    $idPl   = $_POST["idPelanggan"];
    $idKr   = $_POST["idKeranjang"];
    $tgl    = $_POST["tanggalTransaksi"];
    $status = $_POST["statusTransaksi"];
    $metode = $_POST["metodePembayaran"] ?? 'cash';

    if (!validasi_id($id, "TR")) {
        $error = "Format ID tidak valid. Gunakan TR diikuti 3 angka (contoh: TR001)";
    }

    if (!isset($error)) {
    $cart = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT k.idProduk, k.jumlahProduk, p.hargaProduk, p.stockProduk
         FROM keranjang k JOIN produk p ON k.idProduk = p.idProduk
         WHERE k.idKeranjang = '$idKr'"));

    if ($cart) {
        $total = (int) $cart["jumlahProduk"] * (float) $cart["hargaProduk"];
        if ($status == "selesai" && (int) $cart["stockProduk"] < (int) $cart["jumlahProduk"]) {
            $error = "Stok produk tidak mencukupi! (Stok: {$cart['stockProduk']}, dibutuhkan: {$cart['jumlahProduk']})";
        }
    } else {
        $total = 0;
    }

    if (!isset($error)) {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO transaksi (idTransaksi, idKaryawan, idPelanggan, idKeranjang, tanggalTransaksi, statusTransaksi, metodePembayaran, totalPembayaran) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssssssd", $id, $idKy, $idPl, $idKr, $tgl, $status, $metode, $total);

        try {
            mysqli_stmt_execute($stmt);

            if ($status == "selesai") {
                kurangi_stok($koneksi, $idKr);
            }

            log_aktivitas($koneksi, "TAMBAH", "transaksi", $id, "Transaksi $id ditambahkan");
            $_SESSION["success"] = "Data berhasil ditambahkan!";
            header("Location: transaksi.php");
            exit();
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() == 1062 ? "ID '$id' sudah digunakan!" : "Gagal: " . $e->getMessage();
        }
    mysqli_stmt_close($stmt);
    }
    }
}

if (!$modal) {
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";
}
?>

<div class="card" style="max-width:600px;">
    <h3 class="card-title"><i class="fa-solid fa-receipt"></i> Tambah Transaksi</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Transaksi</label>
            <input type="text" name="idTransaksi" class="form-control" maxlength="5" placeholder="Contoh: TR002" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase()" required>
        </div>
        <div class="form-group">
            <label class="form-label">Karyawan</label>
            <select name="idKaryawan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($k = mysqli_fetch_assoc($karyawan)): ?>
                    <option value="<?= $k["idKaryawan"] ?>"><?= htmlspecialchars($k["idKaryawan"] . " - " . $k["namaKaryawan"]) ?></option>
                <?php endwhile; ?>
            </select>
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
            <label class="form-label">Tanggal Transaksi</label>
            <input type="datetime-local" name="tanggalTransaksi" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="statusTransaksi" class="form-control" required>
                <option value="pending">Pending</option>
                <option value="selesai">Selesai</option>
                <option value="batal">Batal</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Metode Pembayaran</label>
            <select name="metodePembayaran" class="form-control" required>
                <option value="cash">Cash</option>
                <option value="transferBank">Transfer Bank</option>
                <option value="e-wallet">E-Wallet</option>
                <option value="kartu kredit">Kartu Kredit</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Keranjang</label>
            <select name="idKeranjang" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php while ($kr = mysqli_fetch_assoc($keranjang)): ?>
                    <option value="<?= $kr["idKeranjang"] ?>"><?= htmlspecialchars($kr["idKeranjang"]) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="transaksi.php" class="btn btn-warning" style="margin:10px 0 0 0;">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
