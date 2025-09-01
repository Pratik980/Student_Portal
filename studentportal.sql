-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2025 at 01:35 PM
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
-- Database: `studentportal`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `course` varchar(50) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `password`, `phone`, `course`, `profile_photo`) VALUES
(7, 'Pratik Chaudhary', 'ishant@gmail.com', '$2y$10$zOOFR4jdpzsUgHZpADMMhuEs01tQ5M2oow7sKLtUbwrI6Y5yRGY0G', '9844433304', 'Bachelor of Computer Science', 'default.png'),
(8, 'Ishant Dhakal', 'Pratikchaudhary@gmail.com', '$2y$10$pod5lppz1qPXIteRO1SaKuzfz85uwrS.llOQG7J4T.9LZuSIIwxaK', '9762825200', 'Bachelor of Information Technology', '6868ed267284f_WhatsApp Image 2025-07-05 at 09.28.05_03970dce.jpg'),
(9, 'Pratikkk chaudhary', 'Pratik98@gmail.com', '$2y$10$2WqScvj.lwgmm//y0Mxwsu357gwsbISPTcQebvuRwcq1nd27DyY1.', '9812345678', 'Bachelor of Accounting', '6868ef4f950e5_WhatsApp Image 2025-07-05 at 09.28.05_03970dce.jpg'),
(10, 'Pravin Chaudhary', 'chaudhary@gmail.com', '$2y$10$xWQHWyO4MQqnp8uwpDDfDe6W8CpSMiKWpBquFDYWulFKL1gOJTNrC', '9809876543', 'Bachelor of Electrical Engineering', '6868f3cdad055_WhatsApp Image 2025-07-05 at 09.28.05_03970dce.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
