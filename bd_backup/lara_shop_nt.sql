-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 22, 2020 at 04:56 AM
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
-- Database: `lara_shop_nt`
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

INSERT INTO `basics` (`id`, `name`, `contact_no`, `phone`, `bkas`, `logo`, `website`, `delivery_cost1`, `delivery_cost2`, `inside_details`, `outside_details`, `header_code`, `footer_code`, `created_at`, `updated_at`) VALUES
(1, 'নিত্যপণ্যের বাজার', '01309748584', '01309748584', '01309748584', 'image/manufacturer_logo/logo.jpeg', NULL, '30', '100', '<h3 class=\"font-size-title-mobile\">\r\n                            <i class=\"fa fa-check\"> </i>&nbsp;লোহাগাড়া ‍সদরের ভীতরে হলেঃ-\r\n                        </h3>\r\n\r\n                        <div class=\"col-sm-12\">\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                ডেলিভারি চার্জ 25 টাকা।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                পণ্যের টাকা ডেলিভারি ম্যানের কাছে প্রদান করবেন।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                অর্ডার কনফার্ম করার ৪৮ ঘণ্টার ভিতর ডেলিভারি পাবেন।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  ডেলিভারি চার্জ ৫০ টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।\r\n                            </p>\r\n                        </div>', '<h3 class=\"font-size-title-mobile\">\r\n                            <i class=\"fa fa-check\"> </i>\r\n                            লোহাগাড়া ‍সদরের বাহীরে হলেঃ-\r\n                        </h3>\r\n\r\n                        <div class=\"col-sm-12\">\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কন্ডিশন বুকিং অন কুরিয়ার সার্ভিস (জননী কুরিয়ার অথবা এস এ পরিবহন কুরিয়ার সার্ভিস) এ নিতে হবে।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কুরিয়ার সার্ভিস চার্জ ১০০ টাকা বিকাশে অগ্রিম প্রদান করতে হবে।\r\n                            </p>\r\n\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                কুরিয়ার চার্জ ১০০ টাকা বিকাশ করার পর ৪৮ ঘন্টার ভিতর কুরিয়ার হতে পণ্য গ্রহন করতে  হবে এবং পণ্যের টাকা কুরিয়ার অফিসে প্রদান করতে হবে।\r\n                            </p>\r\n                            <p>\r\n                                <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  কুরিয়ার চার্জ ১০০ টাকা কুরিয়ার অফিসে প্রদান করে পণ্য আমাদের ঠিকানায় রিটার্ন করবেন। আমরা প্রয়োজনীয় ব্যবস্থা নিব।\r\n                            </p>\r\n                        </div>', '<!-- header code -->', '<!-- footer code -->', '2020-01-03 18:00:00', '2020-06-11 14:37:13');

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
(1, 'মুদি পণ্যের বাজার', NULL, 1, 1, '2020-04-22 00:11:38', '2020-04-22 00:39:22'),
(2, 'চাল', 1, NULL, 1, '2020-04-22 00:12:24', '2020-04-22 00:12:24'),
(3, 'আটা, ময়দা, সুজি, বেকিং পাওডার', 1, NULL, 1, '2020-04-22 00:12:58', '2020-04-22 00:22:13'),
(4, 'পিয়াজ,রসুন, আদা', 1, NULL, 1, '2020-04-22 00:13:39', '2020-04-22 00:23:05'),
(5, 'চা, কফি, দুধ, ঘি', 1, NULL, 1, '2020-04-22 00:15:30', '2020-04-22 00:24:05'),
(6, 'নুডলস, সেমাই, পাস্তা,সুপ', 1, NULL, 1, '2020-04-22 00:16:37', '2020-05-04 03:48:43'),
(7, 'তৈল', 1, NULL, 1, '2020-04-22 00:17:14', '2020-04-22 00:25:35'),
(8, 'ডাল, ছোলা', 1, NULL, 1, '2020-04-22 00:17:44', '2020-04-22 00:26:10'),
(9, 'মসলা', 1, NULL, 1, '2020-04-22 00:18:45', '2020-04-22 00:28:18'),
(10, 'ডিম, লবণ, চিনি', 1, NULL, 1, '2020-04-22 00:31:25', '2020-04-22 00:31:25'),
(11, 'রেডি মিক্স', 1, NULL, 1, '2020-04-22 00:31:51', '2020-05-04 03:53:31'),
(12, 'বাদাম,কিসমিস, খেজুর,নারিকেল, চিড়া', 1, NULL, 1, '2020-04-22 00:34:34', '2020-05-04 10:49:46'),
(13, 'সস্', 1, NULL, 1, '2020-04-22 00:38:00', '2020-05-04 03:46:33'),
(14, 'কাঁচা বাজার', NULL, 2, 1, '2020-04-22 00:40:21', '2020-04-22 00:40:21'),
(15, 'সবজি', 14, NULL, 1, '2020-04-22 00:40:47', '2020-04-22 00:40:47'),
(16, 'মাছ', 14, NULL, 1, '2020-04-22 00:41:08', '2020-04-22 00:41:08'),
(17, 'গোস্ত', 14, NULL, 1, '2020-04-22 00:41:31', '2020-04-22 00:41:31'),
(18, 'মুরগি', 14, NULL, 1, '2020-04-22 00:42:01', '2020-04-22 00:42:01'),
(19, 'অন্যান্য(সুটকি)', 14, NULL, 1, '2020-04-22 00:42:52', '2020-04-22 00:42:52'),
(20, 'স্কিন কিয়ার', NULL, 3, 1, '2020-04-23 07:46:20', '2020-04-23 07:46:20'),
(21, 'সাবান', 20, NULL, 1, '2020-04-23 07:47:07', '2020-04-23 07:47:07'),
(22, 'পারপিউম', 20, NULL, 1, '2020-04-23 07:48:36', '2020-04-23 07:48:36'),
(23, 'স্ন্যাকস এবং পানীয়', 1, NULL, 1, '2020-05-04 11:43:30', '2020-05-04 11:43:30'),
(24, 'স্ন্যাকস এবং পানীয়', NULL, 4, 1, '2020-05-04 11:46:11', '2020-05-04 11:46:11');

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
(106, 97, 1, '2020-04-23 04:11:40', '2020-04-23 04:11:40'),
(107, 96, 1, '2020-04-23 04:13:00', '2020-04-23 04:13:00'),
(108, 95, 1, '2020-04-23 04:13:41', '2020-04-23 04:13:41'),
(109, 94, 1, '2020-04-23 04:14:20', '2020-04-23 04:14:20'),
(164, 117, 1, '2020-05-04 08:48:05', '2020-05-04 08:48:05'),
(171, 127, 1, '2020-05-04 09:26:39', '2020-05-04 09:26:39'),
(172, 128, 1, '2020-05-04 09:30:13', '2020-05-04 09:30:13'),
(174, 130, 1, '2020-05-04 09:37:12', '2020-05-04 09:37:12'),
(176, 132, 1, '2020-05-04 09:42:14', '2020-05-04 09:42:14'),
(177, 133, 1, '2020-05-04 09:56:01', '2020-05-04 09:56:01'),
(178, 134, 1, '2020-05-04 10:02:12', '2020-05-04 10:02:12'),
(179, 135, 1, '2020-05-04 10:04:14', '2020-05-04 10:04:14'),
(180, 136, 1, '2020-05-04 10:07:00', '2020-05-04 10:07:00'),
(181, 137, 1, '2020-05-04 10:10:06', '2020-05-04 10:10:06'),
(183, 139, 1, '2020-05-04 10:18:51', '2020-05-04 10:18:51'),
(185, 141, 1, '2020-05-04 10:26:13', '2020-05-04 10:26:13'),
(187, 143, 1, '2020-05-04 10:36:55', '2020-05-04 10:36:55'),
(192, 148, 1, '2020-05-04 10:48:10', '2020-05-04 10:48:10'),
(194, 150, 1, '2020-05-04 10:55:46', '2020-05-04 10:55:46'),
(199, 155, 1, '2020-05-04 11:17:29', '2020-05-04 11:17:29'),
(201, 157, 1, '2020-05-04 11:24:15', '2020-05-04 11:24:15'),
(203, 159, 1, '2020-05-04 11:31:22', '2020-05-04 11:31:22'),
(205, 161, 1, '2020-05-04 11:35:00', '2020-05-04 11:35:00'),
(207, 162, 1, '2020-05-04 11:53:48', '2020-05-04 11:53:48'),
(208, 163, 1, '2020-05-04 11:57:27', '2020-05-04 11:57:27'),
(209, 164, 1, '2020-05-04 12:00:05', '2020-05-04 12:00:05'),
(210, 165, 1, '2020-05-04 12:07:20', '2020-05-04 12:07:20'),
(211, 166, 1, '2020-05-04 12:09:21', '2020-05-04 12:09:21'),
(212, 167, 1, '2020-05-04 12:14:48', '2020-05-04 12:14:48'),
(213, 168, 1, '2020-05-04 12:17:29', '2020-05-04 12:17:29'),
(214, 169, 1, '2020-05-04 12:20:18', '2020-05-04 12:20:18'),
(215, 170, 1, '2020-05-04 12:22:23', '2020-05-04 12:22:23'),
(216, 171, 1, '2020-05-04 12:26:02', '2020-05-04 12:26:02'),
(217, 172, 1, '2020-05-04 12:29:17', '2020-05-04 12:29:17'),
(218, 173, 1, '2020-05-04 12:32:38', '2020-05-04 12:32:38'),
(219, 174, 1, '2020-05-04 12:35:04', '2020-05-04 12:35:04'),
(220, 175, 1, '2020-05-04 12:37:58', '2020-05-04 12:37:58'),
(221, 176, 1, '2020-05-04 12:41:23', '2020-05-04 12:41:23'),
(222, 177, 1, '2020-05-04 12:48:27', '2020-05-04 12:48:27'),
(223, 178, 1, '2020-05-04 12:51:15', '2020-05-04 12:51:15'),
(224, 179, 1, '2020-05-04 12:52:57', '2020-05-04 12:52:57'),
(225, 180, 1, '2020-05-04 12:54:05', '2020-05-04 12:54:05'),
(226, 181, 1, '2020-05-04 12:55:18', '2020-05-04 12:55:18'),
(227, 182, 1, '2020-05-04 12:56:47', '2020-05-04 12:56:47'),
(228, 183, 1, '2020-05-04 12:59:11', '2020-05-04 12:59:11'),
(229, 184, 1, '2020-05-04 13:00:50', '2020-05-04 13:00:50'),
(230, 185, 1, '2020-05-04 13:03:03', '2020-05-04 13:03:03'),
(231, 186, 1, '2020-05-04 13:05:37', '2020-05-04 13:05:37'),
(232, 187, 1, '2020-05-04 13:08:44', '2020-05-04 13:08:44'),
(233, 188, 1, '2020-05-04 13:11:10', '2020-05-04 13:11:10'),
(234, 189, 1, '2020-05-04 13:12:33', '2020-05-04 13:12:33'),
(235, 123, 1, '2020-05-05 03:09:50', '2020-05-05 03:09:50'),
(237, 191, 1, '2020-05-08 02:18:15', '2020-05-08 02:18:15'),
(239, 193, 1, '2020-05-08 02:23:32', '2020-05-08 02:23:32'),
(241, 195, 1, '2020-05-08 02:28:16', '2020-05-08 02:28:16'),
(244, 198, 1, '2020-05-08 02:34:45', '2020-05-08 02:34:45'),
(247, 201, 1, '2020-05-08 02:39:14', '2020-05-08 02:39:14'),
(248, 202, 1, '2020-05-08 02:42:06', '2020-05-08 02:42:06'),
(249, 203, 1, '2020-05-08 02:43:42', '2020-05-08 02:43:42'),
(250, 204, 1, '2020-05-08 02:45:05', '2020-05-08 02:45:05'),
(251, 205, 1, '2020-05-08 02:46:59', '2020-05-08 02:46:59'),
(253, 207, 1, '2020-05-08 02:53:20', '2020-05-08 02:53:20'),
(261, 31, 1, '2020-05-08 03:07:23', '2020-05-08 03:07:23'),
(264, 114, 1, '2020-06-10 07:11:01', '2020-06-10 07:11:01'),
(265, 116, 1, '2020-06-10 07:12:20', '2020-06-10 07:12:20'),
(266, 115, 1, '2020-06-10 07:13:03', '2020-06-10 07:13:03'),
(267, 118, 1, '2020-06-10 07:13:40', '2020-06-10 07:13:40'),
(268, 119, 1, '2020-06-10 07:14:28', '2020-06-10 07:14:28'),
(269, 120, 1, '2020-06-10 07:15:07', '2020-06-10 07:15:07'),
(270, 122, 1, '2020-06-10 07:16:35', '2020-06-10 07:16:35'),
(271, 126, 1, '2020-06-10 07:18:51', '2020-06-10 07:18:51'),
(272, 129, 1, '2020-06-10 07:19:54', '2020-06-10 07:19:54'),
(273, 131, 1, '2020-06-10 07:20:40', '2020-06-10 07:20:40'),
(274, 138, 1, '2020-06-10 07:23:38', '2020-06-10 07:23:38'),
(275, 140, 1, '2020-06-10 07:24:22', '2020-06-10 07:24:22'),
(276, 142, 1, '2020-06-10 07:25:13', '2020-06-10 07:25:13'),
(277, 144, 1, '2020-06-10 07:26:22', '2020-06-10 07:26:22'),
(278, 145, 1, '2020-06-10 07:26:53', '2020-06-10 07:26:53'),
(279, 146, 1, '2020-06-10 07:27:22', '2020-06-10 07:27:22'),
(280, 147, 1, '2020-06-10 07:27:56', '2020-06-10 07:27:56'),
(281, 149, 1, '2020-06-10 07:28:38', '2020-06-10 07:28:38'),
(282, 151, 1, '2020-06-10 07:29:10', '2020-06-10 07:29:10'),
(283, 152, 1, '2020-06-10 07:29:49', '2020-06-10 07:29:49'),
(284, 153, 1, '2020-06-10 07:30:21', '2020-06-10 07:30:21'),
(285, 154, 1, '2020-06-10 07:30:58', '2020-06-10 07:30:58'),
(286, 156, 1, '2020-06-10 07:31:26', '2020-06-10 07:31:26'),
(287, 158, 1, '2020-06-10 07:32:05', '2020-06-10 07:32:05'),
(288, 160, 1, '2020-06-10 07:32:46', '2020-06-10 07:32:46'),
(289, 190, 1, '2020-06-10 07:35:23', '2020-06-10 07:35:23'),
(290, 192, 1, '2020-06-10 07:36:15', '2020-06-10 07:36:15'),
(291, 194, 1, '2020-06-10 07:37:36', '2020-06-10 07:37:36'),
(292, 196, 1, '2020-06-10 07:38:10', '2020-06-10 07:38:10'),
(293, 197, 1, '2020-06-10 07:39:09', '2020-06-10 07:39:09'),
(294, 199, 1, '2020-06-10 07:40:20', '2020-06-10 07:40:20'),
(295, 200, 1, '2020-06-10 07:40:54', '2020-06-10 07:40:54'),
(296, 208, 1, '2020-06-10 07:44:42', '2020-06-10 07:44:42'),
(297, 209, 1, '2020-06-10 07:45:29', '2020-06-10 07:45:29'),
(298, 32, 1, '2020-06-11 11:54:11', '2020-06-11 11:54:11'),
(299, 33, 1, '2020-06-11 11:55:52', '2020-06-11 11:55:52'),
(300, 34, 1, '2020-06-11 11:57:54', '2020-06-11 11:57:54'),
(301, 36, 1, '2020-06-11 12:00:30', '2020-06-11 12:00:30'),
(302, 38, 1, '2020-06-11 12:02:29', '2020-06-11 12:02:29'),
(303, 39, 1, '2020-06-11 12:06:49', '2020-06-11 12:06:49'),
(304, 40, 1, '2020-06-11 12:07:29', '2020-06-11 12:07:29'),
(305, 41, 1, '2020-06-11 12:09:00', '2020-06-11 12:09:00'),
(306, 42, 1, '2020-06-11 12:10:19', '2020-06-11 12:10:19'),
(307, 43, 1, '2020-06-11 12:11:06', '2020-06-11 12:11:06'),
(308, 44, 1, '2020-06-11 12:12:15', '2020-06-11 12:12:15'),
(310, 45, 1, '2020-06-11 12:13:37', '2020-06-11 12:13:37'),
(311, 210, 1, '2020-06-11 13:03:29', '2020-06-11 13:03:29'),
(313, 46, 1, '2020-06-11 13:09:42', '2020-06-11 13:09:42'),
(314, 50, 1, '2020-06-11 13:11:09', '2020-06-11 13:11:09'),
(315, 51, 1, '2020-06-11 13:12:09', '2020-06-11 13:12:09'),
(316, 52, 1, '2020-06-11 13:12:56', '2020-06-11 13:12:56'),
(317, 47, 1, '2020-06-11 13:16:07', '2020-06-11 13:16:07'),
(318, 48, 1, '2020-06-11 13:17:40', '2020-06-11 13:17:40'),
(319, 49, 1, '2020-06-11 13:18:33', '2020-06-11 13:18:33');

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
(19, '2020_01_18_152448_create_jobs_table', 8);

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
(1, 1, 1, 'amasud400@gmail.com', 'smtp', 'smtp.mailtrap.io', '587', 'bd0aba9599a01e', 'ba05d75b32646a', 'tls', 'noreply@nittoponnerbazar.com', 'Nittoponner Bazar', '2020-04-23 04:32:14', '2020-06-18 09:31:20');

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
(1, '2020-04-22', '15665', 'Asad', '01865243313', 'azmatau51@gmail.com', '2', '1408', '100', '1508', 'Mokka tawar', 'Pending', 'Pending', '2020-04-22 11:22:16', '2020-04-22 11:22:16'),
(2, '2020-04-22', '21786', 'Asad', '01865243313', 'azmatau51@gmail.com', '2', '1408', '50', '1458', 'Mokka tawar', 'Pending', 'Pending', '2020-04-22 11:22:50', '2020-04-22 11:22:50'),
(3, '2020-04-22', '34518', 'Asad', '01865243313', 'azmatau51@gmail.com', '2', '1620', '100', '1720', 'Mokka tawar', 'Pending', 'Pending', '2020-04-22 11:24:54', '2020-04-22 11:24:54'),
(7, '2020-04-23', '78669', 'Asad', '01877226077', 'asadglib@gmail.com', '1', '333', '50', '383', 'Amirabad  mokka towar', 'Pending', 'Pending', '2020-04-23 12:29:58', '2020-04-23 12:29:58'),
(8, '2020-04-23', '89422', 'Asad', '01877226077', 'asadglib@gmail.com', '1', '333', '50', '383', 'Amirabad  mokka towar', 'Pending', 'Pending', '2020-04-23 12:29:58', '2020-04-23 12:29:58'),
(9, '2020-04-23', '95665', 'Asad', '01877226077', 'asadgalib@gmail.com', '1', '165', '50', '215', 'Amirabad mokka towa..', 'Pending', 'Pending', '2020-04-23 12:31:57', '2020-04-23 12:31:57'),
(10, '2020-04-25', '103011', 'Sabbir', '01869362479', 'abrarhossainsabbir@gmail.com', '1', '30', '30', '60', 'Lohagara,Chittagong,Amirabad\r\nLohagara,Chittagong,Amirabad', 'Canceled', 'Canceled', '2020-04-25 09:28:32', '2020-04-28 11:05:35'),
(11, '2020-04-26', '119777', 'md imranul islam', '01832415256', NULL, '1', '210', '30', '240', 'wesst', 'Delivered', 'Received', '2020-04-25 21:19:48', '2020-04-25 21:22:45'),
(12, '2020-04-28', '121801', 'রিফাত', '01778308461', 'biplop848@gmail.com', '1', '250', '30', '280', 'হাফেজ আমান উল্যা রোড, ডেইলপাড়া, দক্ষিন পতেঙ্গা, চট্টগ্রাম', 'Pending', 'Pending', '2020-04-28 00:01:59', '2020-04-28 00:01:59'),
(13, '2020-04-28', '132321', 'Tareq bin kabir', '01818670699', NULL, '1', '250', '30', '280', 'malaka Baban,near ayub building, post office road, lohagara,ctg', 'Pending', 'Pending', '2020-04-28 04:24:12', '2020-04-28 04:24:12'),
(14, '2020-04-28', '149510', 'মুহাম্মাদ ফজলে রাব্বী', '01860151474', 'Fazle6077@gmail.com', '1', '80', '30', '110', 'Lohagara Sathgoria para', 'Processing', 'Received', '2020-04-28 08:56:06', '2020-04-28 22:13:20'),
(15, '2020-04-28', '159452', 'ABBAS', '01843854870', NULL, '1', '1200', '30', '1230', 'CHITTAGONG,GHORER HAAT', 'Canceled', 'Canceled', '2020-04-28 12:59:42', '2020-04-28 22:09:54'),
(16, '2020-04-30', '161551', 'Test', '01234567890', 'test@test.com', '1', '1520', '30', '1550', 'sacjkn', 'Pending', 'Pending', '2020-04-30 00:19:46', '2020-04-30 00:19:46'),
(17, '2020-05-02', '174090', 'Hassan', '01821836012', 'mdimamhassan340@gmai.com', '1', '150', '30', '180', 'Putibila nalarkul', 'Pending', 'Pending', '2020-05-02 17:00:27', '2020-05-02 17:00:27'),
(18, '2020-05-20', '188076', 'yousuf', '01819958419', 'mdimamhassan340@gmail.com', '1', '2574', '30', '2604', 'আধুনগর এর স্কুল এর পশ্চিম পাশে এনায়েত পাড়া লোহাগড়া', 'Delivered', 'Received', '2020-05-20 16:58:05', '2020-05-30 00:18:29'),
(19, '2020-05-20', '196011', 'Naiym', '01892430889', 'mdimamhassan340@gmail.com', '1', '2150', '30', '2180', 'Adhonogor school er possim parse... Enayet pada.. Kolifar badi', 'Delivered', 'Received', '2020-05-20 17:07:29', '2020-05-30 00:19:24'),
(20, '2020-06-03', '202672', 'fdf', '01618650864', NULL, '1', '2175', '30', '2205', 'vddffd', 'Pending', 'Pending', '2020-06-03 12:45:25', '2020-06-03 12:45:25'),
(21, '2020-06-10', '216383', 'উজ্জ্বল ধর', '01999915915', 'ujjaldhar2014@gmail.com', '1', '515', '30', '545', 'ফোরকান টাওয়া, কাজী পুকুর পাড়।', 'Delivered', 'Received', '2020-06-10 11:18:30', '2020-06-11 00:31:54'),
(22, '2020-06-10', '221098', 'Ujjal dhar', '01999915915', NULL, '1', '482', '30', '512', 'S.R.Gold,,new marke,, dorbashat roa,, lohagara..', 'Delivered', 'Received', '2020-06-10 11:45:34', '2020-06-11 00:30:51'),
(23, '2020-06-11', '236001', 'Akib H', '01536050239', NULL, '1', '30', '30', '60', 'Padua, lohagara, ctg', 'Pending', 'Pending', '2020-06-11 04:18:51', '2020-06-11 04:18:51'),
(24, '2020-06-15', '243838', 'মনিরুল ইসলাম', '01717975075', 'manik06sau@gmail.com', '1', '263', '30', '293', 'উপজেলা কৃষি অফিস, উপজেলা পরিষদ, লোহাগাড়া, চট্টগ্রাম।', 'Pending', 'Pending', '2020-06-15 10:49:11', '2020-06-15 10:49:11'),
(25, '2020-06-16', '258574', 'Sabbir Ahmad', '01302853055', NULL, '1', '60', '30', '90', 'Sikdarbag,savar,dhaka', 'Pending', 'Pending', '2020-06-16 02:04:50', '2020-06-16 02:04:50'),
(26, '2020-06-18', '269872', 'Abdullah Al Masud', '01852019107', 'amasud400@gmail.com', '1', '80', '30', '110', '#250/1, Road-6, Mohammadia Housing Limited', 'Pending', 'Pending', '2020-06-18 09:27:17', '2020-06-18 09:27:17');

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
  `sts` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `product_qty`, `product_price`, `total_price`, `sts`, `created_at`, `updated_at`) VALUES
(4, 1, 50, 1, 770, 770, 1, '2020-04-22 11:22:16', '2020-04-22 11:22:16'),
(6, 1, 43, 1, 150, 150, 1, '2020-04-22 11:22:16', '2020-04-22 11:22:16'),
(10, 2, 50, 1, 770, 770, 1, '2020-04-22 11:22:50', '2020-04-22 11:22:50'),
(12, 2, 43, 1, 150, 150, 1, '2020-04-22 11:22:50', '2020-04-22 11:22:50'),
(16, 3, 50, 1, 770, 770, 1, '2020-04-22 11:24:54', '2020-04-22 11:24:54'),
(18, 3, 43, 1, 150, 150, 1, '2020-04-22 11:24:54', '2020-04-22 11:24:54'),
(46, 15, 46, 2, 600, 1200, 1, '2020-04-28 12:59:42', '2020-04-28 12:59:42'),
(49, 18, 142, 1, 65, 65, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(50, 18, 193, 2, 30, 60, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(51, 18, 48, 1, 330, 330, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(52, 18, 189, 1, 65, 65, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(53, 18, 204, 1, 30, 30, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(54, 18, 203, 1, 30, 30, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(55, 18, 190, 1, 27, 27, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(56, 18, 191, 1, 30, 30, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(57, 18, 175, 1, 205, 205, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(58, 18, 144, 1, 110, 110, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(59, 18, 161, 1, 550, 550, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(60, 18, 95, 1, 350, 350, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(61, 18, 169, 1, 92, 92, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(62, 18, 130, 1, 30, 30, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(63, 18, 46, 1, 600, 600, 1, '2020-05-20 16:58:05', '2020-05-20 16:58:05'),
(64, 19, 34, 2, 600, 1200, 1, '2020-05-20 17:07:29', '2020-05-20 17:07:29'),
(65, 19, 36, 1, 350, 350, 1, '2020-05-20 17:07:29', '2020-05-20 17:07:29'),
(66, 19, 31, 1, 600, 600, 1, '2020-05-20 17:07:29', '2020-05-20 17:07:29'),
(67, 20, 96, 5, 400, 2000, 1, '2020-06-03 12:45:25', '2020-06-03 12:45:25'),
(68, 20, 208, 5, 35, 175, 1, '2020-06-03 12:45:25', '2020-06-03 12:45:25'),
(69, 21, 38, 1, 480, 480, 1, '2020-06-10 11:18:30', '2020-06-10 11:18:30'),
(70, 21, 194, 1, 35, 35, 1, '2020-06-10 11:18:30', '2020-06-10 11:18:30'),
(71, 22, 209, 1, 40, 40, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(72, 22, 208, 3, 30, 90, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(73, 22, 203, 3, 30, 90, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(74, 22, 197, 2, 30, 60, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(75, 22, 192, 1, 40, 40, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(76, 22, 201, 3, 10, 30, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(77, 22, 167, 2, 66, 132, 1, '2020-06-10 11:45:34', '2020-06-10 11:45:34'),
(78, 23, 203, 1, 30, 30, 1, '2020-06-11 04:18:51', '2020-06-11 04:18:51'),
(79, 24, 116, 2, 28, 56, 1, '2020-06-15 10:49:11', '2020-06-15 10:49:11'),
(80, 24, 115, 2, 42, 84, 1, '2020-06-15 10:49:11', '2020-06-15 10:49:11'),
(81, 24, 114, 1, 28, 28, 1, '2020-06-15 10:49:11', '2020-06-15 10:49:11'),
(82, 24, 144, 1, 95, 95, 1, '2020-06-15 10:49:11', '2020-06-15 10:49:11'),
(83, 25, 208, 2, 30, 60, 1, '2020-06-16 02:04:50', '2020-06-16 02:04:50'),
(84, 26, 118, 1, 80, 80, 1, '2020-06-18 09:27:17', '2020-06-18 09:27:17');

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
(1, 'আমাদের সম্পর্কে', 'আমাদের-সম্পর্কে', '<p style=\"font-weight: bold; font-size: 25px; font-family: EkusheyLohit, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\">নিত্যপণ্যের সেবা সম্পর্কে</p><p class=\"banglafontmedium\" style=\"\"><font color=\"#212529\" face=\"SolaimanLipi, Arial, sans-serif\">আমরা জানি বর্তমান পৃথিবী ব্যাপি করোনার প্রভাবে মানুষের জীবন আজ চার দেয়ালে বন্ধি ।&nbsp; বাইরে পা ফেললেই ভাইরাসের ভয়।&nbsp;</font><span style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">যারা নিয়মিত বাজারে গিয়ে নিজ হাতে বাজার করে থাকেন তারা ক্রয়কৃত পণ্যের মান যাচাইয়ে গলদঘর্ম হয়ে উঠেন। ভেজালের ভিড়ে খাঁটি পণ্যটি ক্রয় করা যেন এক দুঃসাধ্য কাজ হয়ে দাড়িয়েছে। কষ্টে উপার্জিত টাকায় ভেজাল পণ্য কিনে প্রতারিত হওয়া এখন নিত্যনৈমত্তিক ঘটনা। এক্ষেত্রে নিত্য পণ্যের বাজার</span><span style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">&nbsp;হতে পারে আপনার জন্য স্বস্তির ঠিকানা।</span></p><p class=\"banglafontlarge crthemecolor\" style=\"font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"color: rgb(10, 150, 170) !important; font-size: 18px; font-weight: bolder;\">আধুনিক ও নিরাপদ এক অনলাইন বাজার ব্যবস্থার</span><span style=\"color: rgb(10, 150, 170) !important; font-size: 18px; font-weight: bolder;\">&nbsp;নাম&nbsp;</span><span style=\"color: rgb(10, 150, 170); font-size: 18px; font-weight: 700;\">নিত্যপণ্যের বাজার</span><span style=\"font-size: 18px; font-weight: bolder; color: rgb(10, 150, 170) !important;\">&nbsp;</span><span style=\"font-size: 18px; font-weight: bolder; color: rgb(10, 150, 170) !important;\">(</span><a href=\"http://nittoponnerbazar.com/\" style=\"font-size: 18px; background-color: rgb(255, 255, 255); color: rgb(10, 150, 170) !important;\">http://nittoponnerbazar.com/</a><span style=\"font-size: 18px; font-weight: bolder; color: rgb(10, 150, 170) !important;\">)</span></p><p class=\"banglafontmedium\" style=\"\"><span style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important; \">নিত্যপণ্যের সেবার</span><font color=\"#212529\" face=\"SolaimanLipi, Arial, sans-serif\">&nbsp;্মূল উদ্দেশ্য হলো বিক্রেতা/উৎপাদককে ভোক্তার কাছে পৌছে দেওয়া। যাতে করে উৎপাদক তার উৎপাদিত পণ্যের সঠিক মূল্য পেতে পারে এবং ভোক্তা বাজার মূল্যে ঝামেলাবিহীন&nbsp;</font><span style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important; font-weight: bolder;\">হোম-ডেলিভারী সার্ভিস&nbsp;</span><font color=\"#212529\" face=\"SolaimanLipi, Arial, sans-serif\">এর মাধ্যমে পণ্য ক্রয় করতে পারে।</font><br><font color=\"#212529\" face=\"SolaimanLipi, Arial, sans-serif\">এই লক্ষ্য বাস্তবায়নে ২০২০ ইং সনে কয়েকজন পরিশ্রমী এবং সাহসী উদ্যোক্তার সমন্বয়ে গঠিত হয় অনলাইন বাজার ব্যবস্থা&nbsp;</font><a href=\"http://nittoponnerbazar.com/\" style=\"color: rgb(0, 86, 179); font-family: SolaimanLipi, Arial, sans-serif !important; background-color: rgb(255, 255, 255); font-size: 18px;\">http://nittoponnerbazar.com/</a></p><p class=\"banglafontlarge crthemecolor mb-0\" style=\"font-size: 18px; font-family: SolaimanLipi, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\"><span style=\"font-weight: bolder;\">আমাদের ভিশনঃ</span></p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">ভোক্তা অধিকার সংরক্ষণে ভারসাম্যপূর্ণ বাজার ব্যবস্থা প্রতিষ্ঠা করা এবং কৃষক ও উৎপাদকের ন্যায্যমূল্য নিশ্চিত করা।</p><p class=\"banglafontlarge crthemecolor mb-0\" style=\"font-size: 18px; font-family: SolaimanLipi, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\"><span style=\"font-weight: bolder;\">আমাদের মিশনঃ</span></p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">আধুনিক ও স্বস্তিদায়ক হোম ডেলিভারী সার্ভিস প্রদান এবং প্রতিযোগীতামূলক বাজার মূল্যে মানসম্পন্ন পণ্য ভোক্তার হাতে তুলে দেওয়া।</p><p class=\"banglafontlarge crthemecolor mb-0\" style=\"font-size: 18px; font-family: SolaimanLipi, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\"><span style=\"font-weight: bolder;\">আমাদের মূল্যবোধঃ</span></p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">বিশুদ্ধতা-</span>&nbsp;আমরা আমাদের সকল ব্যবসায়িক কার্যক্রম/লেনদেন এর ক্ষেত্রে সততা, স্বচ্ছতা এবং নৈতিকতা অবলম্বন করে থাকি।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">প্রতিশ্রুতি-</span>&nbsp;আমরা বাজারের সেরা পণ্যটি সংগ্রহ করে তা ভোক্তার নিকট পৌছে দিতে অঙ্গীকারাবদ্ধ।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">ভারসাম্যপূর্ণ বাজার ব্যবস্থা-</span>&nbsp;আমরা প্রকৃত ভোক্তা এবং উৎপাদকের মধ্যে ভারসাম্যপূর্ণ বাজার ব্যবস্থা প্রতিষ্ঠাকরণে সংকল্পবদ্ধ।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">মনোহরী অভিজ্ঞতা-</span>&nbsp;আমরা সময়োপযগী আধুনিক এবং ভোক্তাবান্ধব হোম-ডেলিভারী সার্ভিস প্রদানের মাধ্যমে ভোক্তা সাধারণের হৃদয় জয় করতে সচেষ্ট ।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">প্রক্রিয়া-</span>&nbsp;আমরা বিশ্বাস, আস্থা ও দলবদ্ধভাবে কর্মসম্পাদনে উদ্বুদ্ধ ।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder;\">প্রসার-</span>&nbsp;আমরা প্রতিটি পদক্ষেপে শিক্ষাগ্রহণের চেষ্টা করি এবং সেই আলোকে নতুন পন্থা উদ্ভাবনে সচেষ্ট থাকি ।</p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\"><span style=\"font-weight: bolder; color: rgb(10, 150, 170); font-size: 18px;\">আমাদের সেবাঃ</span></p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">আমরা নিত্যপ্রয়োজনীয় প্রায় সকল কিছুই নিয়ে এসেছি আপনার দরজায়। এখন থেকে আপনার নিত্যদিনের বাজার হবে খুব দ্রুত এবং সহজ। ঘরে বসে মোবাইল অথবা ওয়েবসাইটের মাধ্যমে আমাদের কাছে অর্ডার করতে পারবেন। স্বল্প সময়ের মধ্যে আপনার কাঙ্খিত পণ্যটি আপনার ঠিকানায় পৌছে যাবে ইনশা-আল্লাহ। শাক-সবজি, মাছ-গোশত, মুদিখানা, বাথরুম সামগ্রী, প্রসাধনী, বেবী আইটেম, বেকারী, উপহার সামগ্রীসহ নানা ধরনের ক্যাটগরীতে সাজানো হয়েছে “<span style=\"\">নিত্যপণ্যের বাজার”</span><span style=\"\">&nbsp;নামক আমাদের এই অনলাইন বাজার ব্যবস্থা&nbsp;</span><a href=\"http://nittoponnerbazar.com/\" style=\"color: rgb(0, 86, 179); background-color: rgb(255, 255, 255); font-size: 18px;\">http://nittoponnerbazar.com/</a><span style=\"\">। যেখান থেকে খুব সহজেই আপনার প্রয়োজনীয় পণ্যটি ক্রয় করতে পারবেন।</span></p><p class=\"banglafontmedium\" style=\"color: rgb(33, 37, 41); font-family: SolaimanLipi, Arial, sans-serif !important;\">পণ্যের গুণগত মান যাচাইয়ের ক্ষেত্রে “<span style=\"\">নিত্যপণ্যের বাজার”</span><span style=\"\">&nbsp;সর্বোচ্চ সতর্কতা অবলম্বন করে থাকে।&nbsp;</span><span style=\"\">নিত্যপণ্যের বাজার</span><span style=\"\">&nbsp;কোন অবস্থাতেই নকল/ভেজাল পণ্য প্রদর্শন অথবা বিক্রী করে না। “</span><span style=\"\">নিত্যপণ্যের বাজার”</span><span style=\"\">&nbsp;পণ্য যাচাইয়ের ক্ষেত্রে বি.এস.টি.আই এবং অন্যান্য যেসকল প্রতিষ্ঠান/কর্তৃপক্ষ রয়েছে তাদের প্রদত্ত অনুমোদন/সার্টিফিকেট অনুসরণ করে থাকে। মোটকথা হলো ভেজালমুক্ত খাঁটি পণ্য বিক্রী করতে আমরা বদ্ধ পরিকর।</span><span style=\"\">তাই এখন থেকে&nbsp;</span><span style=\"\">নিত্যপণ্যের সেবা</span><span style=\"\">&nbsp;হোক আপনার সবচেয়ে কাছের এবং বিশ্বস্ত বাজার যা আপনার প্রতিদিনের সকল প্রয়োজন মেটাতে সর্বদা সচেষ্ট । আপনার যেকোন সুচিন্তিত পরামর্শ গুরুত্বের সাথে বিবেচনা করা হবে।</span></p><p class=\"banglafontmedium crthemecolor\" style=\"font-family: SolaimanLipi, Arial, sans-serif !important; color: rgb(10, 150, 170) !important;\"><span style=\"font-weight: bolder;\">&nbsp;নিত্যপণ্যের বাজারের</span><span style=\"font-weight: bolder; \">&nbsp;সাথেই থাকুন। ধন্যবাদ।</span></p>', '2020-01-02 18:00:00', '2020-04-30 09:17:27'),
(2, 'ডেলিভারী এবং পেমেন্ট সিস্টেম', 'ডেলিভারী-এবং-পেমেন্ট সিস্টেম', '<div class=\"col-sm-6\">\r\n                            <h3>\r\n                                <i class=\"fa fa-th\"> </i>&nbsp; লোহাগাড়া ‍স্টেশনের&nbsp; ভিতরে হলেঃ-\r\n                            </h3>\r\n\r\n                            <div class=\"col-sm-12\">\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।\r\n                                </p>\r\n                                <p>\r\n                                 <i class=\"fa fa-th\"></i>\r\n                                    ডেলিভারি চার্জ 19 টাকা।\r\n                                </p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    পণ্যের টাকা ডেলিভারি ম্যানের কাছে প্রদান করবেন।\r\n                                </p>\r\n                                <p>\r\n                                  <i class=\"fa fa-th\"></i>\r\n                                    অর্ডার কনফার্ম করার 2-3 ঘণ্টার ভিতর ডেলিভারি পাবেন।\r\n                                </p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে  ডেলিভারি চার্জ 19 টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।\r\n                                </p>\r\n                            </div>\r\n                        </div>\r\n                        <div class=\"col-sm-6\">\r\n                            <h3>\r\n                                <i class=\"fa fa-th\"> </i>&nbsp;লোহাগাড়া স্টেশনের বাহিরে হলেঃ-</h3><div class=\"col-sm-12\">\r\n                                <p>\r\n                                <i class=\"fa fa-th\"></i>&nbsp;<span style=\"\">ক্যাশ অন ডেলিভারি/হ্যান্ড টু হ্যান্ড ডেলিভারি।</span></p>\r\n\r\n                                <p>\r\n                                 <i class=\"fa fa-th\"></i>&nbsp;ডেলিভারি চার্জ ৫০ টাকা।&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;</p>\r\n                                <p>\r\n                                   <i class=\"fa fa-th\"></i>\r\n                                    বিঃদ্রঃ-<span style=\"\">ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে ডেলিভারি চার্জ 19 টাকা ডেলিভারি ম্যানকে প্রদান করতে বাধ্য থাকিবেন।</span></p>\r\n                            </div>\r\n                        </div>', '2020-01-02 18:00:00', '2020-04-30 09:18:41'),
(3, 'Replace & Refund', 'replace-refund', '<div class=\"col-sm-12\">\r\n                            <h4>\r\n                                <i class=\"fa fa-th\"> </i>\r\n                                বিক্রিত পণ্য ফেরত নেয়া হয় না তবে নিন্ম লিখিত ক্ষেত্রে পণ্য সার্ভিসিং পন্য পরিবর্তন বা মুল্য ফেরত প্রযোজ্য।\r\n                            </h4>\r\n\r\n                            <div class=\"col-sm-12\">\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   আপনার যত প্রশ্ন আছে তা বর্ননার সাথে মিলিয়ে অথবা আমাদের কাছ থেকে জেনে পন্য অর্ডার করুন।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   ছবি এবং বর্ণনার সাথে পন্যের মিল থাকলে পণ্য ফেরত নেয়া হবে না ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   তবে আপনি চাইলে আপনার গ্রহন করা পন্যের সম মুল্যের কি বা বেশি মুল্যের পণ্য নিতে পারবেন (যে টাকা বেশি হবে তা প্রদান করতে হবে ) ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    </p><p><i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    কম মুল্যের পণ্য নেয়া যাবে না ।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                   পণ্য আনা নেয়ার খরচ  আপনাকে দিতে হবে।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    যে সকল পন্যে ওয়ারেন্টি আছে তার ওয়ারেন্টি সার্ভিস আমরা প্রদান করবো।তবে কিছু কিছু ক্ষেত্রে   পন্যের ব্রান্ড আপনাকে সার্ভিস প্রদান করবে তবে সে ক্ষেত্রে আপনার নিকটস্থ সার্ভিস পয়েন্ট থেকে সার্ভিস নিতে পারবেন।\r\n                                                </p>\r\n                                                <p>\r\n                                                    <i class=\"fa  fa-arrow-circle-right \"> </i>\r\n                                                    পণ্য সার্ভিস করতে যাওয়া আসা বা পাঠানো এবং রিটার্ন করার খরজ আপনাকে বহন করতে হবে।\r\n                                                </p>\r\n                                            </div>\r\n                        </div>', '2020-01-02 18:00:00', '2020-01-03 09:20:00'),
(4, 'Contact us', 'contact-us', 'Contact us', '2020-01-02 18:00:00', NULL);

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

INSERT INTO `products` (`id`, `pcode`, `title`, `slug`, `phone`, `bkash`, `short_description`, `long_description`, `rprice`, `sprice`, `video`, `img1`, `img2`, `img3`, `img4`, `pdate`, `status`, `sts`, `created_at`, `updated_at`) VALUES
(31, '3001', 'রুপচাঁদা মাছ', 'রুপচাঁদা-মাছ', '01309748584', NULL, NULL, '<p>রুপচাঁদা মাছ (১কেজি)&nbsp;</p>', 650, 600, NULL, 'item_1588928843.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 04:50:08', '2020-05-08 03:07:23'),
(32, '3002', 'কাতলা মাছ', 'কাতলা-মাছ', '01309748584', NULL, NULL, '<p>কাতলা মাছ ( ১কেজি)&nbsp;</p>', 360, 300, NULL, 'item_1591898050.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 04:52:16', '2020-06-11 11:54:11'),
(33, '3003', 'রুইমাছ', 'রুইমাছ', '01309748584', NULL, NULL, '<p>রুই মাছ (১কেজি)&nbsp;</p>', 320, 260, NULL, 'item_1591898152.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 04:55:21', '2020-06-11 11:55:52'),
(34, '3004', 'ইলিশ মাছ', 'ইলিশ-মাছ', '01309748584', NULL, NULL, '<p>ইলিশ মাছ (১কেজি)&nbsp;</p>', 750, 700, NULL, 'item_1591898274.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 04:57:05', '2020-06-11 11:57:54'),
(36, '3005', 'মাইট্টা মাছ', 'মাইট্টা-মাছ', '01309748584', NULL, NULL, '<p>মাইট্টা মাছ ( ১কেজি)<br></p>', 380, 350, NULL, 'item_1591898430.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 04:58:55', '2020-06-11 12:00:30'),
(38, '3006', 'গলদা চিংড়ি', 'গলদা-চিংড়ি', '01309748584', NULL, NULL, '<p>গলদা চিংড়ি (১কেজি)<br></p>', 620, 560, NULL, 'item_1591898549.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:01:24', '2020-06-11 12:02:29'),
(39, '3008', 'চাদা মাছ', 'চাদা-মাছ', '01309748584', NULL, NULL, '<p>চাদা মাছ (১কেজি)<br></p>', 380, 350, NULL, 'item_1587553415.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:03:35', '2020-06-11 12:06:49'),
(40, '3009', 'পাংগাস মাছ', 'পাংগাস-মাছ', '01309748584', NULL, NULL, '<p>পাংগাস মাছ( ১কেজি)<br></p>', 180, 150, NULL, 'item_1588928589.png', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:07:51', '2020-06-11 12:07:29'),
(41, '3010', 'ছোট চিংড়ি', 'ছোট-চিংড়ি', '01309748584', NULL, NULL, '<p>ছোট চিংড়ি( ১কেজি)&nbsp;<br></p>', 650, 600, NULL, 'item_1587553821.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:10:21', '2020-06-11 12:09:00'),
(42, '3011', 'বড় তেলা পিয়া মাছ', 'বড়-তেলা-পিয়া-মাছ', '01309748584', NULL, NULL, '<p>তেলা পিয়া মাছ (১কেজি)&nbsp;<br></p>', 250, 180, NULL, 'item_1591899019.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:14:42', '2020-06-11 12:10:19'),
(43, '3012', 'ছোট তেলা পিয়া মাছ', 'ছোট-তেলা-পিয়া-মাছ', '01309748584', NULL, NULL, '<p>ছোট তেলা পিয়া মাছ (১কেজি)&nbsp;<br></p>', 180, 140, NULL, 'item_1588928708.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:17:10', '2020-06-11 12:11:06'),
(44, '3013', 'কই মাছ', 'কই-মাছ', '01309748584', NULL, NULL, '<p>কই মাছ(১কেজি)&nbsp;<br></p>', 280, 250, NULL, 'item_1591899135.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:19:18', '2020-06-11 12:12:15'),
(45, '3014', 'পুঁটি মাছ', 'পুঁটি-মাছ', '01309748584', NULL, NULL, '<p>পুঁটি মাছ( ১কেজি)<br></p>', 200, 180, NULL, 'item_1591899205.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 05:21:26', '2020-06-11 12:13:37'),
(46, '3016', 'গরুর মাংস', 'গরুর-মাংস', '01309748584', NULL, NULL, '<p style=\"\">গরুর মাংস( ১কেজি)&nbsp;<br></p>', 750, 700, NULL, 'item_1588928924.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:08:07', '2020-06-11 13:09:42'),
(47, '3021', 'ফার্মের মুরগি', 'ফার্মের-মুরগি', '01309748584', NULL, NULL, '<p>ফার্মের মুরগি(১কেজি)<br></p>', 160, 150, NULL, 'item_1591902967.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:20:05', '2020-06-11 13:16:07'),
(48, '3020', 'দেশি মুরগি', 'দেশি-মুরগি', '01309748584', NULL, NULL, '<p>দেশি মুরগি(১কেজি)<br></p>', 360, 350, NULL, 'item_1591903059.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:21:58', '2020-06-11 13:17:40'),
(49, '3019', 'ব্রয়লা মুরগি', 'ব্রয়লা-মুরগি', '01309748584', NULL, NULL, '<p>ব্রয়লা মুরগি(১কেজি)<br></p>', 280, 250, NULL, 'item_1591903113.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:32:13', '2020-06-11 13:18:33'),
(50, '3017', 'গরুর কলিজা', 'গরুর-কলিজা', '01309748584', NULL, NULL, '<p>গরুর কলিজা(১কেজি)<br></p>', 800, 770, NULL, 'item_1587558928.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:35:28', '2020-06-11 13:11:09'),
(51, '3018', 'ছাগলের গোস্ত', 'ছাগলের-গোস্ত', '01309748584', NULL, NULL, '<p>ছাগলের গোস্ত(১কেজি)<br></p>', 1050, 950, NULL, 'item_1587559064.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:37:44', '2020-06-11 13:12:09'),
(52, '3015', 'হাড্ডিসহ গরুর মাংস', 'হাড্ডিসহ-গরুর-মাংস', '01309748584', NULL, NULL, '<p>হাড্ডিসহ গরুর মাংস(১কেজি)<br></p>', 650, 600, NULL, 'item_1588928892.jpg', NULL, NULL, NULL, '2020-04-22', 'publish', 1, '2020-04-22 06:41:34', '2020-06-11 13:12:56'),
(94, '7004', 'লইট্টা শুটকি', 'লইট্টা-শুটকি', '01309748584', NULL, NULL, '<p>লইট্টা শুটকি (২৫০ গ্রাম)<br></p>', 265, 254, NULL, 'item_1587634925.png', NULL, NULL, NULL, '2020-04-23', 'publish', 1, '2020-04-23 03:42:06', '2020-04-23 04:14:20'),
(95, '7003', 'চিংড়ি শুটকি', 'চিংড়ি-শুটকি', '01309748584', NULL, NULL, '<p>চিংড়ি শুটকি ( সোনাদীয়া )----(২৫০ গ্রাম)<br></p>', 360, 350, NULL, 'item_1587635338.jpg', NULL, NULL, NULL, '2020-04-23', 'publish', 1, '2020-04-23 03:48:58', '2020-04-23 04:13:41'),
(96, '7002', 'চুরি শুটকি', 'চুরি-শুটকি', '01309748584', NULL, NULL, '<p>চুরি শুটকি(বড় শুটকি) ----(২৫০গ্রাম)<br></p>', 420, 400, NULL, 'item_1587636024.jpg', NULL, NULL, NULL, '2020-04-23', 'publish', 1, '2020-04-23 04:00:24', '2020-04-23 04:13:00'),
(97, '7001', 'ফেইস্যা শুটকি', 'ফেইস্যা-শুটকি', '01309748584', NULL, NULL, '<p>ফেইস্যা শুটকি(২৫০গ্রাম)&nbsp;<br></p>', 230, 210, NULL, 'item_1587636699.jpg', NULL, NULL, NULL, '2020-04-23', 'publish', 1, '2020-04-23 04:11:40', '2020-04-23 04:11:40'),
(114, '1001', 'পিয়াজ', 'পিয়াজ', '01309748584', NULL, NULL, '<p>পিয়াজ ( ১কেজি)&nbsp;</p>', 35, 28, NULL, 'item_1588602465.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:27:46', '2020-06-10 07:11:01'),
(115, '1003', 'রসুন', 'রসুন', '01309748584', NULL, NULL, 'রসুন ( ২৫০ গ্রাম)', 45, 42, NULL, 'item_1588602955.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:34:29', '2020-06-10 07:13:03'),
(116, '1002', 'আদা', 'আদা', '01309748584', NULL, NULL, 'আদা ( ২৫০গ্রাম)', 30, 28, NULL, 'item_1588603469.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:44:30', '2020-06-10 07:12:20'),
(117, '1004', 'কফি', 'কফি', '01309748584', NULL, NULL, 'কফি (২০০গ্রাম)&nbsp;', 500, 495, NULL, 'item_1588603685.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:48:05', '2020-05-04 08:48:05'),
(118, '1005', 'মসুর ডাল (মোটা দানা )', 'মসুর-ডাল-(মোটা-দানা-)', '01309748584', NULL, NULL, '<p>মসুর ডাল (মোটা দানা ১কেজি )<br></p>', 85, 80, NULL, 'item_1588603962.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:52:42', '2020-06-10 07:13:40'),
(119, '1006', 'মসুর ডাল ( চিকন দানা )', 'মসুর-ডাল-(-চিকন-দানা-)', '01309748584', NULL, NULL, '<p>মসুর ডাল ( চিকন দানা&nbsp; ১কেজি)&nbsp;<br></p>', 98, 92, NULL, 'item_1588604090.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:54:50', '2020-06-10 07:14:28'),
(120, '1007', 'মুগ ডাল', 'মুগ-ডাল', '01309748584', NULL, NULL, '<p>মুগ ডাল ( ১কেজি)&nbsp;<br></p>', 150, 142, NULL, 'item_1588604363.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 08:59:23', '2020-05-04 08:59:23'),
(121, '1008', 'খেসারী ডাল', 'খেসারী-ডাল', '01309748584', NULL, NULL, '<p>খেসারী ডাল (১কেজি)<br></p>', 95, 90, NULL, 'item_1588604497.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:01:37', '2020-06-10 07:15:54'),
(122, '1009', 'চানার ডাল', 'চানার-ডাল', '01309748584', NULL, NULL, '<p>চানার ডাল( ১কেজি)<br></p>', 80, 75, NULL, 'item_1588604935.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:08:55', '2020-06-10 07:16:35'),
(123, '1010', 'সাদা মুটর (চটপটির ডাল)', 'সাদা-মুটর-(চটপটির-ডাল)', '01309748584', NULL, NULL, '<p>সাদা মুটর (চটপটির ডাল)-(১কেজি)<br></p>', 50, 45, NULL, 'item_1588605178.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:12:58', '2020-05-05 03:09:50'),
(124, '1011', 'ছোলা', 'ছোলা', '01309748584', NULL, NULL, '<p>ছোলা (১কেজি)&nbsp;<br></p>', 85, 75, NULL, 'item_1588605346.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:15:46', '2020-06-10 07:17:39'),
(125, '1012', 'রাধুনী  গরম মশলা', 'রাধুনী--গরম-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী&nbsp; গরম মশলা(১৫গ্র্রাম)<br></p>', 28, 25, NULL, 'item_1588605585.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:19:45', '2020-05-04 09:19:45'),
(126, '1013', 'রাধুনী পাঁচ ফোড়ন', 'রাধুনী-পাঁচ-ফোড়ন', '01309748584', NULL, NULL, '<p>রাধুনী পাঁচ ফোড়ন&nbsp; (৫০গ্রাম)<br></p>', 25, 20, NULL, 'item_1588605772.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:22:52', '2020-06-10 07:18:51'),
(127, '1014', 'রাধুনী ধনিয়ার গুড়া', 'রাধুনী-ধনিয়ার-গুড়া', '01309748584', NULL, NULL, '<p>রাধুনী ধনিয়ার গুড়া (৫০গ্রাম)<br></p>', 20, 18, NULL, 'item_1588605999.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:26:39', '2020-05-04 09:26:39'),
(128, '1015', 'রাধুনী জিরার গুড়া', 'রাধুনী-জিরার-গুড়া', '01309748584', NULL, NULL, '<p>রাধুনী জিরার গুড়া ‘(৫০গ্রাম)<br></p>', 48, 45, NULL, 'item_1588606213.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:30:13', '2020-05-04 09:30:13'),
(129, '1016', 'রাধুনী হলুদের গুড়া', 'রাধুনী-হলুদের-গুড়া', '01309748584', NULL, NULL, '<p>রাধুনী হলুদের গুড়া (১০০গ্রাম)<br></p>', 50, 45, NULL, 'item_1588606393.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:33:13', '2020-06-10 07:19:54'),
(130, '1017', 'রাধুনী মরিচের গুড়া', 'রাধুনী-মরিচের-গুড়া', '01309748584', NULL, NULL, '<p>রাধুনী মরিচের গুড়া(৫০গ্রাম)<br></p>', 32, 30, NULL, 'item_1588606632.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:37:12', '2020-05-04 09:37:12'),
(131, '1017', 'রাধুনী মরিচের গুড়া', 'রাধুনী-মরিচের-গুড়া', '01309748584', NULL, NULL, '<p>রাধুনী মরিচের গুড়া(৫০গ্রাম)<br></p>', 32, 25, NULL, 'item_1588606785.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:39:46', '2020-06-10 07:20:40'),
(132, '1018', 'রাধুনী মুরগির মশলা', 'রাধুনী-মুরগির-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী মুরগির মশলা (২০গ্রাম)<br></p>', 18, 15, NULL, 'item_1588606934.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:42:14', '2020-05-04 09:42:14'),
(133, '1019', 'রাধুনী মাছের মশলা', 'রাধুনী-মাছের-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী মাছের মশলা (২০গ্রাম)<br></p>', 12, 10, NULL, 'item_1588607760.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 09:56:01', '2020-05-04 09:56:01'),
(134, '1020', 'রাধুনী গরুর মশলা', 'রাধুনী-গরুর-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী গরুর মশলা (১০০গ্রাম)<br></p>', 70, 65, NULL, 'item_1588608131.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:02:12', '2020-05-04 10:02:12'),
(135, '1021', 'রাধুনী চটপটির মশলা', 'রাধুনী-চটপটির-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী চটপটির মশলা (৫০গ্রাম)<br></p>', 42, 40, NULL, 'item_1588608254.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:04:14', '2020-05-04 10:04:14'),
(136, '1022', 'রাধুনী বিরিয়ানি মশলা', 'রাধুনী-বিরিয়ানি-মশলা', '01309748584', NULL, NULL, '<p>রাধুনী বিরিয়ানি মশলা (৪০গ্র্রাম)<br></p>', 55, 50, NULL, 'item_1588608420.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:07:00', '2020-05-04 10:07:00'),
(137, '1023', 'প্রান লাচ্ছা সেমাই', 'প্রান-লাচ্ছা-সেমাই', '01309748584', NULL, NULL, '<p>প্রান লাচ্ছা সেমাই (২০০গ্রাম)<br></p>', 38, 35, NULL, 'item_1588608606.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:10:06', '2020-05-04 10:10:06'),
(138, '1024', 'সেমাই', 'সেমাই', '01309748584', NULL, NULL, '<p>রাধুনী সেমাই (২০০গ্রাম)<br></p>', 42, 38, NULL, 'item_1588608809.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:13:29', '2020-06-10 07:23:38'),
(139, '1025', 'পাস্তা', 'পাস্তা', '01309748584', NULL, NULL, '<p>পাস্তা (৪০০গ্রাম)&nbsp;<br></p>', 70, 65, NULL, 'item_1588609131.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:18:51', '2020-05-04 10:18:51'),
(140, '1026', 'রাধুনী ক্ষীর মিক্স', 'রাধুনী-ক্ষীর-মিক্স', '01309748584', NULL, NULL, '<p>রাধুনী ক্ষীর মিক্স (১৫০গ্রাম)&nbsp;<br></p>', 45, 38, NULL, 'item_1588609412.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:23:32', '2020-06-10 07:24:22'),
(141, '1027', 'রাধুনী হালিম মিক্স', 'রাধুনী-হালিম-মিক্স', '01309748584', NULL, NULL, '<p>রাধুনী হালিম মিক্স (২০০গ্রাম)<br></p>', 48, 45, NULL, 'item_1588609573.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:26:13', '2020-05-04 10:26:13'),
(142, '1028', 'রাধুনী ফালুদা মিক্স', 'রাধুনী-ফালুদা-মিক্স', '01309748584', NULL, NULL, '<p>রাধুনী ফালুদা মিক্স (২৫০গ্রাম)<br></p>', 70, 58, NULL, 'item_1588609766.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:29:26', '2020-06-10 07:25:13'),
(143, '1029', 'ম্যাগী হেলদি থাই স্যুপ', 'ম্যাগী-হেলদি-থাই-স্যুপ', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">ম্যাগী হেলদি থাই স্যুপ ( ৪পিস)</span><br></p>', 150, 145, NULL, 'item_1588610215.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:36:55', '2020-05-04 10:36:55'),
(144, '1030', 'ডিম', 'ডিম', '01309748584', NULL, NULL, '<p>ডিম ( ১ডজন)&nbsp;<br></p>', 115, 95, NULL, 'item_1588610338.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:38:58', '2020-06-10 07:26:22'),
(145, '1031', 'পিউর লবণ', 'পিউর-লবণ', '01309748584', NULL, NULL, '<p>পিউর লবণ (১কেজি)&nbsp;<br></p>', 36, 30, NULL, 'item_1588610479.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:41:19', '2020-06-10 07:26:53'),
(146, '1032', 'ফ্রেশ লবণ', 'ফ্রেশ-লবণ', '01309748584', NULL, NULL, '<p>ফ্রেশ লবণ (১কেজি)<br></p>', 37, 30, NULL, 'item_1588610620.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:43:40', '2020-06-10 07:27:22'),
(147, '1033', 'চিনি', 'চিনি', '01309748584', NULL, NULL, '<p>চিনি (১কেজি)&nbsp;<br></p>', 67, 60, NULL, 'item_1588610735.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:45:36', '2020-06-10 07:27:56'),
(148, '1034', 'ফ্রেশ চিনি', 'ফ্রেশ-চিনি', '01309748584', NULL, NULL, '<p>ফ্রেশ চিনি (১কেজি)<br></p>', 75, 72, NULL, 'item_1588610890.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:48:10', '2020-05-04 10:48:10'),
(149, '1035', 'চিড়া', 'চিড়া', '01309748584', NULL, NULL, '<p>চিড়া (৫০০গ্রাম)<br></p>', 35, 25, NULL, 'item_1588611097.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:51:37', '2020-06-10 07:28:38'),
(150, '1036', 'নিডো দুধ', 'নিডো-দুধ', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">নেসলে নিডো ফরটিগ্রো ফুল ক্রিম গুঁড়া দুধ টিন (২.৫কেজি)</span><br></p>', 2320, 2290, NULL, 'item_1588611345.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 10:55:45', '2020-05-04 10:55:45'),
(151, '1037', 'মার্কস গুঁড়া দুধ পলি', 'মার্কস-গুঁড়া-দুধ-পলি', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">মার্কস গুঁড়া দুধ পলি (২৫০গ্রাম)</span><br></p>', 165, 148, NULL, 'item_1588611622.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:00:22', '2020-06-10 07:29:10'),
(152, '1038', 'মার্কস গুঁড়া দুধ পলি', 'মার্কস-গুঁড়া-দুধ-পলি', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">মার্কস গুঁড়া দুধ পলি (৫০০গ্রাম)</span><br></p>', 290, 282, NULL, 'item_1588611746.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:02:26', '2020-06-10 07:29:49'),
(153, '1039', 'আাডং তরল দুধ', 'আাডং-তরল-দুধ', '01309748584', NULL, NULL, '<p>আাডং তরল দুধ (১েকেজি)<br></p>', 85, 82, NULL, 'item_1588611902.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:05:02', '2020-06-10 07:30:20'),
(154, '1040', 'ডানো পাউডার দুধ', 'ডানো-পাউডার-দুধ', '01309748584', NULL, NULL, '<p>ডানো পাউডার দুধ (৫০০গ্রাম)<br></p>', 250, 235, NULL, 'item_1588612434.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:13:55', '2020-06-10 07:30:58'),
(155, '1041', 'কাজু বাদাম', 'কাজু-বাদাম', '01309748584', NULL, NULL, '<p>কাজু বাদাম (১০০গ্রাম)<br></p>', 175, 170, NULL, 'item_1588612648.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:17:29', '2020-05-04 11:17:29'),
(156, '1042', 'চিনা বাদাম', 'চিনা-বাদাম', '01309748584', NULL, NULL, '<p>চিনা বাদাম (১০০গ্রাম)<br></p>', 30, 15, NULL, 'item_1588612809.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:20:09', '2020-06-10 07:31:26'),
(157, '1043', 'কাট বাদাম', 'কাট-বাদাম', '01309748584', NULL, NULL, '<p>কাট বাদাম (১০০ গ্রাম)<br></p>', 105, 98, NULL, 'item_1588613055.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:24:15', '2020-05-04 11:24:15'),
(158, '1044', 'ফ্রেশ সয়াবিন তৈল ২লিটার', 'ফ্রেশ-সয়াবিন-তৈল-২লিটার', '01309748584', NULL, NULL, '<p>ফ্রেশ সয়াবিন তৈল ২লিটার<br></p>', 225, 205, NULL, 'item_1588613328.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:28:48', '2020-06-10 07:32:05'),
(159, '1045', 'রুপচাদা সয়াবিন তেল ১লিটার', 'রুপচাদা-সয়াবিন-তেল-১লিটার', '01309748584', NULL, NULL, '<p>রুপচাদা সয়াবিন তেল ১লিটার<br></p>', 115, 110, NULL, 'item_1588613482.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:31:22', '2020-05-04 11:31:22'),
(160, '1046', 'রুপচাদা সয়াবিন তেল ২লিটার', 'রুপচাদা-সয়াবিন-তেল-২লিটার', '01309748584', NULL, NULL, '<p>রুপচাদা সয়াবিন তেল ২লিটার<br></p>', 235, 220, NULL, 'item_1588613594.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:33:14', '2020-06-10 07:32:46'),
(161, '1047', 'রুপচাদা সয়াবিন তেল ৫লিটার', 'রুপচাদা-সয়াবিন-তেল-৫লিটার', '01309748584', NULL, NULL, '<p>রুপচাদা সয়াবিন তেল ৫লিটার<br></p>', 560, 550, NULL, 'item_1588613700.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:35:00', '2020-05-04 11:35:00'),
(162, '1048', 'ট্যাং', 'ট্যাং', '01309748584', NULL, NULL, '<p>ট্যাং (২৫০গ্রাম)<br></p>', 180, 170, NULL, 'item_1588614828.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:53:48', '2020-05-04 11:53:48'),
(163, '1049', 'ইস্পি ইনস্ট্যান্ট পাউডার ড্রিংক (অরেঞ্জ)', 'ইস্পি-ইনস্ট্যান্ট-পাউডার-ড্রিংক-(অরেঞ্জ)', '01309748584', NULL, NULL, '<p><span style=\"box-sizing: inherit; color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">ইস্পি ইনস্ট্যান্ট পাউডার ড্রিংক (অরেঞ্জ)-(৫০০ গ্রাম)</span><br style=\"box-sizing: inherit; font-family: Montserrat, sans-serif; font-size: medium;\"></p>', 200, 190, NULL, 'item_1588615047.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 11:57:27', '2020-05-04 11:57:27'),
(164, '1050', 'তির সয়াবিন তেল (১ কেজি)', 'তির-সয়াবিন-তেল-(১-কেজি)', '01309748584', NULL, NULL, '<p>তির সয়াবিন তেল (১ কেজি)<br></p>', 109, 105, NULL, 'item_1588615204.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:00:05', '2020-05-04 12:00:05'),
(165, '1051', 'রাধুঁনি খাঁটি সরিষার তেল(২৫০ গ্রাম)', 'রাধুঁনি-খাঁটি-সরিষার-তেল(২৫০-গ্রাম)', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">রাধুঁনি খাঁটি সরিষার তেল (২৫০ গ্রাম)</span><br></p>', 65, 60, NULL, 'item_1588615639.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:07:20', '2020-05-04 12:07:20'),
(166, '1075', 'রাধুঁনি খাঁটি সরিষার তেল (১কেজি)', 'রাধুঁনি-খাঁটি-সরিষার-তেল-(১কেজি)', '01309748584', NULL, NULL, 'রাধুঁনি খাঁটি সরিষার তেল (১কেজি)', 225, 220, NULL, 'item_1588615761.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:09:21', '2020-05-04 12:09:21'),
(167, '1052', 'মেগি নুডলস (৪ টি প্যাক)', 'মেগি-নুডলস-(৪-টি-প্যাক)', '01309748584', NULL, NULL, '<p>মেগি নুডলস (৪ টি প্যাক)<br></p>', 70, 66, NULL, 'item_1588616088.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:14:48', '2020-05-04 12:14:48'),
(168, '1053', 'মি. নুডলস (১২ প্যাক)', 'মি.-নুডলস-(১২-প্যাক)', '01309748584', NULL, NULL, '<p>মি. নুডলস (১২ প্যাক)<br></p>', 140, 135, NULL, 'item_1588616249.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:17:29', '2020-05-04 12:17:29'),
(169, '1054', 'প্রান হট টমেটো সস', 'প্রান-হট-টমেটো-সস', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">প্রান হট টমেটো সস (৩৪০গ্রাম)</span><br></p>', 95, 92, NULL, 'item_1588616418.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:20:18', '2020-05-04 12:20:18'),
(170, '1055', 'বিডি হট টমেটো সস', 'বিডি-হট-টমেটো-সস', '01309748584', NULL, NULL, '<p><span style=\"color: rgb(120, 120, 120); font-family: Montserrat, sans-serif; font-size: 24px;\">বিডি হট টমেটো সস(৩৪০ গ্রাম)</span><br></p>', 95, 92, NULL, 'item_1588616543.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:22:23', '2020-05-04 12:22:23'),
(171, '1056', 'এম কে গোসালস গাওয়া ঘি (২০০ গ্রাম)', 'এম-কে-গোসালস-গাওয়া-ঘি-(২০০-গ্রাম)', '01309748584', NULL, NULL, '<p>এম কে গোসালস গাওয়া ঘি (২০০ গ্রাম)<br></p>', 85, 80, NULL, 'item_1588616762.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:26:02', '2020-05-04 12:26:02'),
(172, '1057', 'প্রান ঘি(৪০০ গ্রাম)', 'প্রান-ঘি(৪০০-গ্রাম)', '01309748584', NULL, NULL, '<p>প্রান ঘি(৪০০ গ্রাম)<br></p>', 470, 460, NULL, 'item_1588616957.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:29:17', '2020-05-04 12:29:17'),
(173, '1058', 'ইস্পাহানি চা-পাতা (৪০০ গ্রাম)', 'ইস্পাহানি-চা-পাতা-(৪০০-গ্রাম)', '01309748584', NULL, NULL, '<p>ইস্পাহানি চা-পাতা (৪০০ গ্রাম)<br></p>', 220, 215, NULL, 'item_1588617158.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:32:38', '2020-05-04 12:32:38'),
(174, '1059', 'সিলন চা-পাতা (২০০গ্রাম)', 'সিলন-চা-পাতা-(২০০গ্রাম)', '01309748584', NULL, NULL, '<p>সিলন চা-পাতা (২০০গ্রাম)<br></p>', 110, 105, NULL, 'item_1588617304.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:35:04', '2020-05-04 12:35:04'),
(175, '1060', 'তাজা চ-পাতা (৪০০ গ্রাম)', 'তাজা-চ-পাতা-(৪০০-গ্রাম)', '01309748584', NULL, NULL, '<p>তাজা চ-পাতা (৪০০ গ্রাম)<br></p>', 210, 205, NULL, 'item_1588617478.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:37:58', '2020-05-04 12:37:58'),
(176, '1061', 'পউর সুজি', 'পউর-সুজি', '01309748584', NULL, NULL, '<p>পউর সুজি (১কেজি)<br></p>', 65, 60, NULL, 'item_1588617683.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:41:23', '2020-05-04 12:41:23'),
(177, '1062', 'ফ্রেশ সুজি (১কেজি)', 'ফ্রেশ-সুজি-(১কেজি)', '01309748584', NULL, NULL, '<p>ফ্রেশ সুজি (১কেজি)<br></p>', 65, 62, NULL, 'item_1588618107.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:48:27', '2020-05-04 12:48:27'),
(178, '1063', 'বসুন্ধরা আটা(১ কেজি)', 'বসুন্ধরা-আটা(১-কেজি)', '01309748584', NULL, NULL, '<p>বসুন্ধরা আটা(১ কেজি)<br></p>', 36, 34, NULL, 'item_1588618275.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:51:15', '2020-05-04 12:51:15'),
(179, '1064', 'তির আটা (১কেজি)', 'তির-আটা-(১কেজি)', '01309748584', NULL, NULL, '<p>তির আটা (১কেজি)&nbsp;<br></p>', 37, 35, NULL, 'item_1588618377.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:52:57', '2020-05-04 12:52:57'),
(180, '1065', 'ইফাদ ময়দা  (১কেজি)', 'ইফাদ-ময়দা--(১কেজি)', '01309748584', NULL, NULL, '<p>তির আটা (১কেজি)&nbsp;<br></p>', 48, 46, NULL, 'item_1588618445.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:54:05', '2020-05-04 12:54:05'),
(181, '1066', 'তির ময়দা(১কেজি)', 'তির-ময়দা(১কেজি)', '01309748584', NULL, NULL, '<p>তির ময়দা(১কেজি)</p><p><br></p>', 48, 46, NULL, 'item_1588618518.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:55:18', '2020-05-04 12:55:18'),
(182, '1067', 'বসুন্ধরা ময়দা (১কেজি)', 'বসুন্ধরা-ময়দা-(১কেজি)', '01309748584', NULL, NULL, '<p>বসুন্ধরা ময়দা (১কেজি)<br></p>', 48, 46, NULL, 'item_1588618607.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:56:47', '2020-05-04 12:56:47'),
(183, '1068', 'আতপ মিনিকেট চাল', 'আতপ-মিনিকেট-চাল', '01309748584', NULL, NULL, '<p>আতপ মিনিকেট চাল (১কেজি)<br></p>', 60, 58, NULL, 'item_1588618751.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 12:59:11', '2020-05-04 12:59:11'),
(184, '1069', 'চিনি গুড়া চাল', 'চিনি-গুড়া-চাল', '01309748584', NULL, NULL, '<p>চিনি গুড়া চাল(১কেজি)<br></p>', 112, 108, NULL, 'item_1588618850.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:00:50', '2020-05-04 13:00:50'),
(185, '1070', 'কাটারিভোক চাল', 'কাটারিভোক-চাল', '01309748584', NULL, NULL, '<p>কাটারিভোক চাল(১কেজি)<br></p>', 102, 98, NULL, 'item_1588618983.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:03:03', '2020-05-04 13:03:03'),
(186, '1071', 'চাষী চিনি গুড়া চাল', 'চাষী-চিনি-গুড়া-চাল', '01309748584', NULL, NULL, '<p>চাষী চিনি গুড়া চাল (১কেজি)<br></p>', 135, 130, NULL, 'item_1588619137.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:05:37', '2020-05-04 13:05:37'),
(187, '1072', 'গ্ল্যাক্সোজ ডি', 'গ্ল্যাক্সোজ-ডি', '01309748584', NULL, NULL, '<p>গ্ল্যাক্সোজ ডি (৪০০গ্রাম)&nbsp;<br></p>', 155, 147, NULL, 'item_1588619324.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:08:44', '2020-05-04 13:08:44'),
(188, '1073', 'হরলিক্স রিফিল', 'হরলিক্স-রিফিল', '01309748584', NULL, NULL, '<p>হরলিক্স রিফিল(৫৫০গ্রাম)<br></p>', 385, 380, NULL, 'item_1588619470.jpg', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:11:10', '2020-05-04 13:11:10'),
(189, '1074', 'নারিকেল', 'নারিকেল', '01309748584', NULL, NULL, '<p>নারিকেল (১টি)<br></p>', 70, 65, NULL, 'item_1588619552.png', NULL, NULL, NULL, '2020-05-04', 'publish', 1, '2020-05-04 13:12:33', '2020-05-04 13:12:33'),
(190, '2001', 'ঝিঙ্গা', 'ঝিঙ্গা', '01309748584', NULL, NULL, '<p>ঝিঙ্গা (১কেজি)</p>', 35, 30, NULL, 'item_1588925742.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:15:43', '2020-06-10 07:35:23'),
(191, '2002', 'পেঁপে', 'পেঁপে', '01309748584', NULL, NULL, '<p>পেঁপে (১কেজি)<br></p>', 35, 30, NULL, 'item_1588925895.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:18:15', '2020-05-08 02:18:15'),
(192, '2003', 'কাকরল', 'কাকরল', '01309748584', NULL, NULL, '<p>কাকরল (১কেজি)&nbsp;<br></p>', 55, 40, NULL, 'item_1588926093.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:21:33', '2020-06-10 07:36:15'),
(193, '2004', 'তিত করলা', 'তিত-করলা', '01309748584', NULL, NULL, '<p>তিত করলা (১কেজি)<br></p>', 35, 30, NULL, 'item_1588926212.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:23:32', '2020-05-08 02:23:32'),
(194, '2005', 'কচুর লতি', 'কচুর-লতি', '01309748584', NULL, NULL, '<p>কচুর লতি (১কেজি)<br></p>', 55, 35, NULL, 'item_1588926369.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:26:09', '2020-06-10 07:37:36'),
(195, '2006', 'পুদিনা পাতা', 'পুদিনা-পাতা', '01309748584', NULL, NULL, '<p>পুদিনা পাতা(১বান্ডেল)<br></p>', 10, 10, NULL, 'item_1588926496.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:28:16', '2020-05-08 02:28:16'),
(196, '2007', 'লেবু', 'লেবু', '01309748584', NULL, NULL, '<p>লেবু (১টি)&nbsp;<br></p>', 8, 5, NULL, 'item_1588926647.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:30:47', '2020-06-10 07:38:10'),
(197, '2008', 'বেগুন', 'বেগুন', '01309748584', NULL, NULL, '<p>বেগুন (১কেজি)<br></p>', 40, 30, NULL, 'item_1588926784.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:33:04', '2020-06-10 07:39:09'),
(198, '2009', 'চিচিঙ্গা ( কইড়া)', 'চিচিঙ্গা-(-কইড়া)', '01309748584', NULL, NULL, '<p>চিচিঙ্গা ( কইড়া) (১কেজি)<br></p>', 35, 30, NULL, 'item_1588926885.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:34:45', '2020-05-08 02:34:45'),
(199, '2010', 'গাজর', 'গাজর', '01309748584', NULL, NULL, '<p>গাজর (১কেজি)&nbsp;<br></p>', 120, 110, NULL, 'item_1588926965.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:36:05', '2020-06-10 07:40:20'),
(200, '2011', 'শশা', 'শশা', '01309748584', NULL, NULL, '<p>শশা (১কেজি)<br></p>', 35, 30, NULL, 'item_1588927063.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:37:43', '2020-06-10 07:40:54'),
(201, '2012', 'ধনিয়া পাতা', 'ধনিয়া-পাতা', '01309748584', NULL, NULL, '<p>ধনিয়া পাতা(১বান্ডেল)<br></p>', 10, 10, NULL, 'item_1588927154.png', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:39:14', '2020-05-08 02:39:14'),
(202, '2013', 'ললতি আলু', 'ললতি-আলু', '01309748584', NULL, NULL, '<p>ললতি আলু (১কেজি)<br></p>', 35, 30, NULL, 'item_1588927326.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:42:06', '2020-05-08 02:42:06'),
(203, '2014', 'বরবটি', 'বরবটি', '01309748584', NULL, NULL, '<p>বরবটি (১কেজি)&nbsp;<br></p>', 35, 30, NULL, 'item_1588927422.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:43:42', '2020-05-08 02:43:42'),
(204, '2015', 'মিষ্টি কুমড়া', 'মিষ্টি-কুমড়া', '01309748584', NULL, NULL, '<p>মিষ্টি কুমড়া (১কেজি)<br></p>', 35, 30, NULL, 'item_1588927505.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:45:05', '2020-05-08 02:45:05'),
(205, '2016', 'লাউ', 'লাউ', '01309748584', NULL, NULL, '<p>লাউ (১কেজি)&nbsp;<br></p>', 25, 20, NULL, 'item_1588927619.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:46:59', '2020-05-08 02:46:59'),
(207, '2017', 'কাঁচা মরিচ', 'কাঁচা-মরিচ', '01309748584', NULL, NULL, '<p>কাঁচা মরিচ(১কেজি)<br></p>', 45, 40, NULL, 'item_1588928000.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:53:20', '2020-05-08 02:53:20'),
(208, '2018', 'টমেটু', 'টমেটু', '01309748584', NULL, NULL, '<p>টমেটু(১কেজি)&nbsp;<br></p>', 40, 30, NULL, 'item_1588928081.png', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:54:41', '2020-06-10 07:44:42'),
(209, '2019', 'ডেরস', 'ডেরস', '01309748584', NULL, NULL, '<p>ডেরস(১কেজি)<br></p>', 50, 40, NULL, 'item_1588928156.jpg', NULL, NULL, NULL, '2020-05-08', 'publish', 1, '2020-05-08 02:55:56', '2020-06-10 07:45:29'),
(210, '3007', 'গলদা চিংড়ি (ছোট)', 'গলদা-চিংড়ি-(ছোট)', '01309748584', NULL, NULL, '<p>গলদা চিংড়ি (ছোট) ১ কেজি<br></p>', 550, 500, NULL, 'item_1591902209.jpg', NULL, NULL, NULL, '2020-06-11', 'publish', 1, '2020-06-11 13:03:29', '2020-06-11 13:03:29');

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
(111, 97, 14, '2020-04-23 04:11:40', '2020-04-23 04:11:40'),
(112, 97, 19, '2020-04-23 04:11:40', '2020-04-23 04:11:40'),
(113, 96, 14, '2020-04-23 04:13:00', '2020-04-23 04:13:00'),
(114, 96, 19, '2020-04-23 04:13:00', '2020-04-23 04:13:00'),
(115, 95, 14, '2020-04-23 04:13:41', '2020-04-23 04:13:41'),
(116, 95, 19, '2020-04-23 04:13:41', '2020-04-23 04:13:41'),
(117, 94, 14, '2020-04-23 04:14:20', '2020-04-23 04:14:20'),
(118, 94, 19, '2020-04-23 04:14:20', '2020-04-23 04:14:20'),
(196, 117, 5, '2020-05-04 08:48:05', '2020-05-04 08:48:05'),
(211, 125, 1, '2020-05-04 09:19:45', '2020-05-04 09:19:45'),
(212, 125, 9, '2020-05-04 09:19:45', '2020-05-04 09:19:45'),
(215, 127, 1, '2020-05-04 09:26:39', '2020-05-04 09:26:39'),
(216, 127, 9, '2020-05-04 09:26:39', '2020-05-04 09:26:39'),
(217, 128, 1, '2020-05-04 09:30:13', '2020-05-04 09:30:13'),
(218, 128, 9, '2020-05-04 09:30:13', '2020-05-04 09:30:13'),
(221, 130, 1, '2020-05-04 09:37:12', '2020-05-04 09:37:12'),
(222, 130, 9, '2020-05-04 09:37:12', '2020-05-04 09:37:12'),
(225, 132, 1, '2020-05-04 09:42:14', '2020-05-04 09:42:14'),
(226, 132, 9, '2020-05-04 09:42:14', '2020-05-04 09:42:14'),
(227, 133, 1, '2020-05-04 09:56:01', '2020-05-04 09:56:01'),
(228, 133, 9, '2020-05-04 09:56:01', '2020-05-04 09:56:01'),
(229, 134, 1, '2020-05-04 10:02:12', '2020-05-04 10:02:12'),
(230, 134, 9, '2020-05-04 10:02:12', '2020-05-04 10:02:12'),
(231, 135, 1, '2020-05-04 10:04:14', '2020-05-04 10:04:14'),
(232, 135, 9, '2020-05-04 10:04:14', '2020-05-04 10:04:14'),
(233, 136, 1, '2020-05-04 10:07:00', '2020-05-04 10:07:00'),
(234, 136, 9, '2020-05-04 10:07:00', '2020-05-04 10:07:00'),
(235, 137, 1, '2020-05-04 10:10:06', '2020-05-04 10:10:06'),
(236, 137, 6, '2020-05-04 10:10:06', '2020-05-04 10:10:06'),
(239, 139, 6, '2020-05-04 10:18:51', '2020-05-04 10:18:51'),
(242, 141, 1, '2020-05-04 10:26:13', '2020-05-04 10:26:13'),
(243, 141, 11, '2020-05-04 10:26:13', '2020-05-04 10:26:13'),
(246, 143, 1, '2020-05-04 10:36:55', '2020-05-04 10:36:55'),
(247, 143, 6, '2020-05-04 10:36:55', '2020-05-04 10:36:55'),
(256, 148, 1, '2020-05-04 10:48:10', '2020-05-04 10:48:10'),
(257, 148, 10, '2020-05-04 10:48:10', '2020-05-04 10:48:10'),
(260, 150, 5, '2020-05-04 10:55:46', '2020-05-04 10:55:46'),
(269, 155, 1, '2020-05-04 11:17:29', '2020-05-04 11:17:29'),
(270, 155, 12, '2020-05-04 11:17:29', '2020-05-04 11:17:29'),
(273, 157, 1, '2020-05-04 11:24:15', '2020-05-04 11:24:15'),
(274, 157, 12, '2020-05-04 11:24:15', '2020-05-04 11:24:15'),
(277, 159, 1, '2020-05-04 11:31:22', '2020-05-04 11:31:22'),
(278, 159, 7, '2020-05-04 11:31:22', '2020-05-04 11:31:22'),
(281, 161, 1, '2020-05-04 11:35:00', '2020-05-04 11:35:00'),
(282, 161, 7, '2020-05-04 11:35:00', '2020-05-04 11:35:00'),
(285, 162, 24, '2020-05-04 11:53:48', '2020-05-04 11:53:48'),
(286, 163, 24, '2020-05-04 11:57:27', '2020-05-04 11:57:27'),
(287, 164, 1, '2020-05-04 12:00:05', '2020-05-04 12:00:05'),
(288, 164, 7, '2020-05-04 12:00:05', '2020-05-04 12:00:05'),
(289, 165, 1, '2020-05-04 12:07:20', '2020-05-04 12:07:20'),
(290, 165, 7, '2020-05-04 12:07:20', '2020-05-04 12:07:20'),
(291, 166, 1, '2020-05-04 12:09:21', '2020-05-04 12:09:21'),
(292, 166, 7, '2020-05-04 12:09:21', '2020-05-04 12:09:21'),
(293, 167, 6, '2020-05-04 12:14:48', '2020-05-04 12:14:48'),
(294, 168, 1, '2020-05-04 12:17:29', '2020-05-04 12:17:29'),
(295, 168, 6, '2020-05-04 12:17:29', '2020-05-04 12:17:29'),
(296, 169, 1, '2020-05-04 12:20:18', '2020-05-04 12:20:18'),
(297, 169, 13, '2020-05-04 12:20:18', '2020-05-04 12:20:18'),
(298, 170, 1, '2020-05-04 12:22:23', '2020-05-04 12:22:23'),
(299, 170, 13, '2020-05-04 12:22:23', '2020-05-04 12:22:23'),
(300, 171, 1, '2020-05-04 12:26:02', '2020-05-04 12:26:02'),
(301, 171, 5, '2020-05-04 12:26:02', '2020-05-04 12:26:02'),
(302, 172, 1, '2020-05-04 12:29:17', '2020-05-04 12:29:17'),
(303, 172, 5, '2020-05-04 12:29:17', '2020-05-04 12:29:17'),
(304, 173, 1, '2020-05-04 12:32:38', '2020-05-04 12:32:38'),
(305, 173, 5, '2020-05-04 12:32:38', '2020-05-04 12:32:38'),
(306, 174, 1, '2020-05-04 12:35:04', '2020-05-04 12:35:04'),
(307, 174, 5, '2020-05-04 12:35:04', '2020-05-04 12:35:04'),
(308, 175, 1, '2020-05-04 12:37:58', '2020-05-04 12:37:58'),
(309, 175, 5, '2020-05-04 12:37:58', '2020-05-04 12:37:58'),
(310, 176, 1, '2020-05-04 12:41:23', '2020-05-04 12:41:23'),
(311, 176, 3, '2020-05-04 12:41:23', '2020-05-04 12:41:23'),
(312, 177, 1, '2020-05-04 12:48:27', '2020-05-04 12:48:27'),
(313, 177, 3, '2020-05-04 12:48:27', '2020-05-04 12:48:27'),
(314, 178, 1, '2020-05-04 12:51:15', '2020-05-04 12:51:15'),
(315, 178, 3, '2020-05-04 12:51:15', '2020-05-04 12:51:15'),
(316, 179, 1, '2020-05-04 12:52:57', '2020-05-04 12:52:57'),
(317, 179, 3, '2020-05-04 12:52:57', '2020-05-04 12:52:57'),
(318, 180, 1, '2020-05-04 12:54:05', '2020-05-04 12:54:05'),
(319, 180, 3, '2020-05-04 12:54:05', '2020-05-04 12:54:05'),
(320, 181, 1, '2020-05-04 12:55:18', '2020-05-04 12:55:18'),
(321, 181, 3, '2020-05-04 12:55:18', '2020-05-04 12:55:18'),
(322, 182, 1, '2020-05-04 12:56:47', '2020-05-04 12:56:47'),
(323, 182, 3, '2020-05-04 12:56:47', '2020-05-04 12:56:47'),
(324, 183, 1, '2020-05-04 12:59:11', '2020-05-04 12:59:11'),
(325, 183, 2, '2020-05-04 12:59:11', '2020-05-04 12:59:11'),
(326, 184, 1, '2020-05-04 13:00:50', '2020-05-04 13:00:50'),
(327, 184, 2, '2020-05-04 13:00:50', '2020-05-04 13:00:50'),
(328, 185, 1, '2020-05-04 13:03:03', '2020-05-04 13:03:03'),
(329, 186, 1, '2020-05-04 13:05:37', '2020-05-04 13:05:37'),
(330, 186, 2, '2020-05-04 13:05:37', '2020-05-04 13:05:37'),
(331, 187, 24, '2020-05-04 13:08:44', '2020-05-04 13:08:44'),
(332, 188, 24, '2020-05-04 13:11:10', '2020-05-04 13:11:10'),
(333, 189, 1, '2020-05-04 13:12:33', '2020-05-04 13:12:33'),
(334, 189, 12, '2020-05-04 13:12:33', '2020-05-04 13:12:33'),
(335, 123, 1, '2020-05-05 03:09:50', '2020-05-05 03:09:50'),
(336, 123, 8, '2020-05-05 03:09:50', '2020-05-05 03:09:50'),
(339, 191, 14, '2020-05-08 02:18:15', '2020-05-08 02:18:15'),
(340, 191, 15, '2020-05-08 02:18:15', '2020-05-08 02:18:15'),
(343, 193, 14, '2020-05-08 02:23:32', '2020-05-08 02:23:32'),
(344, 193, 15, '2020-05-08 02:23:32', '2020-05-08 02:23:32'),
(347, 195, 14, '2020-05-08 02:28:16', '2020-05-08 02:28:16'),
(348, 195, 15, '2020-05-08 02:28:16', '2020-05-08 02:28:16'),
(353, 198, 14, '2020-05-08 02:34:45', '2020-05-08 02:34:45'),
(354, 198, 15, '2020-05-08 02:34:45', '2020-05-08 02:34:45'),
(359, 201, 14, '2020-05-08 02:39:14', '2020-05-08 02:39:14'),
(360, 201, 15, '2020-05-08 02:39:14', '2020-05-08 02:39:14'),
(361, 202, 14, '2020-05-08 02:42:06', '2020-05-08 02:42:06'),
(362, 202, 15, '2020-05-08 02:42:07', '2020-05-08 02:42:07'),
(363, 203, 14, '2020-05-08 02:43:42', '2020-05-08 02:43:42'),
(364, 203, 15, '2020-05-08 02:43:42', '2020-05-08 02:43:42'),
(365, 204, 14, '2020-05-08 02:45:05', '2020-05-08 02:45:05'),
(366, 204, 15, '2020-05-08 02:45:05', '2020-05-08 02:45:05'),
(367, 205, 14, '2020-05-08 02:46:59', '2020-05-08 02:46:59'),
(368, 205, 15, '2020-05-08 02:46:59', '2020-05-08 02:46:59'),
(371, 207, 14, '2020-05-08 02:53:20', '2020-05-08 02:53:20'),
(372, 207, 15, '2020-05-08 02:53:20', '2020-05-08 02:53:20'),
(382, 31, 16, '2020-05-08 03:07:23', '2020-05-08 03:07:23'),
(385, 114, 1, '2020-06-10 07:11:01', '2020-06-10 07:11:01'),
(386, 114, 4, '2020-06-10 07:11:01', '2020-06-10 07:11:01'),
(387, 116, 1, '2020-06-10 07:12:20', '2020-06-10 07:12:20'),
(388, 116, 4, '2020-06-10 07:12:20', '2020-06-10 07:12:20'),
(389, 115, 1, '2020-06-10 07:13:03', '2020-06-10 07:13:03'),
(390, 115, 4, '2020-06-10 07:13:03', '2020-06-10 07:13:03'),
(391, 118, 1, '2020-06-10 07:13:40', '2020-06-10 07:13:40'),
(392, 118, 8, '2020-06-10 07:13:40', '2020-06-10 07:13:40'),
(393, 119, 1, '2020-06-10 07:14:28', '2020-06-10 07:14:28'),
(394, 119, 8, '2020-06-10 07:14:28', '2020-06-10 07:14:28'),
(395, 120, 1, '2020-06-10 07:15:07', '2020-06-10 07:15:07'),
(396, 120, 8, '2020-06-10 07:15:07', '2020-06-10 07:15:07'),
(397, 121, 1, '2020-06-10 07:15:54', '2020-06-10 07:15:54'),
(398, 121, 8, '2020-06-10 07:15:54', '2020-06-10 07:15:54'),
(399, 122, 1, '2020-06-10 07:16:35', '2020-06-10 07:16:35'),
(400, 122, 8, '2020-06-10 07:16:35', '2020-06-10 07:16:35'),
(401, 124, 1, '2020-06-10 07:17:39', '2020-06-10 07:17:39'),
(402, 124, 8, '2020-06-10 07:17:39', '2020-06-10 07:17:39'),
(403, 126, 1, '2020-06-10 07:18:51', '2020-06-10 07:18:51'),
(404, 126, 9, '2020-06-10 07:18:51', '2020-06-10 07:18:51'),
(405, 129, 1, '2020-06-10 07:19:54', '2020-06-10 07:19:54'),
(406, 129, 9, '2020-06-10 07:19:54', '2020-06-10 07:19:54'),
(407, 131, 1, '2020-06-10 07:20:40', '2020-06-10 07:20:40'),
(408, 131, 9, '2020-06-10 07:20:40', '2020-06-10 07:20:40'),
(409, 138, 1, '2020-06-10 07:23:38', '2020-06-10 07:23:38'),
(410, 138, 6, '2020-06-10 07:23:38', '2020-06-10 07:23:38'),
(411, 140, 1, '2020-06-10 07:24:22', '2020-06-10 07:24:22'),
(412, 140, 11, '2020-06-10 07:24:22', '2020-06-10 07:24:22'),
(413, 142, 1, '2020-06-10 07:25:13', '2020-06-10 07:25:13'),
(414, 142, 11, '2020-06-10 07:25:13', '2020-06-10 07:25:13'),
(415, 144, 1, '2020-06-10 07:26:22', '2020-06-10 07:26:22'),
(416, 144, 10, '2020-06-10 07:26:22', '2020-06-10 07:26:22'),
(417, 145, 1, '2020-06-10 07:26:53', '2020-06-10 07:26:53'),
(418, 145, 10, '2020-06-10 07:26:53', '2020-06-10 07:26:53'),
(419, 146, 1, '2020-06-10 07:27:22', '2020-06-10 07:27:22'),
(420, 146, 10, '2020-06-10 07:27:22', '2020-06-10 07:27:22'),
(421, 147, 1, '2020-06-10 07:27:56', '2020-06-10 07:27:56'),
(422, 147, 10, '2020-06-10 07:27:56', '2020-06-10 07:27:56'),
(423, 149, 1, '2020-06-10 07:28:38', '2020-06-10 07:28:38'),
(424, 149, 12, '2020-06-10 07:28:38', '2020-06-10 07:28:38'),
(425, 151, 1, '2020-06-10 07:29:10', '2020-06-10 07:29:10'),
(426, 151, 5, '2020-06-10 07:29:10', '2020-06-10 07:29:10'),
(427, 152, 1, '2020-06-10 07:29:49', '2020-06-10 07:29:49'),
(428, 152, 5, '2020-06-10 07:29:49', '2020-06-10 07:29:49'),
(429, 153, 1, '2020-06-10 07:30:21', '2020-06-10 07:30:21'),
(430, 153, 5, '2020-06-10 07:30:21', '2020-06-10 07:30:21'),
(431, 154, 1, '2020-06-10 07:30:58', '2020-06-10 07:30:58'),
(432, 154, 5, '2020-06-10 07:30:58', '2020-06-10 07:30:58'),
(433, 156, 1, '2020-06-10 07:31:26', '2020-06-10 07:31:26'),
(434, 156, 12, '2020-06-10 07:31:26', '2020-06-10 07:31:26'),
(435, 158, 1, '2020-06-10 07:32:05', '2020-06-10 07:32:05'),
(436, 158, 7, '2020-06-10 07:32:05', '2020-06-10 07:32:05'),
(437, 160, 1, '2020-06-10 07:32:46', '2020-06-10 07:32:46'),
(438, 160, 7, '2020-06-10 07:32:46', '2020-06-10 07:32:46'),
(439, 190, 14, '2020-06-10 07:35:23', '2020-06-10 07:35:23'),
(440, 190, 15, '2020-06-10 07:35:23', '2020-06-10 07:35:23'),
(441, 192, 14, '2020-06-10 07:36:15', '2020-06-10 07:36:15'),
(442, 192, 15, '2020-06-10 07:36:15', '2020-06-10 07:36:15'),
(443, 194, 14, '2020-06-10 07:37:36', '2020-06-10 07:37:36'),
(444, 194, 15, '2020-06-10 07:37:36', '2020-06-10 07:37:36'),
(445, 196, 14, '2020-06-10 07:38:10', '2020-06-10 07:38:10'),
(446, 196, 15, '2020-06-10 07:38:10', '2020-06-10 07:38:10'),
(447, 197, 14, '2020-06-10 07:39:09', '2020-06-10 07:39:09'),
(448, 197, 15, '2020-06-10 07:39:09', '2020-06-10 07:39:09'),
(449, 199, 14, '2020-06-10 07:40:20', '2020-06-10 07:40:20'),
(450, 199, 15, '2020-06-10 07:40:20', '2020-06-10 07:40:20'),
(451, 200, 14, '2020-06-10 07:40:54', '2020-06-10 07:40:54'),
(452, 200, 15, '2020-06-10 07:40:54', '2020-06-10 07:40:54'),
(453, 208, 14, '2020-06-10 07:44:42', '2020-06-10 07:44:42'),
(454, 208, 15, '2020-06-10 07:44:42', '2020-06-10 07:44:42'),
(455, 209, 14, '2020-06-10 07:45:29', '2020-06-10 07:45:29'),
(456, 209, 15, '2020-06-10 07:45:29', '2020-06-10 07:45:29'),
(457, 32, 16, '2020-06-11 11:54:11', '2020-06-11 11:54:11'),
(458, 33, 16, '2020-06-11 11:55:52', '2020-06-11 11:55:52'),
(459, 34, 16, '2020-06-11 11:57:54', '2020-06-11 11:57:54'),
(460, 36, 16, '2020-06-11 12:00:30', '2020-06-11 12:00:30'),
(461, 38, 16, '2020-06-11 12:02:29', '2020-06-11 12:02:29'),
(462, 39, 16, '2020-06-11 12:06:49', '2020-06-11 12:06:49'),
(463, 40, 16, '2020-06-11 12:07:29', '2020-06-11 12:07:29'),
(464, 41, 16, '2020-06-11 12:09:00', '2020-06-11 12:09:00'),
(465, 42, 16, '2020-06-11 12:10:19', '2020-06-11 12:10:19'),
(466, 43, 16, '2020-06-11 12:11:06', '2020-06-11 12:11:06'),
(467, 44, 16, '2020-06-11 12:12:15', '2020-06-11 12:12:15'),
(469, 45, 16, '2020-06-11 12:13:37', '2020-06-11 12:13:37'),
(470, 210, 14, '2020-06-11 13:03:29', '2020-06-11 13:03:29'),
(471, 210, 16, '2020-06-11 13:03:29', '2020-06-11 13:03:29'),
(473, 46, 17, '2020-06-11 13:09:42', '2020-06-11 13:09:42'),
(474, 50, 17, '2020-06-11 13:11:09', '2020-06-11 13:11:09'),
(475, 51, 17, '2020-06-11 13:12:09', '2020-06-11 13:12:09'),
(476, 52, 17, '2020-06-11 13:12:56', '2020-06-11 13:12:56'),
(477, 47, 18, '2020-06-11 13:16:07', '2020-06-11 13:16:07'),
(478, 48, 18, '2020-06-11 13:17:40', '2020-06-11 13:17:40'),
(479, 49, 18, '2020-06-11 13:18:33', '2020-06-11 13:18:33');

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
(5, '1st Banner', 'image/banner/banner_208.jpeg', 1, 1, '2020-04-22 00:33:15', '2020-04-22 00:33:15'),
(13, '5th banner', 'image/banner/banner_701.jpeg', 5, 1, '2020-04-25 21:36:55', '2020-04-25 21:36:55'),
(14, '6th banner', 'image/banner/banner_293.jpeg', 6, 1, '2020-04-25 21:37:21', '2020-04-25 21:37:21'),
(15, '5th banner', 'image/banner/banner_584.jpeg', 7, 1, '2020-06-11 14:09:55', '2020-06-11 14:09:55'),
(16, '5th banner', 'image/banner/banner_666.jpeg', 8, 1, '2020-06-11 14:10:41', '2020-06-11 14:10:41'),
(17, '6th banner', 'image/banner/banner_617.jpeg', 9, 1, '2020-06-11 14:11:07', '2020-06-11 14:11:07');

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
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$zFOvZwQH3VcUVwvJGw2IIuf4hXJ/PfXQ9Oc4EiXVQpkfkc9iUE3U.', 'ezZqf1Jce1n7q6yHBioKeAjMuhq7V0XLuELZlWf4kdLsVvvuDWSZdVe8hmVz', '2019-12-12 12:26:08', '2020-06-18 09:29:11');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `hotdeals`
--
ALTER TABLE `hotdeals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=320;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3402;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `notifysettings`
--
ALTER TABLE `notifysettings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT for table `products_categories`
--
ALTER TABLE `products_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=480;

--
-- AUTO_INCREMENT for table `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
