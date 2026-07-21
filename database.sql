-- ============================================
-- Destek Talep Sistemi - Veritabanı Yapısı
-- ============================================

CREATE DATABASE IF NOT EXISTS `support_ticket` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE `support_ticket`;

-- Kullanıcılar
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `role` ENUM('admin','agent','user') DEFAULT 'user',
    `avatar` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Destek Talepleri
CREATE TABLE IF NOT EXISTS `tickets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ticket_code` VARCHAR(20) NOT NULL UNIQUE,
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `category` ENUM('genel','teknik','fatura','hesap','oneri') DEFAULT 'genel',
    `priority` ENUM('dusuk','orta','yuksek','acil') DEFAULT 'orta',
    `status` ENUM('acik','yanıtlandı','kapatıldı','beklemede') DEFAULT 'acik',
    `user_id` INT NOT NULL,
    `assigned_to` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`assigned_to`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Talep Mesajları
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ticket_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `is_internal` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Dosyalar
CREATE TABLE IF NOT EXISTS `attachments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `ticket_id` INT NOT NULL,
    `message_id` INT DEFAULT NULL,
    `filename` VARCHAR(255) NOT NULL,
    `filepath` VARCHAR(500) NOT NULL,
    `filesize` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Bilgi Bankası
CREATE TABLE IF NOT EXISTS `knowledge_base` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `content` TEXT NOT NULL,
    `category` VARCHAR(100) DEFAULT NULL,
    `views` INT DEFAULT 0,
    `status` ENUM('published','draft') DEFAULT 'published',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Örnek Veriler
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Kullanıcı', 'admin'),
('agent1', 'agent1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Destek Agent', 'agent'),
('kullanici', 'user@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test Kullanıcı', 'user');

INSERT INTO `tickets` (`ticket_code`, `subject`, `message`, `category`, `priority`, `status`, `user_id`) VALUES
('TKT-2024-001', 'Giriş yapamıyorum', 'Hesabıma giriş yapmaya çalışıyorum ama şifremi kabul etmiyor.', 'teknik', 'yuksek', 'acik', 3),
('TKT-2024-002', 'Fatura bilgilerimi güncellemek istiyorum', 'Firma adımı değiştirmem gerekiyor, nasıl yapabilirim?', 'fatura', 'orta', 'yanıtlandı', 3),
('TKT-2024-003', 'Yeni özellik önerisi', 'Mobil uygulamaya bildirim özelliği eklenmeli.', 'oneri', 'dusuk', 'acik', 3);

INSERT INTO `knowledge_base` (`title`, `content`, `category`, `views`) VALUES
('Şifre nasıl sıfırlanır?', 'Giriş sayfasındaki "Şifremi Unuttum" butonuna tıklayın. E-posta adresinize sıfırlama linki gönderilecektir.', 'Hesap', 156),
('Fatura nasıl indirilir?', 'Panel > Faturalar > İndir butonuna tıklayarak faturalarınızı PDF olarak indirebilirsiniz.', 'Fatura', 89),
('Destek talebi nasıl açılır?', 'Yardım sayfasından "Yeni Talep Oluştur" butonunu kullanarak destek talebi açabilirsiniz.', 'Genel', 234);
