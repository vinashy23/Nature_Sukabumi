<?php
include 'auth_check.php';
include 'koneksi.php';
include 'lang.php';

$allowed_categories = ['Healing & Alam', 'Curug', 'Pantai'];
$kategori = (isset($_GET['kategori']) && in_array($_GET['kategori'], $allowed_categories)) ? $_GET['kategori'] : '';
$search   = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

$sql = "SELECT * FROM destinasi WHERE kategori != 'Cafe & Kuliner'";
if ($kategori != '') {
    $kategori_safe = mysqli_real_escape_string($conn, $kategori);
    $sql .= " AND kategori = '$kategori_safe'";
}
if ($search != '') {
    $sql .= " AND (nama_tempat LIKE '%$search%' OR alamat LIKE '%$search%' OR deskripsi LIKE '%$search%')";
}
$sql .= " ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="<?= $current_lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nature of Sukabumi</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            max-width: 100%;
            padding: 0 5%;
        }
        .hero {
            background: linear-gradient(rgba(53, 94, 59, 0.88), rgba(53, 94, 59, 0.88)), url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1350&q=80') center/cover;
            color: var(--white);
            text-align: center;
            padding: 60px 20px;
            border-radius: 0 0 24px 24px;
        }
        .hero h1 { font-size: 2rem; margin-bottom: 10px; }
        .hero p { max-width: 650px; margin: 0 auto 25px; font-size: 0.95rem; opacity: 0.9; }
        .search-box {
            display: flex;
            max-width: 550px;
            margin: 0 auto;
            background: var(--white);
            padding: 6px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .search-box input {
            flex: 1;
            border: none;
            padding: 10px 15px;
            font-size: 0.9rem;
            outline: none;
        }
        .filter-bar {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }
        .filter-btn {
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            background: var(--white);
            color: var(--primary);
            border: 1px solid var(--primary);
            transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .filter-btn.active, .filter-btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(53, 94, 59, 0.2);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .card {
            background: var(--white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 26px rgba(53, 94, 59, 0.14);
        }
        .card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background-color: #ddd;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .card:hover img {
            transform: scale(1.07);
        }
        .card-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .badge-cat {
            display: inline-block;
            background: var(--accent);
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 6px;
            margin-bottom: 8px;
            width: fit-content;
        }
        .card-title { font-size: 1.1rem; color: var(--primary); margin-bottom: 6px; }
        .card-addr { font-size: 0.82rem; color: var(--text-muted); margin-bottom: 15px; flex: 1; }
        .lang-switch a {
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .lang-active { background: var(--accent); color: var(--text-dark) !important; }
        footer {
            text-align: center;
            padding: 25px;
            margin-top: 50px;
            background: var(--primary);
            color: var(--white);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="logo">Nature of Sukabumi</a>
        <div class="nav-links">
            <div class="lang-switch">
                <a href="?lang=id<?= $kategori ? '&kategori='.urlencode($kategori) : ''; ?>" class="<?= $current_lang == 'id' ? 'lang-active' : ''; ?>">ID</a>
                <a href="?lang=en<?= $kategori ? '&kategori='.urlencode($kategori) : ''; ?>" class="<?= $current_lang == 'en' ? 'lang-active' : ''; ?>">EN</a>
            </div>
            <a href="index.php"><?= $t['nav_home']; ?></a>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="btn btn-accent btn-sm"><?= $t['nav_admin']; ?></a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-danger btn-sm" onclick="return confirm('<?= $t['confirm_logout']; ?>')"><?= $t['nav_logout']; ?></a>
        </div>
    </nav>

    <header class="hero">
        <h1 class="animate-fade-up"><?= $t['hero_title']; ?></h1>
        <p class="animate-fade-up delay-1"><?= $t['hero_sub']; ?></p>
        <form method="GET" class="search-box animate-fade-up delay-2">
            <?php if ($kategori): ?><input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori); ?>"><?php endif; ?>
            <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" placeholder="<?= $t['search_placeholder']; ?>">
            <button type="submit" class="btn btn-primary"><?= $t['search_btn']; ?></button>
        </form>
    </header>

    <div class="container">
        <div class="filter-bar animate-fade-up delay-2">
            <a href="index.php" class="filter-btn <?= $kategori == '' ? 'active' : ''; ?>"><?= $t['cat_all']; ?></a>
            <a href="?kategori=Healing %26 Alam" class="filter-btn <?= $kategori == 'Healing & Alam' ? 'active' : ''; ?>"><?= $t['cat_healing']; ?></a>
            <a href="?kategori=Curug" class="filter-btn <?= $kategori == 'Curug' ? 'active' : ''; ?>"><?= $t['cat_curug']; ?></a>
            <a href="?kategori=Pantai" class="filter-btn <?= $kategori == 'Pantai' ? 'active' : ''; ?>"><?= $t['cat_pantai']; ?></a>
        </div>

        <div class="grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card reveal">
                        <img src="uploads/<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_tempat']); ?>">
                        <div class="card-body">
                            <span class="badge-cat"><?= htmlspecialchars($row['kategori']); ?></span>
                            <h3 class="card-title"><?= htmlspecialchars($row['nama_tempat']); ?></h3>
                            <p class="card-addr">📍 <?= htmlspecialchars($row['alamat']); ?></p>
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-primary" style="text-align: center;"><?= $t['btn_detail']; ?></a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 40px 0;">
                    <?= $t['no_data']; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p><?= $t['footer_text']; ?></p>
    </footer>

    <script>

        document.addEventListener("DOMContentLoaded", function () {
            const reveals = document.querySelectorAll(".reveal");
            const observer = new IntersectionObserver((entries, obs) => {
                let batchIndex = 0;
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = Math.min(batchIndex * 70, 280);
                        setTimeout(() => {
                            entry.target.classList.add("active");
                        }, delay);
                        batchIndex++;
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });

            reveals.forEach((el) => observer.observe(el));
        });
    </script>

    <?php script_anti_back(); ?>
</body>
</html>