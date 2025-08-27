-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2025 at 10:30 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `supermetro`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `passenger_id` bigint(20) UNSIGNED DEFAULT NULL,
  `schedule_id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `pickup_location` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `scheduled_time` datetime NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `route_id` bigint(20) UNSIGNED NOT NULL,
  `seat_number` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `passenger_id`, `schedule_id`, `bus_id`, `pickup_location`, `destination`, `scheduled_time`, `status`, `created_at`, `updated_at`, `route_id`, `seat_number`, `user_id`) VALUES
(45, 95, 4, 1, 'Maseno', '2025-04-20T10:54', '2025-04-20 10:54:00', 'Approved', '2025-04-20 05:00:21', '2025-04-20 05:00:21', 10, 6, 0),
(46, 96, 4, 1, 'Maseno', '2025-04-20T11:09', '2025-04-20 11:09:00', 'Approved', '2025-04-20 05:10:24', '2025-04-20 05:10:24', 10, 9, 0),
(47, 97, 4, 1, 'Maseno', '2025-04-22T10:50', '2025-04-22 10:50:00', 'Cancelled', '2025-04-21 04:54:03', '2025-04-21 05:01:52', 10, 8, 0),
(48, 98, 4, 1, 'Maseno', '2025-04-21T10:55', '2025-04-21 10:55:00', 'Approved', '2025-04-21 04:55:25', '2025-04-21 04:55:25', 10, 8, 0),
(49, 99, 4, 1, 'Maseno', 'Kisumu', '2025-04-21 11:12:00', 'Approved', '2025-04-21 05:15:24', '2025-04-21 05:15:24', 10, 9, 0),
(50, 100, 4, 1, 'Maseno', 'Kisumu', '2025-04-22 11:26:00', 'Cancelled', '2025-04-21 05:27:24', '2025-04-21 05:27:56', 10, 8, 3);

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

CREATE TABLE `buses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `registration_number` varchar(255) NOT NULL,
  `bus_model` varchar(255) NOT NULL,
  `seating_capacity` int(10) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`id`, `registration_number`, `bus_model`, `seating_capacity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'ABC123', 'Bus Model 1', 51, 'active', '2025-03-29 13:20:29', '2025-04-20 04:46:28'),
(2, 'XYZ456', 'Bus Model 2', 30, 'active', '2025-03-29 13:20:29', '2025-04-20 04:46:42'),
(3, 'CBD123', 'Bus Model 3', 40, 'active', '2025-03-29 13:20:29', '2025-04-20 04:46:56'),
(4, 'YZX456', 'Bus Model 4', 30, 'active', '2025-03-29 13:20:29', '2025-04-20 04:47:11'),
(6, 'REGBUS', 'model', 23, 'active', '2025-04-09 04:50:01', '2025-04-20 04:26:13'),
(11, 'REGABC', 'Model', 100, 'active', '2025-04-20 04:27:49', '2025-04-20 04:27:49');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `percentage` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `discounts`
--

INSERT INTO `discounts` (`id`, `name`, `percentage`, `created_at`, `updated_at`) VALUES
(3, 'Discount', 10, '2025-04-09 14:37:16', '2025-04-20 04:43:14'),
(4, 'Christmass', 20, '2025-04-20 04:43:59', '2025-04-20 04:43:59');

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
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lost_item_reports`
--

CREATE TABLE `lost_item_reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_registration` varchar(255) NOT NULL,
  `travel_date` date NOT NULL,
  `luggage_description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lost_item_reports`
--

INSERT INTO `lost_item_reports` (`id`, `bus_registration`, `travel_date`, `luggage_description`, `created_at`, `updated_at`) VALUES
(1, '22', '2025-04-20', 'Desc', '2025-04-20 08:04:45', '2025-04-20 08:04:45');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2020_05_21_100000_create_teams_table', 1),
(7, '2020_05_21_200000_create_team_user_table', 1),
(8, '2020_05_21_300000_create_team_invitations_table', 1),
(9, '2023_07_07_072130_create_passengers_table', 1),
(10, '2023_07_07_080741_create_buses_table', 1),
(11, '2023_07_07_085810_create_routes_table', 1),
(12, '2023_07_07_090313_create_schedules_table', 1),
(13, '2023_07_07_090314_create_bookings_table', 1),
(14, '2023_07_07_090742_create_payments_table', 1),
(15, '2023_07_07_121848_create_sessions_table', 1),
(16, '2023_08_03_091139_create_seat_reservations_table', 1),
(17, '2023_08_04_143925_add_pickup_destination_to_bookings', 1),
(18, '2023_08_05_100555_modify_passengers_table_add_nullable_contact_no', 1),
(19, '2023_08_05_102930_modify_passenger_id_in_bookings_table', 1),
(20, '2023_08_10_091306_create_roles_table', 1),
(21, '2023_08_10_091409_create_permissions_table', 1),
(22, '2023_08_10_114931_create_role_permission_table', 1),
(23, '2023_08_11_043703_add_guard_name_to_roles_table', 1),
(24, '2024_03_16_074323_create_payment_methods_table', 1),
(25, '2024_03_16_092710_add_payment_methodinfo_to_payment_methods_table', 1),
(26, '2024_05_09_101007_create_paypal_transactions_table', 1),
(27, '2024_05_13_220557_create_feedback_table', 1),
(28, '2024_05_13_221250_create_lost_item_reports_table', 1),
(29, '2025_03_31_124326_create_contacts_table', 2),
(31, '2025_04_09_170739_create_discounts_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`id`, `name`, `email`, `contact_no`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:08:03', '2025-03-29 17:08:03', 0),
(2, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:20:23', '2025-03-29 17:20:23', 0),
(3, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:27:28', '2025-03-29 17:27:28', 0),
(4, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:28:21', '2025-03-29 17:28:21', 0),
(22, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:49:48', '2025-03-29 17:49:48', 0),
(23, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:50:32', '2025-03-29 17:50:32', 0),
(24, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:51:39', '2025-03-29 17:51:39', 0),
(25, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:52:47', '2025-03-29 17:52:47', 0),
(26, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:53:43', '2025-03-29 17:53:43', 0),
(27, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:54:35', '2025-03-29 17:54:35', 0),
(28, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:58:05', '2025-03-29 17:58:05', 0),
(29, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:58:52', '2025-03-29 17:58:52', 0),
(30, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:59:19', '2025-03-29 17:59:19', 0),
(31, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 17:59:55', '2025-03-29 17:59:55', 0),
(32, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:01:05', '2025-03-29 18:01:05', 0),
(33, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:01:22', '2025-03-29 18:01:22', 0),
(34, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:03:37', '2025-03-29 18:03:37', 0),
(35, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:06:14', '2025-03-29 18:06:14', 0),
(36, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:09:40', '2025-03-29 18:09:40', 0),
(37, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:10:36', '2025-03-29 18:10:36', 0),
(38, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:11:08', '2025-03-29 18:11:08', 0),
(39, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:12:28', '2025-03-29 18:12:28', 0),
(40, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:13:11', '2025-03-29 18:13:11', 0),
(41, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:15:25', '2025-03-29 18:15:25', 0),
(42, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:16:18', '2025-03-29 18:16:18', 0),
(43, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:16:19', '2025-03-29 18:16:19', 0),
(44, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-03-29 18:28:00', '2025-03-29 18:28:00', 0),
(45, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-31 10:11:18', '2025-03-31 10:11:18', 0),
(46, 'Name', 'wyclifouma60@gmail.com', '0110425085', '2025-03-31 10:11:22', '2025-03-31 10:11:22', 0),
(47, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:22:30', '2025-04-09 17:22:30', 0),
(48, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:25:41', '2025-04-09 17:25:41', 0),
(49, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:30:00', '2025-04-09 17:30:00', 0),
(50, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:31:46', '2025-04-09 17:31:46', 0),
(51, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:40:15', '2025-04-09 17:40:15', 0),
(52, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:43:31', '2025-04-09 17:43:31', 0),
(53, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:54:28', '2025-04-09 17:54:28', 0),
(54, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:55:01', '2025-04-09 17:55:01', 0),
(55, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 17:58:33', '2025-04-09 17:58:33', 0),
(56, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:02:12', '2025-04-09 18:02:12', 0),
(57, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:02:15', '2025-04-09 18:02:15', 0),
(58, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:04:00', '2025-04-09 18:04:00', 0),
(59, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:04:09', '2025-04-09 18:04:09', 0),
(60, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:07:21', '2025-04-09 18:07:21', 0),
(61, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:07:37', '2025-04-09 18:07:37', 0),
(62, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:10:41', '2025-04-09 18:10:41', 0),
(63, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:10:51', '2025-04-09 18:10:51', 0),
(64, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:11:20', '2025-04-09 18:11:20', 0),
(65, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:12:05', '2025-04-09 18:12:05', 0),
(66, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:12:37', '2025-04-09 18:12:37', 0),
(67, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:15:39', '2025-04-09 18:15:39', 0),
(68, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:17:08', '2025-04-09 18:17:08', 0),
(69, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:18:11', '2025-04-09 18:18:11', 0),
(70, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:18:45', '2025-04-09 18:18:45', 0),
(71, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:19:38', '2025-04-09 18:19:38', 0),
(72, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:20:54', '2025-04-09 18:20:54', 0),
(73, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:21:30', '2025-04-09 18:21:30', 0),
(74, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:21:53', '2025-04-09 18:21:53', 0),
(75, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-09 18:23:17', '2025-04-09 18:23:17', 0),
(76, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:23:44', '2025-04-09 18:23:44', 0),
(77, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:23:55', '2025-04-09 18:23:55', 0),
(78, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:24:19', '2025-04-09 18:24:19', 0),
(79, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:24:56', '2025-04-09 18:24:56', 0),
(80, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-09 18:37:10', '2025-04-09 18:37:10', 0),
(81, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 01:55:36', '2025-04-10 01:55:36', 0),
(82, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 01:58:31', '2025-04-10 01:58:31', 0),
(83, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 02:06:22', '2025-04-10 02:06:22', 0),
(84, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 02:33:41', '2025-04-10 02:33:41', 0),
(85, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 02:37:07', '2025-04-10 02:37:07', 0),
(86, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 02:38:40', '2025-04-10 02:38:40', 0),
(87, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-10 02:48:12', '2025-04-10 02:48:12', 0),
(88, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 03:02:05', '2025-04-10 03:02:05', 0),
(89, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 03:12:45', '2025-04-10 03:12:45', 0),
(90, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-10 03:20:20', '2025-04-10 03:20:20', 0),
(91, 'Wyclif Ouma Mbuya', '4656@gmail.com', '3444444444', '2025-04-10 04:39:40', '2025-04-10 04:39:40', 0),
(92, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-10 04:41:07', '2025-04-10 04:41:07', 0),
(93, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-20 03:59:22', '2025-04-20 03:59:22', 0),
(94, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-20 04:00:22', '2025-04-20 04:00:22', 0),
(95, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-20 05:00:21', '2025-04-20 05:00:21', 0),
(96, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-20 05:10:24', '2025-04-20 05:10:24', 0),
(97, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-21 04:54:03', '2025-04-21 04:54:03', 3),
(98, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-21 04:55:24', '2025-04-21 04:55:24', 3),
(99, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-21 05:15:23', '2025-04-21 05:15:23', 3),
(100, 'Wyclif 233 Ouma', 'wyclifouma60@gmail.com', '0110425085', '2025-04-21 05:27:24', '2025-04-21 05:27:24', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `passenger_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `payment_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `passenger_id`, `amount`, `payment_method`, `status`, `payment_date`, `created_at`, `updated_at`) VALUES
(56, 45, 95, 80.00, 'mpesa', 'pending', '2025-04-20 05:03:16', '2025-04-20 05:03:16', '2025-04-20 05:03:16'),
(57, 45, 95, 80.00, 'mpesa', 'pending', '2025-04-20 05:04:47', '2025-04-20 05:04:47', '2025-04-20 05:04:47'),
(58, 45, 95, 80.00, 'mpesa', 'pending', '2025-04-20 05:05:39', '2025-04-20 05:05:39', '2025-04-20 05:05:39'),
(59, 45, 95, 80.00, 'mpesa', 'pending', '2025-04-20 05:05:42', '2025-04-20 05:05:42', '2025-04-20 05:05:42'),
(60, 46, 96, 80.00, 'mpesa', 'pending', '2025-04-20 05:10:39', '2025-04-20 05:10:39', '2025-04-20 05:10:39'),
(61, 46, 96, 80.00, 'mpesa', 'pending', '2025-04-20 05:11:31', '2025-04-20 05:11:31', '2025-04-20 05:11:31'),
(62, 46, 96, 80.00, 'mpesa', 'pending', '2025-04-20 05:11:33', '2025-04-20 05:11:33', '2025-04-20 05:11:33'),
(63, 48, 98, 90.00, 'mpesa', 'pending', '2025-04-21 04:55:41', '2025-04-21 04:55:41', '2025-04-21 04:55:41'),
(64, 48, 98, 90.00, 'mpesa', 'pending', '2025-04-21 04:55:44', '2025-04-21 04:55:44', '2025-04-21 04:55:44'),
(65, 49, 99, 90.00, 'mpesa', 'pending', '2025-04-21 05:15:36', '2025-04-21 05:15:36', '2025-04-21 05:15:36'),
(66, 49, 99, 90.00, 'mpesa', 'pending', '2025-04-21 05:15:38', '2025-04-21 05:15:38', '2025-04-21 05:15:38'),
(67, 50, 100, 90.00, 'mpesa', 'pending', '2025-04-21 05:27:36', '2025-04-21 05:27:36', '2025-04-21 05:27:36'),
(68, 50, 100, 90.00, 'mpesa', 'pending', '2025-04-21 05:27:39', '2025-04-21 05:27:39', '2025-04-21 05:27:39');

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_methodinfo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `user_id`, `payment_method`, `created_at`, `updated_at`, `payment_methodinfo`) VALUES
(8, 1, 'mpesa', '2025-04-09 09:02:56', '2025-04-09 09:02:56', '254110425085'),
(14, 2, 'mpesa', '2025-04-09 14:05:46', '2025-04-10 01:12:58', '254791405766'),
(16, 2, 'mpesa', '2025-04-20 04:17:00', '2025-04-20 04:17:00', '254110425085'),
(17, 1, 'mpesa', '2025-04-20 05:08:33', '2025-04-20 05:08:33', '254792467212'),
(18, 3, 'mpesa', '2025-04-21 04:54:51', '2025-04-21 04:54:51', '254110425085');

-- --------------------------------------------------------

--
-- Table structure for table `paypal_transactions`
--

CREATE TABLE `paypal_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `guard_name` varchar(255) NOT NULL DEFAULT 'web'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role_permission`
--

CREATE TABLE `role_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `start_location` varchar(255) NOT NULL,
  `end_location` varchar(255) NOT NULL,
  `distance` decimal(8,2) NOT NULL,
  `duration` int(11) NOT NULL,
  `fare` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`id`, `bus_id`, `start_location`, `end_location`, `distance`, `duration`, `fare`, `created_at`, `updated_at`) VALUES
(1, 6, 'Ruiru', 'Limuru', 100.00, 120, 50.00, '2025-03-29 13:20:29', '2025-04-09 04:50:31'),
(2, 11, 'Thika', 'Kikuyu', 100.00, 120, 200.00, '2025-03-29 13:20:29', '2025-04-20 04:29:08'),
(3, 3, 'Kikuyu', 'Ruiru', 100.00, 120, 50.00, '2025-03-29 13:20:29', '2025-03-29 13:20:29'),
(6, 3, 'Kisumu', 'Maseno', 100.00, 100, 2.00, '2025-03-29 14:44:02', '2025-04-09 15:26:35'),
(9, 3, 'Nairobi', 'Kisumu', 120.00, 18, 500.00, '2025-04-20 04:30:14', '2025-04-20 04:30:14'),
(10, 1, 'Maseno', 'Kisumu', 35.00, 40, 100.00, '2025-04-20 04:48:44', '2025-04-20 04:48:44');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `route_id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `departure_time` time NOT NULL,
  `arrival_time` time NOT NULL,
  `schedule_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `route_id`, `bus_id`, `departure_time`, `arrival_time`, `schedule_date`, `created_at`, `updated_at`) VALUES
(1, 3, 2, '08:00:00', '08:30:00', '2025-03-30', '2025-03-29 13:20:29', '2025-03-29 13:20:29'),
(4, 10, 1, '09:31:00', '10:32:00', '2025-04-20', '2025-03-29 15:31:39', '2025-04-20 04:53:19'),
(7, 6, 2, '09:00:00', '10:41:00', '2025-04-20', '2025-04-20 04:42:34', '2025-04-20 04:42:34');

-- --------------------------------------------------------

--
-- Table structure for table `seat_reservations`
--

CREATE TABLE `seat_reservations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `passenger_id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `bus_id` bigint(20) UNSIGNED NOT NULL,
  `seat_number` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seat_reservations`
--

INSERT INTO `seat_reservations` (`id`, `user_id`, `passenger_id`, `booking_id`, `bus_id`, `seat_number`, `created_at`, `updated_at`) VALUES
(40, 1, 95, 45, 1, 6, '2025-04-20 05:00:21', '2025-04-20 05:00:21'),
(41, 1, 96, 46, 1, 9, '2025-04-20 05:10:24', '2025-04-20 05:10:24'),
(42, 3, 97, 47, 1, 8, '2025-04-21 04:54:03', '2025-04-21 04:54:03'),
(43, 3, 98, 48, 1, 8, '2025-04-21 04:55:25', '2025-04-21 04:55:25'),
(44, 3, 99, 49, 1, 9, '2025-04-21 05:15:24', '2025-04-21 05:15:24'),
(45, 3, 100, 50, 1, 8, '2025-04-21 05:27:24', '2025-04-21 05:27:24');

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
('gINjjogSyUSmW7HsGFBBIVBhsXxKpsUg1AkxqXrS', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'YToxMTp7czo2OiJfdG9rZW4iO3M6NDA6IjljanhoOW5POWt6RTMzZTZ5WkhlTGxLdHczN0ZmTVNhaUNtbE1ydmUiO3M6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjIxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO3M6MjE6InBhc3N3b3JkX2hhc2hfc2FuY3R1bSI7czo2MDoiJDJ5JDEwJDdNbjg3RXUydW5abmswSnNkc0d0M08uNzYvL1d0RXhrL2V4U0t3b2RpMWZvTVNOaVpva3BhIjtzOjE1OiJwaWNrdXBfbG9jYXRpb24iO3M6NjoiTWFzZW5vIjtzOjExOiJkZXN0aW5hdGlvbiI7czo2OiJLaXN1bXUiO3M6MTQ6InNjaGVkdWxlZF90aW1lIjtzOjE5OiIyMDI1LTA0LTIyIDExOjI2OjAwIjtzOjY6ImJ1c19pZCI7czoxOiIxIjtzOjExOiJzZWF0X251bWJlciI7czoxOiI4IjtzOjIyOiJQSFBERUJVR0JBUl9TVEFDS19EQVRBIjthOjA6e319', 1745224088);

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
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_url` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_url`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin_example@gmail.com', 'admin', NULL, '$2y$10$1WOv4BuOdAtUFT5sPy8VK.UKN11yvvkAWNXZT5b4mg/lo977ViVoC', NULL, NULL, NULL, NULL, NULL, 'logo.svg', '2025-03-29 13:20:30', '2025-04-20 10:39:43'),
(2, 'User', 'wyclifouma60@gmail.com', 'user', NULL, '$2y$10$CN1U/4zSa0a/h910A9IN5ug4pFjOSATNGBcY31DQbrmxK4qMxASlO', NULL, NULL, NULL, NULL, NULL, NULL, '2025-03-29 15:34:27', '2025-03-29 15:34:27'),
(3, 'user@mail.com', 'user@mail.com', 'user', NULL, '$2y$10$7Mn87Eu2unZnk0JsdsGt3O.76//WtExk/exSKwodi1foMSNiZokpa', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-21 04:50:22', '2025-04-21 04:50:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_passenger_id_foreign` (`passenger_id`),
  ADD KEY `bookings_schedule_id_foreign` (`schedule_id`),
  ADD KEY `bookings_bus_id_foreign` (`bus_id`),
  ADD KEY `bookings_route_id_foreign` (`route_id`);

--
-- Indexes for table `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buses_registration_number_unique` (`registration_number`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contacts_user_id_foreign` (`user_id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `discounts_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lost_item_reports`
--
ALTER TABLE `lost_item_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`),
  ADD KEY `payments_passenger_id_foreign` (`passenger_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payment_methods_user_id_foreign` (`user_id`);

--
-- Indexes for table `paypal_transactions`
--
ALTER TABLE `paypal_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_unique` (`name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `role_permission`
--
ALTER TABLE `role_permission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_permission_role_id_foreign` (`role_id`),
  ADD KEY `role_permission_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `routes_bus_id_foreign` (`bus_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_route_id_foreign` (`route_id`),
  ADD KEY `schedules_bus_id_foreign` (`bus_id`);

--
-- Indexes for table `seat_reservations`
--
ALTER TABLE `seat_reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seat_reservations_user_id_foreign` (`user_id`),
  ADD KEY `seat_reservations_passenger_id_foreign` (`passenger_id`),
  ADD KEY `seat_reservations_booking_id_foreign` (`booking_id`),
  ADD KEY `seat_reservations_bus_id_foreign` (`bus_id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `buses`
--
ALTER TABLE `buses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lost_item_reports`
--
ALTER TABLE `lost_item_reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `paypal_transactions`
--
ALTER TABLE `paypal_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role_permission`
--
ALTER TABLE `role_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `seat_reservations`
--
ALTER TABLE `seat_reservations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_route_id_foreign` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `role_permission`
--
ALTER TABLE `role_permission`
  ADD CONSTRAINT `role_permission_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permission_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `routes`
--
ALTER TABLE `routes`
  ADD CONSTRAINT `routes_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `schedules_route_id_foreign` FOREIGN KEY (`route_id`) REFERENCES `routes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `seat_reservations`
--
ALTER TABLE `seat_reservations`
  ADD CONSTRAINT `seat_reservations_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `seat_reservations_bus_id_foreign` FOREIGN KEY (`bus_id`) REFERENCES `buses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `seat_reservations_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `seat_reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `team_invitations`
--
ALTER TABLE `team_invitations`
  ADD CONSTRAINT `team_invitations_team_id_foreign` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
