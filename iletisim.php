<?php session_start(); ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - Çiçek Dünyası</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <img src="cicekfoto/logo.png" alt="Çiçek Dünyası ">
                </a>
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
                <a href="giris.php" class="btn btn-primary">Giriş Yap</a>
                <a href="uyeol.php" class="btn btn-secondary">Üye Ol</a>
                <a href="#" class="cart-icon" id="cart-toggle-button"><i class="fas fa-shopping-cart"></i> Sepetim</a>
            </div>
        </div>
    </header>

    <section class="section-padding">
        <div class="container">
            <h2 class="text-center">Bize Ulaşın</h2>
            <div class="contact-content">
                <?php
                if (isset($_SESSION['contact_status'])) {
                    echo $_SESSION['contact_status'];
                    unset($_SESSION['contact_status']);
                }
                ?>
                <p>Sorularınız veya geri bildirimleriniz için aşağıdaki formu doldurarak bizimle iletişime geçebilirsiniz. Size en kısa sürede dönüş yapacağız.</p>
                <form class="contact-form" action="backend_php/iletisim_formu.php" method="POST">
                    <div class="form-group">
                        <label for="name">Adınız Soyadınız:</label>
                        <input type="text" id="name" name="name" required placeholder="Adınız ve Soyadınız">
                    </div>
                    <div class="form-group">
                        <label for="email">E-posta Adresiniz:</label>
                        <input type="email" id="email" name="email" required placeholder="ornek@email.com">
                    </div>
                    <div class="form-group">
                        <label for="phone">Telefon Numaranız (İsteğe Bağlı):</label>
                        <input type="tel" id="phone" name="phone" placeholder="+90 (XXX) XXX XX XX">
                    </div>
                    <div class="form-group">
                        <label for="subject">Konu:</label>
                        <input type="text" id="subject" name="subject" required placeholder="Konu başlığı">
                    </div>
                    <div class="form-group">
                        <label for="message">Mesajınız:</label>
                        <textarea id="message" name="message" rows="7" required placeholder="Mesajınızı buraya yazın..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Mesajı Gönder</button>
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