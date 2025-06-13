document.addEventListener('DOMContentLoaded', () => {
    // Kategori dropdown menüsünü tıklamayla aç/kapat
    const kategoriLinki = document.getElementById('kategoriler-link');
    const dropdownMenu = document.getElementById('kategori-dropdown-menu');

    // Sepet Bölümü Elementleri
    const cartToggleButton = document.getElementById('cart-toggle-button');
    const cartSection = document.getElementById('cart-section');
    const cartTableBody = document.querySelector('.cart-section tbody');
    const cartGrandTotalElement = document.getElementById('cart-grand-total');
    const buyNowButton = document.getElementById('buyNowButton'); // Satın Al butonu (index.php'de ID'si olmalı)

    // Sepete ürün ekleme fonksiyonu (AJAX ile PHP'ye veri gönderecek)
    function addToCart(event) {
        const urunId = event.target.dataset.id;
        const urunAdi = event.target.dataset.name;
        const urunFiyat = event.target.dataset.price;

        if (!urunId || !urunAdi || !urunFiyat) {
            console.error('Ürün verisi eksik:', event.target.dataset);
            alert('Ürün bilgileri eksik, sepete eklenemedi.');
            return;
        }

        fetch('backend_php/sepete_ekle.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            // Düzeltildi: Template literal içindeki değişken kullanımı
            body: `urun_id=${urunId}&urun_adi=${encodeURIComponent(urunAdi)}&fiyat=${urunFiyat}&adet=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                updateCartDisplay(); // Sepet içeriğini ve toplamını güncelle
            } else {
                alert("Hata: " + data.message);
            }
        })
        .catch(error => {
            console.error('Hata:', error);
            alert('Ürün sepete eklenirken bir hata oluştu.');
        });
    }

    // Sepet görünümünü güncelleme fonksiyonu (PHP oturumundan veriyi çekecek)
    function updateCartDisplay() {
        // Sepet elementleri henüz DOM'da olmayabilir, kontrol et
        if (!cartTableBody || !cartGrandTotalElement) {
            console.warn("Sepet elementleri henüz DOM'da bulunamadı.");
            return;
        }

        fetch('backend_php/get_cart.php')
        .then(response => response.json())
        .then(data => {
            let grandTotal = 0;
            cartTableBody.innerHTML = ''; // Tablo içeriğini temizle

            if (data.cart && data.cart.length > 0) {
                data.cart.forEach((item, index) => {
                    const itemTotal = parseFloat(item.adet) * parseFloat(item.fiyat); // Sayısal dönüşüm
                    grandTotal += itemTotal;

                    const row = document.createElement('tr');
                    // Düzeltildi: Template literal içindeki değişken kullanımı ve HTML yapısı
                    row.innerHTML = `
                        <td>${item.urun_adi}</td>
                        <td>
                            <input type="number" value="${item.adet}" min="1" class="quantity-input" data-id="${item.urun_id}" data-index="${index}">
                        </td>
                        <td>${parseFloat(item.fiyat).toFixed(2)} TL</td>
                        <td>${itemTotal.toFixed(2)} TL</td>
                        <td><button class="remove-item-btn" data-id="${item.urun_id}" data-index="${index}"><i class="fas fa-times-circle"></i></button></td>
                    `;
                    cartTableBody.appendChild(row);
                });
            } else {
                cartTableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px;">Sepetinizde ürün bulunmamaktadır.</td></tr>';
            }
            cartGrandTotalElement.textContent = `${grandTotal.toFixed(2)} TL`;

            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', updateCartQuantity);
            });
            document.querySelectorAll('.remove-item-btn').forEach(button => {
                button.addEventListener('click', removeItemFromCart);
            });
        })
        .catch(error => {
            console.error('Sepet verisi çekilirken hata oluştu:', error);
            cartTableBody.innerHTML = '<tr><td colspan="5" style="text-align: center; padding: 20px; color: red;">Sepet içeriği yüklenemedi.</td></tr>';
        });
    }

    function updateCartQuantity(event) {
        const urunId = event.target.dataset.id;
        const newAdet = parseInt(event.target.value);

        fetch('backend_php/update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            // Düzeltildi: Template literal içindeki değişken kullanımı
            body: `urun_id=${urunId}&adet=${newAdet}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartDisplay();
            } else {
                alert("Miktar güncellenirken hata oluştu: " + data.message);
                updateCartDisplay(); // Hata olsa bile ekranı senkronize et
            }
        })
        .catch(error => console.error('Hata:', error));
    }

    function removeItemFromCart(event) {
        const urunId = event.target.closest('button').dataset.id;

        if (confirm("Ürün sepetinizden kaldırılacak. Emin misiniz?")) {
            fetch('backend_php/remove_from_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `urun_id=${urunId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartDisplay();
                } else {
                    alert("Ürün kaldırılırken hata oluştu: " + data.message);
                }
            })
            .catch(error => console.error('Hata:', error));
        }
    }

    // Kategori menüsü olayları
    kategoriLinki.addEventListener('click', (e) => {
        e.preventDefault();
        dropdownMenu.classList.toggle('show');
        cartSection.classList.remove('show');
    });

    // Kategori butonlarına tıklama olayları (Şimdilik sadece menüyü kapatır, dinamik filtreleme için PHP'ye AJAX gerekir)
    const kategoriButonlari = document.querySelectorAll('#kategori-dropdown-menu a');
    kategoriButonlari.forEach(button => {
        button.addEventListener('click', (e) => {
           // e.preventDefault();
            const kategori = button.dataset.category;
            dropdownMenu.classList.remove('show');
            cartSection.classList.remove('show');
        });
    });

    // Sepet ikonuna tıklama olayı
    if (cartToggleButton) {
        cartToggleButton.addEventListener('click', (e) => {
            e.preventDefault();
            cartSection.classList.toggle('show');
            if (cartSection.classList.contains('show')) {
                updateCartDisplay(); // Sepet açıldığında içeriği güncelle
            }
            dropdownMenu.classList.remove('show');
        });
    }

    // Dışarıya tıklanırsa menüleri kapat
    document.addEventListener('click', (e) => {
        if (!kategoriLinki.contains(e.target) && !dropdownMenu.contains(e.target)) {
            dropdownMenu.classList.remove('show');
        }
        if (cartToggleButton && cartSection && !cartToggleButton.contains(e.target) && !cartSection.contains(e.target) && cartSection.classList.contains('show')) {
            cartSection.classList.remove('show');
        }
    });

    // "Sepete Ekle" butonlarına olay dinleyicileri ekle
    document.querySelectorAll('.btn-add-cart').forEach(button => {
        button.addEventListener('click', addToCart);
    });

    // "Satın Al" butonuna olay dinleyici

if (buyNowButton) {
    buyNowButton.addEventListener('click', (e) => {
        e.preventDefault();
        // Sepetin dolu olup olmadığını kontrol et (isteğe bağlı, PHP'de de kontrol ediliyor)
        fetch('backend_php/get_cart.php')
            .then(response => response.json())
            .then(data => {
                if (data.cart && data.cart.length > 0) {
                    window.location.href = 'odeme.php'; // Ödeme sayfasına yönlendir
                } else {
                    alert('Sepetiniz boş olduğu için satın alma işlemi yapılamaz.');
                }
            })
            .catch(error => {
                console.error('Sepet kontrol edilirken hata oluştu:', error);
                alert('Sepet kontrolü sırasında bir hata oluştu.');
            });
    });
}
});