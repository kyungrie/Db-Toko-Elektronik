<?php
session_start();
require_once "koneksi.php";
cek_akses(["Admin"]);

$folder = "backup/";
if (!is_dir($folder)) mkdir($folder, 0777, true);

if (isset($_GET["download"])) {
    $filename = "tokoelektronik_" . date("Y-m-d_H-i-s") . ".sql";

    $output = "-- Backup TokoElektronik - " . date("Y-m-d H:i:s") . "\n\n";

    $tables = mysqli_query($koneksi, "SHOW TABLES");
    while ($row = mysqli_fetch_array($tables)) {
        $table = $row[0];

        $create = mysqli_fetch_assoc(mysqli_query($koneksi, "SHOW CREATE TABLE `$table`"));
        $output .= "\n-- Struktur tabel `$table`\n";
        $output .= $create["Create Table"] . ";\n\n";

        $data = mysqli_query($koneksi, "SELECT * FROM `$table`");
        if (mysqli_num_rows($data) > 0) {
            $output .= "-- Data tabel `$table`\n";
            while ($row2 = mysqli_fetch_row($data)) {
                $vals = array_map(function($v) {
                    return $v === null ? "NULL" : "'" . mysqli_real_escape_string($GLOBALS["koneksi"], $v) . "'";
                }, $row2);
                $output .= "INSERT INTO `$table` VALUES (" . implode(",", $vals) . ");\n";
            }
            $output .= "\n";
        }
    }

    file_put_contents($folder . $filename, $output);
    log_aktivitas($koneksi, "BACKUP", "database", "-", "Backup database: $filename");
    $_SESSION["success"] = "Backup berhasil!";
    $_SESSION["pending_download"] = "backup/$filename";

    header("Location: backup.php");
    exit();
}

$page_title = "Backup Database";
require_once "layouts/header.php";
require_once "layouts/sidebar.php";
require_once "layouts/topbar.php";

// Ambil daftar backup yang sudah ada
$backups = is_dir("backup") ? array_diff(scandir("backup"), [".", ".."]) : [];
?>

<?php if (isset($_SESSION["pending_download"])): ?>
<script>
    (function() {
        var a = document.createElement('a');
        a.href = "<?= $_SESSION["pending_download"] ?>";
        a.download = "";
        document.body.appendChild(a);
        a.click();
        a.remove();
    })();
</script>
<?php unset($_SESSION["pending_download"]); endif; ?>

<?php if (isset($_SESSION["success"])): ?>
    <div class="alert alert-success" style="margin-bottom:20px;">
        <i class="fa-solid fa-circle-check"></i> <?= $_SESSION["success"] ?>
    </div>
<?php unset($_SESSION["success"]);endif; ?>

<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h3 style="margin:0;"><i class="fa-solid fa-database"></i> Backup Database</h3>
        <a href="?download=1" class="btn btn-primary" style="text-decoration:none;">
            <i class="fa-solid fa-download"></i> Download Backup Baru
        </a>
    </div>
    <p style="margin-bottom:20px;color:var(--text-muted);">
        Klik tombol di atas untuk mendownload file SQL backup database TokoElektronik.
        Setiap backup akan tercatat di log aktivitas.
    </p>

    <?php if (count($backups) > 0): ?>
    <h4 style="margin-bottom:12px;">Riwayat Backup Tersimpan</h4>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama File</th>
                    <th>Ukuran</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $backups = array_reverse($backups);
                foreach ($backups as $file):

                    $path = "backup/$file";
                    $size = filesize($path);
                    $size_fmt =
                        $size > 1024
                            ? round($size / 1024, 1) . " KB"
                            : $size . " B";
                    $date = date("d/m/Y H:i", filemtime($path));
                    ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><a href="backup/<?= $file ?>" download><?= htmlspecialchars($file) ?></a></td>
                    <td><?= $size_fmt ?></td>
                    <td><?= $date ?></td>
                </tr>
                <?php
                endforeach;
                ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once "layouts/footer.php"; ?>
