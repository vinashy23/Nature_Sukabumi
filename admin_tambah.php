<?php
include 'auth_check.php';
include 'koneksi.php';
include 'lang.php';

wajib_admin();

$error = "";
$allowed_categories = ['Healing & Alam', 'Curug', 'Pantai'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_tempat     = mysqli_real_escape_string($conn, trim($_POST['nama_tempat']));
    $kategori_input  = $_POST['kategori'] ?? '';
    $alamat          = mysqli_real_escape_string($conn, trim($_POST['alamat']));
    $jam_operasional = mysqli_real_escape_string($conn, trim($_POST['jam_operasional']));
    $deskripsi       = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $link_gmaps      = mysqli_real_escape_string($conn, trim($_POST['link_gmaps']));
    $embed_gmaps     = mysqli_real_escape_string($conn, trim($_POST['embed_gmaps']));
    $link_video      = mysqli_real_escape_string($conn, trim($_POST['link_video']));
    $credit_video    = mysqli_real_escape_string($conn, trim($_POST['credit_video']));

    if (!in_array($kategori_input, $allowed_categories)) {
        $error = "Kategori wisata tidak valid!";
    } else {
        $kategori = mysqli_real_escape_string($conn, $kategori_input);

        // Proses upload gambar destinasi
        $foto_nama = "default.jpg";
        if (!empty($_FILES['gambar']['name'])) {
            $ext_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $ext_valid)) {
                $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
            } else {
                $foto_nama = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['gambar']['name']));
                $target    = "uploads/" . $foto_nama;
                if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
                    $error = "Gagal mengunggah file gambar ke folder uploads/.";
                }
            }
        }

        if ($error === "") {
            $sql = "INSERT INTO destinasi (nama_tempat, kategori, alamat, jam_operasional, deskripsi, gambar, link_gmaps, embed_gmaps, link_video, credit_video)
                    VALUES ('$nama_tempat', '$kategori', '$alamat', '$jam_operasional', '$deskripsi', '$foto_nama', '$link_gmaps', '$embed_gmaps', '$link_video', '$credit_video')";

            if (mysqli_query($conn, $sql)) {
                header("Location: admin_dashboard.php?msg=added");
                exit();
            } else {
                $error = "Gagal menyimpan ke database: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Destinasi - Nature of Sukabumi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <a href="admin_dashboard.php" class="logo">Nature of Sukabumi (Admin)</a>
        <div class="nav-links">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_dashboard.php#data-destinasi">Data Destinasi</a>
            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('<?= $t['confirm_logout']; ?>')"><?= $t['nav_logout']; ?></a>
        </div>
    </nav>

    <div class="container" style="max-width: 750px;">
        <div style="margin-bottom: 15px;">
            <a href="admin_dashboard.php" class="btn btn-primary btn-sm">← Kembali ke Dashboard</a>
        </div>

        <div style="background: var(--white); padding: 30px; border-radius: 14px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h2 style="color: var(--primary); margin-bottom: 20px;">Tambah Destinasi Wisata Baru</h2>
            
            <?php if ($error): ?><div class="alert alert-error"><?= $error; ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Tempat Wisata</label>
                    <input type="text" name="nama_tempat" required placeholder="Contoh: Situ Gunung Suspension Bridge">
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Healing & Alam">Healing & Alam</option>
                        <option value="Curug">Curug</option>
                        <option value="Pantai">Pantai</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <input type="text" name="alamat" required placeholder="Contoh: Kadudampit, Kabupaten Sukabumi">
                </div>
                <div class="form-group">
                    <label>Jam Operasional</label>
                    <input type="text" name="jam_operasional" required placeholder="Contoh: 07.00 - 17.00 WIB">
                </div>
                <div class="form-group">
                    <label>Foto Destinasi (JPG, PNG, WEBP)</label>
                    <input type="file" name="gambar" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="4" required placeholder="Jelaskan daya tarik tempat wisata ini..."></textarea>
                </div>
                <div class="form-group">
                    <label>Link Google Maps (Untuk Tombol Redirect)</label>
                    <input type="url" name="link_gmaps" required placeholder="https://maps.app.goo.gl/...">
                </div>
                <div class="form-group">
                    <label>Kode Embed Google Maps (Opsional - Paste tag &lt;iframe&gt; dari Gmaps)</label>
                    <textarea name="embed_gmaps" rows="3" placeholder='<iframe src="https://www.google.com/maps/embed?..." ...></iframe>'></textarea>
                </div>
                <div class="form-group">
                    <label>Link Postingan Video Review (Instagram / TikTok - Opsional)</label>
                    <input type="url" name="link_video" placeholder="https://www.instagram.com/reel/...">
                </div>
                <div class="form-group">
                    <label>Credit Akun Pembuat Video (Opsional)</label>
                    <input type="text" name="credit_video" placeholder="Contoh: @pesonasukabumi">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Simpan Destinasi</button>
            </form>
        </div>
    </div>

    <?php script_anti_back(); ?>
</body>
</html>