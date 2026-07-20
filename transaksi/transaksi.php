<?php
$page_title = "Data Transaksi";
require_once "../koneksi.php";
require_once "../layouts/header.php";
require_once "../layouts/sidebar.php";
require_once "../layouts/topbar.php";

[$page, $search, $limit, $offset] = get_page_params();

$where = "";
if ($search) {
    $s = mysqli_real_escape_string($koneksi, $search);
    $where = "WHERE t.idTransaksi LIKE '%$s%' OR k.namaKaryawan LIKE '%$s%' OR p.namaPelanggan LIKE '%$s%' OR t.statusTransaksi LIKE '%$s%'";
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM transaksi t LEFT JOIN karyawan k ON t.idKaryawan = k.idKaryawan LEFT JOIN pelanggan p ON t.idPelanggan = p.idPelanggan LEFT JOIN keranjang kr ON t.idKeranjang = kr.idKeranjang $where"))["c"];

$result = mysqli_query($koneksi, "SELECT t.*, k.namaKaryawan, p.namaPelanggan, kr.idProduk FROM transaksi t LEFT JOIN karyawan k ON t.idKaryawan = k.idKaryawan LEFT JOIN pelanggan p ON t.idPelanggan = p.idPelanggan LEFT JOIN keranjang kr ON t.idKeranjang = kr.idKeranjang $where ORDER BY t.tanggalTransaksi DESC LIMIT $limit OFFSET $offset");
?>

<?php if (isset($_SESSION["success"])): ?>
    <div class="alert alert-success" style="margin-bottom:20px;"><i class="fa-solid fa-circle-check"></i> <?= $_SESSION["success"] ?></div>
<?php unset($_SESSION["success"]);endif; ?>
<?php if (isset($_SESSION["error"])): ?>
    <div class="alert alert-danger" style="margin-bottom:20px;"><i class="fa-solid fa-triangle-exclamation"></i> <?= $_SESSION["error"] ?></div>
<?php unset($_SESSION["error"]);endif; ?>

<form method="GET" class="search-bar">
    <input type="text" name="search" class="form-control" placeholder="Cari ID, karyawan, pelanggan, atau status..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?>
        <a href="?" class="btn btn-warning"><i class="fa-solid fa-times"></i> Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;"><i class="fa-solid fa-receipt"></i> Data Transaksi</h3>
        <?php if ($_SESSION["role"] == "Admin"): ?>
        <a href="#" onclick="openFormModal('tambah_transaksi.php');return false;" class="btn btn-primary" style="text-decoration:none;">
            <i class="fa-solid fa-plus"></i> Tambah Transaksi
        </a>
        <?php endif; ?>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Karyawan</th>
                    <th>Pelanggan</th>
                    <th>ID Keranjang</th>
                    <th>Status</th>
                    <th>Metode</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row["idTransaksi"]) ?></td>
                    <td><?= date("d/m/Y H:i", strtotime($row["tanggalTransaksi"] ?? 'now')) ?></td>
                    <td><?= htmlspecialchars($row["namaKaryawan"] ?? $row["idKaryawan"]) ?></td>
                    <td><?= htmlspecialchars($row["namaPelanggan"] ?? $row["idPelanggan"]) ?></td>
                    <td><?= htmlspecialchars($row["idKeranjang"]) ?></td>
                    <td>
                        <?php
                        $badge = match ($row["statusTransaksi"] ?? 'pending') {
                            "selesai" => "success",
                            "batal" => "danger",
                            "pending" => "warning",
                        };
                        ?>
                        <span class="badge badge-<?= $badge ?>"><?= ucfirst($row["statusTransaksi"] ?? 'pending') ?></span>
                    </td>
                    <td><?= htmlspecialchars($row["metodePembayaran"] ?? '-') ?></td>
                    <td>Rp <?= number_format($row["totalPembayaran"] ?? 0, 0, ",", ".") ?></td>
                    <td>
                        <?php if ($_SESSION["role"] == "Admin"): ?>
                        <a href="#" onclick="openDetail('<?= $row["idTransaksi"] ?>');return false;" class="btn btn-sm btn-info">Detail</a>
                        <a href="#" onclick="openFormModal('edit_transaksi.php?id=<?= $row['idTransaksi'] ?>');return false;" class="btn btn-sm btn-warning">Edit</a>
                        <a href="hapus_transaksi.php?id=<?= $row["idTransaksi"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        <?php else: ?>
                        <a href="#" onclick="openDetail('<?= $row["idTransaksi"] ?>');return false;" class="btn btn-sm btn-info">Detail</a>
                        <span class="badge badge-info">Read Only</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php render_pagination($total, $page, $limit, $search); ?>
</div>

<div id="detailModal" style="display:none;position:fixed;z-index:9999;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;" onclick="if(event.target===this)closeDetail()">
    <div style="background:#fff;border-radius:12px;max-width:700px;width:90%;max-height:90vh;overflow-y:auto;padding:24px;position:relative;">
        <button onclick="closeDetail()" style="position:absolute;right:16px;top:16px;border:none;background:var(--danger);color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px;line-height:32px;text-align:center;">&times;</button>
        <div id="detailContent"></div>
    </div>
</div>

<script>
function openDetail(id) {
    document.getElementById('detailModal').style.display = 'flex';
    document.getElementById('detailContent').innerHTML = '<div style="text-align:center;padding:40px;"><i class="fa-solid fa-spinner fa-spin" style="font-size:32px;color:var(--text-muted);"></i></div>';
    fetch('detail_transaksi.php?id=' + id + '&modal=1')
        .then(r => r.text())
        .then(h => document.getElementById('detailContent').innerHTML = h);
}
function closeDetail() {
    document.getElementById('detailModal').style.display = 'none';
}
</script>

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
