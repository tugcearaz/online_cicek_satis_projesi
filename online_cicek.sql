SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `online_cicek`
--

-- Veritabanını oluştur (eğer yoksa) ve kullan
CREATE DATABASE IF NOT EXISTS `online_cicek` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `online_cicek`;

-- --------------------------------------------------------

--
-- Tabloların yapısı
--

-- 1. MUSTERILER Tablosu
CREATE TABLE `MUSTERILER` (
    `musteri_id` INT PRIMARY KEY AUTO_INCREMENT,
    `ad` VARCHAR(50) NOT NULL,
    `soyad` VARCHAR(50) NOT NULL,
    `e_posta` VARCHAR(100) UNIQUE NOT NULL,
    `telefon` VARCHAR(15),
    `adres` VARCHAR(255),
    `sifre` VARCHAR(255) NOT NULL, -- PHP password_hash() çıktısını saklamak için
    `kayit_tarihi` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. KATEGORILER Tablosu
CREATE TABLE `KATEGORILER` (
    `kategori_id` INT PRIMARY KEY AUTO_INCREMENT,
    `kategori_adi` VARCHAR(100) UNIQUE NOT NULL,
    `aciklama` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. URUNLER Tablosu
CREATE TABLE `URUNLER` (
    `urun_id` INT PRIMARY KEY AUTO_INCREMENT,
    `kategori_id` INT NOT NULL,
    `urun_adi` VARCHAR(150) NOT NULL,
    `aciklama` TEXT,
    `fiyat` DECIMAL(10, 2) NOT NULL CHECK (`fiyat` >= 0),
    `stok_miktari` INT NOT NULL CHECK (`stok_miktari` >= 0),
    `resim_url` VARCHAR(255),
    FOREIGN KEY (`kategori_id`) REFERENCES `KATEGORILER`(`kategori_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. SIPARISLER Tablosu
CREATE TABLE `SIPARISLER` (
    `siparis_id` INT PRIMARY KEY AUTO_INCREMENT,
    `musteri_id` INT NOT NULL,
    `siparis_tarihi` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `teslimat_adresi` VARCHAR(255) NOT NULL,
    `teslimat_tarihi` DATE,
    `teslimat_saati` TIME,
    `teslimat_notu` TEXT,
    `toplam_tutar` DECIMAL(10, 2) NOT NULL CHECK (`toplam_tutar` >= 0),
    `siparis_durumu` VARCHAR(50) NOT NULL DEFAULT 'Beklemede',
    FOREIGN KEY (`musteri_id`) REFERENCES `MUSTERILER`(`musteri_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. SIPARIS_DETAYLARI Tablosu
CREATE TABLE `SIPARIS_DETAYLARI` (
    `siparis_detay_id` INT PRIMARY KEY AUTO_INCREMENT,
    `siparis_id` INT NOT NULL,
    `urun_id` INT NOT NULL,
    `adet` INT NOT NULL CHECK (`adet` > 0),
    `birim_fiyat` DECIMAL(10, 2) NOT NULL CHECK (`birim_fiyat` >= 0),
    `alt_toplam` DECIMAL(10, 2) NOT NULL CHECK (`alt_toplam` >= 0),
    FOREIGN KEY (`siparis_id`) REFERENCES `SIPARISLER`(`siparis_id`) ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (`urun_id`) REFERENCES `URUNLER`(`urun_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. ODEMELER Tablosu
CREATE TABLE `ODEMELER` (
    `odeme_id` INT PRIMARY KEY AUTO_INCREMENT,
    `siparis_id` INT UNIQUE NOT NULL, -- UNIQUE kısıtı One-to-One ilişki için
    `odeme_tarihi` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `odeme_miktari` DECIMAL(10, 2) NOT NULL CHECK (`odeme_miktari` >= 0),
    `odeme_sekli` VARCHAR(50) NOT NULL,
    `odeme_durumu` VARCHAR(50) NOT NULL DEFAULT 'Beklemede',
    `referans_no` VARCHAR(100) UNIQUE,
    FOREIGN KEY (`siparis_id`) REFERENCES `SIPARISLER`(`siparis_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. KUPONLAR Tablosu
CREATE TABLE `KUPONLAR` (
    `kupon_id` INT PRIMARY KEY AUTO_INCREMENT,
    `kupon_kodu` VARCHAR(50) UNIQUE NOT NULL,
    `indirim_orani` DECIMAL(5, 2) NOT NULL CHECK (`indirim_orani` > 0 AND `indirim_orani` <= 100),
    `min_siparis_tutari` DECIMAL(10, 2) DEFAULT 0.00 CHECK (`min_siparis_tutari` >= 0),
    `baslangic_tarihi` DATETIME NOT NULL,
    `bitis_tarihi` DATETIME NOT NULL,
    `kullanim_sayisi` INT DEFAULT 0 CHECK (`kullanim_sayisi` >= 0),
    `maks_kullanim` INT,
    `aktif_mi` BOOLEAN DEFAULT TRUE,
    CHECK (`bitis_tarihi` >= `baslangic_tarihi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. MUSTERI_KUPONLARI Tablosu
CREATE TABLE `MUSTERI_KUPONLARI` (
    `musteri_kupon_id` INT PRIMARY KEY AUTO_INCREMENT,
    `musteri_id` INT NOT NULL,
    `kupon_id` INT NOT NULL,
    `kullanim_tarihi` DATETIME,
    `kullanildi_mi` BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (`musteri_id`) REFERENCES `MUSTERILER`(`musteri_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (`kupon_id`) REFERENCES `KUPONLAR`(`kupon_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE (`musteri_id`, `kupon_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. ILETISIMMESAJLARI Tablosu
CREATE TABLE `ILETISIMMESAJLARI` (
  `mesaj_id` INT PRIMARY KEY AUTO_INCREMENT,
  `ad_soyad` VARCHAR(100) NOT NULL,
  `e_posta` VARCHAR(100) NOT NULL,
  `telefon` VARCHAR(20) DEFAULT NULL,
  `konu` VARCHAR(255) DEFAULT NULL,
  `mesaj` TEXT NOT NULL,
  `gonderim_tarihi` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. URUNLOG Tablosu
CREATE TABLE `URUNLOG` (
  `log_id` INT PRIMARY KEY AUTO_INCREMENT,
  `urun_id` INT,
  `islem_turu` VARCHAR(50), -- 'SILINDI', 'FIYAT_GUNCELENDI', 'STOK_AZALTILDI', 'STOK_ARTTIRILDI'
  `eski_deger` TEXT,
  `yeni_deger` TEXT,
  `islem_tarihi` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`urun_id`) REFERENCES `URUNLER`(`urun_id`) ON UPDATE CASCADE ON DELETE SET NULL -- Ürün silinse bile log kalır
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. YONETICILER Tablosu
CREATE TABLE `YONETICILER` (
  `yonetici_id` INT PRIMARY KEY AUTO_INCREMENT,
  `kullanici_adi` VARCHAR(50) NOT NULL UNIQUE,
  `sifre_hash` VARCHAR(255) NOT NULL, -- Hashlenmiş şifreler için
  `ad` VARCHAR(50) NOT NULL,
  `soyad` VARCHAR(50) NOT NULL,
  `e_posta` VARCHAR(100) UNIQUE,
  `rol` VARCHAR(50) NOT NULL DEFAULT 'Calisan' -- 'Admin', 'Calisan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tetikleyiciler
--

DELIMITER $$

-- 1. Tetikleyici: Sipariş Detayı Eklendiğinde Ürün Stok Miktarını Azaltma
CREATE TRIGGER `TR_SiparisDetayEklendigindeStokAzalt`
AFTER INSERT ON `SIPARIS_DETAYLARI`
FOR EACH ROW
BEGIN
    UPDATE `URUNLER`
    SET `stok_miktari` = `stok_miktari` - NEW.`adet`
    WHERE `urun_id` = NEW.`urun_id`;

    INSERT INTO `URUNLOG` (`urun_id`, `islem_turu`, `eski_deger`, `yeni_deger`, `islem_tarihi`)
    VALUES (NEW.`urun_id`, 'STOK_AZALTILDI', (SELECT `stok_miktari` + NEW.`adet` FROM `URUNLER` WHERE `urun_id` = NEW.`urun_id`), (SELECT `stok_miktari` FROM `URUNLER` WHERE `urun_id` = NEW.`urun_id`), CURRENT_TIMESTAMP);
END$$

-- 2. Tetikleyici: Sipariş Durumu "Teslim Edildi" Olduğunda Ödeme Durumunu "Başarılı" Olarak Güncelleme
CREATE TRIGGER `TR_SiparisTeslimEdildigindeOdemeBasarili`
AFTER UPDATE ON `SIPARISLER`
FOR EACH ROW
BEGIN
    IF NEW.`siparis_durumu` = 'Teslim Edildi' AND OLD.`siparis_durumu` != 'Teslim Edildi' THEN
        UPDATE `ODEMELER`
        SET `odeme_durumu` = 'Başarılı'
        WHERE `siparis_id` = NEW.`siparis_id`;
    END IF;
END$$

-- 3. Tetikleyici: Kupon Kullanıldığında Kuponun kullanım_sayısını Artırma
CREATE TRIGGER `TR_MusteriKuponKullanildi`
AFTER INSERT ON `MUSTERI_KUPONLARI`
FOR EACH ROW
BEGIN
    IF NEW.`kullanildi_mi` = TRUE THEN
        UPDATE `KUPONLAR`
        SET `kullanim_sayisi` = `kullanim_sayisi` + 1
        WHERE `kupon_id` = NEW.`kupon_id`;
    END IF;
END$$

-- 4. Tetikleyici: Ürün Fiyatı Güncellendiğinde Loglama
CREATE TRIGGER `TR_AfterUpdateUrunFiyat`
AFTER UPDATE ON `URUNLER`
FOR EACH ROW
BEGIN
    IF OLD.`fiyat` <> NEW.`fiyat` THEN
        INSERT INTO `URUNLOG` (`urun_id`, `islem_turu`, `eski_deger`, `yeni_deger`, `islem_tarihi`)
        VALUES (NEW.`urun_id`, 'FIYAT_GUNCELENDI', OLD.`fiyat`, NEW.`fiyat`, CURRENT_TIMESTAMP);
    END IF;
END$$

-- 5. Tetikleyici: Ürün Silindiğinde Loglama
CREATE TRIGGER `TR_BeforeDeleteUrun`
BEFORE DELETE ON `URUNLER`
FOR EACH ROW
BEGIN
    INSERT INTO `URUNLOG` (`urun_id`, `islem_turu`, `eski_deger`, `yeni_deger`, `islem_tarihi`)
    VALUES (OLD.`urun_id`, 'SILINDI', CONCAT('Ad: ', OLD.`urun_adi`, ', Fiyat: ', OLD.`fiyat`, ', Stok: ', OLD.`stok_miktari`), 'NULL', CURRENT_TIMESTAMP);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Yordamlar (Stored Procedures)
--

DELIMITER $$

-- VERİ GİRİŞİ (INSERT) YORDAMLARI
CREATE PROCEDURE `SP_MusteriEkle` (
    IN `p_ad` VARCHAR(50),
    IN `p_soyad` VARCHAR(50),
    IN `p_e_posta` VARCHAR(100),
    IN `p_telefon` VARCHAR(15),
    IN `p_adres` VARCHAR(255),
    IN `p_sifre` VARCHAR(255)
)
BEGIN
    INSERT INTO `MUSTERILER` (`ad`, `soyad`, `e_posta`, `telefon`, `adres`, `sifre`, `kayit_tarihi`)
    VALUES (p_ad, p_soyad, p_e_posta, p_telefon, p_adres, p_sifre, CURRENT_TIMESTAMP);
END$$

CREATE PROCEDURE `SP_KategoriEkle` (
    IN `p_kategori_adi` VARCHAR(100),
    IN `p_aciklama` TEXT
)
BEGIN
    INSERT INTO `KATEGORILER` (`kategori_adi`, `aciklama`)
    VALUES (p_kategori_adi, p_aciklama);
END$$

CREATE PROCEDURE `SP_UrunEkle` (
    IN `p_kategori_id` INT,
    IN `p_urun_adi` VARCHAR(150),
    IN `p_aciklama` TEXT,
    IN `p_fiyat` DECIMAL(10, 2),
    IN `p_stok_miktari` INT,
    IN `p_resim_url` VARCHAR(255)
)
BEGIN
    INSERT INTO `URUNLER` (`kategori_id`, `urun_adi`, `aciklama`, `fiyat`, `stok_miktari`, `resim_url`)
    VALUES (p_kategori_id, p_urun_adi, p_aciklama, p_fiyat, p_stok_miktari, p_resim_url);
END$$

-- Transaction içeren Sipariş Oluşturma Yordamı
CREATE PROCEDURE `SP_SiparisOlustur` (
    IN `p_musteri_id` INT,
    IN `p_teslimat_adresi` VARCHAR(255),
    IN `p_teslimat_tarihi` DATE,
    IN `p_teslimat_saati` TIME,
    IN `p_teslimat_notu` TEXT,
    IN `p_urun_listesi` JSON
)
BEGIN
    DECLARE v_siparis_id INT;
    DECLARE v_toplam_tutar DECIMAL(10, 2) DEFAULT 0.00;
    DECLARE i INT DEFAULT 0;
    DECLARE v_urun_id INT;
    DECLARE v_adet INT;
    DECLARE v_birim_fiyat DECIMAL(10, 2);
    DECLARE v_current_stock INT;

    START TRANSACTION;

    INSERT INTO `SIPARISLER` (`musteri_id`, `siparis_tarihi`, `teslimat_adresi`, `teslimat_tarihi`, `teslimat_saati`, `teslimat_notu`, `toplam_tutar`, `siparis_durumu`)
    VALUES (p_musteri_id, CURRENT_TIMESTAMP, p_teslimat_adresi, p_teslimat_tarihi, p_teslimat_saati, p_teslimat_notu, 0, 'Beklemede');

    SET v_siparis_id = LAST_INSERT_ID();

    WHILE i < JSON_LENGTH(p_urun_listesi) DO
        SET v_urun_id = JSON_UNQUOTE(JSON_EXTRACT(p_urun_listesi, CONCAT('$[', i, '].urun_id')));
        SET v_adet = JSON_UNQUOTE(JSON_EXTRACT(p_urun_listesi, CONCAT('$[', i, '].adet')));

        SELECT `fiyat`, `stok_miktari` INTO v_birim_fiyat, v_current_stock FROM `URUNLER` WHERE `urun_id` = v_urun_id;

        IF v_birim_fiyat IS NULL THEN
            ROLLBACK;
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ürün bulunamadı!';
        END IF;

        IF v_current_stock < v_adet THEN
            ROLLBACK;
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok yetersiz!';
        END IF;

        INSERT INTO `SIPARIS_DETAYLARI` (`siparis_id`, `urun_id`, `adet`, `birim_fiyat`, `alt_toplam`)
        VALUES (v_siparis_id, v_urun_id, v_adet, v_birim_fiyat, v_adet * v_birim_fiyat);

        SET v_toplam_tutar = v_toplam_tutar + (v_adet * v_birim_fiyat);
        SET i = i + 1;
    END WHILE;

    UPDATE `SIPARISLER` SET `toplam_tutar` = v_toplam_tutar WHERE `siparis_id` = v_siparis_id;

    COMMIT;
END$$

CREATE PROCEDURE `SP_OdemeEkle` (
    IN `p_siparis_id` INT,
    IN `p_odeme_miktari` DECIMAL(10, 2),
    IN `p_odeme_sekli` VARCHAR(50),
    IN `p_odeme_durumu` VARCHAR(50),
    IN `p_referans_no` VARCHAR(100)
)
BEGIN
    INSERT INTO `ODEMELER` (`siparis_id`, `odeme_tarihi`, `odeme_miktari`, `odeme_sekli`, `odeme_durumu`, `referans_no`)
    VALUES (p_siparis_id, CURRENT_TIMESTAMP, p_odeme_miktari, p_odeme_sekli, p_odeme_durumu, p_referans_no);
END$$

CREATE PROCEDURE `SP_KuponEkle` (
    IN `p_kupon_kodu` VARCHAR(50),
    IN `p_indirim_orani` DECIMAL(5, 2),
    IN `p_min_siparis_tutari` DECIMAL(10, 2),
    IN `p_baslangic_tarihi` DATETIME,
    IN `p_bitis_tarihi` DATETIME,
    IN `p_maks_kullanim` INT,
    IN `p_aktif_mi` BOOLEAN
)
BEGIN
    INSERT INTO `KUPONLAR` (`kupon_kodu`, `indirim_orani`, `min_siparis_tutari`, `baslangic_tarihi`, `bitis_tarihi`, `maks_kullanim`, `aktif_mi`, `kullanim_sayisi`)
    VALUES (p_kupon_kodu, p_indirim_orani, p_min_siparis_tutari, p_baslangic_tarihi, p_bitis_tarihi, p_maks_kullanim, p_aktif_mi, 0);
END$$

CREATE PROCEDURE `SP_MusteriKuponKullan` (
    IN `p_musteri_id` INT,
    IN `p_kupon_id` INT
)
BEGIN
    INSERT INTO `MUSTERI_KUPONLARI` (`musteri_id`, `kupon_id`, `kullanim_tarihi`, `kullanildi_mi`)
    VALUES (p_musteri_id, p_kupon_id, CURRENT_TIMESTAMP, TRUE);

    UPDATE `KUPONLAR`
    SET `kullanim_sayisi` = `kullanim_sayisi` + 1
    WHERE `kupon_id` = p_kupon_id;
END$$

CREATE PROCEDURE `SP_YoneticiEkle` (
    IN `p_kullanici_adi` VARCHAR(50),
    IN `p_sifre_hash` VARCHAR(255),
    IN `p_ad` VARCHAR(50),
    IN `p_soyad` VARCHAR(50),
    IN `p_e_posta` VARCHAR(100),
    IN `p_rol` VARCHAR(50)
)
BEGIN
    INSERT INTO `YONETICILER` (`kullanici_adi`, `sifre_hash`, `ad`, `soyad`, `e_posta`, `rol`)
    VALUES (p_kullanici_adi, p_sifre_hash, p_ad, p_soyad, p_e_posta, p_rol);
END$$

CREATE PROCEDURE `SP_IletisimMesajiEkle` (
    IN `p_ad_soyad` VARCHAR(100),
    IN `p_e_posta` VARCHAR(100),
    IN `p_telefon` VARCHAR(20),
    IN `p_konu` VARCHAR(255),
    IN `p_mesaj` TEXT
)
BEGIN
    INSERT INTO `ILETISIMMESAJLARI` (`ad_soyad`, `e_posta`, `telefon`, `konu`, `mesaj`, `gonderim_tarihi`)
    VALUES (p_ad_soyad, p_e_posta, p_telefon, p_konu, p_mesaj, CURRENT_TIMESTAMP);
END$$

-- GÜNCELLEME (UPDATE) YORDAMLARI
CREATE PROCEDURE `SP_MusteriGuncelle` (
    IN `p_musteri_id` INT,
    IN `p_ad` VARCHAR(50),
    IN `p_soyad` VARCHAR(50),
    IN `p_e_posta` VARCHAR(100),
    IN `p_telefon` VARCHAR(15),
    IN `p_adres` VARCHAR(255),
    IN `p_sifre` VARCHAR(255)
)
BEGIN
    UPDATE `MUSTERILER`
    SET `ad` = p_ad,
        `soyad` = p_soyad,
        `e_posta` = p_e_posta,
        `telefon` = p_telefon,
        `adres` = p_adres,
        `sifre` = p_sifre
    WHERE `musteri_id` = p_musteri_id;
END$$

CREATE PROCEDURE `SP_KategoriGuncelle` (
    IN `p_kategori_id` INT,
    IN `p_yeni_kategori_adi` VARCHAR(100),
    IN `p_yeni_aciklama` TEXT
)
BEGIN
    UPDATE `KATEGORILER`
    SET `kategori_adi` = p_yeni_kategori_adi,
        `aciklama` = p_yeni_aciklama
    WHERE `kategori_id` = p_kategori_id;
END$$

CREATE PROCEDURE `SP_UrunGuncelle` (
    IN `p_urun_id` INT,
    IN `p_kategori_id` INT,
    IN `p_urun_adi` VARCHAR(150),
    IN `p_aciklama` TEXT,
    IN `p_fiyat` DECIMAL(10, 2),
    IN `p_stok_miktari` INT,
    IN `p_resim_url` VARCHAR(255)
)
BEGIN
    UPDATE `URUNLER`
    SET
        `kategori_id` = p_kategori_id,
        `urun_adi` = p_urun_adi,
        `aciklama` = p_aciklama,
        `fiyat` = p_fiyat,
        `stok_miktari` = p_stok_miktari,
        `resim_url` = p_resim_url
    WHERE `urun_id` = p_urun_id;
END$$

CREATE PROCEDURE `SP_UrunStokGuncelle` (
    IN `p_urun_id` INT,
    IN `p_yeni_stok_miktari` INT
)
BEGIN
    UPDATE `URUNLER`
    SET `stok_miktari` = p_yeni_stok_miktari
    WHERE `urun_id` = p_urun_id;
END$$

CREATE PROCEDURE `SP_SiparisDurumGuncelle` (
    IN `p_siparis_id` INT,
    IN `p_yeni_durum` VARCHAR(50)
)
BEGIN
    UPDATE `SIPARISLER`
    SET `siparis_durumu` = p_yeni_durum
    WHERE `siparis_id` = p_siparis_id;
END$$

CREATE PROCEDURE `SP_OdemeDurumGuncelle` (
    IN `p_odeme_id` INT,
    IN `p_yeni_durum` VARCHAR(50)
)
BEGIN
    UPDATE `ODEMELER`
    SET `odeme_durumu` = p_yeni_durum
    WHERE `odeme_id` = p_odeme_id;
END$$

CREATE PROCEDURE `SP_KuponGuncelle` (
    IN `p_kupon_id` INT,
    IN `p_kupon_kodu` VARCHAR(50),
    IN `p_indirim_orani` DECIMAL(5, 2),
    IN `p_min_siparis_tutari` DECIMAL(10, 2),
    IN `p_baslangic_tarihi` DATETIME,
    IN `p_bitis_tarihi` DATETIME,
    IN `p_maks_kullanim` INT,
    IN `p_aktif_mi` BOOLEAN
)
BEGIN
    UPDATE `KUPONLAR`
    SET
        `kupon_kodu` = p_kupon_kodu,
        `indirim_orani` = p_indirim_orani,
        `min_siparis_tutari` = p_min_siparis_tutari,
        `baslangic_tarihi` = p_baslangic_tarihi,
        `bitis_tarihi` = p_bitis_tarihi,
        `maks_kullanim` = p_maks_kullanim,
        `aktif_mi` = p_aktif_mi
    WHERE `kupon_id` = p_kupon_id;
END$$

CREATE PROCEDURE `SP_YoneticiGuncelle` (
    IN `p_yonetici_id` INT,
    IN `p_kullanici_adi` VARCHAR(50),
    IN `p_sifre_hash` VARCHAR(255),
    IN `p_ad` VARCHAR(50),
    IN `p_soyad` VARCHAR(50),
    IN `p_e_posta` VARCHAR(100),
    IN `p_rol` VARCHAR(50)
)
BEGIN
    UPDATE `YONETICILER`
    SET
        `kullanici_adi` = p_kullanici_adi,
        `sifre_hash` = p_sifre_hash,
        `ad` = p_ad,
        `soyad` = p_soyad,
        `e_posta` = p_e_posta,
        `rol` = p_rol
    WHERE `yonetici_id` = p_yonetici_id;
END$$

-- SORGULAMA (SELECT) YORDAMLARI
CREATE PROCEDURE `SP_TumMusterileriGetir`()
BEGIN
    SELECT `musteri_id`, `ad`, `soyad`, `e_posta`, `telefon`, `adres`, `kayit_tarihi` FROM `MUSTERILER`;
END$$

CREATE PROCEDURE `SP_MusteriGetirByID` (
    IN `p_musteri_id` INT
)
BEGIN
    SELECT `musteri_id`, `ad`, `soyad`, `e_posta`, `telefon`, `adres`, `kayit_tarihi` FROM `MUSTERILER`
    WHERE `musteri_id` = p_musteri_id;
END$$

CREATE PROCEDURE `SP_MusteriGetirByEposta` (
    IN `p_e_posta` VARCHAR(100)
)
BEGIN
    SELECT `musteri_id`, `ad`, `soyad`, `e_posta`, `sifre` FROM `MUSTERILER`
    WHERE `e_posta` = p_e_posta;
END$$

CREATE PROCEDURE `SP_MusteriSiparisleriniGetir` (
    IN `p_musteri_id` INT
)
BEGIN
    SELECT
        s.`siparis_id`,
        s.`siparis_tarihi`,
        s.`teslimat_adresi`,
        s.`toplam_tutar`,
        s.`siparis_durumu`
    FROM `SIPARISLER` s
    WHERE s.`musteri_id` = p_musteri_id
    ORDER BY s.`siparis_tarihi` DESC;
END$$

CREATE PROCEDURE `SP_SiparisDetaylariniGetir` (
    IN `p_siparis_id` INT
)
BEGIN
    SELECT
        sd.`siparis_detay_id`,
        u.`urun_adi`,
        sd.`adet`,
        sd.`birim_fiyat`,
        sd.`alt_toplam`
    FROM `SIPARIS_DETAYLARI` sd
    JOIN `URUNLER` u ON sd.`urun_id` = u.`urun_id`
    WHERE sd.`siparis_id` = p_siparis_id;
END$$

CREATE PROCEDURE `SP_TumUrunleriGetir`()
BEGIN
    SELECT `urun_id`, `kategori_id`, `urun_adi`, `aciklama`, `fiyat`, `stok_miktari`, `resim_url` FROM `URUNLER`;
END$$

CREATE PROCEDURE `SP_UrunleriGetirByKategori` (
    IN `p_kategori_id` INT
)
BEGIN
    SELECT `urun_id`, `kategori_id`, `urun_adi`, `aciklama`, `fiyat`, `stok_miktari`, `resim_url`
    FROM `URUNLER`
    WHERE `kategori_id` = p_kategori_id;
END$$

CREATE PROCEDURE `SP_UrunGetirById` (
    IN `p_urun_id` INT
)
BEGIN
    SELECT * FROM `URUNLER` WHERE `urun_id` = p_urun_id;
END$$


CREATE PROCEDURE `SP_AktifKuponlariGetir`()
BEGIN
    SELECT `kupon_kodu`, `indirim_orani`, `min_siparis_tutari`, `baslangic_tarihi`, `bitis_tarihi`
    FROM `KUPONLAR`
    WHERE `aktif_mi` = TRUE AND `bitis_tarihi` >= CURRENT_TIMESTAMP;
END$$

CREATE PROCEDURE `SP_TumKategorileriGetir`()
BEGIN
    SELECT `kategori_id`, `kategori_adi`, `aciklama` FROM `KATEGORILER`;
END$$

CREATE PROCEDURE `SP_YoneticiGetirByKullaniciAdi` (
    IN `p_kullanici_adi` VARCHAR(50)
)
BEGIN
    SELECT `yonetici_id`, `kullanici_adi`, `sifre_hash`, `ad`, `soyad`, `e_posta`, `rol` FROM `YONETICILER` WHERE `kullanici_adi` = p_kullanici_adi;
END$$

CREATE PROCEDURE `SP_TumIletisimMesajlariniGetir`()
BEGIN
    SELECT `mesaj_id`, `ad_soyad`, `e_posta`, `telefon`, `konu`, `mesaj`, `gonderim_tarihi` FROM `ILETISIMMESAJLARI`;
END$$

CREATE PROCEDURE `SP_GetOdemeById` (
    IN `p_odeme_id` INT
)
BEGIN
    SELECT * FROM `ODEMELER` WHERE `odeme_id` = p_odeme_id;
END$$

CREATE PROCEDURE `SP_GetOdemeBySiparisID` (
    IN `p_siparis_id` INT
)
BEGIN
    SELECT * FROM `ODEMELER` WHERE `siparis_id` = p_siparis_id;
END$$

CREATE PROCEDURE `SP_GetKuponByKuponKodu` (
    IN `p_kupon_kodu` VARCHAR(50)
)
BEGIN
    SELECT * FROM `KUPONLAR` WHERE `kupon_kodu` = p_kupon_kodu;
END$$

-- SİLME (DELETE) YORDAMLARI
CREATE PROCEDURE `SP_MusteriSil` (
    IN `p_musteri_id` INT
)
BEGIN
    DELETE FROM `MUSTERILER`
    WHERE `musteri_id` = p_musteri_id;
END$$

CREATE PROCEDURE `SP_UrunSil` (
    IN `p_urun_id` INT
)
BEGIN
    DELETE FROM `URUNLER`
    WHERE `urun_id` = p_urun_id;
END$$

CREATE PROCEDURE `SP_KategoriSil` (
    IN `p_kategori_id` INT
)
BEGIN
    DELETE FROM `KATEGORILER`
    WHERE `kategori_id` = p_kategori_id;
END$$

CREATE PROCEDURE `SP_SiparisSil` (
    IN `p_siparis_id` INT
)
BEGIN
    DELETE FROM `SIPARISLER`
    WHERE `siparis_id` = p_siparis_id;
END$$

CREATE PROCEDURE `SP_SiparisDetaySil` (
    IN `p_siparis_detay_id` INT
)
BEGIN
    DELETE FROM `SIPARIS_DETAYLARI`
    WHERE `siparis_detay_id` = p_siparis_detay_id;
END$$

CREATE PROCEDURE `SP_OdemeSil` (
    IN `p_odeme_id` INT
)
BEGIN
    DELETE FROM `ODEMELER`
    WHERE `odeme_id` = p_odeme_id;
END$$

CREATE PROCEDURE `SP_KuponSil` (
    IN `p_kupon_id` INT
)
BEGIN
    DELETE FROM `KUPONLAR`
    WHERE `kupon_id` = p_kupon_id;
END$$

CREATE PROCEDURE `SP_MusteriKuponSil` (
    IN `p_musteri_kupon_id` INT
)
BEGIN
    DELETE FROM `MUSTERI_KUPONLARI`
    WHERE `musteri_kupon_id` = p_musteri_kupon_id;
END$$

CREATE PROCEDURE `SP_IletisimMesajiSil` (
    IN `p_mesaj_id` INT
)
BEGIN
    DELETE FROM `ILETISIMMESAJLARI`
    WHERE `mesaj_id` = p_mesaj_id;
END$$

CREATE PROCEDURE `SP_YoneticiSil` (
    IN `p_yonetici_id` INT
)
BEGIN
    DELETE FROM `YONETICILER`
    WHERE `yonetici_id` = p_yonetici_id;
END$$

DELIMITER ;