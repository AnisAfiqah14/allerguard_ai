-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261207.c247c1e1f0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 15, 2026 at 08:52 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `allerguard_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `allergy_checks`
--
CREATE TABLE `allergy_checks` (
  `id` bigint UNSIGNED NOT NULL,
  `food_allergies` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `language` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'English',
  `ingredient_text` text COLLATE utf8mb4_unicode_ci,
  `label_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `analysis_result` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allergy_checks`
--

INSERT INTO `allergy_checks` (`id`, `food_allergies`, `language`, `ingredient_text`, `label_image`, `analysis_result`, `created_at`, `updated_at`) VALUES
(10, 'milk', 'English', 'whey', 'labels/KXbgC2oqlLq3zIJq24SCONhTJ0mDnZXKlzN42ZxW.jpg', 'DANGER! Potential allergen-related ingredients detected: whey (milk).', '2026-12-08 23:34:44', '2026-12-08 23:34:44'),
(11, 'wheat', 'English', 'wheat', 'labels/kXteC4uNiprUwlUjMOYCoRcIfqSSo6jaScXLKTGf.webp', 'DANGER! Potential allergen-related ingredients detected: wheat, wheat (wheat).', '2026-12-08 23:36:36', '2026-12-08 23:36:36'),
(12, 'peanuts', 'English', 'almond', 'labels/Mdqt55v0uSQpkZVBhWjUlHNdw5z68tLFoRIMp2c9.webp', 'SAFE: No allergen-related ingredients for (peanuts) detected in the ingredient list.', '2026-12-09 18:27:01', '2026-12-09 18:27:01'),
(13, 'eggs', 'English', 'albumin', NULL, 'DANGER! Potential allergen-related ingredients detected: albumin (eggs).', '2026-12-10 00:16:19', '2026-12-10 00:16:57');

-- --------------------------------------------------------

--
-- Table structure for table `allergy_types`
--
CREATE TABLE `allergy_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `allergy_types`
--

INSERT INTO `allergy_types` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'milk', NULL, NULL),
(2, 'nuts', NULL, NULL),
(3, 'eggs', NULL, NULL),
(4, 'wheat', NULL, NULL),
(5, 'soy', NULL, NULL),
(6, 'shellfish', NULL, NULL),
(7, 'sesame', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ingredients`
--
CREATE TABLE `ingredients` (
  `id` bigint UNSIGNED NOT NULL,
  `allergy_type_id` bigint UNSIGNED NOT NULL,
  `ingredient_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ingredients`
--

INSERT INTO `ingredients` (`id`, `allergy_type_id`, `ingredient_name`, `created_at`, `updated_at`) VALUES
(1, 1, 'whey', NULL, NULL),
(2, 1, 'whey powder', NULL, NULL),
(3, 1, 'casein', NULL, NULL),
(4, 1, 'lactose', NULL, NULL),
(5, 2, 'peanut', NULL, NULL),
(6, 2, 'peanuts', NULL, NULL),
(7, 2, 'groundnut', NULL, NULL),
(8, 2, 'groundnuts', NULL, NULL),
(9, 2, 'peanut oil', NULL, NULL),
(10, 2, 'peanut butter', NULL, NULL),
(11, 2, 'peanut flour', NULL, NULL),
(12, 2, 'almond', NULL, NULL),
(13, 2, 'cashew', NULL, NULL),
(14, 2, 'walnut', NULL, NULL),
(15, 2, 'hazelnut', NULL, NULL),
(16, 2, 'pistachio', NULL, NULL),
(17, 2, 'pecan', NULL, NULL),
(18, 2, 'macadamia', NULL, NULL),
(19, 2, 'almond milk', NULL, NULL),
(20, 3, 'egg', NULL, NULL),
(21, 3, 'eggs', NULL, NULL),
(22, 3, 'albumin', NULL, NULL),
(23, 3, 'egg white', NULL, NULL),
(24, 3, 'egg yolk', NULL, NULL),
(25, 3, 'mayonnaise', NULL, NULL),
(26, 3, 'meringue', NULL, NULL),
(27, 4, 'wheat', NULL, NULL),
(28, 4, 'wheat flour', NULL, NULL),
(29, 4, 'gluten', NULL, NULL),
(30, 4, 'semolina', NULL, NULL),
(31, 4, 'durum', NULL, NULL),
(32, 4, 'bread crumbs', NULL, NULL),
(33, 5, 'soy', NULL, NULL),
(34, 5, 'soya', NULL, NULL),
(35, 5, 'soybean', NULL, NULL),
(36, 5, 'soy lecithin', NULL, NULL),
(37, 5, 'tofu', NULL, NULL),
(38, 5, 'tempeh', NULL, NULL),
(39, 5, 'edamame', NULL, NULL),
(40, 6, 'shrimp', NULL, NULL),
(41, 6, 'prawn', NULL, NULL),
(42, 6, 'crab', NULL, NULL),
(43, 6, 'lobster', NULL, NULL),
(44, 6, 'squid', NULL, NULL),
(45, 6, 'clam', NULL, NULL),
(46, 6, 'mussel', NULL, NULL),
(47, 7, 'sesame', NULL, NULL),
(48, 7, 'sesame seed', NULL, NULL),
(49, 7, 'sesame oil', NULL, NULL),
(50, 7, 'tahini', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `allergy_checks`
--
ALTER TABLE `allergy_checks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `allergy_types`
--
ALTER TABLE `allergy_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `allergy_type_id` (`allergy_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `allergy_checks`
--
ALTER TABLE `allergy_checks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `allergy_types`
--
ALTER TABLE `allergy_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ingredients`
--
ALTER TABLE `ingredients`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ingredients`
--
ALTER TABLE `ingredients`
  ADD CONSTRAINT `ingredients_ibfk_1` FOREIGN KEY (`allergy_type_id`) REFERENCES `allergy_types` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
