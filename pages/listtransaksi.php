<?php
// Gunakan $conn dari dashboard.php
$error = '';
$add_transaksi = $_GET['add'] ?? 0;

// Ambil semua transaksi
$transaksi = mysqli_query($conn, "
    SELECT t.id_transaksi, t.tanggal, t.total_bayar, t.diskon, t.total_setelah_diskon, p.nama
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    ORDER BY t.tanggal DESC
");
if (!$transaksi) die("Query gagal: " . mysqli_error($conn));

// Ambil semua pelanggan
$pelanggan_list = mysqli_query($conn, "SELECT * FROM pelanggan");
if (!$pelanggan_list) die("Query gagal: " . mysqli_error($conn));

// Ambil semua barang
$barang_list = mysqli_query($conn, "SELECT * FROM barang");
if (!$barang_list) die("Query gagal: " . mysqli_error($conn));

// ====== Proses Tambah Transaksi ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_transaksi'])) {
    $id_pelanggan = $_POST['id_pelanggan'] ?? '';
    $nama_baru = trim($_POST['nama_pelanggan_baru'] ?? '');

    if ($id_pelanggan == '' && $nama_baru != '') {
        mysqli_query($conn, "INSERT INTO pelanggan (nama) VALUES ('$nama_baru')");
        $id_pelanggan = mysqli_insert_id($conn);
    }

    $barang_ids = $_POST['id_barang'];
    $jumlahs = $_POST['jumlah'];

    $total_bayar = 0;
    $items = [];

    foreach ($barang_ids as $i => $id_barang) {
        $jumlah = (int)$jumlahs[$i];
        $b = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM barang WHERE id_barang='$id_barang'"));
        $harga_satuan = $b['harga'];
        $subtotal = $harga_satuan * $jumlah;
        $total_bayar += $subtotal;

        $items[] = [
            'id_barang' => $id_barang,
            'jumlah' => $jumlah,
            'harga_satuan' => $harga_satuan,
            'subtotal' => $subtotal
        ];
    }

    $diskon = ($total_bayar >= 50000) ? $total_bayar * 0.05 : 0;
    $total_setelah_diskon = $total_bayar - $diskon;

    mysqli_query($conn, "
        INSERT INTO transaksi (id_pelanggan, tanggal, total_bayar, diskon, total_setelah_diskon)
        VALUES ('$id_pelanggan', NOW(), '$total_bayar', '$diskon', '$total_setelah_diskon')
    ");
    $id_transaksi = mysqli_insert_id($conn);

    foreach ($items as $item) {
        mysqli_query($conn, "
            INSERT INTO transaksi_detail (id_transaksi, id_barang, jumlah, harga_satuan, subtotal)
            VALUES ('{$id_transaksi}','{$item['id_barang']}','{$item['jumlah']}','{$item['harga_satuan']}','{$item['subtotal']}')
        ");
    }

    header("Location: dashboard.php?page=listtransaksi");
}

// ====== Proses Hapus Transaksi ======
if (isset($_GET['hapus_id'])) {
    $hapus_id = $_GET['hapus_id'];
    mysqli_query($conn, "DELETE FROM transaksi_detail WHERE id_transaksi='$hapus_id'");
    mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi='$hapus_id'");
    header("Location: dashboard.php?page=listtransaksi");
}
?>

<style>
.card { background:white; padding:12px; border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.1); font-size:13px; }
.card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
.btn { padding:5px 10px; text-decoration:none; border-radius:4px; color:white; font-size:12px; }
.btn-tambah { background:#27ae60; }
.btn-hapus { background:#c0392b; }
table { width:100%; border-collapse:collapse; font-size:12px; }
th, td { padding:5px; border-bottom:1px solid #ddd; text-align:center; }
th { background:#f8f8f8; }
.form-add { margin-bottom:15px; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:12px; max-height:250px; overflow:auto; }
.form-add input, .form-add select { padding:5px; width:100%; margin-bottom:6px; border-radius:4px; border:1px solid #ccc; font-size:12px; }
.form-add button { padding:6px 10px; border:none; border-radius:4px; background:#2980b9; color:white; cursor:pointer; font-size:12px; }
#barangContainer div { margin-bottom:5px; display:flex; gap:4px; align-items:center; }
#barangContainer select, #barangContainer input { flex:1; }
</style>

<div class="card">
    <div class="card-header">
        <h3 style="font-size:14px;">List Transaksi</h3>
        <a href="dashboard.php?page=listtransaksi&add=1" class="btn btn-tambah">+ Tambah Transaksi</a>
    </div>

    <?php if ($add_transaksi): ?>
    <div class="form-add">
        <h4 style="font-size:13px;">Tambah Transaksi Baru</h4>
        <form method="post">
            <label>Pelanggan (Pilih atau ketik baru)</label>
            <select name="id_pelanggan">
                <option value="">-- Pilih Pelanggan --</option>
                <?php mysqli_data_seek($pelanggan_list,0); while($p = mysqli_fetch_assoc($pelanggan_list)): ?>
                    <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                <?php endwhile; ?>
            </select>
            Atau nama baru: <input type="text" name="nama_pelanggan_baru" placeholder="Nama Pelanggan Baru">

            <label>Barang</label>
            <div id="barangContainer">
                <div>
                    <select name="id_barang[]" required>
                        <option value="">--Pilih Barang--</option>
                        <?php mysqli_data_seek($barang_list,0); while($b = mysqli_fetch_assoc($barang_list)): ?>
                            <option value="<?= $b['id_barang'] ?>"><?= htmlspecialchars($b['nama_barang']) ?> (Rp <?= number_format($b['harga'],0,',','.') ?>)</option>
                        <?php endwhile; ?>
                    </select>
                    Jumlah: <input type="number" name="jumlah[]" value="1" min="1" required>
                </div>
            </div>
            <button type="button" onclick="tambahBarang()">Tambah Barang</button>
            <br><br>
            <button type="submit" name="save_transaksi">Simpan Transaksi</button>
            <a href="dashboard.php?page=listtransaksi" style="margin-left:10px;">Batal</a>
        </form>
    </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>No</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Diskon</th>
            <th>Total Setelah Diskon</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; mysqli_data_seek($transaksi,0); while($t = mysqli_fetch_assoc($transaksi)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($t['nama']) ?></td>
            <td><?= date("d-m-Y H:i", strtotime($t['tanggal'])) ?></td>
            <td>Rp <?= number_format($t['total_bayar'],0,',','.') ?></td>
            <td>Rp <?= number_format($t['diskon'],0,',','.') ?></td>
            <td>Rp <?= number_format($t['total_setelah_diskon'],0,',','.') ?></td>
            <td>
                <a href="dashboard.php?page=listtransaksi&hapus_id=<?= $t['id_transaksi'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus transaksi?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
function tambahBarang(){
    var container = document.getElementById("barangContainer");
    var div = document.createElement("div");
    div.innerHTML = container.children[0].innerHTML;
    container.appendChild(div);
}
</script>
