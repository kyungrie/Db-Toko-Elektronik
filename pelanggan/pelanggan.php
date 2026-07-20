<?php
$page_title = "Data Pelanggan";

require_once "../koneksi.php";
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";

[$page, $search, $limit, $offset] = get_page_params();

$where = "";
if ($search) {
    $s = mysqli_real_escape_string($koneksi, $search);
    $where = "WHERE idPelanggan LIKE '%$s%' OR namaPelanggan LIKE '%$s%' OR alamatPelanggan LIKE '%$s%' OR noTlpPelanggan LIKE '%$s%'";
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM pelanggan $where"))["c"];

$result = mysqli_query($koneksi, "SELECT * FROM pelanggan $where ORDER BY idPelanggan LIMIT $limit OFFSET $offset");
?>

<?php require "../layouts/_alerts.php"; ?>

<form method="GET" class="search-bar">
    <input type="text" name="search" class="form-control" placeholder="Cari ID, nama, alamat, atau no telepon..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?>
        <a href="?" class="btn btn-warning"><i class="fa-solid fa-times"></i> Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;"><i class="fa-solid fa-people-group"></i> Data Pelanggan</h3>
        <?php if ($_SESSION["role"] == "Admin"): ?>
        <a href="#" onclick="openFormModal('tambah_pelanggan.php');return false;" class="btn btn-primary" style="text-decoration:none;">
            <i class="fa-solid fa-plus"></i> Tambah Pelanggan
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
                    <th>Alamat</th>
                    <th>No Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["idPelanggan"]) ?></td>
                    <td><?= htmlspecialchars($row["namaPelanggan"]) ?></td>
                    <td><?= htmlspecialchars($row["alamatPelanggan"]) ?></td>
                    <td><?= htmlspecialchars($row["noTlpPelanggan"]) ?></td>
                    <td>
                        <?php if ($_SESSION["role"] == "Admin"): ?>
                        <a href="#" onclick="openFormModal('edit_pelanggan.php?id=<?= $row['idPelanggan'] ?>');return false;" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus_pelanggan.php?id=<?= $row[
                            "idPelanggan"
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

<?php require "../layouts/_modal.php"; ?>

<?php require_once "../layouts/footer.php"; ?>
