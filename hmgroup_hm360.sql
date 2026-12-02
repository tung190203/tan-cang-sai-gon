-- phpMyAdmin SQL Dump (Cleaned for Tan Cang UAT - Platform DB)
-- Keeps only Platform Owner (id=1) and Tan Cang tenant (id=2)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `activity_log`
-- --------------------------------------------------------

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) DEFAULT NULL,
  `event` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cache`
-- --------------------------------------------------------

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `cache_locks`
-- --------------------------------------------------------

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `ip_whitelists`
-- --------------------------------------------------------

CREATE TABLE `ip_whitelists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ip_whitelists` (`id`, `ip_address`, `label`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '127.0.0.1', 'Localhost IPv4', 0, NULL, '2026-11-26 04:10:01', '2026-11-26 04:20:59'),
(2, '::1', 'Localhost IPv6', 1, NULL, '2026-11-26 04:10:01', '2026-11-26 04:16:10'),
(3, '192.168.21.1', 'Máy dev local', 1, NULL, '2026-11-26 04:10:01', '2026-11-26 04:16:05'),
(4, '42.116.207.105', 'Dev Tùng', 1, 1, '2026-11-26 04:12:14', '2026-11-26 04:12:14'),
(5, '172.16.51.29', 'Máy bàn, Ban PR', 1, 1, '2026-11-27 07:38:25', '2026-11-27 07:38:25'),
(6, '192.168.91.174', 'Laptop, Ban PR', 1, 1, '2026-11-27 07:38:39', '2026-11-27 07:38:39'),
(7, '192.168.1.130', 'Ban PR', 1, 1, '2026-11-27 07:38:49', '2026-11-27 07:38:49'),
(8, '192.168.98.254', 'Laptop, Ban PM', 1, 1, '2026-11-27 07:39:02', '2026-11-27 07:39:02');

-- --------------------------------------------------------
-- Table structure for table `jobs`
-- --------------------------------------------------------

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
-- Table structure for table `migrations`
-- --------------------------------------------------------

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_platform_core_tables', 1),
(2, '0001_01_01_000001_create_platform_runtime_tables', 1),
(3, '0001_01_01_000002_create_activity_log_table', 1),
(4, '2026_05_22_120654_add_event_column_to_activity_log_table', 1),
(5, '2026_05_25_000000_remove_roles_permissions_tenant_module', 2),
(6, '2026_11_26_000001_create_ip_whitelists_table', 3);

-- --------------------------------------------------------
-- Table structure for table `modules`
-- --------------------------------------------------------

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`config`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `modules` (`id`, `tenant_id`, `name`, `slug`, `path`, `is_enabled`, `sort_order`, `config`, `created_at`, `updated_at`) VALUES
(14, 2, 'Dashboard', 'dashboard', 'Tenants/TanCang/Dashboard', 1, 0, NULL, '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(15, 2, 'Bản đồ hệ thống cảng', 'port-map', 'Tenants/TanCang/PortMap', 1, 0, NULL, '2026-11-19 03:31:24', '2026-11-19 03:31:24');

-- --------------------------------------------------------
-- Table structure for table `password_reset_tokens`
-- --------------------------------------------------------

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `permissions`
-- --------------------------------------------------------

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module` varchar(255) NOT NULL,
  `permission` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` (`id`, `module`, `permission`, `created_at`, `updated_at`) VALUES
(1, '{module}', 'view', '2026-05-25 09:01:45', '2026-05-25 09:01:45'),
(2, '{module}', 'create', '2026-05-25 09:01:45', '2026-05-25 09:01:45'),
(3, '{module}', 'update', '2026-05-25 09:01:45', '2026-11-19 03:31:18'),
(4, '{module}', 'delete', '2026-05-25 09:01:45', '2026-05-25 09:01:45'),
(13, 'dashboard', 'view', '2026-05-25 09:08:00', '2026-05-25 09:08:00'),
(52, 'dashboard', 'create', '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(53, 'dashboard', 'update', '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(54, 'dashboard', 'delete', '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(55, 'port-map', 'view', '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(56, 'port-map', 'create', '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(57, 'port-map', 'update', '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(58, 'port-map', 'delete', '2026-11-19 03:31:24', '2026-11-19 03:31:24');

-- --------------------------------------------------------
-- Table structure for table `roles`
-- --------------------------------------------------------

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `tenant_id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(2, 2, 'Organizer', 'organizer', '2026-11-19 03:30:19', '2026-11-19 03:30:19');

-- --------------------------------------------------------
-- Table structure for table `role_permissions`
-- --------------------------------------------------------

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(48, 2, 13, '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(49, 2, 52, '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(50, 2, 53, '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(51, 2, 54, '2026-11-19 03:31:18', '2026-11-19 03:31:18'),
(52, 2, 55, '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(53, 2, 56, '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(54, 2, 57, '2026-11-19 03:31:24', '2026-11-19 03:31:24'),
(55, 2, 58, '2026-11-19 03:31:24', '2026-11-19 03:31:24');

-- --------------------------------------------------------
-- Table structure for table `sessions`
-- --------------------------------------------------------

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `tenants`
-- --------------------------------------------------------

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tenants` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Tan Cang', 'tan-cang', 'active', '2026-11-19 03:30:19', '2026-11-19 03:30:19');

-- --------------------------------------------------------
-- Table structure for table `tenant_databases`
-- --------------------------------------------------------

CREATE TABLE `tenant_databases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `driver` varchar(255) NOT NULL DEFAULT 'mysql',
  `host` varchar(255) NOT NULL DEFAULT '127.0.0.1',
  `port` int(10) UNSIGNED NOT NULL DEFAULT 3306,
  `database_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tenant_databases` (`id`, `tenant_id`, `driver`, `host`, `port`, `database_name`, `username`, `password`, `created_at`, `updated_at`) VALUES
(2, 2, 'mysql', '103.253.20.138', 3306, 'hmgroup_tancang', 'hmgroup_tancang', 'eyJpdiI6Ik9DOXhEenB1N0lqQitPY05MQXQ5UHc9PSIsInZhbHVlIjoidENQL3NmeE1jbUVSL2h0dTUrbHFodz09IiwibWFjIjoiNDYwM2FhZjNmNDNmOWZhM2UxM2Q5NGU1Y2Q1MWI1YWUwNDMwODg5NjgwOWZjYzdjMTIyNGNkYzI3NWQ1MTQ4NiIsInRhZyI6IiJ9', '2026-11-19 03:30:19', '2026-11-19 03:30:19');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `is_platform_owner` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `tenant_id`, `role_id`, `name`, `email`, `phone`, `avatar`, `email_verified_at`, `password`, `status`, `is_platform_owner`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Platform Owner', 'admin@gmail.com', NULL, NULL, NULL, '$2y$12$gLdzXRGOk9ryYiT7sLg7He0PowiRwLMlKKC83GikC7R2mQVOOzAa2', 'active', 1, 'QAu01d1li7MoFDeu33cUkLCpuruQUnaXMhJxu5s2cY1CmlHzn7Zbe7kdJx3e', '2026-05-21 08:54:21', '2026-05-21 08:54:21'),
(29, 2, 2, 'Organizer', 'organizer@tancang.vn', NULL, NULL, NULL, '$2y$12$omWjFlBA3JoG0wPfNXSkCeLFSmSIDaCyp8aBz8FQBc9pzHG.HEGg2', 'active', 0, NULL, '2026-11-19 03:30:20', '2026-11-19 03:30:20');

-- --------------------------------------------------------
-- Indexes for dumped tables
-- --------------------------------------------------------

ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

ALTER TABLE `ip_whitelists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_whitelists_ip_address_unique` (`ip_address`),
  ADD KEY `ip_whitelists_created_by_foreign` (`created_by`);

ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `modules_tenant_id_slug_unique` (`tenant_id`,`slug`);

ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_module_permission_unique` (`module`,`permission`);

ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_tenant_id_slug_unique` (`tenant_id`,`slug`);

ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tenants_slug_unique` (`slug`),
  ADD KEY `tenants_status_index` (`status`);

ALTER TABLE `tenant_databases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenant_databases_tenant_id_foreign` (`tenant_id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_tenant_id_foreign` (`tenant_id`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_status_index` (`status`);

-- --------------------------------------------------------
-- AUTO_INCREMENT for dumped tables
-- --------------------------------------------------------

ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `ip_whitelists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `tenant_databases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

-- --------------------------------------------------------
-- Constraints for dumped tables
-- --------------------------------------------------------

ALTER TABLE `ip_whitelists`
  ADD CONSTRAINT `ip_whitelists_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `modules`
  ADD CONSTRAINT `modules_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

ALTER TABLE `roles`
  ADD CONSTRAINT `roles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

ALTER TABLE `tenant_databases`
  ADD CONSTRAINT `tenant_databases_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE;

ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
