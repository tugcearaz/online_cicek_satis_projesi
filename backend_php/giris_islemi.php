<?php
session_start(); // Oturumları başlat
require_once 'config.php'; // Veritabanı bağlantısını dahil et

// Form POST metoduyla gönderildi mi kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']); // Boşlukları temizle
    $password = trim($_POST['password']); // Boşlukları temizle

    // Alanların boş olup olmadığını kontrol et
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "E-posta ve şifre boş bırakılamaz.";
        header("location: ../girisyap.php"); // PHP uzantılı sayfaya yönlendir
        exit();
    }

    // Kullanıcıyı veritabanında ara (MUSTERILER tablosu için)
    $sql = "SELECT musteri_id, e_posta, sifre FROM MUSTERILER WHERE e_posta = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email); // 's' string (metin) türünde parametre
        $stmt->execute();
        $stmt->store_result(); // Sonucu sakla

        if ($stmt->num_rows == 1) {
            // Kullanıcı bulundu, şifreyi doğrula
            $stmt->bind_result($musteri_id, $db_email, $hashed_password);        
            $stmt->fetch();

            // Şifre doğrulama: password_verify() fonksiyonu, hash'lenmiş şifreyi güvenli bir şekilde kontrol eder.
            // MUSTERILER tablonuzda SifreHash sütunu ve hash'lenmiş şifreler olduğundan emin olun.
            if (password_verify($password, $hashed_password)) {
                // Giriş başarılı
                $_SESSION['loggedin'] = true;
                $_SESSION['musteri_id'] = $musteri_id;
                $_SESSION['eposta'] = $email;

                // Başarılı giriş sonrası ana sayfaya yönlendir
                header("location: ../index.php"); // Ana sayfa hala .html ise
                exit(); // Yönlendirmeden sonra betiği durdur
            } else {
                // Şifre yanlış
                $_SESSION['login_error'] = "Şifre yanlış.";
                header("location: ../girisyap.php"); // Giriş sayfasına geri yönlendir
                exit();
            }
        } else {
            // Kullanıcı bulunamadı
            $_SESSION['login_error'] = "Bu e-posta ile kayıtlı kullanıcı bulunamadı.";
            header("location: ../girisyap.php");
            exit();
        }

        $stmt->close();
    } else {
        $_SESSION['login_error'] = "Sorgu hazırlanırken bir hata oluştu: " . $conn->error;
        header("location: ../girisyap.php");
        exit();
    }

    $conn->close();
} else {
    // Form POST metoduyla gönderilmediyse direkt giriş sayfasına yönlendir
    header("location: ../girisyap.php");
    exit();
}
?>