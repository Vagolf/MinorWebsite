-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2026 at 04:40 AM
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
-- Database: `datawebsite`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id`, `email`, `username`, `password`) VALUES
(1, 'admin@example.com', 'admin01', 'password123'),
(2, 'user01@example.com', 'somchai_test', 'test456');

-- --------------------------------------------------------

--
-- Table structure for table `employee_info`
--

CREATE TABLE `employee_info` (
  `emp_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `line_id` varchar(50) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `profile_img` varchar(255) DEFAULT NULL,
  `work_status` enum('ว่าง','ไม่ว่าง') DEFAULT 'ว่าง',
  `activity_status` enum('ทำงาน','OT','หยุด','ลา') DEFAULT NULL,
  `created_at` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_info`
--

INSERT INTO `employee_info` (`emp_id`, `full_name`, `line_id`, `phone_number`, `profile_img`, `work_status`, `activity_status`, `created_at`) VALUES
('EMP001', 'นายสมชาย ใจดี', 'somchai_line', '081-234-5678', NULL, '', 'หยุด', '2026-01-06'),
('EMP002', 'นางสาวสมศรี มีสุข', 'somsri_ch', '089-876-5432', NULL, 'ว่าง', '', '2026-01-06'),
('EMP003', 'นายมานะ ขยันเรียน', 'mana_k', '085-555-4444', NULL, 'ว่าง', 'OT', '2026-01-06'),
('EMP0076', '...', '.....', '081-234-5678', 'EMP0076.png', 'ว่าง', '', '2026-01-06');

-- --------------------------------------------------------

--
-- Table structure for table `employee_schedule`
--

CREATE TABLE `employee_schedule` (
  `id` int(11) NOT NULL,
  `emp_id` varchar(50) DEFAULT NULL,
  `work_date` date DEFAULT NULL,
  `status_to_update` enum('ทำงาน','หยุด','ลา','OT') DEFAULT NULL,
  `shift_code` varchar(10) DEFAULT NULL,
  `job_location_link` text DEFAULT NULL,
  `job_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_schedule`
--

INSERT INTO `employee_schedule` (`id`, `emp_id`, `work_date`, `status_to_update`, `shift_code`, `job_location_link`, `job_name`) VALUES
(1, 'EMP001', '2026-01-07', 'หยุด', NULL, NULL, NULL),
(2, 'EMP001', '2026-01-07', 'หยุด', NULL, NULL, NULL),
(3, 'EMP001', '2026-01-06', 'หยุด', NULL, NULL, NULL),
(4, 'EMP003', '2026-01-06', 'OT', NULL, NULL, NULL),
(6, 'EMP002', '2026-01-06', '', NULL, NULL, NULL),
(7, 'EMP003', '2026-01-14', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `shift_settings`
--

CREATE TABLE `shift_settings` (
  `shift_code` varchar(10) NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `color_code` varchar(7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shift_settings`
--

INSERT INTO `shift_settings` (`shift_code`, `start_time`, `end_time`, `color_code`) VALUES
('H', NULL, NULL, '#8ea9db'),
('M1', '07:00:00', '16:00:00', '#ffffff'),
('M2', '07:30:00', '16:30:00', '#ffffff'),
('M3', '08:30:00', '17:30:00', '#ffffff'),
('M4', '11:00:00', '20:00:00', '#ffffff'),
('M5', '15:00:00', '24:00:00', '#ffffff'),
('OT1', '07:00:00', '17:00:00', '#c1f0c1'),
('P', NULL, NULL, '#ffccff'),
('V', NULL, NULL, '#ffc000');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_info`
--
ALTER TABLE `employee_info`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `employee_schedule`
--
ALTER TABLE `employee_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `emp_id` (`emp_id`);

--
-- Indexes for table `shift_settings`
--
ALTER TABLE `shift_settings`
  ADD PRIMARY KEY (`shift_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `employee_schedule`
--
ALTER TABLE `employee_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employee_schedule`
--
ALTER TABLE `employee_schedule`
  ADD CONSTRAINT `employee_schedule_ibfk_1` FOREIGN KEY (`emp_id`) REFERENCES `employee_info` (`emp_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
