<?php
// Gunakan $conn dari dashboard.php
$error = '';
$edit_id = $_GET['edit_id'] ?? 0;

// ====== Proses Simpan Tambah ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $kode = $_POST['kode_pelanggan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $insert = mysqli_query($conn, "
        INSERT INTO pelanggan (kode_pelanggan, nama, alamat, no_hp, email)
        VALUES ('$kode', '$nama', '$alamat', '$no_hp', '$email')
    ");

    if (!$insert) $error = "Gagal tambah: " . mysqli_error($conn);
    else header("Location: dashboard.php?page=listcustomers");
}

// ====== Proses Simpan Edit ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id_pelanggan'];
    $kode = $_POST['kode_pelanggan'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $update = mysqli_query($conn, "
        UPDATE pelanggan SET
        kode_pelanggan='$kode',
        nama='$nama',
        alamat='$alamat',
        no_hp='$no_hp',
        email='$email'
        WHERE id_pelanggan='$id'
    ");

    if (!$update) $error = "Gagal update: " . mysqli_error($conn);
    else header("Location: dashboard.php?page=listcustomers");
}

// ====== Proses Hapus ======
if (isset($_GET['hapus_id'])) {
    $hapus_id = $_GET['hapus_id'];
    $del = mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$hapus_id'");
    if (!$del) die("Gagal hapus: " . mysqli_error($conn));
    header("Location: dashboard.php?page=listcustomers");
}

// Ambil semua data pelanggan
$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan ASC");
if (!$data) die("Query gagal: " . mysqli_error($conn));

// Ambil data edit jika ada
$edit_row = null;
if ($edit_id) {
    $res = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$edit_id'");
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
.form-edit, .form-add { margin-bottom:20px; padding:15px; border:1px solid #ddd; border-radius:6px; }
.form-edit input, .form-add input { padding:8px; width:100%; margin-bottom:10px; border-radius:4px; border:1px solid #ccc; }
.form-edit button, .form-add button { padding:10px 15px; border:none; border-radius:4px; background:#2980b9; color:white; cursor:pointer; }
</style>

<div class="card">
    <div class="card-header">
        <h3>List Pelanggan</h3>
        <a href="#" onclick="document.getElementById('addForm').style.display='block'" class="btn btn-tambah">+ Tambah Customer</a>
    </div>

    <!-- FORM TAMBAH INLINE -->
    <div class="form-add" id="addForm" style="display:none;">
        <h4>Tambah Customer</h4>
        <form method="post">
            Kode Pelanggan: <input type="text" name="kode_pelanggan" required>
            Nama: <input type="text" name="nama" required>
            Alamat: <input type="text" name="alamat" required>
            No HP: <input type="text" name="no_hp" required>
            Email: <input type="email" name="email" required>
            <button type="submit" name="add">Simpan</button>
            <a href="#" onclick="document.getElementById('addForm').style.display='none'" style="margin-left:10px;">Batal</a>
        </form>
    </div>

    <!-- FORM EDIT INLINE -->
    <?php if ($edit_row): ?>
    <div class="form-edit">
        <h4>Edit Customer: <?= htmlspecialchars($edit_row['nama']) ?></h4>
        <form method="post">
            <input type="hidden" name="id_pelanggan" value="<?= $edit_row['id_pelanggan'] ?>">
            Kode Pelanggan: <input type="text" name="kode_pelanggan" value="<?= htmlspecialchars($edit_row['kode_pelanggan']) ?>" required>
            Nama: <input type="text" name="nama" value="<?= htmlspecialchars($edit_row['nama']) ?>" required>
            Alamat: <input type="text" name="alamat" value="<?= htmlspecialchars($edit_row['alamat']) ?>" required>
            No HP: <input type="text" name="no_hp" value="<?= htmlspecialchars($edit_row['no_hp']) ?>" required>
            Email: <input type="email" name="email" value="<?= htmlspecialchars($edit_row['email']) ?>" required>
            <button type="submit" name="update">Simpan</button>
            <a href="dashboard.php?page=listcustomers" style="margin-left:10px;">Batal</a>
        </form>
    </div>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table>
        <tr>
            <th>No</th>
            <th>Kode Pelanggan</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['kode_pelanggan']) ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
                <a href="dashboard.php?page=listcustomers&edit_id=<?= $row['id_pelanggan'] ?>" class="btn btn-edit">Edit</a>
                <a href="dashboard.php?page=listcustomers&hapus_id=<?= $row['id_pelanggan'] ?>" class="btn btn-hapus" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
