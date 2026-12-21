-- phpMyAdmin SQL Dump
-- Sample data only. Every name, email address, password hash and coordinate
-- in this file is a placeholder: no real employee or company records.
--
-- Database: `company_system_db`
-- Tested on MariaDB 10.4 / MySQL 5.7+ with PHP 8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `check_in_time` datetime NOT NULL,
  `check_out_time` datetime DEFAULT NULL,
  `lat` decimal(10,8) DEFAULT NULL,
  `lng` decimal(11,8) DEFAULT NULL,
  `status` enum('present','absent','late') DEFAULT 'present',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Sample data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `check_in_time`, `check_out_time`, `lat`, `lng`, `status`, `created_at`) VALUES
(1, 3, '2026-01-05', '2026-01-05 08:00:00', '2026-01-05 16:00:00', 0.00000000, 0.00000000, 'present', '2026-01-05 05:48:37'),
(2, 4, '2026-01-05', '2026-01-05 08:15:00', NULL, 0.00000000, 0.00000000, 'late', '2026-01-05 05:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `company_settings`
--

CREATE TABLE `company_settings` (
  `id` int(11) NOT NULL,
  `check_in_time` time NOT NULL DEFAULT '08:00:00',
  `check_out_time` time NOT NULL DEFAULT '17:00:00',
  `late_threshold_minutes` int(11) NOT NULL DEFAULT 15,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Sample data for table `company_settings`
--

INSERT INTO `company_settings` (`id`, `check_in_time`, `check_out_time`, `late_threshold_minutes`, `updated_at`) VALUES
(1, '08:00:00', '16:00:00', 15, '2026-01-05 05:47:21');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `radius` int(11) NOT NULL DEFAULT 100,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Sample data for table `locations`
-- Coordinates are placeholders. Set the real ones from the Locations page.
--

INSERT INTO `locations` (`id`, `name`, `address`, `latitude`, `longitude`, `radius`, `created_at`) VALUES
(1, 'Sample Head Office', 'Sample address 1', 0.00000000, 0.00000000, 100, '2026-01-05 05:48:37'),
(2, 'Sample Branch Office', 'Sample address 2', 0.00000000, 0.00000000, 150, '2026-01-05 05:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Sample data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `content`, `is_read`, `created_at`) VALUES
(1, 2, 3, 'Please make sure the generator is switched off after the maintenance work.', 1, '2026-01-05 05:48:37'),
(2, 3, 2, 'Done. The key was handed back to the guard.', 0, '2026-01-05 05:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `assigned_to` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `status` enum('pending','in_progress','completed','issue') DEFAULT 'pending',
  `worker_report` text DEFAULT NULL,
  `task_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Sample data for table `tasks`
--

INSERT INTO `tasks` (`id`, `title`, `description`, `assigned_to`, `assigned_by`, `status`, `worker_report`, `task_image`, `created_at`, `updated_at`) VALUES
(1, 'Service the standby generator', 'Check the filters and change the oil.', 3, 2, 'completed', 'Oil changed, no problems found.', NULL, '2026-01-05 05:48:37', '2026-01-05 05:48:37'),
(2, 'Run network cabling to the second floor', 'Pull and terminate the cables for the new desks.', 4, 2, 'in_progress', 'About 50% of the runs are done.', NULL, '2026-01-05 05:48:37', '2026-01-05 05:48:37');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','supervisor','employee') NOT NULL,
  `api_token` varchar(255) DEFAULT NULL,
  `supervisor_id` int(11) DEFAULT NULL,
  `location_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Sample data for table `users`
-- All four accounts use the demo password: password123
-- (bcrypt hashes below; change them before using this anywhere real).
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `api_token`, `supervisor_id`, `location_id`, `created_at`) VALUES
(1, 'Demo Admin', 'admin@example.com', '$2y$10$zOMt61ZBwo6o7tYxElcyf.jy0M6NEp7L5tuBOcUTd8/Dy6K7rjoSi', 'admin', NULL, NULL, 1, '2026-01-05 05:48:37'),
(2, 'Demo Supervisor', 'supervisor@example.com', '$2y$10$aiBlu3qaiA54m8jZgipTw.1YaSAXLaowcGjpysBbsirvvowx97lqa', 'supervisor', NULL, NULL, 2, '2026-01-05 05:48:37'),
(3, 'Demo Employee One', 'employee1@example.com', '$2y$10$wX5ZBUJdGCJ64sISJ6vNke4908DZrXMh.7Z7ymJlBBW3.qT9IM6e.', 'employee', NULL, 2, 1, '2026-01-05 05:48:37'),
(4, 'Demo Employee Two', 'employee2@example.com', '$2y$10$nMDMkj2qFA8EAgq/vIVRCexctMdIaUv/ZyEjA3/Duy0ciqx6xs6EG', 'employee', NULL, 2, 2, '2026-01-05 05:48:37');

--
-- Indexes for dumped tables
--

ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

ALTER TABLE `company_settings`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `assigned_by` (`assigned_by`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `api_token` (`api_token`),
  ADD KEY `supervisor_id` (`supervisor_id`),
  ADD KEY `location_id` (`location_id`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `company_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
