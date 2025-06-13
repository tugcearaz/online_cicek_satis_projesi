<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

// Kullanıcının giriş yapıp yapmadığını kontrol et
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION['login_error'] = "Sipariş vermek için lütfen giriş yapın.";
    header("location: ../giris.php"); // Giriş sayfasına yönlendir
    exit();
}

// POST isteği ile mi gelindiğini kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $musteri_id = $_SESSION['musteri_id']; // Giriş yapmış kullanıcının ID'si

    // Teslimat bilgilerini al (şimdilik statik/varsayılan, gerçekte formdan alınmalı)
    // Ödev için buraya bir teslimat formu ekleyebilirsiniz.
    $teslimat_adresi = "Online Sipariş Adresi: " . $_SESSION['eposta']; // Basit bir örnek
    $teslimat_tarihi = date('Y-m-d'); // Bugünün tarihi
    $teslimat_saati = date('H:i:s'); // Şu anki saat
    $teslimat_notu = "Web sitesi üzerinden otomatik sipariş.";

    // Sepetin boş olup olmadığını kontrol et
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        $_SESSION['order_status'] = "<p style='color: red;'>Sepetiniz boş olduğu için sipariş oluşturulamadı.</p>";
        header("location: ../index.php"); // Ana sayfaya yönlendir
        exit();
    }

    // Sepet içeriğini JSON formatına çevir
    // SP_SiparisOlustur'un beklediği JSON formatı: [{"urun_id": 1, "adet": 2}, {"urun_id": 3, "adet": 1}]
    $urun_listesi_for_sp = [];
    foreach ($_SESSION['cart'] as $item) {
        $urun_listesi_for_sp[] = [
            'urun_id' => intval($item['urun_id']),
            'adet' => intval($item['adet'])
        ];
    }
    $urun_listesi_json = json_encode($urun_listesi_for_sp);

    // SP_SiparisOlustur saklı yordamını çağır
    // Parametreler: p_musteri_id, p_teslimat_adresi, p_teslimat_tarihi, p_teslimat_saati, p_teslimat_notu, p_urun_listesi (JSON)
    $sql = "CALL SP_SiparisOlustur(?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("isssss", $musteri_id, $teslimat_adresi, $teslimat_tarihi, $teslimat_saati, $teslimat_notu, $urun_listesi_json);

        try {
            if ($stmt->execute()) {
                $_SESSION['cart'] = []; // Sipariş başarılıysa sepeti temizle
                $_SESSION['order_status'] = "<p style='color: green;'>Siparişiniz başarıyla oluşturuldu!</p>";
                header("location: ../index.php"); // Ana sayfaya yönlendir
                exit();
            } else {
                $_SESSION['order_status'] = "<p style='color: red;'>Sipariş oluşturulurken bir veritabanı hatası oluştu: " . $stmt->error . "</p>";
                header("location: ../index.php");
                exit();
            }
        } catch (mysqli_sql_exception $e) {
            // Saklı yordamdan gelen 'SIGNAL SQLSTATE' hatalarını yakala
            // Örneğin: 'Stok yetersiz!' veya 'Ürün bulunamadı!'
            $_SESSION['order_status'] = "<p style='color: red;'>Sipariş hatası: " . $e->getMessage() . "</p>";
            header("location: ../index.php");
            exit();
        }
        $stmt->close(); // Statement'ı kapat
    } else {
        $_SESSION['order_status'] = "<p style='color: red;'>Sipariş sorgusu hazırlanırken hata oluştu: " . $conn->error . "</p>";
        header("location: ../index.php");
        exit();
    }
} else {
    $_SESSION['order_status'] = "<p style='color: red;'>Geçersiz sipariş isteği.</p>";
    header("location: ../index.php");
    exit();
}
$conn->close(); // Bağlantıyı kapat
?>