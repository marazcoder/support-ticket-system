# Destek Talep Sistemi

PHP PDO ile geliştirilmiş profesyonel destek talep yönetim sistemi.

## Özellikler

- Kullanıcı kayıt/giriş sistemi
- Destek talebi oluşturma ve yönetme
- Kategori ve öncelik seçimi
- Mesajlaşma sistemi
- Dahili notlar (sadece agent'lar görür)
- Durum yönetimi (Açık/Beklemede/Yanıtlandı/Kapatıldı)
- Bilgi bankası
- Admin/Agent/Kullanıcı rolleri
- Responsive tasarım
- Dark tema

## Kurulum

1. XAMPP/WAMP sunucunuzu başlatın
2. `database.sql` dosyasını phpMyAdmin'den içe aktarın
3. `config.php` dosyasında veritabanı ayarlarını düzenleyin
4. Tarayıcıdan `http://localhost/support-ticket-system` adresine gidin

## Varsayılan Giriş

- **Admin:** admin@example.com / password
- **Agent:** agent1@example.com / password
- **Kullanıcı:** user@example.com / password

## Teknolojiler

- PHP 8.x
- MySQL (PDO)
- Bootstrap 5
- Bootstrap Icons

## Lisans

MIT
