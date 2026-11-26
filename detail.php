<?php
include 'auth_check.php';
include 'koneksi.php';
include 'lang.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM destinasi WHERE id = $id");

if (mysqli_num_rows($query) === 0) {
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="<?= $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['nama_tempat']); ?> - Nature of Sukabumi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-box {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            margin-top: 20px;
        }
        .detail-img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            object-position: center 70%;
            transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .detail-box:hover .detail-img {
            transform: scale(1.02);
        }
        .detail-content { padding: 30px; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            background: var(--bg);
            padding: 18px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .map-container iframe {
            width: 100%;
            height: 300px;
            border: 0;
            border-radius: 12px;
            margin-top: 10px;
        }
        .lang-switch a { padding: 3px 8px; border-radius: 5px; font-size: 0.8rem; font-weight: 600; }
        .lang-active { background: var(--accent); color: var(--text-dark) !important; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">Nature of Sukabumi</a>
        <div class="nav-links">
            <div class="lang-switch">
                <a href="?id=<?= $id; ?>&lang=id" class="<?= $current_lang == 'id' ? 'lang-active' : ''; ?>">ID</a>
                <a href="?id=<?= $id; ?>&lang=en" class="<?= $current_lang == 'en' ? 'lang-active' : ''; ?>">EN</a>
            </div>
            <a href="index.php"><?= $t['nav_home']; ?></a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="btn btn-accent btn-sm"><?= $t['nav_admin']; ?></a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('<?= $t['confirm_logout']; ?>')"><?= $t['nav_logout']; ?></a>
        </div>
    </nav>

    <div class="container">
        <a href="index.php" class="btn btn-primary btn-sm animate-fade-up"><?= $t['back_home']; ?></a>

        <div class="detail-box animate-fade-up delay-1">
            <img src="uploads/<?= htmlspecialchars($data['gambar']); ?>" alt="<?= htmlspecialchars($data['nama_tempat']); ?>" class="detail-img">
            
            <div class="detail-content">
                <span style="background: var(--accent); padding: 4px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">
                    <?= htmlspecialchars($data['kategori']); ?>
                </span>
                <h1 style="color: var(--primary); margin: 10px 0 5px;"><?= htmlspecialchars($data['nama_tempat']); ?></h1>
                <p style="color: var(--text-muted); font-size: 0.9rem;">📍 <?= htmlspecialchars($data['alamat']); ?></p>

                <div class="info-grid">
                    <div>
                        <small style="color: var(--text-muted);"><?= $t['op_hours']; ?></small>
                        <p style="font-weight: 600;">🕒 <?= htmlspecialchars($data['jam_operasional']); ?></p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <a href="<?= htmlspecialchars($data['link_gmaps']); ?>" target="_blank" class="btn btn-primary">
                            🗺️ <?= $t['open_gmaps']; ?>
                        </a>
                        <?php if (!empty($data['link_video'])): ?>
                            <a href="<?= htmlspecialchars($data['link_video']); ?>" target="_blank" class="btn btn-accent">
                                ▶️ <?= $t['watch_review']; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($data['credit_video'])): ?>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">
                        🎬 <?= $t['video_credit']; ?> <strong><?= htmlspecialchars($data['credit_video']); ?></strong>
                    </p>
                <?php endif; ?>

                <p style="margin-bottom: 25px; white-space: pre-line;"><?= htmlspecialchars($data['deskripsi']); ?></p>

                <?php if (!empty($data['embed_gmaps'])): ?>
                    <h3 style="color: var(--primary);"><?= $t['map_location']; ?></h3>
                    <div class="map-container">
                        <?= $data['embed_gmaps']; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php script_anti_back(); ?>
</body>
</html>