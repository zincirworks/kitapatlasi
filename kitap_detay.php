<?php
session_start();
include("baglan.php");
require_once __DIR__ . "/classes/yorum.php";

// Yorum sınıfından nesne oluşturuyoruz
$yorumSinifi = new Yorum($baglan);

// URL'den gelen kitap id bilgisini alıyoruz
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Mesaj değişkeni
$mesaj = "";

// Kapak bulma fonksiyonu (kitap ID'sine göre dosya adı döndürür)
function kapakBul($id) {
    $kapaklar = array(
        1 => "sefiller.jpg",
        2 => "suc_ve_ceza.jpg",
        4 => "1984.jpg",
        5 => "hayvan_ciftligi.jpg",
        6 => "simyaci.jpg",
        7 => "kurk_mantolu_madonna.jpg",
        8 => "tutunamayanlar.jpg",
        9 => "beyaz_dis.jpg",
        10 => "fareler_ve_insanlar.jpg",
        11 => "gazap_uzumleri.jpg",
        12 => "serenad.jpg",
        13 => "ucurtma_avcisi.jpg",
        14 => "bin_muhtesem_gunes.jpg",
        15 => "donusum.jpg",
        16 => "satranc.jpg",
        17 => "bilinmeyen_bir_kadinin_mektubu.jpg",
        18 => "kumarbaz.jpg",
        19 => "yeraltindan_notlar.jpg",
        20 => "insan_neyle_yasar.jpg",
        21 => "savas_ve_baris.jpg",
        22 => "anna_karanina.jpg",
        23 => "don_kisot.jpg",
        24 => "romeo_ve_juliet.jpg",
        25 => "hamlet.jpg",
        26 => "macbeth.jpg",
        27 => "dracula.jpg",
        28 => "frankenstein.jpg",
        29 => "sherlock_holmes.jpg",
        30 => "harry_potter_1.jpg",
        31 => "harry_potter_2.jpg",
        32 => "harry_potter_3.jpg",
        33 => "harry_potter_4.jpg",
        34 => "harry_potter_5.jpg",
        35 => "harry_potter_6.jpg",
        36 => "harry_potter_7.jpg",
        37 => "yuzuklerin_efendisi_1.jpg",
        38 => "yuzuklerin_efendisi_2.jpg",
        39 => "yuzuklerin_efendisi_3.jpg",
        40 => "hobbit.JPG",
        41 => "dune.jpg",
        42 => "marsli.jpg",
        43 => "da_vinci_sifresi.jpg",
        44 => "melekler_ve_seytanlar.jpg",
        45 => "inferno.jpg",
        46 => "kayip_sembol.jpg",
        47 => "okcunun_yolu.jpg",
        48 => "veronika_olmek_istiyor.jpg",
        49 => "brida.jpg",
        50 => "casus.jpg",
        51 => "akra_yaziti.jpg",
        52 => "3391.jpg",
        53 => "kasagi.jpg"
    );

    if (isset($kapaklar[$id])) {
        return "assets/images/" . $kapaklar[$id];
    }

    return "https://via.placeholder.com/500x650.png?text=Kitap+Kapagi";
}

// Yorum formu gönderildiyse
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["yorum_ekle"])) {

    if (isset($_SESSION["kullanici_id"])) {

        $yorum = isset($_POST["yorum"]) ? trim($_POST["yorum"]) : "";
        $puan = isset($_POST["puan"]) ? (int) $_POST["puan"] : 0;
        $kullanici_id = $_SESSION["kullanici_id"];
        $kitap_id = $id;

        if (!empty($yorum) && $puan >= 1 && $puan <= 5) {

            $ekleYorum = $yorumSinifi->yorumEkle($kullanici_id, $kitap_id, $yorum, $puan);

            if ($ekleYorum) {
                $mesaj = "<div class='alert alert-success'>Yorumunuz alınmıştır. Admin onayından sonra yayınlanacaktır.</div>";
            } else {
                $mesaj = "<div class='alert alert-danger'>Yorum eklenirken hata oluştu.</div>";
            }

        } else {
            $mesaj = "<div class='alert alert-warning'>Lütfen yorum ve puan alanlarını doğru doldurun.</div>";
        }

    } else {
        $mesaj = "<div class='alert alert-danger'>Yorum yapmak için giriş yapmalısınız.</div>";
    }
}

// Seçilen kitabı veritabanından çekiyoruz
$sql = "SELECT * FROM kitaplar WHERE id = ? AND durum = 1";
$sorgu = $baglan->prepare($sql);
$sorgu->execute(array($id));
$kitap = $sorgu->fetch(PDO::FETCH_ASSOC);

// Onaylı yorumları class içindeki method ile çekiyoruz
$yorumlar = $yorumSinifi->yorumlariGetir($id);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitap Detayı - Kitap Atlası</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #f8f9fa);
        }

        .detay-alani {
            margin-top: 60px;
            margin-bottom: 60px;
        }

        .detay-karti {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            padding: 30px;
        }

        .kapak-kutu {
            background: #f8f9fa;
            border-radius: 18px;
            padding: 20px;
        }

        .kapak-alani img {
            width: 100%;
            height: 500px;
            object-fit: contain;
            border-radius: 18px;
            background: white;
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

        .bilgi-baslik {
            color: #111;
            font-weight: 700;
        }

        .eleştirmen {
            border-left: 5px solid gold;
            background: #fff8dc;
        }

        .ozet-kutu, .yorum-kutu, .yorum-formu {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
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

<div class="container detay-alani">
    <?php if ($kitap) { ?>
        <div class="detay-karti">
            <div class="row align-items-center">

                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="kapak-kutu kapak-alani">
                        <img src="<?php echo kapakBul($kitap["id"]); ?>" alt="<?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                </div>

                <div class="col-md-8">
                    <h1 class="bilgi-baslik mb-3"><?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <hr>

                    <p><strong>Yazar:</strong> <?php echo htmlspecialchars($kitap["yazar_adi"], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Yayın Yılı:</strong> <?php echo htmlspecialchars($kitap["yayin_yili"], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Sayfa Sayısı:</strong> <?php echo htmlspecialchars($kitap["sayfa_sayisi"], ENT_QUOTES, 'UTF-8'); ?></p>

                    <h5 class="mt-4 bilgi-baslik">Kısa Açıklama</h5>
                    <div class="ozet-kutu">
                        <?php
                        $kisa_ozet = mb_substr($kitap["ozet"], 0, 200, "UTF-8");
                        if (mb_strlen($kitap["ozet"], "UTF-8") > 200) {
                            $kisa_ozet .= "...";
                        }
                        echo htmlspecialchars($kisa_ozet, ENT_QUOTES, 'UTF-8');
                        ?>
                    </div>

                    <div class="mt-4">
                        <a href="kitaplar.php" class="btn btn-detay">Kitaplara Geri Dön</a>
                    </div>
                </div>

            </div>
        </div>

        <div class="mt-5 yorum-formu">
            <h4 class="mb-3">Yorum Yap</h4>

            <?php echo $mesaj; ?>

            <?php if (isset($_SESSION["kullanici_id"])) { ?>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Yorumunuz</label>
                        <textarea name="yorum" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Puan</label>
                        <select name="puan" class="form-control">
                            <option value="">Puan Seçiniz</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>

                    <button type="submit" name="yorum_ekle" class="btn btn-dark">Yorumu Gönder</button>
                </form>
            <?php } else { ?>
                <div class="alert alert-warning">
                    Yorum yapmak için giriş yapmalısınız.
                </div>
            <?php } ?>
        </div>

        <div class="mt-5">
            <h4 class="mb-3">Yorumlar</h4>

            <?php if (count($yorumlar) > 0) { ?>
                <?php foreach ($yorumlar as $yrm) { ?>
                    <div class="yorum-kutu mb-3">
                        <strong>
                            <?php echo htmlspecialchars($yrm["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?>
                        </strong>

                        <?php if ($yrm["rol_id"] == 3) { ?>
                            <span class="badge bg-warning text-dark">Eleştirmen Yorumu</span>
                        <?php } ?>

                        <span class="badge bg-dark"><?php echo htmlspecialchars($yrm["puan"], ENT_QUOTES, 'UTF-8'); ?>/5</span>

                        <p class="mt-2 mb-1"><?php echo htmlspecialchars($yrm["yorum"], ENT_QUOTES, 'UTF-8'); ?></p>
                        <small class="text-muted"><?php echo htmlspecialchars($yrm["tarih"], ENT_QUOTES, 'UTF-8'); ?></small>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <div class="alert alert-secondary">
                    Henüz onaylanmış yorum bulunmamaktadır.
                </div>
            <?php } ?>
        </div>

    <?php } else { ?>
        <div class="alert alert-danger mt-5">
            Kitap bulunamadı.
        </div>
    <?php } ?>
</div>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>