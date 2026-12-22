CREATE TABLE yazarlar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ad VARCHAR(120) NOT NULL
);
CREATE TABLE kitaplar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  yazar_id INT NOT NULL,
  ad VARCHAR(160) NOT NULL,
  yil INT NOT NULL,
  FOREIGN KEY (yazar_id) REFERENCES yazarlar(id) ON DELETE CASCADE
);
CREATE TABLE oduncler (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kitap_id INT NOT NULL,
  uye_adi VARCHAR(120) NOT NULL,
  alis_tarihi DATE NOT NULL,
  iade_tarihi DATE NULL,
  FOREIGN KEY (kitap_id) REFERENCES kitaplar(id) ON DELETE CASCADE
);
INSERT INTO yazarlar (ad) VALUES ('Sabahattin Ali'),('Yaşar Kemal'),('Oğuz Atay'),('Ahmet Hamdi Tanpınar');
INSERT INTO kitaplar (yazar_id, ad, yil) VALUES
(1,'Kürk Mantolu Madonna',1943),(1,'Kuyucaklı Yusuf',1937),(1,'İçimizdeki Şeytan',1940),
(2,'İnce Memed',1955),(2,'Yer Demir Gök Bakır',1963),(2,'Demirciler Çarşısı Cinayeti',1974),
(3,'Tutunamayanlar',1972),(3,'Tehlikeli Oyunlar',1973),
(4,'Saatleri Ayarlama Enstitüsü',1961),(4,'Huzur',1949);
INSERT INTO oduncler (kitap_id, uye_adi, alis_tarihi, iade_tarihi) VALUES
(1,'Arda Kaçmaz','2026-12-10',NULL),(4,'Sinan Timur','2026-12-12',NULL);
