<?php
session_start();
require_once 'backend_php/config.php'; // Veritabanı bağlantısı

// Ürünleri veritabanından çekme
$products = [];
$sql_products = ""; // SQL sorgusunu burada boş başlatıyoruz
$category_id = null; // Kategori ID'sini varsayılan olarak boş belirliyoruz

// URL'de category_id parametresi var mı kontrol et
if (isset($_GET['category_id']) && is_numeric($_GET['category_id'])) {
    $category_id = (int)$_GET['category_id']; // Güvenlik için int'e çevir
    $sql_products = "CALL SP_UrunleriGetirByKategori(?)"; // Kategoriye göre ürün getiren yordam
} else {
    $sql_products = "CALL SP_TumUrunleriGetir()"; // Tüm ürünleri getiren yordam
}

// Saklı yordamdan gelen sonuçları işle
if ($stmt = $conn->prepare($sql_products)) {
    if ($category_id !== null) {
        // Eğer kategori ID'si varsa, parametreyi bağla
        $stmt->bind_param("i", $category_id); // 'i' integer (tamsayı) türünde parametre
    }
    $stmt->execute();
    $result = $stmt->get_result(); // Sonuç kümesini al

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    $result->close(); // Sonuç setini kapat
    $stmt->close(); // Prepared statement'ı kapat

    // MySQLi'de saklı yordamlar sonrası bu satırı kullanmak,
    // başka sorguları etkileyebilecek artakalan sonuç setlerini temizler.
    // Bu, özellikle farklı saklı yordamlar çağırırken önemlidir.
    while($conn->more_results() && $conn->next_result());

} else {
    echo "Ürünler çekilirken hata oluştu: " . $conn->error;
    // Hata durumunda boş bir dizi olduğundan emin olun, ki foreach döngüsü hata vermesin
    $products = [];
}
// Bağlantıyı burada kapatmıyoruz, çünkü PHP tarafında başka işlemler olabilir (örneğin giriş durumu kontrolü)
// Bağlantı betiğin sonunda otomatik kapanır veya logout gibi yerlerde manuel kapanır.
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çiçek Dünyası - Online Çiçek Siparişi</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <a href="index.php"> <img src="cicekfoto/logo.png" alt="Çiçek Dünyası ">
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
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                   
                    <a href="backend_php/logout.php" class="btn btn-secondary">Çıkış Yap</a>
                <?php else: ?>
                    <a href="giris.php" class="btn btn-primary">Giriş Yap</a> <a href="uyeol.php" class="btn btn-secondary">Üye Ol</a> <?php endif; ?>
                <a href="#" class="cart-icon" id="cart-toggle-button"><i class="fas fa-shopping-cart"></i> Sepetim</a>
            </div>
        </div>
    </header>

    <section class="hero-section">
        <div class="container">
            <img src="https://niforganik.com.tr/wp-content/uploads/2021/08/evde-yetistirilebilecek-cicekler.jpg" alt="Çiçek Sepeti Banner" class="hero-banner">
            <div class="hero-content">
                <h1>Sevdiklerinize En Güzel Çiçekleri Gönderin</h1>
                <p>Özel günleriniz için taze ve şık çiçek aranjmanları.</p>
                <a href="#" class="shop-button">Hemen Sipariş Ver</a>
            </div>
        </div>
    </section>

    <div class="container" style="text-align: center; margin-bottom: 20px;">
        <?php
        if (isset($_SESSION['order_status'])) {
            echo $_SESSION['order_status'];
            unset($_SESSION['order_status']);
        }
        ?>
    </div>

    <section class="cart-section" id="cart-section">
        <div class="container">
            <h2>Sepetim</h2>
            <div class="cart-content">
                <table>
                    <thead>
                        <tr>
                            <th>Ürün</th>
                            <th>Adet</th>
                            <th>Fiyat</th>
                            <th>Toplam</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                </table>
                <div class="cart-summary">
                    <div class="total-price">
                        <strong>Genel Toplam: <span id="cart-grand-total">0.00 TL</span></strong>
                    </div>
                    <div class="cart-actions">
                        <a href="#" class="btn btn-primary">Alışverişe Devam Et</a>
                        <a href="#" class="btn btn-success" id="buyNowButton">Satın Al</a> </div>
                </div>
            </div>
        </div>
    </section>
    <section class="featured-products section-padding">
        <div class="container">
            <h2>Öne Çıkan Ürünler</h2>
            <div class="product-slider" id="dynamic-product-list">
                <?php
                // Ürünler, sayfanın en başında zaten çekilmiş ve $products dizisine aktarılmıştır.
                // Burada sadece bu diziyi kullanarak ürünleri HTML'e basıyoruz.
                if (!empty($products)) {
                    foreach ($products as $product) {
                        echo '<div class="product-item">';
                        echo '<img src="' . htmlspecialchars($product['resim_url']) . '" alt="' . htmlspecialchars($product['urun_adi']) . '" onerror="this.onerror=null;this.src=\'cicekfoto/default.png\';">';
                        echo '<h3>' . htmlspecialchars($product['urun_adi']) . '</h3>';
                        echo '<p class="price">' . number_format($product['fiyat'], 2, ',', '.') . ' TL</p>';
                        echo '<button class="btn btn-add-cart" data-id="' . htmlspecialchars($product['urun_id']) . '" data-name="' . htmlspecialchars($product['urun_adi']) . '" data-price="' . htmlspecialchars($product['fiyat']) . '">Sepete Ekle</button>';
                        echo '</div>';
                    }
                } else {
                    echo '<p style="text-align: center; font-size: 1.2em; color: #888;">Henüz öne çıkan ürün bulunmamaktadır.</p>';
                    // Eğer ürünler gelmiyorsa bu mesajı görmelisiniz.
                }
                ?>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
         <div class="container">
            <h2 class="text-center">Popüler Ürünler</h2>
            <div class="urun-grid">
                 <div class="urun-kutu">
                      <img src="cicekfoto/Lila_Pembe_Bukette_Lila_Guller_ve_Beyaz_Gerberalar.png" alt="Renkli Buket" >
                      <h3>Renkli Buket</h3>
                       <p>Canlı renkleriyle doğum günü için harika bir tercih.</p>
                     </div>
                      <div class="urun-kutu">
                        <img src="cicekfoto/2_Dal_Beyaz_Orkide_cicegi.png" alt="Orkide Saksı">
                        <h3>Orkide Saksı</h3>
                         <p>Ev dekorasyonunu tamamlayan zarif bir çiçek.</p>
                         </div>
                         <div class="urun-kutu">
                             <img src="cicekfoto/Kraft_Bukette_Pembe_cardak_Gul_ve_Beyaz_gul.png" alt="Romantik Gül">
                              <h3>Romantik Gül</h3>
                               <p>Sevgililer Günü için klasik ve şık bir seçim.</p>
                             </div>
                            </div>
                        </div>
                    </section>

    <section class="how-it-works section-padding bg-light">
        <div class="container">
            <h2>Nasıl Çalışır?</h2>
            <div class="steps-grid">
                <div class="step-item">
                    <i class="fas fa-search"></i>
                    <h3>1. Çiçek Seçin</h3>
                    <p>Geniş ürün yelpazemizden dilediğiniz çiçeği seçin.</p>
                </div>
                <div class="step-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>2. Adres Girin</h3>
                    <p>Çiçeğin teslim edileceği adresi kolayca girin.</p>
                </div>
                <div class="step-item">
                    <i class="fas fa-credit-card"></i>
                    <h3>3. Güvenli Ödeme</h3>
                    <p>Çeşitli ödeme seçeneklerimizle güvenli ödeme yapın.</p>
                </div>
                <div class="step-item">
                    <i class="fas fa-truck"></i>
                    <h3>4. Hızlı Teslimat</h3>
                    <p>Çiçeğiniz özenle hazırlanıp hızlıca teslim edilsin.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="testimonials section-padding">
        <div class="container">
            <h2>Müşteri Yorumları</h2>
            <div class="testimonial-slider">
                <div class="testimonial-item">
                    <p>"Harika bir hizmet! Çiçekler taptaze ve zamanında ulaştı. Kesinlikle tavsiye ederim."</p>
                    <span>- Ayşe Yılmaz</span>
                </div>
                <div class="testimonial-item">
                    <p>"Süper hızlı teslimat ve kaliteli ürünler. Doğum günü hediyesi için mükemmel bir seçim oldu."</p>
                    <span>- Can Demir</span>
                </div>
                </div>
        </div>
    </section>

    <section class="call-to-action section-padding bg-dark text-white">
        <div class="container text-center">
            <h2>Özel Anlarınızı Taçlandırın!</h2>
            <p>Sevdiklerinizi mutlu etmek için şimdi sipariş verin.</p>
            <a href="#" class="btn btn-white-outline">Koleksiyonu Keşfet</a>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container">
            <div class="footer-widgets">
                <div class="footer-widget">
                    <h3>Hızlı Linkler</h3>
                    <ul>
                        <li><a href="index.php">Ana Sayfa</a></li> <li><a href="#">Ürünler</a></li>
                        <li><a href="hakkimizda.html">Hakkımızda</a></li>
                        <li><a href="iletisim.php">İletişim</a></li> <li><a href="#">Sıkça Sorulan Sorular</a></li>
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