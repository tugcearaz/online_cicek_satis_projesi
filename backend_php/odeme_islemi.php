<?php
session_start();
require_once 'config.php';

// Kullanıcının giriş yapıp yapmadığını kontrol et
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION['login_error'] = "Siparişinizi tamamlamak için lütfen giriş yapın.";
    header("location: ../giris.php");
    exit();
}

// POST isteği ile mi gelindiğini kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $musteri_id = $_SESSION['musteri_id'];

    // Formdan gelen teslimat ve ödeme bilgilerini al ve temizle
    $teslimat_adresi = trim($_POST['full_address']);
    $teslimat_tarihi = trim($_POST['delivery_date']);
    $teslimat_saati = trim($_POST['delivery_time']);
    $teslimat_notu = isset($_POST['delivery_note']) ? trim($_POST['delivery_note']) : NULL;
    $odeme_sekli = trim($_POST['payment_method']); // 'Kapida Odeme' olacak

    // Veri doğrulaması (örneğin boş alan kontrolü)
    if (empty($teslimat_adresi) || empty($teslimat_tarihi) || empty($teslimat_saati) || empty($odeme_sekli)) {
        $_SESSION['payment_error'] = "Lütfen tüm gerekli alanları doldurun.";
        header("location: ../odeme.php");
        exit();
    }

    // Sepetin boş olup olmadığını kontrol et
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        $_SESSION['order_status'] = "<p style='color: red;'>Sepetiniz boş olduğu için sipariş oluşturulamadı.</p>";
        header("location: ../index.php");
        exit();
    }

    // Sepet içeriğini JSON formatına çevir (SP_SiparisOlustur için)
    $urun_listesi_for_sp = [];
    $toplam_tutar = 0;
    foreach ($_SESSION['cart'] as $item) {
        $urun_listesi_for_sp[] = [
            'urun_id' => intval($item['urun_id']),
            'adet' => intval($item['adet'])
        ];
        $toplam_tutar += $item['fiyat'] * $item['adet'];
    }
    $urun_listesi_json = json_encode($urun_listesi_for_sp);

    // Transaction başlat (hem sipariş hem ödeme kaydı için)
    $conn->begin_transaction();

    try {
        // SP_SiparisOlustur saklı yordamını çağır
        $sql_siparis = "CALL SP_SiparisOlustur(?, ?, ?, ?, ?, ?)";
        if ($stmt_siparis = $conn->prepare($sql_siparis)) {
            $stmt_siparis->bind_param("isssss", $musteri_id, $teslimat_adresi, $teslimat_tarihi, $teslimat_saati, $teslimat_notu, $urun_listesi_json);
            if (!$stmt_siparis->execute()) {
                throw new mysqli_sql_exception("Sipariş oluşturulurken hata: " . $stmt_siparis->error);
            }
            $siparis_id = $conn->insert_id; // Yeni siparişin ID'sini al
            $stmt_siparis->close();
            while($conn->more_results() && $conn->next_result()); // Çoklu sonuç setlerini temizle
        } else {
            throw new mysqli_sql_exception("Sipariş sorgusu hazırlanamadı: " . $conn->error);
        }

        // Ödeme kaydı ekle
        $odeme_durumu = 'Beklemede'; // Kapıda ödeme olduğu için ilk başta beklemede
        $referans_no = uniqid('ODEME_'); // Benzersiz bir referans numarası oluştur

        $sql_odeme = "CALL SP_OdemeEkle(?, ?, ?, ?, ?)";
        if ($stmt_odeme = $conn->prepare($sql_odeme)) {
            $stmt_odeme->bind_param("idsss", $siparis_id, $toplam_tutar, $odeme_sekli, $odeme_durumu, $referans_no);
            if (!$stmt_odeme->execute()) {
                throw new mysqli_sql_exception("Ödeme kaydı oluşturulurken hata: " . $stmt_odeme->error);
            }
            $stmt_odeme->close();
            while($conn->more_results() && $conn->next_result()); // Çoklu sonuç setlerini temizle
        } else {
            throw new mysqli_sql_exception("Ödeme sorgusu hazırlanamadı: " . $conn->error);
        }

        $conn->commit(); // Tüm işlemler başarılıysa commit et
        $_SESSION['cart'] = []; // Sipariş ve ödeme başarılıysa sepeti temizle
        $_SESSION['order_status'] = "<p style='color: green;'>Siparişiniz başarıyla oluşturuldu! Ödeme durumu: " . htmlspecialchars($odeme_sekli) . "</p>";
        header("location: ../index.php"); // Ana sayfaya yönlendir
        exit();

    } catch (mysqli_sql_exception $e) {
        $conn->rollback(); // Hata olursa transaction'ı geri al
        $_SESSION['payment_error'] = "<p style='color: red;'>Sipariş/Ödeme hatası: " . $e->getMessage() . "</p>";
        header("location: ../odeme.php"); // Ödeme sayfasına geri yönlendir
        exit();
    }

} else {
    $_SESSION['payment_error'] = "<p style='color: red;'>Geçersiz ödeme isteği.</p>";
    header("location: ../odeme.php");
    exit();
}
$conn->close();
?>