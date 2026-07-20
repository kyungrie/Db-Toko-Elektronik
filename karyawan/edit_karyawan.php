<?php
$page_title = "Edit Karyawan";
require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

$id = $_GET["id"] ?? "";
if (!$id) {
    header("Location: karyawan.php");
    exit();
}

// Ambil data lama
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM karyawan WHERE idKaryawan = '$id'"),
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $nama = $_POST["namaKaryawan"];
    $posisi = $_POST["posisiKaryawan"];
    $gaji = $_POST["gajiKaryawan"];

    if (!isset($error)) {
    $stmt = mysqli_prepare(
        $koneksi,
        "UPDATE karyawan SET namaKaryawan=?, posisiKaryawan=?, gajiKaryawan=? WHERE idKaryawan=?",
    );
    mysqli_stmt_bind_param($stmt, "ssds", $nama, $posisi, $gaji, $id);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "UBAH", "karyawan", $id, "Data karyawan $nama diperbarui");
        $_SESSION["success"] = "Data berhasil di edit!";
        header("Location: karyawan.php");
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
    <h3 class="card-title"><i class="fa-solid fa-user-pen"></i> Edit Karyawan</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Karyawan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars(
                $data["idKaryawan"],
            ) ?>" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Karyawan</label>
            <input type="text" name="namaKaryawan" class="form-control" value="<?= htmlspecialchars(
                $data["namaKaryawan"],
            ) ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Posisi</label>
            <select name="posisiKaryawan" class="form-control" required>
                <?php foreach (
                    ["staff", "manager", "admin", "teknisi", "kasir", "gudang"]
                    as $p
                ): ?>
                    <option value="<?= $p ?>" <?= $data["posisiKaryawan"] == $p
    ? "selected"
    : "" ?>><?= ucfirst($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Gaji</label>
            <input type="number" name="gajiKaryawan" class="form-control" step="0.01" value="<?= $data[
                "gajiKaryawan"
            ] ?>" required>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="karyawan.php" class="btn btn-warning">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
