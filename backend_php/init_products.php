<?php
session_start();
require_once 'config.php'; // Veritabanı bağlantısını dahil et

header('Content-Type: text/html; charset=utf-8'); // HTML çıktısı için

echo "<h1>Ürün Başlatma Betiği</h1>";
echo "<p>Bu betik ürünleri veritabanına ekler. Tekrar çalıştırıldığında mevcut ürünleri atlar.</p>";

// productsData dizisi: Kategori adları ve ürün adları standardize edildi.
// Kategori adları (category alanı) artık tam olarak veritabanında olmasını istediğimiz isimlerle eşleşmeli.
// Örnek: "Doğum Günü Çiçekleri" ve "Yıldönümü Çiçekleri" olarak tekil hale getirildi.
$productsData = [
    ["name" => "2 Dal Beyaz Orkide", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/2_Dal_Beyaz_Orkide_cicegi.png", "price" => 1499.99],
    ["name" => "6 Dal Beyaz Orkide", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/6_Dal_Beyaz_Orkide_Aranjmani.png", "price" => 1799.99],
    ["name" => "2 Dal Mor Orkide", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/saksi7.png", "price" => 1499.99],
    ["name" => "Pembe Lilyum", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/saksi1.png", "price" => 1499.99],
    ["name" => "Antoryum-Flamingo Çiçeği", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/saksi2.png", "price" => 1499.99],
    ["name" => "Beyaz Lilyum", "category" => "Saksı Çiçekleri", "image" => "cicekfoto/saksi3.png", "price" => 799.99],

    ["name" => "Sarı Lale Buketi", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket1.png", "price" => 650.99],
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 1", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket2.png", "price" => 650.99], // Ürün adı düzeltildi
    ["name" => "Beyaz Papatya Çiçek Buketi", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket3.png", "price" => 599.99],
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 2", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket4.png", "price" => 399.99], // Ürün adı düzeltildi
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 3", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket5.png", "price" => 650.99], // Ürün adı düzeltildi
    ["name" => "Pembe Gerbela ve Hüsnüyusuflar", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket6.jpg", "price" => 499.99],
    ["name" => "Mor Papatya Buketi", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket7.png", "price" => 650.99],
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 4", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket8.png", "price" => 650.99], // Ürün adı düzeltildi
    ["name" => "50 Adet Gül Buketi ", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket12.png", "price" => 1650.99],
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 5", "category" => "Buket Çiçekler", "image" => "cicekfoto/buket10.png", "price" => 650.99], // Ürün adı düzeltildi
    ["name" => "Kırmızı Gerbera Çiçek Buketi - 6" , "category" => "Buket Çiçekler", "image" => "cicekfoto/buket11.png", "price" => 650.99], // Ürün adı düzeltildi
            
    ["name" => "Beyaz Papatyalar Çiçek Buketi (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/buket7.png", "price" => 599.99], // Ürün adı düzeltildi
    ["name" => "2 Dal Mor Orkide (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/saksi7.png", "price" => 1499.99], // Ürün adı düzeltildi
    ["name" => "50 Adet Gül Buketi (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/buket12.png", "price" => 1650.99], // Ürün adı düzeltildi
    ["name" => "Turuncu Kalanchoe Teraryum (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/teraryum1.png", "price" => 650.99], // Ürün adı düzeltildi
    ["name" => "Pembe Lilyum (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/saksi1.png", "price" => 1499.99], // Ürün adı düzeltildi
    ["name" => "2 Dal Beyaz Orkide (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/2_Dal_Beyaz_Orkide_cicegi.png", "price" => 1499.99], // Ürün adı düzeltildi
    ["name" => "Sarı Lale Buketi (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/buket1.png", "price" => 650.99], // Ürün adı ve kategori düzeltildi
    ["name" => "Beyaz Lilyum (Doğum Günü)", "category" => "Doğum Günü Çiçekleri", "image" => "cicekfoto/saksi3.png", "price" => 799.99], // Ürün adı düzeltildi


    ["name" => "Lila Güller ve Beyaz Gerberalar (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/Lila_Pembe_Bukette_Lila_Guller_ve_Beyaz_Gerberalar.png", "price" => 759.99], // Ürün adı düzeltildi
    ["name" => "Aşkın Gülleri Aranjmanı (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/buket12.png", "price" => 1300.99], // Ürün adı düzeltildi
    ["name" => "Pembe Lilyum (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/saksi1.png", "price" => 1499.99], // Ürün adı düzeltildi
    ["name" => "Kırmızı Gerbera Çiçek Buketi (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/buket4.png", "price" => 399.99], // Ürün adı ve kategori düzeltildi
    ["name" => "Antoryum-Flamingo Çiçeği (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/saksi2.png", "price" => 1499.99], // Ürün adı düzeltildi
    ["name" => "Sarı Lale Buketi (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/buket1.png", "price" => 650.99], // Ürün adı ve kategori düzeltildi
    ["name" => "Beyaz Lilyum (Yıldönümü)", "category" => "Yıldönümü Çiçekleri", "image" => "cicekfoto/saksi3.png", "price" => 799.99], // Ürün adı düzeltildi
];


$categoriesMap = []; // Kategori adlarını ID'lere eşlemek için
$addedProductsCount = 0;
$skippedProductsCount = 0;

// 1. Mevcut Kategorileri veritabanından çek ve bir harita oluştur
$sql_getCategories = "CALL SP_TumKategorileriGetir()";
try {
    $result = $conn->query($sql_getCategories);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categoriesMap[$row['kategori_adi']] = $row['kategori_id'];
        }
        $result->close();
        // Saklı yordam çağrısı sonrası ek sonuç setlerini temizleme
        while ($conn->more_results() && $conn->next_result()) { /* do nothing */ }
    } else {
        echo "<p style='color: red;'>Kategoriler çekilirken hata oluştu: " . $conn->error . "</p>";
    }
} catch (mysqli_sql_exception $e) {
    echo "<p style='color: red;'>Veritabanı hatası (Kategoriler çekilirken): " . $e->getMessage() . "</p>";
}


// 2. productsData'daki tüm benzersiz kategorileri veritabanına ekle (eğer yoksa)
$uniqueCategoriesInProducts = array_unique(array_column($productsData, 'category'));
foreach ($uniqueCategoriesInProducts as $categoryName) {
    if (!isset($categoriesMap[$categoryName])) {
        $sql_addCategory = "CALL SP_KategoriEkle(?, ?)";
        try {
            if ($stmt_cat = $conn->prepare($sql_addCategory)) {
                $dummy_desc = "Genel " . $categoryName . " kategorisi.";
                $stmt_cat->bind_param("ss", $categoryName, $dummy_desc);
                if ($stmt_cat->execute()) {
                    $newCategoryId = $conn->insert_id; // Yeni eklenen kategori ID'sini al
                    $categoriesMap[$categoryName] = $newCategoryId;
                    echo "<p>Kategori: '{$categoryName}' eklendi.</p>";
                } else {
                    echo "<p style='color: red;'>Kategori '{$categoryName}' eklenirken hata oluştu: " . $stmt_cat->error . "</p>";
                }
                $stmt_cat->close();
                // Saklı yordam çağrısı sonrası ek sonuç setlerini temizleme
                while ($conn->more_results() && $conn->next_result()) { /* do nothing */ }
            } else {
                echo "<p style='color: red;'>Kategori ekleme sorgusu hazırlanamadı: " . $conn->error . "</p>";
            }
        } catch (mysqli_sql_exception $e) {
            echo "<p style='color: red;'>Veritabanı hatası (Kategori eklenirken): " . $e->getMessage() . "</p>";
        }
    }
}

// 3. Ürünleri veritabanına ekle
foreach ($productsData as $product) {
    $urunAdi = $product['name'];
    $aciklama = isset($product['description']) ? $product['description'] : "Ürün açıklaması.";
    $fiyat = $product['price'];
    $stokMiktari = 50; // Varsayılan stok

    // Kategori ID'sini alırken hata kontrolü
    if (!isset($categoriesMap[$product['category']])) {
        echo "<p style='color: red;'>Hata: Ürün '{$urunAdi}' için kategori '{$product['category']}' bulunamadı veya eklenemedi. Ürün atlandı.</p>";
        $skippedProductsCount++;
        continue; // Bu ürünü atla ve bir sonraki ürüne geç
    }
    $kategoriId = $categoriesMap[$product['category']];
    $resimUrl = $product['image'];

    // Ürünün zaten ekli olup olmadığını kontrol et (ürün adı ve kategoriye göre)
    $sql_checkUrun = "SELECT urun_id FROM URUNLER WHERE urun_adi = ? AND kategori_id = ?";
    try {
        if ($stmt_check = $conn->prepare($sql_checkUrun)) {
            $stmt_check->bind_param("si", $urunAdi, $kategoriId);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows == 0) { // Ürün yoksa ekle
                $sql_addUrun = "CALL SP_UrunEkle(?, ?, ?, ?, ?, ?)";
                if ($stmt_urun = $conn->prepare($sql_addUrun)) {
                    $stmt_urun->bind_param("isdids", $kategoriId, $urunAdi, $aciklama, $fiyat, $stokMiktari, $resimUrl);
                    if ($stmt_urun->execute()) {
                        $addedProductsCount++;
                        echo "<p>Ürün: '{$urunAdi}' eklendi.</p>";
                    } else {
                        echo "<p style='color: red;'>Ürün '{$urunAdi}' eklenirken hata oluştu: " . $stmt_urun->error . "</p>";
                    }
                    $stmt_urun->close();
                    // Saklı yordam çağrısı sonrası ek sonuç setlerini temizleme
                    while ($conn->more_results() && $conn->next_result()) { /* do nothing */ }
                } else {
                    echo "<p style='color: red;'>Ürün ekleme sorgusu hazırlanamadı: " . $conn->error . "</p>";
                }
            } else {
                echo "<p>Ürün: '{$urunAdi}' zaten mevcut, atlandı.</p>";
                $skippedProductsCount++;
            }
            $stmt_check->close();
            // Saklı yordam çağrısı sonrası ek sonuç setlerini temizleme
            while ($conn->more_results() && $conn->next_result()) { /* do nothing */ }
        } else {
            echo "<p style='color: red;'>Ürün kontrol sorgusu hazırlanamadı: " . $conn->error . "</p>";
        }
    } catch (mysqli_sql_exception $e) {
        echo "<p style='color: red;'>Veritabanı hatası (Ürün eklenirken): " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Ürün Başlatma Tamamlandı!</h2>";
echo "<p>Toplam {$addedProductsCount} yeni ürün eklendi. {$skippedProductsCount} ürün atlandı (zaten mevcuttu).</p>";
echo "<p><a href='../index.php'>Ana Sayfaya Git</a></p>";

$conn->close();
?>