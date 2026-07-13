-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 13, 2026 at 07:17 AM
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
-- Database: `descodes_cms`
--

-- --------------------------------------------------------

--
-- Table structure for table `ai_integrations`
--

CREATE TABLE `ai_integrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `provider` varchar(255) NOT NULL,
  `api_key` text NOT NULL,
  `api_endpoint` varchar(255) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `last_tested_at` timestamp NULL DEFAULT NULL,
  `last_test_result` varchar(255) DEFAULT NULL,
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
('descodes_uganda_holdings_cache_site_settings', 'a:18:{s:9:\"site_name\";s:24:\"Descodes Uganda Holdings\";s:7:\"tagline\";s:34:\"Decoding Ideas. Empowering Growth.\";s:11:\"sub_tagline\";s:34:\"Tech Incubation & Acceleration Hub\";s:10:\"org_status\";s:41:\"Non-Profit | Company Limited by Guarantee\";s:9:\"logo_path\";s:35:\"storage/uploads/logo-1783857472.png\";s:12:\"favicon_path\";s:0:\"\";s:7:\"address\";s:29:\"Kampala, Uganda | East Africa\";s:5:\"email\";s:23:\"info@descodesuganda.org\";s:7:\"website\";s:22:\"www.descodesuganda.org\";s:5:\"phone\";s:15:\"+256 785 265325\";s:12:\"facebook_url\";s:0:\"\";s:11:\"twitter_url\";s:0:\"\";s:12:\"linkedin_url\";s:0:\"\";s:13:\"instagram_url\";s:0:\"\";s:13:\"color_primary\";s:7:\"#0f2a44\";s:15:\"color_secondary\";s:7:\"#1e8a8a\";s:12:\"color_accent\";s:7:\"#e7a93b\";s:11:\"footer_text\";s:54:\"© 2026 Descodes Uganda Holdings. All rights reserved.\";}', 1783867792);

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
-- Table structure for table `cohorts`
--

CREATE TABLE `cohorts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'upcoming',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cohorts`
--

INSERT INTO `cohorts` (`id`, `name`, `slug`, `description`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Cohort 1', 'cohort-1', 'cohort 1', '2026-07-01', '2028-12-12', 'upcoming', '2026-07-12 07:29:48', '2026-07-12 07:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'Kenneth Wakabala', 'wakskenneth1@gmail.com', 'Testing', 'hey', 0, '2026-07-12 05:57:15', '2026-07-12 05:57:15');

-- --------------------------------------------------------

--
-- Table structure for table `email_settings`
--

CREATE TABLE `email_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `smtp_host` varchar(255) NOT NULL,
  `smtp_port` int(10) UNSIGNED NOT NULL DEFAULT 587,
  `smtp_user` varchar(255) DEFAULT NULL,
  `smtp_password` text DEFAULT NULL,
  `smtp_secure` varchar(20) NOT NULL DEFAULT 'tls',
  `from_email` varchar(255) NOT NULL,
  `from_name` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_settings`
--

INSERT INTO `email_settings` (`id`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_password`, `smtp_secure`, `from_email`, `from_name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'mail.kemmytech.com', 465, 'support@kemmytech.com', 'eyJpdiI6ImRhemNlV0FCOXNsamxNSGhqUmUzRmc9PSIsInZhbHVlIjoidjNLRG1uK1o2cmgwVzNaVHJGdjFDdz09IiwibWFjIjoiMWNiYjMyYzA2MmIyMWFiYjczZjc1ODc4ZTdkMmZjNGU5YzYzZWMxZjMxN2I1NzFiN2JmMmM2NzNmOTk1ZTkzMiIsInRhZyI6IiJ9', 'ssl', 'support@kemmytech.com', 'Descodes Uganda Holdings', 1, '2026-07-12 09:13:08', '2026-07-12 10:40:41');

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
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `investor_type` varchar(20) NOT NULL DEFAULT 'investor',
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `focus_areas` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `investors`
--

INSERT INTO `investors` (`id`, `user_id`, `name`, `organization`, `investor_type`, `email`, `phone`, `website`, `focus_areas`, `bio`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Kenneth', 'Unihub Solutions', 'investor', 'waksbrian@gmail.com', '0704118731', 'https://unihubug.com/', 'eee', 'eeee', 'pending', '2026-07-12 07:28:55', '2026-07-12 07:28:55'),
(2, 3, 'waks', 'WITU', 'investor', 'wakskenneth3@gmail.com', '0704118737', NULL, 'FinTech', 'dsdssddsds', 'pending', '2026-07-12 08:29:49', '2026-07-12 08:29:49');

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
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `filetype` varchar(50) DEFAULT NULL,
  `filesize` int(10) UNSIGNED DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `filename`, `original_name`, `path`, `filetype`, `filesize`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(4, 'kasubi-tombs-1783852085.jpg', 'Kasubi-tombs.jpg', 'storage/uploads/kasubi-tombs-1783852085.jpg', 'jpg', 159620, 1, '2026-07-12 07:28:05', '2026-07-12 07:28:05');

-- --------------------------------------------------------

--
-- Table structure for table `mentors`
--

CREATE TABLE `mentors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `expertise` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mentors`
--

INSERT INTO `mentors` (`id`, `user_id`, `name`, `email`, `phone`, `company`, `expertise`, `photo`, `bio`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Kenneth Wakabala', 'wakskenneth1@gmail.com', '0704118739', 'Hive Colab', 'dddddd', NULL, 'dddcd', 'active', '2026-07-12 07:27:31', '2026-07-12 07:27:32');

-- --------------------------------------------------------

--
-- Table structure for table `mentor_activities`
--

CREATE TABLE `mentor_activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mentor_id` bigint(20) UNSIGNED NOT NULL,
  `venture_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `activity_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(4, '2025_01_01_000010_create_pages_table', 1),
(5, '2025_01_01_000020_create_sections_table', 1),
(6, '2025_01_01_000030_create_section_items_table', 1),
(7, '2025_01_01_000040_create_site_settings_table', 1),
(8, '2025_01_01_000050_create_media_table', 1),
(9, '2025_01_01_000060_create_contact_messages_table', 1),
(10, '2025_01_01_000070_add_last_login_at_to_users_table', 2),
(11, '2025_01_01_000080_create_email_settings_table', 2),
(12, '2025_01_01_000090_create_ai_integrations_table', 2),
(13, '2025_01_01_000100_add_role_to_users_table', 2),
(14, '2025_01_01_000110_create_cohorts_table', 2),
(15, '2025_01_01_000120_create_ventures_table', 2),
(16, '2025_01_01_000130_create_investors_table', 2),
(17, '2025_01_01_000140_create_mentors_table', 2),
(18, '2025_01_01_000150_add_user_id_to_mentors_table', 2),
(19, '2025_01_01_000160_create_venture_mentor_table', 2),
(20, '2025_01_01_000170_create_mentor_activities_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `slug` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `show_in_menu` tinyint(1) NOT NULL DEFAULT 1,
  `menu_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `template` varchar(255) NOT NULL DEFAULT 'default',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `slug`, `title`, `meta_description`, `show_in_menu`, `menu_order`, `is_published`, `template`, `created_at`, `updated_at`) VALUES
(1, 'home', 'Home', 'Descodes Uganda Holdings - Tech Incubation & Acceleration Hub. Decoding Ideas. Empowering Growth.', 1, 1, 1, 'home', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(2, 'about', 'About Us', 'Learn about Descodes Uganda Holdings, our vision, mission and core values.', 1, 2, 1, 'about', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(3, 'programs', 'Programs & Sectors', 'Our six strategic verticals and integrated support model.', 1, 3, 1, 'programs', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(4, 'impact', 'Impact & Partners', 'Our impact ambition and why partners choose Descodes Uganda.', 1, 4, 1, 'impact', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(5, 'contact', 'Contact Us', 'Get in touch with Descodes Uganda Holdings.', 1, 5, 1, 'contact', '2026-07-12 05:21:48', '2026-07-12 05:21:48');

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
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_id` bigint(20) UNSIGNED NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `section_type` varchar(255) NOT NULL DEFAULT 'text',
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(500) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `page_id`, `section_key`, `section_type`, `title`, `subtitle`, `content`, `image`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'hero', 'hero', 'Decoding Ideas. Empowering Growth.', 'Tech Incubation & Acceleration Hub', 'Not-for-Profit | Company Limited by Guarantee — Kampala, Uganda | East Africa | 2025', NULL, 1, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(2, 1, 'about_intro', 'about_stats', 'About Descodes Uganda', 'WHO WE ARE', 'Descodes Uganda Holdings is a premier not-for-profit Tech Incubation and Acceleration Hub, registered as a Company Limited by Guarantee. We are a collaborative co-working and innovation ecosystem where bold ideas meet disciplined execution. We exist at the intersection of technology, strategy, and entrepreneurship — addressing Africa\'s most pressing development challenge: the gap between innovative ideas and scalable, investment-ready enterprises.', NULL, 2, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(3, 1, 'growth_pathway', 'timeline', 'Our Growth Pathway', 'Every founder moves through a structured journey — from idea to investment-ready enterprise.', 'Each stage is supported with measurable milestones, structured mentorship & bespoke programming.', NULL, 3, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(4, 1, 'promise', 'promise', 'Our Promise to Partners', NULL, 'We decode potential — and turn it into measurable, lasting impact.', NULL, 4, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(5, 1, 'cta', 'cta', 'Get In Touch', NULL, 'Kampala, Uganda | www.descodesuganda.org | info@descodesuganda.org', NULL, 5, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(6, 2, 'intro', 'richtext', 'About Descodes Uganda Holdings', NULL, 'Descodes Uganda is a not-for-profit technology incubation and acceleration hub dedicated to strengthening Uganda\'s innovation ecosystem by transforming high-potential entrepreneurs, startups, and growth-stage enterprises into sustainable, scalable, and investment-ready businesses that contribute to inclusive economic development. Founded in 2024, through tailored incubation, acceleration, business advisory, and innovation support services, we equip founders with the skills, networks, and resources needed to transform promising ideas into resilient enterprises that create jobs, attract investment, and contribute to Uganda\'s long-term development.<br><br>At Descodes Uganda Holdings, we recognize that some of the most promising solutions to Africa\'s social and economic challenges already exist in the minds of entrepreneurs, innovators, and young business leaders. Descodes was established to bridge the gap between innovative ideas and scalable, investment-ready enterprises.', NULL, 1, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(7, 2, 'vision_mission', 'two_col', 'Vision & Mission', NULL, NULL, NULL, 2, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(8, 2, 'core_values', 'card_grid', 'Our Core Values', NULL, NULL, NULL, 3, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(9, 3, 'verticals', 'card_grid', 'Our Six Strategic Verticals', 'Focusing on sectors that drive Uganda\'s economy and offer the greatest scalable innovation opportunity.', NULL, NULL, 1, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(10, 3, 'support_model', 'columns', 'Integrated Support Model', 'Descodes Uganda Holdings provides end-to-end, founder-centric support across every stage of the entrepreneurship journey.', NULL, NULL, 2, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(11, 4, 'impact_ambition', 'card_grid', 'Our Impact Ambition', NULL, NULL, NULL, 1, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(12, 4, 'why_partner', 'card_grid', 'Why Partner With Us', NULL, NULL, NULL, 2, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(13, 5, 'contact_intro', 'contact', 'Get In Touch', 'We would love to hear from you', 'Kampala, Uganda | www.descodesuganda.org | info@descodesuganda.org', NULL, 1, 1, '2026-07-12 05:21:48', '2026-07-12 05:21:48');

-- --------------------------------------------------------

--
-- Table structure for table `section_items`
--

CREATE TABLE `section_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `color` varchar(20) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `badge` varchar(50) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `section_items`
--

INSERT INTO `section_items` (`id`, `section_id`, `title`, `subtitle`, `description`, `icon`, `color`, `image`, `badge`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(130, 2, '6', 'Strategic Sectors', 'Our integrated model combines startup incubation, business advisory, digital transformation, capital readiness programming, and strategic market linkages all under one roof.', 'layers', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(131, 2, '5', 'Support Pillars', 'End-to-end, founder-centric support across every stage of the entrepreneurship journey.', 'grid', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(132, 2, '1', 'Integrated Ecosystem', 'Through our sector-focused approach, we nurture innovators across Agritech, EdTech, FinTech, HealthTech, ClimateTech, and the Creative Economy.', 'hub', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(133, 3, '01', 'IDEA', 'Ideation support, concept validation, problem-market fit.', 'bulb', '#E7A93B', NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(134, 3, '02', 'VALIDATION', 'Prototype development, MVP testing, customer discovery.', 'check', '#1E8A8A', NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(135, 3, '03', 'TRACTION', 'Revenue pilots, early customers, product-market fit.', 'trend', '#C0522D', NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(136, 3, '04', 'INVESTMENT', 'Investor readiness, due diligence preparation, capital access.', 'coins', '#3D6E8C', NULL, NULL, 4, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(137, 3, '05', 'SCALE', 'Market expansion, operational excellence, regional growth.', 'rocket', '#6C4A9C', NULL, NULL, 5, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(138, 4, 'We build founders', NULL, 'Not just incubees.', 'user', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(139, 4, 'We structure growth', NULL, 'Not just programs.', 'chart', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(140, 4, 'We unlock capital', NULL, 'Not just awareness.', 'unlock', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(141, 4, 'We enable scale', NULL, 'Not just survival.', 'scale', NULL, NULL, NULL, 4, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(142, 7, 'OUR VISION', NULL, 'To build an inclusive and thriving innovation ecosystem where entrepreneurs and enterprises harness technology, innovation, and strategic partnerships to solve pressing development challenges, create sustainable livelihoods, and drive equitable economic growth across emerging markets.', 'eye', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(143, 7, 'OUR MISSION', NULL, 'To empower startups, SMEs, and entrepreneurs with the capabilities, networks, resources, and investment readiness support needed to build resilient, scalable, and impact-driven enterprises that generate sustainable economic and social value.', 'target', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(144, 8, 'Innovation', NULL, 'Embracing creativity & technology to solve real-world challenges.', 'bulb', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(145, 8, 'Integrity', NULL, 'Operating with transparency, accountability & ethical discipline.', 'shield', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(146, 8, 'Impact', NULL, 'Every program measured by real change in lives & communities.', 'impact', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(147, 8, 'Inclusion', NULL, 'Championing women, youth & underserved entrepreneurs.', 'inclusion', NULL, NULL, NULL, 4, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(148, 8, 'Sustainability', NULL, 'Building enterprises designed to endure and grow sustainably.', 'leaf', NULL, NULL, NULL, 5, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(149, 8, 'Collaboration', NULL, 'Connecting founders, investors & markets — not silos.', 'collab', NULL, NULL, NULL, 6, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(150, 9, 'Agritech & Food Systems', '01', 'Digitising agriculture, supply chains & agri-financing. Key Impact Areas: Increased farmer incomes and productivity, reduced post-harvest losses, stronger agricultural value chain integration.', 'leaf', '#3D7A4A', NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(151, 9, 'EdTech & Skills Development', '02', 'Digital learning, TVET & workforce readiness. Key Impact Areas: Improved access to quality education, increased youth employability, enhanced workforce digital readiness.', 'book', '#3D6E8C', NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(152, 9, 'FinTech & Digital Commerce', '03', 'Financial inclusion, mobile payments & SME lending. Key Impact Areas: Increased access to capital for SMEs, greater financial inclusion, strengthened digital commerce ecosystems.', 'coins', '#C97A2B', NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(153, 9, 'HealthTech', '04', 'Telemedicine, digital health records & analytics. Key Impact Areas: Expanded and affordable healthcare access, reduced cost of care delivery, improved healthcare system efficiency.', 'health', '#B3402F', NULL, NULL, 4, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(154, 9, 'ClimateTech & Green Innovation', '05', 'Renewables, circular economy & sustainable mobility. Key Impact Areas: Reduced environmental footprint, climate-resilient business models, green job creation.', 'globe', '#2E8B7A', NULL, NULL, 5, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(155, 9, 'Creative & Digital Economy', '06', 'Digital content, gaming & creative IP monetisation. Key Impact Areas: Formalization and scaling of creative enterprises, increased global competitiveness, sustainable income for creatives.', 'palette', '#6C4A9C', NULL, NULL, 6, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(156, 10, 'Incubation & Acceleration', NULL, 'Cohort-based sector programs, structured mentorship, demo days & investor showcases.', 'incubate', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(157, 10, 'Business Development Services', NULL, 'Market validation frameworks, strategic planning, governance structuring, branding & growth strategy.', 'briefcase', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(158, 10, 'Digital Transformation', NULL, 'Financial systems strengthening, IT infrastructure setup, process automation, data systems advisory.', 'digital', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:29', '2026-07-12 05:33:29'),
(159, 10, 'Capital Readiness', NULL, 'Digital presence optimisation, financial modelling, investor readiness bootcamps, due diligence preparation.', 'capital', NULL, NULL, NULL, 4, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(160, 10, 'Market Access & Partnerships', NULL, 'Access to angels, VCs & DFIs, corporate pilots, government partnerships, regional expansion pathways.', 'partnership', NULL, NULL, NULL, 5, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(161, 11, 'Startup Pipeline', NULL, 'A robust portfolio of incubated, accelerated startups ready for investment & scale.', 'pipeline', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(162, 11, 'Digital Economy', NULL, 'A strengthened Ugandan digital economy with enterprises operating through technology.', 'digital', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(163, 11, 'Job Creation', NULL, 'Significant employment generated across Agritech, EdTech, FinTech, Health & ClimateTech.', 'jobs', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(164, 11, 'Inclusive Growth', NULL, 'Targeted support for women-led and youth-led enterprises — no segment left behind.', 'inclusion', NULL, NULL, NULL, 4, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(165, 11, 'Capital Mobilisation', NULL, 'Increased investment flowing into innovation-driven, impact-focused Ugandan startups.', 'coins', NULL, NULL, NULL, 5, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(166, 11, 'Regional Leadership', NULL, 'Descodes Uganda recognised as East Africa\'s foremost incubation ecosystem.', 'globe', NULL, NULL, NULL, 6, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(167, 12, 'Proven Incubation Model', NULL, 'A tested, structured approach to startup support emphasising sustainability and enterprise-grade growth.', 'check', NULL, NULL, NULL, 1, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(168, 12, 'Scalable Impact', NULL, 'A growing pipeline of investable, growth-ready startups generating real economic and social returns.', 'trend', NULL, NULL, NULL, 2, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(169, 12, 'Purpose-Driven Structure', NULL, 'As a not-for-profit Company Limited by Guarantee, all resources are reinvested into mission.', 'purpose', NULL, NULL, NULL, 3, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(170, 12, 'Strong Ecosystem', NULL, 'Strategic collaborations with private sector actors, DFIs, government & digital ecosystems.', 'network', NULL, NULL, NULL, 4, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(171, 12, 'Technology-Forward', NULL, 'We merge business strategy with digital innovation to create lasting enterprise value.', 'tech', NULL, NULL, NULL, 5, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(172, 12, 'Commitment to Inclusion', NULL, 'Dedicated programming for women entrepreneurs, youth-led ventures & underserved communities.', 'inclusion', NULL, NULL, NULL, 6, 1, '2026-07-12 05:33:30', '2026-07-12 05:33:30'),
(173, 5, 'gggfgfg', 'Every founder moves through a structured journey from idea to investment-ready enterprise.', 'ddddddddddddddd', 'layers', '#1e8a8a', NULL, NULL, 10, 1, '2026-07-12 06:32:19', '2026-07-12 06:32:19');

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
('xzaLsrJ49lCMNo9ASvwIjqRupIWq5QT9yYIqabYW', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ3NrOTlDSjhWbFdvd1VwM2VCTFZYY05TQWMwZnk3MjNFUFJHb25pdSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zZXR0aW5ncyI7fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1783864193);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Descodes Uganda Holdings', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(2, 'tagline', 'Decoding Ideas. Empowering Growth.', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(3, 'sub_tagline', 'Tech Incubation & Acceleration Hub', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(4, 'org_status', 'Non-Profit | Company Limited by Guarantee', '2026-07-12 05:21:48', '2026-07-12 05:38:43'),
(5, 'logo_path', 'storage/uploads/logo-1783857472.png', '2026-07-12 05:21:48', '2026-07-12 08:57:52'),
(6, 'favicon_path', '', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(7, 'address', 'Kampala, Uganda | East Africa', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(8, 'email', 'info@descodesuganda.org', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(9, 'website', 'www.descodesuganda.org', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(10, 'phone', '+256 785 265325', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(11, 'facebook_url', '', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(12, 'twitter_url', '', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(13, 'linkedin_url', '', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(14, 'instagram_url', '', '2026-07-12 05:21:48', '2026-07-12 05:21:48'),
(15, 'color_primary', '#0f2a44', '2026-07-12 05:21:48', '2026-07-12 05:38:43'),
(16, 'color_secondary', '#1e8a8a', '2026-07-12 05:21:48', '2026-07-12 05:38:43'),
(17, 'color_accent', '#e7a93b', '2026-07-12 05:21:48', '2026-07-12 05:38:43'),
(18, 'footer_text', '© 2026 Descodes Uganda Holdings. All rights reserved.', '2026-07-12 05:21:48', '2026-07-12 05:38:43');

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
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(20) NOT NULL DEFAULT 'admin',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `role`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Site Administrator', 'admin@descodesuganda.org', '2026-07-12 05:33:29', '$2y$12$lkPHjA12Td4Dg/u.2bAPEOTpchwC8gLYKqbRSS5s.1VHhh6tSyq4K', 1, 'admin', '2026-07-12 08:49:27', NULL, '2026-07-12 05:21:48', '2026-07-12 08:49:27'),
(2, 'Kenneth Wakabala', 'wakskenneth1@gmail.com', NULL, '$2y$12$wx2jrMJgg1Qm8uoqwgmEtOyEYcLia0xmOiwtoINCoJcEyer3/ZO9C', 0, 'mentor', NULL, NULL, '2026-07-12 07:27:32', '2026-07-12 07:27:32'),
(3, 'waks', 'wakskenneth3@gmail.com', NULL, '$2y$12$3Qu/bu4yDcyROpDT7SS2EO1PqA6pUtdyKtfp9kB3cT.rX66/Ld3i.', 0, 'investor', '2026-07-12 08:30:33', NULL, '2026-07-12 08:29:49', '2026-07-12 08:30:33');

-- --------------------------------------------------------

--
-- Table structure for table `ventures`
--

CREATE TABLE `ventures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `cohort_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `founder_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `sector` varchar(255) DEFAULT NULL,
  `stage` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ventures`
--

INSERT INTO `ventures` (`id`, `user_id`, `cohort_id`, `name`, `founder_name`, `email`, `phone`, `sector`, `stage`, `website`, `logo`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Waks Ken', 'Waks Kenneth', 'wakskenneth2@gmail.com', '0704118730', 'FinTech & Digital Commerce', 'Idea', 'https://www.measummit.com/', NULL, 'sdddddddddddd', 'approved', '2026-07-12 07:33:19', '2026-07-12 07:33:19');

-- --------------------------------------------------------

--
-- Table structure for table `venture_mentor`
--

CREATE TABLE `venture_mentor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `venture_id` bigint(20) UNSIGNED NOT NULL,
  `mentor_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ai_integrations`
--
ALTER TABLE `ai_integrations`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `cohorts`
--
ALTER TABLE `cohorts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cohorts_slug_unique` (`slug`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_settings`
--
ALTER TABLE `email_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `investors_user_id_unique` (`user_id`);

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
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_uploaded_by_foreign` (`uploaded_by`);

--
-- Indexes for table `mentors`
--
ALTER TABLE `mentors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mentors_user_id_unique` (`user_id`);

--
-- Indexes for table `mentor_activities`
--
ALTER TABLE `mentor_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mentor_activities_mentor_id_foreign` (`mentor_id`),
  ADD KEY `mentor_activities_venture_id_foreign` (`venture_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sections_page_id_section_key_unique` (`page_id`,`section_key`);

--
-- Indexes for table `section_items`
--
ALTER TABLE `section_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `section_items_section_id_foreign` (`section_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_setting_key_unique` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `ventures`
--
ALTER TABLE `ventures`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ventures_user_id_unique` (`user_id`),
  ADD KEY `ventures_cohort_id_foreign` (`cohort_id`);

--
-- Indexes for table `venture_mentor`
--
ALTER TABLE `venture_mentor`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `venture_mentor_venture_id_mentor_id_unique` (`venture_id`,`mentor_id`),
  ADD KEY `venture_mentor_mentor_id_foreign` (`mentor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ai_integrations`
--
ALTER TABLE `ai_integrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cohorts`
--
ALTER TABLE `cohorts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_settings`
--
ALTER TABLE `email_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `mentors`
--
ALTER TABLE `mentors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mentor_activities`
--
ALTER TABLE `mentor_activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `section_items`
--
ALTER TABLE `section_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ventures`
--
ALTER TABLE `ventures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `venture_mentor`
--
ALTER TABLE `venture_mentor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `investors`
--
ALTER TABLE `investors`
  ADD CONSTRAINT `investors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mentors`
--
ALTER TABLE `mentors`
  ADD CONSTRAINT `mentors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `mentor_activities`
--
ALTER TABLE `mentor_activities`
  ADD CONSTRAINT `mentor_activities_mentor_id_foreign` FOREIGN KEY (`mentor_id`) REFERENCES `mentors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mentor_activities_venture_id_foreign` FOREIGN KEY (`venture_id`) REFERENCES `ventures` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sections`
--
ALTER TABLE `sections`
  ADD CONSTRAINT `sections_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `section_items`
--
ALTER TABLE `section_items`
  ADD CONSTRAINT `section_items_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ventures`
--
ALTER TABLE `ventures`
  ADD CONSTRAINT `ventures_cohort_id_foreign` FOREIGN KEY (`cohort_id`) REFERENCES `cohorts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventures_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `venture_mentor`
--
ALTER TABLE `venture_mentor`
  ADD CONSTRAINT `venture_mentor_mentor_id_foreign` FOREIGN KEY (`mentor_id`) REFERENCES `mentors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `venture_mentor_venture_id_foreign` FOREIGN KEY (`venture_id`) REFERENCES `ventures` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
