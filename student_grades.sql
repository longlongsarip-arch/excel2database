-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 11:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `balagbag`
--

-- --------------------------------------------------------

--
-- Table structure for table `student_grades`
--

CREATE TABLE `student_grades` (
  `LRN` varchar(255) NOT NULL,
  `LN` varchar(255) DEFAULT NULL,
  `FN` varchar(255) DEFAULT NULL,
  `MD` varchar(255) DEFAULT NULL,
  `BIRTH_DATE` varchar(255) DEFAULT NULL,
  `OC` varchar(255) DEFAULT NULL,
  `OC1` varchar(255) DEFAULT NULL,
  `OC_AVE` varchar(255) DEFAULT NULL,
  `OC_RE` varchar(255) DEFAULT NULL,
  `KOM` varchar(255) DEFAULT NULL,
  `KOM1` varchar(255) DEFAULT NULL,
  `KOM_AVE` varchar(255) DEFAULT NULL,
  `KOM_RE` varchar(255) DEFAULT NULL,
  `21ST` varchar(255) DEFAULT NULL,
  `21ST1` varchar(255) DEFAULT NULL,
  `21ST_AVE` varchar(255) DEFAULT NULL,
  `21ST_RE` varchar(255) DEFAULT NULL,
  `GM` varchar(255) DEFAULT NULL,
  `GM1` varchar(255) DEFAULT NULL,
  `GM_AVE` varchar(255) DEFAULT NULL,
  `GM_RE` varchar(255) DEFAULT NULL,
  `ELS` varchar(255) DEFAULT NULL,
  `ELS1` varchar(255) DEFAULT NULL,
  `ELS_AVE` varchar(255) DEFAULT NULL,
  `ELS_RE` varchar(255) DEFAULT NULL,
  `PE1` varchar(255) DEFAULT NULL,
  `PE11` varchar(255) DEFAULT NULL,
  `PE_AVE` varchar(255) DEFAULT NULL,
  `PE_RE` varchar(255) DEFAULT NULL,
  `INTRO` varchar(255) DEFAULT NULL,
  `INTRO1` varchar(255) DEFAULT NULL,
  `INTRO_AVE` varchar(255) DEFAULT NULL,
  `INTRO_RE` varchar(255) DEFAULT NULL,
  `PR` varchar(255) DEFAULT NULL,
  `PR1` varchar(255) DEFAULT NULL,
  `PR_AVE` varchar(255) DEFAULT NULL,
  `PR_RE` varchar(255) DEFAULT NULL,
  `COM` varchar(255) DEFAULT NULL,
  `COM1` varchar(255) DEFAULT NULL,
  `COM_AVE` varchar(255) DEFAULT NULL,
  `COM_RE` varchar(255) DEFAULT NULL,
  `SECTION` varchar(100) DEFAULT NULL,
  `GRADE` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_grades`
--
  