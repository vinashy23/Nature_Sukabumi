<?php
include 'auth_check.php';
include 'koneksi.php';
include 'lang.php';

wajib_admin();

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$q  = mysqli_query($conn, "SELECT * FROM destinasi WHERE id = $id");
if (mysqli_num_rows($q) === 0) {
    header("Location: admin_dashboard.php");
    exit();
}
$data = mysqli_fetch_assoc($q);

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
        $kategori  = mysqli_real_escape_string($conn, $kategori_input);
        $foto_nama = $data['gambar'];

        if (!empty($_FILES['gambar']['name'])) {
            $ext_valid = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $ext_valid)) {
                $error = "Format gambar harus JPG, JPEG, PNG, atau WEBP!";
            } else {
                $foto_baru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['gambar']['name']));
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $foto_baru)) {
                    // Hapus foto lama jika bukan default.jpg
                    if (!empty($data['gambar']) && $data['gambar'] !== 'default.jpg' && file_exists("uploads/" . $data['gambar'])) {
                        unlink("uploads/" . $data['gambar']);
                    }
                    $foto_nama = $foto_baru;
                } else {
                    $error = "Gagal mengunggah file gambar baru.";
                }
            }
        }

        if ($error === "") {
            $sql = "UPDATE destinasi SET 
                    nama_tempat='$nama_tempat', kategori='$kategori', alamat='$alamat', 
                    jam_operasional='$jam_operasional', deskripsi='$deskripsi', gambar='$foto_nama',
                    link_gmaps='$link_gmaps', embed_gmaps='$embed_gmaps', link_video='$link_video', credit_video='$credit_video'
                    WHERE id=$id";

            if (mysqli_query($conn, $sql)) {
                header("Location: admin_dashboard.php?msg=updated");
                exit();
            } else {
                $error = "Gagal memperbarui data: " . mysqli_error($conn);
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
    <title>Edit Destinasi - Nature of Sukabumi</title>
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
            <h2 style="color: var(--primary); margin-bottom: 20px;">Edit Destinasi Wisata</h2>

            <?php if ($error): ?><div class="alert alert-error"><?= $error; ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Tempat Wisata</label>
                    <input type="text" name="nama_tempat" value="<?= htmlspecialchars($data['nama_tempat']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <?php
                        foreach ($allowed_categories as $c) {
                            $sel = ($data['kategori'] == $c) ? 'selected' : '';
                            echo "<option value='$c' $sel>$c</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <input type="text" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Operasional</label>
                    <input type="text" name="jam_operasional" value="<?= htmlspecialchars($data['jam_operasional']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    <div style="margin-bottom: 10px;">
                        <img src="uploads/<?= htmlspecialchars($data['gambar']); ?>" alt="Foto saat ini" style="max-height: 140px; border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                    <label>Ganti Foto (Biarkan kosong jika tidak ingin mengganti)</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Link Google Maps</label>
                    <input type="url" name="link_gmaps" value="<?= htmlspecialchars($data['link_gmaps']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kode Embed Google Maps</label>
                    <textarea name="embed_gmaps" rows="3"><?= htmlspecialchars($data['embed_gmaps']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Link Postingan Video Review</label>
                    <input type="url" name="link_video" value="<?= htmlspecialchars($data['link_video']); ?>">
                </div>
                <div class="form-group">
                    <label>Credit Akun Pembuat Video</label>
                    <input type="text" name="credit_video" value="<?= htmlspecialchars($data['credit_video']); ?>">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Destinasi</button>
            </form>
        </div>
    </div>

    <?php script_anti_back(); ?>
</body>
</html>