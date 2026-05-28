<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

// Eğer URL'den durum değiştirme isteği geldiyse
if (isset($_GET["islem"]) && isset($_GET["id"])) {

    $id = (int) $_GET["id"];
    $islem = $_GET["islem"];

    if ($islem == "pasif") {
        $guncelle = $baglan->prepare("UPDATE kitaplar SET durum = 0 WHERE id = ?");
        $guncelle->execute(array($id));
    }

    if ($islem == "aktif") {
        $guncelle = $baglan->prepare("UPDATE kitaplar SET durum = 1 WHERE id = ?");
        $guncelle->execute(array($id));
    }

    header("Location: kitap_listele.php");
    exit();
}

// Kitapları çekiyoruz
$sql = "SELECT kitaplar.*, kategoriler.kategori_adi 
        FROM kitaplar
        LEFT JOIN kategoriler ON kitaplar.kategori_id = kategoriler.id
        ORDER BY kitaplar.id DESC";

$sorgu = $baglan->prepare($sql);
$sorgu->execute();
$kitaplar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitap Listele - Admin Panel</title>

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
                <h5>Kitap Listele</h5>
                <span>Hoşgeldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="icerik-karti">
                <h3 class="mb-4">Sistemdeki Kitaplar</h3>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Kitap Adı</th>
                                <th>Yazar</th>
                                <th>Kategori</th>
                                <th>Yıl</th>
                                <th>Sayfa</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kitaplar as $kitap) { ?>
                                <tr>
                                    <td><?php echo $kitap["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($kitap["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kitap["yazar_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kitap["kategori_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kitap["yayin_yili"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kitap["sayfa_sayisi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php if ($kitap["durum"] == 1) { ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">Pasif</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <a href="kitap_duzenle.php?id=<?php echo $kitap["id"]; ?>" class="btn btn-primary btn-sm mb-1">
                                            Düzenle
                                        </a>

                                        <?php if ($kitap["durum"] == 1) { ?>
                                            <a href="kitap_listele.php?islem=pasif&id=<?php echo $kitap["id"]; ?>" class="btn btn-warning btn-sm mb-1">
                                                Pasif Yap
                                            </a>
                                        <?php } else { ?>
                                            <a href="kitap_listele.php?islem=aktif&id=<?php echo $kitap["id"]; ?>" class="btn btn-success btn-sm mb-1">
                                                Aktif Yap
                                            </a>
                                        <?php } ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>