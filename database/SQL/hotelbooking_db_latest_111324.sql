-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2024 at 07:26 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotelbooking_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `id` int(10) UNSIGNED NOT NULL,
  `bank_qr` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bank_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banks`
--

INSERT INTO `banks` (`id`, `bank_qr`, `bank_name`, `bank_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, '1717742256_f616a3b6386f4ce08ae707b424d2bdb8.png', 'Gcash', '09453813158', '2024-06-06 19:46:34', '2024-06-06 22:37:36', NULL),
(4, '1717742274_paymaya_qr.png', 'Paymaya', '09453813158', '2024-06-06 22:37:54', '2024-06-06 22:37:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cancellation_policy`
--

CREATE TABLE `cancellation_policy` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hours_before_cancellation` int(11) NOT NULL,
  `refund_percentage` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_attendance`
--

CREATE TABLE `employee_attendance` (
  `id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `clock_in` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clock_out` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `today_date` date NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_inventory_shifts`
--

CREATE TABLE `employee_inventory_shifts` (
  `id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `store_order_id` int(10) UNSIGNED NOT NULL,
  `beginning_inventory` int(11) NOT NULL,
  `ending_inventory` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_schedules`
--

CREATE TABLE `employee_schedules` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `time_from` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time_to` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `venue` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `capacity` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `name`, `image`, `date`, `venue`, `price`, `capacity`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, '2024 Miss Universe', '1717634990.jpg', '2018-05-18', 'Hotel Pool Area', 2500, 550, 'Miss Universe event in Tuguegarao City', 1, '2024-06-05 16:47:44', '2024-06-05 17:02:50'),
(2, 'Food Festival', '1717634971.jpg', '2018-04-18', 'Hotel Pool Area', 3500, 350, 'Cultural Performance with food testing sessions.', 1, '2024-06-05 16:47:45', '2024-06-05 17:02:59'),
(3, 'Bamboo Concert', '1717634962.jpg', '2018-04-20', 'Leonat Conference Hall', 0, 250, 'Enjoy the happiness bamboo concert in the evening.', 1, '2024-06-05 16:47:45', '2024-06-05 17:01:32'),
(4, 'Mikrotik Philippines Meeting', '1717634955.jpg', '2018-04-15', 'Darfurd Conference Hall', 0, 100, 'Leaders of minority society discuss the involvement in politics.', 1, '2024-06-05 16:47:45', '2024-06-05 17:00:38'),
(5, 'Congress Meeting', '1717634946.jpg', '2018-04-10', 'Kafe Conference Hall', 5400, 60, 'Talks by industry veterans on Central Bank limits on foreign loans.', 1, '2024-06-05 16:47:45', '2024-06-05 17:00:02');

-- --------------------------------------------------------

--
-- Table structure for table `event_bookings`
--

CREATE TABLE `event_bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `number_of_tickets` int(11) NOT NULL,
  `total_cost` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `payment` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `event_bookings`
--

INSERT INTO `event_bookings` (`id`, `number_of_tickets`, `total_cost`, `status`, `payment`, `user_id`, `event_id`, `created_at`, `updated_at`) VALUES
(1, 10, 0, 1, 1, 2, 3, '2024-06-05 16:47:45', NULL),
(2, 2, 5000, 1, 0, 2, 1, '2024-06-05 16:47:45', NULL),
(3, 4, 10000, 0, 0, 3, 1, '2024-06-05 16:47:45', NULL),
(4, 3, 10500, 1, 0, 4, 2, '2024-06-05 16:47:46', NULL),
(5, 1, 5400, 1, 1, 4, 5, '2024-06-05 16:47:46', NULL),
(6, 6, 15000, 1, 0, 5, 1, '2024-06-05 16:47:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `name`, `icon`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Air Conditioner', 'air_conditioner.png', 1, '2024-06-05 16:47:42', NULL),
(2, 'Bathtub', 'bathtub.png', 1, '2024-06-05 16:47:42', NULL),
(3, 'Breakfast', 'breakfast.png', 1, '2024-06-05 16:47:42', NULL),
(4, 'Computer', 'computer.png', 1, '2024-06-05 16:47:42', NULL),
(5, 'First Aid Kit', 'first_aid_kit.png', 1, '2024-06-05 16:47:42', NULL),
(6, 'Hair Dryer', 'hair_dryer.png', 1, '2024-06-05 16:47:42', NULL),
(7, 'Mini Bar', 'mini_bar.png', 1, '2024-06-05 16:47:42', NULL),
(8, 'Mini Cooler', 'mini_cooler.png', 1, '2024-06-05 16:47:43', NULL),
(9, 'Parking', 'parking.png', 1, '2024-06-05 16:47:43', NULL),
(10, 'Telephone', 'telephone.png', 1, '2024-06-05 16:47:43', NULL),
(11, 'Television', 'television.png', 1, '2024-06-05 16:47:43', NULL),
(12, 'Wifi', 'wifi.png', 1, '2024-06-05 16:47:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `facility_room_type`
--

CREATE TABLE `facility_room_type` (
  `facility_id` int(10) UNSIGNED NOT NULL,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facility_room_type`
--

INSERT INTO `facility_room_type` (`facility_id`, `room_type_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2024-06-05 16:47:43', NULL),
(2, 1, '2024-06-05 16:47:43', NULL),
(3, 1, '2024-06-05 16:47:43', NULL),
(4, 1, '2024-06-05 16:47:43', NULL),
(5, 1, '2024-06-05 16:47:43', NULL),
(6, 1, '2024-06-05 16:47:43', NULL),
(7, 1, '2024-06-05 16:47:43', NULL),
(8, 1, '2024-06-05 16:47:43', NULL),
(9, 1, '2024-06-05 16:47:43', NULL),
(10, 1, '2024-06-05 16:47:43', NULL),
(11, 1, '2024-06-05 16:47:43', NULL),
(12, 1, '2024-06-05 16:47:43', NULL),
(1, 2, '2024-06-05 16:47:43', NULL),
(2, 2, '2024-06-05 16:47:43', NULL),
(3, 2, '2024-06-05 16:47:43', NULL),
(4, 2, '2024-06-05 16:47:43', NULL),
(5, 2, '2024-06-05 16:47:43', NULL),
(6, 2, '2024-06-05 16:47:43', NULL),
(7, 2, '2024-06-05 16:47:43', NULL),
(8, 2, '2024-06-05 16:47:43', NULL),
(9, 2, '2024-06-05 16:47:43', NULL),
(10, 2, '2024-06-05 16:47:43', NULL),
(1, 3, '2024-06-05 16:47:43', NULL),
(2, 3, '2024-06-05 16:47:43', NULL),
(3, 3, '2024-06-05 16:47:43', NULL),
(4, 3, '2024-06-05 16:47:43', NULL),
(9, 3, '2024-06-05 16:47:43', NULL),
(10, 3, '2024-06-05 16:47:43', NULL),
(12, 3, '2024-06-05 16:47:43', NULL),
(1, 4, '2024-06-05 16:47:43', NULL),
(2, 4, '2024-06-05 16:47:43', NULL),
(3, 4, '2024-06-05 16:47:43', NULL),
(4, 4, '2024-06-05 16:47:43', NULL),
(8, 4, '2024-06-05 16:47:44', NULL),
(2, 5, '2024-06-05 16:47:44', NULL),
(5, 5, '2024-06-05 16:47:44', NULL),
(7, 5, '2024-06-05 16:47:44', NULL),
(9, 5, '2024-06-05 16:47:44', NULL),
(8, 6, '2024-06-05 16:47:44', NULL),
(11, 6, '2024-06-05 16:47:44', NULL),
(12, 6, '2024-06-05 16:47:44', NULL),
(10, 4, '2024-06-05 16:47:44', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('Appetizer','Soup','Salad','Main Course','Dessert') COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `type`, `image`, `price`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sizzling Gambas', 'Appetizer', 'sizzling_gambas.jpeg', '630.00', 'Sizzling gambas is made with a combination of shrimp and vegetables.', 1, '2024-06-05 16:47:45', NULL),
(2, 'Calamares', 'Appetizer', 'calamares.jpg', '630.00', 'Calamares is the Filipino version of the Mediterranean breaded fried squid dish, Calamari.', 1, '2024-06-05 16:47:45', NULL),
(3, 'Tinolang Manok', 'Soup', 'tinolang_manok.jpg', '530.00', 'Tinola in Tagalog or Visayan, is a soup-based dish served as an main dish in the Philippines.', 1, '2024-06-05 16:47:45', NULL),
(4, 'Chicken Sotanghon Soup', 'Soup', 'chicken_sotanghon_soup.jpg', '410.00', 'Chicken Sotanghon Soup is a soup made with bite-sized chicken, cellophane noodles and vegetables.', 1, '2024-06-05 16:47:45', NULL),
(5, 'Mixed Green Salad', 'Salad', 'mixed_green_salad.jpg', '370.00', 'Garlic, crushed red pepper flakes season the light vinaigrette that dresses this refreshing salad.', 1, '2024-06-05 16:47:45', NULL),
(6, 'Chef\'s Salad', 'Salad', 'chef_salad.jpg', '400.00', 'Chef salad is an American salad consisting of eggs, meat, chicken, tomatoes, cucumbers and cheese.', 1, '2024-06-05 16:47:45', NULL),
(7, 'Beefsteak Tagalog', 'Main Course', 'beefsteak_tagalog.jpg', '650.00', 'Beefsteak Tagalog is a dish of pieces of salted and peppered sirloin.', 1, '2024-06-05 16:47:45', NULL),
(8, 'Cordon Bleu', 'Main Course', 'cordon_bleu.jpg', '630.00', 'A cordon bleu is a dish of meat wrapped around cheese, then breaded and pan-fried or deep-fried.', 1, '2024-06-05 16:47:45', NULL),
(9, 'Chicken Pork Adobo', 'Main Course', 'chicken_pork_adobo.jpg', '630.00', 'Chicken Pork Adobo is a version of classic Filipino stew combining chicken pieces and pork cubes.', 1, '2024-06-05 16:47:45', NULL),
(10, 'Grilled Squid', 'Main Course', 'grilled_squid.jpg', '550.00', 'The simple grilled squid recipe uses a fantastic cumin marinade for a Middle Eastern twist.', 1, '2024-06-05 16:47:45', NULL),
(11, 'Fresh Fruit Platter', 'Dessert', 'fresh_fruit_platter.jpg', '300.00', 'It is a base of ripe, colorful, sliced melons and pineapples.', 1, '2024-06-05 16:47:45', NULL),
(12, 'Banana Split', 'Dessert', 'banana_split.jpg', '360.00', 'A banana split is an ice cream-based dessert.', 1, '2024-06-05 16:47:45', NULL),
(13, 'Chocolate Vanilla Sundae', 'Dessert', 'chocolate_vanilla_sundae.jpeg', '200.00', 'This is a rich sundae made with brownies, vanilla ice cream, chocolate syrup, and whipped cream.', 1, '2024-06-05 16:47:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `food_orders`
--

CREATE TABLE `food_orders` (
  `food_id` int(10) UNSIGNED NOT NULL,
  `room_booking_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `cost` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `name`, `caption`, `is_primary`, `status`, `room_type_id`, `created_at`, `updated_at`) VALUES
(1, 'room-1.jpg', 'Bright Room', 0, 1, 1, '2024-06-05 16:47:41', '2024-06-05 17:24:26'),
(2, 'insta-1.jpg', 'Out View', 0, 1, 1, '2024-06-05 16:47:42', '2024-06-05 17:24:33'),
(3, 'room-4.jpg', 'Swimming in the Dusk', 0, 1, 1, '2024-06-05 16:47:42', '2024-06-05 17:24:41'),
(4, '4.jpg', 'A fine Winter', 1, 1, 2, '2024-06-05 16:47:42', NULL),
(5, '5.jpg', 'Minimal', 0, 1, 2, '2024-06-05 16:47:42', NULL),
(6, '6.jpg', 'Abstract', 0, 1, 2, '2024-06-05 16:47:42', NULL),
(7, '7.jpg', 'New Concept', 1, 1, 3, '2024-06-05 16:47:42', NULL),
(8, '8.jpg', 'New Concept', 0, 1, 3, '2024-06-05 16:47:42', NULL),
(9, '9.jpg', 'Best Concept', 0, 1, 3, '2024-06-05 16:47:42', NULL),
(10, '10.jpg', 'New thing', 1, 1, 4, '2024-06-05 16:47:42', NULL),
(11, '11.jpg', 'Room with cool aspects', 0, 1, 4, '2024-06-05 16:47:42', NULL),
(12, '12.jpg', 'Amazing Room', 0, 1, 4, '2024-06-05 16:47:42', NULL),
(13, '13.jpg', 'Room with ac', 1, 1, 5, '2024-06-05 16:47:42', NULL),
(14, '14.jpg', 'Cozy Room', 0, 1, 5, '2024-06-05 16:47:42', NULL),
(15, '15.jpg', 'Artful room', 0, 1, 5, '2024-06-05 16:47:42', NULL),
(16, '16.jpg', 'Sculpture Room', 1, 1, 6, '2024-06-05 16:47:42', NULL),
(17, '17.jpg', 'Bath Room', 0, 1, 6, '2024-06-05 16:47:42', NULL),
(18, '18.jpg', 'Cooler Room', 0, 1, 6, '2024-06-05 16:47:42', NULL),
(19, '19.jpg', 'Whats new', 0, 1, 2, '2024-06-05 16:47:42', NULL),
(20, '20.jpg', 'Summer Breeze', 0, 1, 2, '2024-06-05 16:47:42', NULL),
(21, '21.jpg', 'Autumn Breeze', 0, 1, 3, '2024-06-05 16:47:42', NULL),
(22, 'room-6.jpg', 'New Breeze', 0, 1, 1, '2024-06-05 16:47:42', '2024-06-05 17:24:51'),
(23, 'room-4.jpg', 'Full Breeze', 0, 1, 1, '2024-06-05 16:47:42', '2024-06-05 17:25:05'),
(24, '24.jpg', 'Coz Breeze', 0, 1, 1, '2024-06-05 16:47:42', '2024-06-05 17:24:26');

-- --------------------------------------------------------

--
-- Table structure for table `linens`
--

CREATE TABLE `linens` (
  `id` int(10) UNSIGNED NOT NULL,
  `type_id` int(11) NOT NULL,
  `size` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `material` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `linens`
--

INSERT INTO `linens` (`id`, `type_id`, `size`, `material`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 1, 'Large', 'Fabric', NULL, '2024-06-06 07:20:34', '2024-06-06 08:02:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `linen_inventory`
--

CREATE TABLE `linen_inventory` (
  `id` int(10) UNSIGNED NOT NULL,
  `linen_id` int(10) UNSIGNED NOT NULL,
  `total_in` int(11) NOT NULL DEFAULT 0,
  `total_out` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `linen_inventory`
--

INSERT INTO `linen_inventory` (`id`, `linen_id`, `total_in`, `total_out`, `created_at`, `updated_at`) VALUES
(1, 2, 179, 100, '2024-06-06 07:20:34', '2024-06-06 07:20:34');

-- --------------------------------------------------------

--
-- Table structure for table `linen_type`
--

CREATE TABLE `linen_type` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `linen_type`
--

INSERT INTO `linen_type` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Bed sheets', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(2, 'Pillowcases', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(3, 'Duvet covers', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(4, 'Blankets', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(5, 'Mattress protectors', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(6, 'Bath towels', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(7, 'Hand towels', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(8, 'Face towels', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(9, 'Washcloths', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(10, 'Bath mats', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(11, 'Tablecloths', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(12, 'Napkins', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(13, 'Curtains', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(14, 'Shower curtains', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(15, 'Robes', '2024-06-06 14:41:52', '2024-06-06 14:41:52'),
(16, 'Slippers', '2024-06-06 14:41:53', '2024-06-06 14:41:53'),
(17, 'Laundry bags', '2024-06-06 14:41:53', '2024-06-06 14:41:53');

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
(3, '2018_03_29_024654_create_slider_table', 1),
(4, '2018_03_29_024713_create_facilities_table', 1),
(5, '2018_03_29_024753_create_room_types_table', 1),
(6, '2018_03_29_024939_create_facility_room_type_table', 1),
(7, '2018_03_29_025055_create_images_table', 1),
(8, '2018_03_29_025121_create_rooms_table', 1),
(9, '2018_03_29_025157_create_room_bookings_table', 1),
(10, '2018_03_29_025158_create_reviews_table', 1),
(11, '2018_03_29_031146_create_foods_table', 1),
(12, '2018_03_29_031207_create_food_orders_table', 1),
(13, '2018_04_07_022022_create_events_table', 1),
(14, '2018_04_08_025158_create_event_bookings_table', 1),
(15, '2018_05_06_035355_create_pages_table', 1),
(16, '2018_05_06_050318_create_subscribers_table', 1),
(17, '2024_06_06_010651_create_settings_table', 2),
(26, '2024_06_06_121052_create_linens_table', 3),
(27, '2024_06_06_121219_create_linen_inventory_table', 3),
(28, '2024_06_06_124926_create_store_items_table', 3),
(29, '2024_06_06_125212_create_restaurant_items_table', 3),
(30, '2024_06_06_125444_create_restaurant_item_inventory_table', 3),
(31, '2024_06_06_125512_create_store_item_inventory_table', 3),
(33, '2024_06_06_212916_create_store_categories_table.php', 3),
(34, '2024_06_06_212916_create_store_categories_table', 4),
(35, '2024_06_07_000512_create_restaurant_categories_table', 4),
(36, '2024_06_07_030130_create_banks_table', 5),
(39, '2024_06_07_070253_create_transactions_table', 6),
(40, '2024_06_12_084752_create_employee_schedules_table', 7),
(41, '2024_06_12_224749_create_employee_attendance_table', 7),
(42, '2024_06_14_094554_create_orders_table', 7),
(43, '2024_06_14_134511_create_order_bills_table', 7),
(44, '2024_06_15_080727_create_employee_inventory_shifts_table', 7),
(45, '2024_06_15_113355_create_room_damages_table', 7),
(46, '2024_06_15_184707_create_cancellation_policy_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `room_booking_id` int(10) UNSIGNED NOT NULL,
  `store_item_id` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_qty` int(10) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_bills`
--

CREATE TABLE `order_bills` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_ids` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `room_booking_id` int(10) UNSIGNED NOT NULL,
  `grand_total` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_purchase_item` int(11) NOT NULL DEFAULT 0,
  `discount` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url_title` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `url_title`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'About', 'about', 'Our Hotel is best among all.', 1, '2024-06-05 16:47:46', NULL);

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
-- Table structure for table `restaurant_categories`
--

CREATE TABLE `restaurant_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_categories`
--

INSERT INTO `restaurant_categories` (`id`, `category`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Spatula', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(2, 'Chef\'s Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(3, 'Paring Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(4, 'Utility Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(5, 'Bread Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(6, 'Slicing Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(7, 'Carving Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(8, 'Meat Cleaver', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(9, 'Sharpening Steel', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(10, 'Cutting Board', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(11, 'Mixing Bowls', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(12, 'Measuring Cups', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(13, 'Measuring Spoons', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(14, 'Whisk', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(15, 'Saucepan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(16, 'Frying Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(17, 'Saute Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(18, 'Stock Pot', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(19, 'Dutch Oven', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(20, 'Roasting Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(21, 'Baking Sheet', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(22, 'Pizza Stone', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(23, 'Pastry Brush', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(24, 'Rolling Pin', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(25, 'Muffin Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(26, 'Cake Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(27, 'Casserole Dish', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(28, 'Grill Pan', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(29, 'Colander', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(30, 'Strainer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(31, 'Peeler', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(32, 'Grater', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(33, 'Can Opener', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(34, 'Corkscrew', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(35, 'Bottle Opener', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(36, 'Wine Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(37, 'Champagne Flutes', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(38, 'Water Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(39, 'Beer Mugs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(40, 'Cocktail Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(41, 'Martini Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(42, 'Highball Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(43, 'Lowball Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(44, 'Shot Glasses', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(45, 'Wine Decanter', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(46, 'Pitcher', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(47, 'Ice Bucket', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(48, 'Wine Cooler', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(49, 'Salt & Pepper Shakers', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(50, 'Napkin Holder', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(51, 'Serving Platter', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(52, 'Serving Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(53, 'Salad Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(54, 'Soup Tureen', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(55, 'Condiment Caddy', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(56, 'Butter Dish', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(57, 'Bread Basket', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(58, 'Tea Pot', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(59, 'Coffee Maker', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(60, 'Espresso Machine', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(61, 'French Press', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(62, 'Moka Pot', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(63, 'Tea Kettle', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(64, 'Creamer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(65, 'Sugar Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(66, 'Tea Cups', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(67, 'Coffee Mugs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(68, 'Dinner Plates', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(69, 'Salad Plates', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(70, 'Soup Bowls', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(71, 'Appetizer Plates', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(72, 'Dessert Plates', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(73, 'Bread Plates', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(74, 'Sauce Dishes', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(75, 'Ramekins', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(76, 'Soup Spoons', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(77, 'Dinner Forks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(78, 'Salad Forks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(79, 'Dessert Forks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(80, 'Steak Knives', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(81, 'Butter Knives', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(82, 'Dinner Spoons', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(83, 'Teaspoons', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(84, 'Soup Ladle', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(85, 'Slotted Spoon', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(86, 'Ice Cream Scoop', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(87, 'Pastry Server', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(88, 'Cake Server', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(89, 'Cheese Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(90, 'Lobster Cracker', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(91, 'Seafood Fork', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(92, 'Chopsticks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(93, 'Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(94, 'Food Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(95, 'Salad Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(96, 'Barbecue Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(97, 'Ice Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(98, 'Grill Tongs', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(99, 'Serving Spoon', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(100, 'Slotted Spoon', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(101, 'Pasta Server', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(102, 'Turner', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(103, 'Fish Turner', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(104, 'Ladle', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(105, 'Gravy Boat', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(106, 'Wine Opener', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(107, 'Cocktail Shaker', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(108, 'Muddler', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(109, 'Strainer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(110, 'Jigger', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(111, 'Bottle Stopper', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(112, 'Bar Spoon', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(113, 'Corkscrew', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(114, 'Bottle Opener', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(115, 'Wine Aerator', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(116, 'Ice Crusher', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(117, 'Ice Mold', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(118, 'Ice Pick', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(119, 'Beverage Dispenser', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(120, 'Juicer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(121, 'Squeezer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(122, 'Citrus Reamer', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(123, 'Margarita Glass', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(124, 'Pilsner Glass', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(125, 'Hurricane Glass', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(126, 'Punch Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(127, 'Punch Ladle', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(128, 'Punch Cups', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(129, 'Fondue Pot', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(130, 'Fondue Forks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(131, 'Sake Set', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(132, 'Sake Cups', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(133, 'Sake Carafe', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(134, 'Sushi Set', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(135, 'Sushi Plate', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(136, 'Sushi Tray', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(137, 'Sushi Mat', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(138, 'Sushi Knife', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(139, 'Sushi Rice Paddle', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(140, 'Sushi Rice Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(141, 'Sushi Soy Sauce Dish', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(142, 'Sushi Chopsticks', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(143, 'Sushi Ginger Grater', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(144, 'Sushi Wasabi Bowl', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(145, 'Sushi Nori Cutter', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL),
(146, 'Sushi Rolling Machine', '2024-06-06 16:17:23', '2024-06-06 16:17:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_items`
--

CREATE TABLE `restaurant_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_items`
--

INSERT INTO `restaurant_items` (`id`, `name`, `category_id`, `price`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'AA', 4, '1500.00', '', '2024-06-06 16:46:12', '2024-06-06 16:50:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_item_inventory`
--

CREATE TABLE `restaurant_item_inventory` (
  `id` int(10) UNSIGNED NOT NULL,
  `restaurant_item_id` int(10) UNSIGNED NOT NULL,
  `total_in` int(11) NOT NULL DEFAULT 0,
  `total_out` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_item_inventory`
--

INSERT INTO `restaurant_item_inventory` (`id`, `restaurant_item_id`, `total_in`, `total_out`, `created_at`, `updated_at`) VALUES
(1, 1, 50, 40, '2024-06-06 16:46:13', '2024-06-06 16:46:13');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` enum('0','1','2','3','4','5') COLLATE utf8mb4_unicode_ci NOT NULL,
  `approval_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `room_booking_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `review`, `rating`, `approval_status`, `room_booking_id`, `created_at`, `updated_at`) VALUES
(1, 'I have the best experience viewing that room.', '4', 'approved', 1, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(2, 'I like the environment of the hotel.', '2', 'pending', 2, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(3, 'My children enjoyed the view and ample play spaces in the hotel.', '3', 'approved', 3, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(4, 'This is my second time and I like the hotel.', '3', 'approved', 5, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(5, 'I would never come back in this hotel.', '0', 'rejected', 6, '2024-06-05 16:47:46', '2024-06-05 16:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(10) UNSIGNED NOT NULL,
  `room_number` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `available` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `room_type_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `description`, `available`, `status`, `room_type_id`, `created_at`, `updated_at`) VALUES
(1, '1', 'Delectus eos quibusdam adipisci. Delectus dolorem numquam enim veniam sit quasi eum. Rem dolor nesciunt voluptas eius tenetur vel.', 1, 1, 3, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(2, '2', 'Consequatur dolorum voluptas velit eos voluptatem sint consequatur. Maiores aut consequatur id sint. Explicabo maxime consequatur et ullam.', 1, 1, 5, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(3, '3', 'Non est voluptatem ipsum suscipit. Nemo veniam ex quam quis magni ut.', 1, 1, 6, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(4, '4', 'Voluptas dolor vitae ea esse consectetur eos id repudiandae. Atque aut deleniti rerum. Qui reiciendis odio natus rerum tempore voluptate.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(5, '5', 'Ullam voluptatem voluptatibus est quam. Aliquid est natus dolor nam sed. Nemo et sed cumque aut.', 1, 1, 4, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(6, '6', 'Non accusamus nam aliquid reiciendis enim perspiciatis. Non et modi magnam ut nihil. Praesentium voluptas dolores laboriosam quod.', 1, 1, 5, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(7, '7', 'Ab aut et sit et eum ut voluptatem. Occaecati autem delectus laborum est aliquam corporis ex. Quia eaque incidunt ut quaerat quod. Qui consequatur pariatur dicta consequatur ut perferendis.', 1, 1, 4, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(8, '8', 'Aut quia ipsum ea sint. Ipsum nam minus reiciendis nam ipsa. Natus dolorum voluptatem labore et ipsum cum. Illum optio temporibus deserunt.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(9, '9', 'Illum dicta distinctio est reprehenderit est molestiae nihil. Harum deleniti asperiores officiis ut et aut ipsum. Omnis tempora minus facilis pariatur quis.', 1, 1, 3, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(10, '10', 'Velit at ut ea nisi labore officiis voluptate. Cupiditate temporibus iste corrupti id eaque optio. Vitae omnis quia voluptatem commodi. Et consectetur rerum unde aut iusto aperiam aut.', 1, 1, 4, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(11, '11', 'Quas reprehenderit non perferendis quod facere fuga et accusamus. Dolores sit officiis quaerat. Nulla voluptates sint aut laborum incidunt dolor.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(12, '12', 'Possimus ut aspernatur et quia natus. Est nemo qui architecto nostrum. Ratione incidunt repellendus suscipit reprehenderit et minus totam laborum. Assumenda facere iste vel mollitia rerum.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(13, '13', 'Occaecati adipisci numquam nihil omnis. Blanditiis expedita est at deserunt aut. Magnam reprehenderit sed autem consectetur.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(14, '14', 'Earum eum nihil facilis. Voluptatem illo dolorem expedita qui sint mollitia sint eveniet. Modi nostrum dignissimos aut porro soluta et assumenda.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(15, '15', 'Voluptates earum ullam alias ab temporibus ad. Et et et ipsa iure. Praesentium sunt officiis omnis quis.', 1, 1, 4, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(16, '16', 'Molestiae sit in maiores odit fugit. Rerum pariatur beatae quis. Dolor omnis sed debitis nobis enim. Qui omnis earum pariatur quo facere ducimus.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(17, '17', 'Aliquam nulla tempore beatae adipisci error et culpa. Sit et sit et culpa. Non ipsa commodi qui ducimus dolorem vel sint non. Perspiciatis qui qui perferendis excepturi optio distinctio corrupti.', 1, 1, 6, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(18, '18', 'Et perferendis placeat minus vel. Sit ipsa quo maxime delectus. Magnam ipsam asperiores id. Modi iusto atque id neque.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(19, '19', 'Consequatur ea quam omnis quas ea tenetur nihil. Ea ut iusto natus doloremque quibusdam omnis sint. Accusantium fugit et et hic molestiae. Aperiam fugit inventore et eum cupiditate.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(20, '20', 'Est doloribus rerum voluptatum sed autem tenetur ut omnis. Nihil est et possimus et. Velit dolor illo ea minima. Est quasi distinctio esse doloremque recusandae provident.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(21, '21', 'Aut qui nulla est omnis atque qui eos. Nemo est blanditiis hic numquam vero. Sit minus quis fugit laboriosam velit pariatur.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(22, '22', 'Molestiae ullam itaque deserunt fugit vel ut. Quod dolor veritatis temporibus dolore. Labore inventore dolorum eos asperiores labore esse. Officia sequi laborum velit laborum vitae adipisci quos.', 1, 1, 5, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(23, '23', 'Recusandae nihil nam incidunt debitis tenetur assumenda tempore. Sapiente vitae sit doloremque. Autem ea commodi debitis quis est soluta quas.', 1, 1, 3, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(24, '24', 'Asperiores tenetur iure autem ut autem sed et at. Tempora provident modi similique quas qui suscipit quae enim. Quisquam id necessitatibus eaque non. Sed quia nihil aut hic.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(25, '25', 'Suscipit non voluptatem ex incidunt officia id. Soluta culpa nulla error. At beatae et ex ullam et accusantium minus. Aut odio voluptatibus ullam ipsam.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(26, '26', 'Est quaerat et facere perferendis et laboriosam. Qui nesciunt et labore voluptates debitis voluptas iure. Soluta deserunt soluta tenetur porro. Hic ea deserunt minima pariatur quas.', 1, 1, 6, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(27, '27', 'Neque est minima qui eum voluptates debitis et non. Nobis error praesentium qui inventore consequatur. Deserunt occaecati consequatur facilis ea. Molestiae consequatur necessitatibus praesentium.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(28, '28', 'Nobis id rerum quia tempore quod. Totam quibusdam sequi sed aut libero.', 1, 1, 2, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(29, '29', 'Error dignissimos voluptas repellat est a. Facilis nostrum nostrum magni et. Voluptas animi ut rerum temporibus. Animi nam ut numquam unde consequatur ut alias laboriosam.', 1, 1, 6, '2024-06-05 16:47:44', '2024-06-05 16:47:44'),
(30, '30', 'Vero iusto quis nisi necessitatibus. Odio aut culpa unde voluptatem. Et quod sit fuga in. Corrupti rerum ut quod voluptatem impedit assumenda.', 1, 1, 1, '2024-06-05 16:47:44', '2024-06-05 16:47:44');

-- --------------------------------------------------------

--
-- Table structure for table `room_bookings`
--

CREATE TABLE `room_bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `room_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `arrival_date` date NOT NULL,
  `departure_date` date DEFAULT NULL,
  `room_cost` int(11) NOT NULL,
  `status` enum('pending','checked_in','checked_out','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_bookings`
--

INSERT INTO `room_bookings` (`id`, `room_id`, `user_id`, `arrival_date`, `departure_date`, `room_cost`, `status`, `payment`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2018-04-18', '2018-04-19', 25000, 'checked_out', 1, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(2, 2, 2, '2018-04-20', '2018-04-25', 125000, 'checked_out', 1, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(3, 2, 3, '2018-04-20', '2018-04-25', 125000, 'checked_out', 1, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(4, 2, 4, '2018-05-15', '2018-05-20', 25000, 'pending', 0, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(5, 3, 2, '2018-05-10', '2018-04-20', 50000, 'checked_in', 0, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(6, 4, 3, '2018-05-10', '2018-05-10', 20000, 'cancelled', 0, '2024-06-05 16:47:46', '2024-06-05 16:47:46'),
(7, 8, 1, '2024-06-06', '2024-06-15', 181229, 'checked_out', 1, '2024-06-05 17:47:04', '2024-06-07 00:37:33');

-- --------------------------------------------------------

--
-- Table structure for table `room_damages`
--

CREATE TABLE `room_damages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `room_types`
--

CREATE TABLE `room_types` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cost_per_day` int(11) NOT NULL,
  `discount_percentage` int(11) NOT NULL DEFAULT 0,
  `size` int(11) DEFAULT NULL,
  `bed` int(11) DEFAULT NULL,
  `free_meal` tinyint(1) NOT NULL DEFAULT 1,
  `max_adult` int(11) DEFAULT 0,
  `max_child` int(11) DEFAULT 0,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `room_service` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_types`
--

INSERT INTO `room_types` (`id`, `name`, `cost_per_day`, `discount_percentage`, `size`, `bed`, `free_meal`, `max_adult`, `max_child`, `description`, `room_service`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Master Suite', 25000, 5, 3000, 5, 1, 10, 5, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 1, 1, '2024-06-05 16:47:41', '2024-06-05 17:31:56'),
(2, 'Mini Suite', 18000, 10, 2000, 4, 1, 8, 4, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 1, 1, '2024-06-05 16:47:41', '2024-06-05 17:32:02'),
(3, 'Ultra Deluxe', 14000, 0, 1400, 3, 1, 5, 2, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 1, 1, '2024-06-05 16:47:41', '2024-06-05 17:32:09'),
(4, 'Luxury Room', 9000, 0, 800, 2, 1, 4, 2, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 0, 1, '2024-06-05 16:47:41', '2024-06-05 17:32:14'),
(5, 'Premium Room', 6000, 0, 500, 2, 1, 3, 2, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 0, 1, '2024-06-05 16:47:41', '2024-06-05 17:32:26'),
(6, 'Normal Room', 3000, 0, 300, 1, 1, 2, 1, 'Maecenas erat lorem, vulputate sed ex at, vehicula dignissim risus. Nullam non nisi congue elit cursus tempus. Nunc vel ante nec libero semper maximus. Donec cursus sed massa eget commodo. Phasellus semper neque id iaculis malesuada. Nulla efficitur dui vitae orci blandit tempor. Mauris sed venenatis nibh, sed sodales risus.\r\n\r\nNam sit amet tortor in elit fermentum consectetur et sit amet eros. Sed varius velit at eros tempor sodales. Fusce at enim at lectus sollicitudin pharetra at in risus. Donec ut semper turpis. Maecenas lobortis ante ut eros scelerisque, at semper augue ullamcorper.', 0, 1, '2024-06-05 16:47:41', '2024-06-05 17:32:31');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_logo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_phone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `company_logo`, `company_name`, `company_address`, `company_email`, `company_phone`, `created_at`, `updated_at`) VALUES
(1, 'assets/images/brand/logo/1731435453_logohere.webp', 'EmersHotel', 'Tuguegarao City', 'emershotel@gmail.com', '09667891011', '2024-06-06 06:36:53', '2024-11-12 18:17:33');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `small_title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `big_title` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_text` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `name`, `small_title`, `big_title`, `description`, `link`, `link_text`, `status`, `created_at`, `updated_at`) VALUES
(1, '1717635003.jpg', 'Experience the Unique hotel', 'Emers Hotel', 'One Mauris non placerat nulla. Sed vestibulum quam mauris, et malesuada tortor venenatis sem porta est consectetur posuere. Praesent nisi velit, porttitor ut imperdiet a, pellentesque id mi.', 'room_type/1', 'Book Now', 1, '2024-06-05 16:47:41', '2024-06-05 16:53:53'),
(2, '1717635010.jpg', 'Experience the best resto hotel', 'EmersHotel Restaurant', 'Two Mauris non placerat nulla. Sed vestibulum quam mauris, et malesuada tortor venenatis sem porta est consectetur posuere. Praesent nisi velit, porttitor ut imperdiet a, pellentesque id mi.', 'room_type/2', 'Book Now', 1, '2024-06-05 16:47:41', '2024-06-05 16:57:16'),
(3, '1717635025.jpg', 'Best pool you will experience', 'EmersHotel Pool', 'Three Mauris non placerat nulla. Sed vestibulum quam mauris, et malesuada tortor venenatis sem porta est consectetur posuere. Praesent nisi velit, porttitor ut imperdiet a, pellentesque id mi.', 'room_type/3', 'Book Now', 1, '2024-06-05 16:47:41', '2024-06-05 16:57:54'),
(4, '1717635034.jpg', 'You will experience peace in our hotel', 'EmersHotel', 'Four Mauris non placerat nulla. Sed vestibulum quam mauris, et malesuada tortor venenatis sem porta est consectetur posuere. Praesent nisi velit, porttitor ut imperdiet a, pellentesque id mi.', 'room_type/4', 'Book Now', 1, '2024-06-05 16:47:41', '2024-06-05 16:58:22');

-- --------------------------------------------------------

--
-- Table structure for table `store_categories`
--

CREATE TABLE `store_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subcategory` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_categories`
--

INSERT INTO `store_categories` (`id`, `category`, `subcategory`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Food', 'Fresh produce', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(2, 'Food', 'Packaged food', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(3, 'Food', 'Beverages', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(4, 'Food', 'Dairy products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(5, 'Food', 'Bakery items', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(6, 'Food', 'Meat', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(7, 'Food', 'Seafood', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(8, 'Food', 'Frozen food', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(9, 'Non-Food', 'Cleaning products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(10, 'Non-Food', 'Laundry detergents', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(11, 'Non-Food', 'Paper products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(12, 'Non-Food', 'Kitchen supplies', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(13, 'Non-Food', 'Health and beauty products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(14, 'Non-Food', 'Shampoos', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(15, 'Non-Food', 'Soaps', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(16, 'Non-Food', 'Lotions', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(17, 'Non-Food', 'Cosmetics', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(18, 'Non-Food', 'Personal hygiene items', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(19, 'Non-Food', 'Pet food', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(20, 'Non-Food', 'Toys', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(21, 'Non-Food', 'Grooming products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(22, 'Non-Food', 'Accessories for pets', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(23, 'Non-Food', 'Gadgets', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(24, 'Non-Food', 'Home appliances', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(25, 'Non-Food', 'Computers', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(26, 'Non-Food', 'Accessories', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(27, 'Non-Food', 'Apparel', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(28, 'Non-Food', 'Shoes', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(29, 'Non-Food', 'Jewelry', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(30, 'Non-Food', 'Other fashion items', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(31, 'Non-Food', 'Furniture', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(32, 'Non-Food', 'Home decor', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(33, 'Non-Food', 'Gardening tools', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(34, 'Non-Food', 'Outdoor equipment', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(35, 'Non-Food', 'Car parts', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(36, 'Non-Food', 'Accessories', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(37, 'Non-Food', 'Maintenance products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(38, 'Non-Food', 'Stationery', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(39, 'Non-Food', 'Printers', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(40, 'Non-Food', 'Office furniture', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(41, 'Non-Food', 'Related items', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(42, 'Non-Food', 'Toys', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(43, 'Non-Food', 'Board games', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(44, 'Non-Food', 'Books', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(45, 'Non-Food', 'Video games', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(46, 'Non-Food', 'Sports equipment', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(47, 'Non-Food', 'Fitness gear', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(48, 'Non-Food', 'Outdoor activity products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(49, 'Pharmaceuticals', 'Over-the-counter medications', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(50, 'Pharmaceuticals', 'Prescription drugs', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(51, 'Pharmaceuticals', 'Vitamins', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(52, 'Pharmaceuticals', 'Supplements', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(53, 'Health and Wellness', 'Health-related products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(54, 'Health and Wellness', 'Fitness equipment', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(55, 'Health and Wellness', 'Wellness gadgets', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(56, 'Health and Wellness', 'Health supplements', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(57, 'Baby Products', 'Baby food', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(58, 'Baby Products', 'Diapers', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(59, 'Baby Products', 'Clothing', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(60, 'Baby Products', 'Toys', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(61, 'Baby Products', 'Nursery furniture', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(62, 'Stationery and Books', 'Notebooks', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(63, 'Stationery and Books', 'Pens', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(64, 'Stationery and Books', 'Office supplies', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(65, 'Stationery and Books', 'Books', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(66, 'Stationery and Books', 'Educational materials', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(67, 'DIY and Hardware', 'Tools', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(68, 'DIY and Hardware', 'Building materials', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(69, 'DIY and Hardware', 'Paints', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(70, 'DIY and Hardware', 'Home improvement products', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL),
(71, 'DIY and Hardware', 'Maintenance projects items', '2024-06-06 06:00:01', '2024-06-06 06:00:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `store_items`
--

CREATE TABLE `store_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_items`
--

INSERT INTO `store_items` (`id`, `name`, `category_id`, `price`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Gardenia', 3, '100.00', NULL, '2024-06-06 15:03:11', '2024-06-06 15:46:19', NULL),
(2, 'asdad', 2, '3232.00', NULL, '2024-06-06 15:03:42', '2024-06-06 15:04:23', '2024-06-06 15:04:23'),
(3, 'asdsad', 68, '500.00', NULL, '2024-06-06 15:50:52', '2024-06-06 15:50:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `store_item_inventory`
--

CREATE TABLE `store_item_inventory` (
  `id` int(10) UNSIGNED NOT NULL,
  `store_item_id` int(10) UNSIGNED NOT NULL,
  `total_in` int(11) NOT NULL DEFAULT 0,
  `total_out` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_item_inventory`
--

INSERT INTO `store_item_inventory` (`id`, `store_item_id`, `total_in`, `total_out`, `created_at`, `updated_at`) VALUES
(1, 1, 250, 50, '2024-06-06 15:03:11', '2024-06-06 15:03:11'),
(2, 2, 232, 0, '2024-06-06 15:03:42', '2024-06-06 15:03:42'),
(3, 3, 0, 0, '2024-06-06 15:50:52', '2024-06-06 15:50:52');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` int(10) UNSIGNED NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `bank_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `transaction_id` int(10) UNSIGNED NOT NULL,
  `transaction_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `proof_payment` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `bank_id`, `user_id`, `transaction_id`, `transaction_type`, `proof_payment`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 7, 'Room Booking', '1717749453.jpg', 1, '2024-06-07 00:37:33', '2024-06-07 01:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','others') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `about` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user','employee') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `gender`, `phone`, `address`, `email`, `password`, `avatar`, `about`, `facebook_id`, `twitter_id`, `google_id`, `role`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Jude', 'Suares', 'male', '09103456721', 'Brgy.Suay,Himamaylan City', 'jude@gmail.com', '$2y$10$Wijjrmwm/HGBop3ufZYymuPMroRwT17aT7LSci/IGDF.Ew5TojM.u', 'girl-1.png', 'hello from the other world', NULL, NULL, NULL, 'user', 1, '47BTDbZH3WojObSlHx1K1cbg4ocbAZHyBhNJzfzTF8ZHApYjiuh3Ri5AnIOe', '2024-06-05 16:47:40', NULL),
(2, 'admin', 'admin', 'male', '0912118872', 'Brgy.Enclaro,Binalbagan,Negros Occidental', 'admin@gmail.com', '$2y$10$kdqOcfXGpW0V6h9BZ0OCU.7Y8TFHkeiwwwz7V5mzR4qMjjyFf5UWO', 'boy-1.png', 'hello from the other world', NULL, NULL, NULL, 'admin', 1, 'Qw9BDVESQiRXCcf8eEZbWFiorpTeEkScC3JS564ApAQDSTFqh5JWqDM6wkQ8', '2024-06-05 16:47:40', NULL),
(3, 'Sylvester', 'Cole', 'male', '446451815X', '926 Kellen Haven Apt. 705\nBorerstad, CO 33241', 'irwin05@example.org', '$2y$10$niOvds1lg7srjCTVGWMq5.W5A.J91WJ9VvBgarIHxhESXhQJI5LrG', 'boy-1.png', 'Dolorem occaecati voluptatem soluta non et reprehenderit repellendus. Qui ipsam molestiae fugit corporis et. Ipsa quia ut qui vel modi.', NULL, NULL, NULL, 'user', 1, 'lMmsQ43oEx', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(4, 'Demarco', 'Lakin', 'others', '1683236912', '32125 Kshlerin Skyway Apt. 507\nNew Blairmouth, ID 18450-9418', 'eberge@example.net', '$2y$10$tNAJxjEdS7KWfx.2VakmBeG/oRUmfO90RjGobwy1OwIllQkuhx092', 'man-3.png', 'Ea nulla dignissimos sed est nihil aut. Repellat ducimus quisquam a ut quaerat dolor. Iste et non laudantium deserunt animi culpa. Necessitatibus totam nihil facere cumque.', NULL, NULL, NULL, 'user', 1, 'fE5Umyyzqp', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(5, 'Arthur', 'Friesen', 'others', '8216978308', '3915 Wilton Lodge Apt. 977\nLelandstad, GA 87276-6189', 'snolan@example.com', '$2y$10$xhbFp9ILGmDdCJazNDmVZOVmrO41JffrEXjiKsBQ/cUi5DnFK9D.C', 'boy.png', 'Magnam cumque nesciunt consequatur occaecati iste. Sint incidunt vel dolor odio nam. Aut tempore perspiciatis libero ipsa quod iusto natus.', NULL, NULL, NULL, 'user', 1, 'gMdCPzYZjw', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(6, 'Pearline', 'Quitzon', 'others', '0481415319', '287 Reynolds Green\nNorth Alicia, NE 79141-9755', 'zieme.mya@example.org', '$2y$10$JofyhccLlrU0dRXo2yLNHek4wYOQfGVa9GQWi/W9aCHCMbC0C0Cfq', 'man-3.png', 'Ducimus aut similique vitae voluptates provident. Sit quis et enim consectetur. Dolore culpa quidem et enim quisquam. Harum esse distinctio corporis consequatur nisi dolores dolores quasi.', NULL, NULL, NULL, 'user', 1, 'yV7vpIEDKD', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(7, 'Raina', 'Von', 'others', '7066311086', '25901 Ulices Fort\nSouth Wilfrid, CO 13861', 'qweimann@example.net', '$2y$10$X3uiN48J14t0SFn1dvPfjOCuPnzA9oRk63aJ5ASF9DtVUOno3Epdm', 'man-1.png', 'Eveniet possimus ea et nobis iure. Autem itaque rerum molestias praesentium. Quidem est beatae perspiciatis aliquam nulla exercitationem rerum. Et nulla iusto nihil soluta consequatur.', NULL, NULL, NULL, 'user', 1, '6QwVe6FJan', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(8, 'Ruthe', 'Bartell', 'others', '6745148889', '40425 Kaci Roads Apt. 219\nWest Abigail, MO 35689-2213', 'jakubowski.reggie@example.com', '$2y$10$XAj7RUThl0juzwq3E14jBupFNHmohEjiT2zTClxzgsJLsyZ70CnqC', 'boy-1.png', 'Qui repudiandae quidem porro aperiam pariatur molestiae ipsa. Sapiente ducimus voluptatibus expedita facere dolores aliquid excepturi. Dolorum unde perferendis perferendis dolorem tempora.', NULL, NULL, NULL, 'user', 1, 'Zr4sex1VCt', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(9, 'Ernestine', 'Goodwin', 'female', '4202658264', '55660 Herzog Path Suite 905\nHarbermouth, IL 66001-7911', 'amalia.macejkovic@example.com', '$2y$10$kQAJeBLhjBEI/J4j6PBAfuQ3lFWHzqFjmazS5WYXsnQ0L/Z7xlDZu', 'girl-2.png', 'Autem reprehenderit temporibus labore enim. Eum sequi expedita consequatur ut aut quia. Inventore ut facere excepturi non recusandae. Non nemo aperiam aut sit quos.', NULL, NULL, NULL, 'user', 1, 'rVzDz5OCyG', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(10, 'Antonetta', 'Hyatt', 'female', '3521800326', '8415 Telly Islands Suite 286\nHowetown, RI 11275-2817', 'kessler.peggie@example.com', '$2y$10$RvN9HjwqMEt32Be2so3HR.wmgBGcAdTet7SflOlSQMbD9jdgO6XzO', 'girl.png', 'Consectetur deleniti eveniet sunt quod et sint quia. Animi vitae eveniet saepe voluptas laboriosam earum exercitationem. Inventore odit error quo hic omnis quaerat.', NULL, NULL, NULL, 'user', 1, 'wO7XvRjYoy', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(11, 'Willis', 'Wisoky', 'female', '2362784657', '715 Elmore Pine Apt. 738\nNew Laurynberg, KY 03343', 'zkessler@example.org', '$2y$10$pKkNxEKqOYNYHaJamLmGsO4rksN3E1G6u63/mnDd3tF.ZPi.3JJL6', 'girl.png', 'Accusantium quod tenetur et esse. Voluptatem cumque deleniti eligendi sint exercitationem. Error nobis eos praesentium et facilis.', NULL, NULL, NULL, 'user', 1, 'nuWZNA4B9S', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(12, 'Napoleon', 'Lowe', 'female', '883153954X', '847 Parisian Valley Apt. 677\nBarrowsview, NV 88148-9460', 'erutherford@example.net', '$2y$10$zseKUoWCVmBpqUkia7mIXOYYTv4pyZ4rWjCg4iH4JEsmoy0gK.um6', 'girl.png', 'Nemo error sit sit nemo nesciunt voluptatem. Placeat illo quia temporibus cum qui. Consequatur est qui numquam tempora et in. Occaecati porro optio aperiam cupiditate eaque.', NULL, NULL, NULL, 'user', 1, 'A0Dpm5NSTI', '2024-06-05 16:47:41', '2024-06-05 16:47:41'),
(14, 'diana', 'employee', 'female', '0912118872', 'Brgy.Enclaro,Binalbagan,Negros Occidental', 'employee@gmail.com', '$2y$10$kdqOcfXGpW0V6h9BZ0OCU.7Y8TFHkeiwwwz7V5mzR4qMjjyFf5UWO', 'boy-1.png', 'hello from the other world', NULL, NULL, NULL, 'employee', 1, 'NY5YktR9zu0l9v2ViRGl8KtqacvNXdtWyp263CsxersInV1SZg0HRoni6F4R', '2024-06-05 16:47:40', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cancellation_policy`
--
ALTER TABLE `cancellation_policy`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_attendance`
--
ALTER TABLE `employee_attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_inventory_shifts`
--
ALTER TABLE `employee_inventory_shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `events_name_unique` (`name`);

--
-- Indexes for table `event_bookings`
--
ALTER TABLE `event_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_bookings_user_id_index` (`user_id`),
  ADD KEY `event_bookings_event_id_index` (`event_id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `facilities_name_unique` (`name`);

--
-- Indexes for table `facility_room_type`
--
ALTER TABLE `facility_room_type`
  ADD KEY `facility_room_type_facility_id_index` (`facility_id`),
  ADD KEY `facility_room_type_room_type_id_index` (`room_type_id`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD KEY `food_orders_food_id_index` (`food_id`),
  ADD KEY `food_orders_room_booking_id_index` (`room_booking_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `images_room_type_id_index` (`room_type_id`);

--
-- Indexes for table `linens`
--
ALTER TABLE `linens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `linen_inventory`
--
ALTER TABLE `linen_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `linen_inventory_linen_id_foreign` (`linen_id`);

--
-- Indexes for table `linen_type`
--
ALTER TABLE `linen_type`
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
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_bills`
--
ALTER TABLE `order_bills`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `restaurant_categories`
--
ALTER TABLE `restaurant_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurant_items`
--
ALTER TABLE `restaurant_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `restaurant_item_inventory`
--
ALTER TABLE `restaurant_item_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_item_inventory_restaurant_item_id_foreign` (`restaurant_item_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_room_booking_id_index` (`room_booking_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rooms_room_number_unique` (`room_number`),
  ADD KEY `rooms_room_type_id_index` (`room_type_id`);

--
-- Indexes for table `room_bookings`
--
ALTER TABLE `room_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_bookings_room_id_index` (`room_id`),
  ADD KEY `room_bookings_user_id_index` (`user_id`);

--
-- Indexes for table `room_damages`
--
ALTER TABLE `room_damages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_damages_name_unique` (`name`);

--
-- Indexes for table `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_types_name_unique` (`name`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_categories`
--
ALTER TABLE `store_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_items`
--
ALTER TABLE `store_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_item_inventory`
--
ALTER TABLE `store_item_inventory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `store_item_inventory_store_item_id_foreign` (`store_item_id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_facebook_id_unique` (`facebook_id`),
  ADD UNIQUE KEY `users_twitter_id_unique` (`twitter_id`),
  ADD UNIQUE KEY `users_google_id_unique` (`google_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cancellation_policy`
--
ALTER TABLE `cancellation_policy`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_attendance`
--
ALTER TABLE `employee_attendance`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_inventory_shifts`
--
ALTER TABLE `employee_inventory_shifts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_schedules`
--
ALTER TABLE `employee_schedules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `event_bookings`
--
ALTER TABLE `event_bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `linens`
--
ALTER TABLE `linens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `linen_inventory`
--
ALTER TABLE `linen_inventory`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `linen_type`
--
ALTER TABLE `linen_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_bills`
--
ALTER TABLE `order_bills`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `restaurant_categories`
--
ALTER TABLE `restaurant_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=147;

--
-- AUTO_INCREMENT for table `restaurant_items`
--
ALTER TABLE `restaurant_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `restaurant_item_inventory`
--
ALTER TABLE `restaurant_item_inventory`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `room_bookings`
--
ALTER TABLE `room_bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `room_damages`
--
ALTER TABLE `room_damages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_types`
--
ALTER TABLE `room_types`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `store_categories`
--
ALTER TABLE `store_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `store_items`
--
ALTER TABLE `store_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `store_item_inventory`
--
ALTER TABLE `store_item_inventory`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_bookings`
--
ALTER TABLE `event_bookings`
  ADD CONSTRAINT `event_bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `event_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `facility_room_type`
--
ALTER TABLE `facility_room_type`
  ADD CONSTRAINT `facility_room_type_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `facility_room_type_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `food_orders`
--
ALTER TABLE `food_orders`
  ADD CONSTRAINT `food_orders_food_id_foreign` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `food_orders_room_booking_id_foreign` FOREIGN KEY (`room_booking_id`) REFERENCES `room_bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `linen_inventory`
--
ALTER TABLE `linen_inventory`
  ADD CONSTRAINT `linen_inventory_linen_id_foreign` FOREIGN KEY (`linen_id`) REFERENCES `linens` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurant_item_inventory`
--
ALTER TABLE `restaurant_item_inventory`
  ADD CONSTRAINT `restaurant_item_inventory_restaurant_item_id_foreign` FOREIGN KEY (`restaurant_item_id`) REFERENCES `restaurant_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_room_booking_id_foreign` FOREIGN KEY (`room_booking_id`) REFERENCES `room_bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `room_bookings`
--
ALTER TABLE `room_bookings`
  ADD CONSTRAINT `room_bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `room_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `store_item_inventory`
--
ALTER TABLE `store_item_inventory`
  ADD CONSTRAINT `store_item_inventory_store_item_id_foreign` FOREIGN KEY (`store_item_id`) REFERENCES `store_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
