<?php
session_start();
require_once 'backend_php/config.php';
require_once 'backend_php/giris_islemi.php'; // Giriş kontrolü için

// Kullanıcının giriş yapıp yapmadığını kontrol et
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION['login_error'] = "Ödeme sayfasına erişmek için lütfen giriş yapın.";
    header("location: giris.php"); // Doğru giriş sayfasına yönlendir
    exit();
}

// Sepetin boş olup olmadığını kontrol et
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['order_status'] = "<p style='color: red;'>Sepetiniz boş olduğu için ödeme yapılamaz.</p>";
    header("location: index.php");
    exit();
}

$toplam_tutar = 0;
foreach ($_SESSION['cart'] as $item) {
    $toplam_tutar += $item['fiyat'] * $item['adet'];
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Yap - Çiçek Dünyası</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php"> <img src="cicekfoto/logo.png" alt="Çiçek Dünyası "> </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li class="dropdown">
                        <a href="#" id="kategoriler-link">Kategoriler</a>
                        <ul class="dropdown-menu" id="kategori-dropdown-menu">
                            <li><a href="index.php?category_id=1" data-category="Saksı Çiçekleri">Saksı Çiçekleri</a></li>
                            <li><a href="index.php?category_id=2" data-category="Buket Çiçekler">Buket Çiçekler</a></li>
                            <li><a href="index.php?category_id=3" data-category="Yıldönümü Çiçekleri">Yıldönümü Çiçekleri</a></li>
                            <li><a href="index.php?category_id=4" data-category="Doğum Günü Çiçekleri">Doğum Günü Çiçekleri</a></li>
                        </ul>
                    </li>
                    <li><a href="#">Yeni Gelenler</a></li>
                    <li><a href="#">Fırsatlar</a></li>
                    <li><a href="hakkimizda.html">Hakkımızda</a></li>
                    <li><a href="iletisim.php">İletişim</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <span style="margin-left: 10px; font-weight: bold; color: var(--text-color);">Hoş Geldiniz, <?php echo htmlspecialchars($_SESSION['eposta']); ?></span>
                    <a href="backend_php/logout.php" class="btn btn-secondary">Çıkış Yap</a>
                <?php else: ?>
                    <a href="giris.php" class="btn btn-primary">Giriş Yap</a> <a href="uyeol.php" class="btn btn-secondary">Üye Ol</a>
                <?php endif; ?>
                <a href="#" class="cart-icon" id="cart-toggle-button"><i class="fas fa-shopping-cart"></i> Sepetim</a>
            </div>
        </div>
    </header>

    <section class="section-padding">
        <div class="container">
            <div class="auth-container">
                <h2>Ödeme Bilgileri</h2>
                <?php
                if (isset($_SESSION['payment_error'])) {
                    echo "<p style='color: red; margin-bottom: 15px;'>" . $_SESSION['payment_error'] . "</p>";
                    unset($_SESSION['payment_error']);
                }
                ?>
                <form class="auth-form" action="backend_php/odeme_islemi.php" method="POST">
                    <div class="auth-form-group">
                        <label for="full_address">Teslimat Adresi:</label>
                        <textarea id="full_address" name="full_address" rows="4" required placeholder="Tam teslimat adresinizi girin"></textarea>
                    </div>
                    <div class="auth-form-group">
                        <label for="delivery_date">Teslimat Tarihi:</label>
                        <input type="date" id="delivery_date" name="delivery_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="auth-form-group">
                        <label for="delivery_time">Teslimat Saati (Örn: 14:30):</label>
                        <input type="time" id="delivery_time" name="delivery_time" required>
                    </div>
                    <div class="auth-form-group">
                        <label for="delivery_note">Teslimat Notu (İsteğe Bağlı):</label>
                        <textarea id="delivery_note" name="delivery_note" rows="2" placeholder="Özel bir notunuz varsa yazın..."></textarea>
                    </div>

                    <h3>Ödeme Yöntemi</h3>
                    <div class="auth-form-group">
                        <input type="radio" id="cash_on_delivery" name="payment_method" value="Kapida Odeme" required checked>
                        <label for="cash_on_delivery">Kapıda Ödeme</label><br>
                        </div>

                    <div class="total-summary" style="margin-top: 30px; border-top: 1px solid var(--border-color); padding-top: 20px;">
                        <strong>Sepet Toplamı: <?php echo number_format($toplam_tutar, 2, ',', '.'); ?> TL</strong>
                    </div>

                    <button type="submit" class="btn btn-primary">Siparişi Tamamla ve Ödeme Yap</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-widgets">
                <div class="footer-widget">
                    <h3>Hızlı Linkler</h3>
                    <ul>
                        <li><a href="index.php">Ana Sayfa</a></li>
                        <li><a href="#">Ürünler</a></li>
                        <li><a href="hakkimizda.html">Hakkımızda</a></li>
                        <li><a href="iletisim.php">İletişim</a></li>
                        <li><a href="#">Sıkça Sorulan Sorular</a></li>
                    </ul>
                </div>
                <div class="footer-widget">
                    <h3>Müşteri Hizmetleri</h3>
                    <ul>
                        <li><a href="#">Sipariş Takibi</a></li>
                        <li><a href="#">İade ve Değişim</a></li>
                        <li><a href="#">Gizlilik Politikası</a></li>
                        <li><a href="#">Kullanım Koşulları</a></li>
                    </ul>
                </div>
                <div class="footer-widget">
                    <h3>Bize Ulaşın</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Örnek Mah. Çiçek Sok. No: 123, İstanbul</p>
                    <p><i class="fas fa-phone"></i> +90 501 095 1136</p>
                    <p><i class="fas fa-envelope"></i> info@ciceksepeti.com</p>
                </div>
                <div class="footer-widget social-media">
                    <h3>Sosyal Medya</h3>
                    <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Çiçek Sepeti. Tüm Hakları Saklıdır.</p>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>