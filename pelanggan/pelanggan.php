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

<?php if (isset($_SESSION["success"])): ?>
    <div class="alert alert-success" style="margin-bottom:20px;">
        <i class="fa-solid fa-circle-check"></i> <?= $_SESSION["success"] ?>
    </div>
<?php unset($_SESSION["success"]);endif; ?>

<?php if (isset($_SESSION["error"])): ?>
    <div class="alert alert-danger" style="margin-bottom:20px;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= $_SESSION[
            "error"
        ] ?>
    </div>
<?php unset($_SESSION["error"]);endif; ?>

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

<div id="formModal" style="display:none;position:fixed;z-index:9998;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;" onclick="if(event.target===this)closeFormModal()">
    <div style="background:#fff;border-radius:12px;max-width:600px;width:90%;max-height:90vh;overflow-y:auto;padding:24px;position:relative;">
        <button onclick="closeFormModal()" style="position:absolute;right:16px;top:16px;border:none;background:var(--danger);color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px;line-height:32px;text-align:center;">&times;</button>
        <div id="formContent"></div>
    </div>
</div>

<script>
function openFormModal(url) {
    document.getElementById('formModal').style.display = 'flex';
    document.getElementById('formContent').innerHTML = '<div style="text-align:center;padding:40px;"><i class="fa-solid fa-spinner fa-spin" style="font-size:32px;color:var(--text-muted);"></i></div>';
    fetch(url + (url.includes('?') ? '&' : '?') + 'modal=1')
        .then(r => r.text())
        .then(h => document.getElementById('formContent').innerHTML = h);
}
function closeFormModal() {
    document.getElementById('formModal').style.display = 'none';
}
document.addEventListener('submit', function(e) {
    if (e.target.closest('#formContent form')) {
        e.preventDefault();
        var form = e.target;
        var fd = new FormData(form);
        fetch(form.action, { method: 'POST', body: fd, redirect: 'manual' })
            .then(function(resp) {
                if (resp.type === 'opaqueredirect') { closeFormModal(); window.location.reload(); }
                else { resp.text().then(function(h) { document.getElementById('formContent').innerHTML = h; }); }
            });
    }
});
</script>

<?php require_once "../layouts/footer.php"; ?>
