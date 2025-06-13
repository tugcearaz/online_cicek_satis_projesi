<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : NULL;
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Alanların boş olup olmadığını kontrol et (isim, e-posta, mesaj)
    if (empty($name) || empty($email) || empty($message)) {
        $_SESSION['contact_status'] = "<p style='color: red;'>Adınız, E-postanız ve Mesajınız boş bırakılamaz.</p>";
        header("location: ../iletisim.php"); // PHP uzantılı sayfaya yönlendir
        exit();
    }

    // IletisimMesajlari tablosuna ve AddIletisimMesaji saklı yordamına göre veri ekleme
    // phpMyAdmin'de IletisimMesajlari tablosunu ve AddIletisimMesaji yordamını oluşturduğunuzdan emin olun.
    $sql = "CALL AddIletisimMesaji(?, ?, ?, ?, ?)"; // Saklı yordam kullanılıyor

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
        if ($stmt->execute()) {
            $_SESSION['contact_status'] = "<p style='color: green;'>Mesajınız başarıyla gönderildi! Teşekkür ederiz.</p>";
        } else {
            $_SESSION['contact_status'] = "<p style='color: red;'>Mesaj gönderilirken bir hata oluştu: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $_SESSION['contact_status'] = "<p style='color: red;'>Hata: Sorgu hazırlanamadı. " . $conn->error . "</p>";
    }
    $conn->close();

    header("location: ../iletisim.php"); // İletişim sayfasına geri yönlendir
    exit();
} else {
    // Form POST metoduyla gönderilmediyse direkt iletişim sayfasına yönlendir
    header("location: ../iletisim.php");
    exit();
}
?>