-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 24 Jun 2026 pada 17.05
-- Versi server: 10.11.18-MariaDB-cll-lve
-- Versi PHP: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `silz3168_silogbansos`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangs`
--

CREATE TABLE `barangs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `kode_barang` varchar(255) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `satuan` varchar(255) NOT NULL,
  `stok_minimum` int(11) NOT NULL DEFAULT 50,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `barangs`
--

INSERT INTO `barangs` (`id`, `kategori_id`, `kode_barang`, `nama_barang`, `satuan`, `stok_minimum`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 1, 'BRG-001', 'Beras Premium', 'kg', 30, NULL, '2026-06-09 08:48:04', '2026-06-23 10:53:36'),
(2, 1, 'BRG-002', 'Minyak Goreng', 'liter', 50, NULL, '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(3, 1, 'BRG-003', 'Gula Pasir', 'kg', 50, NULL, '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(4, 3, 'BRG-004', 'Selimut', 'pcs', 30, NULL, '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(6, 2, 'BRG-005', 'baju kaos oblong', 'pcs', 25, 'baju khusus bantuan', '2026-06-23 10:55:10', '2026-06-23 10:55:10');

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
-- Struktur dari tabel `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama_kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Bahan Pangan', 'Beras, minyak, dll', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(2, 'Sandang', 'Pakaian layak pakai', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(3, 'Peralatan Rumah', 'Selimut, tikar, dll', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(4, 'Bahan Bangunan', 'seng, semen, triplek, dll', '2026-06-09 10:00:48', '2026-06-09 10:00:48'),
(5, 'Peralatan sekolah', 'buku, tas, pensil dll', '2026-06-23 10:48:38', '2026-06-23 10:48:38');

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
(4, '2026_06_09_152739_create_permission_tables', 1),
(5, '2026_06_09_153001_create_kategoris_table', 1),
(6, '2026_06_09_153002_create_suppliers_table', 1),
(7, '2026_06_09_153003_create_penerimas_table', 1),
(8, '2026_06_09_153004_create_barangs_table', 1),
(9, '2026_06_09_153005_create_stok_masuks_table', 1),
(10, '2026_06_09_153006_create_stok_masuk_details_table', 1),
(11, '2026_06_09_153007_create_stok_keluars_table', 1),
(12, '2026_06_09_153008_create_stok_keluar_details_table', 1),
(13, '2026_06_09_153009_create_notifikasis_table', 1),
(14, '2026_06_09_214939_add_status_to_stok_masuk_details_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifikasis`
--

CREATE TABLE `notifikasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifikasis`
--

INSERT INTO `notifikasis` (`id`, `tipe`, `judul`, `pesan`, `status`, `created_at`, `updated_at`) VALUES
(1, 'minimum', 'Stok Habis', 'Stok Gula Pasir telah habis (0 kg). Distribusi tidak dapat dilakukan.', 'unread', '2026-06-24 02:24:47', '2026-06-24 02:24:47'),
(2, 'minimum', 'Stok Habis', 'Stok baju kaos oblong telah habis (0 pcs). Distribusi tidak dapat dilakukan.', 'unread', '2026-06-24 02:24:47', '2026-06-24 02:24:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('ikhalrizki1402@gmail.com', '$2y$12$oetnFf3HSyJOVMchTdSJz.l9FiW/1UBhV8vyYejI3eoIVo3.XA64O', '2026-06-23 10:16:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerimas`
--

CREATE TABLE `penerimas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `kategori_penerima` varchar(255) NOT NULL,
  `lat` decimal(10,7) DEFAULT NULL,
  `lng` decimal(10,7) DEFAULT NULL,
  `lokasi_ket` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penerimas`
--

INSERT INTO `penerimas` (`id`, `nik`, `nama`, `alamat`, `no_telp`, `kategori_penerima`, `lat`, `lng`, `lokasi_ket`, `created_at`, `updated_at`) VALUES
(1, '1471011501800001', 'Ahmad Fauzi', 'Kel. Bukit Batrem, Dumai Timur', '0813-6677-1020', 'Lansia', -1.6512000, 101.4685000, 'Rumah panggung dekat masjid Al-Ikhlas RT 02', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(2, '1471024505900002', 'Wati Ningsih', 'Kel. Teluk Binjai, Dumai Timur', '0852-7100-2030', 'Keluarga Prasejahtera', -1.6638000, 101.4602000, 'Gang Melati No.7, pagar hijau', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(3, '1471020303750003', 'Posko Banjir RW 04', 'Kel. Pangkalan Sesai, Dumai Barat', '0765-220011', 'Korban Bencana', -1.6789000, 101.4321000, 'Balai pertemuan warga sebelah lapangan', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(4, '1472011402030021', 'Ikhal Rizki Suwnada', 'JL. TUN SRI LANANG', '085363005046', 'Korban Bencana', 1.7011580, 101.3983500, 'Rumah depan Kantor Lurah', '2026-06-09 10:05:22', '2026-06-09 10:05:22'),
(5, '12345678', 'muhardi', 'jl bukit batrem', '09876543', 'Korban Bencana', NULL, NULL, 'banjir', '2026-06-24 02:22:21', '2026-06-24 02:22:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('44U6ZvhfohreFKyGFSn6urMLgti4bdcSlB8fJNLT', 10, '103.210.221.60', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYUFiT2w2ZXhselljRG1SaTVQOW9xSGdLb2JuZWJ3VDZWbU93VUU0eSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQvbGFwb3Jhbi9wZGY/YnVsYW49NiZ0YWh1bj0yMDI2IjtzOjU6InJvdXRlIjtzOjExOiJsYXBvcmFuLnBkZiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEwO30=', 1782295521),
('6zs35pAUSFZktbznskmst4nnjKlSx1VeIfTSjNCd', NULL, '81.217.16.32', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_7_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVFhOZGZraTllWlpzek1hZHJqeVVCYXJaWm1HTDlES3FsdWFWSHV2byI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vbWFpbC5zaWxvZ2JhbnNvcy5teS5pZCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1782291421),
('9anIwl8VRTrTpQhpteeZCylPAorIKf05EPxMs6Gr', NULL, '188.87.171.233', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaWg0bHNQUkVpVUdjd3BpaWZ1b0JQSE9udzUzdThud3ZKWVlBcFB4YiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782290731),
('chr5aETEdroHP6qAE9E1fUxjW9NmyrAA61Es8Dsj', NULL, '36.50.157.20', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMTJVVzBPVVJyYmFnMmxWVElxYlUyVnpqNUswQTljSFV6eFRTR2wycyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782291546),
('cHxCm2aCysOJA6Jgd7CnDh3CvtHRqHFWGSeh4AWm', 10, '182.1.35.26', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUzJtZXIydjl5dlpVSkkxSFF1OWFtajR6ZkpYSVpSZVBtSXpLUGRiciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQvbm90aWZpa2FzaSI7czo1OiJyb3V0ZSI7czoxNjoibm90aWZpa2FzaS5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEwO30=', 1782293087),
('fGEjXGLTjpyjOi5viYvjbViD3osqHfJLYanmmYO5', NULL, '34.229.194.196', 'okhttp/5.3.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMUtJQjVwQlprQTM4blBJb3VJYlVxMHBGa3BrdHBzdDRIYTdRMVNzSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782293161),
('FMJX4NDcYlWamOXVQ1m6QUlZO9oxYQB6sIVsyyPJ', NULL, '81.231.38.188', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN21FcjNpSzIxaUFZM1FUZHJNN0NKRVIxM09YNUp5eHlucDU0WVJTMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782286603),
('JZgmLFWk3LrmnCeLbaLt3yUFn6rgCwrfrOin5G5g', NULL, '36.92.231.74', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicFlxZVFRczVyQlZKUFRoQmZua2w0R1VPTDZFV0VjUXRaZkdZNWhqWCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cHM6Ly9zaWxvZ2JhbnNvcy5teS5pZC9ub3RpZmlrYXNpIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQvbG9naW4iO3M6NToicm91dGUiO3M6NToibG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782295037),
('LVLNFc39isTY0uCteagWtdZDGV9pXhGKAUsa8Tex', NULL, '54.199.254.108', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0NGMTliSkZZcFhFR1d4aE40MGRuYnpPcTBWcFFDRzNuYzNwWG1xdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782287617),
('p50NetdbjNcVRpy1VjTa5hgWLH6UJ5pFRcaVBFsJ', NULL, '199.244.88.219', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/105.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGpkWXZrQ0VjNlJJUkpxd1laUThXN2ZUcEZ5RzBFWHowcHE3MUxQWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly9zaWxvZ2JhbnNvcy5teS5pZC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782295243),
('RQEkYHcxMFA7IFq6MX37BbrHAJ3O4OkzPjaTWNEr', NULL, '34.229.194.196', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/138.0.7204.23 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidGZKYkxGaURVUzk3eDBYeGV3UVRwNWRHV241dUxZc3FIMzRvMFYwNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vc2lsb2diYW5zb3MubXkuaWQiO3M6NToicm91dGUiO047fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1782293217),
('RYDKsY3EGDSjw2XGDdo0ahg8cVxaMcJgcD7UemlY', NULL, '81.217.16.32', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_7_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaFBySlFiQWQ0TzI1SHFqMjRFb09XT3Vib0FnbTV4WXYyNE1qaTVNSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3LnNpbG9nYmFuc29zLm15LmlkIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1782291420);

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_keluars`
--

CREATE TABLE `stok_keluars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_keluar` varchar(255) NOT NULL,
  `penerima_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_keluar` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_keluars`
--

INSERT INTO `stok_keluars` (`id`, `no_keluar`, `penerima_id`, `tanggal_keluar`, `keterangan`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'SK-2026-001', 1, '2026-06-09', 'bantuan lansia', 1, '2026-06-09 09:22:59', '2026-06-09 09:22:59'),
(2, 'SK-2026-002', 5, '2026-06-24', 'bantuan banjir', 10, '2026-06-24 02:23:15', '2026-06-24 02:23:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_keluar_details`
--

CREATE TABLE `stok_keluar_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stok_keluar_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `batch` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_keluar_details`
--

INSERT INTO `stok_keluar_details` (`id`, `stok_keluar_id`, `barang_id`, `qty`, `batch`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 50, 'B-001A', '2026-06-09 09:22:59', '2026-06-09 09:22:59'),
(2, 2, 1, 100, 'B-001A', '2026-06-24 02:23:15', '2026-06-24 02:23:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_masuks`
--

CREATE TABLE `stok_masuks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_masuk` varchar(255) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_masuks`
--

INSERT INTO `stok_masuks` (`id`, `no_masuk`, `supplier_id`, `tanggal_masuk`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'SM-2026-001', 1, '2026-06-09', 1, '2026-06-09 09:15:03', '2026-06-09 09:15:03'),
(2, 'SM-2026-002', 2, '2026-06-09', 10, '2026-06-09 13:58:55', '2026-06-09 13:58:55'),
(3, 'SM-2026-003', 3, '2026-06-01', 10, '2026-06-09 14:00:30', '2026-06-09 14:00:30'),
(4, 'SM-2026-004', 3, '2026-06-05', 10, '2026-06-09 14:01:29', '2026-06-09 14:01:29'),
(5, 'SM-2026-005', 1, '2026-06-09', 10, '2026-06-09 15:38:34', '2026-06-09 15:38:34'),
(6, 'SM-2026-006', 3, '2026-06-09', 10, '2026-06-09 15:38:44', '2026-06-09 15:38:44'),
(7, 'SM-2026-007', 2, '2026-06-09', 10, '2026-06-09 15:38:49', '2026-06-09 15:38:49'),
(8, 'SM-2026-008', 2, '2026-06-09', 10, '2026-06-09 15:38:55', '2026-06-09 15:38:55'),
(9, 'SM-2026-009', 1, '2026-06-09', 10, '2026-06-09 15:39:01', '2026-06-09 15:39:01'),
(10, 'SM-2026-010', 1, '2026-06-09', 10, '2026-06-09 15:39:12', '2026-06-09 15:39:12'),
(11, 'SM-2026-011', 1, '2026-06-09', 10, '2026-06-09 15:39:17', '2026-06-09 15:39:17'),
(12, 'SM-2026-012', 6, '2026-05-01', 10, '2026-06-23 10:56:32', '2026-06-23 10:56:32'),
(13, 'SM-2026-013', 6, '2026-04-01', 10, '2026-06-23 10:56:55', '2026-06-23 10:56:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_masuk_details`
--

CREATE TABLE `stok_masuk_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `stok_masuk_id` bigint(20) UNSIGNED NOT NULL,
  `barang_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `qty_sisa` int(11) NOT NULL,
  `harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `expire_date` date DEFAULT NULL,
  `batch` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `stok_masuk_details`
--

INSERT INTO `stok_masuk_details` (`id`, `stok_masuk_id`, `barang_id`, `qty`, `qty_sisa`, `harga`, `expire_date`, `batch`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 300, 150, 12000.00, NULL, 'B-001A', 'aktif', '2026-06-09 09:15:03', '2026-06-24 02:23:15'),
(2, 2, 4, 50, 50, 30000.00, NULL, 'B-002A', 'aktif', '2026-06-09 13:58:55', '2026-06-09 13:58:55'),
(3, 3, 2, 50, 50, 16000.00, '2026-06-08', 'B-003A', 'kadaluarsa', '2026-06-09 14:00:30', '2026-06-09 15:29:27'),
(4, 4, 2, 50, 50, 16000.00, '2026-06-01', 'B-004A', 'kadaluarsa', '2026-06-09 14:01:29', '2026-06-09 15:11:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_telp` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `alamat`, `no_telp`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Bulog Dumai', 'Jl. Sudirman No.1', '0765-123456', 'bulog@dumai.go.id', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(2, 'Distributor Sejahtera', 'Jl. Pattimura No.5', '0813-1111-2222', 'dist@sejahtera.com', '2026-06-09 08:48:04', '2026-06-09 08:48:04'),
(3, 'ATENSI Kemensos', 'Jl. Salemba Raya No. 28, Jakarta Pusat', '171', 'persuratan@kemsos.go.id', '2026-06-09 10:03:00', '2026-06-09 10:03:00'),
(4, 'Grafika Kencana', 'Dumai Jalan Sultan Syarif Kasim no.21', '082383788899', 'GrafikaKencana@gmail.com', '2026-06-23 10:44:33', '2026-06-23 10:44:33'),
(5, 'CV. LAKSAMANA KOMPUTER TEKNOLOGI', 'JL. Hayam Wuruk', '081365545960', NULL, '2026-06-23 10:45:16', '2026-06-23 10:45:16'),
(6, 'PT. TAMPOER UTAMA', 'JL. JENDRAL SUDIRMAN NO.415 KELURAHAN DUMAI KOTA KECMATAN DUMAI KOTA', '08137338652', NULL, '2026-06-23 10:45:55', '2026-06-23 10:45:55'),
(7, 'CV.PUTRI KOSAKA', 'Jl. Bangun Sari Gg. nenas', '081365728218', NULL, '2026-06-23 10:46:19', '2026-06-23 10:46:19'),
(8, 'SURYA NIAGA JAYA CV', 'JL. SS.KASIM NO.246', '08127506183', 'suryaniaga12@gmail.com', '2026-06-23 10:47:10', '2026-06-23 10:47:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'petugas',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@dinsos.go.id', NULL, '$2y$12$3xMPsy0FDk.KrLB0BTtOIeknTN6stlyOg/TPEjkVH9WoC.NVqpmue', 'admin', 'JcyhzmZEldK4T0gn7DpAldKPkJC48q2ueRdBL19xrXDzN2KUifvy5mMtaeHs', '2026-06-09 08:48:03', '2026-06-09 08:48:03'),
(2, 'Budi Santoso', 'petugas@dinsos.go.id', NULL, '$2y$12$Ehxron1EPmoOkT64SyU1lOanjC/vQlfLt28Z2aw8ic/q5S9hA.6BK', 'petugas', NULL, '2026-06-09 08:48:03', '2026-06-09 08:48:03'),
(8, 'Kepala Dinas', 'pimpinan@dinsos.go.id', NULL, '$2y$12$YG4v/iXn6oZY.tBekT0lK.OHfk8cNfKjcghALqmXX6kOc0kwzAlKu', 'pimpinan', NULL, '2026-06-09 13:48:11', '2026-06-09 13:48:11'),
(9, 'Ikhal Rizki Suwanda', 'ikhalrizki1407@gmail.com', NULL, '$2y$12$E8jGDeKopYWuu4J8SGSlnOeLrPkPwSaHmS0cdFelqxiOuMRJM.0bq', 'petugas', NULL, '2026-06-09 13:48:54', '2026-06-09 13:48:54'),
(10, 'Ikhal Rizki Suwanda', 'ikhalrizki1402@gmail.com', NULL, '$2y$12$.SAdXMFcAs0nBHEdgFAA2uKToqFhnCEt0cCGdaT1UAYH0QD4JFeLG', 'admin', NULL, '2026-06-09 13:49:13', '2026-06-09 13:49:13');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barangs_kode_barang_unique` (`kode_barang`),
  ADD KEY `barangs_kategori_id_foreign` (`kategori_id`);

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
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indeks untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indeks untuk tabel `notifikasis`
--
ALTER TABLE `notifikasis`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penerimas`
--
ALTER TABLE `penerimas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penerimas_nik_unique` (`nik`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indeks untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `stok_keluars`
--
ALTER TABLE `stok_keluars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stok_keluars_no_keluar_unique` (`no_keluar`),
  ADD KEY `stok_keluars_penerima_id_foreign` (`penerima_id`),
  ADD KEY `stok_keluars_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `stok_keluar_details`
--
ALTER TABLE `stok_keluar_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_keluar_details_stok_keluar_id_foreign` (`stok_keluar_id`),
  ADD KEY `stok_keluar_details_barang_id_foreign` (`barang_id`);

--
-- Indeks untuk tabel `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stok_masuks_no_masuk_unique` (`no_masuk`),
  ADD KEY `stok_masuks_supplier_id_foreign` (`supplier_id`),
  ADD KEY `stok_masuks_created_by_foreign` (`created_by`);

--
-- Indeks untuk tabel `stok_masuk_details`
--
ALTER TABLE `stok_masuk_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stok_masuk_details_stok_masuk_id_foreign` (`stok_masuk_id`),
  ADD KEY `stok_masuk_details_barang_id_foreign` (`barang_id`);

--
-- Indeks untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barangs`
--
ALTER TABLE `barangs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `notifikasis`
--
ALTER TABLE `notifikasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `penerimas`
--
ALTER TABLE `penerimas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stok_keluars`
--
ALTER TABLE `stok_keluars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `stok_keluar_details`
--
ALTER TABLE `stok_keluar_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `stok_masuks`
--
ALTER TABLE `stok_masuks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `stok_masuk_details`
--
ALTER TABLE `stok_masuk_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barangs`
--
ALTER TABLE `barangs`
  ADD CONSTRAINT `barangs_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_keluars`
--
ALTER TABLE `stok_keluars`
  ADD CONSTRAINT `stok_keluars_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stok_keluars_penerima_id_foreign` FOREIGN KEY (`penerima_id`) REFERENCES `penerimas` (`id`);

--
-- Ketidakleluasaan untuk tabel `stok_keluar_details`
--
ALTER TABLE `stok_keluar_details`
  ADD CONSTRAINT `stok_keluar_details_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`),
  ADD CONSTRAINT `stok_keluar_details_stok_keluar_id_foreign` FOREIGN KEY (`stok_keluar_id`) REFERENCES `stok_keluars` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_masuks`
--
ALTER TABLE `stok_masuks`
  ADD CONSTRAINT `stok_masuks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stok_masuks_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Ketidakleluasaan untuk tabel `stok_masuk_details`
--
ALTER TABLE `stok_masuk_details`
  ADD CONSTRAINT `stok_masuk_details_barang_id_foreign` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`),
  ADD CONSTRAINT `stok_masuk_details_stok_masuk_id_foreign` FOREIGN KEY (`stok_masuk_id`) REFERENCES `stok_masuks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
