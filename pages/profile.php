<?php
session_start();
include 'koneksi.php'; // koneksi database

// ====== Cek login ======
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

// Ambil data user
$result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($result);

$error = '';
$success = '';

// ====== Proses update profile ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($password != '') {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET nama_lengkap='$nama_lengkap', email='$email', password='$password_hash' WHERE username='$username'";
    } else {
        $update_query = "UPDATE users SET nama_lengkap='$nama_lengkap', email='$email' WHERE username='$username'";
    }

    if (mysqli_query($conn, $update_query)) {
        $success = "Profile berhasil diperbarui!";
        // Refresh data user
        $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        $user = mysqli_fetch_assoc($result);
    } else {
        $error = "Gagal update profile: " . mysqli_error($conn);
    }
}

// ====== Proses logout ======
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<style>
.profile-card { max-width: 400px; margin:20px auto; padding:20px; background:white; border-radius:6px; box-shadow:0 2px 5px rgba(0,0,0,0.1); font-size:14px; }
.profile-card h3 { text-align:center; margin-bottom:20px; }
.profile-card label { font-weight:bold; display:block; margin-top:10px; }
.profile-card input { width:100%; padding:8px; margin-top:5px; border-radius:4px; border:1px solid #ccc; }
.profile-card button { padding:10px 15px; border:none; border-radius:4px; background:#2980b9; color:white; cursor:pointer; margin-top:15px; }
.profile-card .btn-logout { background:#c0392b; display:inline-block; text-decoration:none; padding:8px 12px; margin-top:10px; }
.message { padding:10px; margin-bottom:15px; border-radius:4px; font-size:13px; }
.success { background:#2ecc71; color:white; }
.error { background:#e74c3c; color:white; }
</style>

<div class="profile-card">
    <h3>My Profile</h3>

    <?php if($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Username:</label>
        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>

        <label>Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Password (biarkan kosong jika tidak ingin ganti):</label>
        <input type="password" name="password" placeholder="Isi jika ingin ganti password">

        <button type="submit" name="update_profile">Update Profile</button>
    </form>

    <a href="dashboard.php?page=profile&logout=1" class="btn-logout">Logout</a>
</div>
