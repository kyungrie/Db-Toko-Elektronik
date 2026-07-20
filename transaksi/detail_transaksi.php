<?php
$page_title = "Detail Transaksi";
require_once "../koneksi.php";

$id = $_GET["id"] ?? "";
if (!$id) { header("Location: transaksi.php"); exit(); }

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT t.*, k.namaKaryawan, p.namaPelanggan, p.alamatPelanggan,
           kr.idProduk, kr.jumlahProduk,
           pr.namaProduk, pr.hargaProduk
    FROM transaksi t
    LEFT JOIN karyawan k ON t.idKaryawan = k.idKaryawan
    LEFT JOIN pelanggan p ON t.idPelanggan = p.idPelanggan
    LEFT JOIN keranjang kr ON t.idKeranjang = kr.idKeranjang
    LEFT JOIN produk pr ON kr.idProduk = pr.idProduk
    WHERE t.idTransaksi = '$id'
"));

if (!$data) { header("Location: transaksi.php"); exit(); }

$modal = isset($_GET["modal"]);
if (!$modal) {
    require_once "../layouts/header.php";
    require_once "../layouts/sidebar.php";
    require_once "../layouts/topbar.php";
}
?>
<div class="card" style="max-width:700px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
        <h3 style="margin:0;"><i class="fa-solid fa-receipt"></i> Invoice <?= htmlspecialchars($data["idTransaksi"]) ?></h3>
        <span class="badge badge-<?= match($data["statusTransaksi"]) { "selesai" => "success", "batal" => "danger", default => "warning" } ?>"><?= ucfirst($data["statusTransaksi"]) ?></span>
    </div>

    <table style="width:100%;border-collapse:collapse;margin-bottom:24px;">
        <tr><td style="padding:6px 12px 6px 0;color:var(--text-muted);width:140px;">Tanggal</td><td><?= date("d/m/Y H:i", strtotime($data["tanggalTransaksi"])) ?></td></tr>
        <tr><td style="padding:6px 12px 6px 0;color:var(--text-muted);">Karyawan</td><td><?= htmlspecialchars($data["namaKaryawan"] ?? $data["idKaryawan"]) ?></td></tr>
        <tr><td style="padding:6px 12px 6px 0;color:var(--text-muted);">Pelanggan</td><td><?= htmlspecialchars($data["namaPelanggan"] ?? $data["idPelanggan"]) ?></td></tr>
        <tr><td style="padding:6px 12px 6px 0;color:var(--text-muted);">Alamat</td><td><?= htmlspecialchars($data["alamatPelanggan"] ?? "-") ?></td></tr>
        <tr><td style="padding:6px 12px 6px 0;color:var(--text-muted);">Metode</td><td><?= htmlspecialchars($data["metodePembayaran"] ?? "-") ?></td></tr>
    </table>

    <h4 style="margin-bottom:12px;">Barang</h4>
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="border-bottom:2px solid var(--border-color);">
                <th style="text-align:left;padding:8px 4px;">Produk</th>
                <th style="text-align:center;padding:8px 4px;">Qty</th>
                <th style="text-align:right;padding:8px 4px;">Harga</th>
                <th style="text-align:right;padding:8px 4px;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $subtotal = (int) $data["jumlahProduk"] * (float) $data["hargaProduk"]; ?>
            <tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:10px 4px;"><?= htmlspecialchars($data["namaProduk"] ?? "-") ?></td>
                <td style="text-align:center;padding:10px 4px;"><?= (int) $data["jumlahProduk"] ?></td>
                <td style="text-align:right;padding:10px 4px;">Rp <?= number_format($data["hargaProduk"] ?? 0, 0, ",", ".") ?></td>
                <td style="text-align:right;padding:10px 4px;">Rp <?= number_format($subtotal, 0, ",", ".") ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;padding:12px 4px;font-weight:700;">Total</td>
                <td style="text-align:right;padding:12px 4px;font-weight:700;">Rp <?= number_format($data["totalPembayaran"] ?? 0, 0, ",", ".") ?></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top:24px;">
        <?php if (!$modal): ?><a href="transaksi.php" class="btn btn-warning"><i class="fa-solid fa-arrow-left"></i> Kembali</a><?php endif; ?>
        <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Cetak</button>
    </div>
</div>
<?php if (!$modal) require_once "../layouts/footer.php"; ?>
