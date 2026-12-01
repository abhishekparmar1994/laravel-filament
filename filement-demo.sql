-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 10:59 AM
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
-- Database: `filement-demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `event`, `subject_type`, `subject_id`, `description`, `properties`, `ip_address`, `created_at`, `updated_at`) VALUES
(655, NULL, 'created', 'App\\Models\\Permission', 441, 'Permission #441 was created', '{\"attributes\": {\"id\": 441, \"name\": \"Access Admin Panel\", \"slug\": \"panel.access\", \"group\": \"panel\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(656, NULL, 'created', 'App\\Models\\Permission', 442, 'Permission #442 was created', '{\"attributes\": {\"id\": 442, \"name\": \"View Users\", \"slug\": \"users.view_any\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(657, NULL, 'created', 'App\\Models\\Permission', 443, 'Permission #443 was created', '{\"attributes\": {\"id\": 443, \"name\": \"View User Details\", \"slug\": \"users.view\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(658, NULL, 'created', 'App\\Models\\Permission', 444, 'Permission #444 was created', '{\"attributes\": {\"id\": 444, \"name\": \"Create Users\", \"slug\": \"users.create\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(659, NULL, 'created', 'App\\Models\\Permission', 445, 'Permission #445 was created', '{\"attributes\": {\"id\": 445, \"name\": \"Update Users\", \"slug\": \"users.update\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(660, NULL, 'created', 'App\\Models\\Permission', 446, 'Permission #446 was created', '{\"attributes\": {\"id\": 446, \"name\": \"Delete Users\", \"slug\": \"users.delete\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(661, NULL, 'created', 'App\\Models\\Permission', 447, 'Permission #447 was created', '{\"attributes\": {\"id\": 447, \"name\": \"Impersonate Users\", \"slug\": \"users.impersonate\", \"group\": \"users\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(662, NULL, 'created', 'App\\Models\\Permission', 448, 'Permission #448 was created', '{\"attributes\": {\"id\": 448, \"name\": \"View Roles\", \"slug\": \"roles.view_any\", \"group\": \"roles\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(663, NULL, 'created', 'App\\Models\\Permission', 449, 'Permission #449 was created', '{\"attributes\": {\"id\": 449, \"name\": \"View Role Details\", \"slug\": \"roles.view\", \"group\": \"roles\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(664, NULL, 'created', 'App\\Models\\Permission', 450, 'Permission #450 was created', '{\"attributes\": {\"id\": 450, \"name\": \"Create Roles\", \"slug\": \"roles.create\", \"group\": \"roles\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(665, NULL, 'created', 'App\\Models\\Permission', 451, 'Permission #451 was created', '{\"attributes\": {\"id\": 451, \"name\": \"Update Roles\", \"slug\": \"roles.update\", \"group\": \"roles\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(666, NULL, 'created', 'App\\Models\\Permission', 452, 'Permission #452 was created', '{\"attributes\": {\"id\": 452, \"name\": \"Delete Roles\", \"slug\": \"roles.delete\", \"group\": \"roles\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(667, NULL, 'created', 'App\\Models\\Permission', 453, 'Permission #453 was created', '{\"attributes\": {\"id\": 453, \"name\": \"View Permissions\", \"slug\": \"permissions.view_any\", \"group\": \"permissions\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(668, NULL, 'created', 'App\\Models\\Permission', 454, 'Permission #454 was created', '{\"attributes\": {\"id\": 454, \"name\": \"View Permission Details\", \"slug\": \"permissions.view\", \"group\": \"permissions\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(669, NULL, 'created', 'App\\Models\\Permission', 455, 'Permission #455 was created', '{\"attributes\": {\"id\": 455, \"name\": \"Create Permissions\", \"slug\": \"permissions.create\", \"group\": \"permissions\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(670, NULL, 'created', 'App\\Models\\Permission', 456, 'Permission #456 was created', '{\"attributes\": {\"id\": 456, \"name\": \"Update Permissions\", \"slug\": \"permissions.update\", \"group\": \"permissions\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(671, NULL, 'created', 'App\\Models\\Permission', 457, 'Permission #457 was created', '{\"attributes\": {\"id\": 457, \"name\": \"Delete Permissions\", \"slug\": \"permissions.delete\", \"group\": \"permissions\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(672, NULL, 'created', 'App\\Models\\Permission', 458, 'Permission #458 was created', '{\"attributes\": {\"id\": 458, \"name\": \"View Activity Logs\", \"slug\": \"activity_logs.view_any\", \"group\": \"system\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(673, NULL, 'created', 'App\\Models\\Permission', 459, 'Permission #459 was created', '{\"attributes\": {\"id\": 459, \"name\": \"View Activity Log Details\", \"slug\": \"activity_logs.view\", \"group\": \"system\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(674, NULL, 'created', 'App\\Models\\Permission', 460, 'Permission #460 was created', '{\"attributes\": {\"id\": 460, \"name\": \"Manage Settings\", \"slug\": \"settings.manage\", \"group\": \"system\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(675, NULL, 'created', 'App\\Models\\Permission', 461, 'Permission #461 was created', '{\"attributes\": {\"id\": 461, \"name\": \"Manage Queue Jobs\", \"slug\": \"system.jobs\", \"group\": \"system\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(676, NULL, 'created', 'App\\Models\\Permission', 462, 'Permission #462 was created', '{\"attributes\": {\"id\": 462, \"name\": \"View System Health & Logs\", \"slug\": \"system.logs\", \"group\": \"system\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(677, NULL, 'created', 'App\\Models\\Role', 67, 'Role #67 was created', '{\"attributes\": {\"id\": 67, \"name\": \"Super Admin\", \"slug\": \"super-admin\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\", \"description\": \"Full unrestricted access to all resources and settings.\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(678, NULL, 'created', 'App\\Models\\Role', 68, 'Role #68 was created', '{\"attributes\": {\"id\": 68, \"name\": \"Admin\", \"slug\": \"admin\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\", \"description\": \"Manage users and view roles, permissions, and audit logs.\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(679, NULL, 'created', 'App\\Models\\Role', 69, 'Role #69 was created', '{\"attributes\": {\"id\": 69, \"name\": \"Viewer\", \"slug\": \"viewer\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\", \"description\": \"Read-only access to the admin panel and users list.\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(680, NULL, 'created', 'App\\Models\\Setting', 101, 'Setting #101 was created', '{\"attributes\": {\"id\": 101, \"key\": \"site_name\", \"type\": \"string\", \"group\": \"general\", \"value\": \"Laravel\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(681, NULL, 'created', 'App\\Models\\Setting', 102, 'Setting #102 was created', '{\"attributes\": {\"id\": 102, \"key\": \"site_tagline\", \"type\": \"string\", \"group\": \"general\", \"value\": \"Startup Admin Boilerplate\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(682, NULL, 'created', 'App\\Models\\Setting', 103, 'Setting #103 was created', '{\"attributes\": {\"id\": 103, \"key\": \"support_email\", \"type\": \"string\", \"group\": \"general\", \"value\": \"support@example.com\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(683, NULL, 'created', 'App\\Models\\Setting', 104, 'Setting #104 was created', '{\"attributes\": {\"id\": 104, \"key\": \"maintenance_banner\", \"type\": \"string\", \"group\": \"system\", \"value\": \"\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(684, NULL, 'created', 'App\\Models\\Setting', 105, 'Setting #105 was created', '{\"attributes\": {\"id\": 105, \"key\": \"registration_enabled\", \"type\": \"boolean\", \"group\": \"auth\", \"value\": \"0\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\"}}', '127.0.0.1', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(685, 43, 'created', 'App\\Models\\User', 44, 'User #44 was created', '{\"attributes\": {\"id\": 44, \"name\": \"bhavik\", \"email\": \"bhavik@webmyne.com\", \"is_active\": true, \"created_at\": \"2026-11-27 11:47:15\", \"updated_at\": \"2026-11-27 11:47:15\"}}', '192.168.1.149', '2026-11-27 06:17:15', '2026-11-27 06:17:15'),
(686, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"soft\"}, \"attributes\": {\"theme\": \"modern\"}}', '192.168.1.149', '2026-11-27 06:54:56', '2026-11-27 06:54:56'),
(687, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"modern\"}, \"attributes\": {\"theme\": \"rose\"}}', '192.168.1.149', '2026-11-27 06:55:00', '2026-11-27 06:55:00'),
(688, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"rose\"}, \"attributes\": {\"theme\": \"noir\"}}', '192.168.1.149', '2026-11-27 06:55:05', '2026-11-27 06:55:05'),
(689, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"noir\"}, \"attributes\": {\"theme\": \"modern\"}}', '192.168.1.149', '2026-11-27 06:55:10', '2026-11-27 06:55:10'),
(690, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"modern\"}, \"attributes\": {\"theme\": \"soft\"}}', '192.168.1.149', '2026-11-27 06:55:22', '2026-11-27 06:55:22'),
(691, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"soft\"}, \"attributes\": {\"theme\": \"modern\"}}', '192.168.1.149', '2026-11-27 07:21:39', '2026-11-27 07:21:39'),
(692, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"modern\"}, \"attributes\": {\"theme\": \"soft\"}}', '192.168.1.149', '2026-11-27 07:21:45', '2026-11-27 07:21:45'),
(693, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"soft\"}, \"attributes\": {\"theme\": \"rose\"}}', '192.168.1.149', '2026-11-27 07:21:54', '2026-11-27 07:21:54'),
(694, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"rose\"}, \"attributes\": {\"theme\": \"soft\"}}', '192.168.1.149', '2026-11-27 07:45:00', '2026-11-27 07:45:00'),
(695, 43, 'updated', 'App\\Models\\Setting', 104, 'Setting \"maintenance_banner\" (#104) was updated', '{\"old\": {\"value\": \"\"}, \"attributes\": {\"value\": \"abcc\"}}', '192.168.1.149', '2026-11-27 08:02:19', '2026-11-27 08:02:19'),
(696, 43, 'updated', 'App\\Models\\Setting', 104, 'Setting \"maintenance_banner\" (#104) was updated', '{\"old\": {\"value\": \"abcc\"}, \"attributes\": {\"value\": \"\"}}', '192.168.1.149', '2026-11-27 08:02:38', '2026-11-27 08:02:38'),
(697, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"soft\"}, \"attributes\": {\"theme\": \"noir\"}}', '192.168.1.91', '2026-12-01 00:24:18', '2026-12-01 00:24:18'),
(698, NULL, 'created', 'App\\Models\\Permission', 463, 'Permission \"View Categories\" (#463) was created', '{\"attributes\": {\"id\": 463, \"name\": \"View Categories\", \"slug\": \"categories.view_any\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:22\", \"updated_at\": \"2026-12-01 07:29:22\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(699, NULL, 'created', 'App\\Models\\Permission', 464, 'Permission \"Manage Categories\" (#464) was created', '{\"attributes\": {\"id\": 464, \"name\": \"Manage Categories\", \"slug\": \"categories.manage\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(700, NULL, 'created', 'App\\Models\\Permission', 465, 'Permission \"View Products\" (#465) was created', '{\"attributes\": {\"id\": 465, \"name\": \"View Products\", \"slug\": \"products.view_any\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(701, NULL, 'created', 'App\\Models\\Permission', 466, 'Permission \"View Product Details\" (#466) was created', '{\"attributes\": {\"id\": 466, \"name\": \"View Product Details\", \"slug\": \"products.view\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(702, NULL, 'created', 'App\\Models\\Permission', 467, 'Permission \"Create Products\" (#467) was created', '{\"attributes\": {\"id\": 467, \"name\": \"Create Products\", \"slug\": \"products.create\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(703, NULL, 'created', 'App\\Models\\Permission', 468, 'Permission \"Update Products\" (#468) was created', '{\"attributes\": {\"id\": 468, \"name\": \"Update Products\", \"slug\": \"products.update\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(704, NULL, 'created', 'App\\Models\\Permission', 469, 'Permission \"Delete Products\" (#469) was created', '{\"attributes\": {\"id\": 469, \"name\": \"Delete Products\", \"slug\": \"products.delete\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(705, NULL, 'created', 'App\\Models\\Permission', 470, 'Permission \"Update Daily Prices\" (#470) was created', '{\"attributes\": {\"id\": 470, \"name\": \"Update Daily Prices\", \"slug\": \"daily_prices.update\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(706, NULL, 'created', 'App\\Models\\Permission', 471, 'Permission \"View Stock\" (#471) was created', '{\"attributes\": {\"id\": 471, \"name\": \"View Stock\", \"slug\": \"stock.view\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(707, NULL, 'created', 'App\\Models\\Permission', 472, 'Permission \"Update Stock\" (#472) was created', '{\"attributes\": {\"id\": 472, \"name\": \"Update Stock\", \"slug\": \"stock.update\", \"group\": \"catalogue\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(708, NULL, 'created', 'App\\Models\\Permission', 473, 'Permission \"View Orders\" (#473) was created', '{\"attributes\": {\"id\": 473, \"name\": \"View Orders\", \"slug\": \"orders.view_any\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(709, NULL, 'created', 'App\\Models\\Permission', 474, 'Permission \"View Order Details\" (#474) was created', '{\"attributes\": {\"id\": 474, \"name\": \"View Order Details\", \"slug\": \"orders.view\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(710, NULL, 'created', 'App\\Models\\Permission', 475, 'Permission \"Create Orders\" (#475) was created', '{\"attributes\": {\"id\": 475, \"name\": \"Create Orders\", \"slug\": \"orders.create\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(711, NULL, 'created', 'App\\Models\\Permission', 476, 'Permission \"Update Orders\" (#476) was created', '{\"attributes\": {\"id\": 476, \"name\": \"Update Orders\", \"slug\": \"orders.update\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(712, NULL, 'created', 'App\\Models\\Permission', 477, 'Permission \"Cancel Orders\" (#477) was created', '{\"attributes\": {\"id\": 477, \"name\": \"Cancel Orders\", \"slug\": \"orders.cancel\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(713, NULL, 'created', 'App\\Models\\Permission', 478, 'Permission \"Print Orders\" (#478) was created', '{\"attributes\": {\"id\": 478, \"name\": \"Print Orders\", \"slug\": \"orders.print\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(714, NULL, 'created', 'App\\Models\\Permission', 479, 'Permission \"View Customers\" (#479) was created', '{\"attributes\": {\"id\": 479, \"name\": \"View Customers\", \"slug\": \"customers.view_any\", \"group\": \"customers\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(715, NULL, 'created', 'App\\Models\\Permission', 480, 'Permission \"View Customer Details\" (#480) was created', '{\"attributes\": {\"id\": 480, \"name\": \"View Customer Details\", \"slug\": \"customers.view\", \"group\": \"customers\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(716, NULL, 'created', 'App\\Models\\Permission', 481, 'Permission \"Block Customers\" (#481) was created', '{\"attributes\": {\"id\": 481, \"name\": \"Block Customers\", \"slug\": \"customers.block\", \"group\": \"customers\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(717, NULL, 'created', 'App\\Models\\Permission', 482, 'Permission \"View Delivery Boys\" (#482) was created', '{\"attributes\": {\"id\": 482, \"name\": \"View Delivery Boys\", \"slug\": \"delivery_boys.view_any\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(718, NULL, 'created', 'App\\Models\\Permission', 483, 'Permission \"Manage Delivery Boys\" (#483) was created', '{\"attributes\": {\"id\": 483, \"name\": \"Manage Delivery Boys\", \"slug\": \"delivery_boys.manage\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(719, NULL, 'created', 'App\\Models\\Permission', 484, 'Permission \"Manage Delivery Areas\" (#484) was created', '{\"attributes\": {\"id\": 484, \"name\": \"Manage Delivery Areas\", \"slug\": \"delivery_areas.manage\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(720, NULL, 'created', 'App\\Models\\Permission', 485, 'Permission \"Manage Delivery Slots\" (#485) was created', '{\"attributes\": {\"id\": 485, \"name\": \"Manage Delivery Slots\", \"slug\": \"delivery_slots.manage\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(721, NULL, 'created', 'App\\Models\\Permission', 486, 'Permission \"Manage Coupons\" (#486) was created', '{\"attributes\": {\"id\": 486, \"name\": \"Manage Coupons\", \"slug\": \"coupons.manage\", \"group\": \"growth\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(722, NULL, 'created', 'App\\Models\\Permission', 487, 'Permission \"Verify Cash Settlements\" (#487) was created', '{\"attributes\": {\"id\": 487, \"name\": \"Verify Cash Settlements\", \"slug\": \"cash_settlements.verify\", \"group\": \"operations\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(723, NULL, 'created', 'App\\Models\\Permission', 488, 'Permission \"View Sales Reports\" (#488) was created', '{\"attributes\": {\"id\": 488, \"name\": \"View Sales Reports\", \"slug\": \"reports.view\", \"group\": \"reports\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(724, NULL, 'updated', 'App\\Models\\Role', 68, 'Role \"Admin\" (#68) was updated', '{\"old\": {\"description\": \"Manage users and view roles, permissions, and audit logs.\"}, \"attributes\": {\"description\": \"Manage store operations, users, catalogue, orders, drivers, and reports.\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(725, NULL, 'created', 'App\\Models\\Role', 70, 'Role \"Manager\" (#70) was created', '{\"attributes\": {\"id\": 70, \"name\": \"Manager\", \"slug\": \"manager\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\", \"description\": \"Manage daily prices, stock, orders, drivers, and COD settlements.\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(726, NULL, 'created', 'App\\Models\\Role', 71, 'Role \"Staff\" (#71) was created', '{\"attributes\": {\"id\": 71, \"name\": \"Staff\", \"slug\": \"staff\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\", \"description\": \"View and print morning orders, packing lists, and stock levels.\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(727, NULL, 'created', 'App\\Models\\Setting', 106, 'Setting \"support_phone\" (#106) was created', '{\"attributes\": {\"id\": 106, \"key\": \"support_phone\", \"type\": \"string\", \"group\": \"general\", \"value\": \"9876543210\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(728, NULL, 'created', 'App\\Models\\Setting', 107, 'Setting \"whatsapp_number\" (#107) was created', '{\"attributes\": {\"id\": 107, \"key\": \"whatsapp_number\", \"type\": \"string\", \"group\": \"general\", \"value\": \"9876543210\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(729, NULL, 'created', 'App\\Models\\Setting', 108, 'Setting \"business_logo\" (#108) was created', '{\"attributes\": {\"id\": 108, \"key\": \"business_logo\", \"type\": \"string\", \"group\": \"general\", \"value\": \"\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(730, NULL, 'created', 'App\\Models\\Setting', 109, 'Setting \"order_cutoff_time\" (#109) was created', '{\"attributes\": {\"id\": 109, \"key\": \"order_cutoff_time\", \"type\": \"string\", \"group\": \"delivery\", \"value\": \"07:00 AM\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(731, NULL, 'created', 'App\\Models\\Setting', 110, 'Setting \"default_delivery_slot\" (#110) was created', '{\"attributes\": {\"id\": 110, \"key\": \"default_delivery_slot\", \"type\": \"string\", \"group\": \"delivery\", \"value\": \"8:00 AM - 12:00 PM\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(732, NULL, 'created', 'App\\Models\\Setting', 111, 'Setting \"default_delivery_fee\" (#111) was created', '{\"attributes\": {\"id\": 111, \"key\": \"default_delivery_fee\", \"type\": \"decimal\", \"group\": \"delivery\", \"value\": \"0\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(733, NULL, 'created', 'App\\Models\\Setting', 112, 'Setting \"free_delivery_above\" (#112) was created', '{\"attributes\": {\"id\": 112, \"key\": \"free_delivery_above\", \"type\": \"decimal\", \"group\": \"delivery\", \"value\": \"0\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(734, NULL, 'created', 'App\\Models\\Setting', 113, 'Setting \"enable_self_pickup\" (#113) was created', '{\"attributes\": {\"id\": 113, \"key\": \"enable_self_pickup\", \"type\": \"boolean\", \"group\": \"delivery\", \"value\": \"0\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(735, NULL, 'created', 'App\\Models\\Setting', 114, 'Setting \"cod_enabled\" (#114) was created', '{\"attributes\": {\"id\": 114, \"key\": \"cod_enabled\", \"type\": \"boolean\", \"group\": \"payment\", \"value\": \"1\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(736, NULL, 'created', 'App\\Models\\Setting', 115, 'Setting \"online_payment_enabled\" (#115) was created', '{\"attributes\": {\"id\": 115, \"key\": \"online_payment_enabled\", \"type\": \"boolean\", \"group\": \"payment\", \"value\": \"1\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(737, NULL, 'created', 'App\\Models\\Setting', 116, 'Setting \"auto_confirm_cod\" (#116) was created', '{\"attributes\": {\"id\": 116, \"key\": \"auto_confirm_cod\", \"type\": \"boolean\", \"group\": \"orders\", \"value\": \"1\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(738, NULL, 'created', 'App\\Models\\Setting', 117, 'Setting \"auto_confirm_online\" (#117) was created', '{\"attributes\": {\"id\": 117, \"key\": \"auto_confirm_online\", \"type\": \"boolean\", \"group\": \"orders\", \"value\": \"1\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(739, NULL, 'created', 'App\\Models\\DeliverySlot', 1, 'DeliverySlot \"Morning Slot\" (#1) was created', '{\"attributes\": {\"id\": 1, \"name\": \"Morning Slot\", \"label\": \"8:00 AM - 12:00 PM\", \"end_time\": \"12:00:00\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:23\", \"max_orders\": null, \"sort_order\": 1, \"start_time\": \"08:00:00\", \"updated_at\": \"2026-12-01 07:29:23\", \"cutoff_time\": \"07:00:00\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(740, NULL, 'created', 'App\\Models\\DeliverySlot', 2, 'DeliverySlot \"Evening Slot\" (#2) was created', '{\"attributes\": {\"id\": 2, \"name\": \"Evening Slot\", \"label\": \"5:00 PM - 8:00 PM\", \"end_time\": \"20:00:00\", \"is_active\": false, \"created_at\": \"2026-12-01 07:29:23\", \"max_orders\": null, \"sort_order\": 2, \"start_time\": \"17:00:00\", \"updated_at\": \"2026-12-01 07:29:23\", \"cutoff_time\": \"16:00:00\"}}', '127.0.0.1', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(741, NULL, 'created', 'App\\Models\\Category', 1, 'Category \"Leafy Greens\" (#1) was created', '{\"attributes\": {\"id\": 1, \"name\": \"Leafy Greens\", \"slug\": \"leafy-greens\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 1, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(742, NULL, 'created', 'App\\Models\\Category', 2, 'Category \"Root Vegetables\" (#2) was created', '{\"attributes\": {\"id\": 2, \"name\": \"Root Vegetables\", \"slug\": \"root-vegetables\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 2, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(743, NULL, 'created', 'App\\Models\\Category', 3, 'Category \"Gourds & Squashes\" (#3) was created', '{\"attributes\": {\"id\": 3, \"name\": \"Gourds & Squashes\", \"slug\": \"gourds-squashes\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 3, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(744, NULL, 'created', 'App\\Models\\Category', 4, 'Category \"Exotic\" (#4) was created', '{\"attributes\": {\"id\": 4, \"name\": \"Exotic\", \"slug\": \"exotic\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 4, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(745, NULL, 'created', 'App\\Models\\Category', 5, 'Category \"Herbs & Chillies\" (#5) was created', '{\"attributes\": {\"id\": 5, \"name\": \"Herbs & Chillies\", \"slug\": \"herbs-chillies\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 5, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(746, NULL, 'created', 'App\\Models\\Category', 6, 'Category \"Seasonal\" (#6) was created', '{\"attributes\": {\"id\": 6, \"name\": \"Seasonal\", \"slug\": \"seasonal\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"sort_order\": 6, \"updated_at\": \"2026-12-01 07:29:29\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(747, NULL, 'created', 'App\\Models\\DeliveryBoy', 1, 'DeliveryBoy \"Ramesh Patel\" (#1) was created', '{\"attributes\": {\"id\": 1, \"name\": \"Ramesh Patel\", \"mobile\": \"9825011223\", \"status\": \"active\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"updated_at\": \"2026-12-01 07:29:29\", \"assigned_area_ids\": \"[1,3,9]\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(748, NULL, 'created', 'App\\Models\\DeliveryBoy', 2, 'DeliveryBoy \"Suresh Kumar\" (#2) was created', '{\"attributes\": {\"id\": 2, \"name\": \"Suresh Kumar\", \"mobile\": \"9825022334\", \"status\": \"active\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:29\", \"updated_at\": \"2026-12-01 07:29:29\", \"assigned_area_ids\": \"[2,11]\"}}', '127.0.0.1', '2026-12-01 01:59:29', '2026-12-01 01:59:29'),
(749, NULL, 'created', 'App\\Models\\DeliveryBoy', 3, 'DeliveryBoy \"Vikram Solanki\" (#3) was created', '{\"attributes\": {\"id\": 3, \"name\": \"Vikram Solanki\", \"mobile\": \"9825033445\", \"status\": \"off_duty\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_area_ids\": \"[4,5,8]\"}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(750, NULL, 'created', 'App\\Models\\DeliveryBoy', 4, 'DeliveryBoy \"Jignesh Prajapati\" (#4) was created', '{\"attributes\": {\"id\": 4, \"name\": \"Jignesh Prajapati\", \"mobile\": \"9825044556\", \"status\": \"active\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_area_ids\": \"[6,7,10]\"}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(751, NULL, 'created', 'App\\Models\\DeliveryBoy', 5, 'DeliveryBoy \"Manoj Vaghela\" (#5) was created', '{\"attributes\": {\"id\": 5, \"name\": \"Manoj Vaghela\", \"mobile\": \"9825055667\", \"status\": \"off_duty\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_area_ids\": \"[]\"}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(752, NULL, 'created', 'App\\Models\\DeliveryArea', 1, 'DeliveryArea \"Bopal & South Bopal\" (#1) was created', '{\"attributes\": {\"id\": 1, \"city\": \"Ahmedabad\", \"name\": \"Bopal & South Bopal\", \"pincode\": \"380058\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 1}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(753, NULL, 'created', 'App\\Models\\DeliveryArea', 2, 'DeliveryArea \"Satellite & Jodhpur\" (#2) was created', '{\"attributes\": {\"id\": 2, \"city\": \"Ahmedabad\", \"name\": \"Satellite & Jodhpur\", \"pincode\": \"380015\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 2}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(754, NULL, 'created', 'App\\Models\\DeliveryArea', 3, 'DeliveryArea \"Prahlad Nagar & Anand Nagar\" (#3) was created', '{\"attributes\": {\"id\": 3, \"city\": \"Ahmedabad\", \"name\": \"Prahlad Nagar & Anand Nagar\", \"pincode\": \"380051\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 1}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(755, NULL, 'created', 'App\\Models\\DeliveryArea', 4, 'DeliveryArea \"Vastrapur & Mansi Circle\" (#4) was created', '{\"attributes\": {\"id\": 4, \"city\": \"Ahmedabad\", \"name\": \"Vastrapur & Mansi Circle\", \"pincode\": \"380054\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 3}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(756, NULL, 'created', 'App\\Models\\DeliveryArea', 5, 'DeliveryArea \"Bodakdev & Judges Bungalow\" (#5) was created', '{\"attributes\": {\"id\": 5, \"city\": \"Ahmedabad\", \"name\": \"Bodakdev & Judges Bungalow\", \"pincode\": \"380054\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 3}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(757, NULL, 'created', 'App\\Models\\DeliveryArea', 6, 'DeliveryArea \"Navrangpura & CG Road\" (#6) was created', '{\"attributes\": {\"id\": 6, \"city\": \"Ahmedabad\", \"name\": \"Navrangpura & CG Road\", \"pincode\": \"380009\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 4}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(758, NULL, 'created', 'App\\Models\\DeliveryArea', 7, 'DeliveryArea \"SG Highway & Gota\" (#7) was created', '{\"attributes\": {\"id\": 7, \"city\": \"Ahmedabad\", \"name\": \"SG Highway & Gota\", \"pincode\": \"382481\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 4}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(759, NULL, 'created', 'App\\Models\\DeliveryArea', 8, 'DeliveryArea \"Thaltej & Science City\" (#8) was created', '{\"attributes\": {\"id\": 8, \"city\": \"Ahmedabad\", \"name\": \"Thaltej & Science City\", \"pincode\": \"380059\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 3}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(760, NULL, 'created', 'App\\Models\\DeliveryArea', 9, 'DeliveryArea \"Shela & Club O7 Road\" (#9) was created', '{\"attributes\": {\"id\": 9, \"city\": \"Ahmedabad\", \"name\": \"Shela & Club O7 Road\", \"pincode\": \"380058\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 1}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(761, NULL, 'created', 'App\\Models\\DeliveryArea', 10, 'DeliveryArea \"Chandkheda & Motera\" (#10) was created', '{\"attributes\": {\"id\": 10, \"city\": \"Ahmedabad\", \"name\": \"Chandkheda & Motera\", \"pincode\": \"382424\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 4}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(762, NULL, 'created', 'App\\Models\\DeliveryArea', 11, 'DeliveryArea \"Paldi & Ambawadi\" (#11) was created', '{\"attributes\": {\"id\": 11, \"city\": \"Ahmedabad\", \"name\": \"Paldi & Ambawadi\", \"pincode\": \"380007\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": 2}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(763, NULL, 'created', 'App\\Models\\DeliveryArea', 12, 'DeliveryArea \"Maninagar & Kankaria\" (#12) was created', '{\"attributes\": {\"id\": 12, \"city\": \"Ahmedabad\", \"name\": \"Maninagar & Kankaria\", \"pincode\": \"380008\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"updated_at\": \"2026-12-01 07:29:30\", \"assigned_delivery_boy_id\": null}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(764, NULL, 'created', 'App\\Models\\Product', 1, 'Product #1 was created', '{\"attributes\": {\"id\": 1, \"slug\": \"tomato-hybrid\", \"unit\": \"kg\", \"name_en\": \"Tomato Hybrid\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"ટામેટા / टमाटर\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 2, \"is_featured\": true, \"current_stock\": 85, \"opening_stock\": 85, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 40, \"low_stock_threshold\": 15, \"yesterday_price_per_kg\": 35}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(765, NULL, 'created', 'App\\Models\\Product', 2, 'Product #2 was created', '{\"attributes\": {\"id\": 2, \"slug\": \"potato-batata-aloo\", \"unit\": \"kg\", \"name_en\": \"Potato (Batata / Aloo)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"બટાકા / आलू\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 2, \"is_featured\": true, \"current_stock\": 120, \"opening_stock\": 120, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 30, \"low_stock_threshold\": 20, \"yesterday_price_per_kg\": 30}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(766, NULL, 'created', 'App\\Models\\Product', 3, 'Product #3 was created', '{\"attributes\": {\"id\": 3, \"slug\": \"onion-dungri-pyaaz\", \"unit\": \"kg\", \"name_en\": \"Onion (Dungri / Pyaaz)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"ડુંગળી / प्याज\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 2, \"is_featured\": true, \"current_stock\": 100, \"opening_stock\": 100, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 45, \"low_stock_threshold\": 20, \"yesterday_price_per_kg\": 48}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(767, NULL, 'created', 'App\\Models\\Product', 4, 'Product #4 was created', '{\"attributes\": {\"id\": 4, \"slug\": \"fresh-palak-spinach\", \"unit\": \"kg\", \"name_en\": \"Fresh Palak (Spinach)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"પાલક / पालक\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 1, \"is_featured\": true, \"current_stock\": 40, \"opening_stock\": 40, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 35, \"low_stock_threshold\": 8, \"yesterday_price_per_kg\": 40}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(768, NULL, 'created', 'App\\Models\\Product', 5, 'Product #5 was created', '{\"attributes\": {\"id\": 5, \"slug\": \"fresh-coriander-kothmir\", \"unit\": \"kg\", \"name_en\": \"Fresh Coriander (Kothmir)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"કોથમીર / धनिया\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 5, \"is_featured\": true, \"current_stock\": 30, \"opening_stock\": 30, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 60, \"low_stock_threshold\": 10, \"yesterday_price_per_kg\": 50}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(769, NULL, 'created', 'App\\Models\\Product', 6, 'Product #6 was created', '{\"attributes\": {\"id\": 6, \"slug\": \"green-chillies-lila-marcha\", \"unit\": \"kg\", \"name_en\": \"Green Chillies (Lila Marcha)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"લીલા મરચાં / हरी मिर्च\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 5, \"is_featured\": false, \"current_stock\": 25, \"opening_stock\": 25, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 80, \"low_stock_threshold\": 5, \"yesterday_price_per_kg\": 80}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(770, NULL, 'created', 'App\\Models\\Product', 7, 'Product #7 was created', '{\"attributes\": {\"id\": 7, \"slug\": \"ginger-aadu-adrak\", \"unit\": \"kg\", \"name_en\": \"Ginger (Aadu / Adrak)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"આદુ / अदरक\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 5, \"is_featured\": false, \"current_stock\": 20, \"opening_stock\": 20, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 140, \"low_stock_threshold\": 6, \"yesterday_price_per_kg\": 150}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(771, NULL, 'created', 'App\\Models\\Product', 8, 'Product #8 was created', '{\"attributes\": {\"id\": 8, \"slug\": \"bottle-gourd-dudhi-lauki\", \"unit\": \"kg\", \"name_en\": \"Bottle Gourd (Dudhi / Lauki)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"દૂધી / लौकी\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 3, \"is_featured\": false, \"current_stock\": 50, \"opening_stock\": 50, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 38, \"low_stock_threshold\": 10, \"yesterday_price_per_kg\": 35}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(772, NULL, 'created', 'App\\Models\\Product', 9, 'Product #9 was created', '{\"attributes\": {\"id\": 9, \"slug\": \"lady-finger-bhindi\", \"unit\": \"kg\", \"name_en\": \"Lady Finger (Bhindi)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"ભીંડા / भिंडी\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 6, \"is_featured\": true, \"current_stock\": 45, \"opening_stock\": 45, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 65, \"low_stock_threshold\": 8, \"yesterday_price_per_kg\": 60}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(773, NULL, 'created', 'App\\Models\\Product', 10, 'Product #10 was created', '{\"attributes\": {\"id\": 10, \"slug\": \"fresh-broccoli\", \"unit\": \"kg\", \"name_en\": \"Fresh Broccoli\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"બ્રોકોલી / ब्रोकोली\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 4, \"is_featured\": true, \"current_stock\": 25, \"opening_stock\": 25, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 120, \"low_stock_threshold\": 5, \"yesterday_price_per_kg\": 130}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(774, NULL, 'created', 'App\\Models\\Product', 11, 'Product #11 was created', '{\"attributes\": {\"id\": 11, \"slug\": \"cauliflower-fulewar-gobhi\", \"unit\": \"kg\", \"name_en\": \"Cauliflower (Fulewar / Gobhi)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:30\", \"name_local\": \"ફુલેવર / फूलगोभी\", \"updated_at\": \"2026-12-01 07:29:30\", \"category_id\": 6, \"is_featured\": false, \"current_stock\": 50, \"opening_stock\": 50, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 45, \"low_stock_threshold\": 10, \"yesterday_price_per_kg\": 40}}', '127.0.0.1', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(775, NULL, 'created', 'App\\Models\\Product', 12, 'Product #12 was created', '{\"attributes\": {\"id\": 12, \"slug\": \"fresh-green-peas-vatana-matar\", \"unit\": \"kg\", \"name_en\": \"Fresh Green Peas (Vatana / Matar)\", \"is_active\": true, \"created_at\": \"2026-12-01 07:29:31\", \"name_local\": \"વટાણા / मटर\", \"updated_at\": \"2026-12-01 07:29:31\", \"category_id\": 6, \"is_featured\": true, \"current_stock\": 60, \"opening_stock\": 60, \"freshness_note\": \"Farm fresh hand-picked daily\", \"base_price_per_kg\": 70, \"low_stock_threshold\": 12, \"yesterday_price_per_kg\": 75}}', '127.0.0.1', '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(776, NULL, 'updated', 'App\\Models\\Category', 1, 'Category \"Leafy Greens\" (#1) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/leafy-greens.png\"}}', '127.0.0.1', '2026-12-01 02:38:10', '2026-12-01 02:38:10'),
(777, NULL, 'updated', 'App\\Models\\Category', 2, 'Category \"Root Vegetables\" (#2) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/root-vegetables.png\"}}', '127.0.0.1', '2026-12-01 02:38:10', '2026-12-01 02:38:10'),
(778, NULL, 'updated', 'App\\Models\\Category', 3, 'Category \"Gourds & Squashes\" (#3) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/gourds-squashes.png\"}}', '127.0.0.1', '2026-12-01 02:38:10', '2026-12-01 02:38:10'),
(779, NULL, 'updated', 'App\\Models\\Category', 4, 'Category \"Exotic\" (#4) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/exotic.png\"}}', '127.0.0.1', '2026-12-01 02:38:11', '2026-12-01 02:38:11'),
(780, NULL, 'updated', 'App\\Models\\Category', 5, 'Category \"Herbs & Chillies\" (#5) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/herbs-chillies.png\"}}', '127.0.0.1', '2026-12-01 02:38:11', '2026-12-01 02:38:11'),
(781, NULL, 'updated', 'App\\Models\\Category', 6, 'Category \"Seasonal\" (#6) was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"categories/seasonal.png\"}}', '127.0.0.1', '2026-12-01 02:38:11', '2026-12-01 02:38:11'),
(782, NULL, 'updated', 'App\\Models\\Product', 1, 'Product #1 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/tomato-hybrid.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(783, NULL, 'updated', 'App\\Models\\Product', 2, 'Product #2 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/potato-batata-aloo.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(784, NULL, 'updated', 'App\\Models\\Product', 3, 'Product #3 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/onion-dungri-pyaaz.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(785, NULL, 'updated', 'App\\Models\\Product', 4, 'Product #4 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/fresh-palak-spinach.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(786, NULL, 'updated', 'App\\Models\\Product', 5, 'Product #5 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/fresh-coriander-kothmir.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12');
INSERT INTO `activity_logs` (`id`, `user_id`, `event`, `subject_type`, `subject_id`, `description`, `properties`, `ip_address`, `created_at`, `updated_at`) VALUES
(787, NULL, 'updated', 'App\\Models\\Product', 6, 'Product #6 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/green-chillies-lila-marcha.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(788, NULL, 'updated', 'App\\Models\\Product', 7, 'Product #7 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/ginger-aadu-adrak.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(789, NULL, 'updated', 'App\\Models\\Product', 8, 'Product #8 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/bottle-gourd-dudhi-lauki.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(790, NULL, 'updated', 'App\\Models\\Product', 9, 'Product #9 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/lady-finger-bhindi.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(791, NULL, 'updated', 'App\\Models\\Product', 10, 'Product #10 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/fresh-broccoli.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(792, NULL, 'updated', 'App\\Models\\Product', 11, 'Product #11 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/cauliflower-fulewar-gobhi.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(793, NULL, 'updated', 'App\\Models\\Product', 12, 'Product #12 was updated', '{\"old\": {\"image_url\": null}, \"attributes\": {\"image_url\": \"products/fresh-green-peas-vatana-matar.png\"}}', '127.0.0.1', '2026-12-01 02:38:12', '2026-12-01 02:38:12'),
(794, NULL, 'updated', 'App\\Models\\Setting', 101, 'Setting \"site_name\" (#101) was updated', '{\"old\": {\"value\": \"Laravel\"}, \"attributes\": {\"value\": \"Balaji Enterprise\"}}', '127.0.0.1', '2026-12-01 02:53:13', '2026-12-01 02:53:13'),
(795, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"noir\"}, \"attributes\": {\"theme\": \"modern\"}}', '192.168.1.149', '2026-12-01 02:54:19', '2026-12-01 02:54:19'),
(796, 43, 'updated', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was updated', '{\"old\": {\"theme\": \"modern\"}, \"attributes\": {\"theme\": \"balaji\"}}', '192.168.1.149', '2026-12-01 02:54:37', '2026-12-01 02:54:37'),
(797, 43, 'deleted', 'App\\Models\\User', 44, 'User \"bhavik\" (#44) was deleted', '{\"attributes\": {\"id\": 44, \"name\": \"bhavik\", \"email\": \"bhavik@webmyne.com\", \"theme\": \"soft\", \"locale\": \"en\", \"mobile\": null, \"fcm_token\": null, \"is_active\": 1, \"avatar_url\": null, \"created_at\": \"2026-11-27 11:47:15\", \"deleted_at\": \"2026-12-01 08:29:50\", \"updated_at\": \"2026-12-01 08:29:50\", \"last_login_at\": \"2026-11-27 11:48:26\", \"token_version\": 1, \"email_verified_at\": null, \"has_email_authentication\": 0}}', '192.168.1.149', '2026-12-01 02:59:50', '2026-12-01 02:59:50'),
(798, NULL, 'created', 'App\\Models\\Role', 72, 'Role \"Customer\" (#72) was created', '{\"attributes\": {\"id\": 72, \"name\": \"Customer\", \"slug\": \"customer\", \"created_at\": \"2026-12-01 08:32:51\", \"updated_at\": \"2026-12-01 08:32:51\", \"description\": \"Customer app shopper account with product browsing and own order permissions.\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(799, NULL, 'created', 'App\\Models\\Role', 73, 'Role \"Deliveryman\" (#73) was created', '{\"attributes\": {\"id\": 73, \"name\": \"Deliveryman\", \"slug\": \"deliveryman\", \"created_at\": \"2026-12-01 08:32:51\", \"updated_at\": \"2026-12-01 08:32:51\", \"description\": \"Delivery partner permissions for viewing assigned orders, updating status, and COD delivery.\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(800, NULL, 'deleted', 'App\\Models\\Role', 69, 'Role \"Viewer\" (#69) was deleted', '{\"attributes\": {\"id\": 69, \"name\": \"Viewer\", \"slug\": \"viewer\", \"created_at\": \"2026-11-27 11:38:30\", \"updated_at\": \"2026-11-27 11:38:30\", \"description\": \"Read-only access to the admin panel and users list.\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(801, NULL, 'deleted', 'App\\Models\\Role', 70, 'Role \"Manager\" (#70) was deleted', '{\"attributes\": {\"id\": 70, \"name\": \"Manager\", \"slug\": \"manager\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\", \"description\": \"Manage daily prices, stock, orders, drivers, and COD settlements.\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(802, NULL, 'deleted', 'App\\Models\\Role', 71, 'Role \"Staff\" (#71) was deleted', '{\"attributes\": {\"id\": 71, \"name\": \"Staff\", \"slug\": \"staff\", \"created_at\": \"2026-12-01 07:29:23\", \"updated_at\": \"2026-12-01 07:29:23\", \"description\": \"View and print morning orders, packing lists, and stock levels.\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(803, NULL, 'created', 'App\\Models\\User', 45, 'User \"Test User\" (#45) was created', '{\"attributes\": {\"id\": 45, \"name\": \"Test User\", \"email\": \"test@example.com\", \"mobile\": null, \"is_active\": true, \"created_at\": \"2026-12-01 08:32:51\", \"updated_at\": \"2026-12-01 08:32:51\"}}', '127.0.0.1', '2026-12-01 03:02:51', '2026-12-01 03:02:51'),
(804, NULL, 'created', 'App\\Models\\User', 46, 'User \"Balaji Super Admin\" (#46) was created', '{\"attributes\": {\"id\": 46, \"name\": \"Balaji Super Admin\", \"email\": \"superadmin@balajienterprise.com\", \"mobile\": \"9800000001\", \"is_active\": true, \"created_at\": \"2026-12-01 08:32:52\", \"updated_at\": \"2026-12-01 08:32:52\"}}', '127.0.0.1', '2026-12-01 03:02:52', '2026-12-01 03:02:52'),
(805, NULL, 'created', 'App\\Models\\User', 47, 'User \"Balaji Store Admin\" (#47) was created', '{\"attributes\": {\"id\": 47, \"name\": \"Balaji Store Admin\", \"email\": \"storeadmin@balajienterprise.com\", \"mobile\": \"9800000002\", \"is_active\": true, \"created_at\": \"2026-12-01 08:32:52\", \"updated_at\": \"2026-12-01 08:32:52\"}}', '127.0.0.1', '2026-12-01 03:02:52', '2026-12-01 03:02:52'),
(806, NULL, 'created', 'App\\Models\\User', 48, 'User \"Ramesh Customer\" (#48) was created', '{\"attributes\": {\"id\": 48, \"name\": \"Ramesh Customer\", \"email\": \"customer@balajienterprise.com\", \"mobile\": \"9800000003\", \"is_active\": true, \"created_at\": \"2026-12-01 08:32:52\", \"updated_at\": \"2026-12-01 08:32:52\"}}', '127.0.0.1', '2026-12-01 03:02:52', '2026-12-01 03:02:52'),
(807, NULL, 'created', 'App\\Models\\User', 49, 'User \"Mahesh Deliveryman\" (#49) was created', '{\"attributes\": {\"id\": 49, \"name\": \"Mahesh Deliveryman\", \"email\": \"deliveryman@balajienterprise.com\", \"mobile\": \"9800000004\", \"is_active\": true, \"created_at\": \"2026-12-01 08:32:53\", \"updated_at\": \"2026-12-01 08:32:53\"}}', '127.0.0.1', '2026-12-01 03:02:53', '2026-12-01 03:02:53'),
(808, 43, 'impersonated', 'App\\Models\\User', 46, 'Started impersonating superadmin@balajienterprise.com', NULL, '192.168.1.149', '2026-12-01 03:05:39', '2026-12-01 03:05:39'),
(809, 43, 'stopped_impersonation', 'App\\Models\\User', 46, 'Stopped impersonating superadmin@balajienterprise.com', NULL, '192.168.1.149', '2026-12-01 03:05:47', '2026-12-01 03:05:47'),
(810, 43, 'deleted', 'App\\Models\\User', 45, 'User \"Test User\" (#45) was deleted', '{\"attributes\": {\"id\": 45, \"name\": \"Test User\", \"email\": \"test@example.com\", \"theme\": \"soft\", \"locale\": \"en\", \"mobile\": null, \"fcm_token\": null, \"is_active\": 1, \"avatar_url\": null, \"created_at\": \"2026-12-01 08:32:51\", \"deleted_at\": \"2026-12-01 08:36:43\", \"updated_at\": \"2026-12-01 08:36:43\", \"last_login_at\": null, \"token_version\": 1, \"email_verified_at\": null, \"has_email_authentication\": 0}}', '192.168.1.149', '2026-12-01 03:06:43', '2026-12-01 03:06:43'),
(811, NULL, 'updated', 'App\\Models\\Role', 72, 'Role \"Customer\" (#72) was updated', '{\"old\": {\"description\": \"Customer app shopper account with product browsing and own order permissions.\"}, \"attributes\": {\"description\": \"Customer app shopper account scoped strictly to own orders (no admin panel access).\"}}', '127.0.0.1', '2026-12-01 03:07:01', '2026-12-01 03:07:01'),
(812, 46, 'deleted', 'App\\Models\\User', 43, 'User \"Test User\" (#43) was deleted', '{\"attributes\": {\"id\": 43, \"name\": \"Test User\", \"email\": \"admin@example.com\", \"theme\": \"balaji\", \"locale\": \"en\", \"mobile\": null, \"fcm_token\": null, \"is_active\": 1, \"avatar_url\": null, \"created_at\": \"2026-11-27 11:40:05\", \"deleted_at\": \"2026-12-01 08:37:48\", \"updated_at\": \"2026-12-01 08:37:48\", \"last_login_at\": \"2026-12-01 08:35:47\", \"token_version\": 1, \"email_verified_at\": null, \"has_email_authentication\": 0}}', '192.168.1.149', '2026-12-01 03:07:48', '2026-12-01 03:07:48'),
(813, 46, 'updated', 'App\\Models\\User', 47, 'User \"Balaji Store Admin\" (#47) was updated', '{\"old\": {\"email\": \"storeadmin@balajienterprise.com\"}, \"attributes\": {\"email\": \"admin@balajienterprise.com\"}}', '192.168.1.149', '2026-12-01 03:07:59', '2026-12-01 03:07:59'),
(814, 47, 'updated', 'App\\Models\\Product', 12, 'Product #12 was updated', '{\"old\": {\"current_stock\": \"60.00\"}, \"attributes\": {\"current_stock\": 120}}', '192.168.1.149', '2026-12-01 03:32:32', '2026-12-01 03:32:32'),
(815, NULL, 'updated', 'App\\Models\\Category', 1, 'Category \"Leafy Greens\" (#1) was updated', '{\"old\": {\"image_url\": \"categories/leafy-greens.png\"}, \"attributes\": {\"image_url\": \"categories/leafy-greens.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(816, NULL, 'updated', 'App\\Models\\Category', 2, 'Category \"Root Vegetables\" (#2) was updated', '{\"old\": {\"image_url\": \"categories/root-vegetables.png\"}, \"attributes\": {\"image_url\": \"categories/root-vegetables.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(817, NULL, 'updated', 'App\\Models\\Category', 3, 'Category \"Gourds & Squashes\" (#3) was updated', '{\"old\": {\"image_url\": \"categories/gourds-squashes.png\"}, \"attributes\": {\"image_url\": \"categories/gourds-squashes.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(818, NULL, 'updated', 'App\\Models\\Category', 4, 'Category \"Exotic\" (#4) was updated', '{\"old\": {\"image_url\": \"categories/exotic.png\"}, \"attributes\": {\"image_url\": \"categories/exotic.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(819, NULL, 'updated', 'App\\Models\\Category', 5, 'Category \"Herbs & Chillies\" (#5) was updated', '{\"old\": {\"image_url\": \"categories/herbs-chillies.png\"}, \"attributes\": {\"image_url\": \"categories/herbs-chillies.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(820, NULL, 'updated', 'App\\Models\\Category', 6, 'Category \"Seasonal\" (#6) was updated', '{\"old\": {\"image_url\": \"categories/seasonal.png\"}, \"attributes\": {\"image_url\": \"categories/seasonal.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(821, NULL, 'updated', 'App\\Models\\DeliveryBoy', 1, 'DeliveryBoy \"Ramesh Patel\" (#1) was updated', '{\"old\": {\"photo_url\": null}, \"attributes\": {\"photo_url\": \"drivers/driver-1.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:00', '2026-12-01 04:08:00'),
(822, NULL, 'updated', 'App\\Models\\DeliveryBoy', 2, 'DeliveryBoy \"Suresh Kumar\" (#2) was updated', '{\"old\": {\"photo_url\": null}, \"attributes\": {\"photo_url\": \"drivers/driver-2.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(823, NULL, 'updated', 'App\\Models\\DeliveryBoy', 3, 'DeliveryBoy \"Vikram Solanki\" (#3) was updated', '{\"old\": {\"photo_url\": null}, \"attributes\": {\"photo_url\": \"drivers/driver-3.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(824, NULL, 'updated', 'App\\Models\\DeliveryBoy', 4, 'DeliveryBoy \"Jignesh Prajapati\" (#4) was updated', '{\"old\": {\"photo_url\": null}, \"attributes\": {\"photo_url\": \"drivers/driver-4.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(825, NULL, 'updated', 'App\\Models\\DeliveryBoy', 5, 'DeliveryBoy \"Manoj Vaghela\" (#5) was updated', '{\"old\": {\"photo_url\": null}, \"attributes\": {\"photo_url\": \"drivers/driver-5.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(826, NULL, 'updated', 'App\\Models\\Product', 1, 'Product #1 was updated', '{\"old\": {\"image_url\": \"products/tomato-hybrid.png\"}, \"attributes\": {\"image_url\": \"products/tomato-hybrid.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(827, NULL, 'updated', 'App\\Models\\Product', 2, 'Product #2 was updated', '{\"old\": {\"image_url\": \"products/potato-batata-aloo.png\"}, \"attributes\": {\"image_url\": \"products/potato-batata-aloo.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(828, NULL, 'updated', 'App\\Models\\Product', 3, 'Product #3 was updated', '{\"old\": {\"image_url\": \"products/onion-dungri-pyaaz.png\"}, \"attributes\": {\"image_url\": \"products/onion-dungri-pyaaz.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(829, NULL, 'updated', 'App\\Models\\Product', 4, 'Product #4 was updated', '{\"old\": {\"image_url\": \"products/fresh-palak-spinach.png\"}, \"attributes\": {\"image_url\": \"products/fresh-palak-spinach.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:01', '2026-12-01 04:08:01'),
(830, NULL, 'updated', 'App\\Models\\Product', 5, 'Product #5 was updated', '{\"old\": {\"image_url\": \"products/fresh-coriander-kothmir.png\"}, \"attributes\": {\"image_url\": \"products/fresh-coriander-kothmir.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(831, NULL, 'updated', 'App\\Models\\Product', 6, 'Product #6 was updated', '{\"old\": {\"image_url\": \"products/green-chillies-lila-marcha.png\"}, \"attributes\": {\"image_url\": \"products/green-chillies-lila-marcha.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(832, NULL, 'updated', 'App\\Models\\Product', 7, 'Product #7 was updated', '{\"old\": {\"image_url\": \"products/ginger-aadu-adrak.png\"}, \"attributes\": {\"image_url\": \"products/ginger-aadu-adrak.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(833, NULL, 'updated', 'App\\Models\\Product', 8, 'Product #8 was updated', '{\"old\": {\"image_url\": \"products/bottle-gourd-dudhi-lauki.png\"}, \"attributes\": {\"image_url\": \"products/bottle-gourd-dudhi-lauki.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(834, NULL, 'updated', 'App\\Models\\Product', 9, 'Product #9 was updated', '{\"old\": {\"image_url\": \"products/lady-finger-bhindi.png\"}, \"attributes\": {\"image_url\": \"products/lady-finger-bhindi.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(835, NULL, 'updated', 'App\\Models\\Product', 10, 'Product #10 was updated', '{\"old\": {\"image_url\": \"products/fresh-broccoli.png\"}, \"attributes\": {\"image_url\": \"products/fresh-broccoli.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(836, NULL, 'updated', 'App\\Models\\Product', 11, 'Product #11 was updated', '{\"old\": {\"image_url\": \"products/cauliflower-fulewar-gobhi.png\"}, \"attributes\": {\"image_url\": \"products/cauliflower-fulewar-gobhi.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(837, NULL, 'updated', 'App\\Models\\Product', 12, 'Product #12 was updated', '{\"old\": {\"image_url\": \"products/fresh-green-peas-vatana-matar.png\"}, \"attributes\": {\"image_url\": \"products/fresh-green-peas-vatana-matar.jpg\"}}', '127.0.0.1', '2026-12-01 04:08:02', '2026-12-01 04:08:02'),
(838, NULL, 'created', 'App\\Models\\Customer', 1, 'Customer \"Aarav Patel (E2E Customer)\" (#1) was created', '{\"attributes\": {\"id\": 1, \"name\": \"Aarav Patel (E2E Customer)\", \"mobile\": \"9898112233\", \"status\": \"active\", \"created_at\": \"2026-12-01 09:50:37\", \"updated_at\": \"2026-12-01 09:50:37\"}}', '127.0.0.1', '2026-12-01 04:20:37', '2026-12-01 04:20:37'),
(839, NULL, 'updated', 'App\\Models\\Customer', 1, 'Customer \"Aarav Patel (E2E Customer)\" (#1) was updated', '{\"old\": {\"area_id\": null}, \"attributes\": {\"area_id\": 1}}', '127.0.0.1', '2026-12-01 04:20:37', '2026-12-01 04:20:37'),
(840, NULL, 'created', 'App\\Models\\DeliveryBoy', 6, 'DeliveryBoy \"Karan Parmar (E2E Rider)\" (#6) was created', '{\"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"id\": 6, \"name\": \"Karan Parmar (E2E Rider)\", \"mobile\": \"9898776655\", \"status\": \"active\", \"is_active\": true, \"photo_url\": \"drivers/driver-1.jpg\", \"created_at\": \"2026-12-01 09:50:38\", \"updated_at\": \"2026-12-01 09:50:38\", \"vehicle_type\": \"Bike\", \"vehicle_number\": \"GJ-01-BE-2026\", \"assigned_area_ids\": \"[1]\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(841, NULL, 'created', 'App\\Models\\Order', 1, 'Order #1 was created', '{\"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"id\": 1, \"status\": \"confirmed\", \"subtotal\": 115, \"timeline\": \"{\\\"confirmed_at\\\":\\\"2026-12-01 09:50:38\\\"}\", \"created_at\": \"2026-12-01 09:50:38\", \"updated_at\": \"2026-12-01 09:50:38\", \"customer_id\": 1, \"grand_total\": 115, \"delivery_fee\": 0, \"order_number\": \"ORD-20261201-KUGUW\", \"cod_collected\": false, \"delivery_date\": \"2026-12-01 00:00:00\", \"delivery_slot\": \"8:00 AM - 12:00 PM\", \"customer_notes\": \"E2E Test: Ring bell once & call on arrival.\", \"payment_method\": \"cod\", \"payment_status\": \"pending\", \"delivery_boy_id\": 1, \"discount_amount\": 0, \"delivery_area_id\": 1, \"delivery_slot_id\": 1, \"fulfillment_type\": \"delivery\", \"payment_expires_at\": null, \"delivery_address_snapshot\": \"{\\\"label\\\":\\\"Home\\\",\\\"recipient_name\\\":\\\"Aarav Patel (E2E Customer)\\\",\\\"mobile\\\":\\\"9898112233\\\",\\\"address_line\\\":\\\"B-304 Green Acres Residency, Near Club Road\\\",\\\"landmark\\\":\\\"Opp. Garden Gate\\\",\\\"pincode\\\":\\\"380058\\\",\\\"area_name\\\":\\\"Bopal & South Bopal\\\",\\\"latitude\\\":null,\\\"longitude\\\":null}\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(842, NULL, 'updated', 'App\\Models\\Product', 1, 'Product #1 was updated', '{\"old\": {\"current_stock\": \"85.00\"}, \"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"current_stock\": 84}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(843, NULL, 'updated', 'App\\Models\\Product', 2, 'Product #2 was updated', '{\"old\": {\"current_stock\": \"120.00\"}, \"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"current_stock\": 119}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(844, NULL, 'updated', 'App\\Models\\Product', 3, 'Product #3 was updated', '{\"old\": {\"current_stock\": \"100.00\"}, \"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"current_stock\": 99}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(845, NULL, 'updated', 'App\\Models\\Order', 1, 'Order #1 was updated', '{\"old\": {\"status\": \"confirmed\", \"timeline\": {\"confirmed_at\": \"2026-12-01 09:50:38\"}, \"admin_notes\": null}, \"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"status\": \"preparing\", \"timeline\": \"{\\\"confirmed_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"preparing_at\\\":\\\"2026-12-01 09:50:38\\\"}\", \"admin_notes\": \"Packed cleanly in Crate #E2E\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(846, NULL, 'updated', 'App\\Models\\Order', 1, 'Order #1 was updated', '{\"old\": {\"delivery_boy_id\": 1}, \"actor_id\": 1, \"actor_type\": \"Customer\", \"attributes\": {\"delivery_boy_id\": 6}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(847, NULL, 'updated', 'App\\Models\\Order', 1, 'Order #1 was updated', '{\"old\": {\"status\": \"preparing\", \"timeline\": {\"confirmed_at\": \"2026-12-01 09:50:38\", \"preparing_at\": \"2026-12-01 09:50:38\"}, \"admin_notes\": \"Packed cleanly in Crate #E2E\"}, \"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"status\": \"out_for_delivery\", \"timeline\": \"{\\\"confirmed_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"preparing_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"out_for_delivery_at\\\":\\\"2026-12-01 09:50:38\\\"}\", \"admin_notes\": \"Packed cleanly in Crate #E2E\\nOut for delivery by Karan Parmar (E2E Rider)\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(848, NULL, 'updated', 'App\\Models\\Order', 1, 'Order #1 was updated', '{\"old\": {\"cod_collected\": false, \"payment_status\": \"pending\"}, \"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"cod_collected\": true, \"payment_status\": \"paid\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(849, NULL, 'created', 'App\\Models\\CashSettlement', 1, 'CashSettlement #1 was created', '{\"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"id\": 1, \"date\": \"2026-12-01 00:00:00\", \"status\": \"pending\", \"created_at\": \"2026-12-01 09:50:38\", \"updated_at\": \"2026-12-01 09:50:38\", \"delivery_boy_id\": 6, \"submitted_amount\": 0, \"cod_collected_amount\": 115}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(850, NULL, 'updated', 'App\\Models\\Order', 1, 'Order #1 was updated', '{\"old\": {\"status\": \"out_for_delivery\", \"timeline\": {\"confirmed_at\": \"2026-12-01 09:50:38\", \"preparing_at\": \"2026-12-01 09:50:38\", \"out_for_delivery_at\": \"2026-12-01 09:50:38\"}}, \"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"status\": \"delivered\", \"timeline\": \"{\\\"confirmed_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"preparing_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"out_for_delivery_at\\\":\\\"2026-12-01 09:50:38\\\",\\\"delivered_at\\\":\\\"2026-12-01 09:50:38\\\"}\"}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(851, NULL, 'updated', 'App\\Models\\CashSettlement', 1, 'CashSettlement #1 was updated', '{\"old\": {\"notes\": null, \"status\": \"pending\", \"submitted_amount\": \"0.00\"}, \"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"notes\": \"Submitted E2E cash for ORD-20261201-KUGUW\", \"status\": \"submitted\", \"submitted_amount\": 115}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(852, NULL, 'updated', 'App\\Models\\CashSettlement', 1, 'CashSettlement #1 was updated', '{\"old\": {\"status\": \"submitted\", \"verified_by_user_id\": null}, \"actor_id\": 6, \"actor_type\": \"DeliveryBoy\", \"attributes\": {\"status\": \"verified\", \"verified_by_user_id\": 46}}', '127.0.0.1', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(853, 47, 'deleted', 'App\\Models\\DeliverySlot', 2, 'DeliverySlot \"Evening Slot\" (#2) was deleted', '{\"attributes\": {\"id\": 2, \"name\": \"Evening Slot\", \"label\": \"5:00 PM - 8:00 PM\", \"end_time\": \"20:00:00\", \"is_active\": 0, \"created_at\": \"2026-12-01 07:29:23\", \"max_orders\": null, \"sort_order\": 2, \"start_time\": \"17:00:00\", \"updated_at\": \"2026-12-01 07:29:23\", \"cutoff_time\": \"16:00:00\"}}', '192.168.1.149', '2026-12-01 04:47:55', '2026-12-01 04:47:55');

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
('laravel-cache-07782b16c0ca289a009903817fcb0fe1', 'i:1;', 1796118698),
('laravel-cache-07782b16c0ca289a009903817fcb0fe1:timer', 'i:1796118698;', 1796118698),
('laravel-cache-829e0c6c475c0ad178dbbed7299bd077', 'i:1;', 1796122237),
('laravel-cache-829e0c6c475c0ad178dbbed7299bd077:timer', 'i:1796122237;', 1796122237),
('laravel-cache-8338d2b13eebdabffaf8cccb97d6919c', 'i:2;', 1796118697),
('laravel-cache-8338d2b13eebdabffaf8cccb97d6919c:timer', 'i:1796118697;', 1796118697),
('laravel-cache-ab9e65c62e5d1ceb906ebc9acddc5cdf', 'i:5;', 1796118698),
('laravel-cache-ab9e65c62e5d1ceb906ebc9acddc5cdf:timer', 'i:1796118698;', 1796118698),
('laravel-cache-app_setting:auto_confirm_cod', 's:1:\"1\";', 2111473453),
('laravel-cache-app_setting:auto_confirm_online', 's:1:\"1\";', 2111473453),
('laravel-cache-app_setting:business_logo', 's:0:\"\";', 2111473453),
('laravel-cache-app_setting:cod_enabled', 's:1:\"1\";', 2111473453),
('laravel-cache-app_setting:default_delivery_fee', 's:1:\"0\";', 2111473453),
('laravel-cache-app_setting:default_delivery_slot', 's:18:\"8:00 AM - 12:00 PM\";', 2111473453),
('laravel-cache-app_setting:enable_self_pickup', 's:1:\"0\";', 2111473453),
('laravel-cache-app_setting:free_delivery_above', 's:1:\"0\";', 2111473453),
('laravel-cache-app_setting:maintenance_banner', 's:0:\"\";', 2111470930),
('laravel-cache-app_setting:online_payment_enabled', 's:1:\"1\";', 2111473453),
('laravel-cache-app_setting:order_cutoff_time', 's:8:\"07:00 AM\";', 2111473453),
('laravel-cache-app_setting:registration_enabled', 's:1:\"1\";', 2111473453),
('laravel-cache-app_setting:site_name', 's:17:\"Balaji Enterprise\";', 2111473393),
('laravel-cache-app_setting:site_tagline', 's:25:\"Startup Admin Boilerplate\";', 2111473453),
('laravel-cache-app_setting:support_email', 's:19:\"support@example.com\";', 2111473453),
('laravel-cache-app_setting:support_phone', 's:10:\"9876543210\";', 2111473453),
('laravel-cache-app_setting:whatsapp_number', 's:10:\"9876543210\";', 2111473453),
('laravel-cache-c17d330b15a4cf39ee7c45b6199aa901', 'i:1;', 1796118698),
('laravel-cache-c17d330b15a4cf39ee7c45b6199aa901:timer', 'i:1796118698;', 1796118698),
('laravel-cache-cbceceaa600977ef262d21e3f6e4a405', 'i:1;', 1796118697),
('laravel-cache-cbceceaa600977ef262d21e3f6e4a405:timer', 'i:1796118697;', 1796118697),
('laravel-cache-d9816da2776794c32d4eaa9027635893', 'i:1;', 1796119237),
('laravel-cache-d9816da2776794c32d4eaa9027635893:timer', 'i:1796119237;', 1796119237),
('laravel-cache-dashboard:v1:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:2;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:0;}', 1796113739),
('laravel-cache-dashboard:v1:system_stats', 'a:6:{s:10:\"totalUsers\";i:2;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:5;s:13:\"assignedUsers\";i:2;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796113739),
('laravel-cache-dashboard:v1:users_by_role', 'a:2:{s:6:\"labels\";a:5:{i:0;s:11:\"Super Admin\";i:1;s:6:\"Viewer\";i:2;s:5:\"Admin\";i:3;s:7:\"Manager\";i:4;s:5:\"Staff\";}s:6:\"counts\";a:5:{i:0;i:1;i:1;i:1;i:2;i:0;i:3;i:0;i:4;i:0;}}', 1796113740),
('laravel-cache-dashboard:v120:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:1;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796114552),
('laravel-cache-dashboard:v120:system_stats', 'a:6:{s:10:\"totalUsers\";i:5;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:5;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796114552),
('laravel-cache-dashboard:v120:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:11:\"Super Admin\";i:1;s:5:\"Admin\";i:2;s:8:\"Customer\";i:3;s:11:\"Deliveryman\";}s:6:\"counts\";a:4:{i:0;i:2;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796114557),
('laravel-cache-dashboard:v123:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:0;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796114999),
('laravel-cache-dashboard:v123:system_stats', 'a:6:{s:10:\"totalUsers\";i:4;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:4;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796114999),
('laravel-cache-dashboard:v123:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:8:\"Customer\";i:1;s:11:\"Deliveryman\";i:2;s:11:\"Super Admin\";i:3;s:5:\"Admin\";}s:6:\"counts\";a:4:{i:0;i:1;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796115004),
('laravel-cache-dashboard:v176:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:0;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796115055),
('laravel-cache-dashboard:v176:system_stats', 'a:6:{s:10:\"totalUsers\";i:4;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:4;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796115055),
('laravel-cache-dashboard:v176:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:11:\"Super Admin\";i:1;s:5:\"Admin\";i:2;s:8:\"Customer\";i:3;s:11:\"Deliveryman\";}s:6:\"counts\";a:4:{i:0;i:1;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796115056),
('laravel-cache-dashboard:v2:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:2;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:0;}', 1796113767),
('laravel-cache-dashboard:v2:system_stats', 'a:6:{s:10:\"totalUsers\";i:2;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:5;s:13:\"assignedUsers\";i:2;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796113767),
('laravel-cache-dashboard:v2:users_by_role', 'a:2:{s:6:\"labels\";a:5:{i:0;s:11:\"Super Admin\";i:1;s:6:\"Viewer\";i:2;s:5:\"Staff\";i:3;s:5:\"Admin\";i:4;s:7:\"Manager\";}s:6:\"counts\";a:5:{i:0;i:1;i:1;i:1;i:2;i:0;i:3;i:0;i:4;i:0;}}', 1796113769),
('laravel-cache-dashboard:v230:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:0;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796115191),
('laravel-cache-dashboard:v230:system_stats', 'a:6:{s:10:\"totalUsers\";i:4;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:4;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796115191),
('laravel-cache-dashboard:v230:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:11:\"Super Admin\";i:1;s:5:\"Admin\";i:2;s:8:\"Customer\";i:3;s:11:\"Deliveryman\";}s:6:\"counts\";a:4:{i:0;i:1;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796115192),
('laravel-cache-dashboard:v3:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:2;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:0;}', 1796113788),
('laravel-cache-dashboard:v3:system_stats', 'a:6:{s:10:\"totalUsers\";i:2;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:5;s:13:\"assignedUsers\";i:2;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796113788),
('laravel-cache-dashboard:v3:users_by_role', 'a:2:{s:6:\"labels\";a:5:{i:0;s:11:\"Super Admin\";i:1;s:6:\"Viewer\";i:2;s:5:\"Admin\";i:3;s:7:\"Manager\";i:4;s:5:\"Staff\";}s:6:\"counts\";a:5:{i:0;i:1;i:1;i:1;i:2;i:0;i:3;i:0;i:4;i:0;}}', 1796113789),
('laravel-cache-dashboard:v336:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:0;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796121037),
('laravel-cache-dashboard:v336:system_stats', 'a:6:{s:10:\"totalUsers\";i:4;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:4;s:16:\"totalPermissions\";i:47;s:16:\"permissionGroups\";i:9;}', 1796121037),
('laravel-cache-dashboard:v336:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:11:\"Super Admin\";i:1;s:5:\"Admin\";i:2;s:8:\"Customer\";i:3;s:11:\"Deliveryman\";}s:6:\"counts\";a:4:{i:0;i:1;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796120487),
('laravel-cache-dashboard:v386:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:0;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:4;}', 1796122756),
('laravel-cache-dashboard:v386:system_stats', 'a:6:{s:10:\"totalUsers\";i:4;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:4;s:16:\"totalPermissions\";i:45;s:16:\"permissionGroups\";i:9;}', 1796122756),
('laravel-cache-dashboard:v66:daily_signups:7', 'a:7:{s:6:\"Nov 25\";i:0;s:6:\"Nov 26\";i:0;s:6:\"Nov 27\";i:1;s:6:\"Nov 28\";i:0;s:6:\"Nov 29\";i:0;s:6:\"Nov 30\";i:0;s:5:\"Dec 1\";i:5;}', 1796114440),
('laravel-cache-dashboard:v66:system_stats', 'a:6:{s:10:\"totalUsers\";i:6;s:13:\"verifiedUsers\";i:0;s:10:\"totalRoles\";i:4;s:13:\"assignedUsers\";i:6;s:16:\"totalPermissions\";i:48;s:16:\"permissionGroups\";i:10;}', 1796114440),
('laravel-cache-dashboard:v66:users_by_role', 'a:2:{s:6:\"labels\";a:4:{i:0;s:11:\"Super Admin\";i:1;s:5:\"Admin\";i:2;s:8:\"Customer\";i:3;s:11:\"Deliveryman\";}s:6:\"counts\";a:4:{i:0;i:3;i:1;i:1;i:2;i:1;i:3;i:1;}}', 1796114444),
('laravel-cache-dashboard:version', 'i:386;', 2111480782),
('laravel-cache-health_check_probe', 's:2:\"ok\";', 1796114738),
('laravel-cache-livewire-rate-limiter:3ce6287e9985b355b399fa1ea910a071d4d42d01', 'i:1;', 1796120224),
('laravel-cache-livewire-rate-limiter:3ce6287e9985b355b399fa1ea910a071d4d42d01:timer', 'i:1796120224;', 1796120224),
('laravel-cache-livewire-rate-limiter:cc0d0c009a046c6f3624dd7697b4230317cd827d', 'i:2;', 1796119265),
('laravel-cache-livewire-rate-limiter:cc0d0c009a046c6f3624dd7697b4230317cd827d:timer', 'i:1796119265;', 1796119265),
('laravel-cache-rbac:v1:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114034),
('laravel-cache-rbac:v120:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114852),
('laravel-cache-rbac:v121:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114868),
('laravel-cache-rbac:v123:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114879),
('laravel-cache-rbac:v123:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796114998),
('laravel-cache-rbac:v134:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v137:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v160:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v161:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v162:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v163:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v164:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v165:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v166:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v168:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v169:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v170:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v172:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v173:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v174:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v175:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v176:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115352),
('laravel-cache-rbac:v2:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114060),
('laravel-cache-rbac:v230:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796115467),
('laravel-cache-rbac:v230:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:36:{i:0;s:12:\"panel.access\";i:1;s:14:\"users.view_any\";i:2;s:10:\"users.view\";i:3;s:12:\"users.create\";i:4;s:12:\"users.update\";i:5;s:14:\"roles.view_any\";i:6;s:10:\"roles.view\";i:7;s:20:\"permissions.view_any\";i:8;s:16:\"permissions.view\";i:9;s:22:\"activity_logs.view_any\";i:10;s:18:\"activity_logs.view\";i:11;s:19:\"categories.view_any\";i:12;s:17:\"categories.manage\";i:13;s:17:\"products.view_any\";i:14;s:13:\"products.view\";i:15;s:15:\"products.create\";i:16;s:15:\"products.update\";i:17;s:19:\"daily_prices.update\";i:18;s:10:\"stock.view\";i:19;s:12:\"stock.update\";i:20;s:15:\"orders.view_any\";i:21;s:11:\"orders.view\";i:22;s:13:\"orders.create\";i:23;s:13:\"orders.update\";i:24;s:13:\"orders.cancel\";i:25;s:12:\"orders.print\";i:26;s:18:\"customers.view_any\";i:27;s:14:\"customers.view\";i:28;s:15:\"customers.block\";i:29;s:22:\"delivery_boys.view_any\";i:30;s:20:\"delivery_boys.manage\";i:31;s:21:\"delivery_areas.manage\";i:32;s:21:\"delivery_slots.manage\";i:33;s:14:\"coupons.manage\";i:34;s:23:\"cash_settlements.verify\";i:35;s:12:\"reports.view\";}}', 1796115376),
('laravel-cache-rbac:v284:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:26:{i:0;s:12:\"panel.access\";i:1;s:19:\"categories.view_any\";i:2;s:17:\"categories.manage\";i:3;s:17:\"products.view_any\";i:4;s:13:\"products.view\";i:5;s:15:\"products.create\";i:6;s:15:\"products.update\";i:7;s:19:\"daily_prices.update\";i:8;s:10:\"stock.view\";i:9;s:12:\"stock.update\";i:10;s:15:\"orders.view_any\";i:11;s:11:\"orders.view\";i:12;s:13:\"orders.create\";i:13;s:13:\"orders.update\";i:14;s:13:\"orders.cancel\";i:15;s:12:\"orders.print\";i:16;s:18:\"customers.view_any\";i:17;s:14:\"customers.view\";i:18;s:15:\"customers.block\";i:19;s:22:\"delivery_boys.view_any\";i:20;s:20:\"delivery_boys.manage\";i:21;s:21:\"delivery_areas.manage\";i:22;s:21:\"delivery_slots.manage\";i:23;s:14:\"coupons.manage\";i:24;s:23:\"cash_settlements.verify\";i:25;s:12:\"reports.view\";}}', 1796115705),
('laravel-cache-rbac:v3:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114078),
('laravel-cache-rbac:v336:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:47:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:15:\"customers.block\";i:6;s:14:\"customers.view\";i:7;s:18:\"customers.view_any\";i:8;s:19:\"daily_prices.update\";i:9;s:21:\"delivery_areas.manage\";i:10;s:20:\"delivery_boys.manage\";i:11;s:22:\"delivery_boys.view_any\";i:12;s:21:\"delivery_slots.manage\";i:13;s:13:\"orders.cancel\";i:14;s:13:\"orders.create\";i:15;s:12:\"orders.print\";i:16;s:13:\"orders.update\";i:17;s:11:\"orders.view\";i:18;s:15:\"orders.view_any\";i:19;s:12:\"panel.access\";i:20;s:18:\"permissions.create\";i:21;s:18:\"permissions.delete\";i:22;s:18:\"permissions.update\";i:23;s:16:\"permissions.view\";i:24;s:20:\"permissions.view_any\";i:25;s:15:\"products.create\";i:26;s:15:\"products.delete\";i:27;s:15:\"products.update\";i:28;s:13:\"products.view\";i:29;s:17:\"products.view_any\";i:30;s:12:\"reports.view\";i:31;s:12:\"roles.create\";i:32;s:12:\"roles.delete\";i:33;s:12:\"roles.update\";i:34;s:10:\"roles.view\";i:35;s:14:\"roles.view_any\";i:36;s:15:\"settings.manage\";i:37;s:12:\"stock.update\";i:38;s:10:\"stock.view\";i:39;s:11:\"system.jobs\";i:40;s:11:\"system.logs\";i:41;s:12:\"users.create\";i:42;s:12:\"users.delete\";i:43;s:17:\"users.impersonate\";i:44;s:12:\"users.update\";i:45;s:10:\"users.view\";i:46;s:14:\"users.view_any\";}}', 1796120168),
('laravel-cache-rbac:v336:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:25:{i:0;s:12:\"panel.access\";i:1;s:19:\"categories.view_any\";i:2;s:17:\"categories.manage\";i:3;s:17:\"products.view_any\";i:4;s:13:\"products.view\";i:5;s:15:\"products.create\";i:6;s:15:\"products.update\";i:7;s:19:\"daily_prices.update\";i:8;s:10:\"stock.view\";i:9;s:12:\"stock.update\";i:10;s:15:\"orders.view_any\";i:11;s:11:\"orders.view\";i:12;s:13:\"orders.create\";i:13;s:13:\"orders.update\";i:14;s:13:\"orders.cancel\";i:15;s:12:\"orders.print\";i:16;s:18:\"customers.view_any\";i:17;s:14:\"customers.view\";i:18;s:15:\"customers.block\";i:19;s:22:\"delivery_boys.view_any\";i:20;s:20:\"delivery_boys.manage\";i:21;s:21:\"delivery_areas.manage\";i:22;s:21:\"delivery_slots.manage\";i:23;s:23:\"cash_settlements.verify\";i:24;s:12:\"reports.view\";}}', 1796121379),
('laravel-cache-rbac:v386:user:47', 'a:2:{s:5:\"roles\";a:1:{i:0;s:5:\"admin\";}s:11:\"permissions\";a:23:{i:0;s:12:\"panel.access\";i:1;s:19:\"categories.view_any\";i:2;s:17:\"categories.manage\";i:3;s:17:\"products.view_any\";i:4;s:13:\"products.view\";i:5;s:15:\"products.create\";i:6;s:15:\"products.update\";i:7;s:19:\"daily_prices.update\";i:8;s:10:\"stock.view\";i:9;s:12:\"stock.update\";i:10;s:15:\"orders.view_any\";i:11;s:11:\"orders.view\";i:12;s:13:\"orders.create\";i:13;s:13:\"orders.update\";i:14;s:13:\"orders.cancel\";i:15;s:12:\"orders.print\";i:16;s:18:\"customers.view_any\";i:17;s:14:\"customers.view\";i:18;s:15:\"customers.block\";i:19;s:22:\"delivery_boys.view_any\";i:20;s:20:\"delivery_boys.manage\";i:21;s:23:\"cash_settlements.verify\";i:22;s:12:\"reports.view\";}}', 1796123018),
('laravel-cache-rbac:v4:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114390);
INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-rbac:v66:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114601),
('laravel-cache-rbac:v66:user:46', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114740),
('laravel-cache-rbac:v67:user:43', 'a:2:{s:5:\"roles\";a:1:{i:0;s:11:\"super-admin\";}s:11:\"permissions\";a:48:{i:0;s:18:\"activity_logs.view\";i:1;s:22:\"activity_logs.view_any\";i:2;s:23:\"cash_settlements.verify\";i:3;s:17:\"categories.manage\";i:4;s:19:\"categories.view_any\";i:5;s:14:\"coupons.manage\";i:6;s:15:\"customers.block\";i:7;s:14:\"customers.view\";i:8;s:18:\"customers.view_any\";i:9;s:19:\"daily_prices.update\";i:10;s:21:\"delivery_areas.manage\";i:11;s:20:\"delivery_boys.manage\";i:12;s:22:\"delivery_boys.view_any\";i:13;s:21:\"delivery_slots.manage\";i:14;s:13:\"orders.cancel\";i:15;s:13:\"orders.create\";i:16;s:12:\"orders.print\";i:17;s:13:\"orders.update\";i:18;s:11:\"orders.view\";i:19;s:15:\"orders.view_any\";i:20;s:12:\"panel.access\";i:21;s:18:\"permissions.create\";i:22;s:18:\"permissions.delete\";i:23;s:18:\"permissions.update\";i:24;s:16:\"permissions.view\";i:25;s:20:\"permissions.view_any\";i:26;s:15:\"products.create\";i:27;s:15:\"products.delete\";i:28;s:15:\"products.update\";i:29;s:13:\"products.view\";i:30;s:17:\"products.view_any\";i:31;s:12:\"reports.view\";i:32;s:12:\"roles.create\";i:33;s:12:\"roles.delete\";i:34;s:12:\"roles.update\";i:35;s:10:\"roles.view\";i:36;s:14:\"roles.view_any\";i:37;s:15:\"settings.manage\";i:38;s:12:\"stock.update\";i:39;s:10:\"stock.view\";i:40;s:11:\"system.jobs\";i:41;s:11:\"system.logs\";i:42;s:12:\"users.create\";i:43;s:12:\"users.delete\";i:44;s:17:\"users.impersonate\";i:45;s:12:\"users.update\";i:46;s:10:\"users.view\";i:47;s:14:\"users.view_any\";}}', 1796114803),
('laravel-cache-rbac:version', 'i:386;', 2111480782);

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
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verified_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cash_settlements`
--

INSERT INTO `cash_settlements` (`id`, `delivery_boy_id`, `date`, `cod_collected_amount`, `submitted_amount`, `status`, `verified_by_user_id`, `notes`, `created_at`, `updated_at`) VALUES
(1, 6, '2026-12-01', '115.00', '115.00', 'verified', 46, 'Submitted E2E cash for ORD-20261201-KUGUW', '2026-12-01 04:20:38', '2026-12-01 04:20:38');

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
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `image_url`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Leafy Greens', 'leafy-greens', 'categories/leafy-greens.jpg', 1, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL),
(2, 'Root Vegetables', 'root-vegetables', 'categories/root-vegetables.jpg', 2, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL),
(3, 'Gourds & Squashes', 'gourds-squashes', 'categories/gourds-squashes.jpg', 3, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL),
(4, 'Exotic', 'exotic', 'categories/exotic.jpg', 4, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL),
(5, 'Herbs & Chillies', 'herbs-chillies', 'categories/herbs-chillies.jpg', 5, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL),
(6, 'Seasonal', 'seasonal', 'categories/seasonal.jpg', 6, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00', NULL);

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
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `token_version` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `mobile`, `email`, `address`, `landmark`, `status`, `fcm_token`, `last_login_at`, `token_version`, `created_at`, `updated_at`) VALUES
(1, 'Aarav Patel (E2E Customer)', '9898112233', NULL, NULL, NULL, 'active', NULL, '2026-12-01 04:20:37', 1, '2026-12-01 04:20:37', '2026-12-01 04:20:37');

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Home',
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `landmark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pincode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `customer_id`, `label`, `recipient_name`, `mobile`, `address_line`, `landmark`, `pincode`, `latitude`, `longitude`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 1, 'Home', 'Aarav Patel (E2E Customer)', '9898112233', 'B-304 Green Acres Residency, Near Club Road', 'Opp. Garden Gate', '380058', NULL, NULL, 1, '2026-12-01 04:20:37', '2026-12-01 04:20:37');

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
(1, 1, '2026-12-01', '35.00', '40.00', '14.29', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(2, 2, '2026-12-01', '30.00', '30.00', '0.00', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(3, 3, '2026-12-01', '48.00', '45.00', '-6.25', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(4, 4, '2026-12-01', '40.00', '35.00', '-12.50', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(5, 5, '2026-12-01', '50.00', '60.00', '20.00', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(6, 6, '2026-12-01', '80.00', '80.00', '0.00', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(7, 7, '2026-12-01', '150.00', '140.00', '-6.67', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(8, 8, '2026-12-01', '35.00', '38.00', '8.57', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(9, 9, '2026-12-01', '60.00', '65.00', '8.33', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(10, 10, '2026-12-01', '130.00', '120.00', '-7.69', 1, NULL, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(11, 11, '2026-12-01', '40.00', '45.00', '12.50', 1, NULL, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(12, 12, '2026-12-01', '75.00', '70.00', '-6.67', 1, NULL, '2026-12-01 01:59:31', '2026-12-01 01:59:31');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_boys`
--

CREATE TABLE `delivery_boys` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_area_ids` json DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `token_version` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `delivery_boys`
--

INSERT INTO `delivery_boys` (`id`, `name`, `mobile`, `password`, `photo_url`, `vehicle_type`, `vehicle_number`, `assigned_area_ids`, `is_active`, `status`, `fcm_token`, `last_login_at`, `token_version`, `created_at`, `updated_at`) VALUES
(1, 'Ramesh Patel', '9825011223', '$2y$12$ZfOcjX6hTfXIOQzVTdOuve23ZhakFcFnLNGGTBP2kwTdSk2kmL0PK', 'drivers/driver-1.jpg', NULL, NULL, '[1, 3, 9]', 1, 'active', NULL, NULL, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:00'),
(2, 'Suresh Kumar', '9825022334', '$2y$12$6QUrdaoRmbLGDV2zFoFKxOw46FL/uH00ilJwWmSVt0hEfqyfcQ6pm', 'drivers/driver-2.jpg', NULL, NULL, '[2, 11]', 1, 'active', NULL, NULL, 1, '2026-12-01 01:59:29', '2026-12-01 04:08:01'),
(3, 'Vikram Solanki', '9825033445', '$2y$12$5gmNJtS.MiPGBmTcwuWuVOA8tAd8UXw8DpT0iguSQPuUOfIgN0Xji', 'drivers/driver-3.jpg', NULL, NULL, '[4, 5, 8]', 1, 'off_duty', NULL, NULL, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:01'),
(4, 'Jignesh Prajapati', '9825044556', '$2y$12$Crd2hwW86/mGMg.EOx45Eup0k2MBNTsHipBUPiv15H0g/F1FOHrym', 'drivers/driver-4.jpg', NULL, NULL, '[6, 7, 10]', 1, 'active', NULL, NULL, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:01'),
(5, 'Manoj Vaghela', '9825055667', '$2y$12$JBmYdK52fRZ5kxXxYtVWT.GuCTdY98iG5c1t3Q13hSLpC1a./8MDG', 'drivers/driver-5.jpg', NULL, NULL, '[]', 1, 'off_duty', NULL, NULL, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:01'),
(6, 'Karan Parmar (E2E Rider)', '9898776655', '$2y$12$NCK84O.33nj4bqvuNXdm1OqTdLw3XSTkD32U48Qcaq5zaLouXkz1a', 'drivers/driver-1.jpg', 'Bike', 'GJ-01-BE-2026', '[1]', 1, 'active', NULL, '2026-12-01 04:20:38', 1, '2026-12-01 04:20:38', '2026-12-01 04:20:38');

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

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"03464e7d-fa4d-4602-a79f-8444c9690352\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:44;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:12:{s:7:\\\"actions\\\";a:0:{}s:4:\\\"body\\\";s:29:\\\"Signed in from 192.168.1.149.\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:29:\\\"heroicon-o-information-circle\\\";s:9:\\\"iconColor\\\";s:4:\\\"info\\\";s:8:\\\"iconSize\\\";N;s:6:\\\"status\\\";s:4:\\\"info\\\";s:5:\\\"title\\\";s:20:\\\"New Sign-In Recorded\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"3f5d67e0-300d-4e32-91d3-b33a692c5df6\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1795780106,\"delay\":null}', 0, NULL, 1795780106, 1795780106),
(2, 'default', '{\"uuid\":\"9bb4e42a-4396-4f47-9cb8-8c644b250a03\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:43;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:12:{s:7:\\\"actions\\\";a:0:{}s:4:\\\"body\\\";s:29:\\\"Signed in from 192.168.1.149.\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:29:\\\"heroicon-o-information-circle\\\";s:9:\\\"iconColor\\\";s:4:\\\"info\\\";s:8:\\\"iconSize\\\";N;s:6:\\\"status\\\";s:4:\\\"info\\\";s:5:\\\"title\\\";s:20:\\\"New Sign-In Recorded\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"4602d9a2-9833-494a-b129-c511d0887226\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1795780169,\"delay\":null}', 0, NULL, 1795780169, 1795780169),
(3, 'default', '{\"uuid\":\"dbd5852b-e2f2-48e1-83e0-6245ed12e7e4\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:43;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:12:{s:7:\\\"actions\\\";a:0:{}s:4:\\\"body\\\";s:35:\\\"Database notifications are working!\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:23:\\\"heroicon-o-check-circle\\\";s:9:\\\"iconColor\\\";s:7:\\\"success\\\";s:8:\\\"iconSize\\\";N;s:6:\\\"status\\\";s:7:\\\"success\\\";s:5:\\\"title\\\";s:17:\\\"Test Notification\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"593ab1d6-00f9-4dd6-8125-9a0a4f3b6511\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1795780285,\"delay\":null}', 0, NULL, 1795780285, 1795780285),
(4, 'default', '{\"uuid\":\"0250d2b1-e3cb-4019-8fa8-24b97f333f75\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:43;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:12:{s:7:\\\"actions\\\";a:0:{}s:4:\\\"body\\\";s:61:\\\"Your database notifications drawer is configured and working.\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:23:\\\"heroicon-o-check-circle\\\";s:9:\\\"iconColor\\\";s:7:\\\"success\\\";s:8:\\\"iconSize\\\";N;s:6:\\\"status\\\";s:7:\\\"success\\\";s:5:\\\"title\\\";s:26:\\\"Test Database Notification\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"1f772a59-d54d-4817-95df-1d9201895be5\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1795780375,\"delay\":null}', 0, NULL, 1795780375, 1795780375),
(5, 'default', '{\"uuid\":\"ea32ca24-5c7d-455c-9d91-3fd3e91577b9\",\"displayName\":\"Filament\\\\Notifications\\\\DatabaseNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:43;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:43:\\\"Filament\\\\Notifications\\\\DatabaseNotification\\\":2:{s:4:\\\"data\\\";a:12:{s:7:\\\"actions\\\";a:0:{}s:4:\\\"body\\\";s:61:\\\"Your database notifications drawer is configured and working.\\\";s:5:\\\"color\\\";N;s:8:\\\"duration\\\";s:10:\\\"persistent\\\";s:4:\\\"icon\\\";s:23:\\\"heroicon-o-check-circle\\\";s:9:\\\"iconColor\\\";s:7:\\\"success\\\";s:8:\\\"iconSize\\\";N;s:6:\\\"status\\\";s:7:\\\"success\\\";s:5:\\\"title\\\";s:26:\\\"Test Database Notification\\\";s:4:\\\"view\\\";N;s:8:\\\"viewData\\\";a:0:{}s:6:\\\"format\\\";s:8:\\\"filament\\\";}s:2:\\\"id\\\";s:36:\\\"5a195724-7bb3-40a3-a4c2-beedcbec1add\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\",\"batchId\":null},\"createdAt\":1795780450,\"delay\":null}', 0, NULL, 1795780450, 1795780450);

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
(4, '2026_11_27_000001_create_roles_and_permissions_tables', 1),
(5, '2026_11_27_000002_add_account_lifecycle_columns_to_users_table', 1),
(6, '2026_11_27_000003_create_activity_logs_and_settings_tables', 1),
(7, '2026_11_27_000004_add_mfa_and_locale_columns_to_users_table', 1),
(8, '2026_11_27_000005_add_performance_indexes', 1),
(9, '2026_11_27_112534_create_personal_access_tokens_table', 1),
(10, '2026_12_01_000001_add_mobile_fcm_and_token_version_to_users_table', 2),
(11, '2026_12_01_000002_create_refresh_tokens_table', 2),
(12, '2026_12_01_000003_create_categories_table', 2),
(13, '2026_12_01_000004_create_products_table', 2),
(14, '2026_12_01_000005_create_product_weight_options_table', 2),
(15, '2026_12_01_000006_create_daily_prices_table', 2),
(16, '2026_12_01_000007_create_delivery_boys_table', 2),
(17, '2026_12_01_000008_create_delivery_areas_table', 2),
(18, '2026_12_01_000009_create_delivery_slots_table', 2),
(19, '2026_12_01_000010_create_customers_table', 2),
(20, '2026_12_01_000011_create_customer_addresses_table', 2),
(21, '2026_12_01_000012_create_otp_codes_table', 2),
(22, '2026_12_01_000013_create_coupons_table', 2),
(23, '2026_12_01_000014_create_orders_table', 2),
(24, '2026_12_01_000015_create_order_items_table', 2),
(25, '2026_12_01_000016_create_stock_movements_table', 2),
(26, '2026_12_01_000017_create_coupon_redemptions_table', 2),
(27, '2026_12_01_000018_create_payments_table', 2),
(28, '2026_12_01_000019_create_cash_settlements_table', 2),
(29, '2026_12_01_000020_create_notification_logs_table', 2),
(30, '2026_12_01_000022_drop_delivery_areas_and_slots_tables', 3);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('2079fe28-4ae6-46e0-93ad-3f04c2b277fb', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', 45, '{\"actions\":[],\"body\":\"admin@example.com started impersonating superadmin@balajienterprise.com.\",\"color\":null,\"duration\":\"persistent\",\"icon\":\"heroicon-o-exclamation-circle\",\"iconColor\":\"warning\",\"iconSize\":null,\"status\":\"warning\",\"title\":\"User Impersonation Started\",\"view\":null,\"viewData\":[],\"format\":\"filament\"}', NULL, '2026-12-01 03:05:39', '2026-12-01 03:05:39'),
('9182d4a7-91d1-4f0d-926e-33cec2ec3843', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', 46, '{\"actions\":[],\"body\":\"Signed in from 192.168.1.60.\",\"color\":null,\"duration\":\"persistent\",\"icon\":\"heroicon-o-information-circle\",\"iconColor\":\"info\",\"iconSize\":null,\"status\":\"info\",\"title\":\"New Sign-In Recorded\",\"view\":null,\"viewData\":[],\"format\":\"filament\"}', '2026-12-01 04:41:04', '2026-12-01 04:30:06', '2026-12-01 04:41:04'),
('d66bd739-56f2-4b7c-bdf8-f6b087dc2aaa', 'Filament\\Notifications\\DatabaseNotification', 'App\\Models\\User', 46, '{\"actions\":[],\"body\":\"Signed in from 192.168.1.149.\",\"color\":null,\"duration\":\"persistent\",\"icon\":\"heroicon-o-information-circle\",\"iconColor\":\"info\",\"iconSize\":null,\"status\":\"info\",\"title\":\"New Sign-In Recorded\",\"view\":null,\"viewData\":[],\"format\":\"filament\"}', '2026-12-01 04:41:04', '2026-12-01 04:36:07', '2026-12-01 04:41:04');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recipient_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channel` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `event` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sent',
  `provider_response` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_logs`
--

INSERT INTO `notification_logs` (`id`, `recipient_type`, `recipient_id`, `order_id`, `channel`, `event`, `title`, `body`, `status`, `provider_response`, `created_at`, `updated_at`) VALUES
(1, 'customer', 0, NULL, 'sms', 'otp.sent', 'Verification Code', 'Your Balaji Enterprise verification code has been dispatched.', 'sent', '{\"mobile_suffix\": \"2233\"}', '2026-12-01 04:20:37', '2026-12-01 04:20:37'),
(2, 'customer', 1, 1, 'whatsapp', 'order.placed', 'Order ORD-20261201-KUGUW Placed', 'Your order for 8:00 AM - 12:00 PM is confirmed.', 'sent', '{\"driver\": \"log\"}', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(3, 'customer', 1, 1, 'whatsapp', 'order.preparing', 'Order ORD-20261201-KUGUW Update', 'Order status is now preparing.', 'sent', '{\"driver\": \"log\"}', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(4, 'customer', 1, 1, 'whatsapp', 'order.out_for_delivery', 'Order ORD-20261201-KUGUW Update', 'Order status is now out for delivery.', 'sent', '{\"driver\": \"log\"}', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(5, 'customer', 1, 1, 'whatsapp', 'order.delivered', 'Order ORD-20261201-KUGUW Update', 'Order status is now delivered.', 'sent', '{\"driver\": \"log\"}', '2026-12-01 04:20:38', '2026-12-01 04:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `delivery_boy_id` bigint(20) UNSIGNED DEFAULT NULL,
  `delivery_date` date NOT NULL,
  `delivery_slot` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '8:00 AM - 12:00 PM',
  `fulfillment_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'delivery',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `payment_method` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `payment_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cod_collected` tinyint(1) NOT NULL DEFAULT '0',
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `delivery_address_snapshot` json DEFAULT NULL,
  `customer_notes` text COLLATE utf8mb4_unicode_ci,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `cancellation_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `failure_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timeline` json DEFAULT NULL,
  `payment_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `customer_id`, `delivery_boy_id`, `delivery_date`, `delivery_slot`, `fulfillment_type`, `status`, `payment_method`, `payment_status`, `cod_collected`, `subtotal`, `discount_amount`, `delivery_fee`, `grand_total`, `delivery_address_snapshot`, `customer_notes`, `admin_notes`, `cancellation_reason`, `failure_reason`, `timeline`, `payment_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20261201-KUGUW', 1, 6, '2026-12-01', '8:00 AM - 12:00 PM', 'delivery', 'delivered', 'cod', 'paid', 1, '115.00', '0.00', '0.00', '115.00', '{\"label\": \"Home\", \"mobile\": \"9898112233\", \"pincode\": \"380058\", \"landmark\": \"Opp. Garden Gate\", \"latitude\": null, \"area_name\": \"Bopal & South Bopal\", \"longitude\": null, \"address_line\": \"B-304 Green Acres Residency, Near Club Road\", \"recipient_name\": \"Aarav Patel (E2E Customer)\"}', 'E2E Test: Ring bell once & call on arrival.', 'Packed cleanly in Crate #E2E\nOut for delivery by Karan Parmar (E2E Rider)', NULL, NULL, '{\"confirmed_at\": \"2026-12-01 09:50:38\", \"delivered_at\": \"2026-12-01 09:50:38\", \"preparing_at\": \"2026-12-01 09:50:38\", \"out_for_delivery_at\": \"2026-12-01 09:50:38\"}', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `weight_option_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name_snapshot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_local_name_snapshot` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight_label` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight_in_kg` decimal(8,3) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `weight_option_id`, `product_name_snapshot`, `product_local_name_snapshot`, `weight_label`, `weight_in_kg`, `quantity`, `unit_price`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 'Tomato Hybrid', 'ટામેટા / टमाटर', '500g', '0.500', 2, '20.00', '40.00', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(2, 1, 2, 6, 'Potato (Batata / Aloo)', 'બટાકા / आलू', '500g', '0.500', 2, '15.00', '30.00', '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(3, 1, 3, 10, 'Onion (Dungri / Pyaaz)', 'ડુંગળી / प्याज', '500g', '0.500', 2, '22.50', '45.00', '2026-12-01 04:20:38', '2026-12-01 04:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer_login',
  `code_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `mobile`, `purpose`, `code_hash`, `attempts`, `expires_at`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, '9898112233', 'customer_login', '5a09d71bc41fce19b8c7f7cc14887712ca8a8be781af2a72d300278c3281ea61', 0, '2026-12-01 04:25:37', NULL, '2026-12-01 04:20:37', '2026-12-01 04:20:37'),
(2, '9898112233', 'customer_login', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 0, '2026-12-01 09:50:37', '2026-12-01 04:20:37', '2026-12-01 04:20:37', '2026-12-01 04:20:37');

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `gateway` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'razorpay',
  `gateway_order_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gateway_payment_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INR',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'created',
  `signature_verified` tinyint(1) NOT NULL DEFAULT '0',
  `raw_payload` json DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `group`, `created_at`, `updated_at`) VALUES
(441, 'Access Admin Panel', 'panel.access', 'panel', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(442, 'View Users', 'users.view_any', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(443, 'View User Details', 'users.view', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(444, 'Create Users', 'users.create', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(445, 'Update Users', 'users.update', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(446, 'Delete Users', 'users.delete', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(447, 'Impersonate Users', 'users.impersonate', 'users', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(448, 'View Roles', 'roles.view_any', 'roles', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(449, 'View Role Details', 'roles.view', 'roles', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(450, 'Create Roles', 'roles.create', 'roles', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(451, 'Update Roles', 'roles.update', 'roles', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(452, 'Delete Roles', 'roles.delete', 'roles', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(453, 'View Permissions', 'permissions.view_any', 'permissions', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(454, 'View Permission Details', 'permissions.view', 'permissions', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(455, 'Create Permissions', 'permissions.create', 'permissions', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(456, 'Update Permissions', 'permissions.update', 'permissions', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(457, 'Delete Permissions', 'permissions.delete', 'permissions', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(458, 'View Activity Logs', 'activity_logs.view_any', 'system', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(459, 'View Activity Log Details', 'activity_logs.view', 'system', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(460, 'Manage Settings', 'settings.manage', 'system', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(461, 'Manage Queue Jobs', 'system.jobs', 'system', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(462, 'View System Health & Logs', 'system.logs', 'system', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(463, 'View Categories', 'categories.view_any', 'catalogue', '2026-12-01 01:59:22', '2026-12-01 01:59:22'),
(464, 'Manage Categories', 'categories.manage', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(465, 'View Products', 'products.view_any', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(466, 'View Product Details', 'products.view', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(467, 'Create Products', 'products.create', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(468, 'Update Products', 'products.update', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(469, 'Delete Products', 'products.delete', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(470, 'Update Daily Prices', 'daily_prices.update', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(471, 'View Stock', 'stock.view', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(472, 'Update Stock', 'stock.update', 'catalogue', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(473, 'View Orders', 'orders.view_any', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(474, 'View Order Details', 'orders.view', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(475, 'Create Orders', 'orders.create', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(476, 'Update Orders', 'orders.update', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(477, 'Cancel Orders', 'orders.cancel', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(478, 'Print Orders', 'orders.print', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(479, 'View Customers', 'customers.view_any', 'customers', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(480, 'View Customer Details', 'customers.view', 'customers', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(481, 'Block Customers', 'customers.block', 'customers', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(482, 'View Delivery Boys', 'delivery_boys.view_any', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(483, 'Manage Delivery Boys', 'delivery_boys.manage', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(487, 'Verify Cash Settlements', 'cash_settlements.verify', 'operations', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(488, 'View Sales Reports', 'reports.view', 'reports', '2026-12-01 01:59:23', '2026-12-01 01:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(441, 67),
(442, 67),
(443, 67),
(444, 67),
(445, 67),
(446, 67),
(447, 67),
(448, 67),
(449, 67),
(450, 67),
(451, 67),
(452, 67),
(453, 67),
(454, 67),
(455, 67),
(456, 67),
(457, 67),
(458, 67),
(459, 67),
(460, 67),
(461, 67),
(462, 67),
(463, 67),
(464, 67),
(465, 67),
(466, 67),
(467, 67),
(468, 67),
(469, 67),
(470, 67),
(471, 67),
(472, 67),
(473, 67),
(474, 67),
(475, 67),
(476, 67),
(477, 67),
(478, 67),
(479, 67),
(480, 67),
(481, 67),
(482, 67),
(483, 67),
(487, 67),
(488, 67),
(441, 68),
(463, 68),
(464, 68),
(465, 68),
(466, 68),
(467, 68),
(468, 68),
(470, 68),
(471, 68),
(472, 68),
(473, 68),
(474, 68),
(475, 68),
(476, 68),
(477, 68),
(478, 68),
(479, 68),
(480, 68),
(481, 68),
(482, 68),
(483, 68),
(487, 68),
(488, 68),
(474, 72),
(475, 72),
(477, 72),
(473, 73),
(474, 73),
(476, 73),
(482, 73);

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
  `sku` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name_en`, `name_local`, `slug`, `sku`, `short_description`, `freshness_note`, `image_url`, `unit`, `base_price_per_kg`, `yesterday_price_per_kg`, `opening_stock`, `current_stock`, `low_stock_threshold`, `allow_out_of_stock_order`, `is_active`, `is_featured`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 'Tomato Hybrid', 'ટામેટા / टमाटर', 'tomato-hybrid', NULL, NULL, 'Farm fresh hand-picked daily', 'products/tomato-hybrid.jpg', 'kg', '40.00', '35.00', '85.00', '84.00', '15.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:20:38', NULL),
(2, 2, 'Potato (Batata / Aloo)', 'બટાકા / आलू', 'potato-batata-aloo', NULL, NULL, 'Farm fresh hand-picked daily', 'products/potato-batata-aloo.jpg', 'kg', '30.00', '30.00', '120.00', '119.00', '20.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:20:38', NULL),
(3, 2, 'Onion (Dungri / Pyaaz)', 'ડુંગળી / प्याज', 'onion-dungri-pyaaz', NULL, NULL, 'Farm fresh hand-picked daily', 'products/onion-dungri-pyaaz.jpg', 'kg', '45.00', '48.00', '100.00', '99.00', '20.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:20:38', NULL),
(4, 1, 'Fresh Palak (Spinach)', 'પાલક / पालक', 'fresh-palak-spinach', NULL, NULL, 'Farm fresh hand-picked daily', 'products/fresh-palak-spinach.jpg', 'kg', '35.00', '40.00', '40.00', '40.00', '8.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:01', NULL),
(5, 5, 'Fresh Coriander (Kothmir)', 'કોથમીર / धनिया', 'fresh-coriander-kothmir', NULL, NULL, 'Farm fresh hand-picked daily', 'products/fresh-coriander-kothmir.jpg', 'kg', '60.00', '50.00', '30.00', '30.00', '10.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(6, 5, 'Green Chillies (Lila Marcha)', 'લીલા મરચાં / हरी मिर्च', 'green-chillies-lila-marcha', NULL, NULL, 'Farm fresh hand-picked daily', 'products/green-chillies-lila-marcha.jpg', 'kg', '80.00', '80.00', '25.00', '25.00', '5.00', 0, 1, 0, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(7, 5, 'Ginger (Aadu / Adrak)', 'આદુ / अदरक', 'ginger-aadu-adrak', NULL, NULL, 'Farm fresh hand-picked daily', 'products/ginger-aadu-adrak.jpg', 'kg', '140.00', '150.00', '20.00', '20.00', '6.00', 0, 1, 0, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(8, 3, 'Bottle Gourd (Dudhi / Lauki)', 'દૂધી / लौकी', 'bottle-gourd-dudhi-lauki', NULL, NULL, 'Farm fresh hand-picked daily', 'products/bottle-gourd-dudhi-lauki.jpg', 'kg', '38.00', '35.00', '50.00', '50.00', '10.00', 0, 1, 0, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(9, 6, 'Lady Finger (Bhindi)', 'ભીંડા / भिंडी', 'lady-finger-bhindi', NULL, NULL, 'Farm fresh hand-picked daily', 'products/lady-finger-bhindi.jpg', 'kg', '65.00', '60.00', '45.00', '45.00', '8.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(10, 4, 'Fresh Broccoli', 'બ્રોકોલી / ब्रोकोली', 'fresh-broccoli', NULL, NULL, 'Farm fresh hand-picked daily', 'products/fresh-broccoli.jpg', 'kg', '120.00', '130.00', '25.00', '25.00', '5.00', 0, 1, 1, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(11, 6, 'Cauliflower (Fulewar / Gobhi)', 'ફુલેવર / फूलगोभी', 'cauliflower-fulewar-gobhi', NULL, NULL, 'Farm fresh hand-picked daily', 'products/cauliflower-fulewar-gobhi.jpg', 'kg', '45.00', '40.00', '50.00', '50.00', '10.00', 0, 1, 0, '2026-12-01 01:59:30', '2026-12-01 04:08:02', NULL),
(12, 6, 'Fresh Green Peas (Vatana / Matar)', 'વટાણા / मटर', 'fresh-green-peas-vatana-matar', NULL, NULL, 'Farm fresh hand-picked daily', 'products/fresh-green-peas-vatana-matar.jpg', 'kg', '70.00', '75.00', '60.00', '120.00', '12.00', 0, 1, 1, '2026-12-01 01:59:31', '2026-12-01 04:08:02', NULL);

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
(1, 1, '250g', '0.250', '10.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(2, 1, '500g', '0.500', '20.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(3, 1, '1kg', '1.000', '40.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(4, 1, '2kg', '2.000', '80.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(5, 2, '250g', '0.250', '7.50', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(6, 2, '500g', '0.500', '15.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(7, 2, '1kg', '1.000', '30.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(8, 2, '2kg', '2.000', '60.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(9, 3, '250g', '0.250', '11.25', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(10, 3, '500g', '0.500', '22.50', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(11, 3, '1kg', '1.000', '45.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(12, 3, '2kg', '2.000', '90.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(13, 4, '250g', '0.250', '8.75', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(14, 4, '500g', '0.500', '17.50', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(15, 4, '1kg', '1.000', '35.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(16, 4, '2kg', '2.000', '70.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(17, 5, '250g', '0.250', '15.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(18, 5, '500g', '0.500', '30.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(19, 5, '1kg', '1.000', '60.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(20, 5, '2kg', '2.000', '120.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(21, 6, '250g', '0.250', '20.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(22, 6, '500g', '0.500', '40.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(23, 6, '1kg', '1.000', '80.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(24, 6, '2kg', '2.000', '160.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(25, 7, '250g', '0.250', '35.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(26, 7, '500g', '0.500', '70.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(27, 7, '1kg', '1.000', '140.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(28, 7, '2kg', '2.000', '280.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(29, 8, '250g', '0.250', '9.50', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(30, 8, '500g', '0.500', '19.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(31, 8, '1kg', '1.000', '38.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(32, 8, '2kg', '2.000', '76.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(33, 9, '250g', '0.250', '16.25', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(34, 9, '500g', '0.500', '32.50', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(35, 9, '1kg', '1.000', '65.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(36, 9, '2kg', '2.000', '130.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(37, 10, '250g', '0.250', '30.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(38, 10, '500g', '0.500', '60.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(39, 10, '1kg', '1.000', '120.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(40, 10, '2kg', '2.000', '240.00', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(41, 11, '250g', '0.250', '11.25', 0, 1, '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(42, 11, '500g', '0.500', '22.50', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(43, 11, '1kg', '1.000', '45.00', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(44, 11, '2kg', '2.000', '90.00', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(45, 12, '250g', '0.250', '17.50', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(46, 12, '500g', '0.500', '35.00', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(47, 12, '1kg', '1.000', '70.00', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(48, 12, '2kg', '2.000', '140.00', 0, 1, '2026-12-01 01:59:31', '2026-12-01 01:59:31');

-- --------------------------------------------------------

--
-- Table structure for table `refresh_tokens`
--

CREATE TABLE `refresh_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `audience` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `family_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jti` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `refresh_tokens`
--

INSERT INTO `refresh_tokens` (`id`, `tokenable_type`, `tokenable_id`, `audience`, `family_id`, `token_hash`, `jti`, `ip_address`, `user_agent`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 43, 'admin', 'dbf41299-be86-4460-9a65-af3fe3b11558', 'e4bb986fc827a91e30004d00754d288ea894d93b2d576b3a59b299f2c730f760', 'acb27ff9-270c-467c-a709-9aa5e72b993f', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 07:47:10', '2026-12-01 02:17:10', '2026-12-01 02:00:56', '2026-12-01 02:17:10'),
(2, 'App\\Models\\User', 43, 'admin', '7f94241f-a13c-4e6e-a30e-668b5956265a', '390a27e636872cb05c2aae5d8f1f474bb2938b7a9eb2178629a4d7c43d23f403', '03e1bdbd-8ae6-4bee-9ad3-97d5d9bc42ca', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 02:03:27', NULL, '2026-12-01 02:03:27', '2026-12-01 02:03:27'),
(3, 'App\\Models\\User', 43, 'admin', 'b7df856e-7d5b-4ae5-bd50-5c83efdd421b', '2ac410ec10e27e3aaff95f08d3413e4d077d649a75a103065508ccbd287e8e13', 'c238f3dc-80ad-4fc0-8d69-443e21fac8bf', '127.0.0.1', 'Symfony', '2026-12-31 02:04:47', NULL, '2026-12-01 02:04:47', '2026-12-01 02:04:47'),
(4, 'App\\Models\\User', 43, 'admin', '2c9c35d1-cfe0-4b51-82b3-e9f9dc805dee', '42779317f89fd9a86908ea1bd1aaaf8195550b48d3eb5eaad860b2bb92391758', 'f371ffed-982d-4f18-a0bc-312fe0b13d9c', '127.0.0.1', 'Symfony', '2026-12-31 02:05:33', NULL, '2026-12-01 02:05:33', '2026-12-01 02:05:33'),
(5, 'App\\Models\\User', 43, 'admin', '794927e9-ca3d-49e1-96bb-230568f9a822', '43479950e1dcf3d6a36d45d602e462cb49873b61a9bbb05dc28e2c7d34665377', '36f7d75e-dbc1-46d7-b1d9-305f972bb7c1', '127.0.0.1', 'Symfony', '2026-12-31 02:06:12', NULL, '2026-12-01 02:06:12', '2026-12-01 02:06:12'),
(6, 'App\\Models\\User', 43, 'admin', 'd01e4111-f445-445f-af19-24b75fbc6ac9', '1de0b2688b7d7e130ec24eacf07ba7d0623bc6fe7bac3c183db86144bf0a99f8', '457d9c96-97d4-4858-b421-9cb83ee367f4', '127.0.0.1', 'Symfony', '2026-12-31 02:06:29', NULL, '2026-12-01 02:06:29', '2026-12-01 02:06:29'),
(7, 'App\\Models\\User', 43, 'admin', '2a23f893-631b-4d42-b449-dfe5733716cb', 'c62ed76f60959700797e1d8acb8902f2da423e515c754fa6fb82204b79ec03b8', '76023a80-1f35-4ed9-b460-8052a1fc1782', NULL, NULL, '2026-12-31 02:06:50', NULL, '2026-12-01 02:06:50', '2026-12-01 02:06:50'),
(8, 'App\\Models\\User', 43, 'admin', 'b57bf6dc-a366-4967-97cb-4f72c612ef3c', '2c8b68219779f57baa739f588375a1b0228c41acc10a2bf50b4f4b39969f661b', 'f427a632-8218-47a2-9e08-482b19c78dec', '127.0.0.1', 'Symfony', '2026-12-31 02:06:50', NULL, '2026-12-01 02:06:50', '2026-12-01 02:06:50'),
(9, 'App\\Models\\User', 43, 'admin', '3526d221-ddb9-49ca-a415-4c97f7ea4339', '8ba544b6a99b48b9a7efd8504b0c25bf40df24d3f9e1f20e84135e5f391a704d', '1b44cac9-dd76-4c93-a1b4-3d92a08e4d05', '127.0.0.1', 'Symfony', '2026-12-31 02:07:13', NULL, '2026-12-01 02:07:13', '2026-12-01 02:07:13'),
(10, 'App\\Models\\User', 43, 'admin', '44c4a727-6ddc-4be8-ae6a-c2e65b40e2bd', '94f3d17eaf3ebe14b9da740006c7493c03b8f7c211d1d57fb89cb3610a3aa255', '1e77ffe6-82d1-4c6a-9622-085c6af4e8ae', NULL, NULL, '2026-12-31 02:07:13', NULL, '2026-12-01 02:07:13', '2026-12-01 02:07:13'),
(11, 'App\\Models\\User', 43, 'admin', 'dbf41299-be86-4460-9a65-af3fe3b11558', '223d308cb99861278b020608cfc71b6a0bc2e653500a75daa1d93cb543400e3f', '8c5a22ec-9c05-4ba8-9220-a319ffc86d0a', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 07:47:17', '2026-12-01 02:17:17', '2026-12-01 02:17:11', '2026-12-01 02:17:17'),
(12, 'App\\Models\\User', 43, 'admin', '67fc9733-f118-4dbe-bb26-2c23c53d547d', '2c5c2d105710e9ee35316386d8ed1bd62f83535ba3c60c3e8e854477fa80bc38', '4163d3ea-0761-460d-b7af-19acfca17e62', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 02:53:53', NULL, '2026-12-01 02:53:53', '2026-12-01 02:53:53'),
(13, 'App\\Models\\User', 46, 'admin', '023193b6-a5ab-45d3-8e48-8c6fca81d891', '08e8e58dd570ef3aa6b2042f861219038cfc73a50cd5b0aea2cab13a102bb51e', '18832160-facb-4e7a-b4f2-953f38f06d78', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 03:05:39', NULL, '2026-12-01 03:05:39', '2026-12-01 03:05:39'),
(14, 'App\\Models\\User', 43, 'admin', '029b281a-48da-4835-b027-5460cec600ee', 'a682ac25fd0f790f9d12c26019b3340b494ec3c451f4515556f40db65c38c880', 'ded9eaa8-aa4a-4eb5-81bd-e8bc4f0af241', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 08:36:56', '2026-12-01 03:06:56', '2026-12-01 03:05:47', '2026-12-01 03:06:56'),
(15, 'App\\Models\\User', 46, 'admin', '7baedc5e-445d-458b-a677-4627beb8b244', '79dc9f3be387783367b7131f124936217a1a0d5131ed5b5f17d780f8fc29cabd', 'dbbd59b6-174d-4a57-a721-24f92d10be15', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:07:56', '2026-12-01 03:37:56', '2026-12-01 03:07:31', '2026-12-01 03:37:56'),
(16, 'App\\Models\\User', 47, 'admin', '6ec309de-1b92-4f7b-97e8-df384a2f6f40', '0c10e7805aab5f8a7d68a54282aea18f7070bad48c102351cc5930307fd1abfd', '2fabcead-c297-420f-8adc-a9a939a5451c', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 08:55:00', '2026-12-01 03:25:00', '2026-12-01 03:09:57', '2026-12-01 03:25:00'),
(17, 'App\\Models\\User', 47, 'admin', '6ec309de-1b92-4f7b-97e8-df384a2f6f40', 'ca78f1cac21bc6ccd1e2858c1cd10cef497eb839d9b20e70b526d2a51607c314', 'ebc2c87f-666f-429b-ad75-958782c8de08', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:15:50', '2026-12-01 03:45:50', '2026-12-01 03:25:00', '2026-12-01 03:45:50'),
(18, 'App\\Models\\User', 46, 'admin', '7baedc5e-445d-458b-a677-4627beb8b244', '5ece6369991097673b912d35b6ab60c3fae43da50dc1d0b0876c27908b03f50c', 'f9df8e44-c0bc-441f-9b66-18f4d99acb87', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:29:19', '2026-12-01 03:59:19', '2026-12-01 03:37:56', '2026-12-01 03:59:19'),
(19, 'App\\Models\\User', 47, 'admin', '6ec309de-1b92-4f7b-97e8-df384a2f6f40', '5923ca76d15dd761008e60e823f1f6d08a2d4e223c893b43571d1befe0eec8b3', '743bf95a-dcce-4c9b-b170-3b9d0c1e72c7', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:15:51', '2026-12-01 03:45:51', '2026-12-01 03:45:50', '2026-12-01 03:45:51'),
(20, 'App\\Models\\User', 46, 'admin', '8deb3071-e871-411e-8eec-0cded9b5e71d', 'df03f7e75ad61d35b77539b2b295aeee89e5331f2c0bd7ed197001684122c64f', '964258ad-9cf4-46b4-abd8-a239855f5cb5', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:35:58', '2026-12-01 04:05:58', '2026-12-01 03:46:15', '2026-12-01 04:05:58'),
(21, 'App\\Models\\User', 46, 'admin', '7baedc5e-445d-458b-a677-4627beb8b244', '1e09c8d40dabc5b2be405018b34824edc08313c45f15df916613d169c7487fcb', 'cf9a880e-eb29-46d7-af28-7beaaaf46d4f', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:29:21', '2026-12-01 03:59:21', '2026-12-01 03:59:19', '2026-12-01 03:59:21'),
(22, 'App\\Models\\User', 46, 'admin', '8deb3071-e871-411e-8eec-0cded9b5e71d', 'a9e4800ce26b822e84dc142570f110e55949974f2ba0ac1d8495ce27b40c720f', '9cb1e649-bfb8-48fb-84df-399e4a593db5', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:35:59', '2026-12-01 04:05:59', '2026-12-01 04:05:58', '2026-12-01 04:05:59'),
(23, 'App\\Models\\User', 46, 'admin', '9e0376b8-6609-48d1-9ed0-2e75415cbca9', '21c53713d96a87a5c098cc4a32d104fb4239eceb7326babb905d99cfadc62fae', 'c3ec9033-05cc-4778-afa9-2479b353a2b5', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 04:06:15', NULL, '2026-12-01 04:06:15', '2026-12-01 04:06:15'),
(24, 'App\\Models\\User', 46, 'admin', '4e6ae7e1-2f24-441c-8e3a-13ed2726a2de', '407de2dcd725095af4e8f98141842eea00a6e750905a5efb2cee16c60c4ebeca', '54040681-264b-431a-817f-95ea7afa295a', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 09:56:48', '2026-12-01 04:26:48', '2026-12-01 04:14:53', '2026-12-01 04:26:48'),
(25, 'App\\Models\\Customer', 1, 'customer', '456f1d3d-b322-4c5d-99ad-25b92c77cc24', '0c538a22e263c3714fad5e195c76fdd3f3c1610c925d8526ada37a0213e7f810', '1db0b845-da8d-4959-af7f-f7055e7823e5', '127.0.0.1', 'Symfony', '2026-12-31 04:20:37', NULL, '2026-12-01 04:20:37', '2026-12-01 04:20:37'),
(26, 'App\\Models\\DeliveryBoy', 6, 'driver', '54e5a738-8d35-414e-9bf3-bdc82958e183', '467c7740da8a1bd8f4bfc2fb67095b30940adc5e049111142b5a0149f1b28178', '746398d1-0581-4541-a6aa-38a6d027dbd0', '127.0.0.1', 'Symfony', '2026-12-31 04:20:38', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(27, 'App\\Models\\User', 46, 'admin', '1e3e8110-8fb7-4d15-a9c3-d6e34ea5daa1', '141617ca09f2234c1a33c08b21eb9739e49a2f1094647f8c4393d5d30a0a586b', 'f82e8f45-2411-480a-a322-56f0f15c838a', '127.0.0.1', 'Symfony', '2026-12-31 04:20:38', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(28, 'App\\Models\\User', 46, 'admin', 'd58460bb-e720-4c94-9a19-6304ab11de88', 'd8e839962662013d02b18a294fc50252cb7c9ed5a4a88ae1e85eb1d4a924c750', '73867a4d-4c70-47e5-ac7d-4a678ca89b8a', '127.0.0.1', 'Symfony', '2026-12-31 04:22:39', NULL, '2026-12-01 04:22:39', '2026-12-01 04:22:39'),
(29, 'App\\Models\\User', 46, 'admin', '503a8f1e-4428-4abf-91dc-2f4a4c38ab26', '63cc804283bf2cf9030997f41de5c3ddb1a521fa8a17e4650aa4ba213d248212', 'c1dbd996-9260-4be0-929e-2bc05da9a77b', '192.168.1.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 10:00:36', '2026-12-01 04:30:36', '2026-12-01 04:30:06', '2026-12-01 04:30:36'),
(30, 'App\\Models\\User', 47, 'admin', '84e315e3-c858-4b42-af2e-c1d071fda5b6', 'e53398a94c86ac65033fb25adad2b4ae19b7c5c93e3bfe8e57a27744ab0ad9af', 'b829b3d1-b566-4b48-901d-b38ab1cbb302', '192.168.1.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 04:30:52', NULL, '2026-12-01 04:30:52', '2026-12-01 04:30:52'),
(31, 'App\\Models\\User', 46, 'admin', 'aa058842-d6b2-4b17-bd3c-5d44010befa5', '55fe654828cfee173c3eca9560875a76fec5136ddd34e36859de83defe2bd049', '370465c3-58fb-43ac-9a6d-9650c767bf7d', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 10:15:56', '2026-12-01 04:45:56', '2026-12-01 04:36:07', '2026-12-01 04:45:56'),
(32, 'App\\Models\\User', 47, 'admin', '318d7dc4-c5da-4f02-a4fc-7acac5af5d08', '2bbc0f99939887466a86ca1a0b4ccfbdc37075753d7b82ed97dcf1a5be095367', 'cabe2736-1770-4e1f-b046-690dd48cfd23', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-01 10:53:38', '2026-12-01 05:23:38', '2026-12-01 04:46:05', '2026-12-01 05:23:38'),
(33, 'App\\Models\\User', 47, 'admin', '318d7dc4-c5da-4f02-a4fc-7acac5af5d08', '154cf9df1d657743f2a0f55f465f0092b2e111bc0dec8e26173b74e1a51297ac', '4eb988d8-b304-462c-8840-870f7c6d829d', '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-12-31 05:23:38', NULL, '2026-12-01 05:23:38', '2026-12-01 05:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(67, 'Super Admin', 'super-admin', 'Full unrestricted access to all resources and settings.', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(68, 'Admin', 'admin', 'Manage store operations, users, catalogue, orders, drivers, and reports.', '2026-11-27 06:08:30', '2026-12-01 01:59:23'),
(72, 'Customer', 'customer', 'Customer app shopper account scoped strictly to own orders (no admin panel access).', '2026-12-01 03:02:51', '2026-12-01 03:07:01'),
(73, 'Deliveryman', 'deliveryman', 'Delivery partner permissions for viewing assigned orders, updating status, and COD delivery.', '2026-12-01 03:02:51', '2026-12-01 03:02:51');

-- --------------------------------------------------------

--
-- Table structure for table `role_user`
--

CREATE TABLE `role_user` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_user`
--

INSERT INTO `role_user` (`role_id`, `user_id`) VALUES
(67, 43),
(67, 45),
(67, 46),
(68, 47),
(72, 48),
(73, 49);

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
('850vkztOAQr8Kvs1DlCPO4GgxfGu98URNwClBT7f', 47, '192.168.1.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKUmVRQWFIbldENWlIR1hHbzdERnRrZ3h0RXBKN2g0S0s3a0pIYndKIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoibnlaTUU2a1lqaVZwWmFXOVByUTkzRE94OWIySnZxNjBYb0kxMWVnSyJ9LCJ0YWJsZXMiOnsiNTEyYjRmODkyNzU4MTAxNjRhMDMzN2Q5MGJhMjc1NTdjMzQ5NWFmYmZhODI4MDJmYTNiMGMxYTRhNzg1ZWEyNyI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWVfZW4iLCJsYWJlbCI6IlByb2R1Y3QiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZV9sb2NhbCIsImxhYmVsIjoiTG9jYWwgTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXJyZW50X3N0b2NrIiwibGFiZWwiOiJBdmFpbGFibGUgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJsb3dfc3RvY2tfdGhyZXNob2xkIiwibGFiZWwiOiJUaHJlc2hvbGQgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjQzMGVmYjVmOWVhYzY5YTBmY2RhYTdmMDFlYWY5MjI2YjgxMTcxMTEzNjc2MjU4M2JiMDgyNzg1MmQ5NzI0NmIiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJvcmRlcl9udW1iZXIiLCJsYWJlbCI6Ik9yZGVyICMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3VzdG9tZXIubmFtZSIsImxhYmVsIjoiQ3VzdG9tZXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlBcmVhLm5hbWUiLCJsYWJlbCI6IkFyZWEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlfZGF0ZSIsImxhYmVsIjoiRGVsaXZlcnkgZGF0ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkZWxpdmVyeUJveS5uYW1lIiwibGFiZWwiOiJEcml2ZXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3RhdHVzIiwibGFiZWwiOiJTdGF0dXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGF5bWVudF9tZXRob2QiLCJsYWJlbCI6Ik1ldGhvZCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X3N0YXR1cyIsImxhYmVsIjoiUGF5bWVudCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2RfY29sbGVjdGVkIiwibGFiZWwiOiJDT0QiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ3JhbmRfdG90YWwiLCJsYWJlbCI6IlRvdGFsIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiMWNjZmU3YWU5MDlhZGUxZjNmZWQyMTY5ZTJlYjJmZTgxNWEyMDhjOGNlOTAwMTkxMzZlMjQ1NWQwYTM1NjZlNSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImltYWdlX3VybCIsImxhYmVsIjoiSW1hZ2UiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZV9lbiIsImxhYmVsIjoiUHJvZHVjdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjYXRlZ29yeS5uYW1lIiwibGFiZWwiOiJDYXRlZ29yeSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ3ZWlnaHRPcHRpb25zLndlaWdodF9sYWJlbCIsImxhYmVsIjoiUGFjayBPcHRpb25zIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImJhc2VfcHJpY2VfcGVyX2tnIiwibGFiZWwiOiJQcmljZSBcLyBrZyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXJyZW50X3N0b2NrIiwibGFiZWwiOiJTdG9jayAoa2cpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2ZlYXR1cmVkIiwibGFiZWwiOiJGZWF0dXJlZCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6ZmFsc2V9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IkFjdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJVcGRhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dfSwiMzkwYjRiNWE0YjBmYmIwNmQ2OTU5YjI1ODBiMmYyMWJiMzY0YzI0Yjc4YmE3NTM5NGJkZTA3OTBmZTAyNzE5ZCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImltYWdlX3VybCIsImxhYmVsIjoiSW1hZ2UiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzbHVnIiwibGFiZWwiOiJTbHVnIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InByb2R1Y3RzX2NvdW50IiwibGFiZWwiOiJQcm9kdWN0cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzb3J0X29yZGVyIiwibGFiZWwiOiJPcmRlciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IkFjdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ1cGRhdGVkX2F0IiwibGFiZWwiOiJVcGRhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOmZhbHNlLCJpc1RvZ2dsZWFibGUiOnRydWUsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6dHJ1ZX1dfSwiMjYxMDVmZGY5Y2IyMjM0YWE2ZDYyNDNlNmY5YzdkZGM4MzM2MDkwMjg5N2NkMjIxNTllNDQ3NDVmMGVhMWQ0MSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNyZWF0ZWRfYXQiLCJsYWJlbCI6IldoZW4iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJvZHVjdC5uYW1lX2VuIiwibGFiZWwiOiJQcm9kdWN0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InJlYXNvbiIsImxhYmVsIjoiUmVhc29uIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNoYW5nZV9rZyIsImxhYmVsIjoiRGVsdGEgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJiYWxhbmNlX2FmdGVyIiwibGFiZWwiOiJCYWxhbmNlIChrZykiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3VwcGxpZXJfY29zdCIsImxhYmVsIjoiQ29zdCAoXHUyMGI5KSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJub3RlIiwibGFiZWwiOiJOb3RlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiMjRlOTVkMTA5ZTcyY2RjNGI1ZTEzYzU3NjZmMmVlMTA1OTJiYzczNDdlYzBlNDU2NDZkMWQwOWQyOWI2NjFhOCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5hbWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGluY29kZSIsImxhYmVsIjoiUGluY29kZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjaXR5IiwibGFiZWwiOiJDaXR5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFzc2lnbmVkRGVsaXZlcnlCb3kubmFtZSIsImxhYmVsIjoiRGVmYXVsdCBEcml2ZXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlfZmVlIiwibGFiZWwiOiJEZWxpdmVyeSBmZWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaXNfYWN0aXZlIiwibGFiZWwiOiJBY3RpdmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCI4ZDljOWU2OTViNDQ5MjI3ZTQzMWM1ZTkxYjIwNjZkZDdlNWJhMzA2YmY5N2Q1MWUzMmM0YTBjMjUwOGFhY2MzIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJtb2JpbGUiLCJsYWJlbCI6Ik1vYmlsZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJhcmVhLm5hbWUiLCJsYWJlbCI6IkFyZWEiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJzX2NvdW50IiwibGFiZWwiOiJPcmRlcnMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJzX3N1bV9ncmFuZF90b3RhbCIsImxhYmVsIjoiTGlmZXRpbWUgU3BlbmQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3RhdHVzIiwibGFiZWwiOiJTdGF0dXMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiQ3JlYXRlZCBhdCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjQwMzI4YjdkMmE5ZTZhMDY2YmE5YThjMTg0ZTczNzY2OTQ1NzJiYTNjZmFhZjkxNDY4MWMyMzI0OTYyODRlOWQiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImxhYmVsIiwibGFiZWwiOiJMYWJlbCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXRvZmZfdGltZSIsImxhYmVsIjoiQ3V0b2ZmIHRpbWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibWF4X29yZGVycyIsImxhYmVsIjoiTWF4IG9yZGVycyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IkFjdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjBmZjRkZTRhY2Q1Yjk5MzJiY2UxYzgxYjUxZGMxNTkxN2RhMDdlMGJiZjZiMWI2Y2VlNjY2ZWNjZGRiMGEyYzAiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwaG90b191cmwiLCJsYWJlbCI6IiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InZlaGljbGVfbnVtYmVyIiwibGFiZWwiOiJWZWhpY2xlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiU3RhdHVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiQWN0aXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im9yZGVyc19jb3VudCIsImxhYmVsIjoiT3JkZXJzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBlbmRpbmdfY29kIiwibGFiZWwiOiJQZW5kaW5nIENPRCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJsYXN0X2xvZ2luX2F0IiwibGFiZWwiOiJMYXN0IGxvZ2luIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiYmUyODBmOTA0Yzg1YmNjZWFhNDE1YjYwYTRhZDViN2ZlNTAzMDhiMDk1MTlkMTZiYzg2NWE5MmNmMzg3Y2JiYSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRhdGUiLCJsYWJlbCI6IkRhdGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlCb3kubmFtZSIsImxhYmVsIjoiRGVsaXZlcnkgQm95IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvZF9jb2xsZWN0ZWRfYW1vdW50IiwibGFiZWwiOiJDT0QgQ29sbGVjdGVkIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1Ym1pdHRlZF9hbW91bnQiLCJsYWJlbCI6IlN1Ym1pdHRlZCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ2ZXJpZmllZEJ5Lm5hbWUiLCJsYWJlbCI6IlZlcmlmaWVkIEJ5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfX19LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xOTIuMTY4LjEuMTQ5OjgwMDRcL3N3YWdnZXIuanNvbiIsInJvdXRlIjoic3dhZ2dlci5zcGVjIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo0NywicGFzc3dvcmRfaGFzaF93ZWIiOiIxMzFlNDhkNGUzOTU0Zjg5OWFiNjRjMzM2ODgwNzk0NGZkZTM0YjVlZTE5NjUwYTE4MTQ5NmY1OGJmMzBhNDUwIn0=', 1796119610),
('BfAG4qhbcOscENhqTLF41mDvxw7FVOSX7nDSbZne', 46, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIzQmdBY3piaEkyME1LS3cwRXhoYmxHTENjT0prdGwxdDVvSGdDbEFKIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiTG8yREVPQkVYTE40YmJYMWdZMHN2eVpSU01GWXJNaUF3bWdNYnA3NSJ9LCJ0YWJsZXMiOnsiNDMwZWZiNWY5ZWFjNjlhMGZjZGFhN2YwMWVhZjkyMjZiODExNzExMTM2NzYyNTgzYmIwODI3ODUyZDk3MjQ2YiI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im9yZGVyX251bWJlciIsImxhYmVsIjoiT3JkZXIgIyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXN0b21lci5uYW1lIiwibGFiZWwiOiJDdXN0b21lciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkZWxpdmVyeUFyZWEubmFtZSIsImxhYmVsIjoiQXJlYSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkZWxpdmVyeV9kYXRlIiwibGFiZWwiOiJEZWxpdmVyeSBkYXRlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlbGl2ZXJ5Qm95Lm5hbWUiLCJsYWJlbCI6IkRyaXZlciIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwYXltZW50X21ldGhvZCIsImxhYmVsIjoiTWV0aG9kIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBheW1lbnRfc3RhdHVzIiwibGFiZWwiOiJQYXltZW50IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvZF9jb2xsZWN0ZWQiLCJsYWJlbCI6IkNPRCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjpmYWxzZSwiaXNUb2dnbGVhYmxlIjp0cnVlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOnRydWV9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJncmFuZF90b3RhbCIsImxhYmVsIjoiVG90YWwiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCIwZmY0ZGU0YWNkNWI5OTMyYmNlMWM4MWI1MWRjMTU5MTdkYTA3ZTBiYmY2YjFiNmNlZTY2NmVjY2RkYjBhMmMwIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZSIsImxhYmVsIjoiTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJtb2JpbGUiLCJsYWJlbCI6Ik1vYmlsZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ2ZWhpY2xlX251bWJlciIsImxhYmVsIjoiVmVoaWNsZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19hY3RpdmUiLCJsYWJlbCI6IkFjdGl2ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJvcmRlcnNfY291bnQiLCJsYWJlbCI6Ik9yZGVycyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJsYXN0X2xvZ2luX2F0IiwibGFiZWwiOiJMYXN0IGxvZ2luIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiYmUyODBmOTA0Yzg1YmNjZWFhNDE1YjYwYTRhZDViN2ZlNTAzMDhiMDk1MTlkMTZiYzg2NWE5MmNmMzg3Y2JiYSI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRhdGUiLCJsYWJlbCI6IkRhdGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlCb3kubmFtZSIsImxhYmVsIjoiRGVsaXZlcnkgQm95IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNvZF9jb2xsZWN0ZWRfYW1vdW50IiwibGFiZWwiOiJDT0QgQ29sbGVjdGVkIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1Ym1pdHRlZF9hbW91bnQiLCJsYWJlbCI6IlN1Ym1pdHRlZCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6IlN0YXR1cyIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJ2ZXJpZmllZEJ5Lm5hbWUiLCJsYWJlbCI6IlZlcmlmaWVkIEJ5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiMjRlOTVkMTA5ZTcyY2RjNGI1ZTEzYzU3NjZmMmVlMTA1OTJiYzczNDdlYzBlNDU2NDZkMWQwOWQyOWI2NjFhOCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5hbWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGluY29kZSIsImxhYmVsIjoiUGluY29kZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjaXR5IiwibGFiZWwiOiJDaXR5IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImFzc2lnbmVkRGVsaXZlcnlCb3kubmFtZSIsImxhYmVsIjoiRGVmYXVsdCBEcml2ZXIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlfZmVlIiwibGFiZWwiOiJEZWxpdmVyeSBmZWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaXNfYWN0aXZlIiwibGFiZWwiOiJBY3RpdmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCIyNjEwNWZkZjljYjIyMzRhYTZkNjI0M2U2ZjljN2RkYzgzMzYwOTAyODk3Y2QyMjE1OWU0NDc0NWYwZWExZDQxIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiV2hlbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJwcm9kdWN0Lm5hbWVfZW4iLCJsYWJlbCI6IlByb2R1Y3QiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicmVhc29uIiwibGFiZWwiOiJSZWFzb24iLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY2hhbmdlX2tnIiwibGFiZWwiOiJEZWx0YSAoa2cpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImJhbGFuY2VfYWZ0ZXIiLCJsYWJlbCI6IkJhbGFuY2UgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdXBwbGllcl9jb3N0IiwibGFiZWwiOiJDb3N0IChcdTIwYjkpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5vdGUiLCJsYWJlbCI6Ik5vdGUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19fX0sInVybCI6W10sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xOTIuMTY4LjEuMTQ5OjgwMDRcL2FkbWluXC9tYW5hZ2Utc3RvY2siLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnBhZ2VzLm1hbmFnZS1zdG9jayJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo0NiwicGFzc3dvcmRfaGFzaF93ZWIiOiJkNTllZDdkN2NiNDg3NzhiZTc2NzIyMDA0ZmE4NDNlYjY2YmFkMjdkMTY3ZmIyOWE0YTBlZDQ5NGYyNzlhMGY0In0=', 1796118215),
('BgKMsZwAEAdfwwiRyJlP6UF2qJFPqzfBmYOJ1fei', NULL, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1dkhjVlFDR1F3eDdFMUVRYU9FNDkzR1ZLY3ljNnNQODR2RkozUGZpIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiNTFhNTY3NDcxNTQ3Mzg2ZDYzNjI4OGM1NjE3ZWNmNTEzODcxM2UxOTc1OTcyMmY5MGNhMWNjYjYwNDEwMzMyOCJ9fSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTkyLjE2OC4xLjE0OTo4MDA0XC9hZG1pblwvcHJvZHVjdHNcLzhcL2VkaXQifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwNFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5hdXRoLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796116557),
('brLht1HsOQvrYW78aKIBV9i0pIrSSgkk2L9lm0Iz', NULL, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIxR3l5RllHNWtvdmYyWGdGRmJka3p2emtoWWlZUEg0dWc4eW5rUEtFIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiYWMwM2UzOWFiM2FkYTYwYWFjY2YxMGY0YjViOWI0M2EyMDRjODY2YmVjMGU4YjdlNTIzNDEyZTI1YWY5NWY5MiJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwNFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5hdXRoLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796117762),
('L5V2aVqH8r1ZHxl6k5jDMQpnZqJzNKAEsyFB1xlv', NULL, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI4Uzdtd2hqcUpnbllGUkJ6Umo2YWRUMkIwcFM1M0hlazU4WFZpNjlZIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiZmY3YzE4NTRiNjUxYTAzNTYxYjczY2ZhMzNhN2RlNjlkNzNlZDdhMWU5Mjg3OTEzOTk2MmY2ZmQyMDNlYTcwOSJ9fSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTkyLjE2OC4xLjE0OTo4MDA0XC9hZG1pblwvZGVsaXZlcnktYXJlYXNcLzNcL2VkaXQifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS4xNDk6ODAwNFwvYWRtaW5cL2xvZ2luIiwicm91dGUiOiJmaWxhbWVudC5hZG1pbi5hdXRoLmxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796120158),
('mm8LVDoMNxc8oswYWSfs5LE3aHZCFXI0LaGsK4fn', NULL, '127.0.0.1', 'Symfony', 'eyJfdG9rZW4iOiJWTTlwMWU3NmJSdzUxbUtuajJaUE9KV3M4S2NOV21venJaVFpGTkdGIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoiNTNiMjlhNDU0NDZjMTdjYWY0ZTU0ZGJlYzg4YWUwMjY1MTQxYTNhNzFhMDVhZmQzZTcwMjQ5OGFmMTUxNDliMSJ9fSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdFwvYWRtaW5cL29yZGVyc1wvMSIsInJvdXRlIjoiZmlsYW1lbnQuYWRtaW4ucmVzb3VyY2VzLm9yZGVycy52aWV3In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796118638),
('x3kiqBD3tVy1xsleKZEme1WumErkwbVtIQlCtb9h', 47, '192.168.1.149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJXZ1lXQkZQcDNNejlpM2Rnd0pmcWFHeU9BSE8wVmRibmJzNDZYcU5QIiwiZmlsYW1lbnQiOnsibm90aWZpY2F0aW9ucyI6eyJtYWlsYm94IjoibHlqeHk1WWJNYkVTNnY3dTlPT3RocklNNEhQUHROam95ajYwZWlRWiJ9LCJ0YWJsZXMiOnsiNTEyYjRmODkyNzU4MTAxNjRhMDMzN2Q5MGJhMjc1NTdjMzQ5NWFmYmZhODI4MDJmYTNiMGMxYTRhNzg1ZWEyNyI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWVfZW4iLCJsYWJlbCI6IlByb2R1Y3QiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibmFtZV9sb2NhbCIsImxhYmVsIjoiTG9jYWwgTmFtZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjdXJyZW50X3N0b2NrIiwibGFiZWwiOiJBdmFpbGFibGUgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJsb3dfc3RvY2tfdGhyZXNob2xkIiwibGFiZWwiOiJUaHJlc2hvbGQgKGtnKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjFjY2ZlN2FlOTA5YWRlMWYzZmVkMjE2OWUyZWIyZmU4MTVhMjA4YzhjZTkwMDE5MTM2ZTI0NTVkMGEzNTY2ZTUiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpbWFnZV91cmwiLCJsYWJlbCI6Ilx1MGE5Ylx1MGFhY1x1MGFjMCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lX2VuIiwibGFiZWwiOiJcdTBhODlcdTBhYTRcdTBhY2RcdTBhYWFcdTBhYmVcdTBhYTZcdTBhYTgiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY2F0ZWdvcnkubmFtZSIsImxhYmVsIjoiXHUwYWI2XHUwYWNkXHUwYWIwXHUwYWM3XHUwYWEzXHUwYWMwIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6IndlaWdodE9wdGlvbnMud2VpZ2h0X2xhYmVsIiwibGFiZWwiOiJcdTBhYWFcdTBhYzdcdTBhOTUgXHUwYWI1XHUwYWJmXHUwYTk1XHUwYWIyXHUwYWNkXHUwYWFhXHUwYWNiIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImJhc2VfcHJpY2VfcGVyX2tnIiwibGFiZWwiOiJcdTBhOTVcdTBhYmZcdTBhODJcdTBhYWVcdTBhYTQgXC8gXHUwYTk1XHUwYWJmXHUwYWIyXHUwYWNiIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImN1cnJlbnRfc3RvY2siLCJsYWJlbCI6Ilx1MGFiOFx1MGFjZFx1MGE5Zlx1MGFjYlx1MGE5NSAoXHUwYTk1XHUwYWJmXHUwYWIyXHUwYWNiKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJpc19mZWF0dXJlZCIsImxhYmVsIjoiXHUwYTk2XHUwYWJlXHUwYWI4IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpmYWxzZX0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiXHUwYWI4XHUwYTk1XHUwYWNkXHUwYWIwXHUwYWJmXHUwYWFmIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVwZGF0ZWRfYXQiLCJsYWJlbCI6Ilx1MGE4NVx1MGFhYVx1MGFhMVx1MGFjN1x1MGE5ZiBcdTBhYjhcdTBhYWVcdTBhYWYiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV19LCIyNjEwNWZkZjljYjIyMzRhYTZkNjI0M2U2ZjljN2RkYzgzMzYwOTAyODk3Y2QyMjE1OWU0NDc0NWYwZWExZDQxIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3JlYXRlZF9hdCIsImxhYmVsIjoiXHUwYTk1XHUwYWNkXHUwYWFmXHUwYWJlXHUwYWIwXHUwYWM3IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InByb2R1Y3QubmFtZV9lbiIsImxhYmVsIjoiXHUwYTg5XHUwYWE0XHUwYWNkXHUwYWFhXHUwYWJlXHUwYWE2XHUwYWE4IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InJlYXNvbiIsImxhYmVsIjoiXHUwYTk1XHUwYWJlXHUwYWIwXHUwYWEzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImNoYW5nZV9rZyIsImxhYmVsIjoiXHUwYWE0XHUwYWFiXHUwYWJlXHUwYWI1XHUwYWE0IChcdTBhOTVcdTBhYmZcdTBhYjJcdTBhY2IpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImJhbGFuY2VfYWZ0ZXIiLCJsYWJlbCI6Ilx1MGFhY1x1MGFiZVx1MGE5NVx1MGFjMCAoXHUwYTk1XHUwYWJmXHUwYWIyXHUwYWNiKSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdXBwbGllcl9jb3N0IiwibGFiZWwiOiJcdTBhOTZcdTBhYjBcdTBhY2RcdTBhOWEgKFx1MjBiOSkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm90ZSIsImxhYmVsIjoiXHUwYWE4XHUwYWNiXHUwYTgyXHUwYWE3IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiNDAzMjhiN2QyYTllNmEwNjZiYTlhOGMxODRlNzM3NjY5NDU3MmJhM2NmYWFmOTE0NjgxYzIzMjQ5NjI4NGU5ZCI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im5hbWUiLCJsYWJlbCI6Ik5hbWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibGFiZWwiLCJsYWJlbCI6IkxhYmVsIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImN1dG9mZl90aW1lIiwibGFiZWwiOiJDdXRvZmYgdGltZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJtYXhfb3JkZXJzIiwibGFiZWwiOiJNYXggb3JkZXJzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiQWN0aXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfSwiNDMwZWZiNWY5ZWFjNjlhMGZjZGFhN2YwMWVhZjkyMjZiODExNzExMTM2NzYyNTgzYmIwODI3ODUyZDk3MjQ2YiI6eyJjb2x1bW5zIjpbeyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6Im9yZGVyX251bWJlciIsImxhYmVsIjoiXHUwYTkzXHUwYWIwXHUwYWNkXHUwYWExXHUwYWIwICMiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY3VzdG9tZXIubmFtZSIsImxhYmVsIjoiXHUwYTk3XHUwYWNkXHUwYWIwXHUwYWJlXHUwYWI5XHUwYTk1IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImRlbGl2ZXJ5X2RhdGUiLCJsYWJlbCI6Ilx1MGFhMVx1MGFiZlx1MGFiMlx1MGFiZlx1MGFiNVx1MGFiMFx1MGFjMCBcdTBhYTRcdTBhYmVcdTBhYjBcdTBhYzBcdTBhOTYiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGVsaXZlcnlCb3kubmFtZSIsImxhYmVsIjoiXHUwYWExXHUwYWNkXHUwYWIwXHUwYWJlXHUwYTg3XHUwYWI1XHUwYWIwIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiXHUwYWI4XHUwYWNkXHUwYWE1XHUwYWJmXHUwYWE0XHUwYWJmIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InBheW1lbnRfbWV0aG9kIiwibGFiZWwiOiJcdTBhYWFcdTBhYTZcdTBhY2RcdTBhYTdcdTBhYTRcdTBhYmYiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicGF5bWVudF9zdGF0dXMiLCJsYWJlbCI6Ilx1MGE5YVx1MGFjMVx1MGE5NVx1MGFiNVx1MGFhM1x1MGFjMCIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjb2RfY29sbGVjdGVkIiwibGFiZWwiOiJcdTBhYjhcdTBhYzBcdTBhOTNcdTBhYTFcdTBhYzAgKENPRCkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZ3JhbmRfdG90YWwiLCJsYWJlbCI6Ilx1MGE5NVx1MGFjMVx1MGFiMiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9XX0sIjhkOWM5ZTY5NWI0NDkyMjdlNDMxYzVlOTFiMjA2NmRkN2U1YmEzMDZiZjk3ZDUxZTMyYzRhMGMyNTA4YWFjYzMiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJcdTBhYThcdTBhYmVcdTBhYWUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibW9iaWxlIiwibGFiZWwiOiJcdTBhYWVcdTBhY2JcdTBhYWNcdTBhYmVcdTBhODdcdTBhYjIiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJzX2NvdW50IiwibGFiZWwiOiJcdTBhOTNcdTBhYjBcdTBhY2RcdTBhYTFcdTBhYjBcdTBhY2RcdTBhYjgiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoib3JkZXJzX3N1bV9ncmFuZF90b3RhbCIsImxhYmVsIjoiXHUwYTk1XHUwYWMxXHUwYWIyIFx1MGE5Nlx1MGFiMFx1MGFjZFx1MGE5YSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJzdGF0dXMiLCJsYWJlbCI6Ilx1MGFiOFx1MGFjZFx1MGFhNVx1MGFiZlx1MGFhNFx1MGFiZiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdGVkX2F0IiwibGFiZWwiOiJcdTBhOWNcdTBhY2JcdTBhYTFcdTBhYmVcdTBhYWZcdTBhYmUiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCJiZTI4MGY5MDRjODViY2NlYWE0MTViNjBhNGFkNWI3ZmU1MDMwOGIwOTUxOWQxNmJjODY1YTkyY2YzODdjYmJhIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiZGF0ZSIsImxhYmVsIjoiRGF0ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJkZWxpdmVyeUJveS5uYW1lIiwibGFiZWwiOiJEZWxpdmVyeSBCb3kiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiY29kX2NvbGxlY3RlZF9hbW91bnQiLCJsYWJlbCI6IkNPRCBDb2xsZWN0ZWQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoic3VibWl0dGVkX2Ftb3VudCIsImxhYmVsIjoiU3VibWl0dGVkIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN0YXR1cyIsImxhYmVsIjoiU3RhdHVzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InZlcmlmaWVkQnkubmFtZSIsImxhYmVsIjoiVmVyaWZpZWQgQnkiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfV19LCIzOTBiNGI1YTRiMGZiYjA2ZDY5NTliMjU4MGIyZjIxYmIzNjRjMjRiNzhiYTc1Mzk0YmRlMDc5MGZlMDI3MTlkIjp7ImNvbHVtbnMiOlt7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiaW1hZ2VfdXJsIiwibGFiZWwiOiJJbWFnZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJuYW1lIiwibGFiZWwiOiJOYW1lIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNsdWciLCJsYWJlbCI6IlNsdWciLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoicHJvZHVjdHNfY291bnQiLCJsYWJlbCI6IlByb2R1Y3RzIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InNvcnRfb3JkZXIiLCJsYWJlbCI6Ik9yZGVyIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6ImlzX2FjdGl2ZSIsImxhYmVsIjoiQWN0aXZlIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InVwZGF0ZWRfYXQiLCJsYWJlbCI6IlVwZGF0ZWQgYXQiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6ZmFsc2UsImlzVG9nZ2xlYWJsZSI6dHJ1ZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0Ijp0cnVlfV0sInBlcl9wYWdlIjoiMTAwIn0sIjg5Mzg1MTM5YmQxODFkNTBmOTRiNjc1ZmViZjJhZDA3ZWI5OGU1MTcyZjk0Njg0MzQ1YWVjYWM4NDcwNzBkY2YiOnsiY29sdW1ucyI6W3sidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJyZWFzb24iLCJsYWJlbCI6IlJlYXNvbiIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjaGFuZ2Vfa2ciLCJsYWJlbCI6IkRlbHRhIChrZykiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoiYmFsYW5jZV9hZnRlciIsImxhYmVsIjoiQmFsYW5jZSAoa2cpIiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH0seyJ0eXBlIjoiY29sdW1uIiwibmFtZSI6InN1cHBsaWVyX2Nvc3QiLCJsYWJlbCI6Ik1hbmRpIENvc3QiLCJpc0hpZGRlbiI6ZmFsc2UsImlzVG9nZ2xlZCI6dHJ1ZSwiaXNUb2dnbGVhYmxlIjpmYWxzZSwiaXNUb2dnbGVkSGlkZGVuQnlEZWZhdWx0IjpudWxsfSx7InR5cGUiOiJjb2x1bW4iLCJuYW1lIjoibm90ZSIsImxhYmVsIjoiTm90ZSIsImlzSGlkZGVuIjpmYWxzZSwiaXNUb2dnbGVkIjp0cnVlLCJpc1RvZ2dsZWFibGUiOmZhbHNlLCJpc1RvZ2dsZWRIaWRkZW5CeURlZmF1bHQiOm51bGx9LHsidHlwZSI6ImNvbHVtbiIsIm5hbWUiOiJjcmVhdGVkX2F0IiwibGFiZWwiOiJDcmVhdGVkIGF0IiwiaXNIaWRkZW4iOmZhbHNlLCJpc1RvZ2dsZWQiOnRydWUsImlzVG9nZ2xlYWJsZSI6ZmFsc2UsImlzVG9nZ2xlZEhpZGRlbkJ5RGVmYXVsdCI6bnVsbH1dfX19LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xOTIuMTY4LjEuMTQ5OjgwMDRcL2FkbWluXC9vcmRlcnNcLzEiLCJyb3V0ZSI6ImZpbGFtZW50LmFkbWluLnJlc291cmNlcy5vcmRlcnMudmlldyJ9LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NDcsInBhc3N3b3JkX2hhc2hfd2ViIjoiMTMxZTQ4ZDRlMzk1NGY4OTlhYjY0YzMzNjg4MDc5NDRmZGUzNGI1ZWUxOTY1MGExODE0OTZmNThiZjMwYTQ1MCIsImxvY2FsZSI6ImVuIn0=', 1796122591);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `group`, `type`, `created_at`, `updated_at`) VALUES
(101, 'site_name', 'Balaji Enterprise', 'general', 'string', '2026-11-27 06:08:30', '2026-12-01 02:53:13'),
(102, 'site_tagline', 'Startup Admin Boilerplate', 'general', 'string', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(103, 'support_email', 'support@example.com', 'general', 'string', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(104, 'maintenance_banner', '', 'system', 'string', '2026-11-27 06:08:30', '2026-11-27 08:02:38'),
(105, 'registration_enabled', '1', 'auth', 'boolean', '2026-11-27 06:08:30', '2026-11-27 06:08:30'),
(106, 'support_phone', '9876543210', 'general', 'string', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(107, 'whatsapp_number', '9876543210', 'general', 'string', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(108, 'business_logo', '', 'general', 'string', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(109, 'order_cutoff_time', '07:00 AM', 'delivery', 'string', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(110, 'default_delivery_slot', '8:00 AM - 12:00 PM', 'delivery', 'string', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(111, 'default_delivery_fee', '0', 'delivery', 'decimal', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(112, 'free_delivery_above', '0', 'delivery', 'decimal', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(113, 'enable_self_pickup', '0', 'delivery', 'boolean', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(114, 'cod_enabled', '1', 'payment', 'boolean', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(115, 'online_payment_enabled', '1', 'payment', 'boolean', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(116, 'auto_confirm_cod', '1', 'orders', 'boolean', '2026-12-01 01:59:23', '2026-12-01 01:59:23'),
(117, 'auto_confirm_online', '1', 'orders', 'boolean', '2026-12-01 01:59:23', '2026-12-01 01:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `change_kg` decimal(10,2) NOT NULL,
  `balance_after` decimal(10,2) DEFAULT NULL,
  `reason` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual_correction',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_cost` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `product_id`, `user_id`, `order_id`, `change_kg`, `balance_after`, `reason`, `note`, `supplier_cost`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, '85.00', '85.00', 'purchase', 'Morning Mandi wholesale purchase', '28.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(2, 2, NULL, NULL, '120.00', '120.00', 'purchase', 'Morning Mandi wholesale purchase', '21.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(3, 3, NULL, NULL, '100.00', '100.00', 'purchase', 'Morning Mandi wholesale purchase', '31.50', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(4, 4, NULL, NULL, '40.00', '40.00', 'purchase', 'Morning Mandi wholesale purchase', '24.50', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(5, 5, NULL, NULL, '30.00', '30.00', 'purchase', 'Morning Mandi wholesale purchase', '42.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(6, 6, NULL, NULL, '25.00', '25.00', 'purchase', 'Morning Mandi wholesale purchase', '56.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(7, 7, NULL, NULL, '20.00', '20.00', 'purchase', 'Morning Mandi wholesale purchase', '98.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(8, 8, NULL, NULL, '50.00', '50.00', 'purchase', 'Morning Mandi wholesale purchase', '26.60', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(9, 9, NULL, NULL, '45.00', '45.00', 'purchase', 'Morning Mandi wholesale purchase', '45.50', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(10, 10, NULL, NULL, '25.00', '25.00', 'purchase', 'Morning Mandi wholesale purchase', '84.00', '2026-12-01 01:59:30', '2026-12-01 01:59:30'),
(11, 11, NULL, NULL, '50.00', '50.00', 'purchase', 'Morning Mandi wholesale purchase', '31.50', '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(12, 12, NULL, NULL, '60.00', '60.00', 'purchase', 'Morning Mandi wholesale purchase', '49.00', '2026-12-01 01:59:31', '2026-12-01 01:59:31'),
(13, 12, 47, NULL, '60.00', '120.00', 'purchase', NULL, NULL, '2026-12-01 03:32:32', '2026-12-01 03:32:32'),
(14, 1, NULL, 1, '-1.00', '84.00', 'order', 'Reserved for order ORD-20261201-KUGUW', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(15, 2, NULL, 1, '-1.00', '119.00', 'order', 'Reserved for order ORD-20261201-KUGUW', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38'),
(16, 3, NULL, 1, '-1.00', '99.00', 'order', 'Reserved for order ORD-20261201-KUGUW', NULL, '2026-12-01 04:20:38', '2026-12-01 04:20:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `avatar_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'soft',
  `app_authentication_secret` text COLLATE utf8mb4_unicode_ci,
  `app_authentication_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `has_email_authentication` tinyint(1) NOT NULL DEFAULT '0',
  `locale` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en',
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token_version` int(10) UNSIGNED NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `email_verified_at`, `password`, `is_active`, `avatar_url`, `theme`, `app_authentication_secret`, `app_authentication_recovery_codes`, `has_email_authentication`, `locale`, `fcm_token`, `token_version`, `remember_token`, `last_login_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(43, 'Test User', 'admin@example.com', NULL, NULL, '$2y$12$zqF2ZWro2KEZ3rVr2vBJoOc9O2e.Xkfud8GRJe3z8uW3KFArNDTLi', 1, NULL, 'balaji', NULL, NULL, 0, 'en', NULL, 1, NULL, '2026-12-01 03:05:47', '2026-11-27 06:10:05', '2026-12-01 03:07:48', '2026-12-01 03:07:48'),
(44, 'bhavik', 'bhavik@webmyne.com', NULL, NULL, '$2y$12$v5NLleLCMH8nlXyIrqp2/eY1UHJo7jD9LDM2Sar8KBY6Kpm1hOeA2', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, '2026-11-27 06:18:26', '2026-11-27 06:17:15', '2026-12-01 02:59:50', '2026-12-01 02:59:50'),
(45, 'Test User', 'test@example.com', NULL, NULL, '$2y$12$hJ2AafCv6tcztUbs3Z4WYu1rhL6Jq9yONZlpQzSbH9hGTCKTPkwdS', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, NULL, '2026-12-01 03:02:51', '2026-12-01 03:06:43', '2026-12-01 03:06:43'),
(46, 'Balaji Super Admin', 'superadmin@balajienterprise.com', '9800000001', NULL, '$2y$12$BGImGlczC4sSQnfKaA/FTemDMgQJNMEKbwwmmrLwRiyRI.BU2/PLe', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, '2026-12-01 04:36:07', '2026-12-01 03:02:52', '2026-12-01 04:36:07', NULL),
(47, 'Balaji Store Admin', 'admin@balajienterprise.com', '9800000002', NULL, '$2y$12$KrUGbiVTWmg9LhI/AdhZr.nIgdXqmnxuAKLkrmpKaAyZEnBK2DF0a', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, '2026-12-01 04:46:05', '2026-12-01 03:02:52', '2026-12-01 05:24:45', NULL),
(48, 'Ramesh Customer', 'customer@balajienterprise.com', '9800000003', NULL, '$2y$12$e3GR./kV8oCrnHI7siFeIuVDiADUWD87WKLebM.3y39/sbIiNqFd2', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, NULL, '2026-12-01 03:02:52', '2026-12-01 03:02:52', NULL),
(49, 'Mahesh Deliveryman', 'deliveryman@balajienterprise.com', '9800000004', NULL, '$2y$12$XRPwlqxWeRM0Bs1KqEZ1sOZUPjx5y6Eogpvdb4VkA3S3eGjbkXpJ.', 1, NULL, 'soft', NULL, NULL, 0, 'en', NULL, 1, NULL, NULL, '2026-12-01 03:02:53', '2026-12-01 03:02:53', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `activity_logs_event_index` (`event`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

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
  ADD UNIQUE KEY `cash_settlements_delivery_boy_id_date_unique` (`delivery_boy_id`,`date`),
  ADD KEY `cash_settlements_verified_by_user_id_foreign` (`verified_by_user_id`),
  ADD KEY `cash_settlements_date_status_index` (`date`,`status`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_is_active_sort_order_index` (`is_active`,`sort_order`),
  ADD KEY `categories_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_mobile_unique` (`mobile`),
  ADD KEY `customers_email_index` (`email`),
  ADD KEY `customers_name_index` (`name`),
  ADD KEY `customers_status_created_at_index` (`status`,`created_at`),
  ADD KEY `customers_token_version_index` (`token_version`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_addresses_customer_id_is_default_index` (`customer_id`,`is_default`),
  ADD KEY `customer_addresses_pincode_index` (`pincode`);

--
-- Indexes for table `daily_prices`
--
ALTER TABLE `daily_prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `daily_prices_product_id_date_unique` (`product_id`,`date`),
  ADD KEY `daily_prices_updated_by_user_id_foreign` (`updated_by_user_id`),
  ADD KEY `daily_prices_date_is_visible_index` (`date`,`is_visible`);

--
-- Indexes for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_boys_mobile_unique` (`mobile`),
  ADD KEY `delivery_boys_is_active_status_index` (`is_active`,`status`),
  ADD KEY `delivery_boys_token_version_index` (`token_version`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_logs_recipient_type_recipient_id_created_at_index` (`recipient_type`,`recipient_id`,`created_at`),
  ADD KEY `notification_logs_order_id_channel_index` (`order_id`,`channel`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_delivery_date_status_index` (`delivery_date`,`status`),
  ADD KEY `orders_delivery_boy_id_delivery_date_status_index` (`delivery_boy_id`,`delivery_date`,`status`),
  ADD KEY `orders_customer_id_created_at_index` (`customer_id`,`created_at`),
  ADD KEY `orders_payment_method_payment_status_index` (`payment_method`,`payment_status`),
  ADD KEY `orders_payment_expires_at_index` (`payment_expires_at`),
  ADD KEY `orders_created_at_index` (`created_at`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`),
  ADD KEY `order_items_weight_option_id_foreign` (`weight_option_id`),
  ADD KEY `order_items_order_id_product_id_index` (`order_id`,`product_id`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `otp_codes_mobile_purpose_expires_at_index` (`mobile`,`purpose`,`expires_at`),
  ADD KEY `otp_codes_expires_at_index` (`expires_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_gateway_payment_id_unique` (`gateway_payment_id`),
  ADD KEY `payments_order_id_status_index` (`order_id`,`status`),
  ADD KEY `payments_gateway_order_id_index` (`gateway_order_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`),
  ADD UNIQUE KEY `permissions_slug_unique` (`slug`),
  ADD KEY `permissions_group_index` (`group`);

--
-- Indexes for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `permission_role_role_id_foreign` (`role_id`);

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
  ADD UNIQUE KEY `products_sku_unique` (`sku`),
  ADD KEY `products_category_id_is_active_index` (`category_id`,`is_active`),
  ADD KEY `products_is_featured_is_active_index` (`is_featured`,`is_active`),
  ADD KEY `products_name_en_index` (`name_en`),
  ADD KEY `products_name_local_index` (`name_local`),
  ADD KEY `products_current_stock_index` (`current_stock`),
  ADD KEY `products_deleted_at_index` (`deleted_at`);

--
-- Indexes for table `product_weight_options`
--
ALTER TABLE `product_weight_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_weight_options_product_id_weight_label_unique` (`product_id`,`weight_label`),
  ADD KEY `product_weight_options_product_id_is_enabled_index` (`product_id`,`is_enabled`);

--
-- Indexes for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `refresh_tokens_token_hash_unique` (`token_hash`),
  ADD KEY `refresh_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `refresh_tokens_audience_revoked_at_index` (`audience`,`revoked_at`),
  ADD KEY `refresh_tokens_family_id_index` (`family_id`),
  ADD KEY `refresh_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`),
  ADD UNIQUE KEY `roles_slug_unique` (`slug`);

--
-- Indexes for table `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`role_id`,`user_id`),
  ADD KEY `role_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`),
  ADD KEY `settings_group_index` (`group`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_user_id_foreign` (`user_id`),
  ADD KEY `stock_movements_product_id_created_at_index` (`product_id`,`created_at`),
  ADD KEY `stock_movements_reason_created_at_index` (`reason`,`created_at`),
  ADD KEY `stock_movements_order_id_index` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_mobile_unique` (`mobile`),
  ADD KEY `users_is_active_index` (`is_active`),
  ADD KEY `users_created_at_index` (`created_at`),
  ADD KEY `users_deleted_at_index` (`deleted_at`),
  ADD KEY `users_token_version_index` (`token_version`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=854;

--
-- AUTO_INCREMENT for table `cash_settlements`
--
ALTER TABLE `cash_settlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `daily_prices`
--
ALTER TABLE `daily_prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=489;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `refresh_tokens`
--
ALTER TABLE `refresh_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cash_settlements`
--
ALTER TABLE `cash_settlements`
  ADD CONSTRAINT `cash_settlements_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `delivery_boys` (`id`),
  ADD CONSTRAINT `cash_settlements_verified_by_user_id_foreign` FOREIGN KEY (`verified_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `daily_prices`
--
ALTER TABLE `daily_prices`
  ADD CONSTRAINT `daily_prices_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `daily_prices_updated_by_user_id_foreign` FOREIGN KEY (`updated_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD CONSTRAINT `notification_logs_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `orders_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `delivery_boys` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `order_items_weight_option_id_foreign` FOREIGN KEY (`weight_option_id`) REFERENCES `product_weight_options` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `product_weight_options`
--
ALTER TABLE `product_weight_options`
  ADD CONSTRAINT `product_weight_options_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_user`
--
ALTER TABLE `role_user`
  ADD CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
