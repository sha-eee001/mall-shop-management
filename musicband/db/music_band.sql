-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2025 at 04:33 AM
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
-- Database: `music_band`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_replies`
--

CREATE TABLE `admin_replies` (
  `reply_id` int(11) NOT NULL,
  `feedback_id` int(11) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `reply` text NOT NULL,
  `replied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `band_schedule_table`
--

CREATE TABLE `band_schedule_table` (
  `schedule_id` int(11) NOT NULL,
  `band_id` int(11) NOT NULL,
  `event_date` int(11) NOT NULL,
  `availability_status` enum('available','booked','unavailable') NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `band_table`
--

CREATE TABLE `band_table` (
  `band_id` int(11) NOT NULL,
  `band_name` varchar(100) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `members` varchar(255) NOT NULL,
  `profile_picture` varchar(255) NOT NULL,
  `setlist` text NOT NULL,
  `performance_fee` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT 0,
  `approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `band_table`
--

INSERT INTO `band_table` (`band_id`, `band_name`, `genre`, `email`, `password`, `members`, `profile_picture`, `setlist`, `performance_fee`, `status`, `approved`) VALUES
(8, 'agam', 'classic', 'agam@example.com', '$2y$10$SVa/MBm8OO4X/V0GqXz8.OQocoEeq.C67/06315ajQMhHxEejL6g6', '10', 'uploads/Agam.jpg', 'xX', 15000.00, 1, 1),
(9, 'Masala Coffee', 'mixed', 'masalacoffee@gmail.com', '$2y$10$AWjxMpUyOet48vUyVTjRxupEKA42mZP/gBJ/UvcGMAjXdvK8VZHiC', '15', 'uploads/masalacoffee.jpg', 'not defiend yet', 30000.00, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `band_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `venue` varchar(250) NOT NULL,
  `additional_info` varchar(500) NOT NULL,
  `status` enum('pending','approved','cancelled') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `band_id` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `type` enum('complaint','general') DEFAULT 'general'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_table`
--

CREATE TABLE `payment_table` (
  `payment_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `payment_date` datetime NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('Credit Card','PayPal','BankTransfer','Cash') NOT NULL,
  `status` set('Successful','Failed','Completed') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `status` enum('active','inactive') NOT NULL,
  `phonenumber` varchar(15) NOT NULL,
  `role` enum('user','admin') NOT NULL,
  `active` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `first_name`, `last_name`, `status`, `phonenumber`, `role`, `active`) VALUES
(6, 'shaa.eee', 'user@example.com', '$2y$10$z04DcXRjKHBjjGdAZktaLOkEnVvMJ5Ip3H0SPNqkMArojamcw1XRi', 'alan', 'shaji', 'active', '+919400785522', 'user', 1),
(7, 'raja', 'gd@gmail.com', '$2y$10$jPXaqWRVfX6ZWWXqwKJ5yOV2f22u4l/IQv5CCdzfMWTOiOvPEBKHa', 'jf', 'kjfsd', 'active', '+919855628877', 'user', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_replies`
--
ALTER TABLE `admin_replies`
  ADD PRIMARY KEY (`reply_id`),
  ADD KEY `admin_replies_ibfk_1` (`feedback_id`);

--
-- Indexes for table `band_schedule_table`
--
ALTER TABLE `band_schedule_table`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `fk_band_id` (`band_id`);

--
-- Indexes for table `band_table`
--
ALTER TABLE `band_table`
  ADD PRIMARY KEY (`band_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `fk_user_id` (`user_id`),
  ADD KEY `fk_band` (`band_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `band_id` (`band_id`);

--
-- Indexes for table `payment_table`
--
ALTER TABLE `payment_table`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `fk_booking` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_replies`
--
ALTER TABLE `admin_replies`
  MODIFY `reply_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `band_schedule_table`
--
ALTER TABLE `band_schedule_table`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `band_table`
--
ALTER TABLE `band_table`
  MODIFY `band_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payment_table`
--
ALTER TABLE `payment_table`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_replies`
--
ALTER TABLE `admin_replies`
  ADD CONSTRAINT `admin_replies_ibfk_1` FOREIGN KEY (`feedback_id`) REFERENCES `feedback` (`feedback_id`) ON DELETE CASCADE;

--
-- Constraints for table `band_schedule_table`
--
ALTER TABLE `band_schedule_table`
  ADD CONSTRAINT `fk_band_id` FOREIGN KEY (`band_id`) REFERENCES `band_table` (`band_id`);

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `fk_band` FOREIGN KEY (`band_id`) REFERENCES `band_table` (`band_id`),
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`band_id`) REFERENCES `band_table` (`band_id`);

--
-- Constraints for table `payment_table`
--
ALTER TABLE `payment_table`
  ADD CONSTRAINT `fk_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
