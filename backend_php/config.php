<?php
// Veritabanı bağlantı bilgileri
define('DB_SERVER', 'localhost:3307'); // Genellikle XAMPP için localhost
define('DB_USERNAME', 'root');    // XAMPP MySQL varsayılan kullanıcı adı
define('DB_PASSWORD', '');        // XAMPP MySQL varsayılan şifresi (boş)
define('DB_NAME', 'online_cicek'); // Veritabanı adı

// MySQL bağlantısı oluştur
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Bağlantıyı kontrol et
if ($conn->connect_error) {
    die("Veritabanına bağlanılamadı: " . $conn->connect_error);
}

// Karakter setini ayarla (Türkçe karakterler için önemli)
$conn->set_charset("utf8mb4");

// Hata raporlama ayarları (geliştirme aşamasında yardımcı olur)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>