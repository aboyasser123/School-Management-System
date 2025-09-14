-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: 14 سبتمبر 2025 الساعة 09:30
-- إصدار الخادم: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbin_connect`
--

-- --------------------------------------------------------

--
-- بنية الجدول `attendance`
--

DROP TABLE IF EXISTS `attendance`;
CREATE TABLE IF NOT EXISTS `attendance` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `studentId` int NOT NULL,
  `classId` int NOT NULL,
  `attendanceDate` date NOT NULL,
  `status` enum('حاضر','غائب') NOT NULL DEFAULT 'حاضر',
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- إرجاع أو استيراد بيانات الجدول `attendance`
--

INSERT INTO `attendance` (`Id`, `studentId`, `classId`, `attendanceDate`, `status`) VALUES
(1, 15, 1, '2025-07-27', 'حاضر'),
(2, 33, 1, '2025-07-27', 'حاضر'),
(3, 32, 3, '2025-07-27', 'غائب');

-- --------------------------------------------------------

--
-- بنية الجدول `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `className` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `classes`
--

INSERT INTO `classes` (`Id`, `className`) VALUES
(1, 'الاول'),
(2, 'الثاني'),
(3, 'الثالث'),
(4, 'الرابع'),
(5, 'الخامس'),
(6, 'السادس'),
(7, 'السابع'),
(8, 'الثامن'),
(9, 'التاسع'),
(10, 'العاشر');

-- --------------------------------------------------------

--
-- بنية الجدول `grades`
--

DROP TABLE IF EXISTS `grades`;
CREATE TABLE IF NOT EXISTS `grades` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `classId` int DEFAULT NULL,
  `studentId` int DEFAULT NULL,
  `subjectId` int DEFAULT NULL,
  `graed` int DEFAULT NULL,
  `examDate` date DEFAULT NULL,
  PRIMARY KEY (`Id`),
  KEY `classId` (`classId`),
  KEY `studentId` (`studentId`),
  KEY `subjectId` (`subjectId`)
) ENGINE=MyISAM AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `grades`
--

INSERT INTO `grades` (`Id`, `classId`, `studentId`, `subjectId`, `graed`, `examDate`) VALUES
(22, 3, 32, 5, 90, '2025-07-27'),
(21, 3, 32, 6, 80, '2025-07-27'),
(20, 1, 33, 5, 55, '2025-07-27'),
(19, 1, 15, 5, 3, '2025-07-27'),
(23, 1, 15, 6, 3, '2025-07-27'),
(24, 1, 33, 6, 3, '2025-07-27'),
(25, 9, 34, 8, 45, '2025-07-07'),
(26, 9, 34, 8, 99, '2025-07-29'),
(27, 1, 15, 9, 50, '2025-07-29'),
(28, 1, 33, 9, 99, '2025-07-29'),
(29, 2, 1, 9, 30, '2025-07-29'),
(30, 2, 2, 9, 3, '2025-07-29'),
(31, 2, 7, 9, 3, '2025-07-29'),
(32, 2, 10, 9, 4, '2025-07-29'),
(33, 2, 11, 9, 76, '2025-07-29'),
(34, 2, 12, 9, 79, '2025-07-29'),
(35, 2, 16, 9, 65, '2025-07-29'),
(36, 2, 26, 9, 45, '2025-07-29'),
(37, 2, 27, 9, 54, '2025-07-29'),
(38, 2, 31, 9, 34, '2025-07-29'),
(39, 2, 34, 9, 23, '2025-07-29'),
(40, 2, 43, 9, 32, '2025-07-29'),
(41, 2, 44, 9, 32, '2025-07-29'),
(42, 2, 54, 9, 32, '2025-07-29'),
(43, 2, 57, 9, 65, '2025-07-29'),
(44, 2, 59, 9, 98, '2025-07-29'),
(45, 2, 60, 9, 67, '2025-07-29'),
(46, 2, 65, 9, 76, '2025-07-29'),
(47, 2, 66, 9, 98, '2025-07-29'),
(48, 2, 67, 9, 77, '2025-07-29'),
(49, 2, 73, 9, 67, '2025-07-29'),
(50, 2, 77, 9, 67, '2025-07-29'),
(51, 2, 85, 9, 99, '2025-07-29'),
(52, 2, 90, 9, 76, '2025-07-29'),
(53, 2, 93, 9, 77, '2025-07-29'),
(54, 2, 98, 9, 97, '2025-07-29'),
(55, 2, 100, 9, 98, '2025-07-29'),
(56, 1, 5, 9, 47, '2025-08-29'),
(57, 2, 1, 9, 30, '2025-08-29'),
(58, 2, 2, 9, 3, '2025-08-29'),
(59, 2, 7, 9, 3, '2025-08-29'),
(60, 2, 10, 9, 4, '2025-08-29'),
(61, 2, 11, 9, 76, '2025-08-29'),
(62, 2, 12, 9, 79, '2025-08-29'),
(63, 2, 16, 9, 5, '2025-08-29'),
(64, 2, 26, 9, 45, '2025-08-29'),
(65, 2, 27, 9, 54, '2025-08-29'),
(66, 2, 31, 9, 34, '2025-08-29'),
(67, 2, 34, 9, 23, '2025-08-29'),
(68, 2, 43, 9, 32, '2025-08-29'),
(69, 2, 44, 9, 32, '2025-08-29'),
(70, 2, 54, 9, 32, '2025-08-29'),
(71, 2, 57, 9, 65, '2025-08-29'),
(72, 2, 59, 9, 98, '2025-08-29'),
(73, 2, 60, 9, 67, '2025-08-29'),
(74, 2, 65, 9, 76, '2025-08-29'),
(75, 2, 66, 9, 98, '2025-08-29'),
(76, 2, 67, 9, 77, '2025-08-29'),
(77, 2, 73, 9, 67, '2025-08-29'),
(78, 2, 77, 9, 67, '2025-08-29'),
(79, 2, 85, 9, 99, '2025-08-29'),
(80, 2, 90, 9, 76, '2025-08-29'),
(81, 2, 93, 9, 77, '2025-08-29'),
(82, 2, 98, 9, 97, '2025-08-29'),
(83, 2, 100, 9, 98, '2025-08-29'),
(84, 3, 30, 13, 33, '2025-09-13');

-- --------------------------------------------------------

--
-- بنية الجدول `schoolprogramme`
--

DROP TABLE IF EXISTS `schoolprogramme`;
CREATE TABLE IF NOT EXISTS `schoolprogramme` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `classId` int DEFAULT NULL,
  `subjectId` int DEFAULT NULL,
  `day` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lectureOrder` int DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `period_number` int DEFAULT NULL,
  PRIMARY KEY (`Id`),
  KEY `classId` (`classId`),
  KEY `subjectId` (`subjectId`)
) ENGINE=MyISAM AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `schoolprogramme`
--

INSERT INTO `schoolprogramme` (`Id`, `classId`, `subjectId`, `day`, `lectureOrder`, `start_time`, `end_time`, `period_number`) VALUES
(45, 1, 20, '1', NULL, '20:00:00', '21:00:00', 1),
(46, 2, 20, '1', NULL, '03:33:00', '15:33:00', 2),
(44, 6, 20, NULL, NULL, NULL, NULL, NULL),
(43, 5, 20, NULL, NULL, NULL, NULL, NULL),
(39, 1, 17, NULL, NULL, NULL, NULL, NULL),
(40, 2, 17, NULL, NULL, NULL, NULL, NULL),
(41, 3, 17, NULL, NULL, NULL, NULL, NULL),
(42, 4, 17, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- بنية الجدول `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `LastName` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `BirthDate` date DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `addres` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `classId` int DEFAULT NULL,
  PRIMARY KEY (`Id`),
  UNIQUE KEY `email` (`email`),
  KEY `classId` (`classId`)
) ENGINE=InnoDB AUTO_INCREMENT=116 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `students`
--

INSERT INTO `students` (`Id`, `FirstName`, `email`, `LastName`, `BirthDate`, `phone`, `addres`, `gender`, `classId`) VALUES
(1, 'Amal', 'amal1@example.com', 'Odeh', '2007-07-08', '0591117106', 'Hama - Syria', 'انثى', 2),
(2, 'Khaled', 'khaled2@example.com', 'Hassan', '2005-07-27', '0597155340', 'Homs - Syria', 'ذكر', 2),
(3, 'Mahmoud', 'mahmoud3@example.com', 'Mahmoud', '2005-03-21', '0597819200', 'Aleppo - Syria', 'ذكر', 3),
(4, 'Sara', 'sara4@example.com', 'Khaled', '2007-02-25', '0595533369', 'Damascus - Syria', 'انثى', 4),
(5, 'Sara', 'sara5@example.com', 'Fares', '2007-11-13', '0598989969', 'Hama - Syria', 'انثى', 1),
(6, 'Reem', 'reem6@example.com', 'Hassan', '2007-03-30', '0598603382', 'Hama - Syria', 'انثى', 1),
(7, 'Leen', 'leen7@example.com', 'Hassan', '2006-08-06', '0593927008', 'Damascus - Syria', 'انثى', 2),
(8, 'Reem', 'reem8@example.com', 'Al-Hamoud', '2005-12-06', '0598717277', 'Hama - Syria', 'انثى', 5),
(9, 'Yousef', 'yousef9@example.com', 'Kassem', '2007-04-16', '0597152458', 'Latakia - Syria', 'ذكر', 3),
(10, 'Maya', 'maya10@example.com', 'Odeh', '2007-08-11', '0592825291', 'Damascus - Syria', 'انثى', 2),
(11, 'Leen', 'leen11@example.com', 'Kassem', '2005-01-15', '0592517048', 'Homs - Syria', 'انثى', 2),
(12, 'Mahmoud', 'mahmoud12@example.com', 'Hassan', '2007-07-22', '0599134049', 'Hama - Syria', 'ذكر', 2),
(13, 'Khaled', 'khaled13@example.com', 'Hussein', '2007-02-04', '0599705324', 'Damascus - Syria', 'ذكر', 4),
(14, 'Mahmoud', 'mahmoud14@example.com', 'Mahmoud', '2007-07-15', '0597563574', 'Damascus - Syria', 'ذكر', 1),
(15, 'Amal', 'amal15@example.com', 'Saleh', '2005-02-04', '0596174798', 'Hama - Syria', 'انثى', 3),
(16, 'Ahmad', 'ahmad16@example.com', 'Kassem', '2007-09-23', '0596643007', 'Hama - Syria', 'ذكر', 2),
(17, 'Amal', 'amal17@example.com', 'Hussein', '2005-12-27', '0597100306', 'Damascus - Syria', 'انثى', 4),
(18, 'Hassan', 'hassan18@example.com', 'Mahmoud', '2006-07-10', '0599157022', 'Latakia - Syria', 'ذكر', 4),
(19, 'Hala', 'hala19@example.com', 'Kassem', '2005-03-02', '0596476773', 'Damascus - Syria', 'انثى', 5),
(20, 'Amal', 'amal20@example.com', 'Al-Hamoud', '2006-11-29', '0595921249', 'Homs - Syria', 'انثى', 1),
(21, 'Samer', 'samer21@example.com', 'Saleh', '2006-09-12', '0593742601', 'Homs - Syria', 'ذكر', 4),
(22, 'Ahmad', 'ahmad22@example.com', 'Hassan', '2007-11-25', '0592892991', 'Homs - Syria', 'ذكر', 5),
(23, 'Fadi', 'fadi23@example.com', 'Odeh', '2007-12-02', '0591785105', 'Latakia - Syria', 'ذكر', 5),
(24, 'Rama', 'rama24@example.com', 'Kassem', '2007-05-09', '0592238417', 'Hama - Syria', 'انثى', 1),
(25, 'Maya', 'maya25@example.com', 'Odeh', '2007-12-20', '0598877605', 'Hama - Syria', 'انثى', 1),
(26, 'Dina', 'dina26@example.com', 'Al-Hamoud', '2007-03-08', '0598362751', 'Homs - Syria', 'انثى', 2),
(27, 'Samer', 'samer27@example.com', 'Saleh', '2006-08-01', '0596158256', 'Homs - Syria', 'ذكر', 2),
(28, 'Hala', 'hala28@example.com', 'Odeh', '2007-06-13', '0592646737', 'Homs - Syria', 'انثى', 1),
(29, 'Dina', 'dina29@example.com', 'Sami', '2007-12-05', '0595642915', 'Latakia - Syria', 'انثى', 3),
(30, 'Khaled', 'khaled30@example.com', 'Saleh', '2005-09-12', '0593040092', 'Hama - Syria', 'ذكر', 3),
(31, 'Reem', 'reem31@example.com', 'Fares', '2006-02-07', '0598887749', 'Latakia - Syria', 'انثى', 2),
(32, 'Noor', 'noor32@example.com', 'Odeh', '2007-04-22', '0593180133', 'Latakia - Syria', 'انثى', 4),
(33, 'Amal', 'amal33@example.com', 'Hassan', '2006-03-21', '0599843617', 'Aleppo - Syria', 'انثى', 4),
(34, 'Samer', 'samer34@example.com', 'Fares', '2007-03-29', '0592995829', 'Damascus - Syria', 'ذكر', 2),
(35, 'Dina', 'dina35@example.com', 'Saleh', '2007-09-15', '0591614710', 'Latakia - Syria', 'انثى', 1),
(36, 'Omar', 'omar36@example.com', 'Kassem', '2007-08-09', '0594670167', 'Aleppo - Syria', 'ذكر', 5),
(37, 'Omar', 'omar37@example.com', 'Khaled', '2005-04-10', '0591124089', 'Homs - Syria', 'ذكر', 5),
(38, 'Reem', 'reem38@example.com', 'Odeh', '2005-02-25', '0594962061', 'Damascus - Syria', 'انثى', 1),
(39, 'Rama', 'rama39@example.com', 'Saleh', '2006-12-23', '0595809413', 'Homs - Syria', 'انثى', 5),
(40, 'Sara', 'sara40@example.com', 'Hassan', '2005-12-08', '0594372366', 'Homs - Syria', 'انثى', 4),
(41, 'Sara', 'sara41@example.com', 'Sami', '2005-12-24', '0598287005', 'Aleppo - Syria', 'انثى', 5),
(42, 'Amal', 'amal42@example.com', 'Hussein', '2007-06-06', '0599077519', 'Aleppo - Syria', 'انثى', 3),
(43, 'Omar', 'omar43@example.com', 'Fares', '2005-03-11', '0597383362', 'Hama - Syria', 'ذكر', 2),
(44, 'Reem', 'reem44@example.com', 'Hassan', '2006-12-22', '0597270861', 'Hama - Syria', 'انثى', 2),
(45, 'Rama', 'rama45@example.com', 'Saleh', '2005-10-03', '0592475252', 'Latakia - Syria', 'انثى', 1),
(46, 'Hala', 'hala46@example.com', 'Hussein', '2005-03-23', '0596581885', 'Damascus - Syria', 'انثى', 5),
(47, 'Leen', 'leen47@example.com', 'Mahmoud', '2006-09-10', '0594225090', 'Homs - Syria', 'انثى', 5),
(48, 'Ali', 'ali48@example.com', 'Mahmoud', '2005-01-11', '0595186197', 'Hama - Syria', 'ذكر', 5),
(49, 'Lina', 'lina49@example.com', 'Al-Hamoud', '2006-04-09', '0598707583', 'Homs - Syria', 'انثى', 3),
(50, 'Samer', 'samer50@example.com', 'Fares', '2005-07-20', '0599088627', 'Aleppo - Syria', 'ذكر', 5),
(51, 'Reem', 'reem51@example.com', 'Fares', '2005-02-14', '0593743151', 'Aleppo - Syria', 'انثى', 3),
(52, 'Khaled', 'khaled52@example.com', 'Hassan', '2005-09-02', '0592991706', 'Hama - Syria', 'ذكر', 5),
(53, 'Fadi', 'fadi53@example.com', 'Odeh', '2005-08-17', '0595368373', 'Aleppo - Syria', 'ذكر', 3),
(54, 'Omar', 'omar54@example.com', 'Saleh', '2006-01-16', '0598605252', 'Latakia - Syria', 'ذكر', 2),
(55, 'Khaled', 'khaled55@example.com', 'Al-Hamoud', '2007-10-26', '0599978476', 'Hama - Syria', 'ذكر', 4),
(56, 'Hala', 'hala56@example.com', 'Al-Hamoud', '2006-05-10', '0596365058', 'Hama - Syria', 'انثى', 4),
(57, 'Yousef', 'yousef57@example.com', 'Mahmoud', '2007-11-08', '0598241310', 'Aleppo - Syria', 'ذكر', 2),
(58, 'Sara', 'sara58@example.com', 'Odeh', '2007-05-31', '0597765953', 'Homs - Syria', 'انثى', 5),
(59, 'Maya', 'maya59@example.com', 'Hassan', '2006-02-27', '0597397284', 'Hama - Syria', 'انثى', 2),
(60, 'Ahmad', 'ahmad60@example.com', 'Odeh', '2006-01-22', '0591587164', 'Hama - Syria', 'ذكر', 2),
(61, 'Ibrahim', 'ibrahim61@example.com', 'Hussein', '2005-01-07', '0591833343', 'Aleppo - Syria', 'ذكر', 4),
(62, 'Maya', 'maya62@example.com', 'Saleh', '2005-10-10', '0592890657', 'Damascus - Syria', 'انثى', 3),
(63, 'Reem', 'reem63@example.com', 'Hussein', '2006-06-26', '0598433305', 'Homs - Syria', 'انثى', 1),
(64, 'Sara', 'sara64@example.com', 'Odeh', '2007-01-13', '0596595402', 'Hama - Syria', 'انثى', 5),
(65, 'Maya', 'maya65@example.com', 'Fares', '2006-11-24', '0595751752', 'Homs - Syria', 'انثى', 2),
(66, 'Maya', 'maya66@example.com', 'Khaled', '2005-08-24', '0591373550', 'Homs - Syria', 'انثى', 2),
(67, 'Yousef', 'yousef67@example.com', 'Saleh', '2006-05-27', '0595836410', 'Latakia - Syria', 'ذكر', 2),
(68, 'Rama', 'rama68@example.com', 'Fares', '2005-10-08', '0596541587', 'Latakia - Syria', 'انثى', 1),
(69, 'Khaled', 'khaled69@example.com', 'Saleh', '2007-03-28', '0599825371', 'Hama - Syria', 'ذكر', 5),
(70, 'Yousef', 'yousef70@example.com', 'Khaled', '2006-01-06', '0594367758', 'Aleppo - Syria', 'ذكر', 3),
(71, 'Rama', 'rama71@example.com', 'Saleh', '2007-07-04', '0598373891', 'Homs - Syria', 'انثى', 4),
(72, 'Samer', 'samer72@example.com', 'Kassem', '2006-05-12', '0599509245', 'Aleppo - Syria', 'ذكر', 4),
(73, 'Ibrahim', 'ibrahim73@example.com', 'Hussein', '2007-03-30', '0598728086', 'Aleppo - Syria', 'ذكر', 2),
(74, 'Hala', 'hala74@example.com', 'Odeh', '2007-02-01', '0593242675', 'Aleppo - Syria', 'انثى', 5),
(75, 'Hassan', 'hassan75@example.com', 'Fares', '2005-08-22', '0596694832', 'Aleppo - Syria', 'ذكر', 5),
(76, 'Ibrahim', 'ibrahim76@example.com', 'Al-Hamoud', '2007-04-18', '0595202719', 'Homs - Syria', 'ذكر', 5),
(77, 'Ali', 'ali77@example.com', 'Sami', '2006-12-30', '0591457423', 'Aleppo - Syria', 'ذكر', 2),
(78, 'Amal', 'amal78@example.com', 'Sami', '2007-11-24', '0597206219', 'Homs - Syria', 'انثى', 5),
(79, 'Ali', 'ali79@example.com', 'Odeh', '2007-12-09', '0593319221', 'Damascus - Syria', 'ذكر', 1),
(80, 'Noor', 'noor80@example.com', 'Saleh', '2007-03-14', '0595365125', 'Latakia - Syria', 'انثى', 5),
(81, 'Reem', 'reem81@example.com', 'Fares', '2005-06-18', '0594503105', 'Hama - Syria', 'انثى', 4),
(82, 'Khaled', 'khaled82@example.com', 'Khaled', '2007-05-26', '0597606718', 'Homs - Syria', 'ذكر', 5),
(83, 'Noor', 'noor83@example.com', 'Hassan', '2005-02-09', '0599535201', 'Aleppo - Syria', 'انثى', 3),
(84, 'Omar', 'omar84@example.com', 'Mahmoud', '2005-03-05', '0598731006', 'Homs - Syria', 'ذكر', 1),
(85, 'Samer', 'samer85@example.com', 'Khaled', '2006-02-04', '0592492956', 'Damascus - Syria', 'ذكر', 2),
(86, 'Mahmoud', 'mahmoud86@example.com', 'Mahmoud', '2006-09-14', '0594951557', 'Hama - Syria', 'ذكر', 4),
(87, 'Dina', 'dina87@example.com', 'Kassem', '2006-12-07', '0598528089', 'Latakia - Syria', 'انثى', 3),
(88, 'Khaled', 'khaled88@example.com', 'Mahmoud', '2007-10-25', '0596543972', 'Homs - Syria', 'ذكر', 4),
(89, 'Maya', 'maya89@example.com', 'Sami', '2007-07-01', '0592011833', 'Homs - Syria', 'انثى', 4),
(90, 'Mahmoud', 'mahmoud90@example.com', 'Fares', '2006-05-08', '0592039378', 'Damascus - Syria', 'ذكر', 2),
(91, 'Fadi', 'fadi91@example.com', 'Odeh', '2006-09-03', '0598896178', 'Latakia - Syria', 'ذكر', 5),
(92, 'Hassan', 'hassan92@example.com', 'Khaled', '2005-09-09', '0591621243', 'Latakia - Syria', 'ذكر', 5),
(93, 'Mahmoud', 'mahmoud93@example.com', 'Khaled', '2007-04-05', '0591162849', 'Homs - Syria', 'ذكر', 2),
(94, 'Rama', 'rama94@example.com', 'Saleh', '2006-10-01', '0592055277', 'Hama - Syria', 'انثى', 5),
(95, 'Hassan', 'hassan95@example.com', 'Khaled', '2005-03-05', '0599112047', 'Hama - Syria', 'ذكر', 4),
(96, 'Hala', 'hala96@example.com', 'Saleh', '2005-07-28', '0599367879', 'Latakia - Syria', 'انثى', 1),
(97, 'Maya', 'maya97@example.com', 'Kassem', '2006-12-02', '0592113611', 'Homs - Syria', 'انثى', 4),
(98, 'Ibrahim', 'ibrahim98@example.com', 'Khaled', '2007-08-22', '0593462823', 'Aleppo - Syria', 'ذكر', 2),
(99, 'Fadi', 'fadi99@example.com', 'Al-Hamoud', '2006-04-30', '0597177674', 'Latakia - Syria', 'ذكر', 4),
(100, 'Sara', 'sara100@example.com', 'Fares', '2007-07-22', '0599622606', 'Latakia - Syria', 'انثى', 2),
(101, 'Ahmad', 'ahmad_new1@example.com', 'Hassan', '2007-04-15', '0591234567', 'Hama - Syria', 'ذكر', 1),
(102, 'Sara', 'sara_new2@example.com', 'Odeh', '2006-09-21', '0592345678', 'Aleppo - Syria', 'انثى', 1),
(103, 'Ali', 'ali_new3@example.com', 'Mahmoud', '2007-02-08', '0593456789', 'Latakia - Syria', 'ذكر', 1),
(104, 'Reem', 'reem_new4@example.com', 'Saleh', '2006-11-02', '0594567890', 'Homs - Syria', 'انثى', 1),
(105, 'Omar', 'omar_new5@example.com', 'Hussein', '2007-05-19', '0595678901', 'Damascus - Syria', 'ذكر', 1),
(106, 'Noor', 'noor_new6@example.com', 'Kassem', '2006-07-28', '0596789012', 'Latakia - Syria', 'انثى', 1),
(107, 'Mahmoud', 'mahmoud_new7@example.com', 'Al-Hamoud', '2007-01-23', '0597890123', 'Aleppo - Syria', 'ذكر', 1),
(108, 'Lina', 'lina_new8@example.com', 'Hassan', '2006-10-05', '0598901234', 'Hama - Syria', 'انثى', 1),
(109, 'Samer', 'samer_new9@example.com', 'Khaled', '2007-03-12', '0599012345', 'Homs - Syria', 'ذكر', 1),
(110, 'Rama', 'rama_new10@example.com', 'Fares', '2006-08-18', '0591122334', 'Damascus - Syria', 'انثى', 1),
(111, 'Hassan', 'hassan_new11@example.com', 'Sami', '2007-06-09', '0592233445', 'Homs - Syria', 'ذكر', 1),
(112, 'Leen', 'leen_new12@example.com', 'Odeh', '2006-12-25', '0593344556', 'Aleppo - Syria', 'ذكر', 1),
(113, 'Fadi', 'fadi_new13@example.com', 'Mahmoud', '2007-02-28', '0594455667', 'Hama - Syria', 'ذكر', 1),
(114, 'Maya', 'maya_new14@example.com', 'Hussein', '2006-05-14', '0595566778', 'Latakia - Syria', 'انثى', 1),
(115, 'Ibrahim', 'ibrahim_new15@example.com', 'Saleh', '2007-09-03', '0596677889', 'Damascus - Syria', 'ذكر', 1);

-- --------------------------------------------------------

--
-- بنية الجدول `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `subject_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `techerid` int DEFAULT NULL,
  PRIMARY KEY (`Id`),
  KEY `techerid` (`techerid`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `subjects`
--

INSERT INTO `subjects` (`Id`, `subject_name`, `techerid`) VALUES
(20, 'رياضيات ', 8),
(17, 'لغة إنكليزية ', 3);

-- --------------------------------------------------------

--
-- بنية الجدول `techers`
--

DROP TABLE IF EXISTS `techers`;
CREATE TABLE IF NOT EXISTS `techers` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `LastName` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `BirthDate` date DEFAULT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `addres` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- إرجاع أو استيراد بيانات الجدول `techers`
--

INSERT INTO `techers` (`Id`, `FirstName`, `LastName`, `BirthDate`, `phone`, `email`, `addres`) VALUES
(8, 'مصطفى ', 'طه', '1970-01-01', '99998888', 'taha@gmail.com', 'sarmada'),
(2, 'ahmad', 'moud', '1111-01-10', '963991562', 'a1@gmail.com', 'abdeta'),
(3, 'أحمد', 'المحمود', '2025-07-07', '392094r4', 'ahmadalhamod2792020@gmail.com', 'Adlep'),
(4, 'فريد', 'الحمود', '2004-05-14', '392094r4', 'fared@gmail.com', 'abdeta');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(24, 'mustafa', 'taha@gmail.com', '$2y$10$wTYckU45CXA7AfWaudoGbO/KYvezCE0Y6bmDw/niVefyuEoKjRzbC', 'teacher'),
(20, 'ahmad', 'a1@gmail.com', '$2y$10$MTXSaSp6ulguTvk37DcWZ.1OWuYMPKxcS5T4.1JMWXwSdUpK/J5q2', 'teacher'),
(22, 'fared abo yasser', 'fared@gmail.com', '$2y$10$qa1HSjSTIvBpKBvtMIAFDOypIGnYIIESJGv3QRCDLjS5qHNmYTcoi', 'teacher'),
(13, 'ahmad', 'a2@gmail.com', '$2y$10$D9Q0tWm5Q4dypeqFWp0dnu6/KDCaThjqUHbzFNBRjGeG6y1jUvzy.', 'admin'),
(23, 'hmada', 'a3@gmail.com', '$2y$10$X2io0f9mBCY8080.XNzIpuUwBZgDj0vjSoNTeS5wa8HNB8QvjOJTK', 'teacher'),
(17, 'ahmad', 'ahmadalhamod2792020@gmail.com', '$2y$10$3rwZfeLcC/k/y8GV7DcczuGKcDaj2t/7CL05wFTfEJQkflFZnf24.', 'teacher');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
