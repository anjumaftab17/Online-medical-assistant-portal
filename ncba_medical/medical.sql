-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               5.7.33 - MySQL Community Server (GPL)
-- Server OS:                    Win64
-- HeidiSQL Version:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table medical.admin
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int(20) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.admin: ~2 rows (approximately)
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
	(1, 'asssas', '123'),
	(2, 'asd', '123'),
	(3, 'abc', '123');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;

-- Dumping structure for table medical.city
CREATE TABLE IF NOT EXISTS `city` (
  `city_id` int(12) NOT NULL AUTO_INCREMENT,
  `city_name` tinytext,
  PRIMARY KEY (`city_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.city: ~3 rows (approximately)
/*!40000 ALTER TABLE `city` DISABLE KEYS */;
INSERT INTO `city` (`city_id`, `city_name`) VALUES
	(7, 'karachi'),
	(8, 'multan'),
	(11, 'lahore'),
	(13, 'islamabad');
/*!40000 ALTER TABLE `city` ENABLE KEYS */;

-- Dumping structure for table medical.doctor
CREATE TABLE IF NOT EXISTS `doctor` (
  `doctor_id` int(12) NOT NULL AUTO_INCREMENT,
  `name` tinytext NOT NULL,
  `email` varchar(100) NOT NULL DEFAULT '',
  `phone` varchar(50) NOT NULL DEFAULT '0',
  `city_id` int(100) NOT NULL DEFAULT '0',
  `details` varchar(255) NOT NULL DEFAULT '0',
  `image` varchar(100) NOT NULL DEFAULT '0',
  `DoctorSpecialties_id` int(100) DEFAULT NULL,
  `doctor_registration_id` int(20) DEFAULT NULL,
  PRIMARY KEY (`doctor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.doctor: ~0 rows (approximately)
/*!40000 ALTER TABLE `doctor` DISABLE KEYS */;
INSERT INTO `doctor` (`doctor_id`, `name`, `email`, `phone`, `city_id`, `details`, `image`, `DoctorSpecialties_id`, `doctor_registration_id`) VALUES
	(10, 'shakeeb ahmed khan sherwani', 'shakeebahmedkhan.sherwani@gmail.com', '666666', 8, '<p>hggff</p>\r\n\r\n<p>hgfgf</p>\r\n\r\n<p>kjjjhjgjgf</p>\r\n\r\n<p>jhghgf</p>\r\n', 'uploads/Screenshot.png', 10, 11),
	(11, 'waqar', 'admin@itechwebnig.com', '3221122112', 11, '<p>sad</p>\r\n\r\n<p>sa</p>\r\n\r\n<p>as</p>\r\n\r\n<p>as</p>\r\n\r\n<p>as</p>\r\n', 'uploads/IMG-20180307-WA0000.jpg', 9, 12);
/*!40000 ALTER TABLE `doctor` ENABLE KEYS */;

-- Dumping structure for table medical.doctorspecialties
CREATE TABLE IF NOT EXISTS `doctorspecialties` (
  `DoctorSpecialties_id` int(20) NOT NULL AUTO_INCREMENT,
  `Doctor_Specialties_name` tinytext NOT NULL,
  PRIMARY KEY (`DoctorSpecialties_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.doctorspecialties: ~3 rows (approximately)
/*!40000 ALTER TABLE `doctorspecialties` DISABLE KEYS */;
INSERT INTO `doctorspecialties` (`DoctorSpecialties_id`, `Doctor_Specialties_name`) VALUES
	(9, 'Dermatology'),
	(10, 'Radiology');
/*!40000 ALTER TABLE `doctorspecialties` ENABLE KEYS */;

-- Dumping structure for table medical.doctor_registration
CREATE TABLE IF NOT EXISTS `doctor_registration` (
  `doctor_registration_id` int(20) NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) DEFAULT NULL,
  `phone_no` varchar(250) DEFAULT NULL,
  `CNIC` varchar(250) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `Password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`doctor_registration_id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.doctor_registration: ~7 rows (approximately)
/*!40000 ALTER TABLE `doctor_registration` DISABLE KEYS */;
INSERT INTO `doctor_registration` (`doctor_registration_id`, `Name`, `phone_no`, `CNIC`, `dob`, `gender`, `Password`) VALUES
	(11, 'shakeeb', '123', '123', '2022-08-06', NULL, '123'),
	(12, 'waqar', '456', '456', '2022-09-03', NULL, '456'),
	(13, 'asas', '1212', '1233', '2022-08-26', NULL, '12'),
	(14, 'aaaa', '22', '222', '2022-08-26', NULL, '12'),
	(15, 'khan', '123', '1234567890', '2022-08-23', NULL, 'Shak12345'),
	(16, 'shakeeb', '123', '999', '2022-08-31', NULL, '999'),
	(17, 'khan', '999', '3630275012553', '2022-08-26', NULL, '999'),
	(18, 'shakeeb', '333333', '3630275012551', '2022-08-30', 'male', 'asd');
/*!40000 ALTER TABLE `doctor_registration` ENABLE KEYS */;

-- Dumping structure for table medical.user
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int(20) NOT NULL AUTO_INCREMENT,
  `username` tinytext NOT NULL,
  `phone` varchar(50) NOT NULL DEFAULT '0',
  `email` varchar(50) NOT NULL DEFAULT '0',
  `gender` varchar(50) DEFAULT NULL,
  `password` varchar(50) NOT NULL DEFAULT '0',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1;

-- Dumping data for table medical.user: ~11 rows (approximately)
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` (`user_id`, `username`, `phone`, `email`, `gender`, `password`) VALUES
	(4, 'abc', '8877', 'admin@abc.com', NULL, '123'),
	(5, 'sak', '888', 'sunny@admin.com', NULL, '123'),
	(6, 'asd', '333', 'says@kasgs.com', NULL, '123'),
	(7, 'ali', '123', 'admin@itechwebnig.com', NULL, '123'),
	(8, 'shakeebbbbb', '78601', '', NULL, '8884'),
	(9, 's', '1', 's@g.coom', NULL, '333'),
	(10, 'ds', '99', 'a@m.com', NULL, '1'),
	(11, 'shakeeb Ahmed', '777', 'a@a.com', NULL, '123'),
	(12, 'ad', '99', 'a@aa.com', NULL, '1'),
	(13, 'q', '1', 'a@aw.com', NULL, '1As'),
	(14, 'aa', '12', 'admin@abcd.com', NULL, '123'),
	(15, 'sak', '333', 'sak@g.coom', 'female', '888');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
