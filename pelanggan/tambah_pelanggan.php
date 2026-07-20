<?php
$page_title = "Tambah Pelanggan";
require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $id = $_POST["idPelanggan"];
    $nama = $_POST["namaPelanggan"];
    $alamat = $_POST["alamatPelanggan"];
    $notlp = $_POST["noTlpPelanggan"];

    if (!validasi_id($id, "PL")) {
        $error = "Format ID tidak valid. Gunakan PL diikuti 3 angka (contoh: PL001)";
    }

    if (!isset($error)) {
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO pelanggan (idPelanggan, namaPelanggan, alamatPelanggan, noTlpPelanggan) VALUES (?, ?, ?, ?)",
    );
    mysqli_stmt_bind_param($stmt, "ssss", $id, $nama, $alamat, $notlp);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas(
            $koneksi,
            "TAMBAH",
            "pelanggan",
            $id,
            "Pelanggan $nama ditambahkan",
        );
        $_SESSION["success"] = "Data berhasil ditambahkan!";
        header("Location: pelanggan.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            $error = "ID '$id' sudah digunakan!";
        } else {
            $error = "Gagal: " . $e->getMessage();
        }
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
    <h3 class="card-title"><i class="fa-solid fa-people-group"></i> Tambah Pelanggan</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Pelanggan</label>
            <input type="text" name="idPelanggan" class="form-control" maxlength="5" placeholder="Contoh: PL002" style="text-transform:uppercase;" oninput="this.value = this.value.toUpperCase()" required>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" name="namaPelanggan" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamatPelanggan" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">No Telepon</label>
            <input type="text" name="noTlpPelanggan" class="form-control" maxlength="13" required>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="pelanggan.php" class="btn btn-warning" style="margin:10px 0 0 0;">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
