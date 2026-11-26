<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// kosongkan seluruh variabel session
$_SESSION = [];
session_unset();

// hapus cookie session dari browser pengguna
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// hancurkan sesi di server
session_destroy();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

header("Location: login.php");
exit();
?>