<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

// Aktif/pasif işlemi
if (isset($_GET["islem"]) && isset($_GET["id"])) {
    $id = (int) $_GET["id"];
    $islem = $_GET["islem"];

    if ($islem == "pasif") {
        $guncelle = $baglan->prepare("UPDATE kullanicilar SET durum = 0 WHERE id = ?");
        $guncelle->execute(array($id));
    }

    if ($islem == "aktif") {
        $guncelle = $baglan->prepare("UPDATE kullanicilar SET durum = 1 WHERE id = ?");
        $guncelle->execute(array($id));
    }

    header("Location: kullanici_listele.php");
    exit();
}

// Kullanıcıları rollerle birlikte çek
$sql = "SELECT kullanicilar.*, roller.rol_adi
        FROM kullanicilar
        LEFT JOIN roller ON kullanicilar.rol_id = roller.id
        ORDER BY kullanicilar.id DESC";

$sorgu = $baglan->prepare($sql);
$sorgu->execute();
$kullanicilar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kullanıcı Listele - Admin Panel</title>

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
                <h4 class="mb-0">Kullanıcılar</h4>
                <span>Hoşgeldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="icerik-karti">
                <h3 class="mb-4">Sistemdeki Kullanıcılar</h3>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Kullanıcı Adı</th>
                                <th>Ad Soyad</th>
                                <th>E-Posta</th>
                                <th>Rol</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kullanicilar as $kullanici) { ?>
                                <tr>
                                    <td><?php echo $kullanici["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($kullanici["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kullanici["ad_soyad"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($kullanici["email"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php
                                        if ($kullanici["rol_id"] == 1) {
                                            echo '<span class="badge bg-danger">Admin</span>';
                                        } elseif ($kullanici["rol_id"] == 3) {
                                            echo '<span class="badge bg-warning text-dark">Eleştirmen</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Kullanıcı</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php if ($kullanici["durum"] == 1) { ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">Pasif</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php if ($kullanici["durum"] == 1) { ?>
                                            <a href="kullanici_listele.php?islem=pasif&id=<?php echo $kullanici["id"]; ?>" class="btn btn-warning btn-sm">
                                                Pasif Yap
                                            </a>
                                        <?php } else { ?>
                                            <a href="kullanici_listele.php?islem=aktif&id=<?php echo $kullanici["id"]; ?>" class="btn btn-success btn-sm">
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