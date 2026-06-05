<?php
$page_title = "Log Aktivitas";

require_once "koneksi.php";
require_once "layouts/header.php";
require_once "layouts/sidebar.php";
require_once "layouts/topbar.php";

[$page, $search, $limit, $offset] = get_page_params(20);

$where = "";
if ($search) {
    $s = mysqli_real_escape_string($koneksi, $search);
    $where = "WHERE l.username LIKE '%$s%' OR l.aksi LIKE '%$s%' OR l.tabel LIKE '%$s%' OR l.detail LIKE '%$s%'";
}

$total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS c FROM log_aktivitas l LEFT JOIN users u ON l.idUser = u.id $where"))["c"];

$result = mysqli_query($koneksi, "SELECT l.*, u.nama AS namaUser FROM log_aktivitas l LEFT JOIN users u ON l.idUser = u.id $where ORDER BY l.created_at DESC LIMIT $limit OFFSET $offset");
?>

<form method="GET" class="search-bar">
    <input type="text" name="search" class="form-control" placeholder="Cari username, aksi, tabel, atau detail..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-search"></i> Cari</button>
    <?php if ($search): ?>
        <a href="?" class="btn btn-warning"><i class="fa-solid fa-times"></i> Reset</a>
    <?php endif; ?>
</form>

<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Aktivitas</h3>
        <span style="background:var(--primary);color:#fff;padding:4px 12px;border-radius:20px;font-size:13px;">
            <?= $total ?> total
        </span>
    </div>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>Tabel</th>
                    <th>ID Data</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date(
                        "d/m/Y H:i",
                        strtotime($row["created_at"]),
                    ) ?></td>
                    <td><?= htmlspecialchars(
                        $row["namaUser"] ?? $row["username"],
                    ) ?></td>
                    <td>
                        <?php $badge = match ($row["aksi"]) {
                            "TAMBAH" => "success",
                            "UBAH" => "warning",
                            "HAPUS" => "danger",
                            "BACKUP" => "info",
                        }; ?>
                        <span class="badge badge-<?= $badge ?>"><?= $row[
    "aksi"
] ?></span>
                    </td>
                    <td><?= htmlspecialchars($row["tabel"]) ?></td>
                    <td><?= htmlspecialchars($row["idData"]) ?></td>
                    <td><?= htmlspecialchars($row["detail"]) ?></td>
                </tr>
                <?php endwhile;
                ?>
            </tbody>
        </table>
    </div>
    <?php render_pagination($total, $page, $limit, $search); ?>
</div>

<?php require_once "layouts/footer.php"; ?>
