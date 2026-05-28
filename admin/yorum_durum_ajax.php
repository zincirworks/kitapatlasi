<?php
session_start();
include("../baglan.php");

// Sadece admin erişebilsin
if (!isset($_SESSION["rol_id"]) || $_SESSION["rol_id"] != 1) {
    echo json_encode(array(
        "success" => false,
        "message" => "Yetkisiz erişim"
    ));
    exit();
}

// JSON döneceğimiz için header ayarlıyoruz
header("Content-Type: application/json; charset=UTF-8");

// POST ile veri geldiyse işlem yap
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $islem = isset($_POST["islem"]) ? trim($_POST["islem"]) : "";

    if ($id > 0 && ($islem == "onayla" || $islem == "pasif")) {

        if ($islem == "onayla") {
            $durum = 1;
        } else {
            $durum = 0;
        }

        $sql = "UPDATE yorumlar SET durum = ? WHERE id = ?";
        $sorgu = $baglan->prepare($sql);
        $sonuc = $sorgu->execute(array($durum, $id));

        if ($sonuc) {
            echo json_encode(array(
                "success" => true,
                "id" => $id,
                "yeni_durum" => $durum
            ));
            exit();
        } else {
            echo json_encode(array(
                "success" => false,
                "message" => "Veritabanı güncelleme hatası"
            ));
            exit();
        }

    } else {
        echo json_encode(array(
            "success" => false,
            "message" => "Geçersiz veri"
        ));
        exit();
    }

} else {
    echo json_encode(array(
        "success" => false,
        "message" => "Geçersiz istek"
    ));
    exit();
}
?>