<?php
// Gunakan $conn dari dashboard.php
$error = '';
$edit_id = $_GET['edit_id'] ?? 0;

// ====== Proses Simpan Edit ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id_barang'];
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    $update = mysqli_query($conn, "
        UPDATE barang SET
        kode_barang='$kode',
        nama_barang='$nama',
        kategori='$kategori',
        harga='$harga',
        stok='$stok',
        satuan='$satuan'
        WHERE id_barang='$id'
    ");

    if (!$update) $error = "Gagal update: " . mysqli_error($conn);
    else header("Location: dashboard.php?page=listproducts");
}

// ====== Proses Hapus ======
if (isset($_GET['hapus_id'])) {
    $hapus_id = $_GET['hapus_id'];
    $del = mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$hapus_id'");
    if (!$del) die("Gagal hapus: " . mysqli_error($conn));
    header("Location: dashboard.php?page=listproducts");
}

// ====== Proses Tambah Produk ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = $_POST['satuan'];

    $insert = mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, satuan)
                                   VALUES ('$kode','$nama','$kategori','$harga','$stok','$satuan')");

    if (!$insert) die("Gagal tambah: " . mysqli_error($conn));
    else header("Location: dashboard.php?page=listproducts");
}

// Ambil semua data barang
$data = mysqli_query($conn, "SELECT * FROM barang");
if (!$data) die("Query gagal: " . mysqli_error($conn));

// Ambil data edit jika ada
$edit_row = null;
if ($edit_id) {
    $res = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$edit_id'");
    $edit_row = mysqli_fetch_assoc($res);
}
?>

<style>
.card { background: white; padding: 20px; border-radius: 6px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.card-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;}
.btn { padding:8px 12px; text-decoration:none; border-radius:4px; color:white; font-size:14px;}
.btn-tambah { background:#27ae60; }
.btn-edit { background:#2980b9; }
.btn-hapus { background:#c0392b; }
table { width:100%; border-collapse:collapse; }
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:center; }
th { background:#f8f8f8; }
.form-inline { margin-bottom:20px; padding:15px; border:1px solid #ddd; border-radius:6px; }
.form-inline input { padding:8px; width:100%; margin-bottom:10px; border-radius:4px; border:1px solid #ccc; }
.form-inline button { padding:10px 15px; border:none; border-radius:4px; background:#2980b9; color:white; cursor:pointer; }
</style>

<div class="card">
    <div class="card-header">
        <h3>List Produk</h3>
        <a href="dashboard.php?page=listproducts&tambah_produk=1" class="btn btn-tambah">+ Tambah Produk</a>
    </div>

    <!-- FORM TAMBAH PRODUK -->
    <?php if (isset($_GET['tambah_produk'])): ?>
    <div class="form-inline">
        <h4>Tambah Produk Baru</h4>
        <form method="post">
            Kode Barang: <input type="text" name="kode_barang" required>
            Nama Barang: <input type="text" name="nama_barang" required>
            Kategori: <input type="text" name="kategori" required>
            Harga: <input type="number" name="harga" required>
            Stok: <input type="number" name="stok" required>
            Satuan: <input type="text" name="satuan" required>
            <button type="submit" name="tambah">Tambah</button>
            <a href="dashboard.php?page=listproducts" style="margin-left:10px;">Batal</a>
        </form>
    </div>
    <?php endif; ?>

    <!-- FORM EDIT INLINE -->
    <?php if ($edit_row): ?>
    <div class="form-inline">
        <h4>Edit Produk: <?= htmlspecialchars($edit_row['nama_barang']) ?></h4>
        <form method="post">
            <input type="hidden" name="id_barang" value="<?= $edit_row['id_barang'] ?>">
            Kode Barang: <input type="text" name="kode_barang" value="<?= htmlspecialchars($edit_row['kode_barang']) ?>" required>
            Nama Barang: <input type="text" name="nama_barang" value="<?= htmlspecialchars($edit_row['nama_barang']) ?>" required>
            Kategori: <input type="text" name="kategori" value="<?= htmlspecialchars($edit_row['kategori']) ?>" required>
            Harga: <input type="number" name="harga" value="<?= $edit_row['harga'] ?>" required>
            Stok: <input type="number" name="stok" value="<?= $edit_row['stok'] ?>" required>
            Satuan: <input type="text" name="satuan" value="<?= htmlspecialchars($edit_row['satuan']) ?>" required>
            <button type="submit" name="update">Simpan</button>
            <a href="dashboard.php?page=listproducts" style="margin-left:10px;">Batal</a>
        </form>
    </div>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_barang']) ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
            <td><?= $row['stok'] ?></td>
            <td><?= htmlspecialchars($row['satuan']) ?></td>
            <td>
                <a href="dashboard.php?page=listproducts&edit_id=<?= $row['id_barang'] ?>" class="btn btn-edit">Edit</a>
                <a href="dashboard.php?page=listproducts&hapus_id=<?= $row['id_barang'] ?>" class="btn btn-hapus"
                   onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
