-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 21, 2020 at 05:47 PM
-- Server version: 5.7.24
-- PHP Version: 7.4.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lara_inside_door`
--

-- --------------------------------------------------------

--
-- Table structure for table `basics`
--

CREATE TABLE `basics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_no` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bkas` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `website` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notice_enabled` int(11) DEFAULT NULL,
  `notice_text` text COLLATE utf8mb4_unicode_ci,
  `delivery_cost1` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delivery_cost2` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inside_details` longtext COLLATE utf8mb4_unicode_ci,
  `outside_details` longtext COLLATE utf8mb4_unicode_ci,
  `header_code` longtext COLLATE utf8mb4_unicode_ci,
  `footer_code` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `basics`
--

INSERT INTO `basics` (`id`, `name`, `contact_no`, `phone`, `bkas`, `logo`, `website`, `notice_enabled`, `notice_text`, `delivery_cost1`, `delivery_cost2`, `inside_details`, `outside_details`, `header_code`, `footer_code`, `created_at`, `updated_at`) VALUES
(1, 'Inside Door', '01XXXXXXXXX', '01XXXXXXXXX', '01XXXXXXXXX', 'image/manufacturer_logo/logo.png', NULL, 0, NULL, '60', '100', '<h3 class=\"font-size-title-mobile\">\r\n                            <i class=\"fa fa-check\"> </i>&nbsp;ঢাকা সিটির ভীতরে হলেঃ-\r\n                        </h3>\r\n\r\n                        <div class=\"col-sm-12\">\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>&nbsp;<span style=\"font-size: 1rem;\">ডেলিভারি চার্জ ৬০ টাকা</span><span style=\"font-size: 1rem;\">।</span></p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                পণ্যের টাকা ডেলিভারি ম্যানের কাছে প্রদান করবেন।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                অর্ডার কনফার্ম করার ৪৮ ঘণ্টার ভিতর ডেলিভারি পাবেন।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  ডেলিভারি চার্জ ৫০ টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।\r\n                            </p>\r\n                        </div>', '<h3 class=\"font-size-title-mobile\">\r\n                            <i class=\"fa fa-check\"> </i>&nbsp;ঢাকা সিটির বাহীরে হলেঃ-</h3>\r\n\r\n                        <div class=\"col-sm-12\">\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কন্ডিশন বুকিং অন কুরিয়ার সার্ভিস (জননী কুরিয়ার অথবা এস এ পরিবহন কুরিয়ার সার্ভিস) এ নিতে হবে।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কুরিয়ার সার্ভিস চার্জ ১০০ টাকা বিকাশে অগ্রিম প্রদান করতে হবে।\r\n                            </p>\r\n\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কুরিয়ার চার্জ ১০০ টাকা বিকাশ করার পর ৪৮ ঘন্টার ভিতর কুরিয়ার হতে পণ্য গ্রহন করতে  হবে এবং পণ্যের টাকা কুরিয়ার অফিসে প্রদান করতে হবে।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  কুরিয়ার চার্জ ১০০ টাকা কুরিয়ার অফিসে প্রদান করে পণ্য আমাদের ঠিকানায় রিটার্ন করবেন। আমরা প্রয়োজনীয় ব্যবস্থা নিব।\r\n                            </p>\r\n                        </div>', '<!-- header code -->', '<!-- footer code -->', '2020-01-03 18:00:00', '2020-10-10 03:42:50');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mctg` bigint(20) UNSIGNED DEFAULT NULL,
  `position` int(11) DEFAULT NULL,
  `sts` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `mctg`, `position`, `sts`, `created_at`, `updated_at`) VALUES
(1, 'Boys', NULL, 1, 1, '2020-10-10 03:44:43', '2020-10-21 05:15:57'),
(2, 'Girls', NULL, NULL, 1, '2020-10-21 05:16:04', '2020-10-21 05:16:16'),
(3, 'Kids', NULL, NULL, 1, '2020-10-21 05:16:12', '2020-10-21 05:16:19');

-- --------------------------------------------------------

--
-- Table structure for table `home_page_sections`
--

CREATE TABLE `home_page_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotdeals` tinyint(1) DEFAULT NULL,
  `section_name_1` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_ctg_1` bigint(20) DEFAULT NULL,
  `section_1` tinyint(1) DEFAULT NULL,
  `section_name_2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_ctg_2` bigint(20) DEFAULT NULL,
  `section_2` tinyint(1) DEFAULT NULL,
  `section_name_3` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_ctg_3` bigint(20) DEFAULT NULL,
  `section_3` tinyint(1) DEFAULT NULL,
  `section_name_4` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_ctg_4` bigint(20) DEFAULT NULL,
  `section_4` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_page_sections`
--

INSERT INTO `home_page_sections` (`id`, `hotdeals`, `section_name_1`, `section_ctg_1`, `section_1`, `section_name_2`, `section_ctg_2`, `section_2`, `section_name_3`, `section_ctg_3`, `section_3`, `section_name_4`, `section_ctg_4`, `section_4`, `created_at`, `updated_at`) VALUES
(1, 1, 'LATEST COLLECTION', NULL, 1, 'BOYS COLLECTION', 1, 1, 'GIRLS COLLECTION', 2, 1, 'KIDS COLLECTION', 3, 1, NULL, '2020-10-21 05:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `hotdeals`
--

CREATE TABLE `hotdeals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sts` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hotdeals`
--

INSERT INTO `hotdeals` (`id`, `product_id`, `sts`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '2020-10-10 03:46:47', '2020-10-10 03:46:47'),
(10, 3, 1, '2020-10-19 23:41:28', '2020-10-19 23:41:28');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(3396, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderAdmin\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:31:\\\"App\\\\Notifications\\\\NewOrderAdmin\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:19;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"e80c9993-b595-47d1-909b-a763fac692f3\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1583739439, 1583739439),
(3397, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderCustomer\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\NewOrderCustomer\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:19;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"b6592c53-5470-4e37-be3f-8a0a2cbb5422\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1583739439, 1583739439),
(3398, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderAdmin\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:31:\\\"App\\\\Notifications\\\\NewOrderAdmin\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:20;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"73ea302f-c606-45a1-bbca-81c9212bb6c6\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1586804002, 1586804002),
(3399, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderCustomer\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\NewOrderCustomer\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:20;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"f33969ff-10f9-4d67-ac7b-899cae505ef2\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1586804002, 1586804002),
(3400, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderAdmin\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:31:\\\"App\\\\Notifications\\\\NewOrderAdmin\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:21;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"258a402a-efd0-4256-bb9c-eb34fb1cce6e\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1587356458, 1587356458),
(3401, 'default', '{\"displayName\":\"App\\\\Notifications\\\\NewOrderCustomer\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"delay\":null,\"timeout\":null,\"timeoutAt\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":11:{s:11:\\\"notifiables\\\";O:44:\\\"Illuminate\\\\Notifications\\\\AnonymousNotifiable\\\":1:{s:6:\\\"routes\\\";a:1:{s:4:\\\"mail\\\";s:19:\\\"amasud400@gmail.com\\\";}}s:12:\\\"notification\\\";O:34:\\\"App\\\\Notifications\\\\NewOrderCustomer\\\":9:{s:5:\\\"order\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":4:{s:5:\\\"class\\\";s:9:\\\"App\\\\Order\\\";s:2:\\\"id\\\";i:21;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";}s:2:\\\"id\\\";s:36:\\\"0b652a7a-cafa-4aca-b009-81630d4a4d69\\\";s:6:\\\"locale\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}s:5:\\\"tries\\\";N;s:7:\\\"timeout\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:5:\\\"delay\\\";N;s:7:\\\"chained\\\";a:0:{}}\"}}', 0, NULL, 1587356458, 1587356458);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_12_03_100825_create_products_table', 1),
(4, '2019_12_04_144802_create_categories_table', 1),
(5, '2019_12_04_152242_create_products_categories_table', 1),
(6, '2019_12_04_171523_create_hotdeals_table', 1),
(11, '2019_12_19_165825_create_delivery_details_table', 2),
(13, '2019_12_18_202146_create_orders_table', 3),
(14, '2019_12_18_202600_create_order_details_table', 3),
(15, '2020_01_03_140700_create_pages_table', 4),
(16, '2020_01_03_160926_create_basics_table', 5),
(17, '2020_01_12_150626_create_sliders_table', 6),
(18, '2020_01_13_185016_create_notifysettings_table', 7),
(19, '2020_01_18_152448_create_jobs_table', 8),
(21, '2020_10_19_175457_create_variations_table', 9),
(22, '2020_10_19_183726_create_variations_options_table', 9),
(23, '2020_10_19_185334_create_product_variations_table', 9),
(24, '2020_10_21_061416_create_home_page_sections_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `notifysettings`
--

CREATE TABLE `notifysettings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `notify_customer` int(11) DEFAULT NULL,
  `notify_admin` int(11) DEFAULT NULL,
  `admin_mail` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_driver` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_host` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_port` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_username` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_password` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_encryption` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifysettings`
--

INSERT INTO `notifysettings` (`id`, `notify_customer`, `notify_admin`, `admin_mail`, `mail_driver`, `mail_host`, `mail_port`, `mail_username`, `mail_password`, `mail_encryption`, `mail_from_address`, `mail_from_name`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'amasud400@gmail.com', 'smtp', 'smtp.mailtrap.io', '587', 'bd0aba9599a01e', 'ba05d75b32646a', 'tls', 'noreply@insidedoor.com', 'Inside Door', '2020-04-23 04:32:14', '2020-10-20 07:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_date` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_area` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subtotal_cost` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deliver_cost` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_cost` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_date`, `tracking_no`, `customer_name`, `customer_phone`, `customer_email`, `customer_area`, `subtotal_cost`, `deliver_cost`, `total_cost`, `delivery_address`, `delivery_status`, `status`, `created_at`, `updated_at`) VALUES
(1, '2020-10-20', '12551', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '400', '60', '460', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-10-20 07:34:34', '2020-10-20 07:34:34'),
(2, '2020-10-20', '29622', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '400', '60', '460', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-10-20 07:35:28', '2020-10-20 07:35:28'),
(3, '2020-10-20', '34134', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '400', '60', '460', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-10-20 07:39:09', '2020-10-20 07:39:09'),
(4, '2020-10-20', '48414', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '400', '60', '460', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-10-20 07:41:46', '2020-10-20 07:41:46'),
(5, '2020-10-20', '53547', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '400', '60', '460', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-10-20 07:42:18', '2020-10-20 07:42:18'),
(6, '2020-10-21', '66177', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '1100', '60', '1160', '#250/1, Road-6, Mohammadia Housing Limited', 'Canceled', 'Canceled', '2020-10-21 10:43:41', '2020-10-21 10:52:25');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_qty` bigint(20) DEFAULT NULL,
  `product_price` bigint(20) DEFAULT NULL,
  `total_price` bigint(20) DEFAULT NULL,
  `options` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sts` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `product_qty`, `product_price`, `total_price`, `options`, `sts`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 1, 400, 400, '', 1, '2020-10-20 07:35:28', '2020-10-20 07:35:28'),
(2, 3, 3, 1, 400, 400, '- Color: White- Size: Medium', 1, '2020-10-20 07:39:09', '2020-10-20 07:39:09'),
(3, 4, 3, 1, 400, 400, '- Color: White- Size: Medium', 1, '2020-10-20 07:41:46', '2020-10-20 07:41:46'),
(4, 5, 3, 1, 400, 400, '- Color: White- Size: Medium', 1, '2020-10-20 07:42:18', '2020-10-20 07:42:18'),
(5, 6, 2, 2, 550, 1100, '- Color: Black- Size: Small', 1, '2020-10-21 10:43:41', '2020-10-21 10:43:41');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'আমাদের সম্পর্কে', 'আমাদের-সম্পর্কে', '<p style=\"font-weight: bold; font-size: 25px; font-family: EkusheyLohit, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\">আমাদের সেবা সম্পর্কে</p><p class=\"text-justify\" style=\"margin-right: 0px; margin-bottom: 20px; margin-left: 0px; font-size: 14px; color: rgb(102, 102, 102); line-height: 21px; font-family: raleway, sans-serif;\"><span class=\"fa fa-th\" style=\"font-weight: normal; font-stretch: normal; font-family: FontAwesome; font-size: inherit; transform: translate(0px, 0px); color: red;\"></span>&nbsp;বাংলাদেশের সবচেয়ে বিশ্বস্ত অনলাইন শপ insidedoorbd.com আপনার নিত্যদিনের প্রয়োজনীয় বিভিন্ন পন্যসামগ্রী যেমন, প্রতিদিনের প্রয়োজনীয় বাজার, হোম অ্যাপ্লায়েন্স,বিভিন্ন ব্র্যান্ডের প্রোডাক্ট, গ্যাজেটস, এক্সেসরিজ,ফ্যাশন ,লাইফস্টাইল পন্য, হেলথকেয়ার পন্য, ইত্যাদি পন্যের উপরে নানা অফার ও আকর্ষনীয় ডিসকাউন্ট প্রদান করে থাকে ।</p><p class=\"text-justify\" style=\"margin-right: 0px; margin-bottom: 20px; margin-left: 0px; font-size: 14px; color: rgb(102, 102, 102); line-height: 21px; font-family: raleway, sans-serif;\"><span class=\"fa fa-th\" style=\"font-weight: normal; font-stretch: normal; font-family: FontAwesome; font-size: inherit; transform: translate(0px, 0px); color: red;\"></span>&nbsp;এই কোম্পানির লক্ষ : সৎ ও নিষ্ঠার সঙ্গে ব্যবসা করে সারা বাংলাদেশের মানুষের নিকট (insidedoorbd.com) বিশ্বস্ত একটি অনলাইন শপিং সেন্টার তৈরী করবো।</p><p class=\"text-justify\" style=\"margin-right: 0px; margin-bottom: 20px; margin-left: 0px; font-size: 14px; color: rgb(102, 102, 102); line-height: 21px; font-family: raleway, sans-serif;\"><span class=\"fa fa-th\" style=\"font-weight: normal; font-stretch: normal; font-family: FontAwesome; font-size: inherit; transform: translate(0px, 0px); color: red;\"></span>&nbsp;বেশিরভাগ পন্যের ক্ষেত্রে ক্রেতারা বাসায় বসে পণ্য অর্ডার করে এবং বাসায় বসেই মুল্য পরিশোধ করতে পারে।আমাদের প্রতিষ্ঠানের যাত্রা শুরু করি&nbsp; 2016&nbsp; সালে ।</p>', '2020-01-02 18:00:00', '2020-10-10 03:39:22'),
(2, 'ডেলিভারী এবং পেমেন্ট সিস্টেম', 'ডেলিভারী-এবং-পেমেন্ট সিস্টেম', '<div class=\"col-sm-6\">\r\n                            <h3>\r\n                                <i class=\"fa fa-th\"> </i>&nbsp; ঢাকা সিটির&nbsp; ভিতরে হলেঃ-\r\n                            </h3>\r\n\r\n                            <div class=\"col-sm-12\">\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।\r\n                                </p>\r\n                                <p>\r\n                                 <i class=\"fa fa-th\"></i>\r\n                                    ডেলিভারি চার্জ 19 টাকা।\r\n                                </p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    পণ্যের টাকা ডেলিভারি ম্যানের কাছে প্রদান করবেন।\r\n                                </p>\r\n                                <p>\r\n                                  <i class=\"fa fa-th\"></i>\r\n                                    অর্ডার কনফার্ম করার 2-3 ঘণ্টার ভিতর ডেলিভারি পাবেন।\r\n                                </p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  ডেলিভারি চার্জ 19 টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।\r\n                                </p>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-sm-6\">\r\n                            <h3>\r\n                                <i class=\"fa fa-th\"> </i>&nbsp;ঢাকা সিটির বাহিরে হলেঃ-</h3><div class=\"col-sm-12\">\r\n                                <p>\r\n                                <i class=\"fa fa-th\"></i>&nbsp;<span style=\"\">ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।</span></p>\r\n\r\n                                <p>\r\n                                 <i class=\"fa fa-th\"></i>&nbsp;ডেলিভারি চার্জ ৫০ টাকা।&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    বিঃদ্রঃ-<span style=\"\">ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে ডেলিভারি চার্জ 19 টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।</span></p>\r\n                            </div>\r\n                        </div>', '2020-01-02 18:00:00', '2020-08-22 10:51:43'),
(3, 'Replace & Refund', 'replace-refund', '<div class=\"col-sm-12\">\r\n                            <h4>\r\n                                <i class=\"fa fa-th\"> </i>\r\n                                বিক্রিত পণ্য ফেরত নেয়া হয় না তবে নিন্ম লিখিত ক্ষেত্রে পণ্য সার্ভিসিং পন্য পরিবর্তন বা মুল্য ফেরত প্রযোজ্য।\r\n                            </h4>\r\n\r\n                            <div class=\"col-sm-12\">\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   আপনার যত প্রশ্ন আছে তা বর্ননার সাথে মিলিয়ে অথবা আমাদের কাছ থেকে জেনে পন্য অর্ডার করুন।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   ছবি এবং বর্ণনার সাথে পন্যের মিল থাকলে পণ্য ফেরত নেয়া হবে না ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   তবে আপনি চাইলে আপনার গ্রহন করা পন্যের সম মুল্যের কি বা বেশি মুল্যের পণ্য নিতে পারবেন (যে টাকা বেশি হবে তা প্রদান করতে হবে ) ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    </p><p><i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    কম মুল্যের পণ্য নেয়া যাবে না ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   পণ্য আনা নেয়ার খরচ  আপনাকে দিতে হবে।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    যে সকল পন্যে ওয়ারেন্টি আছে তার ওয়ারেন্টি সার্ভিস আমরা প্রদান করবো।তবে কিছু কিছু ক্ষেত্রে   পন্যের ব্রান্ড আপনাকে সার্ভিস প্রদান করবে তবে সে ক্ষেত্রে আপনার নিকটস্থ সার্ভিস পয়েন্ট থেকে সার্ভিস নিতে পারবেন।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    পণ্য সার্ভিস করতে যাওয়া আসা বা পাঠানো এবং রিটার্ন করার খরজ আপনাকে বহন করতে হবে।\r\n                                                </p>\r\n                                            </div>\r\n                        </div>', '2020-01-02 18:00:00', '2020-01-03 09:20:00'),
(4, 'Contact us', 'contact-us', '<p><font color=\"#050505\" face=\"Segoe UI Historic, Segoe UI, Helvetica, Arial, sans-serif\"><span style=\"font-size: 17px;\">Contact us</span></font></p>', '2020-01-02 18:00:00', '2020-10-10 03:40:12');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pcode` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` text COLLATE utf8mb4_unicode_ci,
  `bkash` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` longtext COLLATE utf8mb4_unicode_ci,
  `long_description` longtext COLLATE utf8mb4_unicode_ci,
  `rprice` int(11) DEFAULT NULL,
  `sprice` int(11) DEFAULT NULL,
  `qty` int(11) DEFAULT '0',
  `video` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img1` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img3` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img4` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdate` date DEFAULT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sts` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `pcode`, `title`, `slug`, `phone`, `bkash`, `short_description`, `long_description`, `rprice`, `sprice`, `qty`, `video`, `img1`, `img2`, `img3`, `img4`, `pdate`, `status`, `sts`, `created_at`, `updated_at`) VALUES
(1, '100', 'Sample', 'Sample', '01XXXXXXXXX', '01XXXXXXXXX', NULL, '<p>Sample</p>', 120, 100, 0, NULL, 'item_765_1602323143.jpg', 'item_524_1602323206.jpg', NULL, NULL, '2020-10-10', 'publish', 1, '2020-10-10 03:45:43', '2020-10-10 03:46:47'),
(2, '1001', 'Sample with variation', 'Sample-with-variation', '01852019107', '01629480450', NULL, '<p>Long sleeved t-shirts</p>', 750, 550, 10, NULL, 'item_678_1603164468.jpg', NULL, NULL, NULL, '2020-10-20', 'publish', 1, '2020-10-19 21:27:49', '2020-10-21 10:52:25'),
(3, '1001', 'Sample with variations 2', 'Sample-with-variations-2', '01852019107', '01629480450', NULL, '<p>T-shirt</p>', 450, 400, 0, NULL, 'item_949_1603164621.jpg', NULL, NULL, NULL, '2020-10-20', 'publish', 1, '2020-10-19 21:30:21', '2020-10-19 21:30:21');

-- --------------------------------------------------------

--
-- Table structure for table `products_categories`
--

CREATE TABLE `products_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products_categories`
--

INSERT INTO `products_categories` (`id`, `product_id`, `category_id`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '2020-10-10 03:46:47', '2020-10-10 03:46:47'),
(10, 3, 1, '2020-10-19 23:41:28', '2020-10-19 23:41:28'),
(14, 2, 1, '2020-10-21 10:40:03', '2020-10-21 10:40:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_variations`
--

CREATE TABLE `product_variations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variation_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variations`
--

INSERT INTO `product_variations` (`id`, `product_id`, `variation_id`, `created_at`, `updated_at`) VALUES
(19, 3, 1, '2020-10-19 23:41:28', '2020-10-19 23:41:28'),
(20, 3, 2, '2020-10-19 23:41:28', '2020-10-19 23:41:28'),
(21, 3, 3, '2020-10-19 23:41:28', '2020-10-19 23:41:28'),
(22, 3, 4, '2020-10-19 23:41:28', '2020-10-19 23:41:28'),
(23, 2, 1, '2020-10-21 10:40:03', '2020-10-21 10:40:03'),
(24, 2, 2, '2020-10-21 10:40:03', '2020-10-21 10:40:03'),
(25, 2, 3, '2020-10-21 10:40:03', '2020-10-21 10:40:03');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` int(11) NOT NULL,
  `sts` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `img`, `position`, `sts`, `created_at`, `updated_at`) VALUES
(18, '1st Banner', 'image/banner/banner_775.jpeg', 1, 1, '2020-08-22 10:53:09', '2020-08-22 10:53:09'),
(19, 'dengue', 'image/banner/banner_854.jpeg', 2, 1, '2020-08-30 18:29:38', '2020-08-30 18:29:38'),
(20, 'katakuti', 'image/banner/banner_660.jpeg', 3, 1, '2020-08-30 18:30:47', '2020-08-30 18:30:47'),
(21, 'baby', 'image/banner/banner_127.jpeg', 4, 1, '2020-08-30 18:31:16', '2020-08-30 18:31:16'),
(22, 'love', 'image/banner/banner_275.jpeg', 5, 1, '2020-08-30 18:31:45', '2020-08-30 18:31:45'),
(23, 'Home', 'image/banner/banner_941.jpeg', 6, 1, '2020-08-30 19:35:09', '2020-08-30 19:35:09'),
(24, 'shopping', 'image/banner/banner_683.jpeg', 7, 1, '2020-09-04 22:36:52', '2020-09-04 22:36:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@inside.com', NULL, '$2y$10$WHciCrJjrhJ7V1L4Ttc0Y.ecm6ClYto5iR2y80eduRk1p9S1PPrMC', 'pUmQDAJTotM7HyK6NgCNovmFhy5v4tp2mfSkKDqtq5vHxDXtPIZPuUD5biOX', '2019-12-12 12:26:08', '2020-10-10 03:38:04');

-- --------------------------------------------------------

--
-- Table structure for table `variations`
--

CREATE TABLE `variations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variations`
--

INSERT INTO `variations` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Colors', '2020-10-19 13:33:18', '2020-10-19 13:33:18'),
(2, 'Sizes', '2020-10-19 13:33:27', '2020-10-19 13:33:27');

-- --------------------------------------------------------

--
-- Table structure for table `variations_options`
--

CREATE TABLE `variations_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `variation_id` bigint(20) UNSIGNED NOT NULL,
  `option` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `variations_options`
--

INSERT INTO `variations_options` (`id`, `variation_id`, `option`, `created_at`, `updated_at`) VALUES
(1, 1, 'Black', '2020-10-19 13:36:55', '2020-10-19 13:36:55'),
(2, 1, 'White', '2020-10-19 13:37:03', '2020-10-19 13:37:03'),
(3, 2, 'Small', '2020-10-19 13:37:12', '2020-10-21 11:32:25'),
(4, 2, 'Medium', '2020-10-19 13:38:06', '2020-10-19 13:38:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `basics`
--
ALTER TABLE `basics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_page_sections`
--
ALTER TABLE `home_page_sections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotdeals`
--
ALTER TABLE `hotdeals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotdeals_product_id_foreign` (`product_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifysettings`
--
ALTER TABLE `notifysettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_details_order_id_foreign` (`order_id`),
  ADD KEY `order_details_product_id_foreign` (`product_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products_categories`
--
ALTER TABLE `products_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_categories_product_id_foreign` (`product_id`),
  ADD KEY `products_categories_category_id_foreign` (`category_id`);

--
-- Indexes for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variations_product_id_foreign` (`product_id`),
  ADD KEY `product_variations_variation_id_foreign` (`variation_id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `variations`
--
ALTER TABLE `variations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `variations_options`
--
ALTER TABLE `variations_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variations_options_variation_id_foreign` (`variation_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `basics`
--
ALTER TABLE `basics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `home_page_sections`
--
ALTER TABLE `home_page_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotdeals`
--
ALTER TABLE `hotdeals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3402;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `notifysettings`
--
ALTER TABLE `notifysettings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products_categories`
--
ALTER TABLE `products_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `product_variations`
--
ALTER TABLE `product_variations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `variations`
--
ALTER TABLE `variations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `variations_options`
--
ALTER TABLE `variations_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hotdeals`
--
ALTER TABLE `hotdeals`
  ADD CONSTRAINT `hotdeals_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products_categories`
--
ALTER TABLE `products_categories`
  ADD CONSTRAINT `products_categories_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_categories_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variations`
--
ALTER TABLE `product_variations`
  ADD CONSTRAINT `product_variations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variations_variation_id_foreign` FOREIGN KEY (`variation_id`) REFERENCES `variations_options` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `variations_options`
--
ALTER TABLE `variations_options`
  ADD CONSTRAINT `variations_options_variation_id_foreign` FOREIGN KEY (`variation_id`) REFERENCES `variations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
