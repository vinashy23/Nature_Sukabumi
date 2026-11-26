<?php
include 'auth_check.php';
include 'koneksi.php';
include 'lang.php';

wajib_admin();

// hapus
if (isset($_GET['hapus_destinasi'])) {
    $id_hapus = intval($_GET['hapus_destinasi']);
    $q_img = mysqli_query($conn, "SELECT gambar FROM destinasi WHERE id = $id_hapus");
    if ($r_img = mysqli_fetch_assoc($q_img)) {
        $file_path = "uploads/" . $r_img['gambar'];
        if (!empty($r_img['gambar']) && $r_img['gambar'] !== 'default.jpg' && file_exists($file_path)) {
            unlink($file_path);
        }
    }
    mysqli_query($conn, "DELETE FROM destinasi WHERE id = $id_hapus");
    header("Location: admin_dashboard.php?msg=deleted");
    exit();
}

// hitung ringkasan statistik destinasi per kategori
$stats = [
    'Healing & Alam' => 0,
    'Curug'          => 0,
    'Pantai'         => 0
];
$total_destinasi = 0;

$q_stats = mysqli_query($conn, "SELECT kategori, COUNT(*) AS jumlah FROM destinasi WHERE kategori != 'Cafe & Kuliner' GROUP BY kategori");
while ($s = mysqli_fetch_assoc($q_stats)) {
    if (isset($stats[$s['kategori']])) {
        $stats[$s['kategori']] = (int)$s['jumlah'];
        $total_destinasi += (int)$s['jumlah'];
    }
}

// filter dan pencarian
$allowed_categories = ['Healing & Alam', 'Curug', 'Pantai'];
$filter_kat = (isset($_GET['kategori']) && in_array($_GET['kategori'], $allowed_categories)) ? $_GET['kategori'] : '';
$cari       = isset($_GET['cari']) ? mysqli_real_escape_string($conn, trim($_GET['cari'])) : '';

$sql_dest = "SELECT * FROM destinasi WHERE kategori != 'Cafe & Kuliner'";
if ($filter_kat !== '') {
    $kat_safe = mysqli_real_escape_string($conn, $filter_kat);
    $sql_dest .= " AND kategori = '$kat_safe'";
}
if ($cari !== '') {
    $sql_dest .= " AND (nama_tempat LIKE '%$cari%' OR alamat LIKE '%$cari%')";
}
$sql_dest .= " ORDER BY id DESC";
$destinasi_list = mysqli_query($conn, $sql_dest);

// pesan notifikasi berdasarkan aksi CRUD
$pesan_sukses = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') {
        $pesan_sukses = "Destinasi wisata baru berhasil ditambahkan!";
    } elseif ($_GET['msg'] === 'updated') {
        $pesan_sukses = "Data destinasi wisata berhasil diperbarui!";
    } elseif ($_GET['msg'] === 'deleted') {
        $pesan_sukses = "Data destinasi wisata berhasil dihapus!";
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nature of Sukabumi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-header {
            background: var(--white);
            padding: 22px 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-left: 6px solid var(--primary);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-top: 4px solid var(--secondary);
        }
        .stat-card.highlight {
            background: var(--primary);
            color: var(--white);
            border-top-color: var(--accent);
        }
        .stat-card small {
            font-size: 0.82rem;
            opacity: 0.85;
            display: block;
            margin-bottom: 6px;
        }
        .stat-card h3 {
            font-size: 1.9rem;
            line-height: 1.2;
        }
        .panel {
            background: var(--white);
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .filter-tools {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .filter-tools input, .filter-tools select {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 0.85rem;
            background: #fafafa;
        }
        .filter-tools input {
            flex: 1;
            min-width: 220px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        th {
            background-color: var(--primary);
            color: var(--white);
        }
        tr:hover {
            background-color: #faf8f4;
        }
        .thumb {
            width: 70px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
            background-color: #eee;
        }
        .badge-cat {
            display: inline-block;
            background: var(--accent);
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="admin_dashboard.php" class="logo">Nature of Sukabumi (Admin)</a>
        <div class="nav-links">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="#data-destinasi">Data Destinasi</a>
            <a href="admin_tambah.php" class="btn btn-accent btn-sm">+ Tambah Destinasi</a>
            <a href="index.php">Lihat Website</a>
            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('<?= $t['confirm_logout']; ?>')"><?= $t['nav_logout']; ?></a>
        </div>
    </nav>

    <div class="container">
        <?php if ($pesan_sukses !== ""): ?>
            <div class="alert alert-success"><?= $pesan_sukses; ?></div>
        <?php endif; ?>

        <!-- HEADER SAMBUTAN ADMIN -->
        <div class="dashboard-header">
            <div>
                <h2 style="color: var(--primary); margin-bottom: 4px;">Dashboard Admin</h2>
                <p style="color: var(--text-muted); font-size: 0.9rem;">
                    Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?></strong>. Kelola seluruh data destinasi wisata alam Sukabumi di sini.
                </p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="admin_tambah.php" class="btn btn-primary">+ Tambah Destinasi Baru</a>
                <a href="index.php" class="btn btn-accent">Pratinjau Halaman Publik</a>
            </div>
        </div>

        <!-- RINGKASAN DATA DESTINASI -->
        <div class="stats-grid">
            <div class="stat-card highlight">
                <small>Total Destinasi Wisata</small>
                <h3><?= $total_destinasi; ?></h3>
            </div>
            <div class="stat-card">
                <small>Kategori Healing & Alam</small>
                <h3 style="color: var(--primary);"><?= $stats['Healing & Alam']; ?></h3>
            </div>
            <div class="stat-card">
                <small>Kategori Curug</small>
                <h3 style="color: var(--primary);"><?= $stats['Curug']; ?></h3>
            </div>
            <div class="stat-card">
                <small>Kategori Pantai</small>
                <h3 style="color: var(--primary);"><?= $stats['Pantai']; ?></h3>
            </div>
        </div>

        <!-- DATA DESTINASI WISATA -->
        <div class="panel" id="data-destinasi">
            <div class="panel-header">
                <h2 style="color: var(--primary);">Data Destinasi Wisata</h2>
                <span style="font-size: 0.85rem; color: var(--text-muted);">
                    Menampilkan <strong><?= mysqli_num_rows($destinasi_list); ?></strong> destinasi
                </span>
            </div>

            <!-- Form Filter & Pencarian Admin -->
            <form method="GET" class="filter-tools">
                <input type="text" name="cari" value="<?= htmlspecialchars($cari); ?>" placeholder="Cari nama tempat atau alamat...">
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <option value="Healing & Alam" <?= $filter_kat === 'Healing & Alam' ? 'selected' : ''; ?>>Healing & Alam</option>
                    <option value="Curug" <?= $filter_kat === 'Curug' ? 'selected' : ''; ?>>Curug</option>
                    <option value="Pantai" <?= $filter_kat === 'Pantai' ? 'selected' : ''; ?>>Pantai</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <?php if ($filter_kat !== '' || $cari !== ''): ?>
                    <a href="admin_dashboard.php" class="btn btn-warning btn-sm">Reset</a>
                <?php endif; ?>
            </form>

            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Tempat</th>
                            <th>Kategori</th>
                            <th>Jam Operasional</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($destinasi_list) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($destinasi_list)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><img src="uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_tempat']); ?>" class="thumb"></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_tempat']); ?></strong><br>
                                    <small style="color: var(--text-muted);"><?= htmlspecialchars($row['alamat']); ?></small>
                                </td>
                                <td><span class="badge-cat"><?= htmlspecialchars($row['kategori']); ?></span></td>
                                <td><?= htmlspecialchars($row['jam_operasional']); ?></td>
                                <td style="white-space: nowrap;">
                                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm" title="Lihat Halaman Detail">Detail</a>
                                    <a href="admin_edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="?hapus_destinasi=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus destinasi <?= htmlspecialchars(addslashes($row['nama_tempat'])); ?>?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 25px; color: var(--text-muted);">
                                    Data destinasi tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php script_anti_back(); ?>
</body>
</html>