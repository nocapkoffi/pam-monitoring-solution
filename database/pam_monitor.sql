-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2026 at 12:11 AM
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
-- Database: `pam_monitor`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  `module` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES
(1, 1, 'Test Action', 'System', 'Administrator tested the activity logging system.', '::1', '2026-07-22 01:29:33'),
(2, 1, 'Created User', 'User Management', 'Created user: Richard@Analsyt', '::1', '2026-07-22 01:56:24'),
(3, 1, 'Updated User', 'User Management', 'Updated user: Richard', '::1', '2026-07-22 02:02:05'),
(4, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Active to Inactive', '::1', '2026-07-22 02:05:17'),
(5, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Inactive to Active', '::1', '2026-07-22 02:05:23'),
(6, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Active to Inactive', '::1', '2026-07-22 02:05:24'),
(7, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Inactive to Active', '::1', '2026-07-22 02:05:36'),
(8, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Active to Inactive', '::1', '2026-07-22 02:05:37'),
(9, 1, 'Created User', 'User Management', 'Created user: Richard@Analsyt', '::1', '2026-07-22 02:09:52'),
(10, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Inactive to Active', '::1', '2026-07-22 02:11:14'),
(11, 1, 'Changed User Status', 'User Management', 'Changed user Richard status from Active to Inactive', '::1', '2026-07-22 02:11:27'),
(12, 1, 'Changed User Status', 'User Management', 'Changed user Richard@Analsyt status from Active to Inactive', '::1', '2026-07-22 02:11:47'),
(13, 1, 'Deleted User', 'User Management', 'Soft deleted user: Richard', '::1', '2026-07-22 02:51:19'),
(14, 1, 'Changed User Status', 'User Management', 'Changed user admin status from Active to Inactive', '::1', '2026-07-22 02:55:14'),
(15, 1, 'Changed User Status', 'User Management', 'Changed user admin status from Inactive to Active', '::1', '2026-07-22 02:55:16'),
(16, 1, 'Created User', 'User Management', 'Created user: test', '::1', '2026-07-22 02:56:35');

-- --------------------------------------------------------

--
-- Table structure for table `alerts`
--

CREATE TABLE `alerts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `alert_type` varchar(100) DEFAULT NULL,
  `severity` enum('Low','Medium','High','Critical') DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alerts`
--

INSERT INTO `alerts` (`id`, `user_id`, `alert_type`, `severity`, `message`, `status`, `created_at`) VALUES
(3, 1, 'Multiple Failed Login Attempts', 'High', 'User admin has made 5 failed login attempts within 10 minutes.', 'Read', '2026-07-24 18:38:10'),
(4, 1, 'Multiple Failed Login Attempts', 'High', 'User admin has made 5 failed login attempts within 10 minutes.', 'Unread', '2026-08-01 04:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login_time` datetime DEFAULT NULL,
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` enum('Success','Failed') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `login_time`, `logout_time`, `ip_address`, `status`) VALUES
(1, 1, '2026-08-01 04:20:45', '2026-08-01 04:21:07', '::1', 'Success'),
(2, 1, '2026-08-01 04:21:23', NULL, '::1', 'Failed'),
(3, 1, '2026-08-01 04:21:29', NULL, '::1', 'Failed'),
(4, 1, '2026-08-01 04:21:35', NULL, '::1', 'Failed'),
(5, 1, '2026-08-01 04:21:41', NULL, '::1', 'Failed'),
(6, 1, '2026-08-01 04:21:47', NULL, '::1', 'Failed'),
(7, 1, '2026-08-01 04:21:53', NULL, '::1', 'Failed'),
(8, 1, '2026-08-01 04:22:03', '2026-08-01 04:26:36', '::1', 'Success'),
(9, 1, '2026-08-01 04:32:11', '2026-08-01 04:58:16', '::1', 'Success'),
(10, 1, '2026-08-02 20:00:49', '2026-08-02 21:09:44', '::1', 'Success');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `created_at`) VALUES
(1, 'Administrator', 'Full system access', '2026-07-18 00:01:16'),
(2, 'Security Analyst', 'Can monitor logs and alerts', '2026-07-18 00:01:16'),
(3, 'Auditor', 'Can view reports and logs', '2026-07-18 00:01:16'),
(4, 'User', 'Standard user', '2026-07-18 00:01:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` enum('Active','Inactive','Deleted') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `role_id`, `status`, `created_at`) VALUES
(1, 'System Administrator', 'admin', 'admin@pam.local', '$2y$10$jpyjxSrAbCB3VT2BmKYeAe5XrP4mIHmkCks8iuPDhTMGAFuAdh5WO', 1, 'Active', '2026-07-18 00:14:45'),
(2, 'Richard Larbi', 'Richard', 'richard@pam.local', '$2y$10$TQA0xx44F9nReS.JGU4EIeyB2lB4TskinW7IR0uzMV.j.9zLZEwK.', 2, 'Deleted', '2026-07-22 01:56:24'),
(3, 'Richard Larbi', 'Richard@Analsyt', 'richard@local', '$2y$10$/06bIc93R8qEPM.i1em19eDNwHPPkwu/rT5CRYU9Lm.KcmaC8N6am', 2, 'Active', '2026-07-22 02:09:52'),
(4, 'test', 'test', 'test@local', '$2y$10$k2kyHXBQOMNGJNKw3GDFku38fwOpF.V2YZFDqY/2OzpuLnOrr.apO', 2, 'Active', '2026-07-22 02:56:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `alerts`
--
ALTER TABLE `alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `alerts`
--
ALTER TABLE `alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `alerts`
--
ALTER TABLE `alerts`
  ADD CONSTRAINT `alerts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
