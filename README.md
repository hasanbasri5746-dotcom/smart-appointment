# AKILLI RANDEVU YÖNETİM SİSTEMİ

## 🌐 CANLI DEMOYU AÇ

**[>> SİTEYİ AÇ <<](https://abstracts-verification-indicated-atmosphere.trycloudflare.com)**

Demo giriş: `demo@randevu.com` / `Demo123!` · Yönetici: `admin@randevu.com` / `Admin123!`

> Not: Canlı demo, uygulamayı çalıştıran bilgisayar açıkken erişilebilir. Bağlantı kapanırsa yeni link için issues kısmına yazın.

**Yeni eklenenler:** Lacivert + turuncu tema, yönetici panelinde aylık **randevu takvimi** (`/admin/takvim`), kullanıcı panelinde kendi randevularını gösteren **takvimim** (`/takvimim`) ve tamamlanan randevulara **puan + yorum** sistemi (`/admin/yorumlar`). Plus Jakarta Sans tipografisi, Bootstrap tema değişkenleriyle uyumlu renk paleti, aktif menü vurguları ve düzenli kart/tablo/form görünümü kullanılmıştır.

---

PHP 8.2 + PDO/MySQL ile geliştirilmiş, kullanıcı ve yönetici panelleri bulunan tam işlevsel randevu yönetim uygulaması.

- MVC yapısı (Controller / Model / View)
- PDO prepared statements, transaction ve `FOR UPDATE` kilitleme
- CSRF, XSS kaçışı (`e()`), şifre hashleme, oturum yenileme, giriş denemesi kilidi
- Kullanıcı: kayıt, giriş, profil, şifre değiştirme, hizmetler, randevu sihirbazı, randevularım, **aylık takvim**, geçmiş randevular, iptal/erteleme, tamamlanan randevuya **puan/yorum**, bildirimler
- Yönetici: dashboard/grafikler, randevu filtreleme ve CSV dışa aktarma, takvim, **yorumlar**, kullanıcılar, kategoriler, hizmetler, personel, çalışma saatleri, tatiller, bildirimler, raporlar, ayarlar
- MySQL 8.0 / InnoDB / `utf8mb4`, foreign key ve index'ler

---

## 1. Gereksinimler

- PHP **8.2+**
  - `pdo_mysql`
  - `mbstring`
  - `fileinfo`
- MySQL **8.0+** (veya MariaDB 10.4+)
- Apache (`mod_rewrite`) veya PHP yerleşik sunucu
- phpMyAdmin (opsiyonel, SQL içe aktarma için)

Composer gerekmez; `App\` namespace'i için basit bir autoloader kullanılır.

---

## 2. Kurulum

### 2.1. Proje konumu

Projeyi web sunucunuzun köküne veya bir alt dizinine kopyalayın, örneğin:

```text
C:\xampp\htdocs\smart-appointment
```

Uygulamanın genel erişim noktası `public/` dizinidir. Apache'de `DocumentRoot` olarak `public/` klasörünü gösterebilirsiniz. Alt dizinde çalıştırıyorsanız adres şu olur:

```text
http://localhost/smart-appointment/public
```

`BASE_URL` otomatik olarak `SCRIPT_NAME` üzerinden hesaplanır; extra ayar gerekmez.

### 2.2. Veritabanını oluşturma

`database/smart_appointment_system.sql` dosyasını phpMyAdmin'dan **İçe Aktar (Import)** ile çalıştırın.

Dosya şunları yapar:

- `smart_appointment_system` veritabanını oluşturur
- 14 tabloyu (`users`, `appointments`, `staff`, `services`, ... + `login_attempts`, `appointment_reviews`) oluşturur
- Foreign key, index ve örnek verileri yükler
- Örnek yönetici/kullanıcı hesaplarını ve randevuları ekler
- Yönetici ilk giriş şifre değişimini zorunlu kılar

Komut satırı ile içe aktarmak isterseniz:

```bash
mysql -u root -p < database/smart_appointment_system.sql
```

### 2.3. Bağlantı ayarları

`.env` dosyasını ortamınıza göre düzenleyin:

```dotenv
APP_NAME="Akıllı Randevu"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/smart-appointment/public
TIMEZONE=Europe/Istanbul

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=smart_appointment_system
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4

SESSION_NAME=sarsession
CSRF_TOKEN_NAME=_csrf
LOGIN_MAX_ATTEMPTS=5
LOGIN_LOCK_MINUTES=15
UPLOAD_MAX_SIZE=2097152
```

Üretim ortamında `APP_DEBUG=false` yapın.

### 2.4. Yazma izinleri

Şu dizinlerin web sunucusu tarafından yazılabilir olduğundan emin olun:

```text
storage/logs
public/uploads
```

### 2.5. Yerleşik sunucu ile çalıştırma (opsiyonel)

Proje kökünden:

```bash
php -S 127.0.0.1:8000 -t public server.php
```

Ardından `http://127.0.0.1:8000` adresini açın.

---

## 3. Demo hesaplar

| Rol | E-posta | Şifre | Not |
|---|---|---|---|
| Yönetici | `admin@randevu.com` | `Admin123!` | İlk girişte şifre değiştirmek zorundadır |
| Kullanıcı | `demo@randevu.com` | `Demo123!` | Örnek randevular ve bildirimler yüklüdür |

Yönetici ilk girişte `/admin/sifre-degistir` sayfasına yönlendirilir. Şifre değiştirildikten sonra tüm yönetici sayfaları açılır.

**Şifre sıfırlama:** E-posta gönderimi entegre edilmediği için "Şifremi Unuttum" formu sıfırlama bağlantısını ekranda gösterir. Bağlantı 1 saat geçerlidir ve tek kullanımlıktır.

---

## 4. Kullanım akışı

1. Kullanıcı girişi yapılır.
2. `Randevu Oluştur` sayfasında kategori → hizmet → personel → tarih/saat seçilir.
3. Müsait saatler AJAX ile sunucudan sorgulanır.
4. Randevu transaction içinde kaydedilir; aynı personel/saat çakışması ve kullanıcı çakışması engellenir.
5. Randevu `pending` durumunda oluşturulur; yönetici onayladığında kullanıcıya bildirim yazılır.
6. İptal edilen randevuların saati yeniden müsait hale gelir.
7. Kullanıcı randevusunu detaydan iptal edebilir veya erteleyebilir (ayarlanan süre sınırına göre).

Yönetici panelinde randevu durumları `Onaylandı`, `Reddedildi`, `Tamamlandı`, `Gelmedi`, `İptal Edildi` olarak değiştirilebilir. CSV dışa aktarma filtreleri korur.

---

## 5. Veritabanı notları

- Ana şema ve tüm örnek veriler: `database/smart_appointment_system.sql`
- Proje Composer/framework migration sistemi kullanmaz. Bu nedenle ayrı `migrations`/`seeders` çalıştırılmaz; kurulum tek SQL dosyası ile yapılır.
- Randevu çakışması kontrolü `appointments` tablosunda `staff_id + appointment_date + start_time/end_time` aralığı üzerinden yapılır.
- `login_attempts` tablosu IP + e-posta bazlı başarısız giriş sayımı ve geçici kilit için kullanılır.
- `appointment_logs` tablosu randevu durum değişikliklerini kaydeder.

---

## 6. Güvenlik

- Tüm POST rotalarında CSRF middleware'i vardır; formlar `csrf_field()` üretir.
- Çıktılar `e()` ile kaçırılır.
- Şifreler `password_hash()` (bcrypt, cost 12) ile saklanır.
- Kullanıcı randevuları `user_id` sahiplik kontrolü ile sorgulanır.
- Yönetici rotaları `admin` middleware'i ile korunur.
- Yüklemeler MIME, gerçek görsel kontrolü, uzantı ve boyut sınırı ile doğrulanır.
- Başarısız girişler veritabanında kaydedilir; limiter aşılınca geçici kilit uygulanır.
- Hatalar `storage/logs/` altına yazılır; üretimde kullanıcıya detay gösterilmez.

---

## 7. Dizin yapısı

```text
smart-appointment/
├── app/
│   ├── Controllers/       # HTTP aksiyonları
│   ├── Core/              # App, Controller, Model
│   ├── Exceptions/
│   ├── Helpers/           # Auth, CSRF, Database, Session, Validator, Upload...
│   ├── Middleware/        # auth, guest, admin, csrf
│   └── Models/            # Veritabanı ve iş kuralları
├── config/                # app.php, database.php
├── database/              # tam SQL kurulum dosyası
├── public/                # tek genel dizin (index.php, assets, uploads)
├── resources/views/       # layout'lar ve sayfa şablonları
├── routes/web.php         # tüm rotalar
├── storage/logs/          # uygulama logları
├── .env
└── server.php             # PHP yerleşik sunucu router'ı
```

---

## 8. Sorun giderme

- **Boş sayfa / 500:** `storage/logs/error-YYYY-MM-DD.log` ve `php-YYYY-MM-DD.log` dosyalarına bakın. Geçici olarak `APP_DEBUG=true` yapın.
- **CSS/JS yüklenmiyor:** `DocumentRoot`'un `public/` olduğundan veya alt dizin URL'sinin doğru olduğundan emin olun.
- **CSRF hatası:** Sayfayı yenileyip formu tekrar gönderin; oturum süresi dolmuş olabilir.
- **Müsait saat boş:** İlgili personele hizmet atandığından, çalışma saati tanımlandığından ve seçilen tarihin tatil olmadığından emin olun.
- **Veritabanı bağlantı hatası:** `.env` içindeki `DB_*` değerlerini kontrol edin ve SQL dosyasını içe aktardığınızdan emin olun.
