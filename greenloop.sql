-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Aug 21, 2026 at 11:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `greenloop`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `house_code` varchar(40) NOT NULL,
  `line1` varchar(255) NOT NULL,
  `line2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL DEFAULT 'Tamil Nadu',
  `pincode` varchar(12) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 1,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `house_code`, `line1`, `line2`, `city`, `state`, `pincode`, `latitude`, `longitude`, `zone_id`, `is_default`, `meta_json`, `created_at`, `updated_at`) VALUES
(1, 2, 'GL-CHN-1001', '14, Usman Road', NULL, 'Chennai', 'Tamil Nadu', '600017', NULL, NULL, 1, 1, NULL, '2026-08-20 11:12:29', NULL),
(2, 3, 'GL-CHN-1002', '22, 2nd Avenue', NULL, 'Chennai', 'Tamil Nadu', '600040', NULL, NULL, 2, 1, NULL, '2026-08-20 11:12:29', NULL),
(4, 8, 'GL-CHE-9438', 'periyarbustaand', NULL, 'Chennai', 'Tamil Nadu', '625011', NULL, NULL, 1, 1, NULL, '2026-08-21 04:16:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `entity_type` varchar(50) DEFAULT NULL,
  `entity_id` varchar(50) DEFAULT NULL,
  `details_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`details_json`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_items`
--

CREATE TABLE `collection_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `pickup_request_id` int(10) UNSIGNED NOT NULL,
  `waste_category_id` int(10) UNSIGNED NOT NULL,
  `weight_kg` decimal(10,3) NOT NULL,
  `rate_per_unit_used` decimal(10,2) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `is_recyclable` tinyint(1) NOT NULL DEFAULT 1,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collection_items`
--

INSERT INTO `collection_items` (`id`, `pickup_request_id`, `waste_category_id`, `weight_kg`, `rate_per_unit_used`, `amount`, `is_recyclable`, `meta_json`, `created_at`) VALUES
(1, 1, 1, 10.000, 13.00, 130.00, 1, NULL, '2026-08-20 11:12:29'),
(2, 1, 3, 3.000, 15.00, 45.00, 1, NULL, '2026-08-20 11:12:29'),
(3, 1, 7, 8.500, 5.00, 42.50, 0, NULL, '2026-08-20 11:12:29'),
(4, 5, 1, 2.000, 13.00, 26.00, 1, NULL, '2026-08-21 03:48:10'),
(5, 5, 2, 1.000, 8.00, 8.00, 1, NULL, '2026-08-21 03:48:10'),
(6, 5, 3, 1.999, 15.00, 29.99, 1, NULL, '2026-08-21 03:48:10'),
(7, 5, 7, 10.000, 5.00, 50.00, 0, NULL, '2026-08-21 03:48:10'),
(8, 2, 1, 10.000, 13.00, 130.00, 1, NULL, '2026-08-21 03:51:34'),
(9, 3, 1, 10.000, 12.00, 120.00, 1, NULL, '2026-08-21 03:57:08'),
(10, 6, 1, 10.000, 13.00, 130.00, 1, NULL, '2026-08-21 04:18:08'),
(11, 6, 7, 5.000, 5.00, 25.00, 0, NULL, '2026-08-21 04:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `collector_profiles`
--

CREATE TABLE `collector_profiles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `fleet_admin_id` int(10) UNSIGNED DEFAULT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `vehicle_no` varchar(40) DEFAULT NULL,
  `is_on_duty` tinyint(1) NOT NULL DEFAULT 0,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 5.00,
  `documents_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents_json`)),
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `collector_profiles`
--

INSERT INTO `collector_profiles` (`id`, `user_id`, `zone_id`, `fleet_admin_id`, `vehicle_type`, `vehicle_no`, `is_on_duty`, `rating_avg`, `documents_json`, `meta_json`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 6, 'Auto', 'TN09AB1234', 0, 4.80, NULL, NULL, '2026-08-20 11:12:29', '2026-08-21 05:20:23'),
(2, 5, 2, 6, 'Bike', 'TN09CD5678', 1, 4.90, NULL, NULL, '2026-08-20 11:12:29', '2026-08-21 03:56:50');

-- --------------------------------------------------------

--
-- Table structure for table `custom_field_definitions`
--

CREATE TABLE `custom_field_definitions` (
  `id` int(10) UNSIGNED NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `field_key` varchar(100) NOT NULL,
  `field_label` varchar(150) NOT NULL,
  `field_type` enum('text','number','boolean','date','select','json') NOT NULL DEFAULT 'text',
  `options_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options_json`)),
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `disputes`
--

CREATE TABLE `disputes` (
  `id` int(10) UNSIGNED NOT NULL,
  `raised_by_id` int(10) UNSIGNED NOT NULL,
  `pickup_request_id` int(10) UNSIGNED DEFAULT NULL,
  `invoice_id` int(10) UNSIGNED DEFAULT NULL,
  `reason` text NOT NULL,
  `status` enum('OPEN','IN_REVIEW','RESOLVED','REJECTED') NOT NULL DEFAULT 'OPEN',
  `resolution_note` text DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `disputes`
--

INSERT INTO `disputes` (`id`, `raised_by_id`, `pickup_request_id`, `invoice_id`, `reason`, `status`, `resolution_note`, `meta_json`, `created_at`, `resolved_at`) VALUES
(1, 8, 6, NULL, 'why are  deactivate my acoount bro', 'REJECTED', 'dont ask me like this bro', NULL, '2026-08-21 04:25:02', '2026-08-21 09:55:48');

-- --------------------------------------------------------

--
-- Table structure for table `feature_flags`
--

CREATE TABLE `feature_flags` (
  `id` int(10) UNSIGNED NOT NULL,
  `flag_key` varchar(100) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `description` varchar(255) DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feature_flags`
--

INSERT INTO `feature_flags` (`id`, `flag_key`, `is_enabled`, `description`, `meta_json`, `updated_at`) VALUES
(1, 'otp_login', 1, 'Phone OTP login (demo codes accepted)', NULL, NULL),
(2, 'google_sso', 0, 'Google SSO (expand later)', NULL, NULL),
(3, 'live_tracking', 1, 'Show live collector tracking UI', NULL, NULL),
(4, 'offline_collector', 0, 'Offline-first collector sync', NULL, NULL),
(5, 'pdf_invoices', 1, 'Generate HTML/PDF invoices', NULL, NULL),
(6, 'tamil_language', 1, 'Tamil language toggle', NULL, NULL),
(7, 'iot_scales', 0, 'Bluetooth scale integration hook', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `billing_month` char(7) NOT NULL,
  `total_weight_kg` decimal(12,3) NOT NULL DEFAULT 0.000,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `wallet_offset` decimal(12,2) NOT NULL DEFAULT 0.00,
  `net_payable` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('PENDING','PAID','OVERDUE','WAIVED') NOT NULL DEFAULT 'PENDING',
  `pdf_path` varchar(255) DEFAULT NULL,
  `line_items_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`line_items_json`)),
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `generated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `customer_id`, `billing_month`, `total_weight_kg`, `total_amount`, `wallet_offset`, `net_payable`, `status`, `pdf_path`, `line_items_json`, `meta_json`, `generated_at`, `paid_at`) VALUES
(1, 2, '2026-08', 8.500, 42.50, 42.50, 0.00, 'PAID', NULL, '{\"source\":\"monthly_billing\",\"month\":\"2026-08\"}', NULL, '2026-08-20 11:16:59', NULL),
(2, 8, '2026-08', 5.000, 25.00, 0.00, 25.00, 'PENDING', NULL, '{\"source\":\"monthly_billing\",\"month\":\"2026-08\"}', NULL, '2026-08-21 06:45:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `body` text NOT NULL,
  `channel` enum('sms','push','email','in-app') NOT NULL DEFAULT 'in-app',
  `read_at` datetime DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `title`, `body`, `channel`, `read_at`, `meta_json`, `created_at`) VALUES
(1, 2, 'Wallet credited', '₹175.00 added for your recyclable pickup.', 'in-app', NULL, NULL, '2026-08-20 11:12:29'),
(2, 2, 'Pickup assigned', 'Suresh is assigned for your next-day pickup.', 'in-app', NULL, NULL, '2026-08-20 11:12:29'),
(3, 4, 'New job nearby', 'Instant pickup requested in Ward 12.', 'in-app', NULL, NULL, '2026-08-20 11:12:29'),
(4, 2, 'Monthly bill ready', 'Your non-recyclable bill for 2026-08 is ₹0.00.', 'in-app', NULL, NULL, '2026-08-20 11:16:59'),
(5, 2, 'Wallet credited', '₹63.99 added for pickup #5', 'in-app', NULL, NULL, '2026-08-21 03:48:10'),
(6, 2, 'Wallet credited', '₹130.00 added for pickup #2', 'in-app', NULL, NULL, '2026-08-21 03:51:34'),
(7, 3, 'Wallet credited', '₹120.00 added for pickup #3', 'in-app', NULL, NULL, '2026-08-21 03:57:08'),
(8, 8, 'Wallet credited', '₹130.00 added for pickup #6', 'in-app', NULL, NULL, '2026-08-21 04:18:08'),
(9, 8, 'Monthly bill ready', 'Your non-recyclable bill for 2026-08 is ₹25.00.', 'in-app', NULL, NULL, '2026-08-21 06:45:01');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `phone` varchar(20) NOT NULL,
  `code` varchar(10) NOT NULL,
  `purpose` varchar(30) NOT NULL DEFAULT 'login',
  `expires_at` datetime NOT NULL,
  `consumed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pickup_requests`
--

CREATE TABLE `pickup_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `address_id` int(10) UNSIGNED NOT NULL,
  `request_type` enum('INSTANT','NEXT_DAY','RECURRING') NOT NULL DEFAULT 'INSTANT',
  `scheduled_for` datetime DEFAULT NULL,
  `recurrence_rule` varchar(100) DEFAULT NULL,
  `status` enum('REQUESTED','ASSIGNED','EN_ROUTE','COLLECTED','CANCELLED','DISPUTED') NOT NULL DEFAULT 'REQUESTED',
  `collector_id` int(10) UNSIGNED DEFAULT NULL,
  `collected_at` datetime DEFAULT NULL,
  `proof_photo_url` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pickup_requests`
--

INSERT INTO `pickup_requests` (`id`, `customer_id`, `address_id`, `request_type`, `scheduled_for`, `recurrence_rule`, `status`, `collector_id`, `collected_at`, `proof_photo_url`, `notes`, `meta_json`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'INSTANT', '2026-08-20 16:42:29', NULL, 'COLLECTED', 1, '2026-08-18 16:42:29', NULL, NULL, NULL, '2026-08-20 11:12:29', NULL),
(2, 2, 1, 'NEXT_DAY', '2026-08-21 16:42:29', NULL, 'COLLECTED', 1, '2026-08-21 09:21:34', NULL, NULL, NULL, '2026-08-20 11:12:29', '2026-08-21 03:51:34'),
(3, 3, 2, 'INSTANT', '2026-08-20 16:42:29', NULL, 'COLLECTED', 2, '2026-08-21 09:27:08', NULL, NULL, NULL, '2026-08-20 11:12:29', '2026-08-21 03:57:08'),
(5, 2, 1, 'INSTANT', NULL, NULL, 'COLLECTED', 1, '2026-08-21 09:18:10', NULL, 'Please collect recyclable waste from the gate. Preferred time: 10 AM to 12 PM.', NULL, '2026-08-21 03:46:51', '2026-08-21 03:48:10'),
(6, 8, 4, 'INSTANT', NULL, NULL, 'COLLECTED', 1, '2026-08-21 09:48:08', NULL, 'please take my wastes i have a lot of wastes bro bro do it immediatly', NULL, '2026-08-21 04:16:51', '2026-08-21 04:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `banner_url` varchar(255) DEFAULT NULL,
  `type` enum('WALLET_BONUS_PERCENT','FLAT_BONUS','BILL_DISCOUNT_PERCENT','REFERRAL') NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `target_zone_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `title`, `description`, `banner_url`, `type`, `value`, `starts_at`, `ends_at`, `target_zone_id`, `is_active`, `meta_json`, `created_at`) VALUES
(1, 'Monsoon Segregation Bonus', 'Get 10% extra wallet credit on recyclables this month.', NULL, 'WALLET_BONUS_PERCENT', 10.00, '2026-08-01 00:00:00', '2026-08-31 23:59:59', NULL, 1, NULL, '2026-08-20 11:12:29'),
(2, 'Referral Welcome', '₹50 bonus when your friend completes first pickup.', NULL, 'REFERRAL', 50.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', NULL, 1, NULL, '2026-08-20 11:12:29'),
(3, 'Zero Miss Loyalty', '5% off monthly bill after 3 clean months.', NULL, 'BILL_DISCOUNT_PERCENT', 5.00, '2026-01-01 00:00:00', '2026-12-31 23:59:59', NULL, 1, NULL, '2026-08-20 11:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `rate_cards`
--

CREATE TABLE `rate_cards` (
  `id` int(10) UNSIGNED NOT NULL,
  `waste_category_id` int(10) UNSIGNED NOT NULL,
  `zone_id` int(10) UNSIGNED DEFAULT NULL,
  `rate_per_unit` decimal(10,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'INR',
  `effective_from` date NOT NULL,
  `effective_to` date DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rate_cards`
--

INSERT INTO `rate_cards` (`id`, `waste_category_id`, `zone_id`, `rate_per_unit`, `currency`, `effective_from`, `effective_to`, `created_by`, `notes`, `meta_json`, `created_at`) VALUES
(1, 1, NULL, 12.00, 'INR', '2026-01-01', NULL, NULL, 'Default newspaper rate', NULL, '2026-08-20 11:12:29'),
(2, 2, NULL, 8.00, 'INR', '2026-01-01', NULL, NULL, 'Default cardboard rate', NULL, '2026-08-20 11:12:29'),
(3, 3, NULL, 15.00, 'INR', '2026-01-01', NULL, NULL, 'Default plastic rate', NULL, '2026-08-20 11:12:29'),
(4, 4, NULL, 6.00, 'INR', '2026-01-01', NULL, NULL, 'Default glass rate', NULL, '2026-08-20 11:12:29'),
(5, 5, NULL, 420.00, 'INR', '2026-01-01', NULL, NULL, 'Default copper rate', NULL, '2026-08-20 11:12:29'),
(6, 6, NULL, 35.00, 'INR', '2026-01-01', NULL, NULL, 'Default e-waste rate', NULL, '2026-08-20 11:12:29'),
(7, 7, NULL, 5.00, 'INR', '2026-01-01', NULL, NULL, 'Non-recyclable service fee per kg', NULL, '2026-08-20 11:12:29'),
(8, 1, 1, 13.00, 'INR', '2026-01-01', NULL, NULL, 'T. Nagar newspaper premium', NULL, '2026-08-20 11:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(10) UNSIGNED NOT NULL,
  `pickup_request_id` int(10) UNSIGNED NOT NULL,
  `given_by_id` int(10) UNSIGNED NOT NULL,
  `received_by_id` int(10) UNSIGNED NOT NULL,
  `stars` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `value_type` enum('string','number','boolean','json') NOT NULL DEFAULT 'string',
  `group_name` varchar(50) NOT NULL DEFAULT 'general',
  `description` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `value_type`, `group_name`, `description`, `updated_at`, `created_at`) VALUES
(1, 'app_name', 'GreenLoop', 'string', 'branding', 'Application display name', NULL, '2026-08-20 11:12:29'),
(2, 'currency', 'INR', 'string', 'finance', 'Default currency', NULL, '2026-08-20 11:12:29'),
(3, 'billing_day', '1', 'number', 'billing', 'Day of month to generate invoices', NULL, '2026-08-20 11:12:29'),
(4, 'dispute_window_hours', '48', 'number', 'ops', 'Hours allowed to raise a dispute', NULL, '2026-08-20 11:12:29'),
(5, 'default_language', 'en', 'string', 'i18n', 'Default UI language', NULL, '2026-08-20 11:12:29'),
(6, 'theme', 'western', 'string', 'branding', 'UI theme key', NULL, '2026-08-20 11:12:29'),
(7, 'wallet_min_withdrawal', '100', 'number', 'finance', 'Minimum withdrawal amount', NULL, '2026-08-20 11:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role` enum('CUSTOMER','COLLECTOR','FLEET_ADMIN','ADMIN','SUPER_ADMIN','GOV_VIEWER') NOT NULL DEFAULT 'CUSTOMER',
  `full_name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `language` varchar(10) NOT NULL DEFAULT 'en',
  `referral_code` varchar(20) DEFAULT NULL,
  `referred_by_id` int(10) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `wallet_offset_opt_in` tinyint(1) NOT NULL DEFAULT 0,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `preferences_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`preferences_json`)),
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `full_name`, `phone`, `email`, `password_hash`, `avatar_url`, `language`, `referral_code`, `referred_by_id`, `is_active`, `wallet_offset_opt_in`, `meta_json`, `preferences_json`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'SUPER_ADMIN', 'GreenLoop Admin', '9000000001', 'admin@greenloop.local', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'en', 'ADMIN01', NULL, 1, 0, NULL, NULL, '2026-08-21 13:44:56', '2026-08-20 11:12:29', '2026-08-21 08:14:56'),
(2, 'CUSTOMER', 'Priya Raman', '9000000002', 'priya@example.com', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'en', 'PRIYA22', NULL, 1, 1, NULL, NULL, '2026-08-21 13:38:49', '2026-08-20 11:12:29', '2026-08-21 08:08:49'),
(3, 'CUSTOMER', 'Arun Kumar', '9000000003', 'arun@example.com', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'ta', 'ARUN33', NULL, 1, 0, NULL, NULL, '2026-08-21 09:41:55', '2026-08-20 11:12:29', '2026-08-21 04:11:55'),
(4, 'COLLECTOR', 'Suresh Collector', '9000000004', 'suresh@greenloop.local', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'en', 'COLL01', NULL, 1, 0, NULL, NULL, '2026-08-21 13:39:38', '2026-08-20 11:12:29', '2026-08-21 08:09:38'),
(5, 'COLLECTOR', 'Meena Collector', '9000000005', 'meena@greenloop.local', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'ta', 'COLL02', NULL, 1, 0, NULL, NULL, '2026-08-21 09:26:29', '2026-08-20 11:12:29', '2026-08-21 03:56:29'),
(6, 'FLEET_ADMIN', 'Fleet Manager', '9000000006', 'fleet@greenloop.local', '$2y$10$oXjJIT1xzMXwcnvSAZEKROcaZ.ZfYnpPrJXFIRWmn2375kTdHRPBq', NULL, 'en', 'FLEET1', NULL, 1, 0, NULL, NULL, '2026-08-21 13:39:58', '2026-08-20 11:12:29', '2026-08-21 08:09:58'),
(8, 'CUSTOMER', 'Mohammed Abuthahir', '08012693457', 'abuthahirmohammed6@gmail.com', '$2y$10$o0PhUQg03XW3CA3u3Tn7uO7MztivMUDYAynkOAwT4GF/Kz.wXYS7q', NULL, 'en', 'MOHA55', NULL, 1, 0, NULL, NULL, '2026-08-21 09:56:03', '2026-08-21 04:16:06', '2026-08-21 04:26:03');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `currency` char(3) NOT NULL DEFAULT 'INR',
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `currency`, `meta_json`, `updated_at`, `created_at`) VALUES
(1, 2, 396.99, 'INR', NULL, '2026-08-21 03:51:34', '2026-08-20 11:12:29'),
(2, 3, 200.00, 'INR', NULL, '2026-08-21 03:57:08', '2026-08-20 11:12:29'),
(4, 8, 130.00, 'INR', NULL, '2026-08-21 04:18:08', '2026-08-21 04:16:06');

-- --------------------------------------------------------

--
-- Table structure for table `wallet_transactions`
--

CREATE TABLE `wallet_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `wallet_id` int(10) UNSIGNED NOT NULL,
  `type` enum('CREDIT_RECYCLABLE','DEBIT_BILL_OFFSET','WITHDRAWAL','PROMO_BONUS','REFERRAL_BONUS','ADJUSTMENT') NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `balance_after` decimal(12,2) NOT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wallet_transactions`
--

INSERT INTO `wallet_transactions` (`id`, `wallet_id`, `type`, `amount`, `balance_after`, `reference`, `description`, `meta_json`, `created_at`) VALUES
(1, 1, 'CREDIT_RECYCLABLE', 180.00, 180.00, 'SEED-1', 'Newspaper & plastic pickup', NULL, '2026-08-20 11:12:29'),
(2, 1, 'PROMO_BONUS', 65.50, 245.50, 'SEED-PROMO', 'Monsoon bonus', NULL, '2026-08-20 11:12:29'),
(3, 2, 'CREDIT_RECYCLABLE', 80.00, 80.00, 'SEED-2', 'Cardboard pickup', NULL, '2026-08-20 11:12:29'),
(4, 1, 'DEBIT_BILL_OFFSET', 42.50, 203.00, 'INV-1', 'Offset against bill 2026-08', NULL, '2026-08-20 11:16:59'),
(5, 1, 'CREDIT_RECYCLABLE', 63.99, 266.99, 'PICKUP-5', 'Recyclable credit for pickup #5', NULL, '2026-08-21 03:48:10'),
(6, 1, 'CREDIT_RECYCLABLE', 130.00, 396.99, 'PICKUP-2', 'Recyclable credit for pickup #2', NULL, '2026-08-21 03:51:34'),
(7, 2, 'CREDIT_RECYCLABLE', 120.00, 200.00, 'PICKUP-3', 'Recyclable credit for pickup #3', NULL, '2026-08-21 03:57:08'),
(8, 4, 'CREDIT_RECYCLABLE', 130.00, 130.00, 'PICKUP-6', 'Recyclable credit for pickup #6', NULL, '2026-08-21 04:18:08');

-- --------------------------------------------------------

--
-- Table structure for table `waste_categories`
--

CREATE TABLE `waste_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `type` enum('DRY_RECYCLABLE','WET_NON_RECYCLABLE','HAZARDOUS','E_WASTE') NOT NULL,
  `unit` varchar(20) NOT NULL DEFAULT 'kg',
  `is_recyclable` tinyint(1) NOT NULL DEFAULT 1,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `waste_categories`
--

INSERT INTO `waste_categories` (`id`, `name`, `slug`, `type`, `unit`, `is_recyclable`, `icon`, `sort_order`, `is_active`, `meta_json`, `created_at`) VALUES
(1, 'Newspaper', 'newspaper', 'DRY_RECYCLABLE', 'kg', 1, 'newspaper', 1, 1, NULL, '2026-08-20 11:12:29'),
(2, 'Cardboard', 'cardboard', 'DRY_RECYCLABLE', 'kg', 1, 'box', 2, 1, NULL, '2026-08-20 11:12:29'),
(3, 'Plastic', 'plastic', 'DRY_RECYCLABLE', 'kg', 1, 'bottle', 3, 1, NULL, '2026-08-20 11:12:29'),
(4, 'Glass', 'glass', 'DRY_RECYCLABLE', 'kg', 1, 'glass', 4, 1, NULL, '2026-08-20 11:12:29'),
(5, 'Copper', 'copper', 'DRY_RECYCLABLE', 'kg', 1, 'metal', 5, 1, NULL, '2026-08-20 11:12:29'),
(6, 'E-Waste', 'e-waste', 'E_WASTE', 'kg', 1, 'chip', 6, 1, NULL, '2026-08-20 11:12:29'),
(7, 'Wet / Non-recyclable', 'wet-non-recyclable', 'WET_NON_RECYCLABLE', 'kg', 0, 'bin', 7, 1, NULL, '2026-08-20 11:12:29');

-- --------------------------------------------------------

--
-- Table structure for table `zones`
--

CREATE TABLE `zones` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL DEFAULT 'Tamil Nadu',
  `boundary_geojson` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`boundary_geojson`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `zones`
--

INSERT INTO `zones` (`id`, `name`, `city`, `state`, `boundary_geojson`, `is_active`, `meta_json`, `created_at`, `updated_at`) VALUES
(1, 'Ward 12 - T. Nagar', 'Chennai', 'Tamil Nadu', NULL, 1, '{\"ward_code\":\"CHN-12\"}', '2026-08-20 11:12:29', NULL),
(2, 'Ward 5 - Anna Nagar', 'Chennai', 'Tamil Nadu', NULL, 1, '{\"ward_code\":\"CHN-05\"}', '2026-08-20 11:12:29', NULL),
(3, 'Central Zone', 'Coimbatore', 'Tamil Nadu', NULL, 1, '{\"ward_code\":\"CBE-01\"}', '2026-08-20 11:12:29', NULL),
(4, 'Centrel Zone', 'madurai', 'Tamil Nadu', NULL, 1, NULL, '2026-08-21 03:44:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_house_code` (`house_code`),
  ADD KEY `idx_addr_user` (`user_id`),
  ADD KEY `fk_addr_zone` (`zone_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_actor` (`actor_id`),
  ADD KEY `idx_audit_entity` (`entity_type`,`entity_id`);

--
-- Indexes for table `collection_items`
--
ALTER TABLE `collection_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ci_pickup` (`pickup_request_id`),
  ADD KEY `fk_ci_cat` (`waste_category_id`);

--
-- Indexes for table `collector_profiles`
--
ALTER TABLE `collector_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_collector_user` (`user_id`),
  ADD KEY `fk_cp_zone` (`zone_id`),
  ADD KEY `fk_cp_fleet` (`fleet_admin_id`);

--
-- Indexes for table `custom_field_definitions`
--
ALTER TABLE `custom_field_definitions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cfd` (`entity_type`,`field_key`);

--
-- Indexes for table `disputes`
--
ALTER TABLE `disputes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_disp_user` (`raised_by_id`),
  ADD KEY `fk_disp_pickup` (`pickup_request_id`),
  ADD KEY `fk_disp_invoice` (`invoice_id`);

--
-- Indexes for table `feature_flags`
--
ALTER TABLE `feature_flags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `flag_key` (`flag_key`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_invoice_month` (`customer_id`,`billing_month`),
  ADD KEY `idx_inv_status` (`status`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notif_user` (`user_id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_phone` (`phone`);

--
-- Indexes for table `pickup_requests`
--
ALTER TABLE `pickup_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pr_customer` (`customer_id`),
  ADD KEY `idx_pr_status` (`status`),
  ADD KEY `idx_pr_collector` (`collector_id`),
  ADD KEY `idx_pr_scheduled` (`scheduled_for`),
  ADD KEY `fk_pr_address` (`address_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_promo_zone` (`target_zone_id`);

--
-- Indexes for table `rate_cards`
--
ALTER TABLE `rate_cards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rc_cat_zone` (`waste_category_id`,`zone_id`,`effective_from`),
  ADD KEY `fk_rc_zone` (`zone_id`),
  ADD KEY `fk_rc_user` (`created_by`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_rating_pickup` (`pickup_request_id`),
  ADD KEY `fk_rating_giver` (`given_by_id`),
  ADD KEY `fk_rating_recv` (`received_by_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_phone` (`phone`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD UNIQUE KEY `uq_users_referral` (`referral_code`),
  ADD KEY `idx_users_role` (`role`),
  ADD KEY `idx_users_active` (`is_active`),
  ADD KEY `fk_users_referred` (`referred_by_id`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wallet_user` (`user_id`);

--
-- Indexes for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_wt_wallet` (`wallet_id`),
  ADD KEY `idx_wt_type` (`type`),
  ADD KEY `idx_wt_ref` (`reference`);

--
-- Indexes for table `waste_categories`
--
ALTER TABLE `waste_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wc_slug` (`slug`),
  ADD KEY `idx_wc_type` (`type`);

--
-- Indexes for table `zones`
--
ALTER TABLE `zones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_zones_city` (`city`),
  ADD KEY `idx_zones_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `collection_items`
--
ALTER TABLE `collection_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `collector_profiles`
--
ALTER TABLE `collector_profiles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `custom_field_definitions`
--
ALTER TABLE `custom_field_definitions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `disputes`
--
ALTER TABLE `disputes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feature_flags`
--
ALTER TABLE `feature_flags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pickup_requests`
--
ALTER TABLE `pickup_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rate_cards`
--
ALTER TABLE `rate_cards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `waste_categories`
--
ALTER TABLE `waste_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `zones`
--
ALTER TABLE `zones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `fk_addr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_addr_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `collection_items`
--
ALTER TABLE `collection_items`
  ADD CONSTRAINT `fk_ci_cat` FOREIGN KEY (`waste_category_id`) REFERENCES `waste_categories` (`id`),
  ADD CONSTRAINT `fk_ci_pickup` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `collector_profiles`
--
ALTER TABLE `collector_profiles`
  ADD CONSTRAINT `fk_cp_fleet` FOREIGN KEY (`fleet_admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_cp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cp_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `disputes`
--
ALTER TABLE `disputes`
  ADD CONSTRAINT `fk_disp_invoice` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_disp_pickup` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_disp_user` FOREIGN KEY (`raised_by_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_inv_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pickup_requests`
--
ALTER TABLE `pickup_requests`
  ADD CONSTRAINT `fk_pr_address` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`),
  ADD CONSTRAINT `fk_pr_collector` FOREIGN KEY (`collector_id`) REFERENCES `collector_profiles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_pr_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `fk_promo_zone` FOREIGN KEY (`target_zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `rate_cards`
--
ALTER TABLE `rate_cards`
  ADD CONSTRAINT `fk_rc_cat` FOREIGN KEY (`waste_category_id`) REFERENCES `waste_categories` (`id`),
  ADD CONSTRAINT `fk_rc_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_rc_zone` FOREIGN KEY (`zone_id`) REFERENCES `zones` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `fk_rating_giver` FOREIGN KEY (`given_by_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_rating_pickup` FOREIGN KEY (`pickup_request_id`) REFERENCES `pickup_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rating_recv` FOREIGN KEY (`received_by_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_referred` FOREIGN KEY (`referred_by_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `wallets`
--
ALTER TABLE `wallets`
  ADD CONSTRAINT `fk_wallet_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wallet_transactions`
--
ALTER TABLE `wallet_transactions`
  ADD CONSTRAINT `fk_wt_wallet` FOREIGN KEY (`wallet_id`) REFERENCES `wallets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
