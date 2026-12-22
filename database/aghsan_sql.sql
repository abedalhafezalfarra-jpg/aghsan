-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 20 ديسمبر 2026 الساعة 16:36
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aghsan.sql`
--

-- --------------------------------------------------------

--
-- بنية الجدول `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED DEFAULT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `fieldworker_id` int(10) UNSIGNED DEFAULT NULL,
  `customer_first_name` varchar(100) NOT NULL,
  `customer_last_name` varchar(100) NOT NULL,
  `customer_email` varchar(190) NOT NULL,
  `customer_mobile` varchar(40) NOT NULL,
  `booking_city` varchar(120) DEFAULT NULL,
  `booking_region` varchar(120) DEFAULT NULL,
  `booking_address` varchar(255) NOT NULL,
  `instructions` text DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_method` varchar(80) NOT NULL DEFAULT 'cash',
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime DEFAULT NULL,
  `status` enum('pending','confirmed','completed','failed','cancelled','gift_card') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `bookings`
--

INSERT INTO `bookings` (`id`, `admin_id`, `customer_id`, `service_id`, `fieldworker_id`, `customer_first_name`, `customer_last_name`, `customer_email`, `customer_mobile`, `booking_city`, `booking_region`, `booking_address`, `instructions`, `quantity`, `total_price`, `payment_method`, `start_datetime`, `end_datetime`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 6, NULL, 'عبد', 'الحافظ', 'booking_1797695243@local.invalid', '0000000000', 'فلسطين', NULL, 'فلسطين', 'شكرا', 1, 0.00, 'cash', '2026-12-19 09:00:00', NULL, 'pending', '2026-12-19 15:47:23', '2026-12-19 15:47:23');

-- --------------------------------------------------------

--
-- بنية الجدول `booking_custom_field_values`
--

CREATE TABLE `booking_custom_field_values` (
  `id` int(10) UNSIGNED NOT NULL,
  `booking_id` int(10) UNSIGNED NOT NULL,
  `custom_field_id` int(10) UNSIGNED NOT NULL,
  `field_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `custom_fields`
--

CREATE TABLE `custom_fields` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `field_label` varchar(150) NOT NULL,
  `field_key` varchar(100) NOT NULL,
  `field_type` enum('text','textarea','number','select','checkbox','date','file') NOT NULL DEFAULT 'text',
  `helper_text` varchar(255) DEFAULT NULL,
  `accepted_file_types` varchar(150) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_mandatory` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `portal_social_links`
--

CREATE TABLE `portal_social_links` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `platform` enum('facebook','instagram','twitter','youtube','linkedin','tiktok','website') NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(180) NOT NULL,
  `category` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `pricing_type` enum('by_job','by_time') NOT NULL DEFAULT 'by_job',
  `standard_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `min_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hourly_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration_minutes` int(10) UNSIGNED NOT NULL DEFAULT 60,
  `show_in_portal` tinyint(1) NOT NULL DEFAULT 1,
  `allow_gift_card` tinyint(1) NOT NULL DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `attachment_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `services`
--

INSERT INTO `services` (`id`, `admin_id`, `title`, `category`, `description`, `pricing_type`, `standard_price`, `min_price`, `hourly_rate`, `duration_minutes`, `show_in_portal`, `allow_gift_card`, `image_url`, `video_url`, `attachment_url`, `is_active`, `created_at`, `updated_at`) VALUES
(6, 1, 'غسيل  الشاحنات ', 'general', ' برنامج خدمات غسيل الشاحنات\r\nتتطلب أعمال غسيل الشاحنات سريعة الوتيرة حلولاً تساعدك على جدولة المهام وإرسالها\r\nبسرعة وسهولة ، ورؤية الموقع المباشر لشاحنتك على الخريطة.\r\nمع أغصان ، يمكنك القيام بكل هذا وأكثر من ذلك بكثير!', 'by_job', 100.00, 0.00, 0.00, 30, 1, 0, 'uploadphoto/5933.jpg', 'upload/', 'uploadattached/', 1, '2026-12-19 14:40:45', '2026-12-19 14:40:45'),
(8, 1, 'تدريب السباحة', 'general', 'ارتقِ بأعمالك في مجال تدريب السباحة  هي طريقة بسيطة وفعالة لتشغيل وتنمية أعمال تنظيف السجاد وإصلاحه ، مما يتيح لك إدارة استفساراتك وعروض الأسعار والحجوزات والفواتير والمدفوعات بالإضافة إلى عملائك وموظفيك جميعًا في برنامج ثوري واحد ، كل ذلك آمن و آمن في السحابة! عزز تجربة العملاء ، وزد الإنتاجية ، وخلق كفاءة تشغيلية فائقة ، وفي النهاية ، جني المزيد من الإيرادات', 'by_job', 100.00, 0.00, 0.00, 15, 1, 0, 'uploadphoto/', 'upload/', 'uploadattached/', 1, '2026-12-19 14:42:44', '2026-12-19 15:06:05'),
(9, 1, 'تنظيف الشبابيك', 'general', ' ارتقِ بأعمال غسيل النوافذ\r\n\r\nهي طريقة بسيطة وفعالة لإدارة أعمالك في مجال خدمات الهاتف المحمول وتنميتها ، مما يتيح لك إدارة استفساراتك وعروض الأسعار والحجوزات والفواتير والمدفوعات بالإضافة إلى عملائك وموظفيك معًا في برنامج ثوري واحد ، وكل ذلك آمن ومضمون في الغيمة! عزز تجربة العملاء ، وزد الإنتاجية ، وخلق كفاءة تشغيلية فائقة ، وفي النهاية ، جني المزيد من الإيرادات', 'by_job', 100.00, 0.00, 0.00, 15, 1, 0, 'uploadphoto/beautiful-campsite-mountains-with-rv-wooden-bench.jpg', 'upload/', 'uploadattached/', 1, '2026-12-19 14:44:20', '2026-12-19 14:44:20');

-- --------------------------------------------------------

--
-- بنية الجدول `service_custom_fields`
--

CREATE TABLE `service_custom_fields` (
  `service_id` int(10) UNSIGNED NOT NULL,
  `custom_field_id` int(10) UNSIGNED NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role` enum('admin','fieldworker','customer') NOT NULL DEFAULT 'customer',
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `display_name` varchar(150) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `mobile` varchar(40) DEFAULT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `fax` varchar(40) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `region` varchar(120) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `locality` varchar(120) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `business_name` varchar(180) DEFAULT NULL,
  `industry` varchar(120) DEFAULT NULL,
  `team_size` varchar(60) DEFAULT NULL,
  `avg_monthly_revenue` decimal(12,2) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `business_type` enum('fixed_address','mobile_location','online_service') DEFAULT NULL,
  `payment_methods` varchar(255) DEFAULT NULL,
  `currency` varchar(20) NOT NULL DEFAULT 'USD',
  `logo_url` varchar(255) DEFAULT NULL,
  `signature_logo_url` varchar(255) DEFAULT NULL,
  `portal_slug` varchar(150) DEFAULT NULL,
  `portal_meta_title` varchar(180) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `role`, `admin_id`, `first_name`, `last_name`, `display_name`, `email`, `password_hash`, `mobile`, `phone`, `fax`, `country`, `region`, `city`, `locality`, `address`, `avatar_url`, `business_name`, `industry`, `team_size`, `avg_monthly_revenue`, `website`, `business_type`, `payment_methods`, `currency`, `logo_url`, `signature_logo_url`, `portal_slug`, `portal_meta_title`, `is_active`, `is_deleted`, `created_at`, `updated_at`) VALUES
(1, 'admin', NULL, 'عبد الحافظ محمود', 'الفرا', 'عبد الحافظ الفرا', 'abedalhafezfarra300@gmail.com', '$2y$10$EXiTfx1g./ZK7jVpLKVlVucx61/VdasDfM4u3BmbheUExkJyROWW2', '0598085724', '0598085724', NULL, 'Israel', NULL, NULL, NULL, 'فلسطين', NULL, 'شركة أغصان للخدمات', 'cleaning', '1-5', NULL, NULL, NULL, NULL, 'USD', NULL, NULL, 'company-987', NULL, 1, 0, '2026-12-19 14:27:26', '2026-12-20 15:24:34'),
(5, 'customer', NULL, 'khaled', 'mahmoud', 'khaled mahmoud', 'khaled20275@gmail.com', '$2y$10$EzBT/F3p7sih/t7K42IWRuAwmBvej9/.tON6c.cS/4ZTLCeWHYvKe', NULL, '0592123654', NULL, 'لبنان', NULL, 'بيروت', NULL, 'خان يونس', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'USD', NULL, NULL, NULL, NULL, 1, 0, '2026-12-20 14:37:19', '2026-12-20 15:27:57'),
(10, 'fieldworker', NULL, 'khaled', 'mahmoud', 'khaled mahmoud', 'khaled20227@gmail.com', '$2y$10$0A5oJb0egriAg1EM7cFrO.h8tMIGh08b3W7MEancTOGuY7EIha1oy', '', '0592123654', NULL, NULL, NULL, NULL, NULL, 'رفح', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'USD', NULL, NULL, NULL, NULL, 1, 0, '2026-12-20 14:47:54', '2026-12-20 14:48:13'),
(11, 'fieldworker', NULL, 'abd', 'Farra', 'abd Farra', 'abedalhafezfarra12@gmail.com', '$2y$10$t553Kn.emEHg6Ejx7GHJpu1iUBBoljUSLZmayydT0cs4J40bxGG.K', NULL, '0598085724', NULL, NULL, NULL, NULL, NULL, 'خان يونس', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'USD', NULL, NULL, NULL, NULL, 1, 0, '2026-12-20 15:29:33', '2026-12-20 15:29:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bookings_admin` (`admin_id`),
  ADD KEY `fk_bookings_customer` (`customer_id`),
  ADD KEY `fk_bookings_service` (`service_id`),
  ADD KEY `fk_bookings_fieldworker` (`fieldworker_id`);

--
-- Indexes for table `booking_custom_field_values`
--
ALTER TABLE `booking_custom_field_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bcfv_booking` (`booking_id`),
  ADD KEY `fk_bcfv_field` (`custom_field_id`);

--
-- Indexes for table `custom_fields`
--
ALTER TABLE `custom_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_custom_fields_admin` (`admin_id`);

--
-- Indexes for table `portal_social_links`
--
ALTER TABLE `portal_social_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_social_admin` (`admin_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_services_admin` (`admin_id`);

--
-- Indexes for table `service_custom_fields`
--
ALTER TABLE `service_custom_fields`
  ADD PRIMARY KEY (`service_id`,`custom_field_id`),
  ADD KEY `fk_scf_field` (`custom_field_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `portal_slug` (`portal_slug`),
  ADD KEY `fk_users_admin` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `booking_custom_field_values`
--
ALTER TABLE `booking_custom_field_values`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `custom_fields`
--
ALTER TABLE `custom_fields`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `portal_social_links`
--
ALTER TABLE `portal_social_links`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_bookings_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_fieldworker` FOREIGN KEY (`fieldworker_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bookings_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON UPDATE CASCADE;

--
-- قيود الجداول `booking_custom_field_values`
--
ALTER TABLE `booking_custom_field_values`
  ADD CONSTRAINT `fk_bcfv_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bcfv_field` FOREIGN KEY (`custom_field_id`) REFERENCES `custom_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `custom_fields`
--
ALTER TABLE `custom_fields`
  ADD CONSTRAINT `fk_custom_fields_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `portal_social_links`
--
ALTER TABLE `portal_social_links`
  ADD CONSTRAINT `fk_social_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_services_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `service_custom_fields`
--
ALTER TABLE `service_custom_fields`
  ADD CONSTRAINT `fk_scf_field` FOREIGN KEY (`custom_field_id`) REFERENCES `custom_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_scf_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
