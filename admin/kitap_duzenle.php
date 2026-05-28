<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

$mesaj = "";

// URL'den kitap id alıyoruz
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Kategorileri çekiyoruz
$kategoriSorgu = $baglan->prepare("SELECT * FROM kategoriler WHERE durum = 1");
$kategoriSorgu->execute();
$kategoriler = $kategoriSorgu->fetchAll(PDO::FETCH_ASSOC);

// Kitap bilgilerini çekiyoruz
$kitapSorgu = $baglan->prepare("SELECT * FROM kitaplar WHERE id = ?");
$kitapSorgu->execute(array($id));
$kitap = $kitapSorgu->fetch(PDO::FETCH_ASSOC);

// Kitap yoksa geri dön
if (!$kitap) {
    header("Location: kitap_listele.php");
    exit();
}

// Form gönderildiyse
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kitap_adi = isset($_POST["kitap_adi"]) ? trim($_POST["kitap_adi"]) : "";
    $yazar_adi = isset($_POST["yazar_adi"]) ? trim($_POST["yazar_adi"]) : "";
    $yayin_yili = isset($_POST["yayin_yili"]) ? trim($_POST["yayin_yili"]) : "";
    $sayfa_sayisi = isset($_POST["sayfa_sayisi"]) ? trim($_POST["sayfa_sayisi"]) : "";
    $kategori_id = isset($_POST["kategori_id"]) ? trim($_POST["kategori_id"]) : "";
    $ozet = isset($_POST["ozet"]) ? trim($_POST["ozet"]) : "";

    if (!empty($kitap_adi) && !empty($yazar_adi) && !empty($yayin_yili) && !empty($sayfa_sayisi) && !empty($kategori_id)) {

        $sql = "UPDATE kitaplar 
                SET kitap_adi = ?, yazar_adi = ?, kategori_id = ?, yayin_yili = ?, sayfa_sayisi = ?, ozet = ?
                WHERE id = ?";

        $sorgu = $baglan->prepare($sql);

        $guncelle = $sorgu->execute(array(
            $kitap_adi,
            $yazar_adi,
            $kategori_id,
            $yayin_yili,
            $sayfa_sayisi,
            $ozet,
            $id
        ));

        if ($guncelle) {
            $mesaj = "<div class='alert alert-success'>Kitap başarıyla güncellendi.</div>";

            // Güncel veriyi tekrar çek
            $kitapSorgu = $baglan->prepare("SELECT * FROM kitaplar WHERE id = ?");
            $kitapSorgu->execute(array($id));
            $kitap = $kitapSorgu->fetch(PDO::FETCH_ASSOC);
        } else {
            $mesaj = "<div class='alert alert-danger'>Kitap güncellenirken hata oluştu.</div>";
        }

    } else {
        $mesaj = "<div class='alert alert-warning'>Lütfen gerekli alanları doldurun.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitap Düzenle - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            height: 100vh;
            background: #111;
            color: white;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            padding: 10px;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #333;
            color: white;
        }

        .topbar {
            background: white;
            padding: 15px;
            box-shadow: 0 5px 10px rgba(0,0,0,0.05);
        }

        .icerik-karti {
            margin-top: 25px;
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .btn-kaydet {
            background-color: #111;
            color: white;
            border: none;
        }

        .btn-kaydet:hover {
            background-color: #333;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SOL MENÜ -->
        <div class="col-md-2 sidebar">
            <h4>📚 Admin</h4>
            <hr>

            <a href="index.php">Dashboard</a>
            <a href="kitap_ekle.php">Kitap Ekle</a>
            <a href="kitap_listele.php">Kitap Listele</a>
            <a href="kullanici_listele.php">Kullanıcılar</a>
            <a href="yorum_listele.php">Yorumlar</a>
            <a href="../cikis.php">Çıkış Yap</a>
        </div>

        <!-- ANA İÇERİK -->
        <div class="col-md-10">
            <div class="topbar d-flex justify-content-between">
                <h5>Kitap Düzenle</h5>
                <span>Hoşgeldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="icerik-karti">
                <h3 class="mb-4">Kitap Bilgilerini Güncelle</h3>

                <?php echo $mesaj; ?>

                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Kitap Adı</label>
                        <input type="text" name="kitap_adi" class="form-control"
                               value="<?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Yazar Adı</label>
                        <input type="text" name="yazar_adi" class="form-control"
                               value="<?php echo htmlspecialchars($kitap["yazar_adi"], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Yayın Yılı</label>
                        <input type="number" name="yayin_yili" class="form-control"
                               value="<?php echo htmlspecialchars($kitap["yayin_yili"], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sayfa Sayısı</label>
                        <input type="number" name="sayfa_sayisi" class="form-control"
                               value="<?php echo htmlspecialchars($kitap["sayfa_sayisi"], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-control">
                            <option value="">Kategori Seçiniz</option>
                            <?php foreach ($kategoriler as $kat) { ?>
                                <option value="<?php echo $kat["id"]; ?>" <?php echo ($kitap["kategori_id"] == $kat["id"]) ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($kat["kategori_adi"], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kitap Özeti</label>
                        <textarea name="ozet" class="form-control" rows="5"><?php echo htmlspecialchars($kitap["ozet"], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-kaydet">Güncelle</button>
                    <a href="kitap_listele.php" class="btn btn-secondary">Geri Dön</a>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>