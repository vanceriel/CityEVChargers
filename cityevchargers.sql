-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 17, 2025 at 12:31 AM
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
-- Database: `cityevchargers`
--

-- --------------------------------------------------------

--
-- Table structure for table `check_ins`
--

CREATE TABLE `check_ins` (
  `CheckInID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `LocationID` int(11) NOT NULL,
  `CheckInTime` datetime NOT NULL,
  `CheckOutTime` datetime DEFAULT NULL,
  `TotalCost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `check_ins`
--

INSERT INTO `check_ins` (`CheckInID`, `UserID`, `LocationID`, `CheckInTime`, `CheckOutTime`, `TotalCost`) VALUES
(1, 1, 2, '2025-02-16 09:30:00', '2025-02-16 11:00:00', 4.50),
(2, 3, 1, '2025-02-16 10:15:00', '2025-02-16 12:45:00', 6.25),
(3, 4, 3, '2025-02-16 13:00:00', '2025-02-16 14:30:00', 3.00),
(4, 5, 4, '2025-02-16 14:45:00', '2025-02-16 16:15:00', 2.25),
(5, 1, 5, '2025-02-16 16:30:00', '2025-02-16 18:00:00', 3.00);

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `LocationID` int(11) NOT NULL,
  `Location` text NOT NULL,
  `NumStations` int(11) NOT NULL,
  `CostPerHour` decimal(5,2) NOT NULL,
  `AvailableStations` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`LocationID`, `Location`, `NumStations`, `CostPerHour`, `AvailableStations`) VALUES
(1, 'Tampines Hub', 15, 2.50, 15),
(2, 'Orchard Central', 20, 3.00, 20),
(3, 'Jurong East Mall', 12, 2.00, 12),
(4, 'Sengkang Community Hub', 10, 1.50, 10),
(5, 'Woodlands Civic Centre', 8, 2.00, 8);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `HashedPassword` varchar(255) NOT NULL,
  `Type` enum('Admin','User') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `Name`, `Phone`, `Email`, `HashedPassword`, `Type`) VALUES
(1, 'test', '97366402', 'test@mail.com', '$2y$10$9PWjFbI2H2XHaepxdbsQVOWGEbzTG85UibXmwuWBVOaj.8sdIRsDO', 'User'),
(2, 'admin', '98765432', 'admin@mail.com', '$2y$10$x7Zyhn.BTqMpnuHF7EGSLOUK7v2AuY/LP77w2.FzN9qk/JxD/Qn/q', 'Admin'),
(3, 'user', '91234567', 'user@mail.com', '$2y$10$knyZiGHcNQVmFHk35pv6J.Sjt8WpnXwnFD5dGe.V1UBk6Q5aTGkQa', 'User');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `check_ins`
--
ALTER TABLE `check_ins`
  ADD PRIMARY KEY (`CheckInID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `LocationID` (`LocationID`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`LocationID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `check_ins`
--
ALTER TABLE `check_ins`
  MODIFY `CheckInID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `LocationID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
