<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

header('Content-Type: application/json'); // JSON yanıtı döndüreceğiz
$response = ['success' => false, 'message' => '']; // Varsayılan yanıt

// Sadece POST isteklerini kabul et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Gelen verileri al ve temizle
    $urun_id = filter_input(INPUT_POST, 'urun_id', FILTER_SANITIZE_NUMBER_INT);
    $urun_adi = filter_input(INPUT_POST, 'urun_adi', FILTER_SANITIZE_STRING);
    $fiyat = filter_input(INPUT_POST, 'fiyat', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $adet = filter_input(INPUT_POST, 'adet', FILTER_SANITIZE_NUMBER_INT);

    // Veri doğrulaması
    if (!$urun_id || !$urun_adi || !$fiyat || !$adet || $adet < 1) {
        $response['message'] = "Geçersiz ürün bilgileri.";
        echo json_encode($response);
        exit();
    }

    // Sepet dizisini oturumda başlat veya mevcut olanı kullan
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $item_found = false;
    // Sepette ürün zaten var mı kontrol et
    foreach ($_SESSION['cart'] as &$item) { // Referans ile döngü, böylece doğrudan güncelleyebiliriz
        if ($item['urun_id'] == $urun_id) {
            $item['adet'] += $adet; // Adeti artır
            $item_found = true;
            break;
        }
    }

    // Eğer ürün sepette yoksa, yeni ürün olarak ekle
    if (!$item_found) {
        $_SESSION['cart'][] = [
            'urun_id' => $urun_id,
            'urun_adi' => $urun_adi,
            'fiyat' => $fiyat,
            'adet' => $adet
        ];
    }

    $response['success'] = true;
    $response['message'] = $urun_adi . " sepete eklendi!";
    // İsterseniz sepetin güncel toplam eleman sayısını da döndürebilirsiniz
    // $response['cart_item_count'] = count($_SESSION['cart']);

} else {
    $response['message'] = "Geçersiz istek metodu.";
}

echo json_encode($response);
$conn->close(); // Bağlantıyı kapat
?>