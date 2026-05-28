<?php
session_start();
include("baglan.php");

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kullanici_adi = isset($_POST["kullanici_adi"]) ? trim($_POST["kullanici_adi"]) : "";
    $sifre = isset($_POST["sifre"]) ? trim($_POST["sifre"]) : "";

    if (!empty($kullanici_adi) && !empty($sifre)) {

        $sifreli = md5($sifre);

        $sql = "SELECT * FROM kullanicilar 
                WHERE kullanici_adi = ? 
                AND sifre = ? 
                AND durum = 1";

        $sorgu = $baglan->prepare($sql);
        $sorgu->execute(array($kullanici_adi, $sifreli));

        $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

        if ($kullanici) {

            // Eski session verilerini temizliyoruz
            session_regenerate_id(true);

            $_SESSION["kullanici_id"] = $kullanici["id"];
            $_SESSION["kullanici_adi"] = $kullanici["kullanici_adi"];
            $_SESSION["rol_id"] = $kullanici["rol_id"];

            if ($kullanici["rol_id"] == 1) {
                header("Location: admin/index.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }

        } else {
            $mesaj = "<div class='alert alert-danger'>Kullanıcı adı veya şifre hatalı.</div>";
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
<title>Giriş Yap - Kitap Atlası</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #eef2f7, #f8f9fa);
}

.hero {
    min-height: 90vh;
    display: flex;
    align-items: center;
}

.sol-alan h1 {
    font-size: 40px;
    font-weight: bold;
}

.sol-alan p {
    color: #555;
    font-size: 17px;
}

.card {
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
}

.card-header {
    background: #111;
    color: white;
    text-align: center;
    padding: 20px;
    border-radius: 18px 18px 0 0;
}

.form-control {
    border-radius: 10px;
    padding: 12px;
}

.btn-giris {
    background-color: #111;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
}

.btn-giris:hover {
    background-color: #333;
    color: #fff;
}

.ozellik {
    text-align: center;
    padding: 20px;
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
                    <a class="nav-link active" href="giris.php">Giriş Yap</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kayit.php">Kayıt Ol</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container hero">
    <div class="row w-100 align-items-center">

        <div class="col-md-6 sol-alan">
            <h1>Kitap Atlası'na Hoş Geldin</h1>
            <p>
                Kitapları keşfet, incele ve kendi dünyanı oluştur.
            </p>
            <p>
                Giriş yaptıktan sonra kitap detaylarını görüntüleyebilir, yorum yapabilir
                ve sistemde yer alan içeriklere daha kolay erişebilirsin.
            </p>
        </div>

        <div class="col-md-5">
            <div class="card">

                <div class="card-header">
                    <h3 class="mb-0">Giriş Yap</h3>
                </div>

                <div class="card-body">
                    <?php echo $mesaj; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Kullanıcı Adı</label>
                            <input type="text" name="kullanici_adi" class="form-control" placeholder="Kullanıcı adınızı girin">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Şifre</label>
                            <input type="password" name="sifre" class="form-control" placeholder="Şifrenizi girin">
                        </div>

                        <button type="submit" class="btn btn-giris w-100">Giriş Yap</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="container mb-5">
    <div class="row">

        <div class="col-md-4 ozellik">
            <h5>📚 Kitap Keşfet</h5>
            <p>Binlerce kitap arasından istediğini bul.</p>
        </div>

        <div class="col-md-4 ozellik">
            <h5>🔍 Detaylı İncele</h5>
            <p>Kitap hakkında tüm bilgileri görüntüle.</p>
        </div>

        <div class="col-md-4 ozellik">
            <h5>⭐ Yorum Yap</h5>
            <p>Giriş yaptıktan sonra kitaplara yorum gönderebilirsin.</p>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>