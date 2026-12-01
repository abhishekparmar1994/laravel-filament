-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 06:06 AM
-- Server version: 5.7.36
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `balaji_enterprise`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('balaji-enterprise-admin-cache-admin@balajienterprice.com|192.168.1.149', 'i:1;', 1795156055),
('balaji-enterprise-admin-cache-admin@balajienterprice.com|192.168.1.149:timer', 'i:1795156055;', 1795156055),
('balaji-enterprise-admin-cache-cust_otp:9898111222|127.0.0.1', 'i:1;', 1795164489),
('balaji-enterprise-admin-cache-cust_otp:9898111222|127.0.0.1:timer', 'i:1795164489;', 1795164489),
('balaji-enterprise-admin-cache-FrnnN2KTrQNdckbq', 'a:1:{s:11:\"valid_until\";i:1795164433;}', 1796374093),
('balaji-enterprise-admin-cache-pwd-reset|192.168.1.149', 'i:1;', 1795159791),
('balaji-enterprise-admin-cache-pwd-reset|192.168.1.149:timer', 'i:1795159791;', 1795159791),
('balaji-enterprise-admin-cache-XF2kCKMcQVWBdsqS', 'a:1:{s:11:\"valid_until\";i:1795164311;}', 1796373971);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cash_settlements`
--

CREATE TABLE `cash_settlements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `delivery_boy_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `cod_collected_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `submitted_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','submitted','verified') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verified_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_settlements`
--

INSERT INTO `cash_settlements` (`id`, `delivery_boy_id`, `date`, `cod_collected_amount`, `submitted_amount`, `status`, `verified_by_user_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-19', '1250.00', '1250.00', 'submitted', NULL, 'Morning delivery round settlement', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 2, '2026-11-19', '1250.00', '0.00', 'pending', NULL, 'Morning delivery round settlement', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 3, '2026-11-19', '1250.00', '0.00', 'pending', NULL, 'Morning delivery round settlement', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 4, '2026-11-19', '1250.00', '0.00', 'pending', NULL, 'Morning delivery round settlement', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 5, '2026-11-19', '1250.00', '0.00', 'pending', NULL, 'Morning delivery round settlement', '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Leafy Greens', 'leafy-greens', 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=400&q=80', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 'Root Vegetables', 'root-vegetables', 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&w=400&q=80', 2, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 'Gourds & Squashes', 'gourds-squashes', 'https://images.unsplash.com/photo-1563865436874-9aef32095fad?auto=format&fit=crop&w=400&q=80', 3, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 'Exotic', 'exotic', 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=400&q=80', 4, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'Herbs & Chillies', 'herbs-chillies', 'https://images.unsplash.com/photo-1588879462520-2c748c823055?auto=format&fit=crop&w=400&q=80', 5, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 'Seasonal', 'seasonal', 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=400&q=80', 6, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `landmark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` enum('active','blocked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `mobile`, `email`, `address`, `landmark`, `area_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Pooja Shah', '9898012345', 'pooja-shah@gmail.com', 'A-402, Gala Haven, South Bopal', 'Near Sobha City', 1, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 'Amit Patel', '9898023456', 'amit-patel@gmail.com', 'B-12, Suryavanshi Tower, Vastrapur', 'Opposite Vastrapur Lake', 2, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 'Rajesh Sharma', '9898034567', 'rajesh-sharma@gmail.com', '101, Titanium Square, Thaltej', 'Near Thaltej Metro Station', 3, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 'Sneha Mehta', '9898045678', 'sneha-mehta@gmail.com', '303, Dev Arc Complex, Satellite', 'Beside ISKCON Cross Road', 2, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'Priya Dave', '9898056789', 'priya-dave@gmail.com', 'C-601, Safal Parisar, South Bopal', 'Behind DPS School', 3, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 'Rahul Joshi', '9898067890', 'rahul-joshi@gmail.com', '204, Shivalik Plaza, IIM Road', 'Near Panjrapole', 6, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 'Neha Gupta', '9898078901', 'neha-gupta@gmail.com', '502, Applewoods Township, Shela', 'Club O7 Road', 1, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 'Ketan Desai', '9898089012', 'ketan-desai@gmail.com', '12, Goyal Intercity, Drive-In Road', 'Near Sal Hospital', 4, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 'Aarav R. Shah', '9898111222', NULL, 'A-101, Shivalik Highstreet, Bopal', 'Near TRP Mall', 1, 'active', '2026-11-20 03:14:13', '2026-11-20 03:15:09'),
(10, 'Snehal Patel', '9898333444', NULL, NULL, NULL, NULL, 'active', '2026-11-20 03:14:15', '2026-11-20 03:14:15'),
(11, 'Manish V. Trivedi', '9898777888', 'manish@example.com', '402, Shivalik Yash, 132 Feet Ring Road, Naranpura', 'Near AEC Cross Roads', 2, 'active', '2026-11-20 03:37:09', '2026-11-20 03:37:09');

-- --------------------------------------------------------

--
-- Table structure for table `daily_prices`
--

CREATE TABLE `daily_prices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `yesterday_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `today_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `percentage_change` decimal(8,2) NOT NULL DEFAULT '0.00',
  `is_visible` tinyint(1) NOT NULL DEFAULT '1',
  `updated_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `daily_prices`
--

INSERT INTO `daily_prices` (`id`, `product_id`, `date`, `yesterday_price`, `today_price`, `percentage_change`, `is_visible`, `updated_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-19', '35.00', '40.00', '14.29', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 2, '2026-11-19', '30.00', '30.00', '0.00', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 3, '2026-11-19', '48.00', '45.00', '-6.25', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 4, '2026-11-19', '40.00', '35.00', '-12.50', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 5, '2026-11-19', '50.00', '60.00', '20.00', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 6, '2026-11-19', '80.00', '80.00', '0.00', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 7, '2026-11-19', '150.00', '140.00', '-6.67', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 8, '2026-11-19', '35.00', '35.00', '0.00', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 9, '2026-11-19', '60.00', '65.00', '8.33', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 10, '2026-11-19', '130.00', '120.00', '-7.69', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 11, '2026-11-19', '40.00', '45.00', '12.50', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 12, '2026-11-19', '75.00', '70.00', '-6.67', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(13, 8, '2026-11-20', '35.00', '38.00', '8.57', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:05:00'),
(14, 11, '2026-11-20', '40.00', '45.00', '12.50', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(15, 10, '2026-11-20', '130.00', '120.00', '-7.69', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(16, 5, '2026-11-20', '50.00', '60.00', '20.00', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(17, 12, '2026-11-20', '75.00', '70.00', '-6.67', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(18, 4, '2026-11-20', '40.00', '35.00', '-12.50', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(19, 7, '2026-11-20', '150.00', '140.00', '-6.67', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(20, 6, '2026-11-20', '80.00', '80.00', '0.00', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(21, 9, '2026-11-20', '60.00', '65.00', '8.33', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(22, 3, '2026-11-20', '48.00', '45.00', '-6.25', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(23, 2, '2026-11-20', '30.00', '30.00', '0.00', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16'),
(24, 1, '2026-11-20', '35.00', '40.00', '14.29', 1, NULL, '2026-11-20 03:04:16', '2026-11-20 03:04:16');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_areas`
--

CREATE TABLE `delivery_areas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pincode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `assigned_delivery_boy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_areas`
--

INSERT INTO `delivery_areas` (`id`, `name`, `pincode`, `assigned_delivery_boy_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Bopal & South Bopal', '380058', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 'Satellite & Jodhpur', '380015', 2, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 'Prahlad Nagar & Anand Nagar', '380051', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 'Vastrapur & Mansi Circle', '380054', 3, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'Bodakdev & Judges Bungalow', '380054', 3, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 'Navrangpura & CG Road', '380009', 4, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 'SG Highway & Gota', '382481', 4, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 'Thaltej & Science City', '380059', 3, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 'Shela & Club O7 Road', '380058', 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 'Chandkheda & Motera', '382424', 4, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 'Paldi & Ambawadi', '380007', 2, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 'Maninagar & Kankaria', '380008', NULL, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_boys`
--

CREATE TABLE `delivery_boys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_area_ids` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('active','off_duty') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_boys`
--

INSERT INTO `delivery_boys` (`id`, `name`, `mobile`, `photo_url`, `assigned_area_ids`, `is_active`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Ramesh Patel', '9825011223', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=256&q=80', '[1, 3, 9]', 1, 'active', '2026-11-19 07:36:42', '2026-11-20 01:34:16'),
(2, 'Suresh Kumar', '9825022334', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=256&q=80', '[2, 11]', 1, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 'Vikram Solanki', '9825033445', 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=256&q=80', '[4, 5, 8]', 1, 'off_duty', '2026-11-19 07:36:42', '2026-11-20 01:34:10'),
(4, 'Jignesh Prajapati', '9825044556', 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=256&q=80', '[6, 7, 10]', 1, 'active', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'Manoj Vaghela', '9825055667', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=256&q=80', NULL, 1, 'off_duty', '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_19_130137_create_personal_access_tokens_table', 2),
(5, '2026_11_19_000001_create_balaji_enterprise_tables', 3),
(6, '2026_11_19_000002_add_mobile_and_role_to_users_table', 3),
(7, '2026_11_19_131525_create_permission_tables', 4);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `delivery_area_id` bigint(20) UNSIGNED DEFAULT NULL,
  `delivery_boy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `delivery_slot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '8:00 AM - 12:00 PM',
  `status` enum('confirmed','preparing','out_for_delivery','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `payment_method` enum('cod','upi','online','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cod_collected` tinyint(1) NOT NULL DEFAULT '0',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `timeline` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `delivery_area_id`, `delivery_boy_id`, `delivery_date`, `delivery_slot`, `status`, `payment_method`, `payment_status`, `cod_collected`, `subtotal`, `delivery_fee`, `grand_total`, `admin_notes`, `timeline`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261119-0001', 1, 1, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'confirmed', 'upi', 'paid', 0, '145.00', '0.00', '145.00', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 'ORD-20261119-0002', 2, 2, 2, '2026-11-19', '8:00 AM - 12:00 PM', 'preparing', 'cod', 'paid', 1, '110.00', '0.00', '110.00', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"preparing_at\": \"2026-11-19 10:06:42\"}', '2026-11-19 07:36:42', '2026-11-20 00:12:52'),
(3, 'ORD-20261119-0003', 3, 3, 3, '2026-11-19', '8:00 AM - 12:00 PM', 'out_for_delivery', 'online', 'paid', 0, '280.00', '0.00', '280.00', 'Customer requested to ring bell and leave with security if unavailable.', '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"preparing_at\": \"2026-11-19 10:06:42\", \"out_for_delivery_at\": \"2026-11-19 12:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 'ORD-20261119-0004', 4, 2, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'delivered', 'cod', 'paid', 1, '167.50', '0.00', '167.50', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"delivered_at\": \"2026-11-19 12:46:42\", \"preparing_at\": \"2026-11-19 10:06:42\", \"out_for_delivery_at\": \"2026-11-19 12:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'ORD-20261119-0005', 5, 3, 1, '2026-11-19', '8:00 AM - 12:00 PM', 'delivered', 'upi', 'paid', 0, '202.50', '0.00', '202.50', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"delivered_at\": \"2026-11-19 12:46:42\", \"preparing_at\": \"2026-11-19 10:06:42\", \"out_for_delivery_at\": \"2026-11-19 12:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 'ORD-20261119-0006', 6, 6, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'confirmed', 'cod', 'pending', 0, '295.00', '0.00', '295.00', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 'ORD-20261119-0007', 7, 1, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'preparing', 'upi', 'paid', 0, '335.00', '0.00', '335.00', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"preparing_at\": \"2026-11-19 10:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 'ORD-20261119-0008', 8, 4, 4, '2026-11-19', '8:00 AM - 12:00 PM', 'cancelled', 'cod', 'pending', 0, '270.00', '0.00', '270.00', NULL, '{\"cancelled_at\": \"2026-11-19 11:06:42\", \"confirmed_at\": \"2026-11-19 09:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 'ORD-20261119-0009', 1, 1, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'confirmed', 'upi', 'paid', 0, '272.50', '0.00', '272.50', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 'ORD-20261119-0010', 2, 2, NULL, '2026-11-19', '8:00 AM - 12:00 PM', 'preparing', 'cod', 'pending', 0, '142.50', '0.00', '142.50', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"preparing_at\": \"2026-11-19 10:06:42\"}', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 'ORD-20261119-0011', 3, 3, 3, '2026-11-19', '8:00 AM - 12:00 PM', 'out_for_delivery', 'online', 'paid', 0, '252.50', '0.00', '252.50', NULL, '{\"confirmed_at\": \"2026-11-19 09:06:42\", \"preparing_at\": \"2026-11-19 10:06:42\", \"out_for_delivery_at\": \"2026-11-19 12:06:42\"}', '2026-11-19 07:36:42', '2026-11-20 01:37:00'),
(12, 'ORD-20261119-0012', 4, 2, 3, '2026-11-19', '8:00 AM - 12:00 PM', 'cancelled', 'cod', 'paid', 1, '142.50', '0.00', '142.50', NULL, '{\"cancelled_at\": \"2026-11-20 06:58:02\", \"confirmed_at\": \"2026-11-19 09:06:42\", \"delivered_at\": \"2026-11-19 12:46:42\", \"preparing_at\": \"2026-11-19 10:06:42\", \"out_for_delivery_at\": \"2026-11-19 12:06:42\"}', '2026-11-19 07:36:42', '2026-11-20 01:37:00'),
(13, 'ORD-20261120-UU6L6', 9, 1, 1, '2026-11-20', '8:00 AM - 12:00 PM', 'confirmed', 'cod', 'pending', 0, '95.00', '0.00', '95.00', 'Customer placed via mobile app', '{\"confirmed_at\": \"2026-11-20 08:45:09\"}', '2026-11-20 03:15:09', '2026-11-20 03:15:09'),
(14, 'ORD-20261120-PQHSL', 9, 1, 1, '2026-11-20', '8:00 AM - 12:00 PM', 'confirmed', 'cod', 'pending', 0, '95.00', '0.00', '95.00', 'Customer placed via mobile app', '{\"confirmed_at\": \"2026-11-20 08:47:11\"}', '2026-11-20 03:17:11', '2026-11-20 03:17:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `weight_label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_in_kg` decimal(8,3) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `weight_label`, `weight_in_kg`, `quantity`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '500g', '0.500', 2, '20.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 1, 7, '500g', '0.500', 1, '70.00', '70.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 1, 8, '500g', '0.500', 2, '17.50', '35.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 2, 3, '500g', '0.500', 2, '22.50', '45.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 2, 9, '500g', '0.500', 2, '32.50', '65.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 3, 5, '1kg', '1.000', 1, '60.00', '60.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 3, 6, '1kg', '1.000', 1, '80.00', '80.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 3, 7, '500g', '0.500', 2, '70.00', '140.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 4, 1, '1kg', '1.000', 1, '40.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 4, 3, '500g', '0.500', 1, '22.50', '22.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 4, 6, '500g', '0.500', 1, '40.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 4, 9, '500g', '0.500', 2, '32.50', '65.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(13, 5, 4, '500g', '0.500', 1, '17.50', '17.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(14, 5, 7, '500g', '0.500', 2, '70.00', '140.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(15, 5, 11, '1kg', '1.000', 1, '45.00', '45.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(16, 6, 1, '500g', '0.500', 2, '20.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(17, 6, 5, '500g', '0.500', 1, '30.00', '30.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(18, 6, 6, '1kg', '1.000', 2, '80.00', '160.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(19, 6, 9, '1kg', '1.000', 1, '65.00', '65.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(20, 7, 2, '1kg', '1.000', 1, '30.00', '30.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(21, 7, 3, '1kg', '1.000', 1, '45.00', '45.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(22, 7, 5, '1kg', '1.000', 2, '60.00', '120.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(23, 7, 7, '500g', '0.500', 2, '70.00', '140.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(24, 8, 7, '1kg', '1.000', 1, '140.00', '140.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(25, 8, 9, '1kg', '1.000', 2, '65.00', '130.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(26, 9, 2, '1kg', '1.000', 1, '30.00', '30.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(27, 9, 3, '500g', '0.500', 1, '22.50', '22.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(28, 9, 6, '1kg', '1.000', 2, '80.00', '160.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(29, 9, 10, '500g', '0.500', 1, '60.00', '60.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(30, 10, 1, '500g', '0.500', 2, '20.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(31, 10, 6, '1kg', '1.000', 1, '80.00', '80.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(32, 10, 11, '500g', '0.500', 1, '22.50', '22.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(33, 11, 1, '500g', '0.500', 2, '20.00', '40.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(34, 11, 3, '500g', '0.500', 1, '22.50', '22.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(35, 11, 4, '1kg', '1.000', 2, '35.00', '70.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(36, 11, 10, '500g', '0.500', 2, '60.00', '120.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(37, 12, 2, '1kg', '1.000', 2, '30.00', '60.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(38, 12, 4, '500g', '0.500', 1, '17.50', '17.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(39, 12, 9, '1kg', '1.000', 1, '65.00', '65.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(40, 13, 1, '1 kg', '1.000', 2, '40.00', '80.00', '2026-11-20 03:15:09', '2026-11-20 03:15:09'),
(41, 13, 2, '500 gm', '0.500', 1, '15.00', '15.00', '2026-11-20 03:15:09', '2026-11-20 03:15:09'),
(42, 14, 1, '1 kg', '1.000', 2, '40.00', '80.00', '2026-11-20 03:17:11', '2026-11-20 03:17:11'),
(43, 14, 2, '500 gm', '0.500', 1, '15.00', '15.00', '2026-11-20 03:17:11', '2026-11-20 03:17:11');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view dashboard', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(2, 'view orders', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(3, 'create orders', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(4, 'edit orders', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(5, 'cancel orders', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(6, 'print orders', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(7, 'view products', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(8, 'create products', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(9, 'edit products', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(10, 'delete products', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(11, 'update daily prices', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(12, 'view stock', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(13, 'update stock', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(14, 'manage categories', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(15, 'view customers', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(16, 'block customers', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(17, 'manage delivery boys', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(18, 'manage delivery areas', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(19, 'manage settings', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name_en` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_local` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `freshness_note` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Farm fresh hand-picked daily',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kg',
  `base_price_per_kg` decimal(10,2) NOT NULL DEFAULT '0.00',
  `yesterday_price_per_kg` decimal(10,2) NOT NULL DEFAULT '0.00',
  `opening_stock` decimal(10,2) NOT NULL DEFAULT '0.00',
  `current_stock` decimal(10,2) NOT NULL DEFAULT '0.00',
  `low_stock_threshold` decimal(10,2) NOT NULL DEFAULT '5.00',
  `allow_out_of_stock_order` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name_en`, `name_local`, `slug`, `short_description`, `freshness_note`, `image_url`, `unit`, `base_price_per_kg`, `yesterday_price_per_kg`, `opening_stock`, `current_stock`, `low_stock_threshold`, `allow_out_of_stock_order`, `is_active`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 2, 'Tomato Hybrid', 'ટામેટા / टमाटर', 'tomato-hybrid', 'Firm, juicy red tomatoes perfect for daily curries and salads.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?auto=format&fit=crop&w=400&q=80', 'kg', '40.00', '35.00', '85.00', '58.50', '15.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-20 03:17:11'),
(2, 2, 'Potato (Batata / Aloo)', 'બટાકા / आलू', 'potato-batata-aloo', 'Fresh harvest premium quality potatoes with thin skin.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?auto=format&fit=crop&w=400&q=80', 'kg', '30.00', '30.00', '120.00', '93.00', '20.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-20 03:17:11'),
(3, 2, 'Onion (Dungri / Pyaaz)', 'ડુંગળી / प्याज', 'onion-dungri-pyaaz', 'Crisp Nashik red onions with strong pungent flavor.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1508747703725-719777637510?auto=format&fit=crop&w=400&q=80', 'kg', '45.00', '48.00', '100.00', '78.00', '20.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 1, 'Fresh Palak (Spinach)', 'પાલક / पालक', 'fresh-palak-spinach', 'Dark green, tender spinach leaves harvested early this morning.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=400&q=80', 'kg', '35.00', '40.00', '40.00', '24.50', '8.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 5, 'Fresh Coriander (Kothmir)', 'કોથમીર / धनिया', 'fresh-coriander-kothmir', 'Aromatic fresh green coriander bunches with clean roots.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1588879462520-2c748c823055?auto=format&fit=crop&w=400&q=80', 'kg', '60.00', '50.00', '30.00', '4.50', '10.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 5, 'Green Chillies (Lila Marcha)', 'લીલા મરચાં / हरी मिर्च', 'green-chillies-lila-marcha', 'Spicy, crisp fresh green chillies.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1588879462520-2c748c823055?auto=format&fit=crop&w=400&q=80', 'kg', '80.00', '80.00', '25.00', '18.00', '5.00', 0, 1, 0, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 5, 'Ginger (Aadu / Adrak)', 'આદુ / अदरक', 'ginger-aadu-adrak', 'Washed root ginger with high aroma and spice.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=400&q=80', 'kg', '140.00', '150.00', '20.00', '3.20', '6.00', 0, 1, 0, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 3, 'Bottle Gourd (Dudhi / Lauki)', 'દૂધી / लौकी', 'bottle-gourd-dudhi-lauki', 'Tender light green bottle gourd, soft and easy to cook.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1563865436874-9aef32095fad?auto=format&fit=crop&w=400&q=80', 'kg', '38.00', '35.00', '50.00', '32.00', '10.00', 0, 1, 0, '2026-11-19 07:36:42', '2026-11-20 03:05:00'),
(9, 6, 'Lady Finger (Bhindi)', 'ભીંડા / भिंडी', 'lady-finger-bhindi', 'Crispy small tender okras with no threads.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1425543103986-22abb7d7e8d2?auto=format&fit=crop&w=400&q=80', 'kg', '65.00', '60.00', '45.00', '2.00', '8.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 4, 'Fresh Broccoli', 'બ્રોકોલી / ब्रोकोली', 'fresh-broccoli', 'Dense green florets, loaded with antioxidants and vitamins.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?auto=format&fit=crop&w=400&q=80', 'kg', '120.00', '130.00', '25.00', '16.50', '5.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 6, 'Cauliflower (Fulewar / Gobhi)', 'ફુલેવર / फूलगोभी', 'cauliflower-fulewar-gobhi', 'Snow white fresh cauliflower heads with crisp green leaves.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1568584711075-3d021a7c3ca3?auto=format&fit=crop&w=400&q=80', 'kg', '45.00', '40.00', '50.00', '35.00', '10.00', 0, 1, 0, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 6, 'Fresh Green Peas (Vatana / Matar)', 'વટાણા / मटर', 'fresh-green-peas-vatana-matar', 'Sweet, plump pods packed with tender green peas.', 'Farm fresh hand-picked daily', 'https://images.unsplash.com/photo-1587735243615-c03f25aaff15?auto=format&fit=crop&w=400&q=80', 'kg', '70.00', '75.00', '60.00', '42.00', '12.00', 0, 1, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `product_weight_options`
--

CREATE TABLE `product_weight_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `weight_label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_in_kg` decimal(8,3) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `is_custom_price` tinyint(1) NOT NULL DEFAULT '0',
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_weight_options`
--

INSERT INTO `product_weight_options` (`id`, `product_id`, `weight_label`, `weight_in_kg`, `price`, `is_custom_price`, `is_enabled`, `created_at`, `updated_at`) VALUES
(1, 1, '250g', '0.250', '10.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 1, '500g', '0.500', '20.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 1, '1kg', '1.000', '40.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 1, '2kg', '2.000', '80.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 2, '250g', '0.250', '7.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 2, '500g', '0.500', '15.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 2, '1kg', '1.000', '30.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 2, '2kg', '2.000', '60.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 3, '250g', '0.250', '11.25', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 3, '500g', '0.500', '22.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 3, '1kg', '1.000', '45.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 3, '2kg', '2.000', '90.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(13, 4, '250g', '0.250', '8.75', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(14, 4, '500g', '0.500', '17.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(15, 4, '1kg', '1.000', '35.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(16, 4, '2kg', '2.000', '70.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(17, 5, '250g', '0.250', '15.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(18, 5, '500g', '0.500', '30.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(19, 5, '1kg', '1.000', '60.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(20, 5, '2kg', '2.000', '120.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(21, 6, '250g', '0.250', '20.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(22, 6, '500g', '0.500', '40.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(23, 6, '1kg', '1.000', '80.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(24, 6, '2kg', '2.000', '160.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(25, 7, '250g', '0.250', '35.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(26, 7, '500g', '0.500', '70.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(27, 7, '1kg', '1.000', '140.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(28, 7, '2kg', '2.000', '280.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(33, 9, '250g', '0.250', '16.25', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(34, 9, '500g', '0.500', '32.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(35, 9, '1kg', '1.000', '65.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(36, 9, '2kg', '2.000', '130.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(37, 10, '250g', '0.250', '30.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(38, 10, '500g', '0.500', '60.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(39, 10, '1kg', '1.000', '120.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(40, 10, '2kg', '2.000', '240.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(41, 11, '250g', '0.250', '11.25', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(42, 11, '500g', '0.500', '22.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(43, 11, '1kg', '1.000', '45.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(44, 11, '2kg', '2.000', '90.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(45, 12, '250g', '0.250', '17.50', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(46, 12, '500g', '0.500', '35.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(47, 12, '1kg', '1.000', '70.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(48, 12, '2kg', '2.000', '140.00', 0, 1, '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(49, 8, '250g', '0.250', '8.75', 1, 1, '2026-11-19 23:47:58', '2026-11-19 23:47:58'),
(50, 8, '500g', '0.500', '17.50', 1, 1, '2026-11-19 23:47:58', '2026-11-19 23:47:58'),
(51, 8, '1kg', '1.000', '35.00', 1, 1, '2026-11-19 23:47:58', '2026-11-19 23:47:58'),
(52, 8, '2kg', '2.000', '70.00', 1, 1, '2026-11-19 23:47:58', '2026-11-19 23:47:58');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(2, 'admin', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(3, 'manager', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56'),
(4, 'staff', 'web', '2026-11-19 07:45:56', '2026-11-19 07:45:56');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(17, 2),
(18, 2),
(1, 3),
(2, 3),
(3, 3),
(4, 3),
(6, 3),
(11, 3),
(12, 3),
(13, 3),
(2, 4),
(6, 4),
(12, 4);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1nRuG4kjkjGbPt5oUVb1zgRLGOLecdT6O6u7A1DS', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJmWEVXUzgyWkVRUTc0WktMMU1xeEw2RzdkbFA5Qmlza2NZQnNNelh6IiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW5cL3N0b2NrIiwicm91dGUiOiJhZG1pbi50YWIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795153846),
('1Q3wkiI2OuYUCXUWCWCjrjdJCtubHCuRILivWCxy', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiIxNnFRTnJBdTZYSUFZRDg1Tkg5V2JIM0EyeDFib2ZtSmJycThISExrIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9vcmRlcnMifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvb3JkZXJzIiwicm91dGUiOiJhZG1pbi50YWIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795155625),
('2F3E0q69PxJF2HhhmdC5UYzyYGcx2U8TtOTxtyS8', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJUalFWM1czOUxWZ1ZNdFNnYmNEUXEzNHVickZqRTE0bFZVT2ZvczBDIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795153846),
('3bTr45BPTrxTIH1bPFfcdG5jUKXYlYUHPzm4Ll7e', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJnWjNCWW8yUFhNOEpvOFg3ZERkSkZ2SnBINm51Tll5RXllRUxtMUdUIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795155665),
('58yZHhPyB0TwUAXz9X7N5z8kDaCXvq9lkzXj1G94', NULL, '192.168.1.149', 'curl/8.13.0', 'eyJfdG9rZW4iOiJKbm1jMFVqaDkyS2E3UElJVzB1MElGWVZIMnlYUGZ4S0tSdmVCRGNxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795165846),
('5YS1wHjruRBys5hdiMiWo7hZqw7DSO0ixVav8Qvx', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJPOHhSc09aamlEcldLY2ZtN2xwenkxOXBxQ2JSMEFFM0JUNjNjcEdVIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795155651),
('6DuPYWVb37NT5wbd6sLqFON2g2PJ8Mj1OxXOjzhW', 1, '192.168.1.160', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI2NklvSkJnWHBoSFFDdDFYSFdRVHlEWVdKOE42TjZ1djR1YkFrdkZXIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwMFwvYWRtaW5cL2Rhc2hib2FyZCIsInJvdXRlIjoiYWRtaW4udGFiIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9jYWxlIjoiZW4iLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJmMGU3ZmRjNjE1Yjc4ZGVlMDRmM2M2ZGZmZDg2N2NmNTRmYmFlMjBkMTNjMzE3OWYxOTJhYWIyZmE2OTBmMTZjIn0=', 1795158655),
('8Xkv5STiouRu38ThgF1sKOCwYxMNDWXCEMjR6udj', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJLaU1OODhOME1Id0Z6WDFEd3h4ck9FYlFLT01LQXBWQ2lNZ0c2dVhJIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795154821),
('9kbG2gPnRifzE0B8WV2CqdTzckHyZRQno8axLSyW', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJnNEQ4R0Z5djVnNjdmWFZaSDA2d2ZsZ1cyeDNJY0Q4VHE4ZEJRa1czIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW5cL2RhaWx5LXByaWNlcyJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9kYWlseS1wcmljZXMiLCJyb3V0ZSI6ImFkbWluLnRhYiJ9fQ==', 1795163498),
('aAxUH41qnnf978Qby42Y1Dnp5wrrXnogqDVDLGnK', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiI2MHNBSFExMk0xa3lWVkx2ckJHa1pUV0dpYlBlVE1Wazk5bmVuTUNDIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795164764),
('apGVDehqZ0k1PHPmVtGEFTDhsJwdLYtgKI3BbQfb', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJnRnJaSmFLQU1ncnU1cURxaTA3eFQ4RmJiM1ZYUldxQlZURm9SRFppIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4ifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn19', 1795155654),
('aVOGjH7vMftUbc7tm8iTML8EmygZPmifnrFeuu7C', 1, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWM0tCZ3lVemR6TEtSN1FGT0pXamVSNHRkSlVyVXNrOFMzZmE0RW8yIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTkyLjE2OC4xLjE0OTo4MDAwXC9hZG1pblwvZGFpbHktcHJpY2VzIiwicm91dGUiOiJhZG1pbi50YWIifSwibG9jYWxlIjoiZW4iLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiJmMGU3ZmRjNjE1Yjc4ZGVlMDRmM2M2ZGZmZDg2N2NmNTRmYmFlMjBkMTNjMzE3OWYxOTJhYWIyZmE2OTBmMTZjIn0=', 1795163669),
('C3hXw8zh2ytmTYAYidf3Fylgj4m7eu1cRWNDujmk', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJwVVh6U2M2UlhnSzhiYTVCckh0aThXekZNRlNvaVllOVBRSW1CZWplIiwiX29sZF9pbnB1dCI6W10sIl9mbGFzaCI6eyJuZXciOltdLCJvbGQiOlsiX29sZF9pbnB1dCIsImVycm9ycyJdfSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJsb2dpbiI6WyJUaGUgbG9naW4gZmllbGQgaXMgcmVxdWlyZWQuIl0sInBhc3N3b3JkIjpbIlRoZSBwYXNzd29yZCBmaWVsZCBpcyByZXF1aXJlZC4iXX19fX0=', 1795163549),
('CabZ6r9LKBdI0FPutFAWh95cur8ogr3aevNmQxis', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJkenVzV01lZVRaVWxxNFR1ejlKNGhEOGxETE9xbVBVc3QxYXgzSlRuIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795164764),
('DA3HKKuSUB1lSKLXY3TwpN9F6jlfLe6wAC34sdd3', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJVd1pRaHpybmp6MlZwVzdmWUN1YnRtY0Flb1pEVG5MVkdCVU1nQzJGIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW5cL3Byb2R1Y3RzIiwicm91dGUiOiJhZG1pbi50YWIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795153533),
('DOUfcHjJwAyUdJR8Z5bFOorKLYj5XjrwCZwry4uq', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJjUWt2YjZFNUpQZ0FTaXlDVDNMNnhVZzl1YThVVDBmVWo1ekJZZ0dCIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW5cL29yZGVycyIsInJvdXRlIjoiYWRtaW4udGFiIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795153533),
('Eq2ZsdGlO16iWuVL37EoGv0blBFoWGLhAXF0VQmc', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJTcWUwOGdMbEYzb0w4dnFTa1JEdENNeEJLTWZjZU92Zmh0YTBwWHNxIiwiX29sZF9pbnB1dCI6W10sIl9mbGFzaCI6eyJuZXciOltdLCJvbGQiOlsiX29sZF9pbnB1dCIsImVycm9ycyJdfSwiZXJyb3JzIjp7ImRlZmF1bHQiOnsiZm9ybWF0IjoiOm1lc3NhZ2UiLCJtZXNzYWdlcyI6eyJsb2dpbiI6WyJUaGUgbG9naW4gZmllbGQgaXMgcmVxdWlyZWQuIl0sInBhc3N3b3JkIjpbIlRoZSBwYXNzd29yZCBmaWVsZCBpcyByZXF1aXJlZC4iXX19fX0=', 1795163508),
('ez77uPgRqm7Y5ZjvBP88lbBMidIshG01zIKZynDU', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJZY3FraFJnbVFTVWlaaDAxV3liQkNVbWFlM0xFcVViN2JoMDNlbERzIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn19', 1795157306),
('fqq7XhJ2OoFkJtWe5plna1YysuBT9iBmn8ALXSvh', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJndlhIb3FGMjRKY0F5aWdka292eFhqSXFzUG0xMW1NSUhYRlQ0MTN1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795157214),
('gaaeZLThFO7V6JjCGmwAx6Wq8uA93m9j7JdAqniI', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJzVzdQVmZkdmxTejJyem9TRUdEY3lRQU9xZ3laR1FhbkI2b05PeERkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795155923),
('GvAOtjLpSQ4RVOKnphMY6MtfCTkQWKqH7YrS1k8o', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJodjJQNjlQaVVIUWxWUkZqa2hvVjhYZTFWemJhYUVtVG1qRmtKdXYxIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4ifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn19', 1795155626),
('HGUwy7JzJu5zx8cMgjY4Kgf0SD0orm4pakFzkwjf', 1, '192.168.1.160', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJxOUVUMTl2andYbnA3NG1jbkx4anJFTkxvOWJGNjdoa2I3SklnRGp3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwMFwvZG9jcyIsInJvdXRlIjoiYXBpLmRvY3MifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795165859),
('Idf3MFrHG8heXk26F6okyuFXuwLJGdFmvict6uUM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ4cGxyTGhTSmxkMGVsSFRYVDVRdUtqRXNxMG9EdXZPQ2RQbmRMS1k3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kb2NzIiwicm91dGUiOiJhcGkuZG9jcyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795165771),
('jAuLYff7R2ZJk9CaFsCqqyb7XZNhSpKFApJ5R7aj', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJVbFFDTTE4Y1B6SW1pTDRCRnBZN0xHRnJVeGJMeTBSREQwdUZtOHNXIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795155624),
('jSRsRw6KasfLMnpL3WKO0cmSu8hf7YnqgtWcSQC8', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiIwVjdIU0F3dnFjc2VpT3kxTlh6dWtWUmhXOTNCZnBIaE8yZUNMVFpyIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9vcmRlcnMifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvb3JkZXJzIiwicm91dGUiOiJhZG1pbi50YWIifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795155651),
('kjwf1NPvQlX4v2HOnPK0qsPVGYO25A9dXgqVsSos', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJIdlB1OFJNQ05FMlNmN25keHBCN0lMN1RibTNFMXRvb0NyQUFabFFGIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pbiIsInJvdXRlIjoiYWRtaW4uZGFzaGJvYXJkIn19', 1795159765),
('l0oBAZsdVmDeGrYsgcR9xh1oMzmcyFpabYjgxQdB', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJ6ZzNqV3cyS3YzcjY4VUNObE56RFNxM0hsUHVaWEpiZHprZEpMMHRCIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795157291),
('Mq4UmagAs7U69QDfeMD2mnZfrhxvO9aYkOiimtXc', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJIOWR6N1pOTmZjSUdlRFlmSzVndjNEcEc2Q2dmRVREUE5pd0tuQ21QIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795153860),
('n8MlmmDOTtDmEWkjAe65vymFcK7AfwHG8JexKm02', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJJZWF3N3VUSDhrMlA0dVJ0SVNBVlMyeFVDWjB0VkthdWQyTmI5UVE3IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795163562),
('QwMrAJIkOPCUiaYVo81OFZH073QOr23H60zj4EGC', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJtTHZQR1d4aFBXSzFiSmFuaUdxR2diSU5maDRYZGR2UHlXMG5EUVJYIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795164746),
('SAWQEXvybaZ9Hj9YQDG9Fc4QELpX7kjQ2MKAKukc', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiI2SklXNHpYSHBGSDZ0eFJBWHZIbHVtNW1vbnVzalhLTzJrc3ZtazJnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795155699),
('uK0JvhbsC8BTqeTjTkztHIdGy11hraz5nw0UFs2d', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJJdG02RnpvZ0F5SWpaWTFqSlAya3BvYnpWSjNNakxpZUZmNTZtUktKIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795155673),
('WhQioauckAphbS2l0xRpfDIDaBowyTkHqt6y94DC', 1, '192.168.1.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJkNUdvb3Vyc3hqUnRtOGROWm1jMVZPZkNRd0Vwdnl4TDgwOFhHc3Q1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwMFwvYWRtaW5cL29yZGVycyIsInJvdXRlIjoiYWRtaW4udGFiIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsImxvY2FsZSI6Imd1In0=', 1795158686),
('XSk670QZya59KLYr6D7QKXcUJwnxY1RVLIl2wckD', NULL, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJGV0JGM3Jzcm5GTmFybjBlblhoQXlqU1BlZDAwcnEyYThwblYxMzk4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvbG9naW4iLCJyb3V0ZSI6ImFkbWluLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1795155911),
('y4BO2cuDjZrstJTTWUDzas5zk1rMV3JgHGwYApjN', 1, '127.0.0.1', 'curl/8.13.0', 'eyJfdG9rZW4iOiJaV3NpbHRHanFrbmRYZkJvVlJEODNqOGtLVEJJQmEwU2RwRXEzNmJ0IiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZjBlN2ZkYzYxNWI3OGRlZTA0ZjNjNmRmZmQ4NjdjZjU0ZmJhZTIwZDEzYzMxNzlmMTkyYWFiMmZhNjkwZjE2YyIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvYWRtaW4iLCJyb3V0ZSI6ImFkbWluLmRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1795153532);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `change_kg` decimal(10,2) NOT NULL,
  `reason` enum('purchase','order','wastage','manual_correction','close_day') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual_correction',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_cost` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `user_id`, `change_kg`, `reason`, `note`, `supplier_cost`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '85.00', 'purchase', 'Morning Mandi wholesale purchase', '28.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 2, 1, '120.00', 'purchase', 'Morning Mandi wholesale purchase', '21.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 3, 1, '100.00', 'purchase', 'Morning Mandi wholesale purchase', '31.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 4, 1, '40.00', 'purchase', 'Morning Mandi wholesale purchase', '24.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 5, 1, '30.00', 'purchase', 'Morning Mandi wholesale purchase', '42.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(6, 6, 1, '25.00', 'purchase', 'Morning Mandi wholesale purchase', '56.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(7, 7, 1, '20.00', 'purchase', 'Morning Mandi wholesale purchase', '98.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(8, 8, 1, '50.00', 'purchase', 'Morning Mandi wholesale purchase', '24.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(9, 9, 1, '45.00', 'purchase', 'Morning Mandi wholesale purchase', '45.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(10, 10, 1, '25.00', 'purchase', 'Morning Mandi wholesale purchase', '84.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(11, 11, 1, '50.00', 'purchase', 'Morning Mandi wholesale purchase', '31.50', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(12, 12, 1, '60.00', 'purchase', 'Morning Mandi wholesale purchase', '49.00', '2026-11-19 07:36:42', '2026-11-19 07:36:42');

-- --------------------------------------------------------

--
-- Table structure for table `store_settings`
--

CREATE TABLE `store_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_settings`
--

INSERT INTO `store_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'store_name', 'Balaji Enterprise', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(2, 'tagline', 'Manage your fresh vegetable business', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(3, 'order_cutoff_time', '07:00 AM', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(4, 'delivery_slot', '8:00 AM - 12:00 PM', '2026-11-19 07:36:42', '2026-11-19 07:36:42'),
(5, 'prices_last_updated_at', '2026-11-20 08:35:00', '2026-11-19 07:36:42', '2026-11-20 03:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `role`, `avatar`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Abhishek Parmar', 'admin@balajienterprise.com', '9876543210', 'admin', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80', 1, NULL, '$2y$12$qC06AQgD1oB7aixVMev/t.MBeWbGqxbJQZ09bL0zR4250icNLzWkW', '6rbVv6x1zZMzOoV7f1Ht87FdrTKFBr51jBS2OLmCMRrxn4quS7mwMa87wnaQ', '2026-11-19 07:36:42', '2026-11-19 07:36:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cash_settlements`
--
ALTER TABLE `cash_settlements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cash_settlements_delivery_boy_id_foreign` (`delivery_boy_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_mobile_unique` (`mobile`),
  ADD KEY `customers_area_id_foreign` (`area_id`);

--
-- Indexes for table `daily_prices`
--
ALTER TABLE `daily_prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `daily_prices_product_id_date_unique` (`product_id`,`date`);

--
-- Indexes for table `delivery_areas`
--
ALTER TABLE `delivery_areas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_boys_mobile_unique` (`mobile`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_delivery_area_id_foreign` (`delivery_area_id`),
  ADD KEY `orders_delivery_boy_id_foreign` (`delivery_boy_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_weight_options`
--
ALTER TABLE `product_weight_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_weight_options_product_id_foreign` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_product_id_foreign` (`product_id`);

--
-- Indexes for table `store_settings`
--
ALTER TABLE `store_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `store_settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_mobile_unique` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cash_settlements`
--
ALTER TABLE `cash_settlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `daily_prices`
--
ALTER TABLE `daily_prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `delivery_areas`
--
ALTER TABLE `delivery_areas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product_weight_options`
--
ALTER TABLE `product_weight_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `store_settings`
--
ALTER TABLE `store_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cash_settlements`
--
ALTER TABLE `cash_settlements`
  ADD CONSTRAINT `cash_settlements_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `delivery_boys` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_area_id_foreign` FOREIGN KEY (`area_id`) REFERENCES `delivery_areas` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `daily_prices`
--
ALTER TABLE `daily_prices`
  ADD CONSTRAINT `daily_prices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_delivery_area_id_foreign` FOREIGN KEY (`delivery_area_id`) REFERENCES `delivery_areas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `delivery_boys` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_weight_options`
--
ALTER TABLE `product_weight_options`
  ADD CONSTRAINT `product_weight_options_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
