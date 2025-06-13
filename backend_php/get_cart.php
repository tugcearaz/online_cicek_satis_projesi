<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

header('Content-Type: application/json'); // JSON yanıtı döndüreceğiz

$cart_data = []; // Boş bir sepet dizisi
if (isset($_SESSION['cart'])) {
    $cart_data = $_SESSION['cart']; // Oturumdaki sepet verisini al
}

echo json_encode(['cart' => $cart_data]); // Sepet verisini JSON olarak döndür
$conn->close(); // Bağlantıyı kapat
?>