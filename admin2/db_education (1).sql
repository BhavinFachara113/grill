-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 20, 2021 at 07:52 AM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_education`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin_login`
--

CREATE TABLE `tbl_admin_login` (
  `login_name` varchar(80) NOT NULL,
  `login_password` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_admin_login`
--

INSERT INTO `tbl_admin_login` (`login_name`, `login_password`) VALUES
('admin@gmail.com', 12345);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_contact`
--

CREATE TABLE `tbl_contact` (
  `con_id` int(11) NOT NULL,
  `con_name` varchar(80) NOT NULL,
  `con_email` varchar(80) NOT NULL,
  `con_phone` varchar(10) NOT NULL,
  `con_subject` varchar(200) NOT NULL,
  `con_message` text NOT NULL,
  `con_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_contact`
--

INSERT INTO `tbl_contact` (`con_id`, `con_name`, `con_email`, `con_phone`, `con_subject`, `con_message`, `con_status`) VALUES
(1, 'A', 'pajsh', '798966446', 'pin', 'jhk\r\n', 1),
(2, 'hiii', 'asdfghjkl', '789456123', 'pajisnih', 'hoihjlj', 1),
(3, 'parshwa', 'parshwashah54@gmail.com', '7990684581', 'doubt', 'hiiii call me', 1),
(4, 'parshwa', 'parshwashah54@gmail.com', '7990684581', 'doubt', 'hiiii call me', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_course`
--

CREATE TABLE `tbl_course` (
  `sub_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `course_name` varchar(40) NOT NULL,
  `course_detail` varchar(40) NOT NULL,
  `course_file` varchar(40) NOT NULL,
  `course_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_course`
--

INSERT INTO `tbl_course` (`sub_id`, `course_id`, `course_name`, `course_detail`, `course_file`, `course_status`) VALUES
(4, 1, 'C', 'Basic Lang', 'upload/mi.png', 1),
(6, 2, 'Advance C', 'Advance level of C', 'upload/c-programming-course.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_course_category`
--

CREATE TABLE `tbl_course_category` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(40) NOT NULL,
  `course_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_course_category`
--

INSERT INTO `tbl_course_category` (`course_id`, `course_name`, `course_status`) VALUES
(1, 'Computer Engineering', 0),
(2, 'Civil Engineering', 1),
(3, 'Mechanical Engineering', 1),
(4, 'IT', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feed_ID` int(11) NOT NULL,
  `feed_name` varchar(30) NOT NULL,
  `feed_email` varchar(30) NOT NULL,
  `feed_phone` varchar(10) NOT NULL,
  `feed_feedback` text NOT NULL,
  `feed_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`feed_ID`, `feed_name`, `feed_email`, `feed_phone`, `feed_feedback`, `feed_status`) VALUES
(1, 'parshwa', 'parshwashah54@gmail.com', '7990684581', 'hiiiiiiii', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_registration`
--

CREATE TABLE `tbl_registration` (
  `reg_ID` int(11) NOT NULL,
  `reg_name` varchar(40) NOT NULL,
  `reg_standard` int(11) NOT NULL,
  `reg_email` varchar(80) NOT NULL,
  `reg_password` varchar(80) NOT NULL,
  `reg_phone` varchar(10) NOT NULL,
  `reg_address` text NOT NULL,
  `reg_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_registration`
--

INSERT INTO `tbl_registration` (`reg_ID`, `reg_name`, `reg_standard`, `reg_email`, `reg_password`, `reg_phone`, `reg_address`, `reg_status`) VALUES
(1, 'parshwa', 11, 'parshwashah54@gmail.com', '123456', '7990684581', 'abcdefg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `tbl_course`
--
ALTER TABLE `tbl_course`
  ADD PRIMARY KEY (`sub_id`);

--
-- Indexes for table `tbl_course_category`
--
ALTER TABLE `tbl_course_category`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feed_ID`);

--
-- Indexes for table `tbl_registration`
--
ALTER TABLE `tbl_registration`
  ADD PRIMARY KEY (`reg_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_contact`
--
ALTER TABLE `tbl_contact`
  MODIFY `con_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_course`
--
ALTER TABLE `tbl_course`
  MODIFY `sub_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_course_category`
--
ALTER TABLE `tbl_course_category`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feed_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_registration`
--
ALTER TABLE `tbl_registration`
  MODIFY `reg_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
