<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

header('Content-Type: application/json'); // JSON yanıtı döndüreceğiz
$response = ['success' => false, 'message' => '']; // Varsayılan yanıt

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun_id = filter_input(INPUT_POST, 'urun_id', FILTER_SANITIZE_NUMBER_INT);

    if (!$urun_id) {
        $response['message'] = "Geçersiz ürün bilgisi.";
        echo json_encode($response);
        exit();
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $temp_cart = [];
    $item_removed = false;
    // Sepetten belirtilen ürünü filtreleyerek yeni bir sepet oluştur
    foreach ($_SESSION['cart'] as $item) {
        if ($item['urun_id'] != $urun_id) {
            $temp_cart[] = $item;
        } else {
            $item_removed = true;
        }
    }
    $_SESSION['cart'] = $temp_cart; // Sepeti güncel diziyle değiştir

    if ($item_removed) {
        $response['success'] = true;
        $response['message'] = "Ürün sepetten kaldırıldı.";
    } else {
        $response['message'] = "Ürün sepette bulunamadı.";
    }

} else {
    $response['message'] = "Geçersiz istek metodu.";
}

echo json_encode($response);
$conn->close(); // Bağlantıyı kapat
?>