-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2024 at 11:08 PM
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
-- Database: `hazem`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1722196078),
('356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1722196078;', 1722196078),
('a17961fa74e9275d529f489537f179c05d50c2f3', 'i:2;', 1722362600),
('a17961fa74e9275d529f489537f179c05d50c2f3:timer', 'i:1722362600;', 1722362600),
('spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:66:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:15:\"view_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:19:\"view_any_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:17:\"create_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:17:\"update_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:18:\"restore_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:22:\"restore_any_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:20:\"replicate_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:18:\"reorder_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:17:\"delete_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:21:\"delete_any_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:23:\"force_delete_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:27:\"force_delete_any_categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:13:\"view_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:17:\"view_any_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:15:\"create_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:15:\"update_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:16:\"restore_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:20:\"restore_any_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:18:\"replicate_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:16:\"reorder_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:15:\"delete_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:19:\"delete_any_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:21:\"force_delete_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:25:\"force_delete_any_category\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:12:\"view_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:16:\"view_any_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:14:\"create_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:14:\"update_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:15:\"restore_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:19:\"restore_any_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:17:\"replicate_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:15:\"reorder_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:14:\"delete_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:18:\"delete_any_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:20:\"force_delete_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:24:\"force_delete_any_product\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:12:\"view_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:16:\"view_any_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:14:\"create_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:14:\"update_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:15:\"restore_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:19:\"restore_any_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:17:\"replicate_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:15:\"reorder_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:14:\"delete_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:18:\"delete_any_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:20:\"force_delete_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:24:\"force_delete_any_reviews\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:9:\"view_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:13:\"view_any_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:11:\"create_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:11:\"update_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:11:\"delete_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:15:\"delete_any_role\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:9:\"view_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:13:\"view_any_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:11:\"create_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:11:\"update_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:12:\"restore_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:16:\"restore_any_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:14:\"replicate_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:12:\"reorder_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:11:\"delete_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:15:\"delete_any_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:17:\"force_delete_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:21:\"force_delete_any_user\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:2;}}}s:5:\"roles\";a:1:{i:0;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}}}', 1722438709);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `prodcut_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `quantity`, `prodcut_id`, `created_at`, `updated_at`) VALUES
(803, 2, 1, 1, '2024-07-23 04:42:19', '2024-07-23 04:42:19'),
(804, 2, 1, 2, '2024-07-23 04:42:20', '2024-07-23 04:42:20'),
(805, 2, 6, 6, '2024-07-23 04:42:21', '2024-07-23 04:42:24'),
(809, 1, 1, 1, '2024-07-24 04:38:18', '2024-07-24 04:38:18'),
(810, 1, 1, 2, '2024-07-24 04:38:20', '2024-07-24 04:38:20'),
(813, 119, 1, 160, '2024-07-30 15:05:23', '2024-07-30 15:05:23'),
(814, 119, 1, 159, '2024-07-30 15:05:28', '2024-07-30 15:05:28'),
(815, 119, 1, 155, '2024-07-30 15:05:30', '2024-07-30 15:05:30'),
(816, 119, 1, 153, '2024-07-30 15:05:33', '2024-07-30 15:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `imagepath` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `imagepath`, `created_at`, `updated_at`) VALUES
(1, 'كاميرات', NULL, 'assets\\img\\no.webp', NULL, NULL),
(2, 'ماكولات', '', 'assets\\img\\sa.jpg', NULL, NULL),
(3, 'الالعاب', NULL, 'assets\\img\\ha.jpg', NULL, NULL),
(4, 'dsf', NULL, 'assets\\img\\ha.jpg', '2024-07-27 14:52:42', '2024-07-27 14:52:42');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(84, 1, 'ewewewe', '2024-07-08 04:24:27', '2024-07-08 04:24:27'),
(85, 1, 'ffdsdsd', '2024-07-08 08:11:56', '2024-07-08 08:11:56'),
(86, 1, 'jgjgvhjgv', '2024-07-12 12:03:30', '2024-07-12 12:03:30'),
(87, 1, 'dasas', '2024-07-14 06:34:11', '2024-07-14 06:34:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_05_21_222909_add_two_factor_columns_to_users_table', 1),
(5, '2024_05_21_222941_create_personal_access_tokens_table', 1),
(6, '2024_05_21_222942_create_teams_table', 1),
(7, '2024_05_21_222943_create_team_user_table', 1),
(8, '2024_05_21_222944_create_team_invitations_table', 1),
(9, '2024_06_03_232435_create_categories_table', 1),
(10, '2024_06_04_003156_create_products_table', 1),
(11, '2024_06_09_203814_create_reviews_table', 1),
(12, '2024_06_16_235657_create_carts_table', 1),
(13, '2024_06_19_042038_update_databus_table', 1),
(14, '2024_06_19_131252_update_table_carts', 1),
(16, '2024_06_19_182813_create_productphotos_table', 2),
(17, '2024_06_22_163332_create_orders_table', 3),
(22, '2024_06_22_164032_create_orderdetails_table', 4),
(23, '2024_06_23_101723_create_photos_table', 5),
(25, '2024_06_26_065648_add__role_to_users_table', 6),
(26, '2024_06_30_171504_create_messages_table', 7),
(27, '2024_07_02_123359_post', 8),
(29, '2024_07_02_184308_create_post_table', 9),
(31, '2024_07_02_185444_create_posts_table', 10),
(32, '2024_07_04_092325_create_pos_table', 11),
(33, '2024_07_25_102432_create_activity_log_table', 12),
(34, '2024_07_25_102433_add_event_column_to_activity_log_table', 12),
(35, '2024_07_25_102434_add_batch_uuid_column_to_activity_log_table', 12),
(57, '2024_07_28_092235_create_permission_tables', 13);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 119);

-- --------------------------------------------------------

--
-- Table structure for table `orderdetails`
--

CREATE TABLE `orderdetails` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orderdetails`
--

INSERT INTO `orderdetails` (`id`, `product_id`, `price`, `quantity`, `order_id`, `created_at`, `updated_at`) VALUES
(4, 1, 12, 2, 9, '2024-06-23 05:03:03', '2024-06-23 05:03:03'),
(5, 1, 12, 3, 10, '2024-06-23 10:42:10', '2024-06-23 10:42:10'),
(6, 10, 42, 1, 10, '2024-06-23 10:42:10', '2024-06-23 10:42:10'),
(7, 10, 42, 1, 11, '2024-06-23 12:51:17', '2024-06-23 12:51:17'),
(8, 8, 350, 1, 11, '2024-06-23 12:51:17', '2024-06-23 12:51:17'),
(9, 9, 152, 1, 11, '2024-06-23 12:51:17', '2024-06-23 12:51:17'),
(10, 1, 12, 1, 12, '2024-07-09 07:20:52', '2024-07-09 07:20:52'),
(11, 2, 300, 2, 13, '2024-07-10 16:42:26', '2024-07-10 16:42:26'),
(12, 6, 50, 1, 13, '2024-07-10 16:42:26', '2024-07-10 16:42:26'),
(14, 2, 300, 3, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(15, 1, 12, 2, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(16, 6, 50, 2, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(17, 11, 39, 1, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(19, 10, 42, 1, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(20, 143, 10, 1, 14, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(21, 148, 50, 1, 15, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(22, 146, 40, 1, 15, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(23, 1, 12, 3, 15, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(24, 7, 25, 1, 15, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(25, 8, 350, 1, 15, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(26, 2, 300, 4, 16, '2024-07-30 11:59:59', '2024-07-30 11:59:59'),
(27, 1, 12, 7, 16, '2024-07-30 11:59:59', '2024-07-30 11:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(255) NOT NULL,
  `note` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `name`, `email`, `address`, `phone`, `note`, `user_id`, `created_at`, `updated_at`) VALUES
(9, 'saud', 's.w.h.s@hotmail.com', 'makkah', '581237756', 'gg', 1, '2024-06-23 05:03:03', '2024-06-23 05:03:03'),
(10, 'saud', 's.w.h.s@hotmail.com', 'hhkjk', '699698869869', 'nh', 1, '2024-06-23 10:42:10', '2024-06-23 10:42:10'),
(11, 'nn', 's.a@hotmail.com', 'ggkjkj', '8787887667667', 'khkhkhjkjh', 2, '2024-06-23 12:51:17', '2024-06-23 12:51:17'),
(12, 'ewwe', 's.w.h.s@hotmail.com', 'dsdssd', '1456142512102', 'dsdsdsddsd', 1, '2024-07-09 07:20:52', '2024-07-09 07:20:52'),
(13, 'reerg', 'gerger', 'ergerger', 'rgeger', 'ererge', 1, '2024-07-10 16:42:26', '2024-07-10 16:42:26'),
(14, 'sdfrsed', 'edsefesdfew@dsfs.fdrsds', 'seddsf', '4343433234', 'gfgfdgfdsgfds', 2, '2024-07-15 16:13:31', '2024-07-15 16:13:31'),
(15, 'saud livewire', 's.w.h.s@hotmail.com', 'makkah', '0581237756', 'ggg', 1, '2024-07-16 06:54:00', '2024-07-16 06:54:00'),
(16, 'oioi', 's.w.h.s@hotmail.com', 'oiio', '986698986', 'kjkjkj', 127, '2024-07-30 11:59:59', '2024-07-30 11:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_categories', 'web', '2024-07-30 12:04:58', '2024-07-30 12:04:58'),
(2, 'view_any_categories', 'web', '2024-07-30 12:04:58', '2024-07-30 12:04:58'),
(3, 'create_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(4, 'update_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(5, 'restore_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(6, 'restore_any_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(7, 'replicate_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(8, 'reorder_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(9, 'delete_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(10, 'delete_any_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(11, 'force_delete_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(12, 'force_delete_any_categories', 'web', '2024-07-30 12:04:59', '2024-07-30 12:04:59'),
(13, 'view_category', 'web', '2024-07-30 12:05:02', '2024-07-30 12:05:02'),
(14, 'view_any_category', 'web', '2024-07-30 12:05:02', '2024-07-30 12:05:02'),
(15, 'create_category', 'web', '2024-07-30 12:05:02', '2024-07-30 12:05:02'),
(16, 'update_category', 'web', '2024-07-30 12:05:03', '2024-07-30 12:05:03'),
(17, 'restore_category', 'web', '2024-07-30 12:05:03', '2024-07-30 12:05:03'),
(18, 'restore_any_category', 'web', '2024-07-30 12:05:03', '2024-07-30 12:05:03'),
(19, 'replicate_category', 'web', '2024-07-30 12:05:03', '2024-07-30 12:05:03'),
(20, 'reorder_category', 'web', '2024-07-30 12:05:03', '2024-07-30 12:05:03'),
(21, 'delete_category', 'web', '2024-07-30 12:05:04', '2024-07-30 12:05:04'),
(22, 'delete_any_category', 'web', '2024-07-30 12:05:04', '2024-07-30 12:05:04'),
(23, 'force_delete_category', 'web', '2024-07-30 12:05:04', '2024-07-30 12:05:04'),
(24, 'force_delete_any_category', 'web', '2024-07-30 12:05:04', '2024-07-30 12:05:04'),
(25, 'view_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(26, 'view_any_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(27, 'create_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(28, 'update_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(29, 'restore_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(30, 'restore_any_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(31, 'replicate_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(32, 'reorder_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(33, 'delete_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(34, 'delete_any_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(35, 'force_delete_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(36, 'force_delete_any_product', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(37, 'view_reviews', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(38, 'view_any_reviews', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(39, 'create_reviews', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(40, 'update_reviews', 'web', '2024-07-30 12:05:05', '2024-07-30 12:05:05'),
(41, 'restore_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(42, 'restore_any_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(43, 'replicate_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(44, 'reorder_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(45, 'delete_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(46, 'delete_any_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(47, 'force_delete_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(48, 'force_delete_any_reviews', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(49, 'view_role', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(50, 'view_any_role', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(51, 'create_role', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(52, 'update_role', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(53, 'delete_role', 'web', '2024-07-30 12:05:06', '2024-07-30 12:05:06'),
(54, 'delete_any_role', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(55, 'view_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(56, 'view_any_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(57, 'create_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(58, 'update_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(59, 'restore_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(60, 'restore_any_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(61, 'replicate_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(62, 'reorder_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(63, 'delete_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(64, 'delete_any_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(65, 'force_delete_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07'),
(66, 'force_delete_any_user', 'web', '2024-07-30 12:05:07', '2024-07-30 12:05:07');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pos`
--

CREATE TABLE `pos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'dfdf', 'dfdfdf', '2024-07-03 04:39:47', '2024-07-03 04:39:47', 0),
(2, 'saud', 'walled', '2024-07-03 04:40:41', '2024-07-03 04:40:41', 0),
(3, 'gg', 'ccccccccccccccc', '2024-07-03 04:41:04', '2024-07-03 04:41:04', 0),
(4, 'ffff', 'dddd', '2024-07-03 05:05:53', '2024-07-03 05:05:53', 0),
(5, 'jhhjjh', 'jhhjhjhjhjkgjkluikluiuituiiukluilouilkuilyutgfjjhghgggggggggggggggggggggggk', '2024-07-03 05:07:05', '2024-07-03 05:07:05', 0),
(6, 'hgggh', 'ghghghg', '2024-07-03 05:08:50', '2024-07-03 05:08:50', 0),
(7, 'ghghghgh', 'hgghghghgh\n', '2024-07-03 05:10:12', '2024-07-03 05:10:12', 0),
(8, 'bnbnbn', 'bnbnbn', '2024-07-03 05:14:54', '2024-07-03 05:14:54', 0),
(9, 'ghhghg', 'jjjjjjjjjjjjjjjjjj', '2024-07-03 05:15:36', '2024-07-03 05:15:36', 0),
(10, 'daasdasd', 'adadad', '2024-07-03 05:16:01', '2024-07-03 05:16:01', 0),
(11, 'dfdfdf', 'tttttt', '2024-07-03 05:16:36', '2024-07-03 05:16:36', 0),
(12, 'hhh', 'yyyyy', '2024-07-03 05:17:23', '2024-07-03 05:17:23', 0),
(13, 'hhh', 'yyyyy', '2024-07-03 05:17:23', '2024-07-03 05:17:23', 0),
(27, 'hdhyg', 'gfht', '2024-07-03 08:31:46', '2024-07-03 08:31:46', 2),
(32, 'gncdgcdg', 'cbnbnxcf', '2024-07-03 08:55:41', '2024-07-03 08:55:41', 2),
(47, 'dddd', 'ssss', '2024-07-08 04:56:45', '2024-07-08 04:56:45', 1);

-- --------------------------------------------------------

--
-- Table structure for table `productphotos`
--

CREATE TABLE `productphotos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `imagepath` text NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productphotos`
--

INSERT INTO `productphotos` (`id`, `imagepath`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 'images\\10cd2724-aa52-468c-aa26-0ebe15716097.saaa.jpg', 2, '2024-06-22 07:30:29', '2024-06-22 07:30:29'),
(2, 'images\\df36cf90-1b3d-4ffe-bd35-519e2399f216.xs.jpg', 2, '2024-06-22 07:31:43', '2024-06-22 07:31:43'),
(3, 'images\\1ee5422b-bb2c-4cde-a73d-492c73db2f7c.xs.jpg', 2, '2024-06-22 07:42:16', '2024-06-22 07:42:16'),
(4, 'images\\1d698ab2-06a5-4c12-acb6-029202557d33.qa.jpg', 2, '2024-06-22 07:42:49', '2024-06-22 07:42:49'),
(5, 'images\\56181bbe-e56e-4904-9347-9fc9a6770ada.bsa.jpg', 2, '2024-06-22 07:44:11', '2024-06-22 07:44:11'),
(6, 'images\\2ec22656-886f-4373-ab5b-7033f4709de1.qa.jpg', 2, '2024-06-22 07:53:18', '2024-06-22 07:53:18'),
(8, 'images\\61c92f82-b4c5-490e-8ca3-20b5eb2650e8.saud poll.png', 2, '2024-07-12 16:15:22', '2024-07-12 16:15:22');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `imagepath` text DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `imagepath`, `quantity`, `price`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'برقر', NULL, 'assets\\img\\br.jpg', 50, 12.00, 2, NULL, NULL),
(2, 'spa', 'dsdd', 'images\\0f273c16-0326-42b9-b1ae-9f008d82a865.spa.jpg', 57, 300.00, 3, NULL, '2024-07-10 07:16:43'),
(6, 'game', 'لعبة كلاسيك ومن اجمل العاب الطيبين', 'assets\\img\\bsa.jpg', 50, 50.00, 3, NULL, NULL),
(7, 'game ma', NULL, 'assets\\img\\saaa.jpg', 50, 25.00, 3, NULL, NULL),
(8, 'cntr', NULL, 'assets\\img\\spader.jpg', 50, 350.00, 3, NULL, NULL),
(9, 'akl', NULL, 'assets\\img\\we.jpg', 43, 152.00, 2, NULL, NULL),
(10, 'pizza', 'PP', 'images\\cff1c944-9659-4da0-9f66-b1d8c9fd22fd.qa.jpg', 50, 42.00, 2, NULL, '2024-07-14 05:29:48'),
(11, 'kkk', NULL, 'assets\\img\\ma.jpg', 50, 39.00, 2, NULL, NULL),
(125, 'hh', 'hh', '/images/1720424819_سس.jpg', 55, 45.00, 1, '2024-07-08 04:46:59', '2024-07-08 04:46:59'),
(127, 'utyu', 'gdgdrgrg', '/images/1720426072_mm.jpg', 4, 65.00, 1, '2024-07-08 05:07:52', '2024-07-08 05:07:52'),
(128, 'gggg', 'ggg', '/images/1720544834_br.jpg', 55, 55.00, 1, '2024-07-09 14:07:14', '2024-07-09 14:07:14'),
(138, 'سبايدر مان', 'القم', '/images/1720692988_spa.jpg', 10, 80.00, 3, '2024-07-11 07:16:28', '2024-07-11 07:16:28'),
(139, 'man spaiderman', 'assasassa', 'images\\55b9b466-b816-4fd9-bc12-daeb1509d7a3.spa.jpg', 21, 22.00, 3, '2024-07-14 04:33:49', '2024-07-14 08:32:53'),
(140, 'spaa', 'fdffgsdf', '/images/1720942483_spa.jpg', 205, 52.00, 3, '2024-07-14 04:34:43', '2024-07-14 04:34:43'),
(141, 'crash ps1', 'gg', '/images/1720942717_Crash ps1.png', 50, 5.00, 3, '2024-07-14 04:38:37', '2024-07-14 04:38:37'),
(142, 'crash care', 'asdaas', '/images/1720943030_crash care.jpg', 50, 10.00, 1, '2024-07-14 04:43:50', '2024-07-14 04:43:50'),
(143, 'crash', 'frgergr', '/images/1720943549_crash heroo.jpg', 50, 10.00, 3, '2024-07-14 04:52:29', '2024-07-14 04:52:29'),
(144, 'pizza pepperoni', 'nice', '/images/1720946014_pizza pepperoni.jpeg', 50, 40.00, 2, '2024-07-14 05:33:34', '2024-07-14 05:33:34'),
(145, 'pizza supreme', 'nice', '/images/1720946265_pizza supreme.jpg', 50, 40.00, 2, '2024-07-14 05:37:45', '2024-07-14 05:37:45'),
(146, 'Chicken Alfredo pizza', 'guighjgh', '/images/1720953682_Chicken Alfredo Pizza.jpeg', 50, 40.00, 2, '2024-07-14 07:41:22', '2024-07-14 07:41:22'),
(148, 'crash spaider ggff', 'fsdsfs', 'images\\4d4100c6-cea7-475c-b948-e134e4a0e539.crash heroo.jpg', 502, 50.00, 3, '2024-07-14 08:14:00', '2024-07-14 08:17:23'),
(150, 'fort', 'ddsadsa', '/images/1721157200_fotr.jpg', 50, 1.00, 3, '2024-07-16 16:13:21', '2024-07-16 16:13:21'),
(151, 'ss', 'wswqwq', 'images\\8626d33b-bf52-4b28-9082-8050ecf5c857.ssto.jpeg', 1, 50.00, 1, '2024-07-17 12:51:39', '2024-07-17 12:52:42'),
(152, 'gfd', 'ffjhjhg', '/images/1721318084_crash heroo.jpg', 0, 50.00, 1, '2024-07-18 12:54:44', '2024-07-18 12:54:44'),
(153, 'sa', 'sadsd', NULL, 65, 56.00, 2, '2024-07-27 14:52:01', '2024-07-27 14:52:01'),
(155, 'sasa', 'sasaa', 'images/01J3TY1188MV7EAVKMADS7SM2W.jpeg', 54, 54.00, 2, '2024-07-27 15:09:09', '2024-07-27 17:27:30'),
(157, 'mr sa', 'gg', 'images/01J3TV88BJXKENF8M3ASWFRQ1V.jpeg', 22, 22.00, 2, '2024-07-27 16:39:01', '2024-07-27 16:39:01'),
(159, 'jehad', 'gg', 'images/01J3W8X99Z9AYWZE8GZ2WRHZTS.jpg', 34, 34.00, 2, '2024-07-28 05:56:56', '2024-07-28 05:56:56'),
(160, 'hazem', 'ff', 'images/01J3XE3QYA47P5MC9D6X7VFF07.jpg', 44, 44.00, 1, '2024-07-28 16:47:05', '2024-07-28 16:47:05');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `phone` text NOT NULL,
  `email` text NOT NULL,
  `subject` text NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `phone`, `email`, `subject`, `message`, `created_at`, `updated_at`) VALUES
(2, 'GKIGI', '97878989798', 's.w.h.sa@hotmail.com', 'saud alsrri', 'IOIHIHIH', '2024-06-26 02:51:16', '2024-07-28 04:52:07'),
(3, 'gtjgjggj', '766767', 'oft76ituidudrr@gkail.com', 'jhgffg', 'gfgfggh', '2024-06-26 06:12:41', '2024-06-26 06:12:41'),
(4, 'nhd', '4537543444', 's.a@hotmail.com', 'gfgfghgfgf', 'dfdfdfgh', '2024-07-02 07:35:23', '2024-07-02 07:35:23'),
(5, 'hazem', '0581237756', 's.w.h.s@hotmail.com', 'wdaDDAADd', 'AadaadDAADA', '2024-07-02 07:36:11', '2024-07-02 07:36:11'),
(6, 'FDSDSDSD', '4334433443', 's.w.h.sa@hotmail.com', 'DSDFDSDF', 'SDSDSDFSDFSDF', '2024-07-02 07:45:02', '2024-07-02 07:45:02'),
(7, 'TTTRTRTRTR', '54545454545', 's.w.h.ssss@hotmail.com', 'YTYYTGRGT', 'GTRGFSDFDF', '2024-07-02 07:45:43', '2024-07-02 07:45:43'),
(8, 'UIUILIUUIUI', '7887878', 's.w.h.sa@hotmail.com', 'UIUIUI', 'UIUI', '2024-07-02 07:46:16', '2024-07-02 07:46:16'),
(9, 'hjhjhj', '776776776767676', 's.w.h.s@hotmail.com', 'ghgh', 'rersersdfdfdfbgfdgh', '2024-07-08 06:29:18', '2024-07-08 06:29:18'),
(10, 'sasa', '05812377456', 's.w.h.s@hotmail.com', 'dsddsde', 'sfsdfds', '2024-07-09 07:21:58', '2024-07-09 07:21:58'),
(11, 'gffgf', '544344', 's.a@hotmail.com', 'sgfsfgs', 'ssdgdgfsd', '2024-07-14 06:34:46', '2024-07-14 06:34:46'),
(12, 'gdffd', '53454545', 's.w.h.sa@hotmail.com', 'gfgfgfgf', 'fgfgfg', '2024-07-14 07:14:12', '2024-07-14 07:14:12'),
(13, 'gfgfgf', '554544534', 's.a@hotmail.com', 'fdfhf', 'hdfhhd', '2024-07-14 07:15:14', '2024-07-14 07:15:14'),
(14, 'dddas', '65456545', 's.w.h.sa@hotmail.com', 'thhtgfhg', 'gfgdgdf', '2024-07-14 07:16:56', '2024-07-14 07:16:56'),
(15, 'grwrfrr', '56546565', 'oft76ituidudrr@gkail.com', 'ghgfgfg', 'gfhdf', '2024-07-14 07:18:15', '2024-07-14 07:18:15'),
(16, 'ashraf', '0555555555', 'ash@gmail.com', 'gg', 'gg', '2024-07-28 05:56:17', '2024-07-28 05:56:17'),
(17, 'saas', '4323243232', 'dsds@sds.dsds', 'rererer', 'rereererrerew', '2024-07-28 16:45:54', '2024-07-28 16:45:54');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'panel_user', 'web', '2024-07-30 12:04:53', '2024-07-30 12:04:53'),
(2, 'super_admin', 'web', '2024-07-30 12:05:02', '2024-07-30 12:05:02');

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
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(42, 2),
(43, 2),
(44, 2),
(45, 2),
(46, 2),
(47, 2),
(48, 2),
(49, 2),
(50, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(55, 2),
(56, 2),
(57, 2),
(58, 2),
(59, 2),
(60, 2),
(61, 2),
(62, 2),
(63, 2),
(64, 2),
(65, 2),
(66, 2);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eeYGa4J7DRlVZ4Zyxs3nlpEYxHS2g3UpcyBtd2U9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidHRMd0FURnRNQ2Y3dVJLVno0SlpjR2ZCdGhZYk02S3NuWURTb3UzaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=', 1722363531);

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `personal_team` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `user_id`, `name`, `personal_team`, `created_at`, `updated_at`) VALUES
(1, 1, 'saud\'s Team', 1, '2024-06-19 10:54:05', '2024-06-19 10:54:05'),
(2, 2, 'NOJOD\'s Team', 1, '2024-06-22 04:10:27', '2024-06-22 04:10:27'),
(3, 120, 'ss\'s Team', 1, '2024-07-24 16:57:05', '2024-07-24 16:57:05');

-- --------------------------------------------------------

--
-- Table structure for table `team_invitations`
--

CREATE TABLE `team_invitations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `team_user`
--

CREATE TABLE `team_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `team_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`, `role`) VALUES
(1, 'saud', 's.w.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', 'admin'),
(2, 'uqu', 's.a@hotmail.com', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(4, 'addss', 's.a@hotmail.comaaa', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(6, 'sasasasasasas', 's.sasawweededa@hotmail.com', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(7, 'sauadjyhytyttr', 's.awytrtrtrtr.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', ''),
(8, 'addssjj', 's.a@hotmail.comaaajkkjkjjkj', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(9, 'saudyjytjyt', 's.wuykuyruy.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', ''),
(10, 'fkuikduydtuyt', 's.uuuuyfuyuya@hotmail.com', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(11, 'kjgvkjjh', 's.hjfjhkj.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', ' '),
(12, 'ytjhjhyt', 's.yjhjgda@hotmail.comaaa', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', ''),
(13, 'shhgghhaudaasss', 's.sasasayytgyjjytw.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', ' '),
(14, 'sahmhhgjmhgjnmhgvsasasasasas', 's.sasahggvxwweededa@hotmail.com', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', 'admin'),
(15, 'sauahjghytfdjyhytyttr', 's.awytrtrhjhyhtrtr.h.s@hotmail.com', NULL, '$2y$12$A.Epru4GICPHmtoglGdgcuqE5/Vz.oci69mTJLb/56Jl/3bkn/OYC', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-19 10:54:05', '2024-06-19 10:54:05', 'admin'),
(16, 'addssjjgfgffg', 's.gfgfgfgfa@hotmail.comaaajkkjkjjkj', NULL, '$2y$12$8CXzr5YYRUCHUHBwXYgAC.HI5KmeCOSv9tCGrquUJM/b5O/CHZmte', NULL, NULL, NULL, NULL, NULL, NULL, '2024-06-22 04:10:26', '2024-06-22 04:10:26', 'admin'),
(17, 'Alexandre Hammes', 'lexi21@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'lwUplc26O8', NULL, NULL, '2024-06-29 17:15:21', '2024-06-29 17:15:21', 'admin'),
(18, 'Ms. Judy Rippin V', 'daniel.briana@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'lIf3tSdNvf', NULL, NULL, '2024-06-29 17:15:21', '2024-06-29 17:15:21', ''),
(19, 'Cale Hagenes', 'fstark@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'gtFqvEa3ui', NULL, NULL, '2024-06-29 17:15:21', '2024-06-29 17:15:21', ''),
(20, 'Trey Bednar DDS', 'lherzog@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'jiP8inpe4i', NULL, NULL, '2024-06-29 17:15:21', '2024-06-29 17:15:21', ''),
(21, 'Dena Parker', 'barrows.clark@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'mDI8CYgq6Q', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(22, 'Mr. Rashad Kuvalis', 'roma40@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'aeFr1zUzkS', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', 'admin'),
(23, 'Alexie Boyle', 'cydney.ferry@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'yxBs5KzGTt', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(24, 'Dr. Tre Boehm Sr.', 'willa.orn@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'HVNnFOmt4Q', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(25, 'Rebeca Muller', 'cchamplin@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'owRRqJBORH', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(26, 'Miss Stefanie Bode', 'wkeebler@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'xuA8AIlIqv', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(27, 'Zola Predovic', 'josiane.dach@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'LyjNcqXrtV', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(28, 'Allen Kemmer', 'meggie68@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'zTfaz4gCKy', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(29, 'Prof. Germaine Dietrich', 'claire34@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'YAeeqaJIE0', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(30, 'Naomi Hyatt', 'iboyle@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'hRGywv4gnu', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(31, 'Sonia Fay PhD', 'rodriguez.rossie@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'a2sfsQqw8H', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(32, 'Dr. Peggie Thiel', 'joan50@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Pw32DsTedm', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(33, 'Rory Botsford', 'quigley.bernard@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'MaaNYGkUtn', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(34, 'Jettie Reinger', 'luz72@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '9XjD2XDCkl', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(35, 'Prof. Antoinette Rosenbaum', 'daryl.keeling@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'bPI0VOTZLH', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(36, 'Oliver Flatley', 'jeffrey53@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Yi8zILXC0q', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(37, 'Mr. Kieran Greenholt I', 'jfeil@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'q2ogFVg6Pu', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(38, 'Maxie Conn', 'jacobson.ari@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '8xuru3VOEJ', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(39, 'Vicenta Johnson', 'raegan06@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'MxJ7BvZkM9', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(40, 'Rosanna Bailey', 'nikko.gutmann@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '3ygeJIgL1M', NULL, NULL, '2024-06-29 17:15:22', '2024-06-29 17:15:22', ''),
(41, 'Miss Abbie Conroy', 'caleb.larkin@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'RaIuiATKQ2', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(42, 'Coby Hettinger', 'vhoppe@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'reli4WQSsc', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(43, 'Prof. Fae Bartell MD', 'rosamond79@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'VRs1aT8nrr', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(44, 'Annamae Miller', 'msmith@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'C38KoNrYwj', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(45, 'Arno Emmerich', 'kory.sipes@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '3tFYOXr5ZG', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(46, 'Dr. Elenora Kassulke Jr.', 'dwalter@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'X8BRtOdG6i', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(47, 'Prof. Loyal Kris IV', 'michale97@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'MkMHAKHzI3', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(48, 'Johnnie Howell', 'spinka.glennie@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '9FBDzfQvqB', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(49, 'Clay Kulas', 'stuart28@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '6U5q2l0pRN', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(50, 'Valerie Rath', 'hilbert.bartell@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'bAfg1dyl6j', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(51, 'Mr. Clement Baumbach V', 'jbeahan@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'BtuRFMNFOo', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(52, 'Wilfredo Botsford', 'bode.odie@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '0DtQ8d5d4q', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(53, 'Anissa Gottlieb', 'bernadette.carter@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'PQBrZfEnCP', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(54, 'Randi Lockman', 'john82@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'kuSDJpm4TT', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(55, 'Dina Rippin MD', 'tabitha.rohan@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'd0prad6VRd', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(56, 'Aric Little IV', 'chase.morissette@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Gg4JmhkkpF', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(57, 'Alda Farrell', 'linnie.wunsch@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'JrOHA22fJv', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(58, 'Alana Pagac', 'oreichel@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'iubiNfCYIX', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(59, 'Dillan Prohaska', 'kennedy12@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'N6utBCllTh', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(60, 'Dr. Reynold Boehm I', 'stephanie.hayes@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'WwyQgfFECl', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(61, 'Dr. Adam Walsh', 'crist.rachael@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Pu3RPbAceG', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(62, 'Jayce Schroeder', 'lshanahan@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '8gc1l7iJvW', NULL, NULL, '2024-06-29 17:15:23', '2024-06-29 17:15:23', ''),
(63, 'Emmalee Heidenreich', 'mgrant@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'gwzx9jKWE7', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(64, 'Mr. Billy Dare', 'sdicki@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'J2R4bnBEhy', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(65, 'Mr. Ruben Heaney MD', 'ooreilly@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'lVzYj4nSav', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(66, 'Yasmeen Lang', 'metz.bruce@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'fhXWOIQHuO', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(67, 'Austyn Reinger I', 'rory01@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'jciQVw692x', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(68, 'Neil Mraz', 'tcasper@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '50DDrUhUpn', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(69, 'Erna Wiza V', 'ardella78@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'YabXb2rv2b', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(70, 'Katherine Cremin', 'tfay@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'V2eWghDRVE', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(71, 'Gudrun Murray', 'barton.brielle@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'wNHdLh6kjI', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(72, 'Gilbert Goodwin', 'hbecker@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'BsUEKocrkk', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(73, 'Tyrique Rodriguez', 'aschinner@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'x5iY3vnhQy', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(74, 'Miguel Douglas', 'garland.schumm@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'CB5rYj4LKX', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(75, 'Lavonne O\'Keefe', 'sheridan85@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Kd7IU23Rk0', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(76, 'Brook Jacobs DDS', 'miracle.luettgen@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'OGyLr6bZgQ', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(77, 'Dr. Urban Lockman', 'zprohaska@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'CNj0bi7m9o', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(78, 'Marjory Lynch', 'lupe99@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'LB08d6R8Sn', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(79, 'Payton Shields', 'destinee.huel@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'NS1G4k4NyT', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(80, 'Stephon Smith', 'angie26@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'u7rVXQ35fV', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(81, 'Mr. Damion Fadel PhD', 'trenton79@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'DLIZIMcBOF', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(82, 'Garnet Walsh', 'blynch@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'QGWDom0Tij', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(83, 'Dasia Emmerich', 'ozella79@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'S1PI6HlApO', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(84, 'Jude Klocko', 'schimmel.kameron@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '3EmCGRbwaz', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(85, 'Skylar Feeney', 'tracy.barrows@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'ZWhik2Q39I', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(86, 'Bryce Kautzer III', 'aurelie68@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '4AuhMYLmY7', NULL, NULL, '2024-06-29 17:15:24', '2024-06-29 17:15:24', ''),
(87, 'Prof. Kelley Hahn DVM', 'lane.rolfson@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'DfFUMNvvNs', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(88, 'Prof. Frank Turner DDS', 'enrique.jakubowski@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'R6DZoCqkHn', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(89, 'Mrs. Audra Fadel PhD', 'doyle.arvilla@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'pUyJHS7OPw', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(90, 'Amie Davis', 'obrekke@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '64F09VVsSz', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(91, 'Miss Allie Thompson IV', 'rudolph55@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'WwOJJTuGyo', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(92, 'Oswaldo Feil', 'dferry@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'DTEJkw9oS9', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(93, 'Kayleigh Breitenberg', 'rempel.laurence@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'xfWX0HP1rl', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(94, 'Alanna Spinka II', 'hammes.jaquan@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'JWjTIuzcwF', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(95, 'Brittany Wiza', 'ihudson@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'idlJ9RESs4', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(96, 'Earl Weimann', 'hmcclure@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'ojDGb1xaSL', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(97, 'Carlo Boyer Jr.', 'hohara@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '7MJxKjUK0Q', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(98, 'Ivy Kub', 'narciso.schroeder@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'HfLdJekpP5', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(99, 'Melany Osinski', 'kian.thiel@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '6NqWHBSYoS', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(100, 'Phyllis Altenwerth', 'obartell@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Go0Dioab2O', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(101, 'Karelle Schamberger', 'anastasia36@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'tIFq8Hs1fp', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(102, 'Stephen Feil', 'alf35@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'K9jb2CsbYX', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(103, 'Tyrell Bogisich', 'noe67@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'n4aGmotM6q', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(104, 'Adriel Toy', 'morar.ariane@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'ZJ6hiRltWu', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(105, 'Ahmed Glover', 'azboncak@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '4ss2ykhwWL', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(106, 'Laury Wisoky', 'pouros.ofelia@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'cWdovuIiGn', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(107, 'Katelin Lebsack', 'ugaylord@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'w18qhtJkSb', NULL, NULL, '2024-06-29 17:15:25', '2024-06-29 17:15:25', ''),
(108, 'Corene Glover', 'muller.mavis@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'dLLUP42pzo', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(109, 'Miss Katheryn Mayer', 'jed.beahan@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'EblInL4uGN', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(110, 'Miss Andreanne Goyette IV', 'qabbott@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, '5XC3asDjdK', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(111, 'Estevan Runolfsson', 'harvey.lance@example.com', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'sKRomr6Iis', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(112, 'Prof. Jacquelyn Schimmel', 'nichole49@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'cB01eDK3Rs', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(113, 'Andreanne O\'Connell', 'shanahan.leslie@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'Zizz7J7InH', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(114, 'Lillian Deckow Sr.', 'sharon64@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'RIa47jGkbI', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(115, 'Prof. Nelda Marks PhD', 'dayna.metz@example.net', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'IbidrfdW9x', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(116, 'Lilliana Boehm', 'qlesch@example.org', '2024-06-29 17:15:21', '$2y$12$zx5gQN3d6YTdPscV4qfQvuqnBny9hfCQNs5dViuqApz7P2kl.nJdW', NULL, NULL, NULL, 'KrrdAabNXM', NULL, NULL, '2024-06-29 17:15:26', '2024-06-29 17:15:26', ''),
(117, 'alsrri', 'alsrri@hotmail.com', NULL, '$2y$12$zzsc2IeUy2OnDUxLd3LW..M5i7nuZlAqXjWOYYleu0CEvb6z7NelK', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-24 07:50:04', '2024-07-24 07:50:04', ''),
(118, 'sa', 'sa@gmail.com', NULL, '$2y$12$8/1apn0MvzFRcIK5s42ZT.FIUR2Bpz.0ZYps1sow.b8ha4RhuvvMa', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-24 07:56:34', '2024-07-24 07:56:34', ''),
(119, 'uqu', 'uqu@gmail.com', NULL, '$2y$12$NSovoS0YKfYIYoGVAfy5Deop1d4eRE3Xh2GVRJ9vLwxXlC4zMb.Na', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-24 08:52:35', '2024-07-24 08:52:35', ''),
(120, 'ss', 'ss@gmail.com', NULL, '$2y$12$rCalgTP4jvd09sNLRds4H.GHjnrhvh5EK/225oHwIPCGQ62vyNS6m', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-24 16:57:05', '2024-07-24 16:57:05', ''),
(121, 'uqu', 's.uqu@hotmail.com', NULL, '$2y$12$fphJCcZCF6dwEL9GS5UI2.Fplu1zmZfflUnPIAeZP.W52p86A5UuS', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-28 04:53:50', '2024-07-28 04:53:50', ''),
(122, 'uquu', 'uquu@gmail.com', NULL, '$2y$12$b7.nZ8TrTWcg648w2RhhkuOSQds8meIWwPL6qMJs8WxpqKdRK0xLK', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-28 08:20:56', '2024-07-28 08:20:56', ''),
(123, 'ashraf', 'uqu@yourdomain.com', NULL, '$2y$12$YBqtRKcps.zH0yy8Lk6DhuGp5qwVFw3pFpeXolOI4WAOmPHEURG36', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-28 08:38:10', '2024-07-28 08:38:10', ''),
(125, 'admin', 'admin@gmail.com', NULL, '$2y$12$ZiDh/ELdp8WOYv/RoVJgcufVZuhz5gDAK0fZSVOH5ulh9hwoso446', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-28 09:32:23', '2024-07-28 09:32:23', ''),
(126, 'ss', 'hm@gmail.com', NULL, 'hm@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(127, 'hmm@gmail.com', 'hmm@gmail.com', NULL, '$2y$12$QBuzCqOvglEzmypCB7jOUup5LKkovaT6hpj2ObYF.zV46TvY/8IBK', NULL, NULL, NULL, NULL, NULL, NULL, '2024-07-30 11:57:46', '2024-07-30 11:57:46', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_prodcut_id_foreign` (`prodcut_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_user_id_foreign` (`user_id`);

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
-- Indexes for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orderdetails_product_id_foreign` (`product_id`),
  ADD KEY `orderdetails_order_id_foreign` (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pos`
--
ALTER TABLE `pos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `productphotos`
--
ALTER TABLE `productphotos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `productphotos_product_id_foreign` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `teams_user_id_index` (`user_id`);

--
-- Indexes for table `team_invitations`
--
ALTER TABLE `team_invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_invitations_team_id_email_unique` (`team_id`,`email`);

--
-- Indexes for table `team_user`
--
ALTER TABLE `team_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `team_user_team_id_user_id_unique` (`team_id`,`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=817;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `orderdetails`
--
ALTER TABLE `orderdetails`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pos`
--
ALTER TABLE `pos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `productphotos`
--
ALTER TABLE `productphotos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `team_invitations`
--
ALTER TABLE `team_invitations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `team_user`
--
ALTER TABLE `team_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_prodcut_id_foreign` FOREIGN KEY (`prodcut_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `orderdetails`
--
ALTER TABLE `orderdetails`
  ADD CONSTRAINT `orderdetails_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orderdetails_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `productphotos`
--
ALTER TABLE `productphotos`
  ADD CONSTRAINT `productphotos_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `team_invitations`
--
ALTER TABLE `team_invitations`
  ADD CONSTRAINT `team_invitations_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
