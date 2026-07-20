<?php
$page_title = "Tambah Karyawan";
require_once "../koneksi.php";
cek_akses(["Admin"]);
$modal = isset($_GET["modal"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) $error = "Invalid request";

    $id = $_POST["idKaryawan"];
    $nama = $_POST["namaKaryawan"];
    $posisi = $_POST["posisiKaryawan"];
    $gaji = $_POST["gajiKaryawan"];

    if (!validasi_id($id, "KY")) {
        $error = "Format ID tidak valid. Gunakan KY diikuti 3 angka (contoh: KY001)";
    }

    if (!isset($error)) {
    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO karyawan (idKaryawan, namaKaryawan, posisiKaryawan, gajiKaryawan) VALUES (?, ?, ?, ?)",
    );
    mysqli_stmt_bind_param($stmt, "sssd", $id, $nama, $posisi, $gaji);

    try {
        mysqli_stmt_execute($stmt);
        log_aktivitas($koneksi, "TAMBAH", "karyawan", $id, "Karyawan $nama ditambahkan");
        $_SESSION["success"] = "Data berhasil ditambahkan!";
        header("Location: karyawan.php");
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
    <h3 class="card-title"><i class="fa-solid fa-user-plus"></i> Tambah Karyawan</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= $modal ? htmlspecialchars($_SERVER['REQUEST_URI']) : '' ?>">
        <div class="form-group">
            <label class="form-label">ID Karyawan</label>
            <input type="text" name="idKaryawan" class="form-control" maxlength="5" placeholder="Contoh: KY002" style="text-transform:uppercase;" oninput="this.value = this.value.toUpperCase()" required>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Karyawan</label>
            <input type="text" name="namaKaryawan" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Posisi</label>
            <select name="posisiKaryawan" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="staff">Staff</option>
                <option value="manager">Manager</option>
                <option value="admin">Admin</option>
                <option value="teknisi">Teknisi</option>
                <option value="kasir">Kasir</option>
                <option value="gudang">Gudang</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Gaji</label>
            <input type="number" name="gajiKaryawan" class="form-control" step="0.01" required>
        </div>
        <div class="form-group">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="karyawan.php" class="btn btn-warning" style="margin:10px 0 0 0;">Batal</a>
        </div>
    </form>
</div>

<?php if (!$modal) require_once "../layouts/footer.php"; ?>
