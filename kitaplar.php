<?php
session_start();
include("baglan.php");

// Kapak eşleştirme fonksiyonu
function kapakBul($kitap_adi) {
    $kapaklar = array(
        "Sefiller" => "sefiller.jpg",
        "Suç ve Ceza" => "suc_ve_ceza.jpg",
        "1984" => "1984.jpg",
        "Hayvan Çiftliği" => "hayvan_ciftligi.jpg",
        "Simyacı" => "simyaci.jpg",
        "Kürk Mantolu Madonna" => "kurk_mantolu_madonna.jpg",
        "Tutunamayanlar" => "tutunamayanlar.jpg",
        "Beyaz Diş" => "beyaz_dis.jpg",
        "Fareler ve İnsanlar" => "fareler_ve_insanlar.jpg",
        "Gazap Üzümleri" => "gazap_uzumleri.jpg",
        "Serenad" => "serenad.jpg",
        "Uçurtma Avcısı" => "ucurtma_avcisi.jpg",
        "Bin Muhteşem Güneş" => "bin_muhtesem_gunes.jpg",
        "Dönüşüm" => "donusum.jpg",
        "Satranç" => "satranc.jpg",
        "Bilinmeyen Bir Kadının Mektubu" => "bilinmeyen_bir_kadinin_mektubu.jpg",
        "Kumarbaz" => "kumarbaz.jpg",
        "Yeraltından Notlar" => "yeraltindan_notlar.jpg",
        "İnsan Ne ile Yaşar" => "insan_neyle_yasar.jpg",
        "Savaş ve Barış" => "savas_ve_baris.jpg",
        "Anna Karenina" => "anna_karanina.jpg",
        "Don Kişot" => "don_kisot.jpg",
        "Romeo ve Juliet" => "romeo_ve_juliet.jpg",
        "Hamlet" => "hamlet.jpg",
        "Macbeth" => "macbeth.jpg",
        "Dracula" => "dracula.jpg",
        "Frankenstein" => "frankenstein.jpg",
        "Sherlock Holmes" => "sherlock_holmes.jpg",
        "Harry Potter ve Felsefe Taşı" => "harry_potter_1.jpg",
        "Harry Potter ve Sırlar Odası" => "harry_potter_2.jpg",
        "Harry Potter ve Azkaban Tutsağı" => "harry_potter_3.jpg",
        "Harry Potter ve Ateş Kadehi" => "harry_potter_4.jpg",
        "Harry Potter ve Zümrüdüanka Yoldaşlığı" => "harry_potter_5.jpg",
        "Harry Potter ve Ölüm Yadigarları" => "harry_potter_6.jpg",
        "Harry Potter ve Lanetli Çocuk" => "harry_potter_7.jpg",
        "Yüzüklerin Efendisi: Yüzük Kardeşliği" => "yuzuklerin_efendisi_1.jpg",
        "Yüzüklerin Efendisi: İki Kule" => "yuzuklerin_efendisi_2.jpg",
        "Yüzüklerin Efendisi: Kralın Dönüşü" => "yuzuklerin_efendisi_3.jpg",
        "Hobbit" => "hobbit.jpg",
        "Dune" => "dune.jpg",
        "Marslı" => "marsli.jpg",
        "Da Vinci Şifresi" => "da_vinci_sifresi.jpg",
        "Melekler ve Şeytanlar" => "melekler_ve_seytanlar.jpg",
        "Inferno" => "inferno.jpg",
        "Kayıp Sembol" => "kayip_sembol.jpg",
        "Okçu'nun Yolu" => "okcunun_yolu.jpg",
        "Veronika Ölmek İstiyor" => "veronika_olmek_istiyor.jpg",
        "Brida" => "brida.jpg",
        "Casus" => "casus.jpg",
        "Akra Yazıtı" => "akra_yaziti.jpg",
        "3391 KM" => "3391.jpg",
        "KAŞAĞI" => "kasagi.jpg",
        
    );

    if (isset($kapaklar[$kitap_adi])) {
        return "assets/images/" . $kapaklar[$kitap_adi];
    }

    return "https://via.placeholder.com/400x250.png?text=Kapak+Yok";
}

// Arama değeri
$arama = "";
if (isset($_GET["arama"])) {
    $arama = trim($_GET["arama"]);
}

// Sayfa numarası
$sayfa = 1;
if (isset($_GET["sayfa"]) && is_numeric($_GET["sayfa"])) {
    $sayfa = (int) $_GET["sayfa"];
}

$limit = 6;
$baslangic = ($sayfa - 1) * $limit;

// Aramalı veya aramasız toplam kayıt ve listeleme
if ($arama != "") {

    $saySql = "SELECT COUNT(*) FROM kitaplar 
               WHERE durum = 1 
               AND (kitap_adi LIKE ? OR yazar_adi LIKE ?)";
    $saySorgu = $baglan->prepare($saySql);
    $arama1 = "%".$arama."%";
    $arama2 = "%".$arama."%";
    $saySorgu->execute(array($arama1, $arama2));
    $toplamKayit = $saySorgu->fetchColumn();

    $sql = "SELECT * FROM kitaplar
            WHERE durum = 1
            AND (kitap_adi LIKE ? OR yazar_adi LIKE ?)
            ORDER BY id DESC
            LIMIT $baslangic, $limit";
    $sorgu = $baglan->prepare($sql);
    $sorgu->execute(array($arama1, $arama2));

} else {

    $saySql = "SELECT COUNT(*) FROM kitaplar WHERE durum = 1";
    $saySorgu = $baglan->prepare($saySql);
    $saySorgu->execute();
    $toplamKayit = $saySorgu->fetchColumn();

    $sql = "SELECT * FROM kitaplar
            WHERE durum = 1
            ORDER BY id DESC
            LIMIT $baslangic, $limit";
    $sorgu = $baglan->prepare($sql);
    $sorgu->execute();
}

$kitaplar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
$toplamSayfa = ceil($toplamKayit / $limit);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitaplar - Kitap Atlası</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #f8f9fa);
        }

        .sayfa-baslik {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 30px;
        }

        .sayfa-baslik h1 {
            font-weight: bold;
        }

        .arama-kutusu {
            background: white;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            margin-bottom: 35px;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: 0.3s;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .kapak-alani {
            background: #f8f9fa;
            padding: 15px;
        }

        .card img {
            width: 100%;
            height: 260px;
            object-fit: contain;
            background: #fff;
            border-radius: 12px;
        }

        .btn-detay {
            background-color: #111;
            color: white;
            border: none;
            border-radius: 10px;
        }

        .btn-detay:hover {
            background-color: #333;
            color: white;
        }

        .btn-ara {
            background-color: #111;
            color: white;
            border: none;
            border-radius: 10px;
        }

        .btn-ara:hover {
            background-color: #333;
            color: white;
        }

        .pagination .page-link {
            color: #111;
        }

        .pagination .active .page-link {
            background-color: #111;
            border-color: #111;
            color: white;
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
                    <a class="nav-link" href="index.php">Ana Sayfa</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="kitaplar.php">Kitaplar</a>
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

<div class="container">
    <div class="sayfa-baslik">
        <h1>Kitaplar</h1>
        <p class="text-muted">Sistemde bulunan kitapları inceleyebilirsiniz.</p>
    </div>

    <!-- ARAMA FORMU -->
    <div class="arama-kutusu">
        <form method="GET" action="kitaplar.php">
            <div class="row g-2">
                <div class="col-md-10">
                    <input
                        type="text"
                        name="arama"
                        class="form-control"
                        placeholder="Kitap adı veya yazar adı ile ara..."
                        value="<?php echo htmlspecialchars($arama, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-ara w-100">Ara</button>
                </div>
            </div>
        </form>
    </div>

    <div class="mb-3">
        <p class="text-muted">
            Toplam <strong><?php echo $toplamKayit; ?></strong> kitap bulundu.
        </p>
    </div>

    <!-- KİTAP LİSTESİ -->
    <div class="row">
        <?php if (count($kitaplar) > 0) { ?>

            <?php foreach ($kitaplar as $kitap) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">

                        <div class="kapak-alani">
                            <img src="<?php echo kapakBul($kitap["kitap_adi"]); ?>"
                                 class="card-img-top"
                                 alt="<?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>

                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?></h5>

                            <p class="card-text">
                                <strong>Yazar:</strong> <?php echo htmlspecialchars($kitap["yazar_adi"], ENT_QUOTES, 'UTF-8'); ?><br>
                                <strong>Yayın Yılı:</strong> <?php echo htmlspecialchars($kitap["yayin_yili"], ENT_QUOTES, 'UTF-8'); ?><br>
                                <strong>Sayfa Sayısı:</strong> <?php echo htmlspecialchars($kitap["sayfa_sayisi"], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                            <a href="kitap_detay.php?id=<?php echo $kitap["id"]; ?>" class="btn btn-detay w-100">
                                Detayı Gör
                            </a>
                        </div>

                    </div>
                </div>
            <?php } ?>

        <?php } else { ?>

            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Aradığınız kritere uygun kitap bulunamadı.
                </div>
            </div>

        <?php } ?>
    </div>

    <!-- SAYFALAMA -->
    <?php if ($toplamSayfa > 1) { ?>
        <nav class="mt-4 mb-5">
            <ul class="pagination justify-content-center">

                <?php for ($i = 1; $i <= $toplamSayfa; $i++) { ?>
                    <li class="page-item <?php echo ($i == $sayfa) ? 'active' : ''; ?>">
                        <a class="page-link" href="kitaplar.php?sayfa=<?php echo $i; ?><?php echo ($arama != "") ? '&arama='.urlencode($arama) : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    </li>
                <?php } ?>

            </ul>
        </nav>
    <?php } ?>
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