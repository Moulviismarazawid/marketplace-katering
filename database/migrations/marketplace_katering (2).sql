-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 05 Mar 2026 pada 04.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `marketplace_katering`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `target_type` varchar(80) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `actor_id`, `action`, `target_type`, `target_id`, `meta`, `created_at`, `updated_at`) VALUES
(1, 2, 'payment.submitted', 'Payment', 1, '{\"invoice_no\":\"INV-20260305-0002\"}', '2026-03-05 02:46:29', '2026-03-05 02:46:29'),
(2, 5, 'payment.approved', 'Payment', 1, '{\"invoice_no\":\"INV-20260305-0002\"}', '2026-03-05 02:46:50', '2026-03-05 02:46:50'),
(3, 2, 'payment.submitted', 'Payment', 2, '{\"invoice_no\":\"INV-20260305-0003\"}', '2026-03-05 02:58:07', '2026-03-05 02:58:07'),
(4, 2, 'payment.submitted', 'Payment', 3, '{\"invoice_no\":\"INV-20260305-0003\"}', '2026-03-05 02:58:20', '2026-03-05 02:58:20'),
(5, 5, 'payment.approved', 'Payment', 3, '{\"invoice_no\":\"INV-20260305-0003\"}', '2026-03-05 02:59:07', '2026-03-05 02:59:07'),
(6, 5, 'payment.approved', 'Payment', 2, '{\"invoice_no\":\"INV-20260305-0003\"}', '2026-03-05 02:59:08', '2026-03-05 02:59:08'),
(7, 3, 'banner.created', 'Banner', 1, '{\"title\":\"Banner\"}', '2026-03-05 03:27:08', '2026-03-05 03:27:08'),
(8, 3, 'banner.created', 'Banner', 2, '{\"title\":\"P\"}', '2026-03-05 03:27:40', '2026-03-05 03:27:40'),
(9, 3, 'merchant.approved', 'Merchant', 1, '{\"company_name\":\"Katering Nusantara\"}', '2026-03-05 03:27:53', '2026-03-05 03:27:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `image_path`, `link_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Banner', NULL, 'banners/iv5LHN1oAkPdqeQk3x1tssT4QsqRwhtXocy3k5bT.jpg', NULL, 1, 1, '2026-03-05 03:27:08', '2026-03-05 03:27:08'),
(2, 'P', 'Promo', 'banners/9rGjvo2e1ISQrEsDTfIu4bPs7wOMi99mB3qc7W2o.jpg', NULL, 1, 2, '2026-03-05 03:27:40', '2026-03-05 03:27:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `office_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `pic_name` varchar(120) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `office_name`, `address`, `city`, `phone`, `pic_name`, `created_at`, `updated_at`) VALUES
(1, 2, 'PT Kantor Sejahtera', 'Jl. Kantor No. 2', 'Bandar Lampung', '0899999999', 'Budi', '2026-03-05 02:36:28', '2026-03-05 02:36:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(32) NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `issued_at` datetime NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'unpaid',
  `paid_at` timestamp NULL DEFAULT NULL,
  `paid_method` varchar(30) DEFAULT NULL,
  `paid_reference` varchar(100) DEFAULT NULL,
  `subtotal` bigint(20) UNSIGNED NOT NULL,
  `total` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `invoices`
--

INSERT INTO `invoices` (`id`, `invoice_no`, `order_id`, `issued_at`, `due_date`, `status`, `paid_at`, `paid_method`, `paid_reference`, `subtotal`, `total`, `created_at`, `updated_at`) VALUES
(1, 'INV-20260305-0001', 1, '2026-03-05 09:42:06', NULL, 'unpaid', NULL, NULL, NULL, 110000, 110000, '2026-03-05 02:42:06', '2026-03-05 02:42:06'),
(2, 'INV-20260305-0002', 2, '2026-03-05 09:46:16', NULL, 'paid', NULL, NULL, NULL, 55000, 55000, '2026-03-05 02:46:16', '2026-03-05 02:46:50'),
(3, 'INV-20260305-0003', 3, '2026-03-05 09:57:50', NULL, 'paid', NULL, NULL, NULL, 220000, 220000, '2026-03-05 02:57:50', '2026-03-05 02:59:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `marketplace_settings`
--

CREATE TABLE `marketplace_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `marketplace_settings`
--

INSERT INTO `marketplace_settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'fee_percent', '12', '2026-03-05 02:36:27', '2026-03-05 02:36:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_items`
--

CREATE TABLE `menu_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `merchant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `price` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu_items`
--

INSERT INTO `menu_items` (`id`, `merchant_id`, `name`, `description`, `photo_path`, `price`, `category`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Paket Ayam Geprek', 'Nasi + ayam geprek + sambal + lalap', 'menu/7NLXwoz14zlexQEB52OX95KOmncmyRcf2242Isqt.jpg', 18000, 'nasi', 1, '2026-03-05 02:36:27', '2026-03-05 02:42:37'),
(3, 1, 'Paket Vegetarian', 'Nasi merah + tumis sayur + tahu/tempe', 'menu/zV63ECk6h7MzXBnUwst1KEQQCoazskwiDCsP9v18.jpg', 20000, 'vegetarian', 1, '2026-03-05 02:36:27', '2026-03-05 02:43:00'),
(4, 2, 'Nasi Rendang Special', 'Rendang daging sapi khas Minang dengan rempah pilihan', 'menu/gb4lT5O2gj0AW6gnXVVHsz0ND7OtN7uYuShHrynZ.jpg', 35000, 'nasi', 1, '2026-03-05 02:36:28', '2026-03-05 02:39:55'),
(5, 2, 'Nasi Diet Box', 'Menu diet sehat dengan ayam panggang dan sayuran', 'menu/RoGwydMDdAezNjnqf0qeBH8jiggIcCNrRKRojEw4.jpg', 28000, 'diet', 1, '2026-03-05 02:36:28', '2026-03-05 02:40:06'),
(6, 3, 'Mie Goreng Seafood', 'Mie goreng dengan topping seafood segar', 'menu/1eii0V9jIRugy3Dvnv8ZutuTSIKto8hbYmqAHLz1.jpg', 30000, 'mie', 1, '2026-03-05 02:36:28', '2026-03-05 02:38:56'),
(7, 3, 'Vegetarian Bowl', 'Menu vegetarian dengan sayuran organik', 'menu/y1Kro6ipXK6TF57xg9fZvbsbsYo08cli96xYoSil.jpg', 25000, 'vegetarian', 1, '2026-03-05 02:36:28', '2026-03-05 02:39:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchants`
--

CREATE TABLE `merchants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `rating_avg` decimal(3,2) NOT NULL DEFAULT 0.00,
  `rating_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `suspend_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `merchants`
--

INSERT INTO `merchants` (`id`, `user_id`, `company_name`, `address`, `city`, `phone`, `description`, `rating_avg`, `rating_count`, `is_active`, `approved_at`, `approved_by`, `suspended_at`, `suspend_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 'Katering Nusantara', 'Jl. Contoh No. 1', 'Bandar Lampung', '08123456789', 'Katering harian untuk kantor.', 0.00, 0, 1, '2026-03-05 03:27:53', 3, NULL, NULL, '2026-03-05 02:36:27', '2026-03-05 03:27:53'),
(2, 4, 'Resto Tapis Rasa', 'Jl. Pagar Alam No. 45, Bandar Lampung', 'Bandar Lampung', '0721-123456', 'Restoran和家庭料理 dengan menu Nusantara Authentic', 0.00, 0, 1, '2026-03-05 02:36:28', 3, NULL, NULL, '2026-03-05 02:36:28', '2026-03-05 02:36:28'),
(3, 5, 'Dapur Krakatau', 'Jl. Zainal Abidin Pagaralam, Bandar Lampung', 'Bandar Lampung', '0721-789012', 'Katering家庭 with modern twist', 0.00, 0, 1, '2026-03-05 02:36:28', 3, NULL, NULL, '2026-03-05 02:36:28', '2026-03-05 02:36:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `merchant_promos`
--

CREATE TABLE `merchant_promos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `merchant_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(120) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'percent',
  `value` int(10) UNSIGNED NOT NULL,
  `min_subtotal` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_04_153225_create_merchants_table', 1),
(5, '2026_03_04_153226_create_customers_table', 1),
(6, '2026_03_04_153227_create_menu_items_table', 1),
(7, '2026_03_04_153228_create_orders_table', 1),
(8, '2026_03_04_153229_create_order_items_table', 1),
(9, '2026_03_04_153230_create_invoices_table', 1),
(10, '2026_03_04_171204_add_approval_fields_to_merchants_table', 1),
(11, '2026_03_04_171310_add_payment_fields_to_invoices_table', 1),
(12, '2026_03_04_171350_create_payments_table', 1),
(13, '2026_03_04_171411_create_banners_table', 1),
(14, '2026_03_04_171435_create_audit_logs_table', 1),
(15, '2026_03_04_175315_create_merchant_promos_table', 1),
(16, '2026_03_04_175359_add_discount_to_orders_table', 1),
(17, '2026_03_04_175429_add_rating_fields_to_merchants_table', 1),
(18, '2026_03_05_000001_create_marketplace_settings_table', 1),
(19, '2026_03_05_000002_add_fee_fields_to_orders_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(32) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `merchant_id` bigint(20) UNSIGNED NOT NULL,
  `delivery_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `subtotal` bigint(20) UNSIGNED NOT NULL,
  `service_fee` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `discount` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `fee_amount` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `net_income` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `total` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `order_no`, `customer_id`, `merchant_id`, `delivery_date`, `notes`, `status`, `subtotal`, `service_fee`, `discount`, `fee_amount`, `net_income`, `total`, `created_at`, `updated_at`) VALUES
(1, 'ORD-20260305-0001', 1, 3, '2026-03-05', NULL, 'completed', 110000, 0, 0, 13200, 96800, 110000, '2026-03-05 02:42:06', '2026-03-05 02:45:09'),
(2, 'ORD-20260305-0002', 1, 3, '2026-03-05', NULL, 'completed', 55000, 0, 0, 6600, 48400, 55000, '2026-03-05 02:46:16', '2026-03-05 02:47:13'),
(3, 'ORD-20260305-0003', 1, 3, '2026-03-05', NULL, 'completed', 220000, 0, 0, 26400, 193600, 220000, '2026-03-05 02:57:50', '2026-03-05 02:59:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `menu_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `menu_name_snapshot` varchar(150) NOT NULL,
  `price_snapshot` bigint(20) UNSIGNED NOT NULL,
  `qty` int(10) UNSIGNED NOT NULL,
  `line_total` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `menu_name_snapshot`, `price_snapshot`, `qty`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 'Mie Goreng Seafood', 30000, 2, 60000, '2026-03-05 02:42:06', '2026-03-05 02:42:06'),
(2, 1, 7, 'Vegetarian Bowl', 25000, 2, 50000, '2026-03-05 02:42:06', '2026-03-05 02:42:06'),
(3, 2, 6, 'Mie Goreng Seafood', 30000, 1, 30000, '2026-03-05 02:46:16', '2026-03-05 02:46:16'),
(4, 2, 7, 'Vegetarian Bowl', 25000, 1, 25000, '2026-03-05 02:46:16', '2026-03-05 02:46:16'),
(5, 3, 6, 'Mie Goreng Seafood', 30000, 4, 120000, '2026-03-05 02:57:50', '2026-03-05 02:57:50'),
(6, 3, 7, 'Vegetarian Bowl', 25000, 4, 100000, '2026-03-05 02:57:50', '2026-03-05 02:57:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `merchant_id` bigint(20) UNSIGNED NOT NULL,
  `method` varchar(30) NOT NULL DEFAULT 'transfer',
  `amount` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'submitted',
  `proof_path` varchar(255) DEFAULT NULL,
  `payer_name` varchar(120) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reject_reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `invoice_id`, `customer_id`, `merchant_id`, `method`, `amount`, `status`, `proof_path`, `payer_name`, `reference`, `submitted_at`, `verified_at`, `verified_by`, `reject_reason`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 3, 'transfer', 55000, 'approved', 'payments/2Upf0ArMuj2iEAPe9K0cdhbj2DMXV1EIdD8UNxpM.png', NULL, NULL, '2026-03-05 02:46:29', '2026-03-05 02:46:50', 5, NULL, '2026-03-05 02:46:29', '2026-03-05 02:46:50'),
(2, 3, 1, 3, 'transfer', 220000, 'approved', 'payments/zKmNO9f7CsRZuigcaFlJbYXrf6T7EvS4CA8ZalR1.jpg', NULL, NULL, '2026-03-05 02:58:07', '2026-03-05 02:59:08', 5, NULL, '2026-03-05 02:58:07', '2026-03-05 02:59:08'),
(3, 3, 1, 3, 'transfer', 220000, 'approved', 'payments/enNBv5CbQK1aUbQFpgRw0WXWov17udRoGzQD5viM.png', NULL, NULL, '2026-03-05 02:58:20', '2026-03-05 02:59:07', 5, NULL, '2026-03-05 02:58:20', '2026-03-05 02:59:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('A2hlWBSM4n8dOf50LXON0vIv0GvADJSLrBeAYAIO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiZHQzbGNlVnQwbkwyeTZqcENodFBETklaR0swZk1QNzZ2Z2FZVFZrRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1772678487),
('Mi1bP1FTvKg7Zgdq1C3V7j1vHScDDghOUEkbZjf2', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZEdxWlNibG5YbFhPc09NSFZVRUs3enVBRFQ2V3Y2OERQbHAyRlhheCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9pbnZvaWNlcyI7czo1OiJyb3V0ZSI7czoyMzoiY3VzdG9tZXIuaW52b2ljZXMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1772681038),
('O5a834Bsmj0i4F28OFWCbP1CxbsFpQ8P7UPF9Oft', 2, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Mobile Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRkJxcXRiWjBiSVhkalhKRzEyNFZOWk95ZFhOZVQybmdIaVdjYU83QSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9pbnZvaWNlcy8zIjtzOjU6InJvdXRlIjtzOjIyOiJjdXN0b21lci5pbnZvaWNlcy5zaG93Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1772681410),
('s57sj4Z4k7iPwJ43x0DvOCfJNy58IbMdp8FyQ5Ie', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOHo3Tkc4RnZRZnd3VkY5RzJEdGRwZFZUT09YRVpnVFVTQmJJRW93TyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tZXJjaGFudC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTg6Im1lcmNoYW50LmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7fQ==', 1772680719);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Merchant Demo', 'merchant@demo.test', NULL, '$2y$12$KENOT/jL993kv/D8y/SAOecPHL0b8n7n09ko7ejMJxi.971nll4PG', 'merchant', 'xZ7A3znqrRBuWQ4FvHO7rceqPKVxTum5JqSXknUxKYAM9pr4EmkWbWpD0ZwM', '2026-03-05 02:36:27', '2026-03-05 02:36:27'),
(2, 'Customer Demo', 'customer@demo.test', NULL, '$2y$12$40pZbsL0Gpp9.oLo8JHGGupl74G3iI9mOzpZJPsUc2XbUwb/w6hv6', 'customer', 'giqc2BpW1EV68pujNmj3Wc7Bjcn1BpDZEMS01bA6ukvyhPtfR0iBLJb9yzju', '2026-03-05 02:36:28', '2026-03-05 02:36:28'),
(3, 'Super Admin', 'superadmin@demo.test', NULL, '$2y$12$.HRWDv2sZvoef/mRJxmN/O/LddstRYVlptAgZ0pPK5GtSFkftF9sC', 'super_admin', NULL, '2026-03-05 02:36:28', '2026-03-05 02:36:28'),
(4, 'Resto Tapis Rasa', 'tapis@demo.test', NULL, '$2y$12$ze/4DuXY5XSpierlB9PC8.4FcddBw57UcOl.3hdL5hwmxowukEv2W', 'merchant', NULL, '2026-03-05 02:36:28', '2026-03-05 02:36:28'),
(5, 'Dapur Krakatau', 'krakatau@demo.test', NULL, '$2y$12$TTKiHONS8Uy82nmLMXGUQ.WBKX7/yVQz1W2on1ElHGOlIbSFRZd8O', 'merchant', NULL, '2026-03-05 02:36:28', '2026-03-05 02:36:28');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_logs_actor_id_foreign` (`actor_id`),
  ADD KEY `audit_logs_action_target_type_target_id_index` (`action`,`target_type`,`target_id`);

--
-- Indeks untuk tabel `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banners_is_active_sort_order_index` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_user_id_foreign` (`user_id`),
  ADD KEY `customers_city_index` (`city`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_no_unique` (`invoice_no`),
  ADD KEY `invoices_order_id_foreign` (`order_id`),
  ADD KEY `invoices_status_index` (`status`),
  ADD KEY `invoices_status_paid_at_index` (`status`,`paid_at`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `marketplace_settings`
--
ALTER TABLE `marketplace_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `marketplace_settings_key_unique` (`key`);

--
-- Indeks untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_items_merchant_id_is_active_index` (`merchant_id`,`is_active`),
  ADD KEY `menu_items_category_index` (`category`);

--
-- Indeks untuk tabel `merchants`
--
ALTER TABLE `merchants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchants_user_id_foreign` (`user_id`),
  ADD KEY `merchants_city_is_active_index` (`city`,`is_active`),
  ADD KEY `merchants_approved_by_foreign` (`approved_by`),
  ADD KEY `merchants_is_active_approved_at_suspended_at_index` (`is_active`,`approved_at`,`suspended_at`);

--
-- Indeks untuk tabel `merchant_promos`
--
ALTER TABLE `merchant_promos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `merchant_promos_merchant_id_is_active_index` (`merchant_id`,`is_active`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_no_unique` (`order_no`),
  ADD KEY `orders_merchant_id_status_index` (`merchant_id`,`status`),
  ADD KEY `orders_customer_id_created_at_index` (`customer_id`,`created_at`),
  ADD KEY `orders_delivery_date_index` (`delivery_date`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_menu_item_id_foreign` (`menu_item_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_verified_by_foreign` (`verified_by`),
  ADD KEY `payments_invoice_id_status_index` (`invoice_id`,`status`),
  ADD KEY `payments_merchant_id_status_index` (`merchant_id`,`status`),
  ADD KEY `payments_customer_id_status_index` (`customer_id`,`status`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `marketplace_settings`
--
ALTER TABLE `marketplace_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `merchants`
--
ALTER TABLE `merchants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `merchant_promos`
--
ALTER TABLE `merchant_promos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `menu_items`
--
ALTER TABLE `menu_items`
  ADD CONSTRAINT `menu_items_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `merchants`
--
ALTER TABLE `merchants`
  ADD CONSTRAINT `merchants_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `merchants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `merchant_promos`
--
ALTER TABLE `merchant_promos`
  ADD CONSTRAINT `merchant_promos_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_menu_item_id_foreign` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_merchant_id_foreign` FOREIGN KEY (`merchant_id`) REFERENCES `merchants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
