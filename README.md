# LoteIron - Emlak Platformu

🏡 Türkiye odaklı, modern ve güvenli emlak ilan platformu. PHP 8.1+, MySQL/MariaDB ile geliştirilmiştir. Composer gerektirmez, paylaşımlı hosting'de çalışır.

## 🚀 Özellikler

### Genel
- ✅ Çok dilli destek (TR/EN)
- ✅ Responsive tasarım (mobile-first)
- ✅ SEO-dostu (Schema.org, Sitemap, Meta tags)
- ✅ Harita entegrasyonu (Leaflet + OpenStreetMap)
- ✅ Gelişmiş arama ve filtreleme
- ✅ Favori ve karşılaştırma sistemi
- ✅ Lead/İletişim yönetimi

### İlanlar
- ✅ Satılık/Kiralık/Günlük ilanlar
- ✅ Çoklu fotoğraf yükleme
- ✅ Video ve 360° tur desteği
- ✅ Kat planları
- ✅ Harita üzerinde konum
- ✅ Özellik filtreleme (ısıtma, eşyalı, vb.)
- ✅ Vitrin/Featured ilanlar

### Kullanıcı Rolleri
- **Admin**: Tam yönetim yetkisi
- **Ajans**: Ajans profili, çoklu ilan yönetimi
- **Danışman**: Bireysel danışman profili
- **Mal Sahibi**: İlan ekleyebilir
- **Alıcı**: İlan arayabilir, favori ekleyebilir

### Güvenlik
- ✅ CSRF koruması
- ✅ XSS koruması
- ✅ SQL Injection koruması (PDO Prepared Statements)
- ✅ Argon2id parola hashleme
- ✅ Rate limiting
- ✅ Güvenli dosya yükleme

### Teknik
- ✅ PHP 8.1+
- ✅ MySQL/MariaDB
- ✅ Hafif MVC mimarisi
- ✅ Composer gerektirmez
- ✅ Dosya tabanlı cache
- ✅ WebP görsel desteği
- ✅ Geocoding (Nominatim)

## 📋 Gereksinimler

### Sunucu
- PHP 8.1 veya üstü
- MySQL 5.7+ / MariaDB 10.2+
- Apache/Nginx web sunucusu
- mod_rewrite (Apache) veya equivalent (Nginx)

### PHP Eklentileri
- pdo_mysql
- gd veya imagick
- mbstring
- json
- curl
- openssl
- fileinfo

## ⚡ Hızlı Kurulum

### 1. Dosyaları Yükleyin
Tüm dosyaları sunucunuzun web dizinine yükleyin. Web root'un `/public` klasörü olmasına dikkat edin.

### 2. Veritabanı Oluşturun
MySQL/MariaDB'de yeni bir veritabanı oluşturun:
```sql
CREATE DATABASE loteiron CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Dizin İzinlerini Ayarlayın
```bash
chmod 755 -R .
chmod 777 -R storage
chmod 777 -R public/assets/uploads
chmod 666 config.php  # Kurulum sırasında yazılacak
```

### 4. Kurulum Sihirbazını Çalıştırın
Tarayıcınızda `http://yourdomain.com/install/install.php` adresine gidin ve 4 adımlı kurulum sürecini tamamlayın:

1. **Sistem Kontrolü**: Sunucu gereksinimlerini kontrol eder
2. **Veritabanı**: DB bağlantısı ve şema oluşturma
3. **Site Ayarları**: Admin hesabı ve site yapılandırması
4. **Tamamlama**: Kurulum kilidi ve final adımlar

### 5. Kurulum Sonrası
- `install` klasörünü silin veya erişim engelleyin (güvenlik)
- SMTP ayarlarınızı test edin
- SSL sertifikası yükleyin
- Cron job'ları ayarlayın (opsiyonel)

## 🔐 Varsayılan Giriş Bilgileri

Kurulum sonrasında belirlediğiniz admin e-posta ve parolayı kullanın.

Demo kullanıcılar (seeds.sql):
- **Admin**: admin@loteiron.com.tr / admin123
- **Ajans**: premium@example.com / demo123
- **Ajans**: golden@example.com / demo123

## ⚙️ Yapılandırma

`config.php` dosyasını düzenleyerek ayarları özelleştirebilirsiniz:

```php
// Uygulama ayarları
'app' => [
    'name' => 'LoteIron',
    'url' => 'https://yourdomain.com',
    'locale' => 'tr',
    'timezone' => 'Europe/Istanbul',
],

// Veritabanı
'database' => [
    'host' => 'localhost',
    'database' => 'loteiron',
    'username' => 'root',
    'password' => '',
],

// SMTP
'mail' => [
    'host' => 'smtp.gmail.com',
    'port' => 587,
    'encryption' => 'tls',
    ...
],
```

## 📁 Dizin Yapısı

```
/
├── app/                  # Uygulama kodu
│   ├── Controllers/      # Controller sınıfları
│   ├── Models/           # Model sınıfları
│   ├── Views/            # View şablonları
│   ├── Core/             # Çekirdek sınıflar
│   ├── Middlewares/      # Middleware'ler
│   └── Services/         # Servis sınıfları
├── public/               # Web root
│   ├── assets/           # CSS, JS, görseller
│   │   ├── css/
│   │   ├── js/
│   │   ├── img/
│   │   └── uploads/      # Kullanıcı yüklemeleri
│   ├── index.php         # Front controller
│   └── .htaccess
├── install/              # Kurulum dosyaları
│   ├── install.php
│   ├── schema.sql
│   └── seeds.sql
├── lang/                 # Dil dosyaları
│   ├── tr.json
│   └── en.json
├── storage/              # Önbellek ve loglar
│   ├── cache/
│   ├── logs/
│   └── temp/
├── config.php            # Yapılandırma
├── routes.php            # Route tanımları
└── README.md
```

## 🔧 Cron Görevleri (Opsiyonel)

Aşağıdaki cron job'ları ekleyerek otomatik görevleri etkinleştirin:

```bash
# Sitemap güncelleme (günlük, 02:00)
0 2 * * * php /path/to/project/cron.php sitemap:generate

# Süresi biten ilanları pasife al (günlük, 03:00)
0 3 * * * php /path/to/project/cron.php listings:expire

# Geçici dosyaları temizle (günlük, 04:00)
0 4 * * * php /path/to/project/cron.php cleanup:temp
```

## 🌐 Nginx Yapılandırması

Apache yerine Nginx kullanıyorsanız:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/project/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\. {
        deny all;
    }
}
```

## 🐛 Sorun Giderme

### Beyaz Sayfa / 500 Hatası
- PHP hata loglarını kontrol edin
- `config.php` dosyasında `debug => true` yapın
- Dizin izinlerini kontrol edin

### Veritabanı Bağlantı Hatası
- `config.php` bilgilerini doğrulayın
- MySQL/MariaDB servisinin çalıştığından emin olun
- Kullanıcı yetkilerini kontrol edin

### Görseller Yüklenmiyor
- `public/assets/uploads/` klasörünün yazılabilir olduğundan emin olun
- PHP upload limitlerini kontrol edin (upload_max_filesize, post_max_size)

### URL Yönlendirme Çalışmıyor
- mod_rewrite'ın aktif olduğundan emin olun
- `.htaccess` dosyalarının yüklendiğini kontrol edin
- AllowOverride All ayarını kontrol edin

## 📝 Lisans ve Sorumluluk

Bu proje eğitim ve demonstrasyon amaçlıdır. Kullanıcı içeriklerinden ilan sahipleri sorumludur. KVKK ve ilgili yasal düzenlemelere uygun kullanılmalıdır.

## 🤝 Katkıda Bulunma

Bu proje açık kaynak bir demonstrasyon projesidir. Katkılarınızı bekliyoruz.

## 📞 Destek

Sorunlar için GitHub Issues kullanabilirsiniz.

---

**Not**: Bu proje temel bir framework olup, production kullanımı için ek güvenlik testleri ve optimizasyonlar yapılmalıdır. View dosyaları, Dashboard controller'ları ve diğer tamamlayıcı dosyalar proje ihtiyaçlarına göre eklenmelidir.
