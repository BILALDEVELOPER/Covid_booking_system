-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 07:35 PM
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
-- Database: `covid_booking_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `type` enum('test','vaccination') NOT NULL,
  `status` enum('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
  `requested_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_date` date DEFAULT NULL,
  `test_result` enum('positive','negative','inconclusive') DEFAULT NULL,
  `vaccination_status` enum('dose1','dose2','booster','completed') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `hospital_id`, `type`, `status`, `requested_at`, `appointment_date`, `test_result`, `vaccination_status`) VALUES
(1, 2, 1, 'test', 'completed', '2025-09-10 16:26:27', '2025-09-18', 'positive', 'dose2');

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(160) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `available_vaccines` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hospitals`
--

INSERT INTO `hospitals` (`id`, `user_id`, `name`, `address`, `city`, `status`, `available_vaccines`, `is_active`, `created_at`) VALUES
(1, 5, 'City Care Hospital', 'Main University Road, Karachi', 'Karachi', 'approved', 0, 1, '2025-09-10 15:04:34'),
(3, 7, 'Islamabad General Hospital', 'G-9 Markaz, Islamabad', 'Islamabad', 'approved', 0, 1, '2025-09-10 15:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('admin','hospital','patient') NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(80) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `phone`, `address`, `city`, `password_hash`, `created_at`) VALUES
(1, 'admin', 'Super Admin', 'admin@example.com', '03001234567', 'Main Office, Karachi', 'Karachi', '$2y$10$ztfolLVVjdhwznpgBv843ulptlg4Wh5AVdIaUSpXmGfp6Hh/t5gBe', '2025-09-10 14:56:15'),
(2, 'patient', 'Ali Khan', 'ali.khan@example.com', '03011234567', 'House No. 25, Gulshan-e-Iqbal, Karachi', 'Karachi', '$2y$10$AoUYwZ96yDv9PjhufH1uteCLGrTNu0zyGbD.aUrZnP7Rv7y3X2Lva', '2025-09-10 15:00:43'),
(3, 'patient', 'Sara Ahmed', 'sara.ahmed@example.com', '03121234567', 'Street 10, Model Town, Lahore', 'Lahore', '$2y$10$HEl95qYNANCTPCm0ugav2uJ.PFkqK6yACSb5CzPcDRVmPMbiEfmoy', '2025-09-10 15:01:54'),
(4, 'patient', 'Bilal Raza', 'bilal.raza@example.com', '03211234567', 'Sector G-10, Islamabad', 'Islamabad', '$2y$10$Dm/PFPZJ2.1GbJKkW3Vet.Wn3yaoLJoGRxmW59fa9my038h3u/472', '2025-09-10 15:02:45'),
(5, 'hospital', 'Dr. Ahsan Ali', 'ahsan.ali@cityhospital.com', '03004567890', 'Main University Road, Karachi', 'Karachi', '$2y$10$KWVHQ/5JAaDWK2pzz95o8efy1X6jJsgmDPZEDxQ.K3Fdrk6a.jT46', '2025-09-10 15:04:34'),
(7, 'hospital', 'Dr. Imran Raza', 'imran.raza@islamabadhospital.org', '03216789012', 'G-9 Markaz, Islamabad', 'Islamabad', '$2y$10$0N86ZQKowHvWUWh.2ZuuROzIUKZIM0TmJyZ7VY8RKURczumEYyUD.', '2025-09-10 15:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `vaccines`
--

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `available_count` int(11) DEFAULT 0,
  `status` enum('available','unavailable') DEFAULT 'unavailable'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccines`
--

INSERT INTO `vaccines` (`id`, `name`, `available_count`, `status`) VALUES
(1, 'Pfizer–BioNTech (Comirnaty)', 50, 'available'),
(2, 'Moderna (Spikevax)', 100, 'available'),
(3, 'Oxford–AstraZeneca (Vaxzevria / Covishield)', 80, 'available'),
(4, 'Sinopharm (BBIBP-CorV)', 0, 'unavailable');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `hospital_id` (`hospital_id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vaccines`
--
ALTER TABLE `vaccines`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vaccines`
--
ALTER TABLE `vaccines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD CONSTRAINT `hospitals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
