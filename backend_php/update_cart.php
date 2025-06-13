<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

header('Content-Type: application/json'); // JSON yanıtı döndüreceğiz
$response = ['success' => false, 'message' => '']; // Varsayılan yanıt

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun_id = filter_input(INPUT_POST, 'urun_id', FILTER_SANITIZE_NUMBER_INT);
    $adet = filter_input(INPUT_POST, 'adet', FILTER_SANITIZE_NUMBER_INT);

    if (!$urun_id || $adet === null) { // Adet 0 olabilir, bu yüzden !adet yerine === null kontrolü
        $response['message'] = "Geçersiz ürün veya miktar bilgisi.";
        echo json_encode($response);
        exit();
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $item_found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['urun_id'] == $urun_id) {
            if ($adet > 0) {
                $item['adet'] = $adet; // Miktarı güncelle
                $response['success'] = true;
                $response['message'] = "Miktar güncellendi.";
            } else {
                // Miktar 0 veya altındaysa ürünü sepetten kaldır
                // foreach döngüsünde referansla silme yapamayız, yeni dizi oluşturacağız
                $temp_cart = [];
                foreach ($_SESSION['cart'] as $cart_item) {
                    if ($cart_item['urun_id'] != $urun_id) {
                        $temp_cart[] = $cart_item;
                    }
                }
                $_SESSION['cart'] = $temp_cart;
                $response['success'] = true;
                $response['message'] = "Ürün sepetten kaldırıldı.";
            }
            $item_found = true;
            break;
        }
    }

    if (!$item_found) {
        $response['message'] = "Ürün sepette bulunamadı.";
    }

} else {
    $response['message'] = "Geçersiz istek metodu.";
}

echo json_encode($response);
$conn->close(); // Bağlantıyı kapat
?>