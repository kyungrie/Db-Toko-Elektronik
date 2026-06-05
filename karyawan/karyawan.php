<?php
$page_title = "Data Karyawan";

require_once "../koneksi.php";
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";

[$page, $search, $limit, $offset] = get_page_params();

$where = "";
if ($search) {
    $s = mysqli_real_escape_string($koneksi, $search);
    $where = "WHERE idKaryawan LIKE '%$s%' OR namaKaryawan LIKE '%$s%' OR posisiKaryawan LIKE '%$s%'";
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM karyawan $where"))["c"];

$result = mysqli_query($koneksi, "SELECT * FROM karyawan $where ORDER BY idKaryawan LIMIT $limit OFFSET $offset");
?>

<?php if (isset($_SESSION["success"])): ?>
    <div class="alert alert-success" style="margin-bottom:20px;">
        <i class="fa-solid fa-circle-check"></i> <?= $_SESSION["success"] ?>
    </div>
<?php unset($_SESSION["success"]);endif; ?>

<?php if (isset($_SESSION["error"])): ?>
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= $_SESSION["error"] ?>
    </div>
<?php unset($_SESSION["error"]);endif; ?>

<form method="GET" class="search-bar">
    <input type="text" name="search" class="form-control" placeholder="Cari ID, nama, atau posisi..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?>
        <a href="?" class="btn btn-warning"><i class="fa-solid fa-times"></i> Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;"><i class="fa-solid fa-users"></i> Data Karyawan</h3>
        <?php if ($_SESSION["role"] == "Admin"): ?>
        <a href="tambah_karyawan.php" class="btn btn-primary" style="text-decoration:none;">
            <i class="fa-solid fa-plus"></i> Tambah Karyawan
        </a>
        <?php endif; ?>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Gaji</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["idKaryawan"]) ?></td>
                    <td><?= htmlspecialchars($row["namaKaryawan"]) ?></td>
                    <td><?= htmlspecialchars($row["posisiKaryawan"]) ?></td>
                    <td>Rp <?= number_format(
                        $row["gajiKaryawan"],
                        0,
                        ",",
                        ".",
                    ) ?></td>
                    <td>
                        <?php if ($_SESSION["role"] == "Admin"): ?>
                        <a href="edit_karyawan.php?id=<?= $row[
                            "idKaryawan"
                        ] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus_karyawan.php?id=<?= $row[
                            "idKaryawan"
                        ] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        <?php else: ?>
                        <span class="badge badge-info">Read Only</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile;
                ?>
            </tbody>
        </table>
    </div>
    <?php render_pagination($total, $page, $limit, $search); ?>
</div>

<?php require_once "../layouts/footer.php"; ?>
