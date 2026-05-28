<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

// Sayılar
$kitapSay = $baglan->prepare("SELECT COUNT(*) FROM kitaplar");
$kitapSay->execute();
$kitapSayisi = $kitapSay->fetchColumn();

$kullaniciSay = $baglan->prepare("SELECT COUNT(*) FROM kullanicilar");
$kullaniciSay->execute();
$kullaniciSayisi = $kullaniciSay->fetchColumn();

$yorumSay = $baglan->prepare("SELECT COUNT(*) FROM yorumlar");
$yorumSay->execute();
$yorumSayisi = $yorumSay->fetchColumn();

$bekleyenYorum = $baglan->prepare("SELECT COUNT(*) FROM yorumlar WHERE durum = 0");
$bekleyenYorum->execute();
$bekleyenYorumSayisi = $bekleyenYorum->fetchColumn();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Kitap Atlası</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f6f9;
}

.sidebar {
    min-height: 100vh;
    background: #111;
    color: white;
    padding: 20px;
}

.sidebar a {
    display: block;
    color: #ccc;
    padding: 12px;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 6px;
}

.sidebar a:hover {
    background: #333;
    color: white;
}

.topbar {
    background: white;
    padding: 15px 20px;
    box-shadow: 0 5px 10px rgba(0,0,0,0.05);
    margin-bottom: 25px;
}

.card-link {
    text-decoration: none;
    color: inherit;
}

.card-box {
    border-radius: 20px;
    padding: 30px 20px;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    text-align: center;
    transition: 0.3s;
    height: 100%;
}

.card-box:hover {
    transform: translateY(-5px);
}

.sayi {
    font-size: 28px;
    font-weight: bold;
    margin-top: 8px;
}

.alt-metin {
    color: #666;
}

.bildirim-kutu {
    background: #fff3cd;
    border: 1px solid #ffe69c;
    color: #856404;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
}
</style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SOL MENÜ -->
        <div class="col-md-2 sidebar">
            <h3>📚 Admin</h3>
            <hr>

            <a href="index.php">Dashboard</a>
            <a href="kitap_ekle.php">Kitap Ekle</a>
            <a href="kitap_listele.php">Kitap Listele</a>
            <a href="kullanici_listele.php">Kullanıcılar</a>
            <a href="yorum_listele.php">Yorumlar</a>
            <a href="../cikis.php">Çıkış Yap</a>
        </div>

        <!-- ANA ALAN -->
        <div class="col-md-10">
            <div class="topbar d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Admin Panel</h4>
                <span>Hoşgeldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="bildirim-kutu">
                🔔 <?php echo $bekleyenYorumSayisi; ?> yorum onay bekliyor.
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <a href="kitap_listele.php" class="card-link">
                        <div class="card-box">
                            <h2>📚</h2>
                            <h3>Kitaplar</h3>
                            <div class="sayi"><?php echo $kitapSayisi; ?></div>
                            <p class="alt-metin mb-0">Sistemdeki kitapları yönet</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="kullanici_listele.php" class="card-link">
                        <div class="card-box">
                            <h2>👤</h2>
                            <h3>Kullanıcılar</h3>
                            <div class="sayi"><?php echo $kullaniciSayisi; ?></div>
                            <p class="alt-metin mb-0">Kullanıcıları kontrol et</p>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="yorum_listele.php" class="card-link">
                        <div class="card-box">
                            <h2>💬</h2>
                            <h3>Yorumlar</h3>
                            <div class="sayi"><?php echo $yorumSayisi; ?></div>
                            <p class="alt-metin mb-0">Yorumları yönet</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>