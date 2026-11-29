-- =====================================================================
-- AKILLI RANDEVU YÖNETİM SİSTEMİ - TAM VERİTABANI KURULUM DOSYASI
-- MySQL 8.0+ / InnoDB / utf8mb4
-- phpMyAdmin -> İçe Aktar (Import) ile doğrudan çalıştırılabilir.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `smart_appointment_system`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `smart_appointment_system`;

DROP TABLE IF EXISTS `login_attempts`;
DROP TABLE IF EXISTS `appointment_reviews`;
DROP TABLE IF EXISTS `appointment_logs`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `holidays`;
DROP TABLE IF EXISTS `working_hours`;
DROP TABLE IF EXISTS `appointments`;
DROP TABLE IF EXISTS `staff_services`;
DROP TABLE IF EXISTS `staff`;
DROP TABLE IF EXISTS `services`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- ---------------------------------------------------------------------
-- 1) users
-- ---------------------------------------------------------------------
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(25) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('user','admin') NOT NULL DEFAULT 'user',
    `profile_image` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `email_verified_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role_active` (`role`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2) categories
-- ---------------------------------------------------------------------
CREATE TABLE `categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `image` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_categories_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3) services
-- ---------------------------------------------------------------------
CREATE TABLE `services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `duration_minutes` INT UNSIGNED NOT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_services_category` (`category_id`),
    KEY `idx_services_active` (`is_active`),
    CONSTRAINT `fk_services_category` FOREIGN KEY (`category_id`)
        REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4) staff
-- ---------------------------------------------------------------------
CREATE TABLE `staff` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NULL DEFAULT NULL,
    `phone` VARCHAR(25) NULL DEFAULT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_staff_user` (`user_id`),
    KEY `idx_staff_active` (`is_active`),
    CONSTRAINT `fk_staff_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5) staff_services
-- ---------------------------------------------------------------------
CREATE TABLE `staff_services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `staff_id` BIGINT UNSIGNED NOT NULL,
    `service_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_staff_service` (`staff_id`, `service_id`),
    KEY `idx_ss_service` (`service_id`),
    CONSTRAINT `fk_ss_staff` FOREIGN KEY (`staff_id`)
        REFERENCES `staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ss_service` FOREIGN KEY (`service_id`)
        REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6) appointments
-- ---------------------------------------------------------------------
CREATE TABLE `appointments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_code` VARCHAR(30) NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `service_id` BIGINT UNSIGNED NOT NULL,
    `staff_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `appointment_date` DATE NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `status` ENUM('pending','confirmed','cancelled','completed','rejected','no_show') NOT NULL DEFAULT 'pending',
    `user_note` TEXT NULL DEFAULT NULL,
    `admin_note` TEXT NULL DEFAULT NULL,
    `cancellation_reason` TEXT NULL DEFAULT NULL,
    `cancelled_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `cancelled_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_appointments_code` (`appointment_code`),
    KEY `idx_appointments_user_date` (`user_id`, `appointment_date`),
    KEY `idx_appointments_staff_date` (`staff_id`, `appointment_date`),
    KEY `idx_appointments_status_date` (`status`, `appointment_date`),
    KEY `idx_appointments_service` (`service_id`),
    KEY `idx_appointments_slot` (`staff_id`, `appointment_date`, `start_time`, `end_time`, `status`),
    CONSTRAINT `fk_appointments_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_service` FOREIGN KEY (`service_id`)
        REFERENCES `services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_staff` FOREIGN KEY (`staff_id`)
        REFERENCES `staff` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_appointments_cancelled_by` FOREIGN KEY (`cancelled_by`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7) working_hours
-- ---------------------------------------------------------------------
CREATE TABLE `working_hours` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `staff_id` BIGINT UNSIGNED NOT NULL,
    `day_of_week` TINYINT UNSIGNED NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_wh_staff_day` (`staff_id`, `day_of_week`),
    KEY `idx_wh_staff_day` (`staff_id`, `day_of_week`),
    CONSTRAINT `fk_wh_staff` FOREIGN KEY (`staff_id`)
        REFERENCES `staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8) holidays
-- ---------------------------------------------------------------------
CREATE TABLE `holidays` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `staff_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `holiday_date` DATE NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_holidays_staff_date` (`staff_id`, `holiday_date`),
    CONSTRAINT `fk_holidays_staff` FOREIGN KEY (`staff_id`)
        REFERENCES `staff` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9) notifications
-- ---------------------------------------------------------------------
CREATE TABLE `notifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `appointment_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `type` ENUM('appointment','cancellation','reminder','system') NOT NULL DEFAULT 'system',
    `is_read` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notifications_user_read` (`user_id`, `is_read`),
    KEY `idx_notifications_appointment` (`appointment_id`),
    CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_notifications_appointment` FOREIGN KEY (`appointment_id`)
        REFERENCES `appointments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10) appointment_logs
-- ---------------------------------------------------------------------
CREATE TABLE `appointment_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `old_status` VARCHAR(30) NULL DEFAULT NULL,
    `new_status` VARCHAR(30) NULL DEFAULT NULL,
    `description` TEXT NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_logs_appointment_created` (`appointment_id`, `created_at`),
    CONSTRAINT `fk_logs_appointment` FOREIGN KEY (`appointment_id`)
        REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10b) appointment_reviews - tamamlanan randevulara kullanıcı puanı/yorumu
-- ---------------------------------------------------------------------
CREATE TABLE `appointment_reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `appointment_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `rating` TINYINT UNSIGNED NOT NULL,
    `comment` TEXT NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_review_appointment` (`appointment_id`),
    KEY `idx_reviews_user` (`user_id`),
    CONSTRAINT `fk_reviews_appointment` FOREIGN KEY (`appointment_id`)
        REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `chk_reviews_rating` CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11) settings
-- ---------------------------------------------------------------------
CREATE TABLE `settings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(150) NOT NULL,
    `setting_value` TEXT NULL DEFAULT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12) password_resets
-- ---------------------------------------------------------------------
CREATE TABLE `password_resets` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `token_hash` VARCHAR(255) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `used_at` DATETIME NULL DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_password_resets_user` (`user_id`),
    KEY `idx_password_resets_hash` (`token_hash`),
    CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Ek güvenlik tablosu: giriş denemesi / kilit mekanizması
-- ---------------------------------------------------------------------
CREATE TABLE `login_attempts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `attempt_key` VARCHAR(190) NOT NULL,
    `attempts` INT UNSIGNED NOT NULL DEFAULT 0,
    `locked_until` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_login_attempts_key` (`attempt_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- BAŞLANGIÇ AYARLARI
-- =====================================================================
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Akıllı Randevu'),
('site_logo', ''),
('site_email', 'info@akillirandevu.com'),
('site_phone', '+90 532 000 00 00'),
('site_address', 'Atatürk Bulvarı No: 123, İstanbul'),
('appointment_cancellation_limit', '24'),
('appointment_advance_days', '60'),
('default_slot_interval', '30'),
('timezone', 'Europe/Istanbul'),
('items_per_page', '10'),
('admin_password_change_required', '1'),
('maintenance_mode', '0');

-- =====================================================================
-- ÖRNEK KATEGORİLER
-- =====================================================================
INSERT INTO `categories` (`id`, `name`, `description`, `image`, `is_active`) VALUES
(1, 'Sağlık', 'Muayene, tetkik ve hastane hizmetleri.', '', 1),
(2, 'Güzellik & Bakım', 'Saç, cilt ve kişisel bakım hizmetleri.', '', 1),
(3, 'Danışmanlık', 'Kariyer, hukuk ve iş danışmanlığı.', '', 1),
(4, 'Eğitim', 'Özel ders ve birebir eğitim hizmetleri.', '', 1);

-- =====================================================================
-- ÖRNEK HİZMETLER
-- =====================================================================
INSERT INTO `services` (`id`, `category_id`, `name`, `description`, `duration_minutes`, `price`, `is_active`) VALUES
(1, 1, 'Genel Muayene', 'Genel sağlık kontrolü ve muayene.', 30, 500.00, 1),
(2, 1, 'Diş Muayenesi', 'Diş sağlığı kontrolü ve temizlik.', 30, 400.00, 1),
(3, 1, 'Kan Alma', 'Laboratuvar tetkikleri için kan alma işlemi.', 15, 150.00, 1),
(4, 2, 'Saç Kesimi', 'Profesyonel saç kesimi ve şekillendirme.', 30, 300.00, 1),
(5, 2, 'Manikür', 'El ve tırnak bakımı.', 45, 250.00, 1),
(6, 2, 'Cilt Bakımı', 'Derinlemesine cilt bakım uygulaması.', 60, 700.00, 1),
(7, 3, 'Kariyer Danışmanlığı', 'Kariyer planlama ve CV değerlendirme.', 60, 900.00, 1),
(8, 3, 'Hukuki Danışmanlık', 'Avukat ile birebir hukuki görüşme.', 45, 1200.00, 1),
(9, 4, 'Özel Ders', 'Matematik, Türkçe ve İngilizce özel ders.', 60, 600.00, 1);

-- =====================================================================
-- ÖRNEK HESAPLAR
-- Şifreler bcrypt (password_hash) ile hashed olarak saklanır.
-- Yönetici: admin@randevu.com / Admin123!  (İlk girişte değiştirilir)
-- Kullanıcı: demo@randevu.com / Demo123!
-- =====================================================================
INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `role`, `profile_image`, `is_active`, `email_verified_at`) VALUES
(1, 'Sistem Yöneticisi', 'admin@randevu.com', '+90 532 000 00 01', '$2y$12$K8SKENL7HkxtyOGMMvBR5OlvPQs9WH.izA2/frfRQ9uKHKkkLb0Zy', 'admin', NULL, 1, NOW()),
(2, 'Demo Kullanıcı', 'demo@randevu.com', '+90 532 111 22 33', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(3, 'Ayşe Yılmaz', 'ayse@example.com', '+90 533 444 55 66', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(7, 'Elif Kaya', 'elif@example.com', '+90 534 111 22 33', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(8, 'Mert Doğan', 'mert@example.com', '+90 534 222 33 44', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(9, 'Selin Arslan', 'selin@example.com', '+90 534 333 44 55', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(10, 'Burak Şahin', 'burak@example.com', '+90 534 444 55 66', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW()),
(11, 'Deniz Çelik', 'deniz@example.com', '+90 534 555 66 77', '$2y$12$pXf31jFPVhvc8nFBAu5OE.m/pR0hVoZy6g5d16UMJtX1.JwQVOkwm', 'user', NULL, 1, NOW());

-- =====================================================================
-- ÖRNEK PERSONELLER
-- =====================================================================
INSERT INTO `staff` (`id`, `user_id`, `full_name`, `email`, `phone`, `description`, `is_active`) VALUES
(1, NULL, 'Dr. Mehmet Kaya', 'mehmet.kaya@akillirandevu.com', '+90 532 100 10 10', 'Genel muayene ve diş hekimliği uzmanı.', 1),
(2, NULL, 'Zeynep Demir', 'zeynep.demir@akillirandevu.com', '+90 532 200 20 20', 'Güzellik ve cilt bakım uzmanı.', 1),
(3, NULL, 'Av. Can Öztürk', 'can.ozturk@akillirandevu.com', '+90 532 300 30 30', 'Kariyer ve hukuki danışman.', 1),
(4, NULL, 'Dr. Deniz Aksoy', 'deniz.aksoy@akillirandevu.com', '+90 532 400 40 40', 'Diş muayenesi ve kan alma işlemleri uzmanı.', 1),
(5, NULL, 'Ece Yılmaz', 'ece.yilmaz@akillirandevu.com', '+90 532 500 50 50', 'Manikür ve cilt bakımı uzmanı.', 1),
(6, NULL, 'Emre Çelik', 'emre.celik@akillirandevu.com', '+90 532 600 60 60', 'Kariyer danışmanı ve özel ders eğitmeni.', 1);

INSERT INTO `staff_services` (`staff_id`, `service_id`) VALUES
(1, 1), (1, 2), (1, 3),
(2, 4), (2, 5), (2, 6),
(3, 7), (3, 8), (3, 9),
(4, 2), (4, 3),
(5, 5), (5, 6),
(6, 7), (6, 9);

-- =====================================================================
-- ÇALIŞMA SAATLERİ (1=Pazartesi ... 7=Pazar)
-- =====================================================================
INSERT INTO `working_hours` (`staff_id`, `day_of_week`, `start_time`, `end_time`, `is_active`)
SELECT s.id, d.day_of_week, '09:00:00', '17:00:00', 1
FROM `staff` s
CROSS JOIN (
    SELECT 1 AS day_of_week UNION ALL SELECT 2 UNION ALL SELECT 3
    UNION ALL SELECT 4 UNION ALL SELECT 5
) d;

INSERT INTO `working_hours` (`staff_id`, `day_of_week`, `start_time`, `end_time`, `is_active`)
SELECT s.id, 6, '09:00:00', '13:00:00', 1 FROM `staff` s;

-- =====================================================================
-- TATİL GÜNLERİ
-- =====================================================================
INSERT INTO `holidays` (`staff_id`, `holiday_date`, `title`, `description`) VALUES
(NULL, '2026-12-24', 'Yıl Sonu Kapalı Günü', 'Tüm personel için kapalı gün.'),
(NULL, '2027-01-01', 'Yılbaşı', 'Tüm personel için kapalı gün.'),
(2, '2026-12-10', 'Eğitim Semineri', 'Zeynep Demir için kapalı gün.');

-- =====================================================================
-- ÖRNEK RANDEVULAR (çakışma yok)
-- =====================================================================
INSERT INTO `appointments` (`id`, `appointment_code`, `user_id`, `service_id`, `staff_id`, `appointment_date`, `start_time`, `end_time`, `status`, `user_note`, `created_at`) VALUES
(1, 'RND-2026-0001', 2, 1, 1, '2026-12-02', '10:00:00', '10:30:00', 'confirmed', 'Düzenli kontrol için.', '2026-11-28 09:15:00'),
(2, 'RND-2026-0002', 2, 7, 3, '2026-12-05', '14:00:00', '15:00:00', 'pending', 'CV değerlendirmek istiyorum.', '2026-11-28 14:20:00'),
(3, 'RND-2026-0003', 2, 4, 2, '2026-11-20', '11:00:00', '11:30:00', 'completed', NULL, '2026-11-15 10:00:00'),
(4, 'RND-2026-0004', 2, 5, 2, '2026-11-25', '12:00:00', '12:45:00', 'cancelled', 'Planım değişti.', '2026-11-22 16:40:00'),
(5, 'RND-2026-0005', 3, 2, 1, '2026-12-03', '09:30:00', '10:00:00', 'pending', NULL, '2026-11-29 08:30:00'),
(6, 'RND-2026-0006', 7, 1, 1, '2026-11-27', '09:00:00', '09:30:00', 'confirmed', 'Yıllık kontrol.', '2026-11-26 10:10:00'),
(7, 'RND-2026-0007', 8, 2, 1, '2026-11-28', '11:00:00', '11:30:00', 'completed', NULL, '2026-11-25 13:40:00'),
(8, 'RND-2026-0008', 9, 3, 1, '2026-12-04', '13:00:00', '13:30:00', 'pending', 'Tahlil sonucu için.', '2026-11-29 09:05:00'),
(9, 'RND-2026-0009', 10, 4, 2, '2026-11-27', '14:00:00', '14:30:00', 'confirmed', NULL, '2026-11-26 15:20:00'),
(10, 'RND-2026-0010', 11, 5, 2, '2026-12-01', '10:00:00', '10:45:00', 'pending', NULL, '2026-11-28 11:45:00'),
(11, 'RND-2026-0011', 7, 6, 2, '2026-12-08', '15:00:00', '16:00:00', 'pending', 'Cilt bakımı paketi.', '2026-11-29 12:00:00'),
(12, 'RND-2026-0012', 8, 7, 3, '2026-11-26', '10:00:00', '11:00:00', 'completed', NULL, '2026-11-24 16:30:00'),
(13, 'RND-2026-0013', 9, 8, 3, '2026-12-09', '13:30:00', '14:30:00', 'pending', 'Sözleşme incelemesi.', '2026-11-29 14:10:00'),
(14, 'RND-2026-0014', 10, 9, 3, '2026-12-11', '11:00:00', '12:00:00', 'no_show', NULL, '2026-11-27 09:50:00'),
(15, 'RND-2026-0015', 11, 1, 1, '2026-12-16', '12:00:00', '12:30:00', 'pending', NULL, '2026-11-29 15:00:00');

UPDATE `appointments`
SET `cancellation_reason` = 'Planım değişti.', `cancelled_by` = 2, `cancelled_at` = '2026-11-24 11:00:00'
WHERE `id` = 4;

-- =====================================================================
-- ÖRNEK PUAN VE YORUMLAR (tamamlanan randevular)
-- =====================================================================
INSERT INTO `appointment_reviews` (`appointment_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(3, 2, 5, 'Randevu çok sorunsuzdu, personel oldukça ilgiliydi. Teşekkürler.', '2026-11-21 09:30:00'),
(7, 8, 4, 'Beklediğim gibi bir hizmet aldım, zamanlama çok iyiydi.', '2026-11-29 10:15:00'),
(12, 8, 5, 'Danışmanımız sorunumuzu çözdü, kesinlikle tavsiye ederim.', '2026-11-28 17:40:00');

-- =====================================================================
-- BİLDİRİMLER VE RANDEVU KAYITLARI
-- =====================================================================
INSERT INTO `notifications` (`user_id`, `appointment_id`, `title`, `message`, `type`, `is_read`) VALUES
(2, 1, 'Randevunuz onaylandı', 'RND-2026-0001 numaralı randevunuz onaylandı. 02.12.2026 10:00', 'appointment', 1),
(2, 2, 'Randevu talebiniz alındı', 'RND-2026-0002 numaralı randevunuz onay bekliyor.', 'appointment', 0),
(2, 4, 'Randevunuz iptal edildi', 'RND-2026-0004 numaralı randevunuz iptal edildi.', 'cancellation', 1),
(3, 5, 'Randevu talebiniz alındı', 'RND-2026-0005 numaralı randevunuz onay bekliyor.', 'appointment', 0);

INSERT INTO `appointment_logs` (`appointment_id`, `user_id`, `action`, `old_status`, `new_status`, `description`) VALUES
(1, 2, 'created', NULL, 'pending', 'Randevu oluşturuldu.'),
(1, 1, 'status_changed', 'pending', 'confirmed', 'Randevu onaylandı.'),
(2, 2, 'created', NULL, 'pending', 'Randevu oluşturuldu.'),
(3, 2, 'created', NULL, 'pending', 'Randevu oluşturuldu.'),
(3, 1, 'status_changed', 'confirmed', 'completed', 'Randevu tamamlandı.'),
(4, 2, 'created', NULL, 'pending', 'Randevu oluşturuldu.'),
(4, 2, 'cancelled', 'pending', 'cancelled', 'Planım değişti.'),
(5, 3, 'created', NULL, 'pending', 'Randevu oluşturuldu.');

-- =====================================================================
-- KURULUM SONRASI YAPILACAKLAR
-- 1) .env dosyasını .env.example'dan kopyalayıp DB bilgilerinizi girin.
-- 2) Admin ilk girişte şifresini değiştirmelidir (Admin123!).
-- 3) Demo giriş: demo@randevu.com / Demo123!
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 1;
