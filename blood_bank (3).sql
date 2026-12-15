-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 23, 2026 at 07:44 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood_bank`
--

-- --------------------------------------------------------

--
-- Table structure for table `blood_inventory`
--

CREATE TABLE `blood_inventory` (
  `id` int(11) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `units_available` int(11) NOT NULL DEFAULT 0,
  `last_updated` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_inventory`
--

INSERT INTO `blood_inventory` (`id`, `branch_id`, `blood_group`, `units_available`, `last_updated`) VALUES
(1, 1, 'A+', 5, '2026-05-15 07:30:39'),
(2, 1, 'A-', 2, '2026-05-15 07:30:39'),
(3, 1, 'B+', 3, '2026-05-15 07:30:39'),
(4, 1, 'B-', 1, '2026-05-15 07:30:39'),
(5, 1, 'O+', 4, '2026-05-15 07:30:39'),
(6, 1, 'O-', 0, '2026-05-15 07:30:39'),
(7, 1, 'AB+', 2, '2026-05-15 07:30:39'),
(8, 1, 'AB-', 1, '2026-05-15 07:30:39'),
(9, 2, 'A+', 3, '2026-05-15 07:30:39'),
(10, 2, 'O+', 5, '2026-05-15 07:30:39'),
(11, 2, 'B+', 2, '2026-05-15 07:30:39'),
(12, 2, 'AB+', 1, '2026-05-15 07:30:39'),
(13, 7, 'B+', 4, '2026-05-15 07:30:39'),
(14, 7, 'O+', 2, '2026-05-15 07:30:39'),
(15, 3, 'AB+', 3, '2026-05-15 07:30:39'),
(16, 3, 'A-', 1, '2026-05-15 07:30:39'),
(17, 4, 'A+', 2, '2026-05-15 07:30:39'),
(18, 4, 'B-', 0, '2026-05-15 07:30:39'),
(19, 5, 'B-', 1, '2026-05-15 07:30:39'),
(20, 6, 'O-', 2, '2026-05-15 07:30:39');

-- --------------------------------------------------------

--
-- Table structure for table `branch`
--

CREATE TABLE `branch` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branch`
--

INSERT INTO `branch` (`id`, `name`, `location`, `phone`) VALUES
(1, 'Dhanmondi Branch', 'Dhanmondi, Dhaka', '02-9612345'),
(2, 'Gulshan Branch', 'Gulshan, Dhaka', '02-9856321'),
(3, 'Mohakhali Branch', 'Mohakhali, Dhaka', '02-8836541'),
(4, 'Uttara Branch', 'Uttara, Dhaka', '02-8954123'),
(5, 'Mirpur Branch', 'Mirpur, Dhaka', '02-8012345'),
(6, 'Bashundhara Branch', 'Bashundhara, Dhaka', '02-8456321'),
(7, 'Chattogram Branch', 'Chattogram', '031-654321');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `request_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `patient_name` varchar(100) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `units` int(11) NOT NULL,
  `donation_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `donor_id`, `request_id`, `branch_id`, `patient_name`, `blood_group`, `units`, `donation_date`) VALUES
(1, 1, 1, 1, 'Abul Kashem', 'A+', 2, '2026-03-01'),
(2, 2, 3, 7, 'Sohel Rana', 'B+', 1, '2026-01-15'),
(3, 3, 9, 2, 'Rubel Hossain', 'O+', 2, '2025-12-20'),
(4, 4, 4, 3, 'Laila Hossain', 'AB+', 2, '2026-02-10'),
(5, 6, 12, 4, 'Poly Begum', 'B-', 1, '2026-04-01'),
(6, 7, 2, 2, 'Moriam Begum', 'O+', 3, '2025-11-05'),
(7, 8, 8, 1, 'Tania Islam', 'A+', 2, '2026-05-01'),
(8, 10, 10, 7, 'Nasrin Akter', 'B+', 1, '2026-03-18'),
(9, 11, 11, 6, 'Kamrul Hassan', 'AB-', 2, '2025-10-10'),
(10, 12, 1, 5, 'Abul Kashem', 'A+', 1, '2026-01-01'),
(11, 14, 7, 4, 'Jahangir Alam', 'B-', 2, '2026-02-28'),
(12, 15, 6, 3, 'Shamima Akter', 'A-', 1, '2025-09-15'),
(13, 12, 8, 1, 'Tania Islam', 'A+', 1, '2026-05-07'),
(14, 16, 1, 4, 'Abul Kashem', 'A+', 2, '2026-05-12');

-- --------------------------------------------------------

--
-- Table structure for table `donor`
--

CREATE TABLE `donor` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Age` int(11) NOT NULL,
  `Blood_Group` varchar(5) NOT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Last_Donation_Date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donor`
--

INSERT INTO `donor` (`id`, `Name`, `Age`, `Blood_Group`, `Phone`, `Address`, `Last_Donation_Date`) VALUES
(1, 'Rahim Uddin', 25, 'A+', '01711111111', 'Dhaka', '2026-03-01'),
(2, 'Sumaiya Akter', 22, 'B+', '01722222222', 'Chittagong', '2026-01-15'),
(3, 'Karim Hossain', 30, 'O+', '01733333333', 'Sylhet', '2025-12-20'),
(4, 'Nusrat Jahan', 27, 'AB+', '01744444444', 'Dhaka', '2026-02-10'),
(5, 'Tariq Islam', 35, 'A-', '01755555555', 'Rajshahi', NULL),
(6, 'Fatema Begum', 28, 'B-', '01766666666', 'Dhaka', '2026-04-01'),
(7, 'Imran Khan', 24, 'O+', '01777777777', 'Khulna', '2025-11-05'),
(8, 'Shakila Parvin', 32, 'A+', '01788888888', 'Dhaka', '2026-05-01'),
(9, 'Nahid Hassan', 29, 'O-', '01799999999', 'Barisal', NULL),
(10, 'Riya Chowdhury', 23, 'B+', '01811111111', 'Chittagong', '2026-03-18'),
(11, 'Arif Hossain', 31, 'AB-', '01822222222', 'Dhaka', '2025-10-10'),
(12, 'Mitu Begum', 26, 'A+', '01833333333', 'Mymensingh', '2026-05-07'),
(13, 'Shahin Alam', 33, 'O+', '01844444444', 'Rangpur', NULL),
(14, 'Laila Khanam', 21, 'B-', '01855555555', 'Dhaka', '2026-02-28'),
(15, 'Jashim Uddin', 40, 'A-', '01866666666', 'Comilla', '2025-09-15'),
(16, 'Arifa Tur Rahman', 37, 'A+', '018945678435', 'Uttara, Dhaka', '2026-05-12');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `Patient_Name` varchar(100) NOT NULL,
  `Blood_Group` varchar(5) NOT NULL,
  `Units` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `Contact` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `Patient_Name`, `Blood_Group`, `Units`, `branch_id`, `Contact`) VALUES
(1, 'Abul Kashem', 'A+', 2, 1, '01911111111'),
(2, 'Moriam Begum', 'O+', 3, 2, '01922222222'),
(3, 'Sohel Rana', 'B+', 1, 7, '01933333333'),
(4, 'Laila Hossain', 'AB+', 2, 3, '01944444444'),
(5, 'Rafiq Mia', 'O-', 4, 4, '01955555555'),
(6, 'Shamima Akter', 'A-', 1, 6, '01966666666'),
(7, 'Jahangir Alam', 'B-', 2, 5, '01977777777'),
(8, 'Tania Islam', 'A+', 3, 1, '01988888888'),
(9, 'Rubel Hossain', 'O+', 2, 2, '01911122233'),
(10, 'Nasrin Akter', 'B+', 1, 7, '01922233344'),
(11, 'Kamrul Hassan', 'AB-', 2, 3, '01933344455'),
(12, 'Poly Begum', 'A-', 3, 4, '01944455566'),
(13, 'Mizan Rahman', 'O-', 1, 6, '01955566677');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branch_blood` (`branch_id`,`blood_group`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donor_id` (`donor_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `donor`
--
ALTER TABLE `donor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `branch`
--
ALTER TABLE `branch`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `donor`
--
ALTER TABLE `donor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branch` (`id`);

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donor` (`id`),
  ADD CONSTRAINT `donations_ibfk_2` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`),
  ADD CONSTRAINT `donations_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branch` (`id`);

--
-- Constraints for table `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branch` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
