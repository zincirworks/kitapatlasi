<?php
// Hata gösterimi


try {
    // PDO ile veritabanın bağlanıyoruz
    $baglan = new PDO(
        "mysql:host=127.0.0.1;port=3307;dbname=kitap_atlasi;charset=utf8mb4",
        "root",
        "usbw"
    );

    
    $baglan->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $baglan->exec("SET NAMES utf8mb4");
    $baglan->exec("SET CHARACTER SET utf8mb4");
    $baglan->exec("SET SESSION collation_connection = 'utf8mb4_general_ci'");

} catch (PDOException $e) {
    die("Bağlantı hatası: " . $e->getMessage());
}
?>