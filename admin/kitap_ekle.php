<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

$mesaj = "";

// Form alanları için başlangıç değerleri
$kitap_adi = "";
$yazar_adi = "";
$yayin_yili = "";
$sayfa_sayisi = "";
$kategori_id = "";
$ozet = "";

// Form gönderildiyse
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Formdan gelen verileri güvenli şekilde alıyoruz veri geldiyse al gelmediyse boş bırak
    $kitap_adi = isset($_POST["kitap_adi"]) ? trim($_POST["kitap_adi"]) : "";
    $yazar_adi = isset($_POST["yazar_adi"]) ? trim($_POST["yazar_adi"]) : "";
    $yayin_yili = isset($_POST["yayin_yili"]) ? trim($_POST["yayin_yili"]) : "";
    $sayfa_sayisi = isset($_POST["sayfa_sayisi"]) ? trim($_POST["sayfa_sayisi"]) : "";
    $kategori_id = isset($_POST["kategori_id"]) ? trim($_POST["kategori_id"]) : "";
    $ozet = isset($_POST["ozet"]) ? trim($_POST["ozet"]) : "";

    // Boş alan kontrolü
    if (!empty($kitap_adi) && !empty($yazar_adi) && !empty($yayin_yili) && !empty($sayfa_sayisi) && !empty($kategori_id)) {

        // Veritabanına yeni kitap ekleme 
        $sql = "INSERT INTO kitaplar 
                (kitap_adi, yazar_adi, kategori_id, yayin_yili, sayfa_sayisi, ozet, durum) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $sorgu = $baglan->prepare($sql);

        // durum = 1 => aktif kitap
        $ekle = $sorgu->execute(array(
            $kitap_adi,
            $yazar_adi,
            $kategori_id,
            $yayin_yili,
            $sayfa_sayisi,
            $ozet,
            1
        ));

        if ($ekle) {
            $mesaj = "<div class='alert alert-success'>Kitap başarıyla eklendi.</div>";

            // Formu temizlemek için alanları sıfırlıyoruz
            $kitap_adi = "";
            $yazar_adi = "";
            $yayin_yili = "";
            $sayfa_sayisi = "";
            $kategori_id = "";
            $ozet = "";
        } else {
            $mesaj = "<div class='alert alert-danger'>Kitap eklenirken hata oluştu.</div>";
        }

    } else {
        $mesaj = "<div class='alert alert-warning'>Lütfen gerekli alanları doldurun.</div>";
    }
}

// Kategorileri çekiyoruz
$kategoriSorgu = $baglan->prepare("SELECT * FROM kategoriler WHERE durum = 1");
$kategoriSorgu->execute();
$kategoriler = $kategoriSorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitap Ekle - Admin Panel</title>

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

        
        <div class="col-md-2 sidebar">
            <h4>📚 Admin</h4>
            <hr>

            <a href="index.php">Dashboard</a>
            <a href="kitap_ekle.php">Kitap Ekle</a>
            <a href="#">Kitap Listele</a>
            <a href="#">Kullanıcılar</a>
            <a href="#">Yorumlar</a>
            <a href="../cikis.php">Çıkış Yap</a>
        </div>

        
        <div class="col-md-10">
            <div class="topbar d-flex justify-content-between">
                <h5>Kitap Ekle</h5>
                <span>Hoşgeldin, <?php echo $_SESSION["kullanici_adi"]; ?></span>
                
            </div>

            <div class="icerik-karti">
                <h3 class="mb-4">Yeni Kitap Ekle</h3>

                <?php echo $mesaj; ?>

                <form method="POST" action="">

                    <div class="mb-3">
                        <label class="form-label">Kitap Adı</label>
                        <input type="text" name="kitap_adi" class="form-control" value="<?php echo htmlspecialchars($kitap_adi, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Yazar Adı</label>
                        <input type="text" name="yazar_adi" class="form-control" value="<?php echo htmlspecialchars($yazar_adi, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Yayın Yılı</label>
                        <input type="number" name="yayin_yili" class="form-control" value="<?php echo htmlspecialchars($yayin_yili, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sayfa Sayısı</label>
                        <input type="number" name="sayfa_sayisi" class="form-control" value="<?php echo htmlspecialchars($sayfa_sayisi, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-control">
                            <option value="">Kategori Seçiniz</option>
                            <?php foreach ($kategoriler as $kat) { ?>
                                <option value="<?php echo $kat["id"]; ?>" <?php echo ($kategori_id == $kat["id"]) ? "selected" : ""; ?>>
                                    <?php echo $kat["kategori_adi"]; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kitap Özeti</label>
                        <textarea name="ozet" class="form-control" rows="5"><?php echo htmlspecialchars($ozet, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-kaydet">Kitabı Kaydet</button>
                </form>
            </div>
        </div>

    </div>
</div>

</body>
</html>