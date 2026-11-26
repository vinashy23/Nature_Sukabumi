<?php
session_start();
include 'koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'user'; // Pendaftar baru otomatis menjadi user biasa

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan, silakan pilih yang lain.";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')");
        if ($insert) {
            $success = "Registrasi berhasil! Silakan <a href='login.php'>Login sekarang</a>.";
        } else {
            $error = "Terjadi kesalahan saat mendaftar.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Nature of Sukabumi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Daftar Akun Baru</h2>
            <p class="subtitle">Bergabung dan jelajahi destinasi wisata alam terbaik di Sukabumi.</p>

            <?php if ($error): ?><div class="alert alert-error"><?= $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= $success; ?></div><?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Contoh: Vina Sri Haryuni">
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Buat username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Buat password">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Daftar Sekarang</button>
            </form>

            <p style="text-align: center; margin-top: 18px; font-size: 0.85rem;">
                Sudah punya akun? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>