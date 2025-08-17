-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Nov 12, 2023 at 06:14 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `library_management_system`
--
CREATE DATABASE IF NOT EXISTS `library_management_system` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `library_management_system`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `UName` varchar(6) NOT NULL,
  `Password` varchar(10) DEFAULT NULL,
  `Mobile` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`UName`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`UName`, `Password`, `Mobile`) VALUES
('admin', '1234', '0759505307');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE IF NOT EXISTS `books` (
  `IDN` varchar(6) NOT NULL,
  `Name` varchar(40) DEFAULT NULL,
  `author` varchar(40) DEFAULT NULL,
  `Stock` varchar(12) DEFAULT NULL,
  `Publication` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`IDN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`IDN`, `Name`, `author`, `Stock`, `Publication`) VALUES
('123456', 'ape lekakayin', 'geethika rajapaksha', 'available', 'T.K.Publication');
('123450','Rohini','Martin Wickramasinghe','Availabale','M.D.Gunasena Publication');
('123451','Gamperaliya','Martin Wickramasinghe','Non Available','M.D.Gunasena Publication');
('123452','Madol Doova','Martin Wickramasinge','Available','M.D.Gunasena Publication');
('123453','Yuganthaya','Gunasena Amarasekara','Available','Sarasvathi Publication');
('123454','Hath Pana','Simon Nawagaththegama','Available','Sarasvathi Publication');
('123455','Gamanaka Mula','K.Jayathilaka','Non Available','M.D.Gunasena Publication');
('123456','Wassa Wahinawa','T,B.Illangarathne','Available','Sarasvathi Publication');
('123457','Bawa Tharakawo','Siri Gunasinghe','Non Available','M.D.Gunasena Publication');
('123458','Sikuru Tharuwa','Piyadasa Sirisena','Available','M.D.Gumasena Publication');
('123459','Ponniyin Selvan','Kalki Krishnamurthy','Non Available','Vannathi Pathippagam Publication');
('123560','Alai Osai','Kalki Krishnanamurthy','Available','Vannathi Pathippagam Publication');
('123461','Sivagamiyin Sabatham','Kalki Krishanamurthy','Non Available','Vannathi Pathippagam Publication');
('123462','Aghipravesam','S.Ramakrishnan','Available','Kalaignan Pathippagam Publication');
('123463','Karukku','Bama','Available','Cre-A Publication',);
('123464','Kaval Kottam','S.Venkatesan','Non Available','Kazhakku Pathippagam Publication');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE IF NOT EXISTS `members` (
  `SIndex` int(4) NOT NULL,
  `SName` varchar(30) DEFAULT NULL,
  `Address` varchar(50) DEFAULT NULL,
  `PHN` int(10) DEFAULT NULL,
  `IDN` varchar(6) DEFAULT NULL,
  PRIMARY KEY (`SIndex`),
  KEY `IDN` (`IDN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`SIndex`, `SName`, `Address`, `PHN`, `IDN`) VALUES
(1000, 'kamal', 'No 201 Main Road Galgamuwa', 759505307, NULL);
(1001,'Shineka Kanthrooban','kandy Road Jaffna',0761598666,NULL);
(1002,'Sritharan Sivanuja','Tirunelvely Jaffna',0115648952,NULL);
(1003,'S. Thushanthan','Ariyalal Home Jaffna',0748523695,NULL);
(1004,'Kamshika Jekumar','Columpathurei Jaffna',011264857,NULL);
(1005,'Thayalan Pritheeve'.'Rajenthira RD Jaffna',0725845963,NULL);
(1006,'R.Ranjith','K.K.S Road Jaffna',0775765938,NULL);
(1007,'Vaishnavi Parameswarar','Guru Nagar Jaffna',0788293688,NULL);
(1008,'U.Aranan','Mathews Road Jaffna',0751234655,NULL);
(1009,'Sarika Sritharan','Chundukuli Jaffna',0723563689,NULL);
(1010,'Shobitha Sivaloganathan',0775252455,NULL);
(1011,'Shankavi','3rd Cross Street Jaffna',0787898612,NULL);
(1012,'N.Riyasa','Jaya Mawatha Colombo',0723231456,NULL);
(1013,'Naduni Panchami','Centar Road Mathara',0789898888,NULL);
(1014,'Meghana Thiikshani','Mihinthale Anuradhapura',0742361489,NULL);
(1015,'K.Anuththara','Galgamuwa Kurunegala',0745456277,NULL)
-- --------------------------------------------------------

--
-- Table structure for table `m_b_base`
--

CREATE TABLE IF NOT EXISTS `m_b_base` (
  `SIndex` int(4) DEFAULT NULL,
  `IDN` varchar(6) DEFAULT NULL,
  `BDate` date DEFAULT NULL,
  `RDate` date DEFAULT NULL,
  KEY `SIndex` (`SIndex`),
  KEY `IDN` (`IDN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `m_b_base`
--

INSERT INTO `m_b_base` (`SIndex`, `IDN`, `BDate`, `RDate`) VALUES
(1000,'123456','2001-11-12','2023-02-12'),
(1000,'123456','2001-11-12','2023-02-12');
(1001,'123457','2002-08-23','2023-11-20');
(1002,'123458','2000-02-03','2022-12-24');
(1003,'123459','2003-12-04','2020-04-30');
(1004,'123460','2001.11.09','2022.07.23');
(1005,'123461','2001.08.22','2020.12.12');
(1006,'123462','2002.04.05','2023.01.03');
(1007,'123463','2000.04.14','2019.11.26');
(1008,'123464','2001.07.08','2019.11.15');
(1009,'123465','2001.05.22','2018.12.16');
(1010,'123466','2002.09.17','2019.11.13');
(1011,'123467','2001.12.18','2022.03.03');
(1012,'123468','2003.12.15','2023.10.13');
(1013,'123469','2002.12.19','2022.06.15');
(1014,'123470','2003.07.24','2019.11.17');
(1015,'123471','2001.11.01','2018.12.31');
--
-- Constraints for dumped tables
--

--
-- Constraints for table `members`
--
ALTER TABLE `members`
  ADD CONSTRAINT `members_ibfk_1` FOREIGN KEY (`IDN`) REFERENCES `books` (`IDN`);

--
-- Constraints for table `m_b_base`
--
ALTER TABLE `m_b_base`
  ADD CONSTRAINT `m_b_base_ibfk_1` FOREIGN KEY (`SIndex`) REFERENCES `members` (`SIndex`),
  ADD CONSTRAINT `m_b_base_ibfk_2` FOREIGN KEY (`IDN`) REFERENCES `books` (`IDN`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
