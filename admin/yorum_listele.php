<?php
session_start();
include("../baglan.php");

// Admin kontrolü
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    header("Location: ../giris.php");
    exit();
}

// Yorumları kullanıcı ve kitap bilgileriyle çekiyoruz
$sql = "SELECT yorumlar.*, kullanicilar.kullanici_adi, kullanicilar.rol_id, kitaplar.kitap_adi
        FROM yorumlar
        INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id
        INNER JOIN kitaplar ON yorumlar.kitap_id = kitaplar.id
        ORDER BY yorumlar.id DESC";

$sorgu = $baglan->prepare($sql);
$sorgu->execute();
$yorumlar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yorum Listele - Admin Panel</title>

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
            <a href="yorum_listele.php">Yorumlar</a>
            <a href="../cikis.php">Çıkış Yap</a>
        </div>

        <!-- ANA İÇERİK -->
        <div class="col-md-10">
            <div class="topbar d-flex justify-content-between">
                <h5>Yorum Listele</h5>
                <span>Hoşgeldin, <?php echo htmlspecialchars($_SESSION["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>

            <div class="icerik-karti">
                <h3 class="mb-4">Sistemdeki Yorumlar</h3>

                <!-- AJAX başarı / hata mesajı -->
                <div id="ajaxMesaj" class="mb-3"></div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Kullanıcı</th>
                                <th>Rol</th>
                                <th>Kitap</th>
                                <th>Yorum</th>
                                <th>Puan</th>
                                <th>Tarih</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($yorumlar as $yrm) { ?>
                                <tr id="satir-<?php echo $yrm["id"]; ?>">
                                    <td><?php echo $yrm["id"]; ?></td>
                                    <td><?php echo htmlspecialchars($yrm["kullanici_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php
                                        if ($yrm["rol_id"] == 1) {
                                            echo '<span class="badge bg-danger">Admin</span>';
                                        } elseif ($yrm["rol_id"] == 3) {
                                            echo '<span class="badge bg-warning text-dark">Eleştirmen</span>';
                                        } else {
                                            echo '<span class="badge bg-secondary">Kullanıcı</span>';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($yrm["kitap_adi"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($yrm["yorum"], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($yrm["puan"], ENT_QUOTES, 'UTF-8'); ?>/5</td>
                                    <td><?php echo htmlspecialchars($yrm["tarih"], ENT_QUOTES, 'UTF-8'); ?></td>

                                    <td id="durum-<?php echo $yrm["id"]; ?>">
                                        <?php if ($yrm["durum"] == 1) { ?>
                                            <span class="badge bg-success">Onaylı</span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">Bekliyor</span>
                                        <?php } ?>
                                    </td>

                                    <td id="islem-<?php echo $yrm["id"]; ?>">
                                        <?php if ($yrm["durum"] == 0) { ?>
                                            <button type="button"
                                                    class="btn btn-success btn-sm"
                                                    onclick="yorumDurumDegistir(<?php echo $yrm['id']; ?>, 'onayla')">
                                                Onayla
                                            </button>
                                        <?php } else { ?>
                                            <button type="button"
                                                    class="btn btn-warning btn-sm"
                                                    onclick="yorumDurumDegistir(<?php echo $yrm['id']; ?>, 'pasif')">
                                                Pasif Yap
                                            </button>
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

<script>
function yorumDurumDegistir(id, islem) {
    var formData = new FormData();
    formData.append("id", id);
    formData.append("islem", islem);

    fetch("yorum_durum_ajax.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.text();
    })
    .then(function(text) {
        console.log("AJAX cevabı:", text);

        var data = JSON.parse(text);
        var durumAlani = document.getElementById("durum-" + id);
        var islemAlani = document.getElementById("islem-" + id);
        var mesajAlani = document.getElementById("ajaxMesaj");

        if (data.success) {
            if (data.yeni_durum == 1) {
                durumAlani.innerHTML = '<span class="badge bg-success">Onaylı</span>';
                islemAlani.innerHTML = '<button type="button" class="btn btn-warning btn-sm" onclick="yorumDurumDegistir(' + id + ', \'pasif\')">Pasif Yap</button>';
                mesajAlani.innerHTML = '<div class="alert alert-success">Yorum başarıyla onaylandı.</div>';
            } else {
                durumAlani.innerHTML = '<span class="badge bg-danger">Bekliyor</span>';
                islemAlani.innerHTML = '<button type="button" class="btn btn-success btn-sm" onclick="yorumDurumDegistir(' + id + ', \'onayla\')">Onayla</button>';
                mesajAlani.innerHTML = '<div class="alert alert-warning">Yorum pasif duruma alındı.</div>';
            }

            // Sayfanın üstüne kaydır ki mesaj görünsün
            window.scrollTo({ top: 0, behavior: "smooth" });

        } else {
            mesajAlani.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    })
    .catch(function(error) {
        document.getElementById("ajaxMesaj").innerHTML =
            '<div class="alert alert-danger">AJAX isteği sırasında hata oluştu.</div>';
        window.scrollTo({ top: 0, behavior: "smooth" });
        console.log(error);
    });
}
</script>

</body>
</html>