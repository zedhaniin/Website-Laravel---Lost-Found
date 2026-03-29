-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2026 at 09:14 AM
-- Server version: 8.4.3
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbsarpras`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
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
(4, '2026_01_18_175906_create_reports_table', 1),
(5, '2026_01_19_093000_add_google_id_to_users_table', 2),
(6, '2026_01_19_070042_create_rooms_table', 3),
(7, '2026_01_19_070123_add_priority_and_room_id_to_reports_table', 3);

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
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'low',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','process','done') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `room_id`, `location`, `description`, `priority`, `image_path`, `status`, `created_at`, `updated_at`) VALUES
(6, 4, 33, 'Pintu Ruang Studio Musik', 'gagang pintu stm copot', 'low', 'reports/DF8IoMrQHi4IcnKFhQiI5kXN5oafN31Y5DvpD4EU.jpg', 'pending', '2026-01-19 00:38:38', '2026-01-19 00:38:38'),
(7, 3, 49, 'wastafel depan kelas', 'wastafel depan kelas tidak berfungsi', 'low', 'reports/7DKWJoiT3a75IZAnJrrq8SXvXRq1V2fbwoGYAcyP.jpg', 'done', '2026-01-19 00:45:57', '2026-01-19 00:50:02'),
(8, 5, 43, 'Di bagian jendela kelas', 'kaca jendela retak', 'medium', 'reports/hoAPPIyxoSrzfwb9dRPqFJEl6AULHMjVXQzx27RK.jpg', 'process', '2026-01-19 00:56:50', '2026-01-19 00:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'BFS - Bank Fallah Syariah', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(2, 'AT - Laboratorium Administrasi Transaksi', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(3, 'DSP - Laboratorium Display', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(4, 'IPA - Laboratorium IPA', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(5, 'AK1 - Laboratorium Komputer AKL 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(6, 'AK2 - Laboratorium Komputer AKL 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(7, 'BHS - Laboratorium Komputer Bahasa', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(8, 'MM1 - Laboratorium Komputer DKV 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(9, 'MM2 - Laboratorium Komputer DKV 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(10, 'MM3 - Laboratorium Komputer DKV 3', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(11, 'INF - Laboratorium Komputer Informatika', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(12, 'AP1 - Laboratorium Komputer MPLB 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(13, 'AP2 - Laboratorium Komputer MPLB 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(14, 'AP3 - Laboratorium Komputer MPLB 3', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(15, 'PBS1 - Laboratorium Komputer PBS 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(16, 'BO - Laboratorium Bisnis Online Pemasaran', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(17, 'RPL1 - Laboratorium Komputer PPLG 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(18, 'RPL2 - Laboratorium Komputer PPLG 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(19, 'RPL3 - Laboratorium Komputer PPLG 3', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(20, 'FM1 - Laboratorium Komputer TF 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(21, 'FM2 - Laboratorium Komputer TF 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(22, 'TJ1 - Laboratorium Komputer TJKT 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(23, 'TJ2 - Laboratorium Komputer TJKT 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(24, 'TJ3 - Laboratorium Komputer TJKT 3', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(25, 'PBS2 - Laboratorium Simulasi Perbankan', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(26, 'LAP1 - Lapangan 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(27, 'LAP2 - Lapangan 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(28, 'LAP3 - Lapangan 3', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(29, 'LAP4 - Lapangan 4', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(30, 'MASA - Masjid Atas (Lantai 2)', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(31, 'MASB - Masjid Bawah (Lantai 1)', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(32, 'PERP - Perpustakaan', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(33, 'MSK - Ruang Musik', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(34, 'RPSDKV - Ruang Praktik Siswa DKV', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(35, 'AII08 - Ruang Produksi TJKT', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(36, 'AII01 - Ruang Teori 1', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(37, 'BII07 - Ruang Teori 10', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(38, 'BII09 - Ruang Teori 11', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(39, 'CI04 - Ruang Teori 12', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(40, 'CI07 - Ruang Teori 13', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(41, 'CI08 - Ruang Teori 14', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(42, 'CII02 - Ruang Teori 15', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(43, 'CII03 - Ruang Teori 16', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(44, 'CII05 - Ruang Teori 17', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(45, 'CII06 - Ruang Teori 18', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(46, 'CII07 - Ruang Teori 19', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(47, 'AII02 - Ruang Teori 2', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(48, 'CII08 - Ruang Teori 20', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(49, 'CII12 - Ruang Teori 21', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(50, 'CII13 - Ruang Teori 22', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(51, 'DI01 - Ruang Teori 23', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(52, 'DI02 - Ruang Teori 24', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(53, 'DI03 - Ruang Teori 25', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(54, 'DI04 - Ruang Teori 26', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(55, 'DII01 - Ruang Teori 27', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(56, 'DII02 - Ruang Teori 28', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(57, 'DII03 - Ruang Teori 29', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(58, 'DII04 - Ruang Teori 30', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(59, 'DII05 - Ruang Teori 31', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(60, 'DII06 - Ruang Teori 32', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(61, 'DII07 - Ruang Teori 33', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(62, 'EI03 - Ruang Teori 34', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(63, 'EI04 - Ruang Teori 35', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(64, 'EI05 - Ruang Teori 36', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(65, 'EI06 - Ruang Teori 37', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(66, 'EII04 - Ruang Teori 38', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(67, 'EII05 - Ruang Teori 39', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(68, 'AII10 - Ruang Teori 4', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(69, 'EII06 - Ruang Teori 40', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(70, 'BI01 - Ruang Teori 5', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(71, 'BI02 - Ruang Teori 6', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(72, 'BI03 - Ruang Teori 7', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(73, 'BI04 - Ruang Teori 8', '2026-01-19 00:10:15', '2026-01-19 00:10:15'),
(74, 'BI08 - Ruang Teori 9', '2026-01-19 00:10:15', '2026-01-19 00:10:15');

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
('A83UUJK8l7Y1eFwIwnJcMI2RsIvEjhroZTGtxDua', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaXk5V0RUMXg4UVk4c242OFEyQTl2QjNMemVaQ0dRb29tNGk0dHQ2UyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mzt9', 1768809656),
('piVQEmrKJaKxeiLhjIPzaIwSjufGRB6SeFoXrsTT', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZ3Z1d0tTaTBpMlBGUlhYQjFtalBsc0s4RFo3a281R2d5SUo4aXNhbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768802993),
('uLx2Mla9Dm03wC0627ljrRQIAU6Hnqh5S6dxrttM', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM1gwMzdqT2NPRlJURHMyb0hoNHRpeXhFc2Juckd5dEVOQWI4aEw4eCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768802388);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `google_id`, `avatar`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Staff', 'admin@sekolah.id', NULL, NULL, NULL, '$2y$12$dJWay2vMPEN2VoahYW.aNuUGTLksNPSQiRUfIrcEPGWf0fqg7IXbe', 'admin', NULL, '2026-01-18 11:44:52', '2026-01-18 11:44:52'),
(2, 'Siswa Budi', 'siswa@sekolah.id', NULL, NULL, NULL, '$2y$12$kj2kPrXklYCMjzXWFzEnSuTolabr3oB9dW4Zqh7DvGJ2s.7set95y', 'user', NULL, '2026-01-18 11:44:52', '2026-01-18 11:44:52'),
(3, 'Zed Haniin Waafi El Haq', 'zedhaniin@gmail.com', '105067418612883810894', 'https://lh3.googleusercontent.com/a/ACg8ocLVN5UrLBm0RN4eYajWggrvYnJtsfEsfGUxCBmjhhZYjzkwXhAe=s96-c', NULL, NULL, 'user', NULL, '2026-01-18 19:42:42', '2026-01-18 19:42:42'),
(4, 'Lail', 'lailplayboypamujan@email.id', NULL, NULL, NULL, '$2y$12$88OVnBiTgihd5sIJs.f67e0PpqvORcrQc1i7Ye5FS5ogsrdDCQDG2', 'user', NULL, '2026-01-19 00:26:50', '2026-01-19 00:26:50'),
(5, 'restu', 'restu@email.id', NULL, NULL, NULL, '$2y$12$elJBuvDzbMS23feSImZQgeKPD4Kksv9bsfO5839FrwFtltN54GQg6', 'user', NULL, '2026-01-19 00:55:29', '2026-01-19 00:55:29');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_user_id_foreign` (`user_id`),
  ADD KEY `reports_room_id_foreign` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reports_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
