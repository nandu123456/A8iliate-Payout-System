-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 08:50 PM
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
-- Database: `affiliate_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

CREATE TABLE `commissions` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `level` tinyint(4) NOT NULL,
  `commission_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commissions`
--

INSERT INTO `commissions` (`id`, `sale_id`, `user_id`, `level`, `commission_amount`, `created_at`) VALUES
(2, 4, 8, 2, 5.00, '2026-01-13 19:00:09'),
(3, 4, 7, 3, 3.00, '2026-01-13 19:00:09'),
(4, 4, 6, 4, 2.00, '2026-01-13 19:00:09'),
(5, 5, 7, 1, 10.00, '2026-01-13 19:00:51'),
(6, 5, 6, 2, 5.00, '2026-01-13 19:00:51'),
(7, 6, 7, 1, 10.00, '2026-01-13 19:02:54'),
(8, 6, 6, 2, 5.00, '2026-01-13 19:02:54'),
(9, 7, 7, 1, 10.00, '2026-01-13 19:06:43'),
(10, 7, 6, 2, 5.00, '2026-01-13 19:06:43'),
(11, 8, 7, 1, 10.00, '2026-01-13 19:07:52'),
(12, 8, 6, 2, 5.00, '2026-01-13 19:07:52');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `amount`, `created_at`) VALUES
(4, 10, 100.00, '2026-01-13 19:00:09'),
(5, 8, 100.00, '2026-01-13 19:00:51'),
(6, 8, 100.00, '2026-01-13 19:02:54'),
(7, 8, 100.00, '2026-01-13 19:06:43'),
(8, 11, 100.00, '2026-01-13 19:07:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `parent_id`, `created_at`) VALUES
(6, 'user1', 'user1@gmail.com', '$2y$10$Mf/p3wXBn9k3rfixMwk6N.msQFKxbRNa1lxgeVp6Hx3bBzJwDaJgC', NULL, '2026-01-13 18:57:07'),
(7, 'user2', 'user2@gmail.com', '$2y$10$zM/8T/1Tlq8Ldo6WSfKn3uu5yjSFU1WKXKW6x0dTqlyjDBZRqBQT.', 6, '2026-01-13 18:57:32'),
(8, 'user3', 'user3@gmail.com', '$2y$10$3rN3BgKo1Ks0AQeyV44keOEbZhUd93x/srbpvmsHN2U6Ptf4xrThi', 7, '2026-01-13 18:57:55'),
(10, 'user5', 'user5@gmail.com', '$2y$10$/M/uH2orT32GiHHkJAorguqhd77j6gHufM6Rr/ArtE/Evl2PRsCXG', NULL, '2026-01-13 18:59:03'),
(11, 'user7@gmail.com', 'user@gmail.com', '$2y$10$gdyRMLCeieV68hk9iDEfNuvQRSRL2aEvwEQPz52fqgFgUQFU4viZa', 7, '2026-01-13 19:07:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `commissions`
--
ALTER TABLE `commissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_parent` (`parent_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `commissions`
--
ALTER TABLE `commissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `commissions`
--
ALTER TABLE `commissions`
  ADD CONSTRAINT `commissions_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commissions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_parent` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
