<?php
include("baglan.php");

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { //kullanıcı formu doldurup göndermiş mi diye bakıyoruz

// kullanıcıdan gelen verileri değişkene atıyoruz ve sağında ve sonundaki boşluklatı temizliyoruz 
    $kullanici_adi = trim($_POST["kullanici_adi"]);
    $ad_soyad = trim($_POST["ad_soyad"]);
    $email = trim($_POST["email"]);
    $sifre = trim($_POST["sifre"]);

    // boş mu dolu mu kontrol ediyoru<
    if (!empty($kullanici_adi) && !empty($ad_soyad) && !empty($email) && !empty($sifre)) {

        $sifreli_hali = md5($sifre);
        // kullanıcı adı veya e posta var mı kontrol ediyoruz
        $kontrol = $baglan->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ? OR email = ?"); 
        $kontrol->execute(array($kullanici_adi, $email));

        if ($kontrol->rowCount() > 0) {
            $mesaj = "<div class='alert alert-danger'>Bu kullanıcı adı veya e-posta zaten kayıtlı.</div>";
        } else {

            $ekle = $baglan->prepare("INSERT INTO kullanicilar (kullanici_adi, sifre, email, ad_soyad, rol_id, durum) VALUES (?, ?, ?, ?, ?, ?)");
            $sonuc = $ekle->execute(array($kullanici_adi, $sifreli_hali, $email, $ad_soyad, 2, 1));

            if ($sonuc) {
                $mesaj = "
                <div class='alert alert-success'>
                    Kayıt başarılı! giriş sayfasına yönlendiriliyorsunuz...
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = 'giris.php';
                    }, 3000);
                </script>
                ";
            } else {
                $mesaj = "<div class='alert alert-danger'>Kayıt sırasında hata oluştu.</div>";
            }
        }

    } else {
        $mesaj = "<div class='alert alert-warning'>Lütfen tüm alanları doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Kitap Atlası</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #f8f9fa);
            min-height: 100vh;
        }

        .hero-alani {
            min-height: 85vh;
            display: flex;
            align-items: center;
        }

        .tanitim-kutusu h1 {
            font-size: 42px;
            font-weight: 700;
            color: #1f2937;
        }

        .tanitim-kutusu p {
            font-size: 18px;
            color: #4b5563;
            line-height: 1.7;
        }

        .form-karti {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.10);
        }

        .form-karti .card-header {
            border-radius: 18px 18px 0 0;
            background: #111;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .form-karti .card-header h3 {
            margin: 0;
            font-weight: 600;
        }

        .form-karti .card-body {
            padding: 30px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-kayit {
            background-color: #111;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .btn-kayit:hover {
            background-color: #333;
            color: #fff;
        }

        footer {
            margin-top: 0 !important;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Kitap Atlası</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAlani">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuAlani">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kitaplar.php">Kitaplar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="giris.php">Giriş Yap</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="kayit.php">Kayıt Ol</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container hero-alani">
    <div class="row align-items-center w-100">
        
        <div class="col-md-6 mb-4 mb-md-0">
            <div class="tanitim-kutusu">
                <h1>Kitap Atlası'na Katıl</h1>
                <p>
                    Kitap Atlası ile kitapları keşfedebilir, detaylarını inceleyebilir ve
                    kendi dijital kitap dünyanı oluşturmaya başlayabilirsin.
                </p>
                <p>
                    Hemen ücretsiz hesap oluştur ve sistemin sunduğu özelliklerden yararlan.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card form-karti">
                <div class="card-header">
                    <h3>Kayıt Ol</h3>
                </div>

                <div class="card-body">
                    <?php echo $mesaj; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Kullanıcı Adı</label>
                            <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı adınızı girin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ad Soyad</label>
                            <input type="text" name="ad_soyad" class="form-control" placeholder="Adınızı ve soyadınızı girin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-Posta</label>
                            <input type="email" name="email" class="form-control" placeholder="E-posta adresinizi girin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Şifre</label>
                            <input type="password" name="sifre" class="form-control" placeholder="Şifrenizi girin">
                        </div>

                        <button type="submit" class="btn btn-kayit w-100">Kayıt Ol</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    <p class="mb-0">Kitap Atlası © 2026 - Tüm Hakları Saklıdır.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>