-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 23, 2025 at 09:26 AM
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
-- Database: `registration`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userId` int(11) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `fname`, `lname`, `email`, `phone`, `gender`, `country`, `dob`, `password`, `address`, `role`) VALUES
(1, 'Sakthiswetha.', 'S', 'kav@gmail.com', '6380294451', 'female', 'India', '2025-02-13', '123456', 'Morappur', 'user'),
(2, 'jeeva', 'jeeva', 'jeeva@gmail.com', '8838655044', 'male', 'India', '2025-02-28', '654321', 'salem', 'user'),
(3, 'swetha', 's', 'sakthi@gmail.com', '8838655044', 'female', 'India', '2025-02-24', '654321', 'Morappur', 'user'),
(4, 'Swetha', 's', 'swetha@gmail.com', '8838655044', 'female', 'India', '2025-02-28', '654321', 'hosur', 'user'),
(6, 'super', 'admin', 'superadmin@gmail.com', '9874561230', 'male', 'india', '2025-01-31', '654321', 'hosur', 'admin'),
(7, 'super', 'admin', 'superadmin13@gmail.com', '9874561230', 'male', 'india', '2025-01-31', '123456', 'hosur', 'admin'),
(8, 'sakthi', 'swetha', 'user@gmail.com', '9876543210', 'female', 'India', '2025-03-04', '123456', 'hosur', 'user'),
(9, 'Arun', 'kumar', 'ajayarun1320@gmail.com', '9751426757', 'male', 'India', '2025-03-06', '789456', '53/16a', 'user'),
(10, 's   sakthi', 'swetha', 'sk@gmail.com', '8838655044', 'female', 'India', '2025-03-11', '123456', 'Morappur', 'user'),
(12, 'Logeshwaran.', 'S', 'logeshwaran@gmail.com', '9838655044', 'male', 'India', '2025-05-22', 'Log@123', 'Morappur', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userId`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
