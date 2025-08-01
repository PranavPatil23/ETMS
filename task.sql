-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 01, 2025 at 02:14 PM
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
-- Database: `task`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_info`
--

CREATE TABLE `attendance_info` (
  `aten_id` int(20) NOT NULL,
  `atn_user_id` int(20) NOT NULL,
  `in_time` datetime DEFAULT NULL,
  `out_time` datetime DEFAULT NULL,
  `total_duration` varchar(100) DEFAULT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_info`
--

INSERT INTO `attendance_info` (`aten_id`, `atn_user_id`, `in_time`, `out_time`, `total_duration`, `status`) VALUES
(1, 1, '2024-07-26 20:01:51', '2024-07-26 20:01:56', '00:00:05', 'complete'),
(2, 1, '2024-07-27 10:41:55', '2024-07-27 10:41:57', '00:00:02', 'complete'),
(3, 1, '2024-07-27 10:42:00', '2024-07-27 10:42:09', '00:00:09', 'complete'),
(4, 1, '2024-07-29 12:44:55', '2024-07-29 12:44:57', '00:00:02', 'complete'),
(6, 1, '2024-08-02 12:59:41', '2024-08-02 12:59:45', '00:00:04', 'complete'),
(7, 1, '2024-08-02 12:59:48', '2024-08-02 12:59:49', '00:00:01', 'complete'),
(8, 18, '2024-08-03 17:04:35', '2024-08-03 17:04:44', '00:00:09', 'complete'),
(9, 18, '2024-08-03 17:10:09', '2024-08-03 17:10:39', '00:00:30', 'complete'),
(10, 1, '2024-08-03 18:52:25', '2024-08-03 18:52:35', '00:00:10', 'complete'),
(11, 1, '2024-10-15 22:41:56', '2024-10-15 22:42:06', '00:00:10', 'complete'),
(12, 1, '2024-10-16 00:35:56', '2024-10-16 00:37:01', '00:01:05', 'complete'),
(13, 18, '2024-10-20 11:47:44', '2024-10-20 11:49:14', '00:01:30', 'complete'),
(14, 18, '2024-10-20 14:35:22', '2024-10-20 14:35:25', '00:00:03', 'complete'),
(15, 18, '2024-10-27 15:41:48', '2024-10-27 15:42:05', '00:00:17', 'complete'),
(16, 18, '2024-10-27 15:42:08', '2024-10-27 15:42:20', '00:00:12', 'complete'),
(17, 1, '2024-10-28 12:49:32', '2024-10-28 12:57:00', '00:07:28', 'complete'),
(18, 18, '2024-10-29 12:14:08', '2024-10-29 12:16:10', '00:02:02', 'complete'),
(19, 1, '2024-11-19 19:22:46', '2024-11-19 19:39:45', '00:16:59', 'complete'),
(20, 2, '2024-11-27 12:49:07', '2024-11-27 12:49:09', '00:00:02', 'complete'),
(22, 1, '2025-05-29 18:54:22', '2025-05-29 18:54:24', '00:00:02', 'complete'),
(23, 1, '2025-08-01 17:08:03', '2025-08-01 17:08:09', '00:00:06', 'complete'),
(24, 1, '2025-08-01 17:13:28', '2025-08-01 17:13:32', '00:00:04', 'complete');

-- --------------------------------------------------------

--
-- Table structure for table `task_info`
--

CREATE TABLE `task_info` (
  `task_id` int(50) NOT NULL,
  `t_title` varchar(150) NOT NULL,
  `t_description` text DEFAULT NULL,
  `t_start_time` date DEFAULT NULL,
  `t_end_time` date DEFAULT NULL,
  `t_user_id` int(50) NOT NULL,
  `status` varchar(100) NOT NULL COMMENT '0=incomplete,1=in progress,2=complete'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_info`
--

INSERT INTO `task_info` (`task_id`, `t_title`, `t_description`, `t_start_time`, `t_end_time`, `t_user_id`, `status`) VALUES
(1, 'Frontend for medical website', 'Do the task using bootstrap ', '2024-07-23', '2024-07-30', 2, 'Inprogress'),
(6, 'Frontend for medical website', 'Do the task using bootstrap ', '2024-07-23', '2024-07-30', 18, 'complete'),
(7, 'sdcaz', 'dcdscdds', '2024-07-29', '2024-07-31', 18, 'Incomplete'),
(8, 'task1.1', 'Avengers Assembel', '2024-07-23', '2024-07-30', 2, 'Incomplete'),
(9, 'task1.1', 'Avengers Assembel', '2024-07-23', '2024-07-30', 2, 'complete'),
(10, 'Create a navbar and side bar for website', 'make navbar transperant and side bar also', '2024-10-16', '2024-10-25', 19, 'incomplete'),
(11, 'october_task', 'do check the ETMS project', '2024-10-27', '2024-10-31', 18, 'Inprogress');

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `user_id` int(10) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_role` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`user_id`, `fullname`, `username`, `email`, `position`, `password`, `user_role`) VALUES
(1, 'Admin', 'admin', 'admin@gmail.com', 'Manager', '0192023a7bbd73250516f069df18b500', 1),
(2, 'Employee', 'emp', 'emp@gmail.com', 'web devloper', '0314ee502c6f4e284128ad14e84e37d5', 2),
(3, 'Pranav Patil', 'pranav', 'pranavmpatil2002@gmail.com', 'HR', '52f8ad6be8fc80fbdde322b6ad053d05', 2),
(5, 'sumit Koulapure', 'sumit09', 'sumit@gmail.com', 'devop', 'f9598c2dd34ad2c3f75c05278b6f442f', 2),
(7, 'dhanesh', 'dhanesh', 'dhanesh@gmail.com', 'SAP', 'cac4492b2eb76582dfb38a729852cea2', 2),
(17, 'sawant2', 'sawant', 'sawant@gmail.com', 'web devloper', '0df899f331c7dcc3834c354b51fc9a66', 2),
(19, 'Nilesh', 'Patil', 'nilesh@gmail.com', 'devloper', 'dd0ff90ea41e1e7cd9a0db2565274c4a', 2),
(20, 'shinchan', 'shin', 'shinchan@gmail.com', 'Manager', '7c9515c20d806973c6b7431bc8ffe070', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_info`
--
ALTER TABLE `attendance_info`
  ADD PRIMARY KEY (`aten_id`);

--
-- Indexes for table `task_info`
--
ALTER TABLE `task_info`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_info`
--
ALTER TABLE `attendance_info`
  MODIFY `aten_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `task_info`
--
ALTER TABLE `task_info`
  MODIFY `task_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `tb_admin`
--
ALTER TABLE `tb_admin`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
