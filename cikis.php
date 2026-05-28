<?php
session_start();

// Tüm session verilerini temizliyoruz
$_SESSION = array();

// Session cookie varsa siliyoruz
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

// Session'ı tamamen yok ediyoruz
session_destroy();

// Giriş sayfasına yönlendiriyoruz
header("Location: giris.php");
exit();
?>