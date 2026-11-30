# Emlak Galeri – hosting kurulumu
PHP 8.1+, PDO MySQL, GD (JPEG/PNG/WebP), MySQL 5.7+ veya uyumlu MariaDB, HTTPS gerekir.
1. hosting klasörünün içeriğini müşterinin public_html klasörüne yükleyin (ana demo index.html dosyasını yüklemeyin).
2. cPanel üzerinden ayrı bir MySQL veritabanı ve kullanıcı oluşturup yetkilendirin.
3. phpMyAdmin ile schema.sql dosyasını içe aktarın.
4. config.example.php dosyasını config.php olarak kopyalayın; veritabanı bilgilerini ve benzersiz, rastgele en az 32 karakterlik setup_key değerini girin. config.php dosyasını GitHub'a yüklemeyin.
5. HTTPS üzerinden /admin.php açın; anahtarla yönetici oluşturup giriş yapın. Kurulumdan sonra setup_key değerini kaldırın.
6. Firma bilgilerini girin, ilan ekleyin, farklı cihazdan yayın kontrolü yapın.
7. Veritabanını phpMyAdmin ile, uploads klasörünü dosya yöneticisiyle yedekleyin.
8. schema.sql ve config.example.php dosyalarını kurulum sonrası web kökünden kaldırın.
Her müşteri için ayrı veritabanı ve ayrı yönetici şifresi kullanın.
GitHub Pages PHP çalıştırmaz. Otomatik haber, logo filigranı, panel içi yedekleme ve canlı hosting testleri henüz tamamlanmadı. Mevcut filigran firma adını metin olarak ekler. Yayına almadan önce güvenlik ve işlev testleri yapın.
