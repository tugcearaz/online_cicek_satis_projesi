<?php
session_start();
require_once 'config.php';

// Form POST metoduyla gönderildi mi kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    // Alanların boş olup olmadığını kontrol et
    if (empty($ad) || empty($email) || empty($password) || empty($password_confirm)) {
        $_SESSION['register_message'] = "<p style='color: red;'>Tüm alanları doldurmanız gerekmektedir.</p>";
        header("location: ../uyeol.php");
        exit();
    }

    if ($password !== $password_confirm) {
        $_SESSION['register_message'] = "<p style='color: red;'>Hata: Şifreler eşleşmiyor.</p>";
        header("location: ../uyeol.php");
        exit();
    }

    // Şifreyi hash'le (güvenlik için çok önemli!)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Kullanıcının zaten var olup olmadığını kontrol et
    $check_sql = "SELECT musteri_id FROM MUSTERILER WHERE e_posta = ?";
    if ($stmt_check = $conn->prepare($check_sql)) {
        $stmt_check->bind_param("s", $email);
        $stmt_check->execute();
        $stmt_check->store_result();
        if ($stmt_check->num_rows > 0) {
            $_SESSION['register_message'] = "<p style='color: red;'>Hata: Bu e-posta adresi zaten kullanımda.</p>";
            $stmt_check->close();
            header("location: ../uyeol.php");
            exit();
        }
        $stmt_check->close();
    } else {
        $_SESSION['register_message'] = "<p style='color: red;'>Hata: Kullanıcı kontrol sorgusu hazırlanamadı. " . $conn->error . "</p>";
        header("location: ../uyeol.php");
        exit();
    }

    // Yeni kullanıcıyı veritabanına ekle
    // AddMusteri saklı yordamını kullanarak ekliyoruz.
    // phpMyAdmin'de AddMusteri yordamını SifreHash parametresi alacak şekilde güncellediğinizden emin olun!
    // CALL AddMusteri(p_Ad, p_Soyad, p_Eposta, p_Telefon, p_Adres, p_SifreHash); şeklinde olmalı.
    $sql = "CALL SP_MusteriEkle(?, ?, ?, ?, ?, ?)";
    
    if ($stmt = $conn->prepare($sql)) {
        // Parametreleri AddMusteri saklı yordamınızın tanımına göre ayarlayın.
        // Formda Soyad, Telefon, Adres yoksa, bunlara varsayılan değerler atayabilirsiniz:
        $soy_ad = "Varsayılan Soyad";
        $telefon = NULL;
        $adres = NULL;
        $stmt->bind_param("ssssss", $ad, $soy_ad, $email, $telefon, $adres, $hashed_password);

        if ($stmt->execute()) {
            $_SESSION['register_message'] = "<p style='color: green;'>Başarılı: Kaydınız oluşturuldu. Şimdi giriş yapabilirsiniz.</p>";
             // Eski: header("location: ../uyeol.php");
             //  // Yeni:
             header("location: ../giris.php"); // Başarılı kayıt sonrası giriş sayfasına yönlendir
             exit();
            } else {
            $_SESSION['register_message'] = "<p style='color: red;'>Hata: Kayıt oluşturulamadı. " . $stmt->error . "</p>";
            header("location: ../uyeol.php");
            exit();
        }
        $stmt->close();
    } else {
        $_SESSION['register_message'] = "<p style='color: red;'>Hata: Kayıt sorgusu hazırlanamadı. " . $conn->error . "</p>";
        header("location: ../uyeol.php");
        exit();
    }

    $conn->close();
} else {
    // Form POST metoduyla gönderilmediyse direkt üye ol sayfasına yönlendir
    header("location: ../uyeol.php");
    exit();
}
?>