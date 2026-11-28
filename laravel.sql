-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 28, 2026 at 10:45 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title_highlight` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `offer_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regular_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `btn_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg_color` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'slide-bg-dark',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `date` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `title_highlight`, `subtitle`, `badge`, `offer_price`, `regular_price`, `discount_tag`, `btn_text`, `btn_url`, `image`, `bg_color`, `status`, `sort_order`, `date`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Ultra 9 Max Smartwatch', '৭টি স্ট্র্যাপ সহ মেগা কম্বো!', '২.২ ইঞ্চি এইচডি AMOLED ডিসপ্লে, ব্লুটুথ কলিং ও দীর্ঘ ব্যাটারি ব্যাকআপ। ৫০% ছাড়ে সীমিত স্টক!', 'মেগা উইকলি ডিল', '৳ ১,৬৯০', '৳ ৩,২০০', '৫০% ছাড়', 'অফারটি দেখুন', '/landingpage/jeans', 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=500&auto=format&fit=crop&q=80', 'slide-bg-dark', 1, 1, '2026-11-28 04:37:20', NULL, NULL, '2026-11-28 04:37:20', '2026-11-28 04:37:20'),
(3, 'ANC নয়েজ ক্যানসেলিং', 'Pro Wireless Earbuds', 'ডিপ বেস, গেমিং লো-লেটেন্সি মোড এবং ৪০ ঘণ্টা পর্যন্ত টোটাল ব্যাটারি লাইফ।', 'অরিজিনাল সাউন্ড', '৳ ১,২৯০', '৳ ২,৪০০', '৪৫% ছাড়', 'এখনই কিনুন', '#', 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=500&auto=format&fit=crop&q=80', 'slide-bg-emerald', 1, 3, '2026-11-28 04:37:20', NULL, NULL, '2026-11-28 04:37:20', '2026-11-28 04:37:20'),
(4, 'dafsd', 'dasd', 'asdasd', NULL, NULL, NULL, NULL, 'অফারটি দেখুন', '/landingpage/jeans', 'banner_1795862649_6b0ab079913a1.jpg', 'slide-bg-dark', 1, 1, '2026-11-28 04:44:09', 3, NULL, '2026-11-28 04:44:09', '2026-11-28 04:44:09');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'আমি কীভাবে সঠিক সাইজ নিশ্চিত হব?', 'আমাদের সাইজ আন্তর্জাতিক মান অনুযায়ী তৈরি। আপনার রেগুলার কোমরের ইঞ্চি সাইজ অনুযায়ী অর্ডার করুন (২৮ থেকে ৩৮ পর্যন্ত)। সাইজ চার্ট থেকেও মেপে নিতে পারেন।', 1, '2026-11-20 04:13:07', '2026-11-20 04:13:07'),
(2, 'ডেলিভারির সময় চেক করে টাকা দেওয়া যাবে কি?', 'হ্যাঁ, সম্পূর্ণ ক্যাশ অন ডেলিভারি। ডেলিভারি ম্যানের সামনে পণ্য দেখে নিশ্চিত হয়ে মূল্য পরিশোধ করবেন।', 2, '2026-11-20 04:13:07', '2026-11-20 04:13:07'),
(3, 'সাইজ না মিললে এক্সচেঞ্জ করার সুযোগ আছে কি?', 'অবশ্যই! পণ্য পাওয়ার পর যদি সাইজে সমস্যা হয়, আমাদের হটলাইনে জানালে দ্রুত ফ্রি সাইজ এক্সচেঞ্জ সুবিধা দেওয়া হবে।', 3, '2026-11-20 04:13:07', '2026-11-20 04:13:07'),
(4, 'ডেলিভারি পেতে কতদিন সময় লাগবে?', 'ঢাকার ভিতরে ২৪ থেকে ৪৮ ঘণ্টার মধ্যে এবং ঢাকার বাইরে ২ থেকে ৩ কার্যদিবসের মধ্যে হোম ডেলিভারি পৌঁছে যাবে।', 4, '2026-11-20 04:13:07', '2026-11-20 04:13:07');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(5, '2026_11_14_101819_create_org_setups_table', 2),
(6, '2026_11_20_161000_create_landing_products_tables', 3),
(7, '2026_11_20_161100_create_orders_tables', 3),
(8, '2026_11_20_170000_add_product_id_to_orders_table', 4),
(9, '2026_11_28_154000_create_product_types_table', 5),
(10, '2026_11_28_155000_create_product_categories_table', 6),
(11, '2026_11_28_160000_create_product_sub_categories_table', 7),
(12, '2026_11_28_160100_create_product_colors_table', 7),
(13, '2026_11_28_160200_create_sizes_table', 7),
(14, '2026_11_28_163500_create_banners_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_zone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inside_dhaka',
  `delivery_charge` decimal(8,2) NOT NULL DEFAULT '60.00',
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `package_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `note` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `product_id`, `order_number`, `customer_name`, `customer_phone`, `delivery_address`, `delivery_zone`, `delivery_charge`, `subtotal`, `discount`, `total_amount`, `package_name`, `status`, `note`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, NULL, 'DC-1084', 'রাহেলা বেগম', '01811234501', 'বাসা ১২, রোড ৩, ধানমন্ডি, ঢাকা', 'inside_dhaka', 60.00, 1850.00, 0.00, 1910.00, '১ পিস জিন্স প্যান্ট', 'pending', NULL, NULL, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(2, NULL, 'DC-1083', 'তানভীর আহমেদ', '01711234567', 'বাড়ি ৪৫, আগ্রাবাদ, চট্টগ্রাম', 'outside_dhaka', 0.00, 4950.00, 0.00, 4950.00, '৩ পিস আল্টিমেট কম্বো', 'shipped', NULL, NULL, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(3, NULL, 'DC-1082', 'সাবরিনা ইসলাম', '01611567890', 'উপশহর, রাজশাহী', 'outside_dhaka', 0.00, 3500.00, 0.00, 3500.00, '২ পিস সেভার কম্বো', 'delivered', NULL, NULL, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(4, NULL, 'DC-1088', 'adasd', '01929399200', 'asdasdasdasd', 'inside_dhaka', 60.00, 1850.00, 0.00, 1910.00, '১ পিস জিন্স প্যান্ট', 'pending', 'asd', '127.0.0.1', '2026-11-20 04:40:01', '2026-11-20 04:40:01');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_name`, `size`, `color`, `quantity`, `unit_price`, `created_at`, `updated_at`) VALUES
(1, 1, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '৩২', 'জেট ব্ল্যাক', 1, 1850.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(2, 2, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '৩৪', 'ডিপ ইন্ডিগো ব্লু', 1, 1650.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(3, 2, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '৩৪', 'জেট ব্ল্যাক', 1, 1650.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(4, 2, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '৩৪', 'চারকোল গ্রে', 1, 1650.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(5, 3, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '২৮', 'লাইট স্কাই ব্লু', 1, 1750.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(6, 3, '৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '২৮', 'জেট ব্ল্যাক', 1, 1750.00, '2026-11-20 04:39:19', '2026-11-20 04:39:19'),
(7, 4, 'প্রিমিয়াম এক্সপোর্ট কোয়ালিটি ৪-ওয়ে সুপার স্ট্রেচেবল ডেনিম জিন্স', '৩০', 'ফেব্রিক ও সেলাই ফিনিশিং', 1, 1850.00, '2026-11-20 04:40:01', '2026-11-20 04:40:01');

-- --------------------------------------------------------

--
-- Table structure for table `org_setups`
--

CREATE TABLE `org_setups` (
  `id` bigint UNSIGNED NOT NULL,
  `org_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `org_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_favicon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_description` text COLLATE utf8mb4_unicode_ci,
  `org_meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_meta_description` text COLLATE utf8mb4_unicode_ci,
  `org_meta_keywords` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_timezone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_date_format` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_time_format` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_symbol` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_decimal_places` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_symbol_position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `org_currency_symbol_decimal_places` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `org_setups`
--

INSERT INTO `org_setups` (`id`, `org_name`, `org_address`, `org_phone`, `org_email`, `org_logo`, `org_favicon`, `org_description`, `org_meta_title`, `org_meta_description`, `org_meta_keywords`, `org_timezone`, `org_date_format`, `org_time_format`, `org_currency_symbol`, `org_currency_code`, `org_currency_position`, `org_currency_decimal_places`, `org_currency_symbol_position`, `org_currency_symbol_decimal_places`, `created_at`, `updated_at`) VALUES
(1, 'Ishita-mart', 'ashulia,savar,dhaka', '01929399200', 'dcprottoy@gmail.com', 'uploads/org/logo_1794653146_6af83bda111b2.jpg', NULL, 'asdasdasd', NULL, NULL, NULL, 'Asia/Dhaka', 'd-m-Y', '12', '৳', 'BDT', 'left', '2', 'before', '2', '2026-11-14 04:45:03', '2026-11-21 22:19:10');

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '৪০% মেগা ছাড়',
  `original_price` decimal(10,2) NOT NULL DEFAULT '2500.00',
  `sale_price` decimal(10,2) NOT NULL DEFAULT '1850.00',
  `rating` decimal(2,1) NOT NULL DEFAULT '4.9',
  `reviews_count` int NOT NULL DEFAULT '2350',
  `stock_percentage` int NOT NULL DEFAULT '74',
  `timer_hours` int NOT NULL DEFAULT '6',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `product_type_id` bigint UNSIGNED NOT NULL,
  `name_eng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_bang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `product_type_id`, `name_eng`, `name_bang`, `created_by`, `updated_by`, `date`, `created_at`, `updated_at`) VALUES
(2, 3, 'pant', 'প্যান্ট', 3, 3, '2026-11-28 04:09:33', '2026-11-28 04:09:33', '2026-11-28 04:09:33'),
(3, 7, 'Men Fashion', 'পুরুষদের ফ্যাশন', 1, 1, '2026-11-28 04:11:18', '2026-11-28 04:11:18', '2026-11-28 04:11:18');

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE `product_colors` (
  `id` bigint UNSIGNED NOT NULL,
  `name_eng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_bang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `name_eng`, `name_bang`, `color_code`, `created_by`, `updated_by`, `date`, `created_at`, `updated_at`) VALUES
(1, 'Royal Blue', 'রয়্যাল', '#4169E1', 1, 3, '2026-11-28 04:25:45', '2026-11-28 04:05:03', '2026-11-28 04:25:45');

-- --------------------------------------------------------

--
-- Table structure for table `product_combos`
--

CREATE TABLE `product_combos` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `package_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `original_price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) NOT NULL,
  `badge` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gift_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_free_delivery` tinyint(1) NOT NULL DEFAULT '0',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_features`
--

CREATE TABLE `product_features` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'fas fa-check-circle',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `color_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumb_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_sub_categories`
--

CREATE TABLE `product_sub_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `product_type_id` bigint UNSIGNED NOT NULL,
  `product_category_id` bigint UNSIGNED NOT NULL,
  `name_eng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_bang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_sub_categories`
--

INSERT INTO `product_sub_categories` (`id`, `product_type_id`, `product_category_id`, `name_eng`, `name_bang`, `created_by`, `updated_by`, `date`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 'Iron Machine', 'ঠ্যত্যি', 3, 3, '2026-11-28 04:10:03', '2026-11-28 04:10:03', '2026-11-28 04:10:03'),
(2, 7, 3, 'Polo T-Shirt', 'পোলো টি-শার্ট', 1, 1, '2026-11-28 04:11:18', '2026-11-28 04:11:18', '2026-11-28 04:11:18');

-- --------------------------------------------------------

--
-- Table structure for table `product_types`
--

CREATE TABLE `product_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name_eng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_bang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_types`
--

INSERT INTO `product_types` (`id`, `name_eng`, `name_bang`, `created_by`, `updated_by`, `date`, `created_at`, `updated_at`) VALUES
(1, 'Stretch Denim Jeans', 'স্ট্রেচ ডেনিম জিন্স', 1, 1, '2026-11-28 03:41:31', '2026-11-28 03:41:31', '2026-11-28 03:41:31'),
(2, 'Stretch Denim Jeans', 'স্ট্রেচ ডেনিম জিন্স', 1, 1, '2026-11-28 03:43:09', '2026-11-28 03:43:09', '2026-11-28 03:43:09'),
(3, 'Man', 'পুরুষ', 3, 3, '2026-11-28 03:43:45', '2026-11-28 03:43:45', '2026-11-28 03:43:45'),
(4, 'Women', 'মহিলা', 3, 3, '2026-11-28 03:44:19', '2026-11-28 03:44:19', '2026-11-28 03:44:19'),
(7, 'Clothing', 'পোশাক', 1, 1, '2026-11-28 04:11:18', '2026-11-28 04:11:18', '2026-11-28 04:11:18');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint NOT NULL DEFAULT '5',
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('oVnYM45pVH0mRJD7k9X8ZwmVF5ObhN2vfiXJjn46', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'eyJfdG9rZW4iOiJ5RDRZckJFNjBnRWVMaVZNSWNoUzdmUWd6OWVPcE5teWVLWW5hQkNJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvcHJvZHVjdHMiLCJyb3V0ZSI6ImFkbWluLnByb2R1Y3RzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjozLCJwYXNzd29yZF9oYXNoX3dlYiI6IjhmYWEyZjA4NWM2MWJkY2MwYmI3N2IyM2I3N2QxOGY5N2VkMGJiM2UyZTgyNTU5OWI0Nzg3MjNhZDJiYTQ0ODMifQ==', 1795862694);

-- --------------------------------------------------------

--
-- Table structure for table `sizes`
--

CREATE TABLE `sizes` (
  `id` bigint UNSIGNED NOT NULL,
  `name_eng` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_bang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upper` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sizes`
--

INSERT INTO `sizes` (`id`, `name_eng`, `name_bang`, `label`, `upper`, `created_by`, `updated_by`, `date`, `created_at`, `updated_at`) VALUES
(1, 'Extra Large', 'এক্সট্রা লার্জ', 'XL', 'TOP', 1, 1, '2026-11-28 04:05:03', '2026-11-28 04:05:03', '2026-11-28 04:05:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@denimcraftbd.com', '2026-11-28 03:24:11', '$2y$12$8muLPnBC5LQ15yPYRVr1U.hlKIh8pArvXc4aydwEVWz8mKtsausY6', NULL, '2026-11-28 03:24:11', '2026-11-28 03:24:11'),
(2, 'Order Manager', 'manager@denimcraftbd.com', '2026-11-28 03:24:11', '$2y$12$rmuMCEjEEqyeuB78dgZ8W.g7pmGqZLSG8alpeUy7bgndLAk3lm3UO', NULL, '2026-11-28 03:24:11', '2026-11-28 03:24:11'),
(3, 'Abdur Rahman', 'admin@gmail.com', NULL, '$2y$12$F4jymdBY35/tZN9/i5YkyuQiECW0omE6DxvUxzDt/7/cI1jg9LWuq', NULL, '2026-11-28 03:32:27', '2026-11-28 03:32:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `banners_created_by_foreign` (`created_by`),
  ADD KEY `banners_updated_by_foreign` (`updated_by`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`),
  ADD KEY `orders_product_id_foreign` (`product_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`);

--
-- Indexes for table `org_setups`
--
ALTER TABLE `org_setups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_categories_product_type_id_foreign` (`product_type_id`),
  ADD KEY `product_categories_created_by_foreign` (`created_by`),
  ADD KEY `product_categories_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_colors_created_by_foreign` (`created_by`),
  ADD KEY `product_colors_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `product_combos`
--
ALTER TABLE `product_combos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_combos_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_features`
--
ALTER TABLE `product_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_features_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_sub_categories`
--
ALTER TABLE `product_sub_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_sub_categories_product_type_id_foreign` (`product_type_id`),
  ADD KEY `product_sub_categories_product_category_id_foreign` (`product_category_id`),
  ADD KEY `product_sub_categories_created_by_foreign` (`created_by`),
  ADD KEY `product_sub_categories_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `product_types`
--
ALTER TABLE `product_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_types_created_by_foreign` (`created_by`),
  ADD KEY `product_types_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sizes`
--
ALTER TABLE `sizes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sizes_created_by_foreign` (`created_by`),
  ADD KEY `sizes_updated_by_foreign` (`updated_by`);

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
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `org_setups`
--
ALTER TABLE `org_setups`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_combos`
--
ALTER TABLE `product_combos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_features`
--
ALTER TABLE `product_features`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `product_sub_categories`
--
ALTER TABLE `product_sub_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_types`
--
ALTER TABLE `product_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sizes`
--
ALTER TABLE `sizes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `banners`
--
ALTER TABLE `banners`
  ADD CONSTRAINT `banners_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `banners_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_categories_product_type_id_foreign` FOREIGN KEY (`product_type_id`) REFERENCES `product_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_colors`
--
ALTER TABLE `product_colors`
  ADD CONSTRAINT `product_colors_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_colors_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_combos`
--
ALTER TABLE `product_combos`
  ADD CONSTRAINT `product_combos_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_features`
--
ALTER TABLE `product_features`
  ADD CONSTRAINT `product_features_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_sub_categories`
--
ALTER TABLE `product_sub_categories`
  ADD CONSTRAINT `product_sub_categories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_sub_categories_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_sub_categories_product_type_id_foreign` FOREIGN KEY (`product_type_id`) REFERENCES `product_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_sub_categories_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_types`
--
ALTER TABLE `product_types`
  ADD CONSTRAINT `product_types_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `product_types_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sizes`
--
ALTER TABLE `sizes`
  ADD CONSTRAINT `sizes_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sizes_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
