<?php
session_start();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ana Sayfa - Kitap Atlası</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(to right, #eef2f7, #f8f9fa);
}

.hero-alani {
    margin-top: 40px;
    margin-bottom: 50px;
}

.slider-kutu {
    background: white;
    border-radius: 18px;
    padding: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.carousel-inner {
    border-radius: 18px;
    overflow: hidden;
}

.carousel-item {
    height: 500px;
    background-color: #f1f1f1;
}

.carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    background-color: #f8f9fa;
}

.bilgi-kutusu {
    background: white;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    height: 100%;
}

.bilgi-kutusu h1 {
    font-size: 40px;
    font-weight: bold;
    color: #111;
}

.bilgi-kutusu p {
    color: #555;
    line-height: 1.8;
    font-size: 17px;
}

.kart {
    background: white;
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    height: 100%;
}

.kart h5 {
    font-weight: 700;
    margin-bottom: 12px;
}

.btn-ozel {
    background-color: #111;
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    text-decoration: none;
    display: inline-block;
}

.btn-ozel:hover {
    background-color: #333;
    color: white;
}

.bilgi-alani {
    margin-top: 50px;
    margin-bottom: 60px;
}

.alt-baslik {
    text-align: center;
    margin-bottom: 30px;
}

.alt-baslik h2 {
    font-weight: bold;
}

.kart:hover {
    transform: translateY(-5px);
    transition: 0.3s;
}

@media (max-width: 768px) {
    .carousel-item {
        height: 300px;
    }

    .bilgi-kutusu h1 {
        font-size: 30px;
    }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Kitap Atlası</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuAlani">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuAlani">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Ana Sayfa</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="kitaplar.php">Kitaplar</a>
                </li>

                <?php if (isset($_SESSION["kullanici_adi"])) { ?>

                    <li class="nav-item">
                        <a class="nav-link">
                            👤 <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?>
                            <?php if (isset($_SESSION["rol_id"]) && $_SESSION["rol_id"] == 3) { ?>
                                <span class="badge bg-warning text-dark">Eleştirmen</span>
                            <?php } ?>
                        </a>
                    </li>

                    <li class="nav-item">
                        <button type="button" class="btn btn-link nav-link text-danger" data-bs-toggle="modal" data-bs-target="#cikisModal">
                            Çıkış Yap
                        </button>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="giris.php">Giriş Yap</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="kayit.php">Kayıt Ol</a>
                    </li>

                <?php } ?>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO / SLIDER + TANITIM -->
<div class="container hero-alani">
    <div class="row g-4 align-items-center">

        <div class="col-md-7">
            <div class="slider-kutu">
                <div id="kitapSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="2500">
                    <div class="carousel-inner">

                        <div class="carousel-item">
                            <img src="assets/images/1984.jpg" alt="1984">
                        </div>

                        <div class="carousel-item active">
                            <img src="assets/images/3391.jpg" alt="3391">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/kasagi.jpg" alt="Kaşağı">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/romeo_ve_juliet.jpg" alt="Romeo ve Juliet">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/serenad.jpg" alt="Serenad">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/anna_karanina.jpg" alt="Anna Karenina">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/beyaz_dis.jpg" alt="Beyaz Diş">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/hobbit.jpg" alt="Hobbit">

                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/veronika_olmek_istiyor.jpg" alt="Veronika Ölmek İstiyor">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/tutunamayanlar.jpg" alt="tutunamayanlar">

                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/suc_ve_ceza.jpg" alt="Suç ve Ceza">
                        </div>



                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#kitapSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#kitapSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="bilgi-kutusu">
                <h1>Kitap Atlası</h1>
                <p>
                    Kitap Atlası, kullanıcıların kitapları inceleyebildiği, detaylarını görebildiği,
                    yorum yapabildiği ve arama gerçekleştirebildiği dinamik bir web sistemidir.
                </p>
                <p>
                    Sistem içerisinde admin paneli, yorum onay mekanizması, eleştirmen rolü,
                    arama sistemi, sayfalama ve kitap yönetimi gibi birçok özellik bulunmaktadır.
                </p>

                <?php if (!isset($_SESSION["kullanici_adi"])) { ?>
                    <a href="giris.php" class="btn-ozel mt-2">Hemen Giriş Yap</a>
                <?php } else { ?>
                    <a href="kitaplar.php" class="btn-ozel mt-2">Kitapları İncele</a>
                <?php } ?>
            </div>
        </div>

    </div>
</div>

<!-- ALT BİLGİ KARTLARI -->
<div class="container bilgi-alani">
    <div class="alt-baslik">
        <h2>Sistem Özellikleri</h2>
        <p class="text-muted">Kitap Atlası içinde yer alan temel modüller</p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="kart">
                <h5>📚 Kitap Listeleme</h5>
                <p>
                    Sistemde bulunan kitaplar listelenebilir, detay sayfası üzerinden
                    içerikleri görüntülenebilir.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kart">
                <h5>🔍 Arama ve Sayfalama</h5>
                <p>
                    Kullanıcılar kitap adı veya yazar adına göre arama yapabilir,
                    sonuçları sayfalı şekilde görüntüleyebilir.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kart">
                <h5>💬 Yorum Sistemi</h5>
                <p>
                    Kullanıcılar yorum yapabilir, yorumlar admin onayından sonra
                    sistemde yayınlanır.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kart">
                <h5>🛠 Admin Paneli</h5>
                <p>
                    Admin paneli üzerinden kitap ekleme, listeleme, yorum onaylama ve
                    aktif-pasif işlemleri yapılabilir.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kart">
                <h5>⭐ Eleştirmen Rolü</h5>
                <p>
                    Sistemde eleştirmen rolü tanımlanmıştır. Eleştirmen yorumları
                    kullanıcı yorumlarından özel rozet ile ayrılmaktadır.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kart">
                <h5>🔐 Güvenlik ve Kontrol</h5>
                <p>
                    Session yapısı, rol kontrolü, foreign key kısıtları ve admin onayı
                    ile veri kontrolü sağlanmaktadır.
                </p>
            </div>
        </div>

    </div>
</div>

<!-- ÇIKIŞ MODALI -->
<div class="modal fade" id="cikisModal" tabindex="-1" aria-labelledby="cikisModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="cikisModalLabel">Çıkış Onayı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
            </div>

            <div class="modal-body">
                Çıkış yapmak istediğinize emin misiniz?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hayır</button>
                <a href="cikis.php" class="btn btn-danger">Evet, Çıkış Yap</a>
            </div>

        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">Kitap Atlası © 2026 - Tüm Hakları Saklıdır.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>