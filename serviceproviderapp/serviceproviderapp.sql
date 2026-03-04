-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2026 at 09:22 AM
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
-- Database: `serviceproviderapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `forsendingotp`
--

CREATE TABLE `forsendingotp` (
  `id` int(11) NOT NULL,
  `mobileNumber` varchar(20) NOT NULL,
  `smsString` text NOT NULL,
  `otpNumber` varchar(10) NOT NULL,
  `status` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forsendingotp`
--

INSERT INTO `forsendingotp` (`id`, `mobileNumber`, `smsString`, `otpNumber`, `status`, `created_at`) VALUES
(1, '639153953621', 'Your OTP for password reset is: 236310. Valid for 10 minutes. One time use.', '236310', 1, '2026-02-26 03:17:05'),
(2, '639274364789', 'Your OTP for password reset is: 976692. Valid for 10 minutes. One time use.', '976692', 1, '2026-02-26 03:27:22'),
(3, '639911460732', 'Your OTP for password reset is: 978882. Valid for 10 minutes. One time use.', '978882', 1, '2026-02-26 03:40:19');

-- --------------------------------------------------------

--
-- Table structure for table `smsforotp`
--

CREATE TABLE `smsforotp` (
  `id` int(11) NOT NULL,
  `mobileNumber` varchar(20) NOT NULL,
  `smsString` text NOT NULL,
  `otpNumber` varchar(10) NOT NULL,
  `status` tinyint(1) DEFAULT 0,
  `dateCreated` datetime DEFAULT current_timestamp(),
  `expiredAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `smsforotp`
--

INSERT INTO `smsforotp` (`id`, `mobileNumber`, `smsString`, `otpNumber`, `status`, `dateCreated`, `expiredAt`) VALUES
(1, '639153953621', 'Your OTP for password reset is: 236310. Valid for 10 minutes. One time use.', '236310', 1, '2026-02-26 03:17:05', '2026-02-26 03:27:05'),
(2, '639274364789', 'Your OTP for password reset is: 976692. Valid for 10 minutes. One time use.', '976692', 1, '2026-02-26 03:27:22', '2026-02-26 03:37:22'),
(3, '639911460732', 'Your OTP for password reset is: 978882. Valid for 10 minutes. One time use.', '978882', 1, '2026-02-26 03:40:19', '2026-02-26 03:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `useraccounts`
--

CREATE TABLE `useraccounts` (
  `id` int(11) NOT NULL,
  `eMail` varchar(100) NOT NULL,
  `mobileNumber` varchar(20) NOT NULL,
  `passwd` varchar(255) NOT NULL,
  `dateCreated` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `useraccounts`
--

INSERT INTO `useraccounts` (`id`, `eMail`, `mobileNumber`, `passwd`, `dateCreated`, `status`) VALUES
(1, 'richellebeltran7@gmail.com', '639153953621', '$2y$10$XkUK3GfbdMJNlYiOQYfVmeix9xo5Eo9dVi0oXtddTV61u4TNOHX6i', '2026-02-22 18:24:05', 'active'),
(2, 'beltranrichele@gmail.com', '639274364789', '$2y$10$CtqsGTgMraTes64ucanX7eGYCVWENRgcCwemLGX4NqCaNw0msBF06', '2026-02-23 04:16:37', 'active'),
(3, 'beltranrichele1@gmail.com', '639274364780', '$2y$10$1Mumo1IuKEO1yD96fGxdUOyAgww7GTodrI92qzGNct6FCE6DdvGAG', '2026-02-24 01:37:41', 'active'),
(4, 'richellebeltran@gmail.com', '639362015395', '$2y$10$dgN0fAVdAhBjiRnnpedxYeoFOxoy6ORHY2U74rN5Mp.DAXP47Oh.S', '2026-02-24 10:57:32', 'active'),
(5, 'rich11@gmail.com', '639911460732', '$2y$10$F2vwQyFNg3zcWEUZklaSQ.u4lY2qTQqbUmXsLRit0LCo8dyg7OeCO', '2026-02-26 03:39:13', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `forsendingotp`
--
ALTER TABLE `forsendingotp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `smsforotp`
--
ALTER TABLE `smsforotp`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mobile_otp_idx` (`mobileNumber`,`otpNumber`);

--
-- Indexes for table `useraccounts`
--
ALTER TABLE `useraccounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `eMail` (`eMail`),
  ADD UNIQUE KEY `mobileNumber` (`mobileNumber`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `forsendingotp`
--
ALTER TABLE `forsendingotp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `smsforotp`
--
ALTER TABLE `smsforotp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `useraccounts`
--
ALTER TABLE `useraccounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
