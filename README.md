# Kitabevi

PHP ve MySQL ile yazılmış, Türkçe ve İngilizce online kitabevi kataloğu. Web Tasarımı ve Programlama dersi için hazırlanmış bir öğrenci projesidir; satış yapmaz.

![Ana sayfa](screenshots/home.png)

## Özellikler

- Kitap listesi, kategoriler ve kitap detay sayfası (veriler MySQL'den gelir)
- Üye kaydı ve giriş: şifreler `password_hash` ile saklanır
- Yönetim paneli: kitap ekleme, düzenleme, silme, kapak yükleme, mesajlar ve üyeler
- Veritabanına kaydedilen iletişim formu
- Türkçe / İngilizce dil desteği
- Koyu tema ve mobil uyumlu flex tasarım

## Ekran görüntüleri

| Yönetim paneli | Koyu tema (İngilizce) |
|---|---|
| ![Yönetim paneli](screenshots/admin.png) | ![Koyu tema](screenshots/dark.png) |

| Kitap detayı | Mobil |
|---|---|
| ![Kitap detayı](screenshots/book.png) | <img src="screenshots/mobile.png" alt="Mobil görünüm" width="260"> |

## Kullanılan teknolojiler

PHP 8, MySQL / MariaDB (mysqli), HTML, CSS, JavaScript. Framework kullanılmamıştır.

## Kurulum (XAMPP)

1. `kitabevi` klasörünü `C:\xampp\htdocs\` içine kopyalayın.
2. XAMPP Control Panel'den Apache ve MySQL'i başlatın.
3. `http://localhost/phpmyadmin` adresinde **İçe Aktar** ile `database/kitabevi.sql` dosyasını yükleyin.
   - Dikkat: bu dosya `kitabevi` adlı mevcut bir veritabanını silip yeniden oluşturur.
4. `http://localhost/kitabevi/` adresini açın.

Yönetici girişi: `admin` / `1234`

> Bu bilgiler yalnızca yerel demo içindir. Siteyi internete açmadan önce hem yönetici hem de veritabanı şifresini değiştirin.

## Klasör yapısı

```
database/          Veritabanı dosyası (tablolar ve örnek veriler)
kitabevi/
  config/          Ayarlar
  core/            Temel sınıflar: Auth, Database, Validator, View ...
  repositories/    Bütün SQL sorguları
  views/           HTML şablonları
  lang/            Türkçe ve İngilizce metinler
  assets/          CSS, JavaScript ve resimler
  *.php            Sayfa denetleyicileri
```

Proje Single Responsibility prensibine göre düzenlenmiştir: her dosyanın tek bir görevi vardır.

## Not

Kitap kapakları Open Library'den alınmıştır ve hakları sahiplerine aittir; yalnızca eğitim amacıyla kullanılmıştır.
