<?php
// Gunakan $conn dari dashboard.php
$error = '';

// Ambil semua transaksi
$transaksi = mysqli_query($conn, "
    SELECT t.id_transaksi, t.tanggal, t.total_bayar, t.diskon, t.total_setelah_diskon, p.nama
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    ORDER BY t.tanggal DESC
");
if (!$transaksi) die("Query gagal: " . mysqli_error($conn));

// ===== Hitung omset hari ini =====
$today = date('Y-m-d');
$omset_hari_ini_res = mysqli_query($conn, "
    SELECT SUM(total_setelah_diskon) as omset, SUM(diskon) as total_diskon, COUNT(*) as total_transaksi
    FROM transaksi
    WHERE DATE(tanggal) = '$today'
");
$omset_hari_ini = mysqli_fetch_assoc($omset_hari_ini_res);

// Ambil detail transaksi
$transaksi_detail_res = mysqli_query($conn, "
    SELECT td.id_transaksi, b.nama_barang, td.jumlah, td.harga_satuan, td.subtotal
    FROM transaksi_detail td
    JOIN barang b ON td.id_barang = b.id_barang
    ORDER BY td.id_transaksi ASC
");
$detail_per_transaksi = [];
while($d = mysqli_fetch_assoc($transaksi_detail_res)) {
    $detail_per_transaksi[$d['id_transaksi']][] = $d;
}
?>

<style>
.card { background:white; padding:20px; border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
.card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; }
table { width:100%; border-collapse:collapse; margin-bottom:20px; }
th, td { padding:8px; border-bottom:1px solid #ddd; text-align:center; font-size:14px; }
th { background:#f8f8f8; }
.summary { margin-top:10px; padding:10px; background:#f8f8f8; border-radius:4px; }
</style>

<div class="card">
    <div class="card-header">
        <h3>Laporan Transaksi</h3>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Diskon</th>
            <th>Total Setelah Diskon</th>
            <th>Detail Barang</th>
        </tr>

        <?php $no = 1; while($t = mysqli_fetch_assoc($transaksi)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $t['id_transaksi'] ?></td>
            <td><?= htmlspecialchars($t['nama']) ?></td>
            <td><?= date("d-m-Y H:i:s", strtotime($t['tanggal'])) ?></td>
            <td>Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
            <td>Rp <?= number_format($t['diskon'],0,',','.') ?></td>
            <td>Rp <?= number_format($t['total_setelah_diskon'],0,',','.') ?></td>
            <td>
                <?php if(isset($detail_per_transaksi[$t['id_transaksi']])): ?>
                    <table style="width:100%; border:1px solid #ccc; font-size:13px;">
                        <tr style="background:#eee;">
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                        <?php foreach($detail_per_transaksi[$t['id_transaksi']] as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['nama_barang']) ?></td>
                            <td><?= $d['jumlah'] ?></td>
                            <td>Rp <?= number_format($d['harga_satuan'],0,',','.') ?></td>
                            <td>Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="summary">
        <strong>Ringkasan Hari Ini (<?= date('d-m-Y') ?>):</strong><br>
        Total Transaksi: <?= $omset_hari_ini['total_transaksi'] ?? 0 ?><br>
        Total Diskon: Rp <?= number_format($omset_hari_ini['total_diskon'] ?? 0,0,',','.') ?><br>
        Omset Hari Ini: Rp <?= number_format($omset_hari_ini['omset'] ?? 0,0,',','.') ?>
    </div>
</div>
