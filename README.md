# Online Çiçek Satış Sitesi

Kullanıcıların çiçekleri kategoriye göre inceleyip sepete ekleyebildiği, üye olup sipariş ve ödeme adımlarını tamamlayabildiği bir e-ticaret sitesi. Projenin ağırlığı veritabanı tarafında: iş kurallarının önemli bir kısmı MySQL'de stored procedure ve trigger'larla yürütülüyor.

## Özellikler

- Kategoriye göre ürün listeleme: buket, saksı, doğum günü, yıldönümü
- Üye olma ve giriş (şifreler `password_hash` / `password_verify` ile saklanır)
- Oturum tabanlı alışveriş sepeti: ekleme, adet güncelleme, silme
- Sipariş ve ödeme akışı
- İletişim formu

## Veritabanı

`online_cicek.sql` tüm şemayı, prosedürleri ve trigger'ları tek seferde kurar.

**Tablolar (11):** `MUSTERILER`, `KATEGORILER`, `URUNLER`, `SIPARISLER`, `SIPARIS_DETAYLARI`, `ODEMELER`, `KUPONLAR`, `MUSTERI_KUPONLARI`, `ILETISIMMESAJLARI`, `URUNLOG`, `YONETICILER`

```
KATEGORILER 1──N URUNLER 1──N SIPARIS_DETAYLARI N──1 SIPARISLER N──1 MUSTERILER
                    │                                    │              │
                    └──N URUNLOG                         └──1 ODEMELER   └──N MUSTERI_KUPONLARI N──1 KUPONLAR
```

Yabancı anahtarlarda `ON UPDATE CASCADE` ve silme davranışı ilişkiye göre seçildi: sipariş silinince detayları da silinir (`CASCADE`), siparişi olan ürün silinemez (`RESTRICT`), ürün silinse de log kayıtları kalır (`SET NULL`).

**Trigger'lar (5):**

| Trigger | Görevi |
|---|---|
| `TR_SiparisDetayEklendigindeStokAzalt` | Siparişe ürün eklenince stoğu düşer ve değişikliği loglar |
| `TR_SiparisTeslimEdildigindeOdemeBasarili` | Teslim edilen siparişin ödemesini başarılı yapar |
| `TR_MusteriKuponKullanildi` | Kupon kullanılınca kullanım sayısını artırır |
| `TR_AfterUpdateUrunFiyat` | Fiyat değişikliklerini `URUNLOG` tablosuna yazar |
| `TR_BeforeDeleteUrun` | Silinen ürünün adını, fiyatını ve stoğunu loga yazar |

**Stored procedure'ler (40+):** Her tablo için ekleme, güncelleme, silme ve sorgulama (`SP_SiparisOlustur`, `SP_UrunleriGetirByKategori`, `SP_MusteriSiparisleriniGetir` vb.). PHP tarafı sorguları doğrudan yazmak yerine bu prosedürleri prepared statement ile çağırır.

## Proje yapısı

```
├── index.php            # Ana sayfa, kategoriye göre ürünler
├── giris.php, uyeol.php # Giriş ve kayıt
├── odeme.php            # Ödeme sayfası
├── iletisim.php         # İletişim formu
├── hakkimizda.html
├── script.js            # Sepet ve kategori menüsü
├── style.css
├── online_cicek.sql     # Veritabanı kurulum betiği
├── backend_php/         # Form işlemleri, sepet ve sipariş işlemleri
└── cicekfoto/           # Ürün görselleri
```

## Kurulum (XAMPP)

1. Proje klasörünü `htdocs` içine kopyalayın.
2. phpMyAdmin'de `online_cicek.sql` dosyasını içe aktarın.
3. Gerekirse `backend_php/config.php` içindeki bağlantı bilgilerini düzenleyin (varsayılan: `localhost:3307`, kullanıcı `root`).
4. Ürünleri eklemek için bir kez `backend_php/init_products.php` sayfasını açın.
5. Tarayıcıda `http://localhost/online_cicek_satis_projesi/` adresine gidin.

## Teknolojiler

PHP, MySQL, HTML, CSS, JavaScript
