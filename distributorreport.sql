-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 10, 2025 at 08:54 PM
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
-- Database: `distributorreport`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_table`
--

CREATE TABLE `admin_table` (
  `Admin_ID` int(11) NOT NULL,
  `User_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_table`
--

INSERT INTO `admin_table` (`Admin_ID`, `User_ID`) VALUES
(1, 10);

-- --------------------------------------------------------

--
-- Table structure for table `distributor_product_table`
--

CREATE TABLE `distributor_product_table` (
  `Distributor_ID` int(11) NOT NULL,
  `Product_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `distributor_table`
--

CREATE TABLE `distributor_table` (
  `Distributor_ID` int(11) NOT NULL,
  `User_ID` int(11) NOT NULL,
  `Contact_Number` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `distributor_table`
--

INSERT INTO `distributor_table` (`Distributor_ID`, `User_ID`, `Contact_Number`) VALUES
(4, 11, ''),
(5, 13, ''),
(6, 14, '');

-- --------------------------------------------------------

--
-- Table structure for table `product_table`
--

CREATE TABLE `product_table` (
  `Product_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Price` decimal(11,0) NOT NULL,
  `Stock_Level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_table`
--

INSERT INTO `product_table` (`Product_ID`, `Name`, `Category`, `Price`, `Stock_Level`) VALUES
(7, 'Pascoy', 'Tissue', 15000, 12),
(8, 'Montiss', 'Tissue', 10000, 53),
(9, 'Paseo', 'Tissue', 20000, 78);

-- --------------------------------------------------------

--
-- Table structure for table `salesdata_table`
--

CREATE TABLE `salesdata_table` (
  `Sales_ID` int(11) NOT NULL,
  `Distributor_ID` int(11) NOT NULL,
  `Product_ID` int(11) NOT NULL,
  `Manager_ID` int(11) DEFAULT NULL,
  `Quantity` int(11) NOT NULL,
  `Sales_Date` date NOT NULL,
  `Status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salesdata_table`
--

INSERT INTO `salesdata_table` (`Sales_ID`, `Distributor_ID`, `Product_ID`, `Manager_ID`, `Quantity`, `Sales_Date`, `Status`) VALUES
(12, 4, 8, NULL, 10, '2025-07-04', 'Approved'),
(13, 4, 9, NULL, 5, '2025-07-08', 'Approved'),
(15, 5, 7, NULL, 10, '2025-06-12', 'Approved'),
(16, 5, 9, NULL, 10, '2025-06-17', 'Approved'),
(17, 6, 8, NULL, 15, '2025-06-28', 'Approved'),
(18, 6, 7, NULL, 10, '2025-07-05', 'Approved'),
(19, 6, 9, NULL, 50, '2025-07-06', 'Approved'),
(20, 6, 7, NULL, 60, '2025-07-09', 'Approved'),
(21, 6, 7, NULL, 6, '2025-07-10', 'Approved'),
(23, 4, 9, NULL, 12, '2025-07-10', 'Approved'),
(24, 5, 9, NULL, 10, '2025-07-12', 'Approved'),
(25, 4, 8, NULL, 12, '2025-07-12', 'Rejected');

-- --------------------------------------------------------

--
-- Table structure for table `salesmanager_table`
--

CREATE TABLE `salesmanager_table` (
  `Manager_ID` int(11) NOT NULL,
  `User_ID` int(11) NOT NULL,
  `Distributor_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salesmanager_table`
--

INSERT INTO `salesmanager_table` (`Manager_ID`, `User_ID`, `Distributor_ID`) VALUES
(3, 12, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users_table`
--

CREATE TABLE `users_table` (
  `User_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_table`
--

INSERT INTO `users_table` (`User_ID`, `Name`, `Email`, `Username`, `Password`, `Role`) VALUES
(10, 'admin1', 'admin1@gmail.com', 'admin1', '$2y$10$Rq0UUyIUBRC2u3xVGd4ljeKlHLFr2phJiXFKlsYZUj6gFXPZ.WYL6', 'Admin'),
(11, 'distributor1', 'distri1@gmail.com', 'distributor1', '$2y$10$wTU0KetwHpJYROZ2WoV8tOUWOGvuu2a0Yf1xqoQ/dFSoQ95SccxTm', 'Distributor'),
(12, 'manager1', 'manager1@gmail.com', 'manager1', '$2y$10$zDQlINhWXSILjQmbSr9VReNPCWsZQ8MrOAgCRgAGxoVGuzXyFx9T2', 'Sales Manager'),
(13, 'distributor2', 'distributor2@gmail.com', 'distributor2', '$2y$10$7bvn//c4J22VqeuealkLYOoNF4LsqTtg89OI7KDMibB1V52RfT.Ze', 'Distributor'),
(14, 'distributor3', 'distributor3@gmail.com', 'distributor3', '$2y$10$IGYeW78kMJFVZYfcqYbHouPlpcw0jP6nvFdjSgz.BMXwocpHE6Pka', 'Distributor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_table`
--
ALTER TABLE `admin_table`
  ADD PRIMARY KEY (`Admin_ID`),
  ADD KEY `User_ID` (`User_ID`);

--
-- Indexes for table `distributor_product_table`
--
ALTER TABLE `distributor_product_table`
  ADD PRIMARY KEY (`Distributor_ID`,`Product_ID`),
  ADD KEY `Product_ID` (`Product_ID`);

--
-- Indexes for table `distributor_table`
--
ALTER TABLE `distributor_table`
  ADD PRIMARY KEY (`Distributor_ID`),
  ADD KEY `User_ID` (`User_ID`);

--
-- Indexes for table `product_table`
--
ALTER TABLE `product_table`
  ADD PRIMARY KEY (`Product_ID`);

--
-- Indexes for table `salesdata_table`
--
ALTER TABLE `salesdata_table`
  ADD PRIMARY KEY (`Sales_ID`),
  ADD KEY `Distributor_ID` (`Distributor_ID`),
  ADD KEY `Product_ID` (`Product_ID`),
  ADD KEY `Manager_ID` (`Manager_ID`);

--
-- Indexes for table `salesmanager_table`
--
ALTER TABLE `salesmanager_table`
  ADD PRIMARY KEY (`Manager_ID`),
  ADD KEY `User_ID` (`User_ID`),
  ADD KEY `Distributor_ID` (`Distributor_ID`);

--
-- Indexes for table `users_table`
--
ALTER TABLE `users_table`
  ADD PRIMARY KEY (`User_ID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_table`
--
ALTER TABLE `admin_table`
  MODIFY `Admin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `distributor_table`
--
ALTER TABLE `distributor_table`
  MODIFY `Distributor_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_table`
--
ALTER TABLE `product_table`
  MODIFY `Product_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `salesdata_table`
--
ALTER TABLE `salesdata_table`
  MODIFY `Sales_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `salesmanager_table`
--
ALTER TABLE `salesmanager_table`
  MODIFY `Manager_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users_table`
--
ALTER TABLE `users_table`
  MODIFY `User_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_table`
--
ALTER TABLE `admin_table`
  ADD CONSTRAINT `admin_table_ibfk_1` FOREIGN KEY (`User_ID`) REFERENCES `users_table` (`User_ID`);

--
-- Constraints for table `distributor_product_table`
--
ALTER TABLE `distributor_product_table`
  ADD CONSTRAINT `distributor_product_table_ibfk_1` FOREIGN KEY (`Distributor_ID`) REFERENCES `distributor_table` (`Distributor_ID`),
  ADD CONSTRAINT `distributor_product_table_ibfk_2` FOREIGN KEY (`Product_ID`) REFERENCES `product_table` (`Product_ID`);

--
-- Constraints for table `distributor_table`
--
ALTER TABLE `distributor_table`
  ADD CONSTRAINT `distributor_table_ibfk_1` FOREIGN KEY (`User_ID`) REFERENCES `users_table` (`User_ID`);

--
-- Constraints for table `salesdata_table`
--
ALTER TABLE `salesdata_table`
  ADD CONSTRAINT `salesdata_table_ibfk_1` FOREIGN KEY (`Distributor_ID`) REFERENCES `distributor_table` (`Distributor_ID`),
  ADD CONSTRAINT `salesdata_table_ibfk_2` FOREIGN KEY (`Product_ID`) REFERENCES `product_table` (`Product_ID`),
  ADD CONSTRAINT `salesdata_table_ibfk_3` FOREIGN KEY (`Manager_ID`) REFERENCES `salesmanager_table` (`Manager_ID`);

--
-- Constraints for table `salesmanager_table`
--
ALTER TABLE `salesmanager_table`
  ADD CONSTRAINT `salesmanager_table_ibfk_1` FOREIGN KEY (`User_ID`) REFERENCES `users_table` (`User_ID`),
  ADD CONSTRAINT `salesmanager_table_ibfk_2` FOREIGN KEY (`Distributor_ID`) REFERENCES `distributor_table` (`Distributor_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
