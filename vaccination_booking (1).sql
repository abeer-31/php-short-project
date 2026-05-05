-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 29, 2026 at 02:03 PM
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
-- Database: `vaccination_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `age` int(11) NOT NULL,
  `vaccines` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`vaccines`)),
  `slot_time` varchar(20) NOT NULL,
  `slot_date` varchar(20) NOT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `full_name`, `email`, `phone`, `age`, `vaccines`, `slot_time`, `slot_date`, `booking_date`, `status`) VALUES
(1, 'Ayra', 'ayra@gmail.com', '03111111111', 18, '[\"COVID-19\"]', '02:00 PM', 'Today', '2026-04-27 15:56:03', 'pending'),
(2, 'Basit', 'basit@gmail.com', '03123456789', 20, '[\"Flu\"]', '09:00 AM', 'Today', '2026-04-28 16:24:44', 'pending'),
(3, 'Daneen', 'daneen@gmail.com', '03215438769', 22, '[\"HPV\"]', '04:00 PM', 'Today', '2026-04-28 16:28:42', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `slots`
--

CREATE TABLE `slots` (
  `id` int(11) NOT NULL,
  `time_slot` varchar(20) NOT NULL,
  `date_slot` varchar(20) NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slots`
--

INSERT INTO `slots` (`id`, `time_slot`, `date_slot`, `is_available`, `created_at`) VALUES
(1, '09:00 AM', 'Today', 0, '2026-04-27 15:41:27'),
(2, '10:00 AM', 'Today', 0, '2026-04-27 15:41:27'),
(3, '11:00 AM', 'Today', 1, '2026-04-27 15:41:27'),
(4, '02:00 PM', 'Today', 0, '2026-04-27 15:41:27'),
(5, '03:00 PM', 'Today', 0, '2026-04-27 15:41:27'),
(6, '04:00 PM', 'Today', 0, '2026-04-27 15:41:27'),
(7, '09:00 AM', 'Tomorrow', 1, '2026-04-27 15:41:27'),
(8, '10:30 AM', 'Tomorrow', 1, '2026-04-27 15:41:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `slots`
--
ALTER TABLE `slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
