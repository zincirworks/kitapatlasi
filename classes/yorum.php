<?php

class Yorum {

    private $baglan;

    public function __construct($baglan) {
        $this->baglan = $baglan;
    }

    // Yorum ekleme (durum = 0 → admin onayı bekler)
    public function yorumEkle($kullanici_id, $kitap_id, $yorum, $puan) {

        $sql = "INSERT INTO yorumlar (kullanici_id, kitap_id, yorum, puan, durum) 
                VALUES (?, ?, ?, ?, ?)";

        $sorgu = $this->baglan->prepare($sql);

        return $sorgu->execute(array($kullanici_id, $kitap_id, $yorum, $puan, 0));
    }

    // Onaylı yorumları getir
    public function yorumlariGetir($kitap_id) {

        $sql = "SELECT yorumlar.*, kullanicilar.kullanici_adi, kullanicilar.rol_id
                FROM yorumlar
                INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id
                WHERE yorumlar.kitap_id = ? AND yorumlar.durum = 1
                ORDER BY yorumlar.id DESC";

        $sorgu = $this->baglan->prepare($sql);
        $sorgu->execute(array($kitap_id));

        return $sorgu->fetchAll(PDO::FETCH_ASSOC);
    }

    // Admin yorum durum değiştirme (onay / pasif)
    public function yorumDurumDegistir($id, $durum) {

        $sql = "UPDATE yorumlar SET durum = ? WHERE id = ?";

        $sorgu = $this->baglan->prepare($sql);

        return $sorgu->execute(array($durum, $id));
    }

}

?>