-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 02, 2026 at 03:20 PM
-- Server version: 10.11.20-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hmgroup_tancang`
--

-- --------------------------------------------------------

--
-- Table structure for table `map_layers`
--

CREATE TABLE `map_layers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `layer_key` varchar(50) NOT NULL,
  `name` varchar(120) NOT NULL,
  `default_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `map_layers`
--

INSERT INTO `map_layers` (`id`, `layer_key`, `name`, `default_enabled`, `is_visible`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'dn', 'Ngày / Đêm', 0, 1, 10, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(2, 'dom', 'Tuyến nội địa', 0, 1, 20, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(3, 'intl', 'Tuyến quốc tế', 1, 1, 30, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(4, 'air', 'Sân bay', 0, 1, 40, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(5, 'port', 'Cảng biển', 0, 1, 50, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(6, 'city', 'Đô thị', 0, 1, 60, '2026-11-19 03:33:54', '2026-11-19 03:33:54');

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
(1, '2026_11_18_000001_create_port_map_tables', 1),
(2, '2026_11_27_000001_add_english_fields_to_port_locations_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `port_locations`
--

CREATE TABLE `port_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `name_en` varchar(255) DEFAULT NULL,
  `short_name` varchar(100) NOT NULL,
  `short_name_en` varchar(100) DEFAULT NULL,
  `region` varchar(20) NOT NULL DEFAULT 'nam',
  `is_hq` tinyint(1) NOT NULL DEFAULT 0,
  `has_tour` tinyint(1) NOT NULL DEFAULT 0,
  `tour_url` varchar(500) DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `popup_rows` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`popup_rows`)),
  `popup_rows_en` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`popup_rows_en`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `port_locations`
--

INSERT INTO `port_locations` (`id`, `code`, `name`, `name_en`, `short_name`, `short_name_en`, `region`, `is_hq`, `has_tour`, `tour_url`, `image_path`, `popup_rows`, `popup_rows_en`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'hq', 'Trụ sở chính Tổng công ty Tân Cảng Sài Gòn', NULL, 'Trụ sở chính', NULL, 'nam', 1, 0, NULL, NULL, '[{\"k\":\"\\u0110\\u1ecba ch\\u1ec9\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 tr\\u1ee5 s\\u1edf \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Li\\u00ean h\\u1ec7\",\"v\":\"0123456789\"}]', NULL, 1, 10, '2026-11-19 03:33:54', '2026-11-19 03:37:34'),
(2, 'quevo', 'ICD Tân Cảng – Quế Võ', NULL, 'Quế Võ', NULL, 'bac', 0, 0, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 20, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(3, 'haiphong', 'Cảng Container Quốc tế Tân Cảng – Hải Phòng (TC-HICT)', NULL, 'Hải Phòng', NULL, 'bac', 0, 0, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 30, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(4, 'mientrung', 'Cảng Tân Cảng – Miền Trung', NULL, 'Miền Trung', NULL, 'trung', 0, 0, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 40, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(5, 'camranh', 'Cảng Quốc tế Cam Ranh', NULL, 'Cam Ranh', NULL, 'trung', 0, 0, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 50, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(6, 'catlai', 'Cảng Tân Cảng – Cát Lái', NULL, 'Cát Lái', NULL, 'nam', 0, 1, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 60, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(7, 'tcit', 'Cảng Quốc tế Tân Cảng – Cái Mép (TCIT)', NULL, 'TCIT – Cái Mép', NULL, 'nam', 0, 1, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 70, '2026-11-19 03:33:54', '2026-11-19 03:33:54'),
(8, 'caolanh', 'Cảng Tân Cảng – Cao Lãnh', NULL, 'Cao Lãnh', NULL, 'nam', 0, 0, NULL, NULL, '[{\"k\":\"V\\u1ecb tr\\u00ed\",\"v\":\"[\\u0110\\u1ecba ch\\u1ec9 c\\u1ea3ng \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"Di\\u1ec7n t\\u00edch\",\"v\":\"[\\u2026 ha \\u2013 do TCT cung c\\u1ea5p]\"},{\"k\":\"N\\u0103ng l\\u1ef1c\",\"v\":\"[\\u2026 TEU\\/n\\u0103m \\u2013 do TCT cung c\\u1ea5p]\"}]', NULL, 1, 80, '2026-11-19 03:33:54', '2026-11-19 03:33:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `map_layers`
--
ALTER TABLE `map_layers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `map_layers_layer_key_unique` (`layer_key`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `port_locations`
--
ALTER TABLE `port_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `port_locations_code_unique` (`code`),
  ADD KEY `port_locations_region_index` (`region`),
  ADD KEY `port_locations_is_active_index` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `map_layers`
--
ALTER TABLE `map_layers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `port_locations`
--
ALTER TABLE `port_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
