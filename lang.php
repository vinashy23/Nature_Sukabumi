<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$current_lang = $_SESSION['lang'] ?? 'id';

$texts = [
    'id' => [
        'nav_home'           => 'Beranda',
        'nav_admin'          => 'Kelola Data (Admin)',
        'nav_logout'         => 'Keluar',
        'hero_title'         => 'Jelajahi Keindahan Destinasi Wisata Alam Sukabumi',
        'hero_sub'           => 'Temukan berbagai destinasi curug, pantai eksotis, dan tempat healing alam terbaik di Sukabumi.',
        'search_placeholder' => 'Cari nama curug, pantai, tempat healing, atau lokasi...',
        'search_btn'         => 'Cari',
        'cat_all'            => 'Semua',
        'cat_healing'        => 'Healing & Alam',
        'cat_curug'          => 'Curug',
        'cat_pantai'         => 'Pantai',
        'btn_detail'         => 'Lihat Detail',
        'no_data'            => 'Belum ada destinasi yang sesuai dengan pencarian.',
        'back_home'          => '← Kembali ke Beranda',
        'op_hours'           => 'Jam Operasional',
        'open_gmaps'         => 'Buka di Google Maps',
        'watch_review'       => 'Tonton Video Review',
        'video_credit'       => 'Sumber Video Review oleh:',
        'map_location'       => 'Peta Lokasi',
        'footer_text'        => 'Portal Informasi Destinasi Wisata Alam Sukabumi. Data lokasi & jam operasional mengacu pada Google Maps.',
        'confirm_logout'     => 'Apakah Anda yakin ingin keluar dari akun ini?'
    ],
    'en' => [
        'nav_home'           => 'Home',
        'nav_admin'          => 'Manage Data (Admin)',
        'nav_logout'         => 'Logout',
        'hero_title'         => 'Explore the Natural Beauty of Sukabumi Destinations',
        'hero_sub'           => 'Discover breathtaking waterfalls, exotic beaches, and the best nature healing spots in Sukabumi.',
        'search_placeholder' => 'Search waterfall, beach, healing spot, or location...',
        'search_btn'         => 'Search',
        'cat_all'            => 'All',
        'cat_healing'        => 'Healing & Nature',
        'cat_curug'          => 'Waterfalls',
        'cat_pantai'         => 'Beaches',
        'btn_detail'         => 'View Details',
        'no_data'            => 'No destinations found matching your search.',
        'back_home'          => '← Back to Home',
        'op_hours'           => 'Operating Hours',
        'open_gmaps'         => 'Open in Google Maps',
        'watch_review'       => 'Watch Video Review',
        'video_credit'       => 'Video Review Credit:',
        'map_location'       => 'Location Map',
        'footer_text'        => 'Sukabumi Natural Tourism Destination Information Portal. Locations and operating hours are based on Google Maps.',
        'confirm_logout'     => 'Are you sure you want to logout?'
    ]
];

$t = $texts[$current_lang];
?>